<?php
/**
 * Partial: Facts Desktop
 * ACF fields: facts_image (image id), facts_value (text), facts_text (text)
 */

$image_id = get_sub_field('facts_image');
$value    = get_sub_field('facts_value');
$text     = get_sub_field('facts_text');

$value = $value ?: '50 %';
$text  = $text ?: 'of all pigeons die during pigeon races.';

$fallback_image = get_template_directory_uri() . '/assets/images/facts-desktop.png';
?>

<div class="facts-desktop__inner">
  <div class="facts-desktop__visual">
    <?php if ($image_id): ?>
      <?php echo wp_get_attachment_image($image_id, 'large', false, [
        'class' => 'facts-desktop__image',
        'loading' => 'lazy',
        'decoding' => 'async',
        'alt' => '',
      ]); ?>
    <?php else: ?>
      <img
        class="facts-desktop__image"
        src="<?php echo esc_url($fallback_image); ?>"
        alt=""
        loading="lazy"
        decoding="async"
      />
    <?php endif; ?>
  </div>

  <div class="facts-desktop__content">
    <p class="facts-desktop__value">
      <?php echo esc_html($value); ?>
    </p>
    <p class="facts-desktop__text">
      <?php echo esc_html($text); ?>
    </p>
  </div>
</div>
