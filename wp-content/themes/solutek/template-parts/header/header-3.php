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

  $header_number_text = get_theme_mod( 'header_number_text', __( '+44 454 7800 112', 'solutek' ) );
  $header_email_text = get_theme_mod( 'header_email_text', __( 'infodesk@solutek.net', 'solutek' ) );
  $header_address_text = get_theme_mod( 'header_address_text', __( '1321 Gateway Atlantic City, Florida, 54012', 'solutek' ) );

  $defaults_menu = [
      [
          'link_text' => esc_html__( 'fa-facebook-f', 'solutek' ),
          'link_url'  => '#',
      ],
      [
          'link_text' => esc_html__( 'fa-twitter', 'solutek' ),
          'link_url'  => '#',
      ],
      [
          'link_text' => esc_html__( 'fa-linkedin-in', 'solutek' ),
          'link_url'  => '#',
      ], 
      [
          'link_text' => esc_html__( 'fa-pinterest-p', 'solutek' ),
          'link_url'  => '#',
      ],        
  ];
  $copyright_menu_repeater = get_theme_mod('copyright_menu_repeater' , $defaults_menu);

?>


<!--==================================================-->
<!-- Start solutek top header area -->
<!--==================================================-->
  <div class="top-header-area">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-lg-8">
          <div class="header-info">
            <ul>
            <?php if ( !empty( $header_address_text ) ): ?>
              <li><i class="bi bi-geo-alt-fill"></i><?php echo esc_html($header_address_text); ?></li>
              <?php endif; ?>
              <?php if ( !empty( $header_email_text ) ): ?>
              <li class="exam-gmail"><i class="bi bi-envelope"></i><?php echo esc_html($header_email_text); ?></li>
              <?php endif; ?>
              <?php if ( !empty( $header_number_text ) ): ?>
              <li><i class="bi bi-alarm"></i><?php echo esc_html($header_number_text); ?></li>
              <?php endif; ?>
            </ul>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="top-header-social-icon">
            <ul>
              <?php foreach ( $copyright_menu_repeater as $item ) : ?>
              <li><a href="<?php echo esc_url($item['link_url']); ?>"><i class="fab <?php echo esc_attr($item['link_text']); ?>"></i></a></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
<!--==================================================-->
<!-- End solutek top header area -->
<!--==================================================-->

<!--==================================================-->
<!-- Start solutek Main Menu Area -->
<!--==================================================-->
<div id="sticky-header" class="solutek_nav_manu style-three">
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
          <?php if ( !empty( $solutek_header_right_sidebar ) ): ?>
          <div class="sidebar-button">
            <a class="nav-btn navSidebar-button" href="#"><i class="fas fa-bars"></i></a> 
          </div>
          <?php endif; ?>
          <div class="solutek-btn">
            <a class="btn-2" href="<?php echo esc_url($header_button_link); ?>"><?php echo esc_html($header_button_text); ?></a>
          </div>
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
