<?php

   /**
    * Template part for displaying header side information
    *
    * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
    *
    * @package solutek
   */

    $solutek_side_hide = get_theme_mod( 'solutek_side_hide', false );
    
    $solutek_extra_contact_title = get_theme_mod( 'solutek_extra_contact_title', __( 'Contact Us', 'solutek' ) );
    $solutek_contact_number = get_theme_mod( 'solutek_contact_number', __( '+44 454 7800 112', 'solutek' ) );
    $solutek_contact_mail = get_theme_mod( 'solutek_contact_mail', __( 'infotech@solutek.com', 'solutek' ) );
    $solutek_office_address = get_theme_mod( 'solutek_office_address', __( '50 Wall Street Suite, 44150 Ohio, United States', 'solutek' ) );

    // Newsletter
    $solutek_hide_newsletter = get_theme_mod( 'solutek_hide_newsletter', true );
    $solutek_extra_newsletter_title = get_theme_mod( 'solutek_extra_newsletter_title', __( 'Subscribe', 'solutek' ) );
    $solutek_extra_about_text = get_theme_mod( 'solutek_extra_about_text', __( 'At vero eos et accusamus et iusto odio as part dignissimos ducimus qui blandit.', 'solutek' ) );

    $solutek_sidebar_linkedin_url = get_theme_mod( 'solutek_sidebar_linkedin_url', __( '#', 'solutek' ) );
    $solutek_sidebar_twitter_url = get_theme_mod( 'solutek_sidebar_twitter_url', __( '#', 'solutek' ) );
    $solutek_sidebar_youtube_url = get_theme_mod( 'solutek_sidebar_youtube_url', __( '#', 'solutek' ) );
    $solutek_sidebar_slack_url = get_theme_mod( 'solutek_sidebar_slack_url', __( '#', 'solutek' ) );
?>

<?php if (!empty( $solutek_side_hide )) : ?>

<!--==================================================-->
    <!-- Start Main Side bar -->
<!--==================================================-->
    <div class="xs-sidebar-group info-group">
        <div class="xs-overlay xs-bg-black"></div>
        <div class="xs-sidebar-widget">
            <div class="sidebar-widget-container">
                <!-- widget button -->
                <div class="widget-heading">
                    <a href="#" class="close-side-widget">
                        <i class="far fa-times-circle"></i>
                    </a>
                </div>
                <div class="sidebar-textwidget">
                    <!-- Sidebar Info Content -->
                    <div class="sidebar-info-contents">
                        <div class="content-inner">
                            <div class="nav-logo">
                                <?php solutek_side_logo(); ?>
                            </div>
                            <!-- widget search -->
                            <div class="widget-search">
                                <div class="widget">
                                    <form method="get" action="<?php print esc_url( home_url( '/' ) );?>" >
                                        <input id="search2" type="text" name="s" placeholder="<?php print esc_attr__( 'Search', 'solutek' );?>" autocomplete="off" value="<?php print esc_attr( get_search_query() )?>">
                                        <button type="submit" class="icon">
                                            <i class="bi bi-search"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <!-- Widget wrapper End -->

                            <div class="product-category sidebar-info cs_side_header_box">
                                <!-- widget title -->
                                <h3 class="widget-title"><?php echo esc_html( $solutek_extra_contact_title ); ?></h3>

                                <ul class="list-style-sidebar">
                                    <?php if ( !empty( $solutek_contact_number ) ): ?>
                                    <li><i class="bi bi-telephone"></i><?php echo esc_html( $solutek_contact_number ) ?></li>
                                    <?php endif;?>
                                    <?php if ( !empty( $solutek_contact_mail ) ): ?>
                                    <li><i class="bi bi-envelope"></i><?php echo esc_html( $solutek_contact_mail ) ?></li>
                                    <?php endif;?>
                                    <?php if ( !empty( $solutek_office_address ) ): ?>
                                    <li><i class="bi bi-geo-alt"></i><?php echo wp_kses_post( $solutek_office_address ) ?></li>
                                    <?php endif;?>
                                </ul>
                            </div>

                            <?php if (!empty( $solutek_hide_newsletter )) : ?>
                            <div class="cs_side_header_box">
                                <!-- widget title -->
                                <h3 class="widget-title"><?php echo esc_html( $solutek_extra_newsletter_title ); ?></h3>
                                <div class="cs-newsletter cs-style1">
                                    <form action="#" class="cs-newsletter_form">
                                        <input type="email" class="cs-newsletter_input" placeholder="example@gmail.com" required="">
                                        <button class="cs-newsletter_btn"><span>Send</span></button>
                                    </form>
                                    <div class="cs-newsletter_text"><?php echo esc_html( $solutek_extra_about_text ) ?></div>
                                </div>
                            </div>
                            <?php endif;?>

                            <!-- Social icon -->
                            <div class="category-icon">
                                <!-- widget title -->
                                <h3 class="widget-title">Social List</h3>
                                <div class="follow-company-icon style-two">
                                    <?php if ( !empty( $solutek_sidebar_linkedin_url ) ): ?>
                                        <a href="<?php print esc_url( $solutek_sidebar_linkedin_url );?>"> <i class="fab fa-facebook-f"></i> </a>
                                    <?php endif;?>
                                    <?php if ( !empty( $solutek_sidebar_twitter_url ) ): ?>
                                    <a href="<?php print esc_url( $solutek_sidebar_twitter_url );?>"> <i class="fab fa-pinterest"></i> </a>
                                    <?php endif;?>
                                    <?php if ( !empty( $solutek_sidebar_youtube_url ) ): ?>
                                    <a href="<?php print esc_url( $solutek_sidebar_youtube_url );?>"> <i class="fab fa-instagram"> </i> </a>
                                    <?php endif;?>
                                    <?php if ( !empty( $solutek_sidebar_slack_url ) ): ?>
                                    <a href="<?php print esc_url( $solutek_sidebar_slack_url );?>"> <i class="fab fa-linkedin-in"></i> </a>
                                    <?php endif;?>
                                </div>
                            </div>
                            <!-- icon End -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!--==================================================-->
<!-- Start Main Side bar -->
<!--==================================================-->

<?php endif; ?>
