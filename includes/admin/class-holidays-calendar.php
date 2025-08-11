<?php

/**
 * Digiproduct WooCommerce Delivery Slots / Holidays Calendar
 *
 * @package   WooCommerce Delivery Slots
 * @author    Digiproduct
 * @license   GPL-2.0+
 * @since     1.0.0
 */

class DWDS_Holidays_Calendar {
	private $branches_manager;
	private $holidays_calendar;

	function __construct() {
		$this->branches_manager = new DWDS_Branches_Manager();
		$this->holidays_calendar = get_option('dwds-holidays-calendar');

		// add_action( 'admin_init', [ $this, 'init_save_holidays_calendar' ], 10 );
		add_action( 'admin_enqueue_scripts', [ $this, 'holidays_calendar_json_callback' ], 101 );
	}

    function show_holidays_page()
    {

		// echo '<pre style="direction: ltr;">'; print_r($this->holidays_calendar); echo '</pre>';
		$this->save_holidays_calendar();

        $output = '<div class="wrap holidays-calendar-page p-4">';
        	$output .= '<form action="'.htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'utf-8').'?page=woo-delivery-slots-holidays-calendar&update=true" method="POST">';
				if ( function_exists('wp_nonce_field') ) {
					$output .= wp_nonce_field('dwds-edit-holidays-calendar');
				}
				$output .= '<div class="flex border-t">
						<div class="w-4/6 text-left">
							<h1 class="font-light leading-snug tracking-tight text-slate-600 mx-auto my-0 w-full text-2xl lg:max-w-3xl lg:text-5xl">'.get_admin_page_title().'</h1>
						</div>
						<div class="w-2/6 text-right">
							<button type="sumbit" name="dwds-save-holidays-calendar" id="dwds-save-holidays-calendar" class="text-white ml-auto bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">Save changes</button>
						</div>
					</div>';
				// $output .= '<div class="max-w-md p-4">';
				//     $output .= '<div id="calendar" class="border rounded p-2"></div>';
				//     $output .= '<input type="hidden" id="holiday-dates" name="holiday_dates" />';
				// $output .= '</div>';
				$output .= '
				<div>
					<div class="flex gap-4">
						<div class="p-4 max-w-[500px] content-center content-baseline">
							<div id="calendar" class="datepicker-picker inline-block rounded-lg bg-white dark:bg-gray-700 shadow-lg p-4"></div>
							<input type="hidden" id="holiday-dates" name="holiday_dates" />
						</div>
						<div class="p-4 flex-1 content-center content-baseline">
							<div id="accordion-collapse" data-accordion="collapse" data-active-classes="bg-blue-100 dark:bg-gray-800 text-blue-600 dark:text-white">

							</div>
						</div>
					</div>
				</div>
			'; // .wrap
			$output .= '</form>'; //
		$output .= '</div>'; // .wrap

		echo $output;
    }

	function init_save_holidays_calendar()
	{
		$this->save_holidays_calendar();
	}

	function get_calendar_days()
	{
		$dates = [];
	
		if ( ! empty($this->holidays_calendar) && is_array($this->holidays_calendar) ) {
			foreach ($this->holidays_calendar as $date => $value) {
				// var_dump($date);
				// var_dump($value);
				$dates[] = $date;
			}
		}
			
		return $dates;
	}

	function get_holidays_data()
	{
		return ( isset($this->holidays_calendar) ? $this->holidays_calendar : [] );
	}

	function holidays_calendar_json_callback()
	{
		wp_localize_script('dwds-holidays-calendar', 'dwdsHolidaysCalendar', ['calendar' => $this->get_calendar_days(), 'holidays_data' => $this->get_holidays_data(), 'branches' => $this->branches_manager->get_branches()]);
	}

	function save_holidays_calendar()
	{
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			if ( function_exists('check_admin_referer') ) {
				check_admin_referer('dwds-edit-holidays-calendar');
			}
			$holidays_calendar = ( isset($_POST['holidays_calendar']) ) ? $_POST['holidays_calendar'] : [];
			$holidays_calendar = $this->sanitize_recursive($holidays_calendar);

			update_option('dwds-holidays-calendar', $holidays_calendar);
			wp_redirect(add_query_arg(['updated' => '1'], $_SERVER['REQUEST_URI']));
			exit;
		}
	}

	function sanitize_recursive($data) {
		if (is_array($data)) {
			return array_map([$this, 'sanitize_recursive'], $data);
		}
		return sanitize_text_field($data);
	}
	
}

new DWDS_Holidays_Calendar();