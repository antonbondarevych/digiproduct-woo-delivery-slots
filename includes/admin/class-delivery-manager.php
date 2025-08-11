<?php

/**
 * Digiproduct WooCommerce Delivery Slots / Database Handler
 *
 * @package   WooCommerce Delivery Slots
 * @author    Digiproduct
 * @license   GPL-2.0+
 * @since     1.0.0
 */

class DWDS_Delivery_Manager {
    private $databases_handler;

    function __construct()
    {
        $this->databases_handler = new DWDSDatabasesHandler();
    }

    public function show_delivery_page()
    {
        $output = '<div class="wrap">';
		if ( !isset($_GET['edit']) || !isset($_GET['delivery']) ) {
			$output .= '<h1>'.get_admin_page_title().'</h1>';
			$output .= $this->get_delivery_table_content();
		} else {
			$delivery_id = sanitize_text_field( $_GET['delivery'] ) ?? null;
			$output .= $this->get_delivery_edit_content( $delivery_id );
		}
		$output .= '</div>'; // .wrap

		echo $output;
    }

    function get_delivery_table_content()
    {
		$this->add_new_delivery();

        $delivery_list = $this->get_delivery_list();

		$output = '';
		$output .= '<table class="widefat table-delivery">';
			$output .= '<thead>';
				$output .= '<tr>';
					$output .= '<th class="short-width">'.__('ID', 'dwds-plugin').'</th>';
					$output .= '<th>'.__('Name of delivery', 'dwds-plugin').'</th>';
					$output .= '<th>'.__('Description', 'dwds-plugin').'</th>';
					$output .= '<th class="text-center short-width">'.__('Edit', 'dwds-plugin').'</th>';
					$output .= '<th class="text-center short-width">'.__('Remove', 'dwds-plugin').'</th>';
				$output .= '</tr>';
			$output .= '</thead>';
			if ( !empty($delivery_list) && is_array($delivery_list) ) {
				foreach ($delivery_list as $count => $delivery) {
					$edit_url = admin_url('admin.php?page=woo-delivery-slots-delivery-options&delivery=' . $delivery->id . '&edit=true');

					$output .= '<tr>';
						$output .= '<td>'.$delivery->id.'</td>';
						$output .= '<td><strong>'.$delivery->name.'</strong></td>';
						$output .= '<td>'.$delivery->description.'</td>';
						$output .= '<td><a href="'.$edit_url.'" class="edit-row"><span class="dashicons dashicons-edit"></span></a></td>';
						$output .= '<td class="text-center"><a href="#" class="remove_row"><span class="dashicons dashicons-no"></span></a></td>';
					$output .= '</tr>';
				}
			} else {
				$output .= '<tbody>
								<tr>
									<td class="dwds-custom-delivery-blank-state" colspan="4"><p>'.__('No delivery methods have been created', 'dwds-plugin').'</p></td>
								</tr>
							</tbody>';
			}
		$output .= '</table>';

		$output .= '<form action="'.htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'utf-8').'?page=woo-delivery-slots-delivery-options&update=true" method="POST" class="pt-25">';
			if ( function_exists('wp_nonce_field') ) {
				$output .= wp_nonce_field('dwds-add-new-delivery');
			}
			$output .= '<h2>Add new delivery</h2>';
			$output .= '<table class="form-table add-new-delivery">
			<tbody>
				<tr>
					<th scope="row"><label for="delivery_name">Name</label></th>
					<td><input name="delivery_name" type="text" id="delivery_name" value="" class="regular-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="delivery_description">Description</label></th>
					<td><textarea name="delivery_description" id="delivery_description" value="" class="regular-text high"></textarea></td>
				</tr>
				<tr>
					<td class="padding-left-zero"><input type="submit" name="dwds-add-new-delivery" href="#" id="add_delivery" class="button button-primary" value="Add new delivery"></td>
				</tr>
			</tbody>
		</table>';
		$output .= '</form>';

		return $output;
    }

    function get_delivery_edit_content($delivery_id)
    {
		$output = '<div class="wrap">';
		if ( !is_numeric( $delivery_id ) ) {
			new DWDS_Admin_WP_Notice_Handler([ 'error' => 'Wrong delivery id' ]);
			return;
		}

		$this->save_edit_delivery();

		$delivery = $this->get_delivery($delivery_id);

		if ( ! $delivery ) {
			new DWDS_Admin_WP_Notice_Handler([ 'error' => 'Wrong delivery id' ]);
			return;
		}

		$output .= '<h1>Edit: '.$delivery->name.'</h1>';

		$output .= '<form action="'.htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'utf-8').'?page=woo-delivery-slots-delivery-options&delivery='.$delivery_id.'&edit=true" method="POST">';

		if ( function_exists('wp_nonce_field') ) {
			$output .= wp_nonce_field('dwds-edit-delivery');
		}

		$output .= '<table class="form-table">
		<tbody>
			<tr>
				<th scope="row"><label for="delivery_name">Name</label></th>
				<td><input name="delivery_name" type="text" id="delivery_name" value="'.esc_html($delivery->name).'" class="regular-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="delivery_description">Description</label></th>
				<td><textarea name="delivery_description" id="delivery_description" class="regular-text high">'.esc_html($delivery->description).'</textarea></td>
			</tr>
			<tr>
				<td>
				<input type="hidden" value="'.$delivery->id.'" name="delivery_id" id="delivery_id">
				<input type="submit" name="dwds-edit-delivery" href="#" id="edit_delivery" class="button button-primary" value="Save changes"></td>
			</tr>
		</tbody>';

		$output .= '</form>'; // .wrap
		$output .= '</div>'; // .wrap

		echo $output;

    }

    function get_delivery_list()
    {
        $delivery = $this->databases_handler->get_delivery_list();
        return $delivery;
    }

	function get_deliveries_description()
	{
		$deliveries = $this->get_delivery_list();
		$descriptions = [];

		if ( ! $deliveries ) {
			return $descriptions;
		}

		foreach ($deliveries as $k => $delivery) {
			$descriptions[$delivery->id]['description'] = $delivery->description;
		}

		return $descriptions;
	}

	function get_delivery($delivery_id)
	{
		$delivery = $this->databases_handler->get_delivery($delivery_id);
		return $delivery;
	}

	function add_new_delivery()
	{
		if ( isset($_POST['dwds-add-new-delivery']) ) {
			if ( function_exists('check_admin_referer') ) {
				check_admin_referer('dwds-add-new-delivery');
			}

			$delivery_name = sanitize_text_field( $_POST['delivery_name'] );
			// $delivery_description = sanitize_text_field( $_POST['delivery_description'] );
			$delivery_description = wp_kses_post( $_POST['delivery_description'] );

			if ( empty( $delivery_name ) || ! $this->is_valid_delivery_name( $delivery_name ) ) {
				new DWDS_Admin_WP_Notice_Handler([ 'error' => 'Wrong delivery name' ]);
				return false;
			}

			$check_exists = $this->databases_handler->check_delivery_exists($delivery_name);

			if ( $check_exists ) {
				new DWDS_Admin_WP_Notice_Handler([ 'error' => 'Delivery name is already used' ]);
				return false;
			}

			// good, let's go further
			$create_delivery = $this->create_new_delivery($delivery_name, $delivery_description);
			new DWDS_Admin_WP_Notice_Handler([ 'success' => 'Delivery <strong>'.$delivery_name.'</strong> created' ]);
			return true;
		}
	}

	function save_edit_delivery()
	{
		if ( isset($_POST['dwds-edit-delivery']) ) {
			if ( function_exists('check_admin_referer') ) {
				check_admin_referer('dwds-edit-delivery');
			}

			$delivery_id = sanitize_text_field( $_POST['delivery_id'] );
			$delivery_name = sanitize_text_field( $_POST['delivery_name'] );
			$delivery_description = wp_kses_post( $_POST['delivery_description'] );

			if ( empty( $delivery_name ) || ! $this->is_valid_delivery_name( $delivery_name ) ) {
				new DWDS_Admin_WP_Notice_Handler([ 'error' => 'Wrong delivery name' ]);
				return false;
			}

			$check_exists = $this->databases_handler->check_delivery_exists($delivery_name);

			if ( $check_exists ) {
				// we need to allow edit same name
				if ( $check_exists[0] !== $delivery_id ) {
					new DWDS_Admin_WP_Notice_Handler([ 'error' => 'Delivery name is already used' ]);
					return false;
				}
			}

			// good, let's go further
			$edit_delivery = $this->edit_delivery($delivery_id, $delivery_name, $delivery_description);
			new DWDS_Admin_WP_Notice_Handler([ 'success' => 'Delivery updated' ]);
			return true;
		}
	}

    function is_valid_delivery_name($string)
    {
        return preg_match('/^[\p{Hebrew}a-zA-Z0-9 \-]+$/u', $string);
    }

	function create_new_delivery($delivery_name, $delivery_description)
	{
		$created_at = wp_date('Y-m-d H:i:s');
		$delivery = $this->databases_handler->create_new_delivery($delivery_name, $delivery_description, $created_at);
	}

	function edit_delivery($delivery_id, $delivery_name, $delivery_description)
	{
		return $this->databases_handler->edit_delivery($delivery_id, $delivery_name, $delivery_description);
	}
}