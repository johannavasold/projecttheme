<?php
/**
 * Partial: More Facts Desktop
 * ACF fields: more_facts_title, more_facts_text
 */

$title = get_sub_field('more_facts_title') ?: 'PIGEON RACES';
$text  = get_sub_field('more_facts_text') ?: '';
?>

<div class="more-facts-desktop">
  <h2 class="more-facts-desktop__heading">
    <button
      class="more-facts-desktop__preview"
      type="button"
      aria-expanded="false"
    >
      <span class="more-facts-desktop__title"><?php echo esc_html($title); ?></span>
      <?php if ($text): ?>
        <span class="more-facts-desktop__text"><?php echo esc_html($text); ?></span>
      <?php endif; ?>
    </button>
  </h2>
</div>
