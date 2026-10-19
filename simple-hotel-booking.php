<?php
/**
 * Plugin Name: Simple Hotel Booking for Elementor
 * Description: A booking bar with date and guest panels, editable text, and Elementor styling controls.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Requires Plugins: elementor
 * License: GPL-2.0-or-later
 * Text Domain: simple-hotel-booking
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SHB_VERSION', '1.0.0' );

function shb_register_assets() {
	$base = plugin_dir_url( __FILE__ ) . 'assets/';
	wp_register_script( 'shb-flatpickr', $base . 'vendor/flatpickr.min.js', array(), '4.6.13', true );
	wp_register_style( 'shb-flatpickr', $base . 'vendor/flatpickr.scoped.css', array(), '4.6.13' );
	wp_register_script( 'shb-booking', $base . 'booking.js', array( 'elementor-frontend', 'shb-flatpickr' ), SHB_VERSION, true );
	wp_register_style( 'shb-booking', $base . 'booking.css', array( 'shb-flatpickr' ), SHB_VERSION );
}

function shb_register_widget( $manager ) {
	shb_register_assets();
	require_once __DIR__ . '/widgets/booking-widget.php';
	$manager->register( new \SHB\Booking_Widget() );
}

function shb_bootstrap() {
	if ( ! did_action( 'elementor/loaded' ) || ! defined( 'ELEMENTOR_VERSION' ) || version_compare( ELEMENTOR_VERSION, '3.20.0', '<' ) ) {
		add_action( 'admin_notices', function () {
			if ( current_user_can( 'activate_plugins' ) ) {
				echo '<div class="notice notice-warning"><p>' . esc_html__( 'Simple Hotel Booking needs Elementor 3.20 or later to be installed and active.', 'simple-hotel-booking' ) . '</p></div>';
			}
		} );
		return;
	}
	add_action( 'wp_enqueue_scripts', 'shb_register_assets' );
	add_action( 'elementor/frontend/after_register_scripts', 'shb_register_assets' );
	add_action( 'elementor/widgets/register', 'shb_register_widget' );
}
add_action( 'plugins_loaded', 'shb_bootstrap', 20 );
