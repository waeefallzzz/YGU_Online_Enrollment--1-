<?php
// Dashboard content included by Admin/adminindex.php.
require_once __DIR__ . '/../../includes/applications.php';

$students = [];
$res = mysqli_query($conn, "SELECT ID, studnum, fname, minitial, lname, course, yearlvl, gender FROM studenttbl ORDER BY ID DESC");
while ($r = mysqli_fetch_assoc($res)) { $students[] = $r; }
$total = count($students);

// Use each student's latest form for the enrollment counts.
$statusOf = [];
foreach (ygu_current_enrollments($conn) as $c) { $statusOf[$c['studentID']] = (string)$c['approved']; }

$byCourse = []; $byYear = []; $byGender = [];
$st = ['1' => 0, '0' => 0, '2' => 0, 'none' => 0];
foreach ($students as $s) {
    $course = strtoupper(trim($s['course'])) ?: 'Not set';
    $year   = trim($s['yearlvl']) ?: 'Not set';
    $gender = ucfirst(strtolower(trim($s['gender']))) ?: 'Not specified';
    $byCourse[$course] = (isset($byCourse[$course]) ? $byCourse[$course] : 0) + 1;
    $byYear[$year]     = (isset($byYear[$year]) ? $byYear[$year] : 0) + 1;
    $byGender[$gender] = (isset($byGender[$gender]) ? $byGender[$gender] : 0) + 1;
    $key = isset($statusOf[$s['studnum']]) ? $statusOf[$s['studnum']] : 'none';
    if (!isset($st[$key])) { $key = '0'; }
    $st[$key]++;
}
arsort($byCourse); arsort($byYear); arsort($byGender);
if (count($byYear) > 8) {                       /* keep the chart readable */
    $top = array_slice($byYear, 0, 7, true);
    $top['Other'] = array_sum($byYear) - array_sum($top);
    $byYear = $top;
}

$subjectTotal  = (int)mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM subjecttbl"))[0];
$pendingRows   = ygu_current_enrollments($conn, '0');
$pendingApplications = ygu_pending_applications($conn, 5);
$recent        = array_slice($students, 0, 5);
$upcoming      = ygu_upcoming($CALENDAR, 4);
$enrolledPct   = $total > 0 ? round($st['1'] * 100 / $total) : 0;

/* horizontal bar chart (pure HTML/CSS) */
function ygu_bars(array $data) {
    if (!$data) { echo '<p class="empty">No data yet.</p>'; return; }
    $max = max($data);
    echo '<div class="bars">';
    foreach ($data as $label => $n) {
        $w = $max > 0 ? max(4, round($n * 100 / $max)) : 0;
        echo '<div class="bar-row"><span class="bar-label">' . e($label) . '</span>'
           . '<span class="bar-track"><span class="bar-fill" style="width:' . (int)$w . '%"></span></span>'
           . '<span class="bar-num">' . (int)$n . '</span></div>';
    }
    echo '</div>';
}

$statuses = [
    ['Officially enrolled', $st['1'], 'approved', 'enrollments.php?status=1'],
    ['Pending course forms', $st['0'], 'pending', 'enrollments.php?status=0'],
    ['Declined', $st['2'], 'declined', 'enrollments.php?status=2'],
    ['Not enrolled', $st['none'], 'none', null],
];
?>

<div class="admin-dashboard">
<div class="page-head dashboard-heading">
  <div>
    <h1>Dashboard</h1>
    <p>A.Y. <?php echo e($BRAND['school_year']); ?>, <?php echo e($BRAND['semester']); ?> &middot; <?php echo e(date('l, F j, Y')); ?></p>
  </div>
  <div class="actions">
    <a class="btn" href="addnewuser.php">Add student</a>
  </div>
</div>

<section class="dashboard-enrollment" aria-labelledby="enrollment-overview">
  <div class="dashboard-enrollment-total">
    <h2 id="enrollment-overview">Enrollment overview</h2>
    <strong><?php echo number_format($total); ?></strong>
    <a href="userreg.php">Registered students</a>
  </div>
  <div class="dashboard-enrollment-breakdown">
    <p class="dashboard-enrollment-rate"><strong><?php echo $enrolledPct; ?>%</strong> officially enrolled</p>
    <div class="dashboard-status-bar" aria-hidden="true">
      <?php foreach ($statuses as [$label, $count, $status, $href]) { ?>
        <span class="dashboard-status-<?php echo e($status); ?>" style="flex-grow: <?php echo $count; ?>"></span>
      <?php } ?>
    </div>
    <dl class="dashboard-status-list">
      <?php foreach ($statuses as [$label, $count, $status, $href]) { ?>
        <div>
          <dt>
            <span class="dashboard-status-dot dashboard-status-<?php echo e($status); ?>" aria-hidden="true"></span>
            <?php if ($href) { ?><a href="<?php echo e($href); ?>"><?php echo e($label); ?></a><?php } else { echo e($label); } ?>
          </dt>
          <dd><?php echo number_format($count); ?></dd>
        </div>
      <?php } ?>
    </dl>
  </div>
</section>

<div class="dashboard-workspace">
  <section class="dashboard-panel" aria-labelledby="review-heading">
    <div class="dashboard-panel-heading">
      <h2 id="review-heading">Waiting for review<?php if ($pendingApplications !== null) { ?> (<?php echo number_format(count($pendingRows) + $pendingApplications['count']); ?>)<?php } ?></h2>
      <a href="enrollments.php?status=0">Open review queue</a>
    </div>
    <?php include __DIR__ . '/pending-applications.php'; ?>

    <h3>Course enrollment forms (<?php echo count($pendingRows); ?>)</h3>
    <?php if (!$pendingRows) { ?>
      <p class="empty">No enrollment forms are waiting for review.</p>
    <?php } else { ?>
      <table class="table">
        <thead><tr><th>Student</th><th>Program</th><th class="center">Units</th></tr></thead>
        <tbody>
          <?php foreach (array_slice($pendingRows, 0, 5) as $p) { ?>
          <tr>
            <td><?php echo e($p['fname'] . ' ' . $p['lname']); ?><br><span class="muted"><?php echo e($p['studentID']); ?></span></td>
            <td><?php echo e(strtoupper($p['course'])); ?></td>
            <td class="center"><?php echo e($p['totalunits']); ?></td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    <?php } ?>
  </section>

  <section class="dashboard-panel dashboard-dates">
    <h2>Upcoming dates</h2>
    <?php if (!$upcoming) { ?><p class="empty">No upcoming dates.</p><?php } else { ?>
    <ul class="events">
      <?php foreach ($upcoming as $ev) { ?>
        <li>
          <span class="event-date"><?php echo e(ygu_date_range($ev[0], $ev[1])); ?></span>
          <span><span class="event-title"><?php echo e($ev[2]); ?></span><span class="tag tag-<?php echo e($ev[3]); ?>"><?php echo e($ev[3]); ?></span></span>
        </li>
      <?php } ?>
    </ul>
    <?php } ?>
  </section>
</div>

<div class="dashboard-workspace">
  <section class="dashboard-panel">
    <div class="dashboard-panel-heading">
      <h2>Recently registered</h2>
      <a href="userreg.php">Student records</a>
    </div>
    <?php if (!$recent) { ?><p class="empty">No students registered yet.</p><?php } else { ?>
      <table class="table">
        <thead><tr><th>Student</th><th>Program</th><th>Year</th></tr></thead>
        <tbody>
          <?php foreach ($recent as $s) { ?>
            <tr>
              <td><?php echo e(trim($s['fname'] . ' ' . $s['lname'])); ?><br><span class="muted"><?php echo e($s['studnum']); ?></span></td>
              <td><?php echo e(strtoupper($s['course'])); ?></td>
              <td><?php echo e($s['yearlvl']); ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    <?php } ?>
  </section>
  <section class="dashboard-panel dashboard-registration">
    <h2>Registration breakdown</h2>
    <details open>
      <summary>By degree program</summary>
      <?php ygu_bars($byCourse); ?>
    </details>
    <details>
      <summary>By year level / section</summary>
      <?php ygu_bars($byYear); ?>
    </details>
    <details>
      <summary>By gender</summary>
      <?php ygu_bars($byGender); ?>
    </details>
    <p><a href="subjectreg.php"><?php echo number_format($subjectTotal); ?> courses offered</a></p>
  </section>
</div>
</div>
