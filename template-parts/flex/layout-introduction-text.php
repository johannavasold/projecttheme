<?php
/**
 * Partial: Introduction text
 * ACF fields: introduction_title (text), introduction_cta (link)
 */

$title = get_sub_field('introduction_title');
$cta   = get_sub_field('introduction_cta');

$cta_url    = is_array($cta) && !empty($cta['url']) ? $cta['url'] : '';
$cta_title  = is_array($cta) && !empty($cta['title']) ? $cta['title'] : '';
$cta_target = is_array($cta) && !empty($cta['target']) ? $cta['target'] : '_self';
$cta_rel    = $cta_target === '_blank' ? 'noopener noreferrer' : '';

$background_id = get_sub_field('introduction_background');
$background_url = $background_id ? wp_get_attachment_image_url($background_id, 'full') : '';
$background_style = $background_url
  ? ' style="background-image:url(' . esc_url($background_url) . ')"'
  : '';
$heading_tag = is_front_page() ? 'h1' : 'h2';
?>

<div class="introduction-text__inner"<?php echo $background_style; ?>>
  <?php if ($title): ?>
    <<?php echo tag_escape($heading_tag); ?> class="introduction-text__title">
      <?php echo esc_html($title); ?>
    </<?php echo tag_escape($heading_tag); ?>>
  <?php endif; ?>

  <?php if ($cta_url): ?>
    <a
      class="introduction-text__cta"
      href="<?php echo esc_url($cta_url); ?>"
      target="<?php echo esc_attr($cta_target); ?>"
      rel="<?php echo esc_attr($cta_rel); ?>"
    >
      <?php echo esc_html($cta_title ?: __('petition', 'projecttheme')); ?>
    </a>
  <?php endif; ?>
</div>
