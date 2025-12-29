<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package solutek
 */
?>

    </main>
    <!-- main-area-end -->

    <?php
        $solutek_backtotop = get_theme_mod( 'solutek_backtotop', false );
    ?>
    <?php if ( !empty( $solutek_backtotop ) ): ?>
    <!-- Start scrollup section Area -->
    <div class="scroll-area">
        <div class="top-wrap">
            <div class="go-top-btn-wraper">
                <div class="go-top go-top-button">
                    <i class="fas fa-arrow-up"></i>
                    <i class="fas fa-arrow-up"></i>
                </div>
            </div>
        </div>
    </div>
    <!-- Start scrollup section Area -->
    <?php endif;?>

    <?php
        do_action( 'solutek_footer_style' );
        wp_footer();?>
    </body>
</html>
