<?php
// Home content included by student/studentindex.php.

$upcoming = ygu_upcoming($CALENDAR, 4);

$me = ygu_student($conn);
$first = ($me && trim($me['fname']) !== '') ? trim($me['fname']) : $_SESSION['username'];
$enroll = $me ? ygu_latest_enrollment($conn, $me['studnum']) : null;
$announcements = ygu_announcements($conn, 4);

$heroTitle  = 'Welcome back, ' . $first;
$heroText   = 'A.Y. ' . $BRAND['school_year'] . ', ' . $BRAND['semester'] . '. View your courses, follow your enrollment and read school announcements.';
$heroButton = 'Read more about the university';
$heroLink   = '../about.php';
$quick = [
    ['My Courses', 'See your courses, schedule and enrollment status.', 'myenrollment.php'],
    ['Curriculum', 'View the courses in your degree program.', 'curriculum.php'],
    ['My Profile',  'Review your personal and academic information.',        'studentprofile.php'],
];

if (!$enroll) {
    $badge = ['Not enrolled', 'none'];
    $line  = 'The Registrar has not recorded an enrollment for your account yet.';
    $btn   = $me ? ['Enroll in Courses', 'enroll.php'] : ['Contact the Registrar', '../contact.php'];
} else {
    $badge = ygu_status($enroll['approved']);
    $units = (int)$enroll['totalunits'];
    if ($enroll['approved'] == '1')     { $line = 'You are officially enrolled. Total units: ' . $units . '.'; $btn = ['Proceed to Payment', 'payment.php']; }
    elseif ($enroll['approved'] == '2') { $line = 'Your enrollment form was declined. You can submit a new course selection.'; $btn = ['Enroll in Courses', 'enroll.php']; }
    else                                { $line = 'Your enrollment form is being reviewed. Total units: ' . $units . '.'; $btn = ['View My Courses', 'myenrollment.php']; }
}
?>

<section class="hero-full">
  <div class="hero-content">
    <h1><?php echo e($heroTitle); ?></h1>
    <p><?php echo e($heroText); ?></p>
    <a class="pill" href="<?php echo e($heroLink); ?>"><?php echo e($heroButton); ?></a>
  </div>
</section>

<div class="inner">
  <div class="quick">
    <?php foreach ($quick as $q) { ?>
      <a class="quick-card" href="<?php echo e($q[2]); ?>">
        <h3><?php echo e($q[0]); ?></h3>
        <p><?php echo e($q[1]); ?></p>
        <span class="quick-go">Open &rarr;</span>
      </a>
    <?php } ?>
  </div>
</div>

<section class="section">
  <div class="inner">

    <div class="card status-card">
      <div>
        <div class="card-label">Enrollment status</div>
        <h2><span class="badge badge-<?php echo e($badge[1]); ?>"><?php echo e($badge[0]); ?></span></h2>
        <p><?php echo e($line); ?></p>
      </div>
      <a class="btn btn-gold" href="<?php echo e($btn[1]); ?>"><?php echo e($btn[0]); ?></a>
    </div>

    <div class="two-col" style="margin-top:16px">
      <div class="card">
        <h2>Announcements</h2>
        <?php if (!$announcements) { ?>
          <p class="empty">No announcements have been posted yet.</p>
        <?php } foreach ($announcements as $a) { ?>
          <div class="announce">
            <div class="when"><?php echo e(date('M j, Y', strtotime($a['created_at']))); ?></div>
            <h3><?php echo e($a['title']); ?></h3>
            <p><?php echo e($a['body']); ?></p>
          </div>
        <?php } ?>
      </div>
      <div class="card">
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
        <p style="margin:14px 0 0"><a class="btn-outline" href="enrollmentcalendar.php">Enrollment Calendar</a></p>
      </div>
    </div>

  </div>
</section>
