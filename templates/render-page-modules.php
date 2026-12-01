<?php
/**
 * Rendert die ACF Flexible-Content-Felder aus `page_modules`
 * Erwartet pro Layout ein Partial unter: /template-parts/flex/layout-*.php
 */

if (!function_exists('have_rows') || !have_rows('page_modules')) {
  return;
}

$inside_subpage_buttons = false;

while (have_rows('page_modules')) : the_row();

  $layout = get_row_layout();

  // Consecutive subpage-button layouts share one flex-row wrapper.
  if ($layout === 'subpage_button' && !$inside_subpage_buttons) {
    echo '<section class="subpage_buttons section py-5"><div class="container-lg"><div class="subpage-buttons__list">';
    $inside_subpage_buttons = true;
  } elseif ($layout !== 'subpage_button' && $inside_subpage_buttons) {
    echo '</div></div></section>';
    $inside_subpage_buttons = false;
  }

  // Section-Optionen 
  $opts = [
    'name'       => get_row_layout(),
    'container'  => get_sub_field('container') ?: 'container-lg',
    'padding_y'  => get_sub_field('padding_y') ?: 'py-5',
    'bg'         => get_sub_field('background') ?: 'none',
    'id'         => get_sub_field('id-anchor') ?: '',
    'show_on'    => get_sub_field('show-on') ?: 'everywhere',
  ];

  // Öffne Section-Hülle nur, wenn Helper existieren – sonst simple Wrapper
  if ($layout !== 'subpage_button') {
    if (function_exists('section_open')) {
      section_open($opts);
    } else {
      $name = $opts['name'];
      $id   = $opts['id'] ? ' id="'.esc_attr($opts['id']).'"' : '';
      $cont = $opts['container'];
      $py   = $opts['padding_y'];
      echo '<section'.$id.' class="'.$name.' '.$py.'">';
      if ($cont !== 'none') echo '<div class="'.$cont.'">';
    }
  }

  switch ($layout) {
    case 'intro':
      get_template_part('template-parts/flex/layout', 'intro'); break;

    case 'introduction_text':
      get_template_part('template-parts/flex/layout', 'introduction-text'); break;

    case 'introduction_text_inverse':
      get_template_part('template-parts/flex/layout', 'introduction-text-inverse'); break;

    case 'facts_desktop':
      get_template_part('template-parts/flex/layout', 'facts-desktop'); break;

    case 'text_1col':
      get_template_part('template-parts/flex/layout', 'text-1col'); break;

    case 'content':
      get_template_part('template-parts/flex/layout', 'content'); break;

    case 'petition_sheet':
      get_template_part('template-parts/flex/layout', 'petition-sheet'); break;

    case 'text_2col':
      get_template_part('template-parts/flex/layout', 'text-2col'); break;

    case 'text_3col':
      get_template_part('template-parts/flex/layout', 'text-3col'); break;

    case 'text_4col':
      get_template_part('template-parts/flex/layout', 'text-4col'); break;

    case 'text_left_image_right':
      get_template_part('template-parts/flex/layout', 'text-left-image-right'); break;

    case 'image_left_text_right':
      get_template_part('template-parts/flex/layout', 'image-left-text-right'); break;

    case 'image_slider':
      get_template_part('template-parts/flex/layout', 'image-slider'); break;

    case 'bildboxen':
      get_template_part('template-parts/flex/layout', 'bildboxen'); break;

    case 'galerie':
      get_template_part('template-parts/flex/layout', 'galerie'); break;

    case 'tabs':
      get_template_part('template-parts/flex/layout', 'tabs'); break;

    case 'akkordeon':
      get_template_part('template-parts/flex/layout', 'akkordeon'); break;

    case 'breaker':
      get_template_part('template-parts/flex/layout', 'breaker'); break;

    case 'code_editor':
      get_template_part('template-parts/flex/layout', 'code-editor'); break;

    case 'google_map':
      get_template_part('template-parts/flex/layout', 'google-map'); break;

    case 'project_highlight':
      get_template_part('template-parts/flex/layout', 'project-highlight'); break;

    case 'subpage_button':
      get_template_part('template-parts/flex/layout', 'subpage-button'); break;

    case 'nav_desktop':
      get_template_part('template-parts/flex/layout', 'nav-desktop'); break;

    case 'more_facts_desktop':
      get_template_part('template-parts/flex/layout', 'more-facts-desktop'); break;

    case 'bottom':
      get_template_part('template-parts/flex/layout', 'bottom'); break;

    case 'contact':
      get_template_part('template-parts/flex/layout', 'contact'); break;

    case 'contact_sheet':
      get_template_part('template-parts/flex/layout', 'contact-sheet'); break;
  }

  if ($layout !== 'subpage_button') {
    if (function_exists('section_close')) {
      section_close($opts);
    } else {
      if ($opts['container'] !== 'none') echo '</div>';
      echo '</section>';
    }
  }

endwhile;

if ($inside_subpage_buttons) {
  echo '</div></div></section>';
}