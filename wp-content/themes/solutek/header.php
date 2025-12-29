<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package solutek
 */
?>

<!doctype html>
<html <?php language_attributes();?>>
<head>
	<meta charset="<?php bloginfo( 'charset' );?>">
    <?php if ( is_singular() && pings_open( get_queried_object() ) ): ?>
    <?php endif;?>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head();?>
</head>

<body <?php body_class();?>>

    <?php wp_body_open();?>

    <?php
        $solutek_preloader = get_theme_mod( 'solutek_preloader', false );
        $solutek_cursor = get_theme_mod( 'solutek_cursor', false );
    ?>

    <?php if ( !empty( $solutek_preloader ) ): ?>
    <!-- Start Preloader -->
    <div class="loader-wrapper">
      <div class="loader"></div>
      <div class="loder-section left-section"></div>
      <div class="loder-section right-section"></div>
    </div>
    <!-- End Preloader -->
    <?php endif;?>

    <?php if ( !empty( $solutek_cursor ) ): ?>
    <!-- Start Curser Section Here -->
    <div class="curser"></div>
    <div class="curser2"></div>
    <!-- Ends Curser Section Here -->
    <?php endif;?>

    <?php do_action( 'solutek_header_style' );?>

    <!-- main-area -->
    <main class="main-area">

        <?php do_action( 'solutek_before_main_content' ); ?>