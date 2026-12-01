<?php
session_start();
$allowDatabaseUnavailable = true;
include('conn.php');
require_once __DIR__ . '/includes/lib.php';

$role = 'public';
$pageTitle = 'Home';
$wide = true;
include __DIR__ . '/includes/header.php';

$studentCount = $conn ? (int)mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM studenttbl"))[0] : null;
$subjectCount = $conn ? (int)mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM subjecttbl"))[0] : null;
$announcements = $conn ? ygu_announcements($conn, 3) : [];
$upcoming = ygu_upcoming($CALENDAR, 4);
?>

<section class="hero-full">
  <div class="hero-content">
    <h1><?php echo e($BRAND['hero_title']); ?></h1>
    <p><?php echo e($BRAND['hero_text']); ?></p>
    <div class="hero-actions">
      <a class="pill" href="apply.php">Apply online</a>
      <a class="pill pill-ghost" href="<?php echo e($cta[1]); ?>"><?php echo e($cta[0] === 'My Portal' ? 'Go to my portal' : 'Student portal'); ?></a>
    </div>
  </div>
</section>

<div class="inner">
  <div class="quick">
    <a class="quick-card" href="admissions.php">
      <h3>Admissions</h3>
      <p>Requirements, enrollment steps and school fees.</p>
      <span class="quick-go">Learn more &rarr;</span>
    </a>
    <a class="quick-card" href="programs.php">
      <h3>Programs</h3>
      <p>Explore our computing degrees and other fields of study.</p>
      <span class="quick-go">View programs &rarr;</span>
    </a>
    <a class="quick-card" href="calendar.php">
      <h3>Academic Calendar</h3>
      <p>Enrollment periods, exams and holidays.</p>
      <span class="quick-go">See the calendar &rarr;</span>
    </a>
  </div>
</div>

<section class="section university-numbers" aria-labelledby="university-numbers-title">
  <div class="inner">
    <h2 id="university-numbers-title">University at a glance</h2>
    <dl class="university-numbers-list">
      <div class="university-numbers-lead">
        <dt>Students on record</dt>
        <dd><?php echo $studentCount === null ? '&mdash;' : number_format($studentCount); ?></dd>
      </div>
      <div><dt>Programs accepting applications</dt><dd>2</dd></div>
      <div><dt>Subjects offered</dt><dd><?php echo $subjectCount === null ? '&mdash;' : number_format($subjectCount); ?></dd></div>
      <div><dt>Online enrollment portal</dt><dd>24/7</dd></div>
    </dl>
  </div>
</section>

<section class="section section-alt">
  <div class="inner">
    <h2 class="section-title">Campus Highlights</h2>
    <div class="stories">
      <?php foreach ($CAMPUS_NEWS as $position => $story) { ?>
        <article class="story<?php echo $position === 0 ? ' story-main' : ''; ?>">
          <img src="<?php echo e($story['image']); ?>" alt="<?php echo e($story['alt']); ?>" loading="lazy">
          <h3><?php echo e($story['title']); ?></h3>
          <p><?php echo e($story['summary']); ?></p>
          <a class="btn-outline" href="news.php#<?php echo e($story['id']); ?>" aria-label="Read more about <?php echo e($story['title']); ?>">Read More</a>
        </article>
      <?php } ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="inner">
    <div class="two-col">
      <div>
        <h2 class="section-title">Announcements</h2>
        <?php if (!$conn) { ?>
          <p class="empty">Announcements are temporarily unavailable.</p>
        <?php } elseif (!$announcements) { ?>
          <p class="empty">No announcements have been posted yet.</p>
        <?php } foreach ($announcements as $a) { ?>
          <div class="announce">
            <div class="when"><?php echo e(date('M j, Y', strtotime($a['created_at']))); ?></div>
            <h3><?php echo e($a['title']); ?></h3>
            <p><?php echo e($a['body']); ?></p>
          </div>
        <?php } ?>
      </div>
      <div>
        <h2 class="section-title">Upcoming dates</h2>
        <?php if (!$upcoming) { ?>
          <p class="empty">No upcoming dates.</p>
        <?php } else { ?>
        <ul class="events">
          <?php foreach ($upcoming as $ev) { ?>
            <li>
              <span class="event-date"><?php echo e(ygu_date_range($ev[0], $ev[1])); ?></span>
              <span><span class="event-title"><?php echo e($ev[2]); ?></span><span class="tag tag-<?php echo e($ev[3]); ?>"><?php echo e($ev[3]); ?></span></span>
            </li>
          <?php } ?>
        </ul>
        <?php } ?>
        <p style="margin-top:16px"><a class="btn-outline" href="calendar.php">Full academic calendar</a></p>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="inner">
    <div class="grid grid-2">
      <div><h2 class="section-title">Mission</h2><p><?php echo e($BRAND['mission']); ?></p></div>
      <div><h2 class="section-title">Vision</h2><p><?php echo e($BRAND['vision']); ?></p></div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
