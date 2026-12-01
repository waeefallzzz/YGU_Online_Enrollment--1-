<div class="kv-row"><span>Tuition (<?php echo $fees['units']; ?> units x &#8369; 296)</span><strong>&#8369; <?php echo number_format($fees['tuition'], 2); ?></strong></div>
<div class="kv-row"><span>Entrance, internet and miscellaneous</span><strong>&#8369; <?php echo number_format($fees['fixed'], 2); ?></strong></div>
<?php if ($fees['extras'] > 0) { ?>
  <div class="kv-row"><span>Laboratory / tutorial fees</span><strong>&#8369; <?php echo number_format($fees['extras'], 2); ?></strong></div>
<?php } ?>
<div class="kv-row"><strong>Total</strong><strong>&#8369; <?php echo number_format($fees['total'], 2); ?></strong></div>
