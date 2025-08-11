<?php

/**
 * Digiproduct WooCommerce Delivery Slots / Database Handler
 *
 * @package   WooCommerce Delivery Slots
 * @author    Digiproduct
 * @license   GPL-2.0+
 * @since     1.0.0
 */

defined( 'ABSPATH' ) || exit;

class DWDSDatabasesHandler
{
    protected $wpdb;
    protected $branches;
    protected $delivery;
    protected $branch_delivery_slots;
    protected $reserved_slots;
    protected $woocommerce_sessions;


    function __construct()
    {
        global $wpdb;
        $this->wpdb                  = $wpdb;
        $this->branches              = $this->wpdb->prefix . 'dwds_branches';
        $this->delivery              = $this->wpdb->prefix . 'dwds_delivery';
        $this->branch_delivery_slots = $this->wpdb->prefix . 'dwds_branch_delivery_slots';
        $this->reserved_slots        = $this->wpdb->prefix . 'dwds_reserved_slots';
        $this->woocommerce_sessions  = $this->wpdb->prefix . 'woocommerce_sessions';
    }

    function dwds_get_branches()
    {
        $branches = $this->wpdb->get_results("SELECT * FROM $this->branches");
        return $branches;
    }

    function dwds_get_branch($branch_id)
    {
        $branches = $this->wpdb->get_row("SELECT * FROM $this->branches WHERE id = $branch_id");
        return $branches;
    }

    function check_branch_exists($branch_name)
    {
        $branch = $this->wpdb->get_col("SELECT * FROM $this->branches WHERE `name` = '$branch_name'");
        return $branch;
   }

    function create_new_branch($branch_name, $branch_description, $created_at)
    {
        $create = $this->wpdb->insert( $this->branches, [ 'name' => $branch_name, 'enabled' => 0, 'description' => $branch_description, 'created_at' => $created_at ] );
        return $create;
    }

    function get_enabled_branches_list()
    {
        $branch = $this->wpdb->get_results("SELECT * FROM $this->branches WHERE `enabled` = 1", ARRAY_A);
        return $branch;
    }

    function toggle_branch_enabled($branch_id, $enabled)
    {
        return $this->wpdb->update(
            $this->branches,
            ['enabled' => $enabled],
            ['id' => $branch_id]
        );
    }

    function get_delivery_list()
    {
        $delivery = $this->wpdb->get_results("SELECT * FROM $this->delivery");
        return $delivery;
    }

    function get_delivery($delivery_id)
    {
        $delivery = $this->wpdb->get_row("SELECT * FROM $this->delivery WHERE id = $delivery_id");
        return $delivery;
    }

    function check_delivery_exists($branch_name)
    {
        $delivery = $this->wpdb->get_col("SELECT * FROM $this->delivery WHERE `name` = '$branch_name'");
        return $delivery;
    }


    function create_new_delivery($branch_name, $delivery_description, $created_at)
    {
        $create = $this->wpdb->insert( $this->delivery, [ 'name' => $branch_name, 'description' => $delivery_description, 'created_at' => $created_at ] );
        return $create;
    }

    function edit_delivery($delivery_id, $delivery_name, $delivery_description)
    {
        return $this->wpdb->update( $this->delivery,
        [ 'name' => $delivery_name, 'description' => $delivery_description ],
        [ 'id' => $delivery_id ] );
    }

    function get_branch_delivery_slots($branch_id)
    {
		$rows = $this->wpdb->get_results("
            SELECT
                id, delivery_id, branch_id, weekday,
                TIME_FORMAT(time_from, '%H:%i') AS time_from,
                TIME_FORMAT(time_to, '%H:%i') AS time_to,
                capacity, enabled, created_at
            FROM {$this->branch_delivery_slots}
            WHERE branch_id = $branch_id
        ", ARRAY_A);

        return $rows;
    }

    function update_row_branch_delivery_slots($existing_slot, $slot, $is_enabled)
    {
        return $this->wpdb->update($this->branch_delivery_slots, [
            'capacity' => $slot['capacity'],
            'enabled' => $is_enabled ? 1 : 0
        ], [
            'id' => $existing_slot['id']
        ]);
    }

    function insert_row_branch_delivery_slots($data)
    {
        return $this->wpdb->insert($this->branch_delivery_slots, $data);
    }

    function delete_row_branch_delivery_slots($branch_id, $delivery_id, $day)
    {
        return $this->wpdb->delete($this->branch_delivery_slots, [
            'branch_id'    => $branch_id,
            'delivery_id'  => $delivery_id,
            'weekday'      => $day
        ]);
    }

    function get_weekdays_for_table($branch_id, $week_days)
    {
        $week_days = "'" . implode("','", $week_days) . "'";
        return $this->wpdb->get_results("
            SELECT d.name AS delivery_name, s.weekday
            FROM $this->branch_delivery_slots s
            JOIN $this->delivery d ON d.id = s.delivery_id
            WHERE s.enabled = 1 AND s.branch_id = $branch_id
            GROUP BY d.name, s.weekday
            ORDER BY d.name, FIELD(s.weekday, $week_days);
        ", ARRAY_A);
    }

    function get_avalible_slots($branch_ids, $placeholders, $weekday_placeholders, $weekdays)
    {
        $query = $this->wpdb->prepare("
            SELECT s.*, d.name AS delivery_name
            FROM $this->branch_delivery_slots s
            INNER JOIN $this->delivery d ON d.id = s.delivery_id
            WHERE s.branch_id IN ($placeholders)
            AND s.weekday IN ($weekday_placeholders)
            AND s.enabled = 1
        ", array_merge($branch_ids, $weekdays));
    
        $results = $this->wpdb->get_results($query);

        return $results;
    }

    function add_record_reserved_slots($data)
    {
        $insert = $this->wpdb->insert($this->reserved_slots, $data);
        return $this->wpdb->insert_id;
    }

    function update_reserve_time_slot($reserve_id)
    {
        return $this->wpdb->update( 
            $this->reserved_slots,
            [ 'reserved' => 1 ],
            [ 'id' => $reserve_id ]
        );
    }

    function delete_time_slot_reserve($reserve_id)
    {
        return $this->wpdb->delete( 
            $this->reserved_slots,
            [ 'id' => $reserve_id ]
        );
    }

    function get_reserved_slots()
    {
        return $this->wpdb->get_results("SELECT * FROM $this->reserved_slots");
    }

    function get_reserver_timeslot_by_session_key($session_key)
    {
        return $this->wpdb->get_row("SELECT * FROM $this->reserved_slots WHERE `session_key` = '$session_key'");
    }

    function update_reserver_timeslot_by_session_key($session_key, $reserved_until)
    {
        return $this->wpdb->update( 
            $this->reserved_slots,
            [ 'reserved_until' => $reserved_until ],
            [ 'session_key' => $session_key ]
        );
    }

    // cron
    function delete_expired_slots()
    {
        $now = wp_date('Y-m-d H:i:s');
        $expired_rows = $this->wpdb->get_results(
            $this->wpdb->prepare(
                "SELECT id, session_key FROM $this->reserved_slots WHERE reserved_until < %s",
                $now
            )
        );

        $expired_ids = array_map( function( $row ) {
            return (int) $row->id;
        }, $expired_rows );

        if ( ! empty( $expired_ids ) ) {
            $placeholders = implode( ',', array_fill( 0, count( $expired_ids ), '%d' ) );
            $this->wpdb->query( $this->wpdb->prepare(
                "DELETE FROM $this->reserved_slots WHERE id IN ($placeholders)",
                ...$expired_ids
            ) );
        }

        return $expired_rows;
    }

    function delete_woocommerce_sessions_rows($sessions_ids)
    {
        $placeholders = implode( ',', array_fill( 0, count( $sessions_ids ), '%d' ) );
        $this->wpdb->query( $this->wpdb->prepare(
            "DELETE FROM $this->woocommerce_sessions WHERE session_key IN ($placeholders)",
            ...$sessions_ids
        ) );
    }

    function get_capacity_for_timeslot($delivery_method, $branch_id, $weekday, $time_from, $time_to)
    {
        return $this->wpdb->get_row("SELECT * FROM $this->branch_delivery_slots WHERE delivery_id = $delivery_method AND branch_id = $branch_id AND weekday = '$weekday' AND time_from = '$time_from' AND time_to = '$time_to'");
    }
}