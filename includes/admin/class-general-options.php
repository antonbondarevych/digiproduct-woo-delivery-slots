<?php

/**
 * Digiproduct WooCommerce Delivery Slots / general options
 *
 * @package   WooCommerce Delivery Slots
 * @author    Digiproduct
 * @license   GPL-2.0+
 * @since     1.0.0
 */

class DWDS_General_Options
{
    private $weekdays = ['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];

    function __construct() {}

    public function show_options_page()
    {
        $this->save_general_options();

        // $output = '<div class="wrap">';
        // $output .= '<h1>'.get_admin_page_title().'</h1>';
        
        // $output .= '<form action="'.htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'utf-8').'?page=woo-delivery-slotsgeneral-options" method="POST">';
        // $output .= '<table class="form-table"><tbody>';
        // $output .= wp_nonce_field('save-general-options', 'save-general-options-nonce');

        // $start_day = $this->get_dwds_week_start_day();
        // $output .= '
        //     <tr>
        //         <th scope="row"><label for="week_start_day">Week start day</label></th>
        //         <td>
        //         <select name="week_start_day" id="week_start_day">';
        //         foreach ($this->weekdays as $day) {
        //             $label = ucfirst($day);
        //             $selected = selected($start_day, $day, false);
        //             $output .= '<option value="'.$day.'"'. $selected.'>'. $label .'</option>';
        //         }
        // $output .= '</select>
        //         </td>
        //     </tr>';
            
        // avalible days
        // $avalible_days = $this->get_number_avalible_days();

        // $output .= '
        //     <tr>
        //         <th scope="row"><label for="number_avalible_days">Number of available days</label></th>
        //         <td>
        //             <input style="max-width: 105px" type="number" min="1" id="number_avalible_days" name="number_avalible_days" value="'.$avalible_days.'">
        //         </td>
        //     </tr>';

        // delivery by default
        $default_delivery = $this->get_default_delivery();
        $delivery_manager = new DWDS_Delivery_Manager();
        $get_list_delivery = $delivery_manager->get_delivery_list();

        $list_delivery_labels = [];
        $list_delivery_ids = [];
        if (! empty( $get_list_delivery )) {
            foreach ($get_list_delivery as $delivery) {
                $list_delivery_labels[] = $delivery->name;
                $list_delivery_ids[]    = $delivery->id;
            }
        }

        $type_of_buttons = $this->get_type_of_buttons();

        $params = [
            'h1' => get_admin_page_title(),
            'tabs' => [
                'labels' => [
                    'general'      => 'General',
                    'popup_window' => 'Pop-up window',
                    'reservation' => 'Reservation',
                    'translations' => 'Translations',
                    'admin_dashboard' => 'Admin dashboard',
                ],
                'tab_general' => [
                    [
                        'type' => 'checkbox',
                        'title' => 'Enabled',
                        'name' => 'plugin_enabled',
                        'description' => 'Activates time slots feature for products',
                        'value' => $this->get_plugin_enabled()
                    ],
                    [
                        'type' => 'select',
                        'title' => 'Week start day',
                        'name' => 'week_start_day',
                        'description' => 'The day on which the week begins. Affects popup and dashboard settings',
                        'options' => $this->weekdays,
                        'labels' => '',
                        'selected' => $this->get_dwds_week_start_day(),
                    ],
                    [
                        'type' => 'checkbox',
                        'title' => 'Debug mode',
                        'name' => 'debug_mode',
                        'description' => 'Display additional information for debugging',
                        'value' => $this->get_debug_mode()
                    ],
                ],
                'tab_popup_window' => [
                    [
                        'type'        => 'section',
                        'title'       => 'Slot selection popup',
                    ],
                    [
                        'type' => 'checkbox',
                        'title' => 'Always show popup',
                        'name' => 'always_show_timeslot_popup',
                        'description' => 'Always show the timeslots popup when adding a product to the cart',
                        'value' => $this->get_always_show_timeslot_popup()
                    ],
                    [
                        'type' => 'number',
                        'title' => 'Number of available days',
                        'name' => 'number_avalible_days',
                        'description' => 'Number of days available for order',
                        'value' => $this->get_number_avalible_days(),
                        'min' => '1',
                        'max' => '',
                        'step' => '1',
                    ],
                    [
                        'type' => 'select',
                        'title' => 'Default delivery',
                        'name' => 'default_delivery',
                        'description' => 'Default delivery method',
                        'options' => $list_delivery_ids,
                        'labels' => $list_delivery_labels,
                        'selected' => $default_delivery,
                    ],
                    [
                        'type' => 'select',
                        'title' => 'Type of buttons',
                        'name' => 'type_of_buttons',
                        'description' => 'Method of displaying buttons',
                        'options' => ['button', 'select'],
                        'labels' => '',
                        'selected' => $type_of_buttons,
                    ],
                    [
                        'type' => 'checkbox',
                        'title' => 'Show delivery description',
                        'name' => 'show_delivery_description',
                        'description' => 'Show delivery description in popup window',
                        'value' => $this->get_show_delivery_description()
                    ],
                    [
                        'type' => 'checkbox',
                        'title' => 'Autoselect first delivery method',
                        'name' => 'autoselect_first_delivery_method',
                        'description' => 'Autoselect first delivery method',
                        'value' => $this->get_autoselect_first_delivery_method()
                    ],
                    [
                        'type' => 'checkbox',
                        'title' => 'Search by cities',
                        'name' => 'search_by_cities',
                        'description' => 'Activate city search first',
                        'value' => $this->get_search_by_cities()
                    ],
                    [
                        'type' => 'checkbox',
                        'title' => 'Show unavailable timeslots',
                        'name' => 'show_unavailable_timeslots',
                        'description' => 'Show timeslots that are already booked',
                        'value' => $this->get_show_unavailable_timeslots()
                    ],
                ],
                'tab_reservation' => [
                    [
                        'type' => 'number',
                        'title' => 'Reservation time',
                        'name' => 'reservation_time',
                        'description' => 'Reserve time in minutes. The expiration popup will be shown one minute before the time specified here.',
                        'value' => $this->get_reservation_time(),
                        'min' => '5',
                        'max' => '',
                        'step' => '1',
                    ],
                    [
                        'type' => 'checkbox',
                        'title' => 'Enable expired slot popup',
                        'name' => 'enable_expired_slot_popup',
                        'description' => 'Show expired slot popup warning',
                        'value' => $this->get_enable_expired_slot_popup()
                    ],
                ],
                'tab_translations' => [
                    [
                        'type'        => 'section',
                        'title'       => 'Labels',
                    ],
                    [
                        'type'        => 'text',
                        'title'       => 'Select shipping method',
                        'description' => 'Translation for select shipping method label',
                        'name'        => 'translation_select_shipping_method',
                        'value'       => $this->get_translation_select_shipping_method()
                    ],
                    [
                        'type'        => 'text',
                        'title'       => 'Select date',
                        'description' => 'Translation for select date label',
                        'name'        => 'translation_select_date',
                        'value'       => $this->get_translation_select_date()
                    ],
                    [
                        'type'        => 'text',
                        'title'       => 'Select time slot',
                        'description' => 'Translation for select time slote label',
                        'name'        => 'translation_select_timeslot',
                        'value'       => $this->get_translation_select_timeslot()
                    ],
                    [
                        'type'        => 'text',
                        'title'       => 'No slots available',
                        'description' => 'Translation for no slots avalible for this date',
                        'name'        => 'translation_no_slots_avalible',
                        'value'       => $this->get_translation_no_slots_avalible()
                    ],
                    [
                        'type'        => 'text',
                        'title'       => 'No delivery methods',
                        'description' => 'No delivery methods available',
                        'name'        => 'translation_no_delivery_methods_avalible',
                        'value'       => $this->get_translation_no_delivery_methods_avalible()
                    ],
                    [
                        'type' => 'checkbox',
                        'title' => 'Use site language for weekday names',
                        'name' => 'site_language_weekday_names',
                        'description' => 'Use site language setting for weekday names or your own translation',
                        'value' => $this->get_site_language_weekday_names()
                    ],
                    [
                        'type'        => 'text',
                        'title'       => 'Label for Sunday',
                        'description' => 'Label for Sunday',
                        'name'        => 'translation_label_for_sunday',
                        'value'       => $this->get_translation_label_for_sunday()
                    ],
                    [
                        'type'        => 'text',
                        'title'       => 'Label for Monday',
                        'description' => 'Label for Monday',
                        'name'        => 'translation_label_for_monday',
                        'value'       => $this->get_translation_label_for_monday()
                    ],
                    [
                        'type'        => 'text',
                        'title'       => 'Label for Tuesday',
                        'description' => 'Label for tuesday',
                        'name'        => 'translation_label_for_tuesday',
                        'value'       => $this->get_translation_label_for_tuesday()
                    ],
                    [
                        'type'        => 'text',
                        'title'       => 'Label for Wednesday',
                        'description' => 'Label for Wednesday',
                        'name'        => 'translation_label_for_wednesday',
                        'value'       => $this->get_translation_label_for_wednesday()
                    ],
                    [
                        'type'        => 'text',
                        'title'       => 'Label for Thursday',
                        'description' => 'Label for Thursday',
                        'name'        => 'translation_label_for_thursday',
                        'value'       => $this->get_translation_label_for_thursday()
                    ],
                    [
                        'type'        => 'text',
                        'title'       => 'Label for Friday',
                        'description' => 'Label for Friday',
                        'name'        => 'translation_label_for_friday',
                        'value'       => $this->get_translation_label_for_friday()
                    ],
                    [
                        'type'        => 'text',
                        'title'       => 'Label for Saturday',
                        'description' => 'Label for Saturday',
                        'name'        => 'translation_label_for_saturday',
                        'value'       => $this->get_translation_label_for_saturday()
                    ],
                    [
                        'type'        => 'section',
                        'title'       => 'Buttons',
                    ],
                    [
                        'type'        => 'text',
                        'title'       => 'Submit button text',
                        'description' => 'Translation for submit button text',
                        'name'        => 'translation_submit_button_text',
                        'value'       => $this->get_translation_submit_button_text()
                    ],
                    [
                        'type'        => 'section',
                        'title'       => 'Errors',
                    ],
                    [
                        'type'        => 'text',
                        'title'       => 'Choose delivery method',
                        'description' => 'You must choose delivery method',
                        'name'        => 'translation_choose_delivery_method',
                        'value'       => $this->get_translation_choose_delivery_method()
                    ],
                    [
                        'type'        => 'text',
                        'title'       => 'Choose delivery date',
                        'description' => 'You must choose delivery date',
                        'name'        => 'translation_choose_delivery_date',
                        'value'       => $this->get_translation_choose_delivery_date()
                    ],
                    [
                        'type'        => 'text',
                        'title'       => 'Choose time slot',
                        'description' => 'You must choose time slot',
                        'name'        => 'translation_choose_time_slot',
                        'value'       => $this->get_translation_choose_time_slot()
                    ],
                    [
                        'type'        => 'section',
                        'title'       => 'Expired slot warning popup',
                    ],
                    [
                        'type'        => 'text',
                        'title'       => 'Expired slot popup title',
                        'description' => 'Title of popup',
                        'name'        => 'translation_expired_slot_popup_title',
                        'value'       => $this->get_translation_expired_slot_popup_title()
                    ],
                    [
                        'type'        => 'text',
                        'title'       => 'Expired slot popup description',
                        'description' => 'Description of popup',
                        'name'        => 'translation_expired_slot_popup_description',
                        'value'       => $this->get_translation_expired_slot_popup_description()
                    ],
                    [
                        'type'        => 'text',
                        'title'       => 'Expired slot popup button text',
                        'description' => 'Button text',
                        'name'        => 'translation_expired_slot_popup_button_text',
                        'value'       => $this->get_translation_expired_slot_popup_button_text()
                    ],
                ],
                'tab_admin_dashboard' => [
                    [
                        'type'        => 'section',
                        'title'       => 'Orders settings',
                    ],
                    [
                        'type' => 'checkbox',
                        'title' => 'Show delivery in orders grid',
                        'name' => 'show_delivery_orders_grid',
                        'description' => 'Show delivery data in orders grid columns',
                        'value' => $this->show_delivery_orders_grid()
                    ],
                    [
                        'type' => 'select',
                        'title' => 'Show delivery after column',
                        'name' => 'get_delivery_after_column',
                        'description' => 'Show delivery data after column in order page',
                        'options' => ['after_order_details', 'after_billing_address', 'after_shipping_address'],
                        'labels' => ['After order details', 'After billing address', 'After shipping address'],
                        'selected' => $this->get_delivery_after_column(),
                    ],
                ]

            ],
        ];

        extract($params);

        $general_options = DWDS_PLUGIN_DIR . 'templates/admin/general-options.php';

        if (file_exists($general_options)) {
            include_once $general_options;
        }
    }

    function get_dwds_week_start_day()
    {
        return get_option('dwds_week_start_day', 'monday');
    }

    function get_plugin_enabled()
    {
        return (int)get_option('dwds_plugin_enabled', 0);
    }

    function get_site_language_weekday_names()
    {
        return (int)get_option('dwds_site_language_weekday_names', 1);
    }

    function get_debug_mode()
    {
        return (int)get_option('dwds_debug_mode', 0);
    }

    function get_autoselect_first_delivery_method()
    {
        return (int)get_option('dwds_autoselect_first_delivery_method', 0);
    }

    function get_show_delivery_description()
    {
        return (int)get_option('dwds_show_delivery_description', 0);
    }

    function get_search_by_cities()
    {
        return (int)get_option('dwds_search_by_cities', 0);
    }

    function get_show_unavailable_timeslots()
    {
        return (int)get_option('dwds_show_unavailable_timeslots', 0);
    }

    function get_always_show_timeslot_popup()
    {
        return (int)get_option('dwds_always_show_timeslot_popup', 1);
    }

    function get_enable_expired_slot_popup()
    {
        return (int)get_option('dwds_enable_expired_slot_popup', 0);
    }

    function get_number_avalible_days()
    {
        return (int)get_option('dwds_number_avalible_days', '14');
    }
    
    function get_reservation_time()
    {
        return (int)get_option('dwds_reservation_time', '15');
    }

    function get_default_branch()
    {
        return (int)get_option('dwds_default_branch', '1');
    }

    function get_default_delivery()
    {
        return (int)get_option('dwds_default_delivery', '1');
    }

    function get_type_of_buttons()
    {
        return get_option('dwds_type_of_buttons', 'button');
    }

    function get_translation_select_shipping_method()
    {
        return esc_attr(stripslashes( get_option('dwds_translation_select_shipping_method', 'Select shipping method') ));
    }

    function get_translation_select_date()
    {
        return esc_attr(stripslashes( get_option('dwds_translation_select_date', 'Select date') ));
    }

    function get_translation_select_timeslot()
    {
        return esc_attr(stripslashes( get_option('dwds_translation_select_timeslot', 'Select time slot') ));
    }

    function get_translation_submit_button_text()
    {
        return esc_attr(stripslashes( get_option('dwds_translation_submit_button_text', 'Order time slot') ));
    }

    function get_translation_no_slots_avalible()
    {
        return esc_attr(stripslashes( get_option('dwds_translation_no_slots_avalible', 'No available slots for this date') ));
    }

    function get_translation_no_delivery_methods_avalible()
    {
        return esc_attr(stripslashes( get_option('dwds_translation_no_delivery_methods_avalible', 'No delivery methods available') ));
    }

    function get_translation_choose_delivery_method()
    {
        return esc_attr(stripslashes( get_option('dwds_translation_choose_delivery_method', 'You must choose delivery method') ));
    }

    function get_translation_choose_delivery_date()
    {
        return esc_attr(stripslashes( get_option('dwds_translation_choose_delivery_date', 'You must choose delivery date') ));
    }

    function get_translation_choose_time_slot()
    {
        return esc_attr(stripslashes( get_option('dwds_translation_choose_time_slot', 'You must choose time slot') ));
    }

    function get_translation_expired_slot_popup_title()
    {
        return esc_attr(stripslashes( get_option('dwds_translation_expired_slot_popup_title', 'Are you still here?') ));
    }

    function get_translation_expired_slot_popup_description()
    {
        return esc_attr(stripslashes( get_option('dwds_translation_expired_slot_popup_description', 'We have detected that there has been no activity for 30 minutes. So that we can save your time slots, please confirm your presence.') ));
    }

    function get_translation_expired_slot_popup_button_text()
    {
        return esc_attr(stripslashes( get_option('dwds_translation_expired_slot_popup_button_text', "Yes, I'm still here.") ));
    }

    function get_translation_label_for_sunday()
    {
        return esc_attr(stripslashes( get_option('dwds_translation_label_for_sunday', '') ));
    }

    function get_translation_label_for_monday()
    {
        return esc_attr(stripslashes( get_option('dwds_translation_label_for_monday', '') ));
    }

    function get_translation_label_for_tuesday()
    {
        return esc_attr(stripslashes( get_option('dwds_translation_label_for_tuesday', '') ));
    }

    function get_translation_label_for_wednesday()
    {
        return esc_attr(stripslashes( get_option('dwds_translation_label_for_wednesday', '') ));
    }

    function get_translation_label_for_thursday()
    {
        return esc_attr(stripslashes( get_option('dwds_translation_label_for_thursday', '') ));
    }

    function get_translation_label_for_friday()
    {
        return esc_attr(stripslashes( get_option('dwds_translation_label_for_friday', '') ));
    }

    function get_translation_label_for_saturday()
    {
        return esc_attr(stripslashes( get_option('dwds_translation_label_for_saturday', '') ));
    }

    function show_delivery_orders_grid()
    {
        return (int)get_option('dwds_show_delivery_orders_grid', '1');
    }

    function get_delivery_after_column()
    {
        return get_option('dwds_get_delivery_after_column', 'after_billing_address');
    }

    function save_general_options()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // echo '<pre style="direction: ltr;">'; print_r($_POST); echo '</pre>';
            if (isset($_POST['dwds-save-general-options']) && check_admin_referer('save-general-options', 'save-general-options-nonce')) {
                if (isset($_POST['week_start_day'])) {
                    $value = sanitize_text_field($_POST['week_start_day']);
                    update_option('dwds_week_start_day', $value);
                }
                if (isset($_POST['number_avalible_days'])) {
                    $value = sanitize_text_field($_POST['number_avalible_days']);
                    update_option('dwds_number_avalible_days', $value);
                }

                if (isset($_POST['reservation_time'])) {
                    $value = sanitize_text_field($_POST['reservation_time']);
                    update_option('dwds_reservation_time', $value);
                }

                if (isset($_POST['type_of_buttons'])) {
                    $value = sanitize_text_field($_POST['type_of_buttons']);
                    update_option('dwds_type_of_buttons', $value);
                }

                // if (isset($_POST['default_branch'])) {
                //     $value = sanitize_text_field($_POST['default_branch']);
                //     update_option('dwds_default_branch', $value);
                // }

                if (isset($_POST['default_delivery'])) {
                    $value = sanitize_text_field($_POST['default_delivery']);
                    update_option('dwds_default_delivery', $value);
                }

                if (isset($_POST['plugin_enabled'])) {
                    update_option('dwds_plugin_enabled', 1);
                } else {
                    update_option('dwds_plugin_enabled', 0);
                }

                if (isset($_POST['debug_mode'])) {
                    update_option('dwds_debug_mode', 1);
                } else {
                    update_option('dwds_debug_mode', 0);
                }

                // TRANSLATIONS
                if (isset($_POST['translation_select_shipping_method'])) {
                    $value = sanitize_text_field($_POST['translation_select_shipping_method']);
                    update_option('dwds_translation_select_shipping_method', $value);
                }
                if (isset($_POST['translation_select_date'])) {
                    $value = sanitize_text_field($_POST['translation_select_date']);
                    update_option('dwds_translation_select_date', $value);
                }
                if (isset($_POST['translation_select_timeslot'])) {
                    $value = sanitize_text_field($_POST['translation_select_timeslot']);
                    update_option('dwds_translation_select_timeslot', $value);
                }
                if (isset($_POST['translation_submit_button_text'])) {
                    $value = sanitize_text_field($_POST['translation_submit_button_text']);
                    update_option('dwds_translation_submit_button_text', $value);
                }
                if (isset($_POST['translation_no_slots_avalible'])) {
                    $value = sanitize_text_field($_POST['translation_no_slots_avalible']);
                    update_option('dwds_translation_no_slots_avalible', $value);
                }
                if (isset($_POST['translation_no_delivery_methods_avalible'])) {
                    $value = sanitize_text_field($_POST['translation_no_delivery_methods_avalible']);
                    update_option('dwds_translation_no_delivery_methods_avalible', $value);
                }
                if (isset($_POST['translation_choose_delivery_method'])) {
                    $value = sanitize_text_field($_POST['translation_choose_delivery_method']);
                    update_option('dwds_translation_choose_delivery_method', $value);
                }
                if (isset($_POST['translation_choose_delivery_date'])) {
                    $value = sanitize_text_field($_POST['translation_choose_delivery_date']);
                    update_option('dwds_translation_choose_delivery_date', $value);
                }
                if (isset($_POST['translation_choose_time_slot'])) {
                    $value = sanitize_text_field($_POST['translation_choose_time_slot']);
                    update_option('dwds_translation_choose_time_slot', $value);
                }
                if (isset($_POST['translation_expired_slot_popup_title'])) {
                    $value = sanitize_text_field($_POST['translation_expired_slot_popup_title']);
                    update_option('dwds_translation_expired_slot_popup_title', $value);
                }
                if (isset($_POST['translation_expired_slot_popup_description'])) {
                    $value = sanitize_text_field($_POST['translation_expired_slot_popup_description']);
                    update_option('dwds_translation_expired_slot_popup_description', $value);
                }
                if (isset($_POST['translation_expired_slot_popup_button_text'])) {
                    $value = sanitize_text_field($_POST['translation_expired_slot_popup_button_text']);
                    update_option('dwds_translation_expired_slot_popup_button_text', $value);
                }
                if (isset($_POST['translation_label_for_sunday'])) {
                    $value = sanitize_text_field($_POST['translation_label_for_sunday']);
                    update_option('dwds_translation_label_for_sunday', $value);
                }
                if (isset($_POST['translation_label_for_monday'])) {
                    $value = sanitize_text_field($_POST['translation_label_for_monday']);
                    update_option('dwds_translation_label_for_monday', $value);
                }
                if (isset($_POST['translation_label_for_tuesday'])) {
                    $value = sanitize_text_field($_POST['translation_label_for_tuesday']);
                    update_option('dwds_translation_label_for_tuesday', $value);
                }
                if (isset($_POST['translation_label_for_wednesday'])) {
                    $value = sanitize_text_field($_POST['translation_label_for_wednesday']);
                    update_option('dwds_translation_label_for_wednesday', $value);
                }
                if (isset($_POST['translation_label_for_thursday'])) {
                    $value = sanitize_text_field($_POST['translation_label_for_thursday']);
                    update_option('dwds_translation_label_for_thursday', $value);
                }
                if (isset($_POST['translation_label_for_friday'])) {
                    $value = sanitize_text_field($_POST['translation_label_for_friday']);
                    update_option('dwds_translation_label_for_friday', $value);
                }
                if (isset($_POST['translation_label_for_saturday'])) {
                    $value = sanitize_text_field($_POST['translation_label_for_saturday']);
                    update_option('dwds_translation_label_for_saturday', $value);
                }


                if (isset($_POST['show_delivery_description'])) {
                    update_option('dwds_show_delivery_description', 1);
                } else {
                    update_option('dwds_show_delivery_description', 0);
                }
                if (isset($_POST['autoselect_first_delivery_method'])) {
                    update_option('dwds_autoselect_first_delivery_method', 1);
                } else {
                    update_option('dwds_autoselect_first_delivery_method', 0);
                }
                if (isset($_POST['site_language_weekday_names'])) {
                    update_option('dwds_site_language_weekday_names', 1);
                } else {
                    update_option('dwds_site_language_weekday_names', 0);
                }


                if (isset($_POST['search_by_cities'])) {
                    update_option('dwds_search_by_cities', 1);
                } else {
                    update_option('dwds_search_by_cities', 0);
                }

                if (isset($_POST['show_unavailable_timeslots'])) {
                    update_option('dwds_show_unavailable_timeslots', 1);
                } else {
                    update_option('dwds_show_unavailable_timeslots', 0);
                }

                if (isset($_POST['always_show_timeslot_popup'])) {
                    update_option('dwds_always_show_timeslot_popup', 1);
                } else {
                    update_option('dwds_always_show_timeslot_popup', 0);
                }

                if (isset($_POST['enable_expired_slot_popup'])) {
                    update_option('dwds_enable_expired_slot_popup', 1);
                } else {
                    update_option('dwds_enable_expired_slot_popup', 0);
                }
                
                if (isset($_POST['show_delivery_orders_grid'])) {
                    update_option('dwds_show_delivery_orders_grid', 1);
                } else {
                    update_option('dwds_show_delivery_orders_grid', 0);
                }

                if (isset($_POST['get_delivery_after_column'])) {
                    $value = sanitize_text_field($_POST['get_delivery_after_column']);
                    update_option('dwds_get_delivery_after_column', $value);
                }

                new DWDS_Admin_WP_Notice_Handler([ 'success' => 'Options saved' ], $is_tailwind = true);
            }
        }
    }

    public function get_order_week_days()
    {
        $start_day = $this->get_dwds_week_start_day();
        $start_index = array_search($start_day, $this->weekdays);
        $new_order = array_merge(array_slice($this->weekdays, $start_index), array_slice($this->weekdays, 0, $start_index));

        return $new_order;
    }

    function get_translations()
    {
        $translations = [];

        $translations['select_shipping_method'] = $this->get_translation_select_shipping_method();
        $translations['select_date'] = $this->get_translation_select_date();
        $translations['select_timeslot'] = $this->get_translation_select_timeslot();
        $translations['button_text'] = $this->get_translation_submit_button_text();
        $translations['no_slots_avalible'] = $this->get_translation_no_slots_avalible();
        $translations['no_delivery_methods_avalible'] = $this->get_translation_no_delivery_methods_avalible();
        $translations['choose_delivery_method'] = $this->get_translation_choose_delivery_method();
        $translations['choose_delivery_date'] = $this->get_translation_choose_delivery_date();
        $translations['choose_time_slot'] = $this->get_translation_choose_time_slot();
        $translations['weekdays_lables'] = [
            'sunday' => $this->get_translation_label_for_sunday(),
            'monday' => $this->get_translation_label_for_monday(),
            'tuesday' => $this->get_translation_label_for_tuesday(),
            'wednesday' => $this->get_translation_label_for_wednesday(),
            'thursday' => $this->get_translation_label_for_thursday(),
            'friday' => $this->get_translation_label_for_friday(),
            'saturday' => $this->get_translation_label_for_saturday(),
        ];

        // expired popup
        $translations['expired_slot_popup_title'] = $this->get_translation_expired_slot_popup_title();
        $translations['expired_slot_popup_description'] = $this->get_translation_expired_slot_popup_description();
        $translations['expired_slot_popup_button_text'] = esc_attr(stripslashes( $this->get_translation_expired_slot_popup_button_text() ));

        return $translations;
    }
}
