<?php
/**
 * Partial: Frame 22
 * ACF fields: frame22_title (text), frame22_text (wysiwyg)
 */

$title = get_sub_field('frame22_title') ?: 'Our Mission';
$text  = get_sub_field('frame22_text') ?: '';
?>

<div class="frame-22__inner">
  <?php if ($title): ?>
    <h2 class="frame-22__title"><?php echo esc_html($title); ?></h2>
  <?php endif; ?>

  <?php if ($text): ?>
    <div class="frame-22__text rte"><?php echo wp_kses_post($text); ?></div>
  <?php endif; ?>
</div>
