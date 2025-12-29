<?php

/**
 * Template part for displaying footer layout one
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package solutek
*/

// Footer Columns
$footer_columns = 0;
$footer_widgets = get_theme_mod( 'footer_widget_number', 4 );

for ( $num = 1; $num <= $footer_widgets; $num++ ) {
    if ( is_active_sidebar( 'footer-2-' . $num ) ) {
        $footer_columns++;
    }
}

switch ( $footer_columns ) {
case '1':
    $footer_class[1] = 'col-lg-4 col-md-6 col-sm-6';
    break;
case '2':
    $footer_class[1] = 'col-lg-4 col-md-6 col-sm-6';
    $footer_class[2] = 'col-lg-2 col-md-6 col-sm-6';
    break;
case '3':
    $footer_class[1] = 'col-lg-4 col-md-6 col-sm-6';
    $footer_class[2] = 'col-lg-2 col-md-6 col-sm-6';
    $footer_class[3] = 'col-lg-3 col-md-6 col-sm-6';
    break;
case '4':
    $footer_class[1] = 'col-lg-4 col-md-6 col-sm-6';
    $footer_class[2] = 'col-lg-2 col-md-6 col-sm-6';
    $footer_class[3] = 'col-lg-3 col-md-6 col-sm-6';
    $footer_class[4] = 'col-lg-3 col-md-6 col-sm-6';
    break;    
default:
    $footer_class = 'col-lg-4 col-md-6 col-sm-6';
    break;
}

  $solutek_footer2_address = get_template_directory_uri() . '/assets/images/address1.png';
  $solutek_footer2_address_image = get_theme_mod( 'solutek_footer2_address_image', $solutek_footer2_address );
  $solutek_footer2_newsletter_title2 = get_theme_mod( 'solutek_footer2_newsletter_title2', __( 'Elevating Customer Experience.', 'solutek' ) );
  $solutek_footer2_number = get_template_directory_uri() . '/assets/images/address2.png';
  $solutek_footer2_number_image = get_theme_mod( 'solutek_footer2_number_image', $solutek_footer2_number );
  $solutek_footer2_newsletter_title3 = get_theme_mod( 'solutek_footer2_newsletter_title3', __( '+44 920 090 505', 'solutek' ) );
  $solutek_footer_profile = get_template_directory_uri() . '/assets/images/footer-bg.png';
  $solutek_footer_profile_image = get_theme_mod( 'solutek_footer_profile_image', $solutek_footer_profile );
  $footer_button_text = get_theme_mod( 'footer_button_text', __( 'Privacy Policy', 'solutek' ) );
  $footer_button_link = get_theme_mod( 'footer_button_link', __( '#', 'solutek' ) );
  $footer_button_text2 = get_theme_mod( 'footer_button_text2', __( 'Supports', 'solutek' ) );
  $footer_button_link2 = get_theme_mod( 'footer_button_link2', __( '#', 'solutek' ) );
?>


<!--==================================================-->
<!-- Start Footer Area -->
<!--==================================================-->

<div class="address-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-12">
                <?php if ( !empty( $solutek_footer2_newsletter_title2 ) ): ?>
                <div class="address-box">
                    <div class="address-icon">
                        <img src="<?php print esc_url( $solutek_footer2_address_image );?>" alt="<?php print esc_attr__( 'Icon', 'solutek' );?>">
                    </div>
                    <div class="address-title">
                        <h3><?php echo wp_kses_post( $solutek_footer2_newsletter_title2 ); ?></h3>
                    </div>
                </div>
                <?php endif;?>
            </div>
            <div class="col-lg-6 col-md-12">
                <?php if ( !empty( $solutek_footer2_newsletter_title3 ) ): ?>
                <div class="address-box2">
                    <div class="address-icon">
                        <img src="<?php print esc_url( $solutek_footer2_number_image );?>" alt="<?php print esc_attr__( 'Icon', 'solutek' );?>">
                    </div>
                    <div class="solutek-btn">
                        <a ><?php echo wp_kses_post( $solutek_footer2_newsletter_title3 ); ?>
                            <div class="solutek-hover-btn hover-bx"></div>
                            <div class="solutek-hover-btn hover-bx2"></div>
                            <div class="solutek-hover-btn hover-bx3"></div>
                            <div class="solutek-hover-btn hover-bx4"></div>
                        </a>
                    </div>
                </div>
                <?php endif;?>
            </div>
        </div>
    </div>
</div>
<div class="footer-area" data-src="<?php print esc_url( $solutek_footer_profile_image );?>">
    <div class="container">
        <?php if ( is_active_sidebar( 'footer-2-1' ) OR is_active_sidebar( 'footer-2-2' ) OR is_active_sidebar( 'footer-2-3' ) OR is_active_sidebar( 'footer-2-4' )  ): ?>
        <div class="row footer">

        <?php
            if ( $footer_columns < 3 ) {
            print '<div class="col-lg-4 col-md-6 col-sm-6">';
            dynamic_sidebar( 'footer-2-1' );
            print '</div>';

            print '<div class="col-lg-2 col-md-6 col-sm-6">';
            dynamic_sidebar( 'footer-2-2' );
            print '</div>';

            print '<div class="col-lg-3 col-md-6 col-sm-6">';
            dynamic_sidebar( 'footer-2-3' );
            print '</div>';

            print '<div class="col-lg-3 col-md-6 col-sm-6">';
            dynamic_sidebar( 'footer-2-4' );
            print '</div>';                    

            } else {
                for ( $num = 1; $num <= $footer_columns; $num++ ) {
                    if ( !is_active_sidebar( 'footer-2-' . $num ) ) {
                        continue;
                    }
                    print '<div class="' . esc_attr( $footer_class[$num] ) . '">';
                    dynamic_sidebar( 'footer-2-' . $num );
                    print '</div>';
                }
            }
        ?>
        </div>
        <?php endif; ?>

        <div class="row copyright">
            <div class="col-lg-6 col-md-6 col-sm-6">
                <div class="-copyright-text">
                    <p><?php print solutek_copyright_text(); ?></p>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6">
                <div class="copyright-list">
                    <ul>
                        <?php if ( !empty( $footer_button_text ) ): ?>
                            <li><a href="<?php echo esc_html($footer_button_link); ?>"><?php echo esc_html($footer_button_text); ?></a></li>
                        <?php endif;?>
                        <?php if ( !empty( $footer_button_text2 ) ): ?>
                        <li><a href="<?php echo esc_html($footer_button_link2); ?>"><?php echo esc_html($footer_button_text2); ?></a></li>
                    <?php endif;?>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</div>

<!--==================================================-->
<!-- end solutek Footer Area -->
<!--==================================================-->


