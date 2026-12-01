<?php
session_start();
$role = 'public';
$pageTitle = 'Campus News';
$wide = true;
include __DIR__ . '/includes/header.php';
?>

<div class="page-banner">
  <div class="inner">
    <h1>Campus News</h1>
    <p>University updates on enrollment, campus services and degree programs.</p>
  </div>
</div>

<section class="section section-alt">
  <div class="inner">
    <?php foreach ($CAMPUS_NEWS as $story) { ?>
      <article class="card two-col news-story" id="<?php echo e($story['id']); ?>">
        <img class="campus-photo" src="<?php echo e($story['image']); ?>" alt="<?php echo e($story['alt']); ?>">
        <div>
          <h2><?php echo e($story['title']); ?></h2>
          <p><?php echo e($story['summary']); ?></p>
          <p><?php echo e($story['details']); ?></p>
          <a class="btn-outline" href="<?php echo e($story['link']); ?>"><?php echo e($story['link_label']); ?></a>
        </div>
      </article>
    <?php } ?>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
