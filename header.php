<!DOCTYPE HTML>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="profile" href="http://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">

  <?php
  $legal_page_header = is_page(array('impressum', 'privacy-policy')) ? ' is-inverted' : '';
  ?>
  <header id="masthead" class="site-header<?php echo esc_attr($legal_page_header); ?>">
    <div class="site-branding">
      <?php get_template_part( 'template-parts/components/logo' ); ?>

    </div><!-- .site-branding -->

    <nav id="site-navigation" class="main-navigation nav-desktop" aria-label="<?php esc_attr_e( 'Primary navigation', 'textdomaintomodify' ); ?>">
      <div class="nav-desktop__menu">
        <a class="nav-desktop__page-name" href="<?php echo esc_url( home_url( '/' ) ); ?>"<?php echo is_front_page() ? ' aria-current="page"' : ''; ?>>
          pigeons
        </a>
        <span class="nav-desktop__divider" aria-hidden="true"></span>
        <button
          class="menu-toggle"
          type="button"
          aria-controls="menu-main"
          aria-expanded="false"
        >
          <span class="menu-toggle-label"><?php esc_html_e( 'Menu', 'textdomaintomodify' ); ?></span>
          <span class="menu-toggle-icon" aria-hidden="true">
            <span></span><span></span><span></span>
          </span>
        </button>
        <?php
        wp_nav_menu(
          array(
            'theme_location' => 'menu-main',
            'menu_id'        => 'menu-main',
            'menu_class'     => 'main-menu',
            'container_class'=> 'main-menu-container',
            'fallback_cb'    => false,
          )
        );
        ?>
      </div>
    </nav><!-- #site-navigation -->
  </header><!-- #masthead -->

  <div id="content" class="site-content">
