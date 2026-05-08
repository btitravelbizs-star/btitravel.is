<?php
/**
 * Template Name: Northern Lights
 * Template Post Type: page
 */
get_header();
get_template_part( 'template-parts/sections/hero-static' );
get_template_part( 'template-parts/sections/page-intro' );
get_template_part( 'template-parts/sections/page-bestsellers', null, [
    'limit'       => 0,
    'heading'     => 'Northern Lights Tours',
    'subheading'  => 'Chase the aurora with expert guides who know where to look.',
    'show_trust'  => true,
    'list_option' => 'bti_bokun_list_northern_lights',
] );
get_template_part( 'template-parts/sections/tripadvisor' );
// get_template_part( 'template-parts/sections/good-to-know' );
get_template_part( 'template-parts/sections/footer-gallery' );
get_footer();
