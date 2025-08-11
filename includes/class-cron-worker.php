<?php

/**
 * Digiproduct WooCommerce Delivery Slots / Cron worker
 *
 * @package   WooCommerce Delivery Slots
 * @author    Digiproduct
 * @license   GPL-2.0+
 * @since     1.0.0
 */

class DWDS_Cron_Worker
{
    private $databases_handler;

    function __construct()
    {
        $this->databases_handler = new DWDSDatabasesHandler();

        add_filter( 'cron_schedules', [ $this, 'dwds_custom_cron_intervals' ] );
        add_action( 'wp', [ $this, 'dwds_schedule_slot_cleanup' ] );
        add_action( 'dwds_cron_delete_expired_slots', [ $this, 'dwds_delete_expired_slots' ] );
    }
    
    function dwds_custom_cron_intervals( $schedules )
    {
        $schedules['every_one_minutes'] = array(
            'interval' => 60, // 1 min
            'display'  => __( 'Every 1 Minute' )
        );
        // $schedules['every_five_minutes'] = array(
        //     'interval' => 300, // 5 min
        //     'display'  => __( 'Every 5 Minutes' )
        // );
        return $schedules;
    }

    function dwds_schedule_slot_cleanup()
    {
        if ( ! wp_next_scheduled( 'dwds_cron_delete_expired_slots' ) ) {
            wp_schedule_event( time(), 'every_one_minutes', 'dwds_cron_delete_expired_slots' );
        }
    }

    /**
     * Delete expired slots from dwds_reserved_slots table and sessions from woocommerce_sessions table
     */
    
    function dwds_delete_expired_slots()
    {
        // 1. delete from reserved_slots table
        $ids = $this->databases_handler->delete_expired_slots();
        if ( empty($ids) ) {
            return;
        }
        // 2. delete sessions from woocommerce_sessions table
        $expired_sessions = array_map( function( $row ) {
            return (int) $row->session_key;
        }, $ids );

        $this->databases_handler->delete_woocommerce_sessions_rows($expired_sessions);
    }
}

new DWDS_Cron_Worker();