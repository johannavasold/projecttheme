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

$mobile_image = '';
$mobile_image_class = '';
if (is_front_page()) {
  if (!isset($GLOBALS['projecttheme_mobile_fact_index'])) {
    $GLOBALS['projecttheme_mobile_fact_index'] = 0;
  }

  $mobile_fact_images = [
    get_template_directory_uri() . '/assets/images/mobile/home-fact-50.png',
    get_template_directory_uri() . '/assets/images/mobile/home-fact-monogamy.png',
    get_template_directory_uri() . '/assets/images/mobile/home-fact-orientation.png',
  ];
  $mobile_fact_index = min($GLOBALS['projecttheme_mobile_fact_index'], count($mobile_fact_images) - 1);
  $mobile_image = $mobile_fact_images[$mobile_fact_index];
  $mobile_image_class = ['home-fact-50', 'home-fact-monogamy', 'home-fact-orientation'][$mobile_fact_index];
  $GLOBALS['projecttheme_mobile_fact_index']++;
}

$fallback_image = get_template_directory_uri() . '/assets/images/facts-desktop.png';
?>

<div class="facts-desktop__inner">
  <div class="facts-desktop__visual">
    <?php if ($mobile_image): ?>
      <div class="facts-desktop__mobile-image-frame">
        <img
          class="facts-desktop__mobile-image facts-desktop__mobile-image--<?php echo esc_attr($mobile_image_class); ?>"
          src="<?php echo esc_url($mobile_image); ?>"
          alt=""
          loading="lazy"
          decoding="async"
        >
      </div>
    <?php endif; ?>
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
    <h2 class="facts-desktop__value">
      <?php echo esc_html($value); ?>
    </h2>
    <p class="facts-desktop__text">
      <?php echo esc_html($text); ?>
    </p>
  </div>
</div>
