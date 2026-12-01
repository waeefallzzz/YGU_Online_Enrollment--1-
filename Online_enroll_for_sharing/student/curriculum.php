<?php
session_start();
include('logcheck.php');
include('includes/conn.php');
require_once __DIR__ . '/../includes/lib.php';

$me = ygu_student($conn);
$course = $me ? $me['course'] : '';
$subjects = ygu_program_subjects($conn, $course);
$totalUnits = 0;
foreach ($subjects as $s) { $totalUnits += (int)$s['numofunits']; }

$role = 'student';
$pageTitle = 'Curriculum';
include __DIR__ . '/../includes/header.php';
?>

<div class="page-head">
  <div>
    <h1>Curriculum</h1>
    <p><?php echo e(ygu_course_name($course)); ?><?php echo $me ? ', year level ' . e($me['yearlvl']) : ''; ?></p>
  </div>
</div>

<div class="card table-wrap">
  <?php if (!$subjects) { ?>
    <p class="empty">No courses are listed for your program yet.</p>
  <?php } else { ?>
  <table class="table">
    <thead><tr><th>Code</th><th>Course</th><th>Description</th><th class="center">Units</th><th class="center">Lab</th><th class="center">Tutorial</th></tr></thead>
    <tbody>
      <?php foreach ($subjects as $s) { ?>
      <tr>
        <td><strong><?php echo e($s['subjectcode']); ?></strong></td>
        <td><?php echo e($s['subjecttitle']); ?></td>
        <td class="muted"><?php echo e($s['description'] !== '' ? $s['description'] : '-'); ?></td>
        <td class="center"><?php echo e($s['numofunits']); ?></td>
        <td class="center"><?php echo ((int)$s['islab'] === 1) ? 'Yes' : '-'; ?></td>
        <td class="center"><?php echo ((int)$s['istutorial'] === 1) ? 'Yes' : '-'; ?></td>
      </tr>
      <?php } ?>
      <tr class="total-row"><td colspan="3">Total units offered</td><td class="center"><?php echo $totalUnits; ?></td><td colspan="2"></td></tr>
    </tbody>
  </table>
  <?php } ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
