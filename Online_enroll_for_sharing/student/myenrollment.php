<?php
session_start();
include('logcheck.php');
include('includes/conn.php');
require_once __DIR__ . '/../includes/lib.php';

$me = ygu_student($conn);
$enroll = $me ? ygu_latest_enrollment($conn, $me['studnum']) : null;
$flash = isset($_SESSION['flash']) ? $_SESSION['flash'] : null;
unset($_SESSION['flash']);

$role = 'student';
$pageTitle = 'My Courses';
include __DIR__ . '/../includes/header.php';
?>

<div class="page-head">
  <div>
    <h1>My courses</h1>
    <p>Your enrollment status, class schedule and estimated fees.</p>
  </div>
  <?php if ($enroll) { ?><button type="button" class="btn btn-ghost no-print" onclick="window.print()">Print</button><?php } ?>
</div>

<?php if ($flash) { ?><div class="alert alert-<?php echo e($flash[0]); ?>"><?php echo e($flash[1]); ?></div><?php } ?>

<?php if (!$me) { ?>
  <div class="card"><p class="empty">No student record is linked to your account. Please contact the Registrar.</p></div>

<?php } elseif (!$enroll) { ?>
  <div class="card status-card">
    <div>
      <div class="card-label">Enrollment status</div>
      <h2><span class="badge badge-none">Not enrolled</span></h2>
      <p>The Registrar has not recorded an enrollment for your account yet.</p>
    </div>
    <a class="btn btn-gold" href="enroll.php">Enroll in Courses</a>
  </div>

<?php } else {
    $badge = ygu_status($enroll['approved']);
    $codes = ygu_codes($enroll['subjects']);
    $subjects = ygu_subjects_by_codes($conn, $codes);
    $fees = ygu_fees($subjects);
    $messages = [
        '0' => 'Your enrollment form is waiting for the Registrar\'s review.',
        '1' => 'You are officially enrolled. Please settle your fees at the Cashier.',
        '2' => 'Your enrollment form was declined. You can submit a new course selection.',
    ];
?>
  <div class="card status-card">
    <div>
      <div class="card-label">Enrollment status</div>
      <h2><span class="badge badge-<?php echo e($badge[1]); ?>"><?php echo e($badge[0]); ?></span></h2>
      <p><?php echo e($messages[(string)$enroll['approved']] ?? ''); ?></p>
    </div>
    <?php if ($enroll['approved'] === '1') { ?>
      <a class="btn btn-gold no-print" href="payment.php">Proceed to Payment</a>
    <?php } elseif ($enroll['approved'] === '2') { ?>
      <a class="btn btn-gold no-print" href="enroll.php">Enroll in Courses</a>
    <?php } else { ?>
      <a class="btn btn-gold no-print" href="../contact.php">Contact the Registrar</a>
    <?php } ?>
  </div>

  <div class="card table-wrap">
    <h2>Class schedule</h2>
    <?php if (!$subjects) { ?><p class="empty">The courses on this form are no longer available.</p><?php } else { ?>
    <table class="table">
      <thead>
        <tr><th>Code</th><th>Course</th><th class="center">Units</th><th>Room</th><th>Day</th><th>Time</th><th>Instructor</th></tr>
      </thead>
      <tbody>
        <?php foreach ($subjects as $s) { ?>
        <tr>
          <td><strong><?php echo e($s['subjectcode']); ?></strong></td>
          <td><?php echo e($s['subjecttitle']); ?></td>
          <td class="center"><?php echo e($s['numofunits']); ?></td>
          <td><?php echo e($s['room'] !== '' ? $s['room'] : 'TBA'); ?></td>
          <td><?php echo e($s['day'] !== '' ? $s['day'] : 'TBA'); ?></td>
          <td><?php echo e($s['time'] !== '' ? $s['time'] : 'TBA'); ?></td>
          <td><?php echo e($s['instructor'] !== '' ? $s['instructor'] : 'TBA'); ?></td>
        </tr>
        <?php } ?>
        <tr class="total-row"><td colspan="2">Total units</td><td class="center"><?php echo $fees['units']; ?></td><td colspan="4"></td></tr>
      </tbody>
    </table>
    <?php } ?>
  </div>

  <div class="card">
    <h2>Estimated fees</h2>
    <?php if ($codes && count($subjects) === count($codes) && $fees['units'] === (int) $enroll['totalunits']) { ?>
      <?php include __DIR__ . '/includes/fees.php'; ?>
    <?php } else { ?>
      <p>Some course information has changed. Contact the Registrar to confirm your fees.</p>
    <?php } ?>
  </div>
<?php } ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
