<?php
get_header();
?>

  <div id="primary" class="content-area">
    <main id="main" class="site-main">

      <?php
      if (have_posts() && !is_singular()) {
        $archive_title = get_the_archive_title();
        if (!$archive_title) {
          $archive_title = get_bloginfo('name');
        }
        echo '<h1 class="visually-hidden">' . esc_html(wp_strip_all_tags($archive_title)) . '</h1>';
      }
      while(have_posts()) : the_post();
      ?>

        <section>
          <?php the_title(is_singular() ? '<h1>' : '<h2 class="h1">', is_singular() ? '</h1>' : '</h2>'); ?>

          <?php
          the_content();
          ?>
        </section>

      <?php
      endwhile; // End of the loop.
      ?>

    </main><!-- #main -->
  </div><!-- #primary -->

<?php
get_footer();
