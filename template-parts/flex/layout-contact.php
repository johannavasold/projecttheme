<?php
$title = get_sub_field('contact_title');
$text  = get_sub_field('contact_text');
?>
<div class="contact__inner">
  <?php if ($title): ?>
    <h2 class="contact__title"><?php echo esc_html($title); ?></h2>
  <?php endif; ?>

  <?php if ($text): ?>
    <div class="contact__text rte">
      <?php echo wp_kses_post($text); ?>
    </div>
  <?php endif; ?>
</div>
