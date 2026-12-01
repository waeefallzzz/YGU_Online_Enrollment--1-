    <div class="public-menu">
      <nav class="inner public-nav" aria-label="Main navigation">
        <a href="<?php echo e($menuHome); ?>"<?php echo $current === $menuHome ? ' aria-current="page"' : ''; ?>><?php echo e($menuHomeLabel); ?></a>
        <?php foreach ($menuGroups as $group => $links) { ?>
          <details name="public-navigation">
            <summary<?php echo in_array($current, $links, true) ? ' class="current-group"' : ''; ?>><?php echo e($group); ?></summary>
            <ul>
              <?php foreach ($links as $label => $href) { ?>
                <li><a href="<?php echo e($href); ?>"<?php echo $href === $current ? ' aria-current="page"' : ''; ?>><?php echo e($label); ?></a></li>
              <?php } ?>
            </ul>
          </details>
        <?php } ?>
        <?php foreach ($menuLinks as $label => $href) { ?>
          <a href="<?php echo e($href); ?>"<?php echo $current === $href ? ' aria-current="page"' : ''; ?>><?php echo e($label); ?></a>
        <?php } ?>
      </nav>
    </div>
