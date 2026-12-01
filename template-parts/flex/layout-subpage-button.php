<?php
/**
 * Partial: Subpage button
 * ACF fields: subpage_label (text), subpage_link (link)
 */

$label = get_sub_field('subpage_label');
$link  = get_sub_field('subpage_link');

$label = $label ?: 'about us';
$url   = is_array($link) ? ($link['url'] ?? '') : '';
$title = is_array($link) ? ($link['title'] ?? '') : '';
$target = is_array($link) ? ($link['target'] ?: '_self') : '_self';

$fallback_image = get_template_directory_uri() . '/assets/images/subpage-button/subpage-button-export.png';

if ($url):
  ?>
  <a
    class="subpage-button"
    href="<?php echo esc_url($url); ?>"
    target="<?php echo esc_attr($target); ?>"
    <?php echo '_blank' === $target ? 'rel="noopener noreferrer"' : ''; ?>
    aria-label="<?php echo esc_attr($title ?: $label); ?>"
  >
    <img
      class="subpage-button__image"
      src="<?php echo esc_url($fallback_image); ?>"
      alt=""
      loading="lazy"
      decoding="async"
    />
    <span class="subpage-button__label"><?php echo esc_html($label); ?></span>
  </a>
<?php else: ?>
  <div class="subpage-button" aria-label="<?php echo esc_attr($label); ?>">
    <img
      class="subpage-button__image"
      src="<?php echo esc_url($fallback_image); ?>"
      alt=""
      loading="lazy"
      decoding="async"
    />
    <span class="subpage-button__label"><?php echo esc_html($label); ?></span>
  </div>
<?php endif; ?>
