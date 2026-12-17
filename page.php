<?php
/** Template: Default Page */
get_header(); ?>

<main id="main" class="site-main">
  <?php
  if (have_posts()) : while (have_posts()) : the_post();

    // ACF Flexible Content vorhanden?
    if (function_exists('have_rows') && have_rows('page_modules')) {
      $page_modules = get_field('page_modules');
      $has_intro_heading = false;
      if (is_array($page_modules)) {
        foreach ($page_modules as $module) {
          if (($module['acf_fc_layout'] ?? '') === 'intro' && !empty($module['title'])) {
            $has_intro_heading = true;
            break;
          }
        }
      }
      if (!$has_intro_heading) {
        the_title('<h1 class="visually-hidden">', '</h1>');
      }
      // Rendert alle Module der Seite
      get_template_part('templates/render', 'page-modules');
    } else {
      // Fallback: klassischer Editor-Inhalt
      echo '<section class="section py-5"><div class="container-lg">';
        the_title('<h1 class="mb-4">','</h1>');
        the_content();
      echo '</div></section>';
    }

  endwhile; endif;
  ?>
</main>

<?php get_footer(); ?>