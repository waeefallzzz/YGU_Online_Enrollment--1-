<?php
session_start();
include('conn.php');
require_once __DIR__ . '/includes/lib.php';
$role = 'public';
$pageTitle = 'Programs';
$wide = true;
include __DIR__ . '/includes/header.php';

$programs = [
    ['bsit', 'BSIT', 'Bachelor of Science in Information Technology',
     'Prepares students to design, build and maintain the information systems that organizations depend on.',
     ['Web and application development', 'Databases and file organization', 'Networking and system administration']],
    ['bscs', 'BSCS', 'Bachelor of Science in Computer Science',
     'Builds a strong theoretical and practical foundation in computing, algorithms and software engineering.',
     ['Algorithms and data structures', 'Programming languages and software design', 'Computational problem solving']],
];
?>

<div class="page-banner">
  <div class="inner">
    <div class="crumbs">Academics</div>
    <h1>Degree Programs</h1>
    <p>Compare the programs open for applications and explore other fields of study.</p>
  </div>
</div>

<section class="section">
  <div class="inner">
    <h2 class="section-title">Open for applications</h2>
    <div class="grid grid-2">
      <?php foreach ($programs as $p) {
          $st = mysqli_prepare($conn, "SELECT COUNT(*) FROM subjecttbl WHERE course_con = ?");
          mysqli_stmt_bind_param($st, 's', $p[0]);
          mysqli_stmt_execute($st);
          $cnt = (int)mysqli_fetch_row(mysqli_stmt_get_result($st))[0];
          mysqli_stmt_close($st);
      ?>
        <article class="tile">
          <div class="meta"><?php echo e($p[1]); ?> &middot; 4 years</div>
          <h3><?php echo e($p[2]); ?></h3>
          <p><?php echo e($p[3]); ?></p>
          <ul class="checklist">
            <?php foreach ($p[4] as $h) { ?><li><?php echo e($h); ?></li><?php } ?>
          </ul>
          <p class="muted" style="margin-top:14px"><?php echo $cnt; ?> course<?php echo $cnt === 1 ? '' : 's'; ?> in the catalog</p>
        </article>
      <?php } ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="inner">
    <h2 class="section-title">Other degree program examples</h2>
    <p>Explore what you could study in these fields. Online applications are open for BSIT and BSCS.</p>
    <div class="grid grid-2">
      <?php foreach ($EXAMPLE_DEGREE_PROGRAMS as [$id, $title, $description, $topics]) { ?>
        <article class="tile" id="<?php echo e($id); ?>">
          <h3><?php echo e($title); ?></h3>
          <p><?php echo e($description); ?></p>
          <ul class="checklist">
            <?php foreach ($topics as $topic) { ?><li><?php echo e($topic); ?></li><?php } ?>
          </ul>
        </article>
      <?php } ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="inner status-card">
    <div>
      <h2>Ready to take the next step?</h2>
      <p>See what you need to apply and how online enrollment works.</p>
    </div>
    <a class="btn" href="admissions.php">View admission steps</a>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
