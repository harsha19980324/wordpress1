<?php

  /**
  * Template part for displaying header layout one
  *
  * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
  *
  * @package solutek
  */

  $solutek_header_right = get_theme_mod( 'solutek_header_right', false );
  $solutek_menu_col = $solutek_header_right ? 'col-lg-7' : 'col-lg-10 header_right_area';

  $header_button_text = get_theme_mod( 'header_button_text', __( 'Get A Quote Now', 'solutek' ) );
  $header_button_link = get_theme_mod( 'header_button_link', __( '#', 'solutek' ) );
  $solutek_header_right_sidebar = get_theme_mod( 'solutek_header_right_sidebar', true );
?>

  <!--==================================================-->
  <!-- Start solutek Main Menu Area -->
  <!--==================================================-->
  <div id="sticky-header" class="solutek_nav_manu style-two">
    <div class="container-fluid">
      <div class="row d-flex align-items-center">
        <div class="col-lg-2">
          <div class="logo">
            <?php solutek_header_logo(); ?>
            <?php solutek_header_sticky_logo(); ?>
          </div>
        </div>
        <div class="<?php echo esc_attr($solutek_menu_col); ?>">
          <nav class="solutek_menu">
            <?php solutek_header_menu(); ?>
          </nav>
        </div>
       <?php if ( !empty( $solutek_header_right ) ): ?>
        <div class="col-lg-3">
          <div class="header-menu-btn">
            <div class="solutek-btn">
              <a class="btn-2" href="<?php echo esc_url($header_button_link); ?>"><?php echo esc_html($header_button_text); ?></a>
            </div>
            <?php if ( !empty( $solutek_header_right_sidebar ) ): ?>
            <div class="sidebar-button">
              <a class="nav-btn navSidebar-button" href="#"><i class="fas fa-bars"></i></a> 
            </div>
            <?php endif; ?>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- solutek Mobile Menu Area -->
  <div class="mobile-menu-area sticky d-sm-block d-md-block d-lg-none ">
    <div class="mobile-menu">
      <nav class="solutek_menu">
        <?php solutek_header_menu(); ?>
      </nav>
    </div>
  </div>
  <!--==================================================-->
  <!-- End solutek Main Menu Area -->
  <!--==================================================-->

  <?php get_template_part( 'template-parts/header/header-side-info' ); ?>
