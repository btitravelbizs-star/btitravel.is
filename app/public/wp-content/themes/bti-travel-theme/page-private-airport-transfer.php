<?php
/**
 * Template Name: Private Airport Transfer
 * Template Post Type: page
 */
get_header();
get_template_part( 'template-parts/sections/hero-static' );
get_template_part( 'template-parts/sections/page-intro' );
get_template_part( 'template-parts/sections/page-bestsellers', null, [
    'limit'       => 0,
    'heading'     => 'Our Airport Transfer Tours',
    'subheading'  => 'Comfortable, punctual rides from Keflavík to anywhere in Iceland.',
    'show_trust'  => true,
    'list_option' => 'bti_bokun_list_airport_transfer',
] );
get_template_part( 'template-parts/sections/tripadvisor' );
// get_template_part( 'template-parts/sections/good-to-know' );
get_template_part( 'template-parts/sections/footer-gallery' );
get_footer();
