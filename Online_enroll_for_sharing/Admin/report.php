<?php
session_start();
include('logcheck.php');
include('includes/conn.php');
require_once __DIR__ . '/../includes/lib.php';

$students = [];
$res = mysqli_query($conn, "SELECT * FROM studenttbl ORDER BY lname, fname");
while ($r = mysqli_fetch_assoc($res)) { $students[] = $r; }

$current = ygu_current_enrollments($conn);
$byStud = [];
foreach ($current as $c) { $byStud[$c['studentID']] = $c; }

$subjectTotal = (int)mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM subjecttbl"))[0];

$perCourse = [];
$approvedList = [];
$notEnrolled = [];
$totals = ['0' => 0, '1' => 0, '2' => 0];
foreach ($students as $s) {
    $course = strtoupper($s['course']);
    if (!isset($perCourse[$course])) { $perCourse[$course] = ['students' => 0, '1' => 0, '0' => 0, '2' => 0, 'none' => 0]; }
    $perCourse[$course]['students']++;
    if (isset($byStud[$s['studnum']])) {
        $st = $byStud[$s['studnum']]['approved'];
        if (!isset($totals[$st])) { $st = '0'; }
        $perCourse[$course][$st]++;
        $totals[$st]++;
        if ($st === '1') { $approvedList[] = $byStud[$s['studnum']]; }
    } else {
        $perCourse[$course]['none']++;
        $notEnrolled[] = $s;
    }
}

$role = 'admin';
$pageTitle = 'Reports';
include __DIR__ . '/../includes/header.php';
?>

<div class="page-head no-print">
  <div>
    <h1>Enrollment report</h1>
    <p>A.Y. <?php echo e($BRAND['school_year']); ?>, <?php echo e($BRAND['semester']); ?>. Generated <?php echo e(date('F j, Y g:i A')); ?>.</p>
  </div>
  <button type="button" class="btn" onclick="window.print()">Print report</button>
</div>

<div class="print-head" style="display:none">
  <img src="../<?php echo e($BRAND['logo']); ?>" alt="">
  <h1><?php echo e($BRAND['name']); ?></h1>
  <h2>Enrollment Report</h2>
  <div class="muted">A.Y. <?php echo e($BRAND['school_year']); ?>, <?php echo e($BRAND['semester']); ?> &middot; <?php echo e(date('F j, Y')); ?></div>
</div>

<div class="stats">
  <div class="stat"><b><?php echo count($students); ?></b><span>Registered students</span></div>
  <div class="stat"><b><?php echo $totals['1']; ?></b><span>Approved enrollments</span></div>
  <div class="stat"><b><?php echo $totals['0']; ?></b><span>Pending enrollments</span></div>
  <div class="stat"><b><?php echo count($notEnrolled); ?></b><span>Not yet enrolled</span></div>
</div>

<div class="card table-wrap">
  <h2>Students by degree program</h2>
  <table class="table">
    <thead><tr><th>Program</th><th class="center">Students</th><th class="center">Approved</th><th class="center">Pending</th><th class="center">Declined</th><th class="center">Not enrolled</th></tr></thead>
    <tbody>
    <?php if (!$perCourse) { ?><tr><td colspan="6" class="center">No students registered.</td></tr><?php } ?>
    <?php foreach ($perCourse as $course => $d) { ?>
      <tr>
        <td><strong><?php echo e($course); ?></strong></td>
        <td class="center"><?php echo $d['students']; ?></td>
        <td class="center"><?php echo $d['1']; ?></td>
        <td class="center"><?php echo $d['0']; ?></td>
        <td class="center"><?php echo $d['2']; ?></td>
        <td class="center"><?php echo $d['none']; ?></td>
      </tr>
    <?php } ?>
    </tbody>
  </table>
  <p class="muted" style="margin:12px 0 0"><?php echo $subjectTotal; ?> courses are currently offered.</p>
</div>

<div class="card table-wrap">
  <h2>Officially enrolled students</h2>
  <?php if (!$approvedList) { ?><p class="empty">No approved enrollments yet.</p><?php } else { ?>
  <table class="table">
    <thead><tr><th>Student No.</th><th>Name</th><th>Program / Year</th><th>Courses</th><th class="center">Units</th></tr></thead>
    <tbody>
    <?php foreach ($approvedList as $r) { ?>
      <tr>
        <td><?php echo e($r['studentID']); ?></td>
        <td><?php echo e($r['lname'] . ', ' . $r['fname'] . ' ' . $r['minitial']); ?></td>
        <td><?php echo e(strtoupper($r['course']) . ' / ' . $r['yearlvl']); ?></td>
        <td><?php echo e(implode(', ', ygu_codes($r['subjects']))); ?></td>
        <td class="center"><?php echo e($r['totalunits']); ?></td>
      </tr>
    <?php } ?>
    </tbody>
  </table>
  <?php } ?>
</div>

<div class="card table-wrap">
  <h2>Students who have not enrolled</h2>
  <?php if (!$notEnrolled) { ?><p class="empty">Every registered student has submitted an enrollment form.</p><?php } else { ?>
  <table class="table">
    <thead><tr><th>Student No.</th><th>Name</th><th>Program / Year</th></tr></thead>
    <tbody>
    <?php foreach ($notEnrolled as $s) { ?>
      <tr>
        <td><?php echo e($s['studnum']); ?></td>
        <td><?php echo e($s['lname'] . ', ' . $s['fname'] . ' ' . $s['minitial']); ?></td>
        <td><?php echo e(strtoupper($s['course']) . ' / ' . $s['yearlvl']); ?></td>
      </tr>
    <?php } ?>
    </tbody>
  </table>
  <?php } ?>
</div>

<style>@media print { .print-head { display: block !important; } }</style>

<?php include __DIR__ . '/../includes/footer.php'; ?>
