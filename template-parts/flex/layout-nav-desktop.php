<?php
/**
 * Partial: Nav Desktop
 * ACF field: nav_page_name (text)
 */

$page_name = '';
if (function_exists('get_row_layout') && get_row_layout() === 'nav_desktop') {
  $page_name = get_sub_field('nav_page_name');
}

if (!$page_name) {
  $page_name = is_singular() ? get_the_title() : get_bloginfo('name');
}

$page_name = $page_name ?: __('Pigeons', 'textdomaintomodify');
?>
<nav id="site-navigation" class="main-navigation nav-desktop" aria-label="<?php esc_attr_e('Primary navigation', 'textdomaintomodify'); ?>">
  <button
    class="menu-toggle"
    type="button"
    aria-controls="menu-main"
    aria-expanded="false"
  >
    <span class="menu-toggle-label"><?php esc_html_e('Menu', 'textdomaintomodify'); ?></span>
    <span class="menu-toggle-icon" aria-hidden="true">
      <span></span><span></span><span></span>
    </span>
  </button>

  <div class="nav-desktop__menu">
    <a class="nav-desktop__page-name" href="<?php echo esc_url(home_url('/')); ?>"<?php echo is_front_page() ? ' aria-current="page"' : ''; ?>>pigeons</a>
    <span class="nav-desktop__divider" aria-hidden="true"></span>
    <?php
    wp_nav_menu([
      'theme_location' => 'menu-main',
      'menu_id'        => 'menu-main',
      'menu_class'     => 'main-menu',
      'container_class'=> 'main-menu-container',
      'fallback_cb'    => false,
    ]);
    ?>
  </div>
</nav>
