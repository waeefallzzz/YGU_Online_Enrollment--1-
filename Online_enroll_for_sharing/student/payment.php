<?php
session_start();
require __DIR__ . '/logcheck.php';
require __DIR__ . '/includes/conn.php';
require_once __DIR__ . '/../includes/lib.php';

$student = ygu_student($conn);
$enrollment = $student ? ygu_latest_enrollment($conn, $student['studnum']) : null;
if (!$enrollment || $enrollment['approved'] !== '1') {
    $_SESSION['flash'] = ['info', 'Payment details are available after the Registrar approves your enrollment.'];
    header('Location: myenrollment.php', true, 303);
    exit;
}

$codes = ygu_codes($enrollment['subjects']);
$courses = ygu_subjects_by_codes($conn, $codes);
$fees = ygu_fees($courses);
$canQuote = $codes && count($courses) === count($codes) && $fees['units'] === (int) $enrollment['totalunits'];
$role = 'student';
$pageTitle = 'Payment';
$activeNav = 'myenrollment.php';
include __DIR__ . '/../includes/header.php';
?>

<div class="page-head">
  <div><h1>Enrollment payment</h1><p>Enrollment reference #<?php echo e($enrollment['ID']); ?></p></div>
  <a class="btn-outline no-print" href="myenrollment.php">Back to My Courses</a>
</div>

<section class="card">
  <h2>Cashier instructions</h2>
  <p>Bring your student number and enrollment reference to the school Cashier. The Cashier will confirm the amount to pay and issue your official receipt.</p>
  <div class="kv-row"><span>Student number</span><strong><?php echo e($student['studnum']); ?></strong></div>
  <div class="kv-row"><span>Enrollment reference</span><strong>#<?php echo e($enrollment['ID']); ?></strong></div>
</section>

<?php if ($canQuote) { ?>
  <section class="card">
    <h2>Estimated fees</h2>
    <?php include __DIR__ . '/includes/fees.php'; ?>
  </section>
  <button type="button" class="btn btn-gold no-print" onclick="window.print()">Print payment summary</button>
<?php } else { ?>
  <p class="alert alert-info">Some course information has changed. Ask the Cashier to confirm your fees.</p>
<?php } ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
