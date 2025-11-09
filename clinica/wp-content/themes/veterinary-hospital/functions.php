<?php
/**
 * Veterinary Hospital functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Veterinary Hospital
 */

if ( ! defined( 'VETERINARY_HOSPITAL_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( 'VETERINARY_HOSPITAL_VERSION', wp_get_theme()->get( 'Version' ) );
}

if ( ! function_exists( 'veterinary_hospital_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function veterinary_hospital_setup() {

		load_theme_textdomain( 'veterinary-hospital', get_template_directory() . '/languages' );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		add_theme_support( 'align-wide' );

		add_theme_support( 'woocommerce' );

		// Add support for block styles.
		add_theme_support( 'wp-block-styles' );

		// Enqueue editor styles.
		add_editor_style( 'style.css' );

		// Add support for core custom logo.
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 192,
				'width'       => 192,
				'flex-width'  => true,
				'flex-height' => true,
			)
		);

		// Enqueue editor styles.
		// add_editor_style( 'style.css' );

		// Experimental support for adding blocks inside nav menus
		add_theme_support( 'block-nav-menus' );

		// Add support for experimental link color control.
		add_theme_support( 'experimental-link-color' );
	}
endif;
add_action( 'after_setup_theme', 'veterinary_hospital_setup' );

/**
 * Enqueue scripts and styles.
 */
function veterinary_hospital_scripts() {
	wp_enqueue_style('veterinary-hospital-style', get_stylesheet_uri(), array() );
	wp_enqueue_style( 'owl.carousel-style', get_template_directory_uri().'/css/owl.carousel.css' );
	wp_enqueue_script( 'owl.carousel-js', get_template_directory_uri(). '/js/owl.carousel.js', array('jquery') ,'',true);
	wp_enqueue_script( 'veterinary-hospital-custom-scripts', get_template_directory_uri() . '/js/custom.js', array('jquery'),'' ,true );
	wp_style_add_data( 'veterinary-hospital-style', 'rtl', 'replace' );
}
add_action( 'wp_enqueue_scripts', 'veterinary_hospital_scripts' );

/**
 * Enqueue block editor style
 */
function veterinary_hospital_block_editor_styles() {
	wp_enqueue_style( 'veterinary-hospital-block-patterns-style-editor', get_theme_file_uri( '/css/block-editor.css' ), false, '1.0', 'all' );	
}
add_action( 'enqueue_block_editor_assets', 'veterinary_hospital_block_editor_styles' );

function veterinary_hospital_init_setup() {

	// Add block patterns
	require get_template_directory() . '/inc/block-patterns.php';
}
add_action( 'after_setup_theme', 'veterinary_hospital_init_setup' );