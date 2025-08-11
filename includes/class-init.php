<?php

/**
 * Digiproduct WooCommerce Delivery Slots / Main Init Class
 *
 * @package   WooCommerce Delivery Slots
 * @author    Anton Bond
 * @license   GPL-2.0+
 * @since     1.00
 */

defined( 'ABSPATH' ) || exit;

class DWDS_Init {

	function __construct() {
		add_action( 'plugins_loaded', [$this, 'dwds_load_textdomain'] );
		add_action( 'admin_enqueue_scripts', [$this, 'dwds_admin_styles_and_scripts'], 100 );

		register_activation_hook( DWDS_INIT_FILE, [$this, 'dwds_plugin_activation']);
		register_deactivation_hook( DWDS_INIT_FILE, [$this, 'dwds_plugin_deactivation']);
	}

	function dwds_load_textdomain() {
		$locale = apply_filters( 'plugin_locale', get_locale(), DWDS_PLUGIN_DOMAIN );
		load_textdomain( DWDS_PLUGIN_DOMAIN, trailingslashit( WP_LANG_DIR ) . DWDS_PLUGIN_DOMAIN . '/' . DWDS_PLUGIN_DOMAIN . '-' . $locale . '.mo' );
		load_plugin_textdomain( 'dwds-plugin', false, DWDS_PLUGIN_DOMAIN . '/languages/' );
	}

	function dwds_admin_styles_and_scripts( $page ) {
		global $typenow;

		$css_pages = [
			'toplevel_page_woo-delivery-slots-branches',
			'delivery-slots_page_woo-delivery-slots-delivery-options',
			'delivery-slots_page_woo-delivery-slots-general-options',
			'delivery-slots_page_woo-delivery-slots-holidays-calendar'
		];

		if ( in_array($page, $css_pages) ) {
			wp_enqueue_style( 'dwds_output', DWDS_PLUGIN_URL . 'assets/css/tailwindcss.css'  );
			wp_enqueue_style( 'dwds_admin_styles', DWDS_PLUGIN_URL . 'assets/css/dwds-admin-styles.css' );
		}

		$js_pages = [
			'delivery-slots_page_woo-delivery-slots-delivery-options',
			'toplevel_page_woo-delivery-slots-branches',
			'delivery-slots_page_woo-delivery-slots-general-options'
		];

		if ( in_array($page, $js_pages) ) {
			wp_enqueue_script( 'dwds-query-ui', DWDS_PLUGIN_URL . 'assets/js/jquery-ui.min.js' );
			wp_enqueue_script( 'dwds-admin-options-branches', DWDS_PLUGIN_URL . 'assets/js/dwds-admin-options-branches.js' );
			
			wp_set_script_translations( 'dwds-admin-options-branches', 'dwds-plugin', DWDS_PLUGIN_DIR . '/languages/' );
		}

		if ( $page == 'delivery-slots_page_woo-delivery-slots-holidays-calendar' ) {
			wp_enqueue_script( 'dwds-datepicker', DWDS_PLUGIN_URL . 'assets/js/datepicker-full.min.js' );
			// wp_enqueue_script( 'dwds-flowbite', DWDS_PLUGIN_URL . 'assets/js/flowbite.js' );
			wp_enqueue_script( 'dwds-holidays-calendar', DWDS_PLUGIN_URL . 'assets/js/dwds-holidays-calendar.js' );
			wp_enqueue_style( 'dwds_datepicker', DWDS_PLUGIN_URL . 'assets/css/datepicker.min.css' );
		}

		if ( $page === 'toplevel_page_woo-delivery-slots-branches' ) {
			wp_localize_script('dwds-admin-options-branches', 'dwds_branch_toogle_ajax', [
				'nonce' => wp_create_nonce('dwds_branch_toogle_ajax')
			]);
		}
	}

	function dwds_plugin_activation()
	{
		// delete clear cron task
		wp_clear_scheduled_hook( 'dwds_cron_delete_expired_slots' );
		wp_schedule_event( time(), 'every_one_minutes', 'dwds_cron_delete_expired_slots' );
	}

	function dwds_plugin_deactivation()
	{
		// delete clear cron task
		wp_clear_scheduled_hook( 'dwds_cron_delete_expired_slots' );
	}
}

new DWDS_Init();