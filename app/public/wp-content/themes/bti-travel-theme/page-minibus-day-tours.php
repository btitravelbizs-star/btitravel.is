<?php
/**
 * Template Name: Mini Bus Day Tours
 * Template Post Type: page
 */
get_header();
get_template_part( 'template-parts/sections/hero-static' );
get_template_part( 'template-parts/sections/page-intro' );
get_template_part( 'template-parts/sections/page-bestsellers', null, [
    'limit'       => 0,
    'heading'     => 'Our Day Tour Bestsellers',
    'subheading'  => 'Small groups, maximum adventure — Iceland on your terms.',
    'show_trust'  => true,
    'list_option' => 'bti_bokun_list_minibus',
] );
get_template_part( 'template-parts/sections/tripadvisor' );
// get_template_part( 'template-parts/sections/good-to-know' );
get_template_part( 'template-parts/sections/footer-gallery' );
get_footer();
