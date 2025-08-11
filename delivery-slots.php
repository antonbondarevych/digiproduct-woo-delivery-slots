<?php
/**
 * Plugin Name: Digiproduct WooCommerce Delivery Slots
 * Description: Adds the ability to set individual delivery slots for each branches
 * Version: 1.0.0
 * Author: Anton Bond
 */

defined( 'ABSPATH' ) || exit;


define('DWDS_VERSION', '1.0.0');
define('DWDS_PLUGIN_DOMAIN', 'digiproduct-woocommerce-delivery-slots');
define('DWDS_PLUGIN_DIR', plugin_dir_path( __FILE__ ));
define('DWDS_PLUGIN_URL', plugin_dir_url(__FILE__));
define('DWDS_INIT_FILE', __FILE__);

require_once DWDS_PLUGIN_DIR . 'includes/class-dwds-installer.php';
register_activation_hook( DWDS_INIT_FILE, ['DWDS_Installer', 'install'] );

/**
 * Check if WooCommerce is active
**/
if ( in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {
	// load classes
	require_once( DWDS_PLUGIN_DIR . 'includes/class-init.php' );
	require_once( DWDS_PLUGIN_DIR . 'includes/class-databases-handler.php' );
	require_once( DWDS_PLUGIN_DIR . 'includes/class-slots-reservation.php' );
	require_once( DWDS_PLUGIN_DIR . 'includes/class-cron-worker.php' );
    
	require_once( DWDS_PLUGIN_DIR . 'includes/admin/class-admin-options-pages.php' );
	require_once( DWDS_PLUGIN_DIR . 'includes/admin/class-general-options.php' );
	require_once( DWDS_PLUGIN_DIR . 'includes/admin/class-branches-manager.php' );
	require_once( DWDS_PLUGIN_DIR . 'includes/admin/class-delivery-manager.php' );
	require_once( DWDS_PLUGIN_DIR . 'includes/admin/class-admin-wp-notice.php' );
	require_once( DWDS_PLUGIN_DIR . 'includes/admin/class-admin-ajax-handler.php' );
	require_once( DWDS_PLUGIN_DIR . 'includes/admin/class-holidays-calendar.php' );

	require_once( DWDS_PLUGIN_DIR . 'includes/frontend/class-required-pages-validator.php' );
	require_once( DWDS_PLUGIN_DIR . 'includes/frontend/class-delivery-slot-cart.php' );
	require_once( DWDS_PLUGIN_DIR . 'includes/frontend/class-delivery-json-data.php' );

} else {
	add_action( 'admin_notices', 'dwds_woocoommerce_deactivated' );
}

/**
* WooCommerce Deactivated Notice
**/
if ( ! function_exists( 'dwds_woocoommerce_deactivated' ) ) {
	function dwds_woocoommerce_deactivated() {
		echo '<div class="error"><p>' . sprintf( __( 'WooCommerce Delivery Slots requires %s to be installed and active.', 'dwds-plugin' ), '<a href="https://www.woocommerce.com/" target="_blank">WooCommerce</a>' ) . '</p></div>';
	}
}

if (is_admin()) {
    add_filter('plugin_action_links_' . plugin_basename( __FILE__ ), 'dwds_plugin_settings_link');

	function dwds_plugin_settings_link($links) { 
		$settings_link = '<a href="admin.php?page=woo-delivery-slots-general-options">Settings</a>'; 
		array_unshift( $links, $settings_link ); 
		return $links; 
	}
}