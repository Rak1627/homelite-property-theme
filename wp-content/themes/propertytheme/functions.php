<?php
/**
 * propertytheme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package propertytheme
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function propertytheme_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on propertytheme, use a find and replace
		* to change 'propertytheme' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'propertytheme', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'propertytheme' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'propertytheme_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'propertytheme_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function propertytheme_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'propertytheme_content_width', 640 );
}
add_action( 'after_setup_theme', 'propertytheme_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function propertytheme_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'propertytheme' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'propertytheme' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'propertytheme_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function propertytheme_scripts() {
	wp_enqueue_style( 'propertytheme-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'propertytheme-style', 'rtl', 'replace' );
	
	// Enqueue custom CSS file
	wp_enqueue_style( 'propertytheme-custom', get_template_directory_uri() . '/custom.css', array(), _S_VERSION );

	// Replace navigation.js with combined custom.js
	wp_enqueue_script( 'propertytheme-custom', get_template_directory_uri() . '/js/custom.js', array('jquery'), _S_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'propertytheme_scripts' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

// ========================================
// PROPERTY SITE CUSTOM POST TYPES & ACF
// ========================================

/**
 * Register Custom Post Types for Property Site
 */
function register_property_post_types() {
    // Properties Post Type
    register_post_type('properties', array(
        'labels' => array(
            'name' => 'Properties',
            'singular_name' => 'Property',
            'add_new' => 'Add New Property',
            'add_new_item' => 'Add New Property',
            'edit_item' => 'Edit Property',
            'new_item' => 'New Property',
            'view_item' => 'View Property',
            'search_items' => 'Search Properties',
            'not_found' => 'No properties found',
            'not_found_in_trash' => 'No properties found in trash'
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'properties'),
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon' => 'dashicons-admin-home',
        'show_in_rest' => true,
    ));

    // Agents Post Type
    register_post_type('agents', array(
        'labels' => array(
            'name' => 'Agents',
            'singular_name' => 'Agent',
            'add_new' => 'Add New Agent',
            'add_new_item' => 'Add New Agent',
            'edit_item' => 'Edit Agent',
            'new_item' => 'New Agent',
            'view_item' => 'View Agent',
            'search_items' => 'Search Agents',
            'not_found' => 'No agents found',
            'not_found_in_trash' => 'No agents found in trash'
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'agents'),
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon' => 'dashicons-businessman',
        'show_in_rest' => true,
    ));

}
add_action('init', 'register_property_post_types');

/**
 * Register Property Taxonomies
 */
function register_property_taxonomies() {
    // Property Types (Sale, Rent, etc.)
    register_taxonomy('property_type', 'properties', array(
        'labels' => array(
            'name' => 'Property Types',
            'singular_name' => 'Property Type',
        ),
        'hierarchical' => true,
        'public' => true,
        'rewrite' => array('slug' => 'property-type'),
        'show_in_rest' => true,
    ));

    // Property Categories (Residential, Commercial, etc.)
    register_taxonomy('property_category', 'properties', array(
        'labels' => array(
            'name' => 'Property Categories',
            'singular_name' => 'Property Category',
        ),
        'hierarchical' => true,
        'public' => true,
        'rewrite' => array('slug' => 'property-category'),
        'show_in_rest' => true,
    ));

    // Locations
    register_taxonomy('property_location', 'properties', array(
        'labels' => array(
            'name' => 'Locations',
            'singular_name' => 'Location',
        ),
        'hierarchical' => true,
        'public' => true,
        'rewrite' => array('slug' => 'location'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'register_property_taxonomies');

/**
 * ACF Options Pages
 */
if( function_exists('acf_add_options_page') ) {
    acf_add_options_page(array(
        'page_title' => 'Site Settings',
        'menu_title' => 'Site Options',
        'menu_slug' => 'site-options',
        'capability' => 'edit_posts',
    ));

    acf_add_options_sub_page(array(
        'page_title' => 'Header Settings',
        'menu_title' => 'Header',
        'parent_slug' => 'site-options',
    ));

    acf_add_options_sub_page(array(
        'page_title' => 'Footer Settings',
        'menu_title' => 'Footer',
        'parent_slug' => 'site-options',
    ));

    acf_add_options_sub_page(array(
        'page_title' => 'Contact Information',
        'menu_title' => 'Contact Info',
        'parent_slug' => 'site-options',
    ));

    acf_add_options_sub_page(array(
        'page_title' => 'Homepage Settings',
        'menu_title' => 'Homepage',
        'parent_slug' => 'site-options',
    ));
}

/**
 * ACF Field Groups Registration (for backup/default setup)
 */
function register_acf_field_groups() {
    if( !function_exists('acf_add_local_field_group') ) return;

    // Homepage Fields
    acf_add_local_field_group(array(
        'key' => 'group_homepage_fields',
        'title' => 'Homepage Content Fields',
        'fields' => array(
            // Hero Section
            array(
                'key' => 'field_hero_background',
                'label' => 'Hero Background Image',
                'name' => 'hero_background',
                'type' => 'image',
                'return_format' => 'array',
            ),
            array(
                'key' => 'field_hero_title',
                'label' => 'Hero Title',
                'name' => 'hero_title',
                'type' => 'text',
                'default_value' => 'Premium Properties',
            ),
            array(
                'key' => 'field_hero_subtitle',
                'label' => 'Hero Subtitle',
                'name' => 'hero_subtitle',
                'type' => 'textarea',
                'default_value' => 'Discover your dream home with Homelite',
            ),
            // Logo Section
            array(
                'key' => 'field_section_logo',
                'label' => 'Section Logo',
                'name' => 'section_logo',
                'type' => 'image',
                'return_format' => 'array',
            ),
            // About Section
            array(
                'key' => 'field_about_description',
                'label' => 'About Description',
                'name' => 'about_description',
                'type' => 'textarea',
                'default_value' => 'Homelite is a real estate brand that connects people to well designed homes and sound investments.',
            ),
            // Statistics
            array(
                'key' => 'field_stats_projects',
                'label' => 'Completed Projects',
                'name' => 'stats_projects',
                'type' => 'text',
                'default_value' => '128',
            ),
            array(
                'key' => 'field_stats_years',
                'label' => 'Years in Market',
                'name' => 'stats_years',
                'type' => 'text',
                'default_value' => '10',
            ),
            array(
                'key' => 'field_stats_units',
                'label' => 'Units Delivered',
                'name' => 'stats_units',
                'type' => 'text',
                'default_value' => '500',
            ),
            // Partner Logos Repeater
            array(
                'key' => 'field_partner_logos',
                'label' => 'Partner Logos',
                'name' => 'partner_logos',
                'type' => 'repeater',
                'sub_fields' => array(
                    array(
                        'key' => 'field_partner_logo_image',
                        'label' => 'Logo Image',
                        'name' => 'logo_image',
                        'type' => 'image',
                        'return_format' => 'array',
                    ),
                    array(
                        'key' => 'field_partner_name',
                        'label' => 'Partner Name',
                        'name' => 'partner_name',
                        'type' => 'text',
                    ),
                ),
                'min' => 0,
                'layout' => 'table',
            ),
            // Properties Description
            array(
                'key' => 'field_properties_description',
                'label' => 'Properties of Distinction Description',
                'name' => 'properties_description',
                'type' => 'textarea',
                'default_value' => 'Each of these developments represents the very best of Homelite Real Estate.',
            ),
            // Al Remal Section
            array(
                'key' => 'field_al_remal_location',
                'label' => 'Al Remal Location',
                'name' => 'al_remal_location',
                'type' => 'text',
                'default_value' => 'Al Binal, Riyadh 135',
            ),
            array(
                'key' => 'field_al_remal_title',
                'label' => 'Al Remal Title',
                'name' => 'al_remal_title',
                'type' => 'text',
                'default_value' => 'Al Remal',
            ),
            array(
                'key' => 'field_al_remal_description',
                'label' => 'Al Remal Description',
                'name' => 'al_remal_description',
                'type' => 'textarea',
                'default_value' => 'The Vanguard of Lifestyle presents a stately two-story villa.',
            ),
            array(
                'key' => 'field_al_remal_image',
                'label' => 'Al Remal Image',
                'name' => 'al_remal_image',
                'type' => 'image',
                'return_format' => 'array',
            ),
            array(
                'key' => 'field_al_remal_link',
                'label' => 'Al Remal Link',
                'name' => 'al_remal_link',
                'type' => 'url',
            ),
            // Featured Property
            array(
                'key' => 'field_featured_property',
                'label' => 'Featured Property',
                'name' => 'featured_property',
                'type' => 'post_object',
                'post_type' => array('properties'),
                'return_format' => 'object',
            ),
            // Property Cards Repeater
            array(
                'key' => 'field_property_cards',
                'label' => 'Property Cards',
                'name' => 'property_cards',
                'type' => 'repeater',
                'sub_fields' => array(
                    array(
                        'key' => 'field_card_title',
                        'label' => 'Card Title',
                        'name' => 'card_title',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_card_description',
                        'label' => 'Card Description',
                        'name' => 'card_description',
                        'type' => 'textarea',
                    ),
                    array(
                        'key' => 'field_card_image',
                        'label' => 'Card Image',
                        'name' => 'card_image',
                        'type' => 'image',
                        'return_format' => 'array',
                    ),
                ),
                'min' => 0,
                'max' => 4,
                'layout' => 'row',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'options_page',
                    'operator' => '==',
                    'value' => 'site-options',
                ),
            ),
        ),
    ));

    // Property Fields
    acf_add_local_field_group(array(
        'key' => 'group_property_fields',
        'title' => 'Property Details',
        'fields' => array(
            array(
                'key' => 'field_property_price',
                'label' => 'Price',
                'name' => 'property_price',
                'type' => 'text',
            ),
            array(
                'key' => 'field_bedrooms',
                'label' => 'Bedrooms',
                'name' => 'bedrooms',
                'type' => 'number',
                'min' => 1,
                'max' => 20,
            ),
            array(
                'key' => 'field_bathrooms',
                'label' => 'Bathrooms',
                'name' => 'bathrooms',
                'type' => 'number',
                'min' => 1,
                'max' => 20,
            ),
            array(
                'key' => 'field_property_area',
                'label' => 'Property Area (sq ft)',
                'name' => 'property_area',
                'type' => 'text',
            ),
            array(
                'key' => 'field_property_location_text',
                'label' => 'Location Text',
                'name' => 'property_location_text',
                'type' => 'text',
                'default_value' => 'Al Binal, Riyadh 135',
            ),
            array(
                'key' => 'field_property_gallery',
                'label' => 'Property Gallery',
                'name' => 'property_gallery',
                'type' => 'gallery',
                'return_format' => 'array',
            ),
            array(
                'key' => 'field_property_features',
                'label' => 'Property Features',
                'name' => 'property_features',
                'type' => 'repeater',
                'sub_fields' => array(
                    array(
                        'key' => 'field_feature_name',
                        'label' => 'Feature',
                        'name' => 'feature_name',
                        'type' => 'text',
                    ),
                ),
                'layout' => 'table',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'properties',
                ),
            ),
        ),
    ));

    // Contact Page Fields
    acf_add_local_field_group(array(
        'key' => 'group_contact_fields',
        'title' => 'Contact Information',
        'fields' => array(
            array(
                'key' => 'field_contact_phone',
                'label' => 'Phone Number',
                'name' => 'contact_phone',
                'type' => 'text',
                'default_value' => '+966 11 123 4567',
            ),
            array(
                'key' => 'field_contact_email',
                'label' => 'Email Address',
                'name' => 'contact_email',
                'type' => 'email',
                'default_value' => 'info@homelite.com',
            ),
            array(
                'key' => 'field_contact_address',
                'label' => 'Office Address',
                'name' => 'contact_address',
                'type' => 'textarea',
                'default_value' => 'King Fahd Road, Riyadh, Saudi Arabia',
            ),
            array(
                'key' => 'field_office_hours',
                'label' => 'Office Hours',
                'name' => 'office_hours',
                'type' => 'text',
                'default_value' => 'Sun-Thu: 9:00 AM - 6:00 PM',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'options_page',
                    'operator' => '==',
                    'value' => 'site-options',
                ),
            ),
        ),
    ));

    // Header/Logo Fields
    acf_add_local_field_group(array(
        'key' => 'group_header_fields',
        'title' => 'Header Settings',
        'fields' => array(
            array(
                'key' => 'field_header_logo',
                'label' => 'Header Logo',
                'name' => 'header_logo',
                'type' => 'image',
                'return_format' => 'array',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'options_page',
                    'operator' => '==',
                    'value' => 'site-options',
                ),
            ),
        ),
    ));
}
add_action('acf/init', 'register_acf_field_groups');

