<?php
/**
 * Template Name: About Us
 * Template Post Type: page
 */
get_header();
get_template_part( 'template-parts/sections/hero-static' );
?>

<!-- ============================================================
     ABOUT-SPECIFIC SECTIONS
     Add sections here as the design is defined.
     ============================================================ -->

<?php
get_template_part( 'template-parts/sections/good-to-know' );
get_template_part( 'template-parts/sections/footer-gallery' );
get_template_part( 'template-parts/sections/tripadvisor' );
get_footer();
