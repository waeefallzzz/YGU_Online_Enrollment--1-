<?php
session_start();
require_once __DIR__ . '/includes/lib.php';
$role = 'public';
$pageTitle = 'About';
$wide = true;
include __DIR__ . '/includes/header.php';
?>

<div class="page-banner">
  <div class="inner">
    <div class="crumbs">About the university</div>
    <h1>About <?php echo e($BRAND['name']); ?></h1>
    <p><?php echo e($BRAND['motto']); ?>. A university built on excellence, integrity and service.</p>
  </div>
</div>

<section class="section">
  <div class="inner two-col">
    <div>
      <h2 class="section-title">Our story</h2>
      <p class="lead"><?php echo e($BRAND['name']); ?> was founded to give ambitious students a place where rigorous learning meets real-world practice.</p>
      <p>Our faculty guide students through demanding coursework, hands-on laboratory work and projects that connect the classroom to the community. We believe every student can rise to greatness with the right guidance, the right environment and the discipline to keep growing.</p>
      <p>Today the university offers degree programs in information technology and computer science. Prospective students can apply online, and enrolled students can view their subjects and academic standing in the student portal.</p>
    </div>
    <div class="card">
      <h2>At a glance</h2>
      <div class="kv-row"><span>Academic year</span><strong><?php echo e($BRAND['school_year']); ?></strong></div>
      <div class="kv-row"><span>Current term</span><strong><?php echo e($BRAND['semester']); ?></strong></div>
      <div class="kv-row"><span>Programs</span><strong>BSIT, BSCS</strong></div>
      <div class="kv-row"><span>Location</span><strong><?php echo e($BRAND['address']); ?></strong></div>
      <div class="kv-row"><span>Office hours</span><strong><?php echo e($BRAND['hours']); ?></strong></div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="inner">
    <div class="grid grid-2">
      <div class="tile"><div class="meta">Mission</div><p><?php echo e($BRAND['mission']); ?></p></div>
      <div class="tile"><div class="meta">Vision</div><p><?php echo e($BRAND['vision']); ?></p></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="inner">
    <h2 class="section-title">Core values</h2>
    <div class="tiles">
      <div class="tile"><h3>Excellence</h3><p>We hold ourselves to high academic standards and help every student reach theirs.</p></div>
      <div class="tile"><h3>Integrity</h3><p>We act honestly, take responsibility and earn trust through our work.</p></div>
      <div class="tile"><h3>Service</h3><p>We use what we learn to benefit our communities and the nation.</p></div>
    </div>
  </div>
</section>

<section class="section section-alt" id="facilities">
  <div class="inner">
    <h2 class="section-title">Campus and facilities</h2>
    <div class="grid grid-2">
      <article class="tile">
        <img class="campus-photo" src="assets/img/highlight_2.jpg" alt="Rows of bookshelves in a library" loading="lazy">
        <h3>Library and study commons</h3>
        <p>Use the library and study commons to work through course readings, review notes and prepare for exams. Study areas stay open longer during examination weeks.</p>
      </article>
      <article class="tile">
        <img class="campus-photo" src="assets/img/highlight_1.jpg" alt="Students attending a lecture" loading="lazy">
        <h3>Classrooms and computer laboratories</h3>
        <p>Air-conditioned classrooms and lecture rooms support lectures and discussion. In the computer laboratories, students apply what they learn through programming and networking exercises.</p>
      </article>
      <article class="tile">
        <img class="campus-photo" src="assets/img/highlight_3.jpg" alt="Graduates seated at a commencement ceremony" loading="lazy">
        <h3>Student life</h3>
        <p>The student center gives organizations a place to meet and plan activities. Students can also use the online portal to view their subjects and read announcements.</p>
      </article>
      <article class="tile">
        <img class="campus-photo" src="assets/img/hero.jpg" alt="University building facing a courtyard" loading="lazy">
        <h3>Visit the campus</h3>
        <p><?php echo e($BRAND['address']); ?></p>
        <p class="muted"><?php echo e($BRAND['hours']); ?></p>
        <a class="btn" href="contact.php">Contact us</a>
      </article>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
