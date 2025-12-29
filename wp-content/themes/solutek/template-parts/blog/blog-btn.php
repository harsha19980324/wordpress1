<?php

/**
 * Template part for displaying post btn
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package solutek
 */

$solutek_blog_btn = get_theme_mod('solutek_blog_btn', __( 'Read More', 'solutek' ) );
$solutek_blog_btn_switch = get_theme_mod( 'solutek_blog_btn_switch', true );

?>

<?php if ( !empty( $solutek_blog_btn_switch ) ): ?>  
  <div class="solutek-btn">
    <a href="<?php the_permalink(); ?>"><?php print esc_html($solutek_blog_btn); ?>
      <div class="solutek-hover-btn hover-bx"></div>
      <div class="solutek-hover-btn hover-bx2"></div>
      <div class="solutek-hover-btn hover-bx3"></div>
      <div class="solutek-hover-btn hover-bx4"></div>
      <i class="bi bi-arrow-right right-btn-blg"></i>
    </a>
  </div>
<?php endif;?>