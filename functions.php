<?php
/**
 * Viajes EcoCristal functions and definitions
 *
 * @package Viajes_EcoCristal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Theme setup.
 */
function viajes_ecocristal_setup() {
	// Let WordPress manage the document title.
	add_theme_support( 'title-tag' );

	// Enable support for Post Thumbnails on posts and pages.
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary Menu', 'viajes-ecocristal' ),
			'footer'  => esc_html__( 'Footer Menu', 'viajes-ecocristal' ),
		)
	);

	// Switch default core markup for search form, comment form, and comments to output valid HTML5.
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

	// Add support for core custom logo.
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 100,
			'width'       => 400,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'viajes_ecocristal_setup' );

/**
 * Enqueue scripts and styles.
 */
function viajes_ecocristal_scripts() {
	// Google Fonts
	wp_enqueue_style( 'viajes-ecocristal-fonts', 'https://fonts.googleapis.com/css2?family=EB+Garamond:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap', array(), null );
	
	// Material Symbols
	wp_enqueue_style( 'material-symbols', 'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0', array(), null );

	// Main CSS
	wp_enqueue_style( 'viajes-ecocristal-main', get_template_directory_uri() . '/assets/css/main.css', array(), wp_get_theme()->get( 'Version' ) );

	// Main JS
	wp_enqueue_script( 'viajes-ecocristal-navigation', get_template_directory_uri() . '/assets/js/main.js', array(), wp_get_theme()->get( 'Version' ), true );
}
add_action( 'wp_enqueue_scripts', 'viajes_ecocristal_scripts' );

// Fallback in case ACF is deactivated to prevent fatal errors on frontend
if ( ! function_exists('get_field') ) {
    function get_field( $selector, $post_id = false, $format_value = true ) {
        return false;
    }
}

// Include ACF Fields configuration
require_once get_template_directory() . '/inc/acf-home.php';
require_once get_template_directory() . '/inc/acf-galeria.php';
require_once get_template_directory() . '/inc/acf-contacto.php';
require_once get_template_directory() . '/inc/acf-nosotros.php';
require_once get_template_directory() . '/inc/acf-planes.php';
