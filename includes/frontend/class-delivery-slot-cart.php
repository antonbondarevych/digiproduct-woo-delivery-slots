<?php

/**
 * Digiproduct WooCommerce Delivery Slots / Cart logic
 *
 * @package   WooCommerce Delivery Slots
 * @author    Digiproduct
 * @license   GPL-2.0+
 * @since     1.0.0
 */

class DWDS_Cart_Logic
{
    private $dwds_options;
    private $databases_handler;
    private $delivery_after_column_hook;
    private $slots_reservation;
    
    function __construct()
    {
        $this->dwds_options = new DWDS_General_Options();
        $this->databases_handler = new DWDSDatabasesHandler();
        $this->slots_reservation = new DWDS_Slots_Reservation();

        $this->get_delivery_after_column_hook();

        // add_filter('woocommerce_add_cart_item_data', [$this, 'add_slot_to_cart_item'], 10, 3);
        // add_filter('woocommerce_get_item_data', [$this, 'display_delivery_slot_in_cart'], 10, 3);

        add_action('wp_ajax_dwds_add_to_cart_with_delivery', [ $this, 'dwds_handle_add_to_cart' ]);
        add_action('wp_ajax_nopriv_dwds_add_to_cart_with_delivery', [ $this,  'dwds_handle_add_to_cart' ]);
        // add_action('woocommerce_before_cart_table', [ $this,  'display_delivery_data_in_cart' ]);
        add_action('woocommerce_checkout_create_order', [ $this, 'dwds_add_delivery_data_for_order' ], 10, 2 );
        add_action($this->delivery_after_column_hook, [ $this, 'dwds_display_delivery_data_order_page' ], 10, 1 );
        

        add_filter('manage_edit-shop_order_columns', [ $this, 'dwds_add_delivery_info_in_order_columns' ]);
        add_action('manage_shop_order_posts_custom_column', [ $this, 'dwds_manage_delivery_data_order_page' ], 10, 2 );
    }

    function add_slot_to_cart_item($cart_item_data, $product_id, $variation_id)
    {
        if (isset($_POST['dwds_delivery_method'])) {
            $cart_item_data['dwds_delivery_method'] = sanitize_text_field($_POST['dwds_delivery_method']);
        }
        if (isset($_POST['dwds_delivery_date'])) {
            $cart_item_data['dwds_delivery_date'] = sanitize_text_field($_POST['dwds_delivery_date']);
        }
        if (isset($_POST['dwds_delivery_timeslot'])) {
            $cart_item_data['dwds_delivery_timeslot'] = sanitize_text_field($_POST['dwds_delivery_timeslot']);
        }
        return $cart_item_data;
    }

    function display_delivery_slot_in_cart($item_data, $cart_item)
    {
        if (isset($cart_item['dwds_delivery_method'])) {
            $item_data[] = [
                'key'   => __('Delivery method', DWDS_PLUGIN_DOMAIN),
                'value' => esc_html($cart_item['dwds_delivery_method']),
            ];
            $item_data[] = [
                'key'   => __('Delivery date', DWDS_PLUGIN_DOMAIN),
                'value' => esc_html($cart_item['dwds_delivery_date']),
            ];
            $item_data[] = [
                'key'   => __('Delivery timeslot', DWDS_PLUGIN_DOMAIN),
                'value' => esc_html($cart_item['dwds_delivery_timeslot']),
            ];
        }
        return $item_data;
    }

    function dwds_handle_add_to_cart()
    {
        $order_again = false;

        if ( isset($_POST['order_again']) && $_POST['order_again'] == 1 && isset($_POST['order_again_id']) && $_POST['order_again_id'] > 0 ) {
            $redirect_to = $this->handle_order_again($_POST['order_again_id']);
            $order_again = true;
        } else {
            if (!isset($_POST['product_id'])) {
                wp_send_json_error(['message' => 'wrong product_id']);
            }
        }


        $reserve_id = WC()->session->get('dwds_reserve_id');

        // var_dump($dwds_reserve_id);
        // check if user already have reserve
        // if ( WC()->session->get('dwds_reserve_id') > 0 ) {
        //     wp_send_json_error(['message' => 'you already reserved timeslot']);
        // }
  
        $product_id = intval($_POST['product_id']);
        $quantity = intval($_POST['quantity'] ?? 1);
        $delivery_method = sanitize_text_field($_POST['dwds_delivery_method'] ?? '');
        $delivery_date = sanitize_text_field($_POST['dwds_delivery_date'] ?? '');
        $delivery_time = sanitize_text_field($_POST['dwds_delivery_timeslot'] ?? '');
        $delivery_city = sanitize_text_field($_POST['dwds_delivery_city'] ?? '');

        // check if time slot avalible
        $avalibe_capacity = $this->check_if_timeslot_avalible($delivery_method, $delivery_date, $delivery_time, $delivery_city);

        if ( ! $avalibe_capacity) {
            wp_send_json_error(['message' => 'No availability for this time slot']);
        }

        // all good, keep going
        WC()->session->set('dwds_delivery_method', $delivery_method);
        WC()->session->set('dwds_delivery_date', $delivery_date);
        WC()->session->set('dwds_delivery_time', $delivery_time);
        WC()->session->set('dwds_delivery_city', $delivery_city);

        if ( $product_id > 0 && !$order_again ) {
            $added = WC()->cart->add_to_cart($product_id, $quantity);

            if ( ! $added )
                wp_send_json_error(['message' => 'something went wrong']);
        }

        if ( $reserve_id > 0 ) {
            // add reservation
            $this->slots_reservation->delete_time_slot_reserve($reserve_id);
        }

        $this->slots_reservation->add_time_slot_reserve($delivery_method, $delivery_date, $delivery_time, $delivery_city);
        
        $answer['message'] = 'product added';
        
        if ( isset($redirect_to) ) {
            $answer['redirect_to'] = $redirect_to;
        }

        wp_send_json_success($answer);
    }

    function check_if_timeslot_avalible($delivery_method, $delivery_date, $delivery_time, $delivery_city)
    {

        //TODO : add get bracn id logic
        // !!!! this is temporary method for getting branch id
        $dayOfWeek = $this->get_weekday_by_date($delivery_date);
        $branch_id = ($dayOfWeek == 'Saturday') ? 2 : 1;

        // get day of week by date
        $weekday = strtolower( date('l', strtotime($delivery_date)) );

        // get capacity of date
        $times = explode('–', $delivery_time);
        $time_from = trim($times[0]);
        $time_to = trim($times[1]);
        $time_from = date("H:i:s", strtotime($time_from));
        $time_to = date("H:i:s", strtotime($time_to));

        // total capacity of timeslot
        $capacity = $this->get_capacity_of_timeslot($delivery_method, $branch_id, $weekday, $time_from, $time_to);

        if ( ! $capacity ) {
            return;
        }

        $capacity = $capacity->capacity;

        // get occupied timeslots capacity
        $reserved_slots = $this->slots_reservation->get_reserved_slots();
        $reserved_count = $reserved_slots[$delivery_method][$delivery_date][$delivery_time] ?? 0;

        // check if there are still available cpacaity
        $avalible_capacity = $capacity - $reserved_count;

        return $avalible_capacity > 0;
    }

    function get_weekday_by_date($date)
    {
        $dayOfWeek = date('l', strtotime($date));
        return $dayOfWeek;
    }

    function get_capacity_of_timeslot($delivery_method, $branch_id, $weekday, $time_from, $time_to)
    {
        return $this->databases_handler->get_capacity_for_timeslot($delivery_method, $branch_id, $weekday, $time_from, $time_to);
    }

    function display_delivery_data_in_cart()
    {
        $data = $this->get_delivery_cart_data();

        echo '<pre style="direction: ltr;">'; print_r($data); echo '</pre>';
    }

    public function get_delivery_cart_data()
    {
        /*
        жобавил првоерку сессии так как при сохранении домашней страницы в админке была ошибка
        CRITICAL Uncaught Error: Call to a member function get() on null in .../class-delivery-slot-cart.php:196
        */
        $session = WC()->session;
        if ( ! $session ) {
            return false; // или логировать, или fallback
        }
        
        $delivery_method_id = (int) WC()->session->get('dwds_delivery_method');

        if ( ! $delivery_method_id > 0 )
            return false;

        $delivery_manager = new DWDS_Delivery_Manager();
        $delivery = $delivery_manager->get_delivery($delivery_method_id);


        if ( ! $delivery )
            return false;

        return [
            'delivery_method' => $delivery->name,
            'delivery_date'   => WC()->session->get('dwds_delivery_date'),
            'delivery_time'   => WC()->session->get('dwds_delivery_time'),
            'delivery_city'   => json_decode( stripslashes( WC()->session->get('dwds_delivery_city') ), true )
        ];
    }

    function dwds_add_delivery_data_for_order($order, $data )
    {
        $delivery_method = WC()->session->get('dwds_delivery_method');
        $delivery_date   = WC()->session->get('dwds_delivery_date');
        $delivery_time   = WC()->session->get('dwds_delivery_time');
        $delivery_city   = WC()->session->get('dwds_delivery_city');

        $delivery_city = stripslashes($delivery_city);
    
        if ( $delivery_method ) {
            $order->update_meta_data('dwds_delivery_method', $delivery_method);
        }
        if ( $delivery_date ) {
            $order->update_meta_data('dwds_delivery_date', $delivery_date);
        }
        if ( $delivery_time ) {
            $order->update_meta_data('dwds_delivery_time', $delivery_time);
        }
        if ( $delivery_city ) {
            $order->update_meta_data('dwds_delivery_city', $delivery_city);
        }

        $delivery_city = json_decode($delivery_city);


        // $data = [
        //     'delivery_method_id' => $delivery_method,
        //     'delivery_date'      => $delivery_date,
        //     'delivery_time'      => $delivery_time,
        //     'delivery_city'      => $delivery_city->title,
        //     'delivery_city_id'   => $delivery_city->id,
        //     'reserved'           => 1,
        //     'created_at'         => wp_date('Y-m-d H:i:s')
        // ];

        // order complete, mark tiem slot as reserved
        $reserve_id = WC()->session->get('dwds_reserve_id');
        $mark = $this->slots_reservation->mark_time_slot_as_reserved($reserve_id);

        if ( $mark ) {
            // clean up plugin sessions values
            $this->unset_sessions_values();
        }
    }

    function dwds_display_delivery_data_order_page( $order )
    {
        $html = '<div class="order_data_column">';
    
        $delivery_method_id = $order->get_meta('dwds_delivery_method');
        $delivery_date      = $order->get_meta('dwds_delivery_date');
        $delivery_time      = $order->get_meta('dwds_delivery_time');
        $delivery_city      = json_decode( $order->get_meta('dwds_delivery_city') );

        $html .= '<h4>Delivery info</h4>';
        if ( $delivery_city ) {
            $city_name = ( isset($delivery_city->title) ) ?? $delivery_city->title;
            $city_price = ( isset($delivery_city->price) ) ?? $delivery_city->price;
            $html .= '<p><strong>City:</strong> ' . esc_html($city_name) . '</p>';
            $html .= '<p><strong>Price:</strong> ' . esc_html($city_price) . '</p>';
        }
        if ( $delivery_method_id ) {
            $delivery_manager = new DWDS_Delivery_Manager();
            $delivery = $delivery_manager->get_delivery($delivery_method_id);

            $html .= '<p><strong>Delivery method:</strong> ' . esc_html($delivery->name) . '</p>';
        }
        if ( $delivery_date ) {
            $html .= '<p><strong>Delivery date:</strong> ' . esc_html($delivery_date) . '</p>';
        }
        if ( $delivery_time ) {
            $html .= '<p><strong>Delivery time:</strong> ' . esc_html($delivery_time) . '</p>';
        }

        // Данные сохраняются через эту ыункцию function add_address_data_to_order( WC_Order $order, array $data )
        $addr = $order->get_meta('_arcaffe_selected_address', true);
        if ( is_array( $addr ) || !empty( $addr ) ) {
            $html .=  '<p><strong>First name:</strong> ' . esc_html( $addr['first_name'] ?? '' ) . '<br>';
            $html .=  '<p><strong>Last name:</strong> ' . esc_html( $addr['last_name'] ?? '' ) . '</p>';
            $html .=  '<p><strong>Email:</strong> ' . esc_html( $addr['email'] ?? '' ) . '</p>';
            $html .=  '<p><strong>Phone:</strong> ' . esc_html( $addr['phone'] ?? '' ) . '</p>';
            $html .=  '<p><strong>City:</strong> ' . esc_html( $addr['city'] ?? '' ) . '</p>';
            $html .=  '<p><strong>Street:</strong> ' . esc_html( $addr['street'] ?? '' ) . '</p>';
            $html .=  '<p><strong>House:</strong> ' . esc_html( $addr['house'] ?? '' ) . '</p>';
            $html .=  '<p><strong>Entry:</strong> ' . esc_html( $addr['entry'] ?? '' ) . '</p>';
            $html .=  '<p><strong>Apartment:</strong> ' . esc_html( $addr['apartment'] ?? '' ) . '</p>';
            $html .=  '<p><strong>Floor:</strong> ' . esc_html( $addr['floor'] ?? '' ) . '</p>';
            $html .=  '<p><strong>Notes:</strong> ' . esc_html( $addr['notes'] ?? '' ) . '</p>';
            $html .=  '<p><strong>Additional billing name:</strong> ' . esc_html( $addr['additional_billing_name'] ?? '' ) . '</p>';
            $html .=  '<p><strong>Additional billing email:</strong> ' . esc_html( $addr['additional_billing_email'] ?? '' ) . '</p>';
        }

        

        $html .=  '</div>';

        echo $html;
    }

    function dwds_add_delivery_info_in_order_columns( $columns )
    {
        $show_delivery_orders_grid = $this->dwds_options->show_delivery_orders_grid();
        if (!$show_delivery_orders_grid) return $columns;

        $new_columns = [];

        foreach ( $columns as $key => $column ) {
            $new_columns[ $key ] = $column;
    
            if ( 'order_status' === $key ) {
                $new_columns['dwds_delivery_info'] = 'Delivery info';
            }
        }
    
        return $new_columns;
    }

    function dwds_manage_delivery_data_order_page( $column, $post_id )
    {
        $show_delivery_orders_grid = $this->dwds_options->show_delivery_orders_grid();
        if (!$show_delivery_orders_grid) return;

        if ( 'dwds_delivery_info' === $column ) {
            $html = '';
            $order = wc_get_order( $post_id );
    
            $delivery_method_id = $order->get_meta('dwds_delivery_method');
            $delivery_date      = $order->get_meta('dwds_delivery_date');
            $delivery_time      = $order->get_meta('dwds_delivery_time');
            $delivery_city      = json_decode( $order->get_meta('dwds_delivery_city') );

            if( $delivery_method_id == '') {
                return;
            }

            $delivery_manager = new DWDS_Delivery_Manager();
            $delivery = $delivery_manager->get_delivery($delivery_method_id);
            $delivery_name = $delivery->name;

            if ( $delivery_city && isset($delivery_city->title) && !empty($delivery_city->title) ) {
                $html .= esc_html($delivery_city->title) . ', ';
            }

            if ( $delivery ) {
                $html .= esc_html($delivery_name) . ', ';
            }

            if ( $delivery_date || $delivery_time ) {
                $html .= esc_html($delivery_date) . ' (' . esc_html($delivery_time) . ')';
            }
    
            echo $html;
        }
    }

    function get_delivery_after_column_hook()
    {
        $delivery_after_column = $this->dwds_options->get_delivery_after_column();

        switch ($delivery_after_column) {
            case 'after_order_details':
                $hook = 'woocommerce_admin_order_data_after_order_details';
                break;
            case 'after_billing_address':
                $hook = 'woocommerce_admin_order_data_after_billing_address';
                break;
            case 'after_shipping_address':
                $hook = 'woocommerce_admin_order_data_after_shipping_address';
                break;
            default:
                $hook = 'woocommerce_admin_order_data_after_billing_address';
        }

        $this->delivery_after_column_hook = $hook;
    }

    function unset_sessions_values()
    {
        WC()->session->__unset('dwds_reserve_id');
        WC()->session->__unset('dwds_delivery_method');
        WC()->session->__unset('dwds_delivery_date');
        WC()->session->__unset('dwds_delivery_time');
    }

    function is_timeslot_choosen()
    {
        $delivery_method = WC()->session->get('dwds_delivery_method');
        $delivery_date   = WC()->session->get('dwds_delivery_date');
        $delivery_time   = WC()->session->get('dwds_delivery_time');

        if ( ! empty($delivery_method) && ! empty($delivery_date) && ! empty($delivery_time) ) {
            return true;
        } else {
            return false;
        }
    }

    function handle_order_again($order_id)
    {
        $order = wc_get_order( $order_id );

        if ( $order && $order->get_user_id() === get_current_user_id() ) {
            foreach ( $order->get_items() as $item ) {
                $product_id = $item->get_product_id();
                $quantity   = $item->get_quantity();
        
                WC()->cart->add_to_cart( $product_id, $quantity );
            }
        }

        return wc_get_cart_url();
    }
}

// new DWDS_Cart_Logic();
