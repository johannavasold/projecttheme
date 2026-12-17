<?php

get_header();

?>

  <div id="primary" class="content-area">
    <main id="main" class="site-main">

      <section>
        <h1 class="visually-hidden"><?php esc_html_e('Page not found','textdomaintomodify'); ?></h1>
        <p>
            <?php esc_attr_e('Error 404, Ooops ! Cette test page n’existe pas !','textdomaintomodify'); ?>
        </p>
      </section>

    </main><!-- #main -->
  </div><!-- #primary -->

<?php
get_footer();
