<?php

/**
 * Digiproduct WooCommerce Delivery Slots / Slots reservation
 *
 * @package   WooCommerce Delivery Slots
 * @author    Anton Bond
 * @license   GPL-2.0+
 * @since     1.00
 */

defined( 'ABSPATH' ) || exit;

class DWDS_Slots_Reservation
{
    private $dwds_options;
    private $databases_handler;

    function __construct()
    {
        $this->dwds_options = new DWDS_General_Options();
        $this->databases_handler = new DWDSDatabasesHandler();

        add_action('wp_ajax_dwds_extend_timeslot', [ $this, 'dwds_extend_timeslot_callback' ] );
        add_action('wp_ajax_nopriv_dwds_extend_timeslot', [ $this, 'dwds_extend_timeslot_callback' ] );
    }

    function add_time_slot_reserve($delivery_method, $delivery_date, $delivery_time, $delivery_city)
    {
        $delivery_city = json_decode( stripslashes( $delivery_city ) );

        $reservation_time = $this->dwds_options->get_reservation_time();
        // $reserved_until = wp_date('Y-m-d H:i:s', strtotime("+{$reservation_time} minutes", current_time('timestamp')));
        $dt = new DateTime( current_time('mysql'), wp_timezone() );
        $dt->modify('+'.$reservation_time.' minutes');
        $reserved_until = $dt->format('Y-m-d H:i:s');

        $delivery_city_title = ( !empty( $delivery_city->title ) ) ? $delivery_city->title : '';
        $delivery_city_id    = ( !empty( $delivery_city->id ) ) ? $delivery_city->id : 0;

        $data = [
            'delivery_method_id' => $delivery_method,
            'session_key'        => WC()->session->get_customer_id(),
            'delivery_date'      => $delivery_date,
            'delivery_time'      => $delivery_time,
            'delivery_city'      => $delivery_city_title,
            'delivery_city_id'   => $delivery_city_id,
            'reserved'           => 0,
            'created_at'         => wp_date('Y-m-d H:i:s'),
            'reserved_until'     => $reserved_until,
        ];

        $reserve_id = $this->databases_handler->add_record_reserved_slots($data);

        if ($reserve_id) {
            WC()->session->set('dwds_reserve_id', $reserve_id);
        }
    }

    function delete_time_slot_reserve($reserve_id)
    {
        return $this->databases_handler->delete_time_slot_reserve($reserve_id);
    }

    function mark_time_slot_as_reserved($reserve_id)
    {
        $update = $this->databases_handler->update_reserve_time_slot($reserve_id);
        return $update;
    }

    function get_reserved_slots()
    {
        $reserved_slots = [];
        $reservations = $this->databases_handler->get_reserved_slots();

        if ( ! $reservations ) {
            return $reserved_slots;
        }

        $now = current_time('mysql');

        foreach ($reservations as $entry) {
            if ($entry->reserved == 1 && $entry->reserved_until < $now) {
                continue;
            }
        
            $delivery_method_id = $entry->delivery_method_id;

            $date = $entry->delivery_date;
            $time = $entry->delivery_time;
        
            if (!isset($reserved_slots[$delivery_method_id])) {
                $reserved_slots[$delivery_method_id] = [];
            }
        
            if (!isset($reserved_slots[$delivery_method_id][$date])) {
                $reserved_slots[$delivery_method_id][$date] = [];
            }
        
            if (!isset($reserved_slots[$delivery_method_id][$date][$time])) {
                $reserved_slots[$delivery_method_id][$date][$time] = 0;
            }
        
            $reserved_slots[$delivery_method_id][$date][$time]++;
        }

        return $reserved_slots;
    }

    function dwds_extend_timeslot_callback()
    {
        $session_key = WC()->session->get_customer_id();

        if ( ! $session_key ) {
            wp_send_json_error('something went wrong');
        }

        // get reserver timeslot
        $timeslot_row = $this->databases_handler->get_reserver_timeslot_by_session_key($session_key);

        if ( ! $timeslot_row ) {
            wp_send_json_error('This timeslot is no longer available. Please choose another one.');
        }
        
        $reservation_time = $this->dwds_options->get_reservation_time();

        $reserved_until = $timeslot_row->reserved_until;
        
        $time = new DateTime($reserved_until);
        $time->modify('+'.$reservation_time.' minutes');
        $new_time = $time->format('Y-m-d H:i:s');

        $this->databases_handler->update_reserver_timeslot_by_session_key($session_key, $new_time);
        wp_send_json_success('updated');
    }
}
