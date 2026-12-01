
  </div><!-- #content -->

  <footer id="colophon" class="site-footer">
    <div class="footer-subpages container-lg">
      <a class="footer-subpage footer-subpage--pigeons" href="<?php echo esc_url( home_url( '/pigeons/' ) ); ?>">
        <img
          src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/footer/pigeons-star.png' ); ?>"
          alt="<?php esc_attr_e( 'Pigeons', 'projecttheme' ); ?>"
          width="374"
          height="368"
        >
        <span class="footer-subpage__label"><?php esc_html_e( 'pigeons', 'projecttheme' ); ?></span>
      </a>

      <a class="footer-subpage footer-subpage--petition" href="<?php echo esc_url( home_url( '/petition/' ) ); ?>">
        <img
          src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/footer/petition-star.png' ); ?>"
          alt="<?php esc_attr_e( 'Petition', 'projecttheme' ); ?>"
          width="356"
          height="370"
        >
        <span class="footer-subpage__label"><?php esc_html_e( 'petition', 'projecttheme' ); ?></span>
      </a>

      <a class="footer-subpage footer-subpage--about" href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">
        <img
          src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/footer/about-star.png' ); ?>"
          alt="<?php esc_attr_e( 'About us', 'projecttheme' ); ?>"
          width="395"
          height="408"
        >
        <span class="footer-subpage__label"><?php esc_html_e( 'about us', 'projecttheme' ); ?></span>
      </a>
    </div>
  </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
