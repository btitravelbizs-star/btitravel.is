<?php
/**
 * Template Name: Northern Lights
 * Template Post Type: page
 */
get_header();
get_template_part( 'template-parts/sections/hero-static' );
?>

<!-- ============================================================
     NORTHERN LIGHTS — SPECIFIC SECTIONS
     ============================================================ -->

<?php
get_template_part( 'template-parts/sections/good-to-know' );
get_template_part( 'template-parts/sections/footer-gallery' );
get_template_part( 'template-parts/sections/tripadvisor' );
get_footer();
