<?php

/**
 * Digiproduct WooCommerce Delivery Slots / Admin Ajax Handler
 *
 * @package   WooCommerce Delivery Slots
 * @author    Digiproduct
 * @license   GPL-2.0+
 * @since     1.0.0
 */

class DWDS_Admin_AJAX_Handler {
	private $databases_handler;

    function __construct()
    {
		$this->databases_handler = new DWDSDatabasesHandler();

		add_action('wp_ajax_dwds_branch_toogle_ajax', [ $this, 'dwds_toggle_branch_enabled' ]);
    }

	function dwds_toggle_branch_enabled()
	{
		check_ajax_referer('dwds_branch_toogle_ajax');

		$branch_id = isset($_POST['branch_id']) ? intval($_POST['branch_id']) : 0;
		$enabled   = isset($_POST['enabled']) ? intval($_POST['enabled']) : 0;
	
		if (!$branch_id) {
			wp_send_json_error('Invalid slot ID');
		}
	
		$updated = $this->databases_handler->toggle_branch_enabled($branch_id, $enabled);
	
		if ($updated !== false) {
			wp_send_json_success();
		} else {
			wp_send_json_error('Database error');
		}
	}
}

new DWDS_Admin_AJAX_Handler();