<?php
session_start();
require_once __DIR__ . '/includes/lib.php';
$role = 'public';
$pageTitle = 'Contact';
$wide = true;
include __DIR__ . '/includes/header.php';
?>

<div class="page-banner">
  <div class="inner">
    <div class="crumbs">Contact</div>
    <h1>Contact us</h1>
    <p>Our offices are happy to help with admissions, enrollment and student concerns.</p>
  </div>
</div>

<section class="section">
  <div class="inner">
    <div class="tiles">
      <div class="tile"><div class="meta">Address</div><p><?php echo e($BRAND['name']); ?><br><?php echo e($BRAND['address']); ?></p></div>
      <div class="tile"><div class="meta">Phone</div><p><?php echo e($BRAND['phone']); ?></p></div>
      <div class="tile"><div class="meta">Office hours</div><p><?php echo e($BRAND['hours']); ?></p></div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="inner two-col">
    <div>
      <h2 class="section-title">Offices</h2>
      <div class="card table-wrap">
        <table class="table">
          <thead><tr><th>Office</th><th>Handles</th><th>Email</th></tr></thead>
          <tbody>
            <tr><td>Admissions Office</td><td>Applications and requirements</td><td>admissions@ygu.example.com</td></tr>
            <tr><td>Registrar</td><td>Student accounts, enrollment and records</td><td><?php echo e($BRAND['email']); ?></td></tr>
            <tr><td>Cashier</td><td>Payment of school fees</td><td>cashier@ygu.example.com</td></tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class="card">
      <h2>Student portal help</h2>
      <p>Forgot your password or unable to log in? Visit the Registrar's Office with a valid school ID.</p>
      <a class="btn" href="login.php">Go to the portal</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
