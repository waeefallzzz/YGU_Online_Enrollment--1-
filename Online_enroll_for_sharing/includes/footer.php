<?php
/* Shared footer. Closes the <main> opened in header.php. */
require_once __DIR__ . '/brand.php';
?>
</main>

<footer class="footer">
  <div class="inner footer-grid">
    <div>
      <div class="footer-name"><?php echo e($BRAND['name']); ?></div>
      <p><?php echo e($BRAND['tagline']); ?></p>
      <p class="footer-dim"><?php echo e($BRAND['address']); ?></p>
    </div>
    <div>
      <h4>Quick links</h4>
      <?php if (isset($nav)) { foreach ($nav as $label => $href) { ?>
        <a href="<?php echo e($href); ?>"><?php echo e($label); ?></a>
      <?php } } ?>
    </div>
    <div>
      <h4>Contact</h4>
      <p><?php echo e($BRAND['email']); ?></p>
      <p><?php echo e($BRAND['phone']); ?></p>
      <p class="footer-dim"><?php echo e($BRAND['hours']); ?></p>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="inner">&copy; <?php echo date('Y'); ?> <?php echo e($BRAND['name']); ?> &middot; <?php echo e($BRAND['motto']); ?></div>
  </div>
</footer>

</body>
</html>
