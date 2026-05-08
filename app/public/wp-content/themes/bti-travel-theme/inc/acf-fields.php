<?php
/**
 * BTI Travel – ACF Field Groups
 *
 * Registers all field groups programmatically so they are version-controlled.
 * Clients edit values in wp-admin; you control layout in PHP templates.
 *
 * Field groups:
 *   1. Hero Section (Static)     — all main page templates
 *   2. Good To Know              — all main page templates
 *   3. Footer Gallery            — all main page templates
 *   4. Page Intro Section        — all main page templates
 *   5. Single Tour Fields        — tour post type
 */

if ( ! defined( 'ABSPATH' ) ) exit;
if ( ! function_exists( 'acf_add_local_field_group' ) ) return;

// ── Shared location rules: all main page templates ────────────
$main_templates = [
    'page-about.php',
    'page-private-tours.php',
    'page-tailor-made-tours.php',
    'page-minibus-day-tours.php',
    'page-northern-lights.php',
    'page-private-airport-transfer.php',
];

// Build OR location rules (one array per template = OR condition)
$main_location = array_map( fn( $tpl ) => [
    [ 'param' => 'page_template', 'operator' => '==', 'value' => $tpl ],
], $main_templates );

// Other pages also get a hero (but not the common sections)
$all_page_templates   = array_merge( $main_templates, [
    'page-faq.php',
    'page-cancellation.php',
    'page-cookies.php',
] );
$all_pages_location = array_map( fn( $tpl ) => [
    [ 'param' => 'page_template', 'operator' => '==', 'value' => $tpl ],
], $all_page_templates );


// ── 1. Hero Section (Static) ──────────────────────────────────
acf_add_local_field_group( [
    'key'      => 'group_bti_hero_static',
    'title'    => 'Hero Section',
    'fields'   => [
        [
            'key'           => 'field_hero_bg_image',
            'label'         => 'Background Image',
            'name'          => 'hero_bg_image',
            'type'          => 'image',
            'return_format' => 'array',
            'preview_size'  => 'medium',
            'instructions'  => 'Full-width background photo for the hero banner.',
        ],
        [
            'key'          => 'field_hero_badge',
            'label'        => 'Badge / Eyebrow Text',
            'name'         => 'hero_badge',
            'type'         => 'text',
            'instructions' => 'Optional label shown above the heading (e.g. "PRIVATE TOURS").',
        ],
        [
            'key'          => 'field_hero_heading',
            'label'        => 'Heading',
            'name'         => 'hero_heading',
            'type'         => 'text',
            'required'     => 1,
        ],
        [
            'key'   => 'field_hero_subheading',
            'label' => 'Subheading',
            'name'  => 'hero_subheading',
            'type'  => 'textarea',
            'rows'  => 3,
        ],
        [
            'key'   => 'field_hero_cta_label',
            'label' => 'Button Label',
            'name'  => 'hero_cta_label',
            'type'  => 'text',
        ],
        [
            'key'   => 'field_hero_cta_url',
            'label' => 'Button URL',
            'name'  => 'hero_cta_url',
            'type'  => 'url',
        ],
    ],
    'location'       => $all_pages_location,
    'menu_order'     => 10,
    'position'       => 'normal',
    'style'          => 'seamless',
    'label_placement' => 'top',
] );


// ── 2. Good To Know ───────────────────────────────────────────
acf_add_local_field_group( [
    'key'    => 'group_bti_good_to_know',
    'title'  => 'Good To Know',
    'fields' => [
        [
            'key'           => 'field_gtk_heading',
            'label'         => 'Section Heading',
            'name'          => 'gtk_heading',
            'type'          => 'text',
            'default_value' => 'GOOD TO KNOW',
        ],
        [
            'key'        => 'field_gtk_items',
            'label'      => 'Items',
            'name'       => 'gtk_items',
            'type'       => 'repeater',
            'min'        => 1,
            'max'        => 8,
            'layout'     => 'block',
            'button_label' => 'Add Item',
            'sub_fields' => [
                [
                    'key'           => 'field_gtk_icon',
                    'label'         => 'Icon',
                    'name'          => 'gtk_icon',
                    'type'          => 'image',
                    'return_format' => 'array',
                    'preview_size'  => 'thumbnail',
                    'instructions'  => 'SVG or PNG icon (48×48 recommended).',
                ],
                [
                    'key'      => 'field_gtk_title',
                    'label'    => 'Title',
                    'name'     => 'gtk_title',
                    'type'     => 'text',
                    'required' => 1,
                ],
                [
                    'key'   => 'field_gtk_body',
                    'label' => 'Description',
                    'name'  => 'gtk_body',
                    'type'  => 'textarea',
                    'rows'  => 3,
                ],
            ],
        ],
    ],
    'location'       => $main_location,
    'menu_order'     => 20,
    'position'       => 'normal',
    'style'          => 'seamless',
] );


// ── 3. Footer Gallery ─────────────────────────────────────────
acf_add_local_field_group( [
    'key'    => 'group_bti_footer_gallery',
    'title'  => 'Footer Gallery',
    'fields' => [
        [
            'key'           => 'field_fg_images',
            'label'         => 'Gallery Images',
            'name'          => 'fg_images',
            'type'          => 'gallery',
            'return_format' => 'array',
            'preview_size'  => 'medium',
            'instructions'  => 'Photos shown in the image strip above the footer.',
            'min'           => 1,
        ],
    ],
    'location'   => $main_location,
    'menu_order' => 30,
    'position'   => 'normal',
    'style'      => 'seamless',
] );


// ── 5. Page Intro Section ─────────────────────────────────────
acf_add_local_field_group( [
    'key'    => 'group_bti_page_intro',
    'title'  => 'Page Intro Section',
    'fields' => [
        [
            'key'          => 'field_intro_eyebrow',
            'label'        => 'Eyebrow / Badge',
            'name'         => 'intro_eyebrow',
            'type'         => 'text',
            'instructions' => 'Small uppercase label above the heading (e.g. "COMFORTABLE RIDE").',
        ],
        [
            'key'      => 'field_intro_heading',
            'label'    => 'Heading',
            'name'     => 'intro_heading',
            'type'     => 'text',
            'required' => 1,
        ],
        [
            'key'          => 'field_intro_subheading',
            'label'        => 'Sub Heading',
            'name'         => 'intro_subheading',
            'type'         => 'text',
            'instructions' => 'Optional secondary heading shown beneath the main heading.',
        ],
        [
            'key'   => 'field_intro_body',
            'label' => 'Body Text',
            'name'  => 'intro_body',
            'type'  => 'wysiwyg',
            'tabs'  => 'all',
            'toolbar' => 'basic',
            'media_upload' => 0,
        ],
        [
            'key'           => 'field_intro_image',
            'label'         => 'Media Image',
            'name'          => 'intro_image',
            'type'          => 'image',
            'return_format' => 'array',
            'preview_size'  => 'medium',
            'instructions'  => 'Photo shown in the right-hand media card.',
        ],
        [
            'key'          => 'field_intro_card_title',
            'label'        => 'Media Card Title',
            'name'         => 'intro_card_title',
            'type'         => 'text',
            'instructions' => 'Headline overlaid on the media card. Falls back to the main heading if blank.',
        ],
        [
            'key'   => 'field_intro_cta_label',
            'label' => 'CTA Button Label',
            'name'  => 'intro_cta_label',
            'type'  => 'text',
        ],
        [
            'key'           => 'field_intro_cta_url',
            'label'         => 'CTA Button Link',
            'name'          => 'intro_cta_url',
            'type'          => 'page_link',
            'post_type'     => [ 'page' ],
            'allow_null'    => 1,
            'allow_archives'=> 0,
            'multiple'      => 0,
            'return_format' => 'url',
            'instructions'  => 'Pick an internal page for the CTA button.',
        ],
    ],
    'location'       => $main_location,
    'menu_order'     => 15,
    'position'       => 'normal',
    'style'          => 'seamless',
    'label_placement' => 'top',
] );


// ── 6. Single Tour Fields ─────────────────────────────────────
acf_add_local_field_group( [
    'key'    => 'group_bti_single_tour',
    'title'  => 'Tour Details',
    'fields' => [
        [
            'key'          => 'field_tour_bokun_id',
            'label'        => 'Bokun Activity ID',
            'name'         => 'tour_bokun_id',
            'type'         => 'number',
            'instructions' => 'Numeric ID from Bokun — used to embed the booking widget.',
        ],
        [
            'key'           => 'field_tour_gallery',
            'label'         => 'Photo Gallery',
            'name'          => 'tour_gallery',
            'type'          => 'gallery',
            'return_format' => 'array',
            'preview_size'  => 'medium',
            'instructions'  => 'Up to 5 images shown in the tour photo grid.',
            'min'           => 1,
            'max'           => 5,
        ],
        [
            'key'          => 'field_tour_start_info',
            'label'        => 'Start / Meeting Point',
            'name'         => 'tour_start_info',
            'type'         => 'text',
            'instructions' => 'e.g. "Hotel pick-up 08:00 – Reykjavík"',
        ],
        [
            'key'          => 'field_tour_season',
            'label'        => 'Season / Availability',
            'name'         => 'tour_season',
            'type'         => 'text',
            'instructions' => 'e.g. "Year-round" or "November – March"',
        ],
        [
            'key'          => 'field_tour_price_range',
            'label'        => 'Price Range Label',
            'name'         => 'tour_price_range',
            'type'         => 'text',
            'instructions' => 'Display string, e.g. "From ISK 24,900 per person".',
        ],
        [
            'key'    => 'field_tour_tab_overview',
            'label'  => 'Tab: Overview',
            'name'   => 'tour_tab_overview',
            'type'   => 'wysiwyg',
            'tabs'   => 'all',
            'toolbar' => 'full',
            'media_upload' => 0,
        ],
        [
            'key'    => 'field_tour_tab_highlights',
            'label'  => 'Tab: Highlights',
            'name'   => 'tour_tab_highlights',
            'type'   => 'wysiwyg',
            'tabs'   => 'all',
            'toolbar' => 'basic',
            'media_upload' => 0,
        ],
        [
            'key'    => 'field_tour_tab_includes',
            'label'  => 'Tab: What\'s Included',
            'name'   => 'tour_tab_includes',
            'type'   => 'wysiwyg',
            'tabs'   => 'all',
            'toolbar' => 'basic',
            'media_upload' => 0,
        ],
        [
            'key'    => 'field_tour_tab_excludes',
            'label'  => 'Tab: Not Included',
            'name'   => 'tour_tab_excludes',
            'type'   => 'wysiwyg',
            'tabs'   => 'all',
            'toolbar' => 'basic',
            'media_upload' => 0,
        ],
        [
            'key'    => 'field_tour_tab_price_info',
            'label'  => 'Tab: Price Info',
            'name'   => 'tour_tab_price_info',
            'type'   => 'wysiwyg',
            'tabs'   => 'all',
            'toolbar' => 'basic',
            'media_upload' => 0,
        ],
    ],
    'location' => [
        [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'tour' ] ],
    ],
    'menu_order'     => 10,
    'position'       => 'normal',
    'style'          => 'seamless',
    'label_placement' => 'top',
] );
