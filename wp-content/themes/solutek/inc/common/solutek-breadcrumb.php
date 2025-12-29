<?php
/**
 * Breadcrumbs for solutek Theme.
 *
 * @package     solutek
 * @author      ThemeServices
 * @copyright   Copyright (c) 2022, ThemeServices
 * @link        https://themeforest.net/user/themeservices
 * @since       solutek 1.0.0
 */


function solutek_breadcrumb_func() {
    global $post;
    $breadcrumb_class = '';
    $breadcrumb_show = 1;

    if ( is_front_page() && is_home() ) {
        $title = get_theme_mod('breadcrumb_blog_title', __('Blog','solutek'));
        $breadcrumb_class = 'home_front_page';
    }
    elseif ( is_front_page() ) {
        $title = get_theme_mod('breadcrumb_blog_title', __('Blog','solutek'));
        $breadcrumb_show = 0;
    }
    elseif ( is_home() ) {
        if ( get_option( 'page_for_posts' ) ) {
            $title = get_the_title( get_option( 'page_for_posts') );
        }
    }
    elseif ( is_single() && 'post' == get_post_type() ) {
        $title = get_the_title();
    }
    elseif ( is_search() ) {
        $title = esc_html__( 'Search Results for : ', 'solutek' ) . get_search_query();
    }
    elseif ( is_404() ) {
        $title = esc_html__( 'Page not Found', 'solutek' );
    }
    elseif ( is_archive() ) {
        $title = get_the_archive_title();
    }
    else {
        $title = get_the_title();
    }

    $_id = get_the_ID();

    if ( is_single() && 'product' == get_post_type() ) {
        $_id = $post->ID;
    }
    elseif ( function_exists("is_shop") AND is_shop()  ) {
        $_id = wc_get_page_id('shop');
    }
    elseif ( is_home() && get_option( 'page_for_posts' ) ) {
        $_id = get_option( 'page_for_posts' );
    }

    $is_breadcrumb = function_exists( 'get_field' ) ? get_field( 'is_it_invisible_breadcrumb', $_id ) : '';
    if( !empty($_GET['s']) ) {
      $is_breadcrumb = null;
    }

    if ( empty( $is_breadcrumb ) && $breadcrumb_show == 1 ) {

        $bg_img_from_page = function_exists('get_field') ? get_field('breadcrumb_background_image',$_id) : '';
        $hide_bg_img = function_exists('get_field') ? get_field('hide_breadcrumb_background_image',$_id) : '';

        // get_theme_mod
        $bg_img = get_theme_mod( 'breadcrumb_bg_img' );
        $bg_color = get_theme_mod( 'solutek_breadcrumb_bg_color' );
        $breadcrumb_info_switch = get_theme_mod( 'breadcrumb_info_switch', true );

        if ( $hide_bg_img && empty($_GET['s']) ) {
            $bg_img = '';
        } else {
            $bg_img = !empty( $bg_img_from_page ) ? $bg_img_from_page['url'] : $bg_img;
        }
    ?>

    <!-- Start Hero -->
    <div class="cs-page_heading cs-style1 cs-center text-center cs-bg <?php print esc_attr( $breadcrumb_class );?>" data-src="<?php print esc_attr($bg_img);?>" data-bg-color="<?php print esc_attr( $bg_color );?>">
        <div class="container">
            <?php if (!empty($breadcrumb_info_switch)) : ?>
            <div class="cs-page_heading_in">
                <h1 class="cs-page_title cs-font_50 cs-white"><?php echo wp_kses_post( $title ); ?></h1>
                <nav aria-label="breadcrumb" class="breadcrumb">
                    <?php if(function_exists('bcn_display')) {
                        bcn_display();
                    } ?>
                </nav>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <!-- End Hero -->

    <?php
    }
}

add_action( 'solutek_before_main_content', 'solutek_breadcrumb_func' );
