</div><!-- #content -->

<?php
  $footer_pigeons_url = home_url( '/' );

  $footer_petition_page = get_page_by_path( 'petition' );
  if ( ! $footer_petition_page ) {
    $footer_petition_page = get_page_by_title( 'Petition', OBJECT, 'page' );
  }
  $footer_petition_url = $footer_petition_page
    ? get_permalink( $footer_petition_page )
    : home_url( '/petition/' );

  $footer_about_page = get_page_by_path( 'about-us' );
  if ( ! $footer_about_page ) {
    $footer_about_page = get_page_by_path( 'about' );
  }
  if ( ! $footer_about_page ) {
    $footer_about_page = get_page_by_title( 'About us', OBJECT, 'page' );
  }
  $footer_about_url = $footer_about_page
    ? get_permalink( $footer_about_page )
    : home_url( '/about-us/' );
  ?>

  <footer id="colophon" class="site-footer">
    <nav class="footer-subpages container-lg" aria-label="<?php esc_attr_e( 'Footer navigation', 'projecttheme' ); ?>">
      <a class="footer-subpage footer-subpage--pigeons" href="<?php echo esc_url( $footer_pigeons_url ); ?>">
        <img
          src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/footer/pigeons-star.png' ); ?>"
          alt="<?php esc_attr_e( 'Pigeons', 'projecttheme' ); ?>"
          width="374"
          height="368"
        >
        <span class="footer-subpage__label"><?php esc_html_e( 'pigeons', 'projecttheme' ); ?></span>
      </a>

      <a class="footer-subpage footer-subpage--petition" href="<?php echo esc_url( $footer_petition_url ); ?>">
        <img
          src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/footer/petition-star.png' ); ?>"
          alt="<?php esc_attr_e( 'Petition', 'projecttheme' ); ?>"
          width="356"
          height="370"
        >
        <span class="footer-subpage__label"><?php esc_html_e( 'petition', 'projecttheme' ); ?></span>
      </a>

      <a class="footer-subpage footer-subpage--about" href="<?php echo esc_url( $footer_about_url ); ?>">
        <img
          src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/footer/about-star.png' ); ?>"
          alt="<?php esc_attr_e( 'About us', 'projecttheme' ); ?>"
          width="395"
          height="408"
        >
        <span class="footer-subpage__label"><?php esc_html_e( 'about us', 'projecttheme' ); ?></span>
      </a>
    </nav>

    <nav class="footer-legal" aria-label="<?php esc_attr_e( 'Legal information', 'projecttheme' ); ?>">
      <a class="footer-legal__link" href="<?php echo esc_url( home_url( '/impressum/' ) ); ?>">
        <?php esc_html_e( 'Impressum', 'projecttheme' ); ?>
      </a>
      <span class="footer-legal__separator" aria-hidden="true">|</span>
      <a class="footer-legal__link" href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">
        <?php esc_html_e( 'Privacy Policy', 'projecttheme' ); ?>
      </a>
    </nav>
  </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
