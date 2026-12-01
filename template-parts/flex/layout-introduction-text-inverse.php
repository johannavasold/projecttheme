<?php
/**
 * Partial: Introduction Text Inverse
 * ACF fields: inverse_title (text), inverse_cta (link)
 */

$title = get_sub_field('inverse_title');
$cta   = get_sub_field('inverse_cta');

$cta_url    = is_array($cta) && !empty($cta['url']) ? $cta['url'] : '';
$cta_title  = is_array($cta) && !empty($cta['title']) ? $cta['title'] : '';
$cta_target = is_array($cta) && !empty($cta['target']) ? $cta['target'] : '_self';
$cta_rel    = $cta_target === '_blank' ? 'noopener noreferrer' : '';

$background_id = get_sub_field('inverse_background');
$background_url = $background_id ? wp_get_attachment_image_url($background_id, 'full') : '';
$background_style = $background_url
  ? ' style="background-image:url(' . esc_url($background_url) . ')"'
  : '';
?>

<div class="introduction-text-inverse__inner"<?php echo $background_style; ?>>
  <?php if ($title): ?>
    <h2 class="introduction-text-inverse__title"><?php echo esc_html($title); ?></h2>
  <?php endif; ?>

  <?php if ($cta_url): ?>
    <a
      class="introduction-text-inverse__cta"
      href="<?php echo esc_url($cta_url); ?>"
      target="<?php echo esc_attr($cta_target); ?>"
      rel="<?php echo esc_attr($cta_rel); ?>"
    >
      <?php echo esc_html($cta_title ?: __('petition', 'projecttheme')); ?>
    </a>
  <?php endif; ?>
</div>
