<?php

/**
 * Digiproduct WooCommerce Delivery Slots / Branches options
 *
 * @package   WooCommerce Delivery Slots
 * @author    Digiproduct
 * @license   GPL-2.0+
 * @since     1.0.0
 */

class DWDS_Branches_Manager {
    private $databases_handler;
    private $dwds_options;

    private $week_days = [];

    function __construct()
    {
        $this->databases_handler = new DWDSDatabasesHandler();

		$this->dwds_options = new DWDS_General_Options();
		$this->week_days = $this->dwds_options->get_order_week_days();

		add_action('wp_ajax_dwds_branch_toogle_ajax', [$this, 'dwds_toggle_branch_enabled' ]);
    }


    public function show_branches_page()
	{
        $output = '<div class="wrap">';
		if ( !isset($_GET['edit']) || !isset($_GET['branch']) ) {
			$output .= '<h1>'.get_admin_page_title().'</h1>';
			$output .= $this->get_branches_table_content();
		} else {
			$output .= $this->get_branch_edit_content($_GET['branch']);
		}
		$output .= '</div>'; // .wrap

		echo $output;
    }

	private function get_branches_table_content()
	{
		$this->add_new_branch();

		$branches = $this->get_branches();

		$output = '';
		$output .= '<table class="widefat table-branches">';
			$output .= '<thead>';
				$output .= '<tr>';
					$output .= '<th style="width: 3%">'.__('ID', 'dwds-plugin').'</th>';
					$output .= '<th style="width: 15%">'.__('Name', 'dwds-plugin').'</th>';
					$output .= '<th style="width: 7">'.__('Enabled', 'dwds-plugin').'</th>';
					$output .= '<th style="width: 25%">'.__('Description', 'dwds-plugin').'</th>';
					$output .= '<th style="width: 40%">'.__('Week days', 'dwds-plugin').'</th>';
					$output .= '<th class="text-center short-width">'.__('Edit', 'dwds-plugin').'</th>';
					$output .= '<th class="text-center short-width">'.__('Remove', 'dwds-plugin').'</th>';
				$output .= '</tr>';
			$output .= '</thead>';
			if ( !empty($branches) && is_array($branches) ) {
				$i = 0;
				foreach ($branches as $count => $branch) {
					$edit_url = admin_url('admin.php?page=woo-delivery-slots-branches&branch=' . $branch->id . '&edit=true');
					$week_days = $this->get_enabled_weekdays_for_branch($branch->id);
					$enabled = $branch->enabled;

					$output .= '<tr>';
						$output .= '<td>'.$branch->id.'</td>';
						$output .= '<td><strong>'.$branch->name.'</strong></td>';
						$output .= '<td>
							<label class="inline-flex items-center cursor-pointer">
							<input type="checkbox" value="" data-branch-id="'.$branch->id.'" class="sr-only peer toggle-branch-enabled" '.checked($enabled ?? false, true, false).'/>
							<div
								class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[\'\'] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600 dark:peer-checked:bg-blue-600"
							></div>
						</label>
						</td>';
						$output .= '<td>'.$branch->description.'</td>';
						$output .= '<td>'.$week_days.'</td>';
						$output .= '<td><a href="'.$edit_url.'" class="edit-row"><span class="dashicons dashicons-edit"></span></a></td>';
						$output .= '<td class="text-center"><a href="#" class="remove_row"><span class="dashicons dashicons-no"></span></a></td>';
					$output .= '</tr>';

					$i++;
				}
			} else {
				$output .= '<tbody>
								<tr>
									<td class="dwds-custom-branch-blank-state" colspan="4"><p>'.__('No branches have been added.', 'dwds-plugin').'</p></td>
								</tr>
							</tbody>';
			}
		$output .= '</table>';

		$output .= '<form action="'.htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'utf-8').'?page=woo-delivery-slots-branches&update=true" method="POST" class="pt-25">';
			if ( function_exists('wp_nonce_field') ) {
				$output .= wp_nonce_field('dwds-add-new-branch');
			}
			$output .= '<h2>Add new branch</h2>';
			$output .= '<table class="form-table add-new-branch">
			<tbody>
				<tr>
					<th scope="row"><label for="branch_name">Name of new branch</label></th>
					<td><input name="branch_name" type="text" id="branch_name" value="" class="regular-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="branch_description">Description</label></th>
					<td><textarea name="branch_description" id="branch_description" value="" class="regular-text high"></textarea></td>
				</tr>
				<tr>
					<td class="padding-left-zero"><input type="submit" name="dwds-add-new-branch" href="#" id="add_branch" class="button button-primary" value="Add new branch"></td>
				</tr>

			</tbody>
		</table>';
		$output .= '</form>';

		return $output;
	}

	private function get_branch_edit_content($branch_id)
	{
		// $output = '<div class="wrap">';

		$this->save_branch_delivery_slots($branch_id);

		// $this->handle_notices();

		$branch_id = isset($_GET['branch']) ? sanitize_text_field($_GET['branch']) : 'main_branch';

		$branch = $this->get_branch($branch_id);
		$output = '<h1>Delivery schedule for the <strong><code>'.esc_html($branch->name).'</code></strong> branch</h1>';
		$output .= '<div id="delivery-tabs">';

		$delivery_manager = new DWDS_Delivery_Manager();
		$delivery_list = $delivery_manager->get_delivery_list();

		if ( empty($delivery_list) ) {
			echo '<div class="wrap"><div class="notice notice-error"><p>You must create at least one delivery method first. <a href="admin.php?page=woo-delivery-slots-delivery-options" class="highlight">Delivery options</a></p></div></div>';
			return;
		}

		$output .= '<h2>Avalible delivery methods</h2>';

		$output .= '<ul class="nav-tab-wrapper">';
		foreach ($delivery_list as $k => $delivery) {
			$active_tab = ( $k == 0 ) ? ' nav-tab-active' : '';
			$output .= '<li class="nav-tab '.$active_tab.'"><a href="#tabs-'.$delivery->id.'">'.esc_html($delivery->name).'</a></li>';
		}

		$output .= '</ul>';
	
		$output .= '<form method="post">';

		$schedules = $this->get_branch_delivery_slots($branch_id);

		$grouped_schedule = [];

		foreach ($schedules as $slot) {
			$did = $slot['delivery_id'];
			$day = $slot['weekday'];
			if (!isset($grouped_schedule[$did][$day])) {
				$grouped_schedule[$did][$day] = ['enabled' => (bool) $slot['enabled'], 'slots' => []];
			}
		
			$grouped_schedule[$did][$day]['slots'][] = [
				'from' => substr($slot['time_from'], 0, 5),
				'to' => substr($slot['time_to'], 0, 5),
				'capacity' => $slot['capacity'],
			];
		}
	
		// $schedule = [];
		// foreach ($rows as $row) {
		// 	$day = $row['weekday'];
		// 	$schedule[$day]['enabled'] = $row['enabled'];
		// 	$schedule[$day]['slots'][] = [
		// 		'from'     => $row['time_from'],
		// 		'to'       => $row['time_to'],
		// 		'capacity' => $row['capacity']
		// 	];
		// }

		foreach ($delivery_list as $k => $delivery) {

			$delivery_id = $delivery->id;

			$output .= '<div class="tabs-content" data-delivery-id="'.$delivery->id.'" id="tabs-'.$delivery_id.'">';

			$output .= '<h3 class="text-xl font-bold mb-4">Delivery method: ' . esc_html($delivery->name) . '</h3>';
			$output .= '<input type="hidden" name="delivery_ids[]" value="' . $delivery_id . '">';
			// foreach ($this->week_days as $day) {
			// 	$day_data = $schedule[$day] ?? ['enabled' => false, 'slots' => []];
			
			// 	$output .= '<div class="border border-gray-300 rounded-lg p-4 mb-6 shadow-sm">';
			// 	$output .= '<label class="inline-flex items-center gap-2 mb-2 font-semibold text-lg">';
			// 	$output .= '<input type="checkbox" name="day[' . $day . ']" class="form-checkbox h-4 w-4 text-blue-600" ' . checked($day_data['enabled'] ?? false, true, false) . '>';
			// 	$output .= ucfirst($day);
			// 	$output .= '</label>';
			
			// 	$output .= '<div class="space-y-2 slots" data-day="' . $day . '">';
			
			// 	$slots = $day_data['slots'] ?? [['from' => '', 'to' => '', 'capacity' => '']];
			// 	foreach ($slots as $slot) {
			// 		$output .= '<div class="flex gap-3 items-center slot-group">';
			// 		$output .= '<input type="time" name="from[' . $day . '][]" value="' . esc_attr($slot['from']) . '" class="border rounded px-2 py-1 w-20">';
			// 		$output .= '<span>&#8594;</span>';
			// 		$output .= '<input type="time" name="to[' . $day . '][]" value="' . esc_attr($slot['to']) . '" class="border rounded px-2 py-1 w-20">';
			// 		$output .= '<input type="number" name="capacity[' . $day . '][]" value="' . esc_attr($slot['capacity']) . '" placeholder="Capacity" class="border rounded px-2 py-1 w-20">';
			// 		$output .= '<button type="button" class="remove-slot text-red-600 hover:underline">Del</button>';
			// 		$output .= '</div>';
			// 	}
			
			// 	$output .= '</div>'; // .slots
			// 	$output .= '<button type="button" class="add-slot mt-2 text-sm text-blue-600 hover:underline" data-day="' . $day . '">+ Add timeslot</button>';
			// 	$output .= '</div>';
			// }

			foreach ($this->week_days as $day) {
				$day_data = $grouped_schedule[$delivery_id][$day] ?? ['enabled' => false, 'slots' => []];
		
				$output .= '<div class="border border-gray-300 rounded-lg p-4 mb-6 shadow-sm">';
				$output .= '<label class="flex items-center gap-2 mb-2 font-semibold text-lg">';
				$output .= '<input type="hidden" name="day[' . $delivery_id . '][' . $day . ']" >';
				$output .= '<input type="checkbox" name="day[' . $delivery_id . '][' . $day . '][enabled]" ' .
						   checked($day_data['enabled'] ?? false, true, false) . '>';
				$output .= ucfirst($day);
				$output .= '</label>';
		
				$output .= '<div class="space-y-2 slots" data-delivery="' . $delivery_id . '" data-day="' . $day . '">';
		
				$slots = $day_data['slots'] ?: [];
				foreach ($slots as $slot) {
					$output .= '<div class="flex gap-3 items-center slot-group">';
					$output .= '<input type="time" name="from[' . $delivery_id . '][' . $day . '][]" value="' . esc_attr($slot['from']) . '" class="border rounded px-2 py-1 w-20">';
					$output .= '<span>&#8594;</span>';
					$output .= '<input type="time" name="to[' . $delivery_id . '][' . $day . '][]" value="' . esc_attr($slot['to']) . '" class="border rounded px-2 py-1 w-20">';
					$output .= '<input type="number" name="capacity[' . $delivery_id . '][' . $day . '][]" value="' . esc_attr($slot['capacity']) . '" class="border rounded px-2 py-1 w-20">';
					$output .= '<button type="button" class="remove-slot text-red-600 hover:underline">Del</button>';
					$output .= '</div>';
				}
		
				$output .= '</div>';
				$output .= '<button type="button" class="add-slot mt-2 text-sm text-blue-600 hover:underline" data-delivery="' . $delivery_id . '" data-day="' . $day . '">+ Add timeslot</button>';
				$output .= '</div>';
			}
			$output .= '</div>'; //.tabs-content
		}
				
		$output .= '<button type="submit" class="button button-primary">Save changes</button>';
		$output .= '</form>';

		// $output .= '</div>'; // .wrap

		return $output;
	}

	function get_branches()
    {
		$branches = $this->databases_handler->dwds_get_branches();
		return $branches;
    }

    private function get_branch($branch_id)
    {
		$branches = $this->databases_handler->dwds_get_branch($branch_id);
		return $branches;
    }

	function add_new_branch()
	{
		if ( isset($_POST['dwds-add-new-branch']) ) {
			if ( function_exists('check_admin_referer') ) {
				check_admin_referer('dwds-add-new-branch');
			}

			$branch_name = sanitize_text_field( $_POST['branch_name'] );
			$branch_description = sanitize_text_field( $_POST['branch_description'] );

			if ( empty( $branch_name ) || ! $this->is_valid_branch_name( $branch_name ) ) {
				new DWDS_Admin_WP_Notice_Handler([ 'error' => 'Wrong branch name' ]);
				return false;
			}

			$check_exists = $this->databases_handler->check_branch_exists($branch_name);

			if ( $check_exists ) {
				new DWDS_Admin_WP_Notice_Handler([ 'error' => 'Branch name is already used' ]);
				return false;
			}

			// good, let's go further
			$create_branch = $this->create_new_branch($branch_name, $branch_description);
			new DWDS_Admin_WP_Notice_Handler([ 'success' => 'Branch <strong>'.$branch_name.'</strong> created' ]);
			return true;
		}
	}

	function is_valid_branch_name($string)
	{
		return preg_match('/^[\p{Hebrew}a-zA-Z0-9 \-]+$/u', $string);
	}

	function create_new_branch($branch_name, $branch_description)
	{
		$created_at = wp_date('Y-m-d H:i:s');
		$branches = $this->databases_handler->create_new_branch($branch_name, $branch_description, $created_at);
	}

	function get_branch_delivery_slots($branch_id)
	{
		$slots = $this->databases_handler->get_branch_delivery_slots($branch_id);
		return $slots;
	}

	function save_branch_delivery_slots($branch_id)
	{
		// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		// 	$submitted = [];

		// 	foreach ($this->week_days as $day) {
		// 		$submitted[$day] = [
		// 			'enabled' => isset($_POST['day'][$day]),
		// 			'slots' => []
		// 		];
		
		// 		$froms = $_POST['from'][$day] ?? [];
		// 		$tos = $_POST['to'][$day] ?? [];
		// 		$caps = $_POST['capacity'][$day] ?? [];
		
		// 		foreach ($froms as $i => $from) {
		// 			$to = $tos[$i] ?? '';
		// 			$cap = $caps[$i] ?? 0;
		
		// 			if ($from && $to) {
		// 				$submitted[$day]['slots'][] = [
		// 					'from' => sanitize_text_field($from),
		// 					'to' => sanitize_text_field($to),
		// 					'capacity' => intval($cap),
		// 					'enabled' => 1
		// 				];
		// 			}
		// 		}
		// 	}
		
		// 	$existing = $this->get_branch_delivery_slots($branch_id);
		
		// 	$existing_map = [];
		// 	foreach ($existing as $row) {
		// 		$key = $row['weekday'] . '|' . $row['time_from'] . '|' . $row['time_to'];
		// 		$existing_map[$key] = $row;
		// 	}
		
		// 	$new_keys = [];
		
		// 	foreach ($submitted as $day => $data) {
		// 		$is_enabled = $data['enabled'];
		
		// 		if (empty($data['slots'])) {
		// 			continue;
		// 		}
		
		// 		foreach ($data['slots'] as $slot) {
		// 			$key = $day . '|' . $slot['from'] . '|' . $slot['to'];
		// 			$new_keys[] = $key;
		
		// 			if (isset($existing_map[$key])) {
		// 				$existing_slot = $existing_map[$key];
		// 				if (
		// 					intval($existing_slot['capacity']) != $slot['capacity'] ||
		// 					intval($existing_slot['enabled']) != intval($is_enabled)
		// 				) {

		// 					$this->databases_handler->update_row_branch_delivery_slots($existing_slot, $slot, $is_enabled);
		// 				}
		// 				unset($existing_map[$key]); // Уже обработали
		// 			} else {
		// 				$this->databases_handler->insert_row_branch_delivery_slots($branch_id, $day, $slot, $is_enabled);
		// 			}
		// 		}
		// 	}
		
		// 	foreach ($existing_map as $key => $slot) {
		// 		$this->databases_handler->delete_row_branch_delivery_slots($slot);
		// 	}

		// 	$this->wp_notices = [ 'success' => 'Changed saved' ];
		// }

		// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		// 	// echo '<pre style="direction: ltr;">'; print_r($_POST); echo '</pre>';
		// 	$day_data      = $_POST['day'] ?? [];
		// 	$from_data     = $_POST['from'] ?? [];
		// 	$to_data       = $_POST['to'] ?? [];
		// 	$capacity_data = $_POST['capacity'] ?? [];
		
		// 	// Получаем существующие записи из БД
		// 	$existing_rows = $wpdb->get_results(
		// 		$wpdb->prepare("SELECT * FROM {$table} WHERE branch_id = %d", $branch_id),
		// 		ARRAY_A
		// 	);

		// 	// echo '<pre style="direction: ltr;">'; print_r($existing); echo '</pre>';
		
		// 	// Индексируем по delivery_id + weekday + time_from + time_to
		// 	$existing_index = [];
		// 	foreach ($existing_rows as $row) {
		// 		$key = "{$row['delivery_id']}_{$row['weekday']}_{$row['time_from']}_{$row['time_to']}";
		// 		$existing_index[$key] = $row;
		// 	}

		// 	echo '<pre style="direction: ltr;">'; print_r($existing_index); echo '</pre>';
		
		// 	$new_keys = []; // для отслеживания того, что нужно оставить
		
		// 	foreach ($day_data as $delivery_id => $days_array) {
		// 		foreach ($this->week_days as $day) {
		// 			$enabled = isset($day_data[$delivery_id][$day]) ? 1 : 0;
		
		// 			$from = $from_data[$delivery_id][$day] ?? [];
		// 			$to = $to_data[$delivery_id][$day] ?? [];
		// 			$capacity = $capacity_data[$delivery_id][$day] ?? [];
		
		// 			// Если день выключен, но всё равно хотим сохранить его состояние
		// 			if (empty($from)) {
		// 				$key = "{$delivery_id}_{$day}_00:00_00:00";
		// 				$new_keys[] = $key;
		
		// 				if (!isset($existing_index[$key])) {
		// 					// $wpdb->insert($table, [
		// 					// 	'branch_id'    => $branch_id,
		// 					// 	'delivery_id'  => $delivery_id,
		// 					// 	'weekday'      => $day,
		// 					// 	'enabled'      => 0,
		// 					// 	'time_from'    => '00:00',
		// 					// 	'time_to'      => '00:00',
		// 					// 	'capacity'     => 0,
		// 					// 	'created_at'   => current_time('mysql'),
		// 					// 	'updated_at'   => current_time('mysql'),
		// 					// ]);
		// 				} elseif ($existing_index[$key]['enabled'] != 0) {
		// 					// Обновим если состояние отличается
		// 					$wpdb->update($table, [
		// 						'enabled'    => 0,
		// 						'updated_at' => current_time('mysql')
		// 					], ['id' => $existing_index[$key]['id']]);
		// 				}
		
		// 				continue;
		// 			}
		
		// 			for ($i = 0; $i < count($from); $i++) {
		// 				$f = sanitize_text_field($from[$i]);
		// 				$t = sanitize_text_field($to[$i]);
		// 				$c = intval($capacity[$i]);
		// 				$key = "{$delivery_id}_{$day}_{$f}_{$t}";
		// 				$new_keys[] = $key;
		
		// 				if (!isset($existing_index[$key])) {
		// 					// Вставить новую запись
		// 					$wpdb->insert($table, [
		// 						'branch_id'    => $branch_id,
		// 						'delivery_id'  => $delivery_id,
		// 						'weekday'      => $day,
		// 						'enabled'      => $enabled,
		// 						'time_from'    => $f,
		// 						'time_to'      => $t,
		// 						'capacity'     => $c,
		// 						'created_at'   => current_time('mysql'),
		// 						'updated_at'   => current_time('mysql'),
		// 					]);
		// 				} else {
		// 					// Обновить только если что-то изменилось
		// 					$row = $existing_index[$key];
		// 					if ($row['enabled'] != $enabled || $row['capacity'] != $c) {
		// 						$wpdb->update($table, [
		// 							'enabled'    => $enabled,
		// 							'capacity'   => $c,
		// 							'updated_at' => current_time('mysql')
		// 						], ['id' => $row['id']]);
		// 					}
		// 				}
		// 			}
		// 		}
		// 	}
		
		// 	// Удалим записи, которых больше нет в новых данных
		// 	echo '<pre style="direction: ltr;">'; print_r($existing_index); echo '</pre>';
		// 	foreach ($existing_index as $key => $row) {
		// 		if (!in_array($key, $new_keys)) {
		// 			$wpdb->delete($table, ['id' => $row['id']]);
		// 		}
		// 	}
		
		// 	echo '<div class="notice notice-success is-dismissible"><p>Расписание успешно обновлено.</p></div>';
		// }
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$day_data      = $_POST['day'] ?? [];
			$from_data     = $_POST['from'] ?? [];
			$to_data       = $_POST['to'] ?? [];
			$capacity_data = $_POST['capacity'] ?? [];
		
			foreach ($day_data as $delivery_id => $days_array) {
				foreach ($this->week_days as $day) {
					$enabled = isset($day_data[$delivery_id][$day]['enabled']) ? 1 : 0;
					// $enabled = $day_data[$delivery_id][$day]['enabled'];

					$from = $from_data[$delivery_id][$day] ?? [];
					$to = $to_data[$delivery_id][$day] ?? [];
					$capacity = $capacity_data[$delivery_id][$day] ?? [];
		
					$this->databases_handler->delete_row_branch_delivery_slots($branch_id, $delivery_id, $day);
		
					for ($i = 0; $i < count($from); $i++) {
						$data = [
							'branch_id'    => $branch_id,
							'delivery_id'  => $delivery_id,
							'weekday'      => $day,
							'enabled'      => $enabled,
							'time_from'    => sanitize_text_field($from[$i]),
							'time_to'      => sanitize_text_field($to[$i]),
							'capacity'     => intval($capacity[$i]),
							'created_at'   => current_time('mysql'),
						];

						$this->databases_handler->insert_row_branch_delivery_slots($data);
					}
				}
			}

			new DWDS_Admin_WP_Notice_Handler([ 'success' => 'Shedule updated' ]);
		}
	}

	private function get_enabled_weekdays_for_branch($branch_id)
	{
		$data = $this->databases_handler->get_weekdays_for_table($branch_id, $this->week_days);
		$delivery_days = [];
		$output = '';

		foreach ($data as $row) {
			$delivery_days[$row['delivery_name']][] = ucfirst($row['weekday']);
		}

		foreach ($delivery_days as $delivery => $days) {
			$output .= "<strong>{$delivery}:</strong> " . implode(', ', $days) . "<br>";
		}

		$output = ( ! empty($output) ) ? $output : '&mdash;';

		return $output;
	}

	public function get_enabled_branches_list()
	{
		return $this->databases_handler->get_enabled_branches_list();
	}
}