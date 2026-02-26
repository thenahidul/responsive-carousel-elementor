<?php
/**
 * Plugin Name: Responsive Carousel for Elementor
 * Description: A highly customizable & responsive carousel plugin for Elementor page builder based on Owl Carousel
 * Plugin URI: https://github.com/thenahidul/responsive-owl-carousel-elementor
 *
 * Version: 1.2.4
 * Author: TheNahidul
 * Author URI: https://www.linkedin.com/in/thenahidul/
 *
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 *
 * Text Domain: responsive-owl-carousel-elementor
 * Domain Path: /languages
 *
 * Requires at least: 6.5
 * Tested up to: 6.9.1
 * Requires PHP version: 7.4
 *
 * Elementor tested up to: 3.25.10
 * Elementor Pro tested up to: 3.25.4
 *
 * Requires Plugins: elementor
 */

namespace CarouselElementor;

defined( 'ABSPATH' ) || exit;

/**
 * Define useful constants
 */
if ( ! defined( 'RCE_VERSION' ) ) {
	define( 'RCE_VERSION', '1.2.4' );
}

if ( ! defined( 'RCE_FILE' ) ) {
	define( 'RCE_FILE', __FILE__ );
}

if ( ! defined( 'RCE_PATH' ) ) {
	define( 'RCE_PATH', plugin_dir_path( __FILE__ ) );
}

if ( ! defined( 'RCE_PATH_INC' ) ) {
	define( 'RCE_PATH_INC', RCE_PATH . 'includes/' );
}

if ( ! defined( 'RCE_TEMPLATES' ) ) {
	define( 'RCE_TEMPLATES', RCE_PATH . 'templates/' );
}

if ( ! defined( 'RCE_URL' ) ) {
	define( 'RCE_URL', plugin_dir_url( __FILE__ ) );
}

if ( ! defined( 'RCE_BUILD_URL' ) ) {
	define( 'RCE_BUILD_URL', RCE_URL . 'build/' );
}

if ( ! defined( 'RCE_FIELD_PREFIX' ) ) {
	define( 'RCE_FIELD_PREFIX', 'carousel_' );
}

/**
 * The main plugin function that initializes the plugin
 *
 * @since 1.0.0
 */
function rce_carousel() {
	require_once RCE_PATH . 'includes/helpers.php';
	require_once RCE_PATH . 'includes/Widget.php';

	// Init widget
	Widget::instance();
}

add_action( 'plugins_loaded', __NAMESPACE__ . '\\rce_carousel' );

/**
 * Plugin activation
 *
 * Add options to database upon plugin activation
 *
 * @since 1.0.0
 */
function rce_carousel_activate() {
	update_option( 'owce_version', RCE_VERSION );
	add_option( 'owce_installed', time() );
}

register_activation_hook( __FILE__, __NAMESPACE__ . '\\rce_carousel_activate' );
