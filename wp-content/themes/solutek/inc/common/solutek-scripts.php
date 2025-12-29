<?php

/**
 * solutek_scripts description
 * @return [type] [description]
 */
function solutek_scripts() {


    /**
     * ALL CSS FILES
    */
    wp_enqueue_style( 'solutek-fonts', solutek_fonts_url(), array(), '1.0.0' );
    if( is_rtl() ){
        wp_enqueue_style( 'bootstrap-rtl', SOLUTEK_THEME_CSS_DIR.'bootstrap.rtl.min.css', array() );
    }else{
        wp_enqueue_style( 'bootstrap', SOLUTEK_THEME_CSS_DIR.'bootstrap.min.css', array() );
    }
    wp_enqueue_style( 'owl-carousel', SOLUTEK_THEME_CSS_DIR . 'owl.carousel.min.css', [] );
    wp_enqueue_style( 'animate', SOLUTEK_THEME_CSS_DIR . 'animate.css', [] );
    wp_enqueue_style( 'animated-text', SOLUTEK_THEME_CSS_DIR . 'animated-text.css', [] );        
    wp_enqueue_style( 'all-min', SOLUTEK_THEME_CSS_DIR . 'all.min.css', [] );        
    wp_enqueue_style( 'flaticon', SOLUTEK_THEME_CSS_DIR . 'flaticon.css', [] );
    wp_enqueue_style( 'theme-default', SOLUTEK_THEME_CSS_DIR . 'theme-default.css', [] );
    wp_enqueue_style( 'meanmenu', SOLUTEK_THEME_CSS_DIR . 'meanmenu.min.css', [] );  
    wp_enqueue_style( 'odometer', SOLUTEK_THEME_CSS_DIR . 'odometer.css', [] );  
    wp_enqueue_style( 'owl-transitions', SOLUTEK_THEME_CSS_DIR . 'owl.transitions.css', [] );  
    wp_enqueue_style( 'bootstrap-icons', SOLUTEK_THEME_CSS_DIR . 'bootstrap-icons.css', [] );  
    wp_enqueue_style( 'venobox', SOLUTEK_THEME_VENOBOX_CSS_DIR . 'venobox.css', [] );       
    wp_enqueue_style( 'solutek-style', get_stylesheet_uri() );
    wp_enqueue_style( 'responsive', SOLUTEK_THEME_CSS_DIR . 'responsive.css', [] );
    wp_enqueue_style( 'solutek-update', SOLUTEK_THEME_CSS_DIR . 'solutek-update.css', [] );
    wp_enqueue_style( 'solutek-unit', SOLUTEK_THEME_CSS_DIR . 'solutek-unit.css', [] );
    if( is_rtl() ){
        wp_enqueue_style( 'solutek-rtl', SOLUTEK_THEME_CSS_DIR.'solutek-rtl.css', array() );
    }

    // ALL JS FILES
    wp_enqueue_script( 'modernizr', SOLUTEK_THEME_JS_DIR . 'vendor/modernizr-3.5.0.min.js', [ 'jquery' ], '', true );
    wp_enqueue_script( 'bootstrap', SOLUTEK_THEME_JS_DIR . 'bootstrap.min.js', [ 'jquery' ], '', true );        
    wp_enqueue_script( 'owl-carousel', SOLUTEK_THEME_JS_DIR . 'owl.carousel.min.js', [ 'jquery' ], '', true );  
    wp_enqueue_script( 'odometer', SOLUTEK_THEME_JS_DIR . 'odometer.js', [ 'jquery' ], '', true );    
    wp_enqueue_script( 'waypoints', SOLUTEK_THEME_JS_DIR . 'waypoints.min.js', [ 'jquery' ], '', true );
    wp_enqueue_script( 'wow', SOLUTEK_THEME_JS_DIR . 'wow.js', [ 'jquery' ], '', true );
    wp_enqueue_script( 'imagesloaded', SOLUTEK_THEME_JS_DIR . 'imagesloaded.pkgd.min.js', [ 'jquery' ], '', true );
    wp_enqueue_script( 'animated-text', SOLUTEK_THEME_JS_DIR . 'animated-text.js', [ 'jquery' ], '', true );
    wp_enqueue_script( 'venobox-min', SOLUTEK_THEME_VENOBOX_JS_DIR . 'venobox.min.js', [ 'jquery' ], '', true );
    wp_enqueue_script( 'isotope', SOLUTEK_THEME_JS_DIR . 'isotope.pkgd.min.js', [ 'jquery' ], '', true );
    wp_enqueue_script( 'meanmenu', SOLUTEK_THEME_JS_DIR . 'jquery.meanmenu.js', [ 'jquery' ], '', true );
    wp_enqueue_script( 'scrollUp', SOLUTEK_THEME_JS_DIR . 'jquery.scrollUp.js', [ 'jquery' ], '', true );
    wp_enqueue_script( 'barfiller', SOLUTEK_THEME_JS_DIR . 'jquery.barfiller.js', [ 'jquery' ], '', true );
    wp_enqueue_script( 'typed', SOLUTEK_THEME_JS_DIR . 'typed.js', [ 'jquery' ], '', true );
    wp_enqueue_script( 'vanilla-tilt', SOLUTEK_THEME_JS_DIR . 'vanilla-tilt.min.js', [ 'jquery' ], '', true );
    wp_enqueue_script( 'solutek-main', SOLUTEK_THEME_JS_DIR . 'theme.js', [ 'jquery' ], false, true );

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'solutek_scripts' );

/*
Register Fonts
*/
function solutek_fonts_url() {

    $font_url = '';

    /*
    Translators: If there are characters in your language that are not supported
    by chosen font(s), translate this to 'off'. Do not translate into your own language.
    */
    if ( 'off' !== _x( 'on', 'Google font: on or off', 'solutek' ) ) {
        $font_url = add_query_arg( 'family', 'Fira+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,500;1,600;1,700;1,800;1,900|Poppins:wght@400,500,600,700,800,900|Satisfy:wght@400,500,600,700,800,900' , "//fonts.googleapis.com/css");
    }
    return $font_url;
}

