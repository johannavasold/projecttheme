<?php
/**
 * Partial: Bottom
 * ACF fields: bottom_title (text), bottom_text (text), bottom_cta (link)
 */

$title = get_sub_field('bottom_title') ?: 'You want to help?';
$text  = get_sub_field('bottom_text') ?: 'Go and sign our petition and stop cruelty against pigeons!';
$cta   = get_sub_field('bottom_cta');

$cta_url    = is_array($cta) && !empty($cta['url']) ? $cta['url'] : '';
$cta_title  = is_array($cta) && !empty($cta['title']) ? $cta['title'] : '';
$cta_target = is_array($cta) && !empty($cta['target']) ? $cta['target'] : '_self';
$cta_rel    = $cta_target === '_blank' ? 'noopener noreferrer' : '';
?>

<div class="bottom__inner">
  <h2 class="bottom__title"><?php echo esc_html($title); ?></h2>
  <p class="bottom__text"><?php echo esc_html($text); ?></p>

  <?php if ($cta_url): ?>
    <a
      class="bottom__cta"
      href="<?php echo esc_url($cta_url); ?>"
      target="<?php echo esc_attr($cta_target); ?>"
      rel="<?php echo esc_attr($cta_rel); ?>"
    >
      <?php echo esc_html($cta_title ?: __('petition', 'projecttheme')); ?>
    </a>
  <?php endif; ?>
</div>
