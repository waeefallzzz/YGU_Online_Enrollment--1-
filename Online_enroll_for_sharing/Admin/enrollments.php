<?php
session_start();
include('logcheck.php');
include('includes/conn.php');
require_once __DIR__ . '/../includes/lib.php';
require_once __DIR__ . '/../includes/applications.php';
ygu_schema($conn);

$filter = (isset($_GET['status']) && in_array($_GET['status'], ['0', '1', '2'], true)) ? $_GET['status'] : null;
$back = 'enrollments.php' . ($filter !== null ? '?status=' . $filter : '');

/* Approve / decline / reopen an enrollment form */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!ygu_csrf_ok()) {
        $_SESSION['flash'] = ['error', 'Your session expired. Please try again.'];
    } else {
        $map = ['approve' => ['1', 'approved'], 'decline' => ['2', 'declined'], 'pending' => ['0', 'moved back to pending']];
        $action = $_POST['action'];
        $eid = (int)(isset($_POST['eid']) ? $_POST['eid'] : 0);
        if (isset($map[$action]) && $eid > 0) {
            $st = mysqli_prepare($conn, "UPDATE student_subject SET approved = ? WHERE ID = ?");
            mysqli_stmt_bind_param($st, 'si', $map[$action][0], $eid);
            mysqli_stmt_execute($st);
            mysqli_stmt_close($st);
            $_SESSION['flash'] = ['success', 'Enrollment form ' . $map[$action][1] . '.'];
        }
    }
    header('Location: ' . $back);
    exit;
}

$flash = isset($_SESSION['flash']) ? $_SESSION['flash'] : null;
unset($_SESSION['flash']);

$all = ygu_current_enrollments($conn);
$counts = ['all' => count($all), '0' => 0, '1' => 0, '2' => 0];
foreach ($all as $r) { if (isset($counts[$r['approved']])) { $counts[$r['approved']]++; } }
$rows = ($filter === null) ? $all : ygu_current_enrollments($conn, $filter);
$pendingApplications = ygu_pending_applications($conn, $filter === '0' ? 10 : 0);
$pendingCount = $counts['0'] + ($pendingApplications['count'] ?? 0);

$role = 'admin';
$pageTitle = 'Enrollments';
$extraHead = <<<'EOT'
<script src="js/jquery-1.7.min.js"></script>
<script src="js/jquery.dataTables.js"></script>
<script>
  $(document).ready(function () {
    if ($('#datatables').length) { $('#datatables').dataTable({ "sPaginationType": "full_numbers", "aaSorting": [[0, "asc"]] }); }
  });
</script>
EOT;
include __DIR__ . '/../includes/header.php';
?>

<div class="page-head">
  <div>
    <h1>Enrollments</h1>
    <p>Review new admission applications and each registered student's latest course enrollment form.</p>
  </div>
</div>

<?php if ($flash) { ?><div class="alert alert-<?php echo e($flash[0]); ?>"><?php echo e($flash[1]); ?></div><?php } ?>

<div class="tabs">
  <a href="enrollments.php" class="<?php echo $filter === null ? 'on' : ''; ?>">All course forms (<?php echo $counts['all']; ?>)</a>
  <a href="enrollments.php?status=0" class="<?php echo $filter === '0' ? 'on' : ''; ?>">Pending (<?php echo $pendingCount; ?>)</a>
  <a href="enrollments.php?status=1" class="<?php echo $filter === '1' ? 'on' : ''; ?>">Approved (<?php echo $counts['1']; ?>)</a>
  <a href="enrollments.php?status=2" class="<?php echo $filter === '2' ? 'on' : ''; ?>">Declined (<?php echo $counts['2']; ?>)</a>
</div>

<?php if ($filter === '0') { ?>
  <section class="card table-wrap">
    <?php include __DIR__ . '/includes/pending-applications.php'; ?>
  </section>
<?php } ?>

<div class="card table-wrap">
<?php if ($filter === '0') { ?><h2>Course enrollment forms</h2><?php } ?>
<?php if (!$rows) { ?>
  <p class="empty">No enrollment forms to show.</p>
<?php } else { ?>
  <table id="datatables" class="display">
    <thead>
      <tr>
        <th>Student No.</th><th>Student</th><th>Program / Year</th><th>Courses</th>
        <th>Units</th><th>Status</th><th>Action</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($rows as $r) {
        $badge = ygu_status($r['approved']); ?>
      <tr>
        <td><?php echo e($r['studentID']); ?></td>
        <td><?php echo e($r['fname'] . ' ' . $r['minitial'] . ' ' . $r['lname']); ?></td>
        <td><?php echo e(strtoupper($r['course']) . ' / ' . $r['yearlvl']); ?></td>
        <td><?php echo e(implode(', ', ygu_codes($r['subjects']))); ?></td>
        <td><?php echo e($r['totalunits']); ?></td>
        <td><span class="badge badge-<?php echo e($badge[1]); ?>"><?php echo e($badge[0]); ?></span></td>
        <td>
          <form method="POST" class="row-actions" action="<?php echo e($back); ?>">
            <?php echo ygu_csrf_field(); ?>
            <input type="hidden" name="eid" value="<?php echo (int)$r['eid']; ?>">
            <?php if ($r['approved'] == '0') { ?>
              <button class="btn-link ok" name="action" value="approve">Approve</button>
              <button class="btn-link no" name="action" value="decline" onclick="return confirm('Decline this enrollment form?');">Decline</button>
            <?php } else { ?>
              <button class="btn-link" name="action" value="pending" onclick="return confirm('Move this enrollment back to pending?');"><?php echo $r['approved'] == '1' ? 'Revoke' : 'Reopen'; ?></button>
            <?php } ?>
          </form>
        </td>
      </tr>
    <?php } ?>
    </tbody>
  </table>
<?php } ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
