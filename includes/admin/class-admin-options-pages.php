<?php

/**
 * Digiproduct WooCommerce Delivery Slots / Admin options pages
 *
 * @package   WooCommerce Delivery Slots
 * @author    Digiproduct
 * @license   GPL-2.0+
 * @since     1.0.0
 */

defined( 'ABSPATH' ) || exit;

class DWDS_Admin_Options {

	function __construct() {
		add_action( 'admin_menu', [$this, 'dwds_register_admin_menu_page'] );
		add_action( 'admin_menu', [$this, 'dwds_register_admin_menu_subpages'] );
	}

	function dwds_register_admin_menu_page() {
		add_menu_page( 'Delivery slots', __( 'Delivery slots', 'dwds-plugin' ), 'manage_options', 'woo-delivery-slots-branches', array( $this, 'dwds_register_admin_menu_subpages' ), 'dashicons-list-view', 58);
	}

	function dwds_register_admin_menu_subpages() {
		add_submenu_page( 'woo-delivery-slots-branches', __( 'Branches options', 'dwds-plugin' ), __( 'Branches options', 'dwds-plugin' ), 'manage_options', 'woo-delivery-slots-branches', [$this, 'dwds_show_branches_page'] );
		add_submenu_page( 'woo-delivery-slots-branches', __( 'Delivery options', 'dwds-plugin' ), __( 'Delivery options', 'dwds-plugin' ), 'manage_options', 'woo-delivery-slots-delivery-options', [$this, 'dwds_show_delivery_page'] );
		add_submenu_page( 'woo-delivery-slots-branches', __( 'Holidays Calendar', 'dwds-plugin' ), __( 'Holidays Calendar', 'dwds-plugin' ), 'manage_options', 'woo-delivery-slots-holidays-calendar', [$this, 'dwds_show_holidays_calendar_page'] );
		add_submenu_page( 'woo-delivery-slots-branches', __( 'Options', 'dwds-plugin' ), __( 'Options', 'dwds-plugin' ), 'manage_options', 'woo-delivery-slots-general-options', [$this, 'dwds_show_general_options_page'] );
 	}

	function dwds_show_branches_page() {
        $branches = new DWDS_Branches_Manager();
        $branches->show_branches_page();
    }

	function dwds_show_delivery_page() {
        $delivery = new DWDS_Delivery_Manager();
        $delivery->show_delivery_page();
    }

	function dwds_show_holidays_calendar_page() {
        $holidays = new DWDS_Holidays_Calendar();
        $holidays->show_holidays_page();
    }

	function dwds_show_general_options_page() {
        $options = new DWDS_General_Options();
        $options->show_options_page();
    }
}

new DWDS_Admin_Options();