<?php

/**
 * Digiproduct WooCommerce Delivery Slots / Admin options
 *
 * @package   WooCommerce Delivery Slots
 * @author    Digiproduct
 * @license   GPL-2.0+
 * @since     1.0.0
 */

defined( 'ABSPATH' ) || exit;

class DWDS_Delivery_Json_Data
{
    private $branches_manager;
    private $delivery_manager;
    private $databases_handler;
    private $dwds_options;
    private $required_pages;
    private $slots_reservation;
    private $cart_logic;
    private $holidays_calendar;

    function __construct()
    {
        $this->databases_handler = new DWDSDatabasesHandler();
        $this->branches_manager = new DWDS_Branches_Manager();
        $this->delivery_manager = new DWDS_Delivery_Manager();
        $this->dwds_options = new DWDS_General_Options();
        $this->required_pages = new DWDS_Required_Pages_Validator();
        $this->slots_reservation = new DWDS_Slots_Reservation();
        $this->cart_logic = new DWDS_Cart_Logic();
        $this->holidays_calendar = new DWDS_Holidays_Calendar();

        add_action( 'woocommerce_after_add_to_cart_button', [ $this, 'load_popup_template' ] );
        add_action( 'wp_footer', [ $this, 'load_popup_template' ], 10 );
        add_action( 'wp_footer', [ $this, 'load_expired_cart_popup_template' ], 11 );
        add_action( 'wp_enqueue_scripts', [ $this, 'add_frontend_js_scripts' ] );
        add_action( 'wp_enqueue_scripts', [ $this, 'add_frontend_styles' ] );

        add_action('wp_ajax_dwds_get_delivery_schedule', [ $this, 'dwds_get_delivery_schedule_callback' ] );
        add_action('wp_ajax_nopriv_dwds_get_delivery_schedule', [ $this, 'dwds_get_delivery_schedule_callback' ] );
    }
    
    /**
     * Retrieves available delivery slot data for each branch and delivery method.
     *
     * This function builds a structured array of delivery time slots based on:
     * - enabled branches,
     * - a date-to-weekday mapping,
     * - available time slots (with capacity and time range),
     * - reserved slots data,
     * - the setting for showing unavailable time slots.
     *
     * For each branch and delivery method, it returns a list of available slots per date,
     * including time range and remaining capacity. Past slots and fully booked slots are excluded
     * unless the `show_unavailable_timeslots` option is enabled.
     *
     * @return array|null Structured delivery data in the following format:
     */

    function get_delivery_data_json()
    {
        $branches = $this->branches_manager->get_enabled_branches_list();
        if ( ! $branches )
            return;

        $product_id = $_GET['product_id'];

        $branch_ids = array_column($branches, 'id');

        $date_map = $this->get_dates();

        $placeholders = implode(',', array_fill(0, count($branch_ids), '%d'));
        $weekdays = array_unique(array_values($date_map));
        $weekday_placeholders = implode(',', array_fill(0, count($weekdays), '%s'));
    
        $avalible_slots = $this->databases_handler->get_avalible_slots($branch_ids, $placeholders, $weekday_placeholders, $weekdays);

        $reserved_slots = $this->slots_reservation->get_reserved_slots();
        
        $show_unavailable_timeslots = $this->dwds_options->get_show_unavailable_timeslots();

        // $reservation_time = $this->holidays_calendar->get_holidays_data();

        // echo '<pre style="direction: ltr;">'; print_r($reservation_time); echo '</pre>';

        // echo '<pre style="direction: ltr;">'; print_r($reserved_slots); echo '</pre>';

        $deliveryData = [];
    
        foreach ($branch_ids as $branch_id) {
            $deliveryData[$branch_id] = [
                'methods' => []
            ];
        }
    
        foreach ($avalible_slots as $row) {
            $branch_id = $row->branch_id;
            $delivery_id = $row->delivery_id;
            $delivery_name = $row->delivery_name;

            $future_purchase_time = false;
    
            if (!isset($deliveryData[$branch_id]['methods'][$delivery_id])) {
                $deliveryData[$branch_id]['methods'][$delivery_id] = [
                    'name' => $delivery_name,
                    'slots' => []
                ];
            }

            if (isset($product_id) && $product_id > 0) {
                $future_purchase_only = get_post_meta($product_id, 'enable_future_purchase_only', true);

                if ( $future_purchase_only == "yes") {
                    $future_purchase_time = new DateTime('now', wp_timezone());
                    $future_purchase_time->modify('+27 hours');
                    // $future_purchase_time = $now->format('Y-m-d H:i:s');
                }
            }

            foreach ($date_map as $date => $weekday) {
                if ($weekday === $row->weekday) {
                    $time_from = substr($row->time_from, 0, 5);
                    $time_to   = substr($row->time_to, 0, 5);
                    $time_slot_key = $time_from . '–' . $time_to;
                    $row_date = new DateTime($date);
                    $row_date->setTimezone(wp_timezone());

                    // get the count of occupied slots
                    $reserved_count = $reserved_slots[$delivery_id][$date][$time_slot_key] ?? 0;

                    // calculate the remaining capacity
                    $available_capacity = max(0, (int)$row->capacity - $reserved_count);

                    $current_time = current_time('timestamp');
                    $slot_end_time = strtotime($date . ' ' . $time_to);

                    // If the timeslot is already in the past, set the capacity to 0
                    if ( $slot_end_time < $current_time ) {
                        $available_capacity = 0;
                    }

                    // if row date = current date (today)
                    if ( $row_date->format('Y-m-d') == current_time('Y-m-d') ) {
                        $plus_4_hours = $current_time + (5 * 60 * 60); // plus 5 hours

                        if ( $slot_end_time < $plus_4_hours )  {
                            $available_capacity = 0;
                        }
                    }


                    if ( $show_unavailable_timeslots || $available_capacity > 0 ) {
                        $deliveryData[$branch_id]['methods'][$delivery_id]['slots'][$date][] = [
                            'time_from' => $time_from,
                            'time_to'   => $time_to,
                            'capacity'  => $available_capacity,
                        ];
                    }

                    // ПРОДУКТ 27 ЧАСОВ 
                    if (isset($product_id) && $product_id > 0) {
                        
                        $max_value = get_product_daily_stock($product_id, $date);

                        if ( $max_value === 0 )  {
                            $deliveryData[$branch_id]['methods'][$delivery_id]['slots'][$date] = [];
                        }

                        if ( $future_purchase_time ) {
                            // для 27 часов продукта удалим сегодняшний день
                            if ( date('Y-m-d') == $date ) {
                                $deliveryData[$branch_id]['methods'][$delivery_id]['slots'][$date] = [];
                            }

                            if ($future_purchase_time->format('Y-m-d') === $row_date->format('Y-m-d')) {
                                // var_dump((int)$future_purchase_time->format('H'));
                                // echo "Даты совпадают по дню, месяцу и году";
                                if (isset($deliveryData[$branch_id]['methods'][$delivery_id]['slots'][$date])) {
                                    foreach ($deliveryData[$branch_id]['methods'][$delivery_id]['slots'][$date] as $key => &$slot) {
                                        // var_dump($slot);
                                        // Собираем полную дату-время окончания слота
                                        $slot_end = new DateTime($row_date->format('Y-m-d') . ' ' . $slot['time_to'], new DateTimeZone('Asia/Jerusalem'));
                                
                                        // Если слот уже завершился до текущего времени — обнуляем
                                        if ($slot_end < $future_purchase_time) {
                                            // var_dump($slot_end);
                                            // var_dump($future_purchase_time);
                                            $deliveryData[$branch_id]['methods'][$delivery_id]['slots'][$date][$key]['capacity'] = 0;
                                        }
                                    }
                                    // unset($slot); // разрыв ссылки на последний элемент
                                }


                                if ((int)$future_purchase_time->format('H') >= 16) {
                                    $deliveryData[$branch_id]['methods'][$delivery_id]['slots'][$date] = [];
                                }
                            }

                            // var_dump($future_purchase_time);


                            // if ($future_purchase_time > $row_date) {
                            //     $available_capacity = 0;
                            //     $deliveryData[$branch_id]['methods'][$delivery_id]['slots'][$date] = [];
                            // } 
                        }
                    }
                    // ПРОДУКТ 27 ЧАСОВ 
                    // error_reporting(E_ALL);
                    // ini_set('display_errors', '1');

                    // if ( $row_date->format('Y-m-d') == current_time('Y-m-d') ) {
                        
                    // }
                } elseif (!isset($deliveryData[$branch_id]['methods'][$delivery_id]['slots'][$date])) {
                    $deliveryData[$branch_id]['methods'][$delivery_id]['slots'][$date] = [];
                }
            }

            // echo '<pre style="direction: ltr;">'; print_r($deliveryData[$branch_id]['methods'][$delivery_id]['slots']); echo '</pre>';
        }

        foreach ($deliveryData as $branch_id => &$branch_info) {
            foreach ($branch_info['methods'] as &$method) {
                foreach ($date_map as $date => $weekday) {
                    if (!isset($method['slots'][$date])) {
                        $method['slots'][$date] = [];
                    }
                }
    
                ksort($method['slots']);
            }
        }

        // avoid empty dates (capacity = 0)
        foreach ($deliveryData as $branch_id => &$branch) {
            foreach ($branch['methods'] as $method_id => &$method) {
                foreach ($method['slots'] as $date => $slots) {
                    $all_zero = true;
        
                    foreach ($slots as $slot) {
                        if (!empty($slot['capacity'])) {
                            $all_zero = false;
                            break;
                        }
                    }
        
                    if ($all_zero) {
                        $method['slots'][$date] = [];
                    }
                }
            }
        }
        unset($branch);
        unset($method);

        // echo '<pre style="direction: ltr;">'; print_r($deliveryData); echo '</pre>';
    
        return $deliveryData;
    }

    function add_frontend_js_scripts()
    {
        if ( ! $this->required_pages->is_plugin_required() ) return;

        wp_enqueue_script('dwds-log-styled', DWDS_PLUGIN_URL . 'assets/js/log-styled.js', [], false, true);
        wp_enqueue_script('dwds-common', DWDS_PLUGIN_URL . 'assets/js/dwds-common.js', [], false, true);
        // wp_localize_script('dwds-common', 'dwdsDeliveryData', $this->get_delivery_data_json());
        

        wp_localize_script('dwds-common', 'dwdsDeliveryData', [
            'ajax_url' => admin_url('admin-ajax.php'),
            // 'nonce'    => wp_create_nonce('dwds_delivery_nonce'),
        ]);

        wp_localize_script('dwds-common', 'dwdsDeliverySettings', $this->get_delivery_settings_json());

        wp_enqueue_script('dwds-reserve-timer', DWDS_PLUGIN_URL . 'assets/js/dwds-reserve-timer.js', [], false, true);
    }

    function dwds_get_delivery_schedule_callback()
    {
        wp_send_json($this->get_delivery_data_json());
    }

    function get_dates()
    {
        $start_date = new DateTime();
        $days = $this->dwds_options->get_number_avalible_days();
        $dates = [];
        for ($i = 0; $i < $days; $i++) {
            $dates[] = clone $start_date;
            $start_date->modify('+1 day');
        }

        $date_map = [];
        foreach ($dates as $dateObj) {
            $date = $dateObj->format('Y-m-d');
            $weekday = strtolower($dateObj->format('l')); // monday, tuesday, etc.
            $date_map[$date] = $weekday;
        }
        return $date_map;
    }

    function load_popup_template()
    {
        if ( ! $this->required_pages->is_plugin_required() ) return;

        $params = [
            'submit_button_label'    => $this->dwds_options->get_translation_submit_button_text(),
            'select_shipping_method' => $this->dwds_options->get_translation_select_shipping_method(),
        ];

        extract($params);

        $theme_template = get_stylesheet_directory() . '/digiproduct-woo-delivery-slots/delivery-slots-popup.php';
        $plugin_template = DWDS_PLUGIN_DIR . 'templates/delivery-slots-popup.php';

        if (file_exists($theme_template)) {
            include_once $theme_template;
        } else {
            include_once $plugin_template;
        }
    }

    function load_expired_cart_popup_template()
    {
        if ( ! $this->required_pages->is_plugin_required() ) return;

        $params = [
            'popup_title' => $this->dwds_options->get_translation_expired_slot_popup_title(),
            'popup_description' => $this->dwds_options->get_translation_expired_slot_popup_description(),
            'popup_button_text' => $this->dwds_options->get_translation_expired_slot_popup_button_text(),
        ];

        extract($params);

        $theme_template = get_stylesheet_directory() . '/digiproduct-woo-delivery-slots/expired-slot-popup.php';
        $plugin_template = DWDS_PLUGIN_DIR . 'templates/expired-slot-popup.php';

        if (file_exists($theme_template)) {
            include_once $theme_template;
        } else {
            include_once $plugin_template;
        }
    }

    function get_delivery_settings_json()
    {
        $json = [];

        // $json['defaultBranchId'] = (int) $this->dwds_options->get_default_branch(); 
        $json['defaultDeliveryId'] = (int) $this->dwds_options->get_default_delivery(); 
        $json['deliveryDates']     = $this->get_dates();
        $json['translations']      = $this->dwds_options->get_translations();
        $json['ajax_add_to_cart']  = ( 'yes' === get_option( 'woocommerce_enable_ajax_add_to_cart' ) ) ? true : false;
        $json['type_of_buttons']   = $this->dwds_options->get_type_of_buttons();
        $json['site_locale']       = get_locale();
        $json['autoselect_first_delivery_method'] = $this->dwds_options->get_autoselect_first_delivery_method();
        $json['search_by_cities']  = $this->dwds_options->get_search_by_cities();
        $json['admin_ajax']        = admin_url('admin-ajax.php');
        $json['google_image']      = get_template_directory_uri() . '/images/google_icon.svg';
        $json['no_city_delivery']  = '<div class="missing-shippings-wrapper"><h3>מצטערים, אנחנו לא מגיעים ליישוב שלך :)</h3><span>נשמח לעזור לך בטלפון 03-7889999</span></div>';
        $json['is_single_product'] = is_product() ? 1 : 0;
        $json['debug_mode']        = $this->dwds_options->get_debug_mode();
        $json['timeslot_choosen']  = $this->cart_logic->is_timeslot_choosen() ? 1 : 0;
        $json['reservation_time']  = $this->dwds_options->get_reservation_time();
        $json['always_show_timeslot_popup']  = $this->dwds_options->get_always_show_timeslot_popup();
        $json['site_language_weekday_names']  = $this->dwds_options->get_site_language_weekday_names();

        $show_delivery_description = $this->dwds_options->get_show_delivery_description();
        if ( $show_delivery_description ) {
            $json['deliveries_description']  = $this->delivery_manager->get_deliveries_description();
        }

        return $json;
    }

    function add_frontend_styles() 
    {
        if ( ! $this->required_pages->is_plugin_required() ) return;

        wp_enqueue_style('dwds-popup-styles', DWDS_PLUGIN_URL . 'assets/css/dwds-popup-styles.css', [], DWDS_VERSION);
        
    }
}

new DWDS_Delivery_Json_Data();