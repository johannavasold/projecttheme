<?php
$headline = get_sub_field('headline');
$body     = get_sub_field('body');
?>
<div class="content__inner">
  <?php if ($headline): ?>
    <h2 class="content__title"><?php echo esc_html($headline); ?></h2>
  <?php endif; ?>

  <?php if ($body): ?>
    <div class="content__text rte">
      <?php echo wp_kses_post($body); ?>
    </div>
  <?php endif; ?>
</div>
