<?php
session_start();
require_once __DIR__ . '/includes/lib.php';
$role = 'public';
$pageTitle = 'Admissions';
$wide = true;
include __DIR__ . '/includes/header.php';
?>

<div class="page-banner">
  <div class="inner">
    <div class="crumbs">Admissions</div>
    <h1>Admissions and Enrollment</h1>
    <p>Check the requirements and submit your application to <?php echo e($BRAND['name']); ?>.</p>
    <a class="btn btn-gold" href="apply.php">Apply online</a>
  </div>
</div>

<section class="section">
  <div class="inner two-col">
    <div>
      <h2 class="section-title">How to enroll</h2>
      <ol class="steps">
        <li><strong>Apply online</strong>Fill out the application form and upload your requirements. Save your reference number so you can follow up.</li>
        <li><strong>Take the entrance assessment</strong>The Admissions Office will schedule it after reviewing your documents.</li>
        <li><strong>Receive your portal account</strong>The Registrar creates your student account and gives you your username and password.</li>
        <li><strong>Select your courses</strong>Sign in, choose courses from your degree program, and submit them for the Registrar's approval.</li>
        <li><strong>Proceed to payment</strong>Once approved, open My Courses for your fee summary and Cashier instructions.</li>
      </ol>
    </div>
    <div>
      <div class="card">
        <h2>Requirements</h2>
        <p class="label">New students</p>
        <ul class="checklist">
          <li>Report card (Form 138)</li>
          <li>Certificate of good moral character</li>
          <li>PSA birth certificate</li>
          <li>Two 2x2 ID photos</li>
        </ul>
        <p class="label" style="margin-top:14px">Transferees (additional)</p>
        <ul class="checklist">
          <li>Transcript of records</li>
          <li>Honorable dismissal</li>
        </ul>
      </div>
      <div class="card">
        <h2>School fees</h2>
        <div class="kv-row"><span>Tuition (per unit)</span><strong>&#8369; 296</strong></div>
        <div class="kv-row"><span>Entrance fee</span><strong>&#8369; 2,050</strong></div>
        <div class="kv-row"><span>Internet</span><strong>&#8369; 150</strong></div>
        <div class="kv-row"><span>Miscellaneous</span><strong>&#8369; 50</strong></div>
        <div class="kv-row"><span>Laboratory subject</span><strong>&#8369; 1,500</strong></div>
        <div class="kv-row"><span>Tutorial subject</span><strong>&#8369; 1,500</strong></div>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt" id="faq">
  <div class="inner" style="max-width:860px">
    <h2 class="section-title">Frequently asked questions</h2>
    <details class="faq"><summary>How do I get my username and password?</summary><p>Your account is created by the Registrar's Office after your admission documents are accepted. Visit the office or contact them using the details on the Contact page.</p></details>
    <details class="faq"><summary>How do I change my username or password?</summary><p>Contact the Registrar's Office. An administrator can update your username or reset your password.</p></details>
    <details class="faq"><summary>How do I follow up on my application?</summary><p>Contact the Admissions Office with the reference number you received after submitting your documents.</p></details>
    <details class="faq"><summary>How do I change my courses?</summary><p>Contact the Registrar's Office for help updating pending or approved enrollment.</p></details>
    <details class="faq"><summary>How do I know my enrollment was approved?</summary><p>Open My Courses in the student portal to see your enrollment status.</p></details>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
