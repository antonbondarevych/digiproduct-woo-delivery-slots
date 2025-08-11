<?php

/**
 * Digiproduct WooCommerce Delivery Slots / Plugin installer class
 *
 * @package   WooCommerce Delivery Slots
 * @author    Digiproduct
 * @license   GPL-2.0+
 * @since     1.0.0
 */

defined('ABSPATH') || exit;

class DWDS_Installer {
    public static function install() {
        global $wpdb;
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        $charset_collate = $wpdb->get_charset_collate();

        $branches_table = $wpdb->prefix . 'dwds_branches';
        $slots_table    = $wpdb->prefix . 'dwds_branch_delivery_slots';
        $delivery_table = $wpdb->prefix . 'dwds_delivery';
        $reserved_slots = $wpdb->prefix . 'dwds_reserved_slots';

        $sql = "
        CREATE TABLE $branches_table (
            id INT NOT NULL AUTO_INCREMENT,
            name VARCHAR(50) NOT NULL,
            description TEXT NOT NULL,
            enabled int NOT NULL,
            created_at DATETIME NOT NULL,
            PRIMARY KEY (id)
        ) $charset_collate;

        CREATE TABLE $delivery_table (
            id INT NOT NULL AUTO_INCREMENT,
            name VARCHAR(50) NOT NULL,
            description TEXT NOT NULL,
            created_at DATETIME NOT NULL,
            PRIMARY KEY (id)
        ) $charset_collate;

        CREATE TABLE $slots_table (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            delivery_id INT NOT NULL,
            branch_id INT NOT NULL,
            weekday ENUM('monday','tuesday','wednesday','thursday','friday','saturday','sunday') NOT NULL,
            time_from TIME NOT NULL,
            time_to TIME NOT NULL,
            capacity INT UNSIGNED NOT NULL DEFAULT 0,
            enabled TINYINT(1) NOT NULL DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY branch_id (branch_id),
            KEY weekday (weekday),
            KEY delivery_id (delivery_id)
        ) $charset_collate;

        CREATE TABLE $reserved_slots (
            `id` int NOT NULL AUTO_INCREMENT,
            `delivery_method_id` int NOT NULL,
            `delivery_date` date NOT NULL,
            `delivery_time` varchar(25) NOT NULL,
            `delivery_city` varchar(100) NOT NULL,
            `delivery_city_id` int NOT NULL,
            `reserved` int DEFAULT '0',
            `created_at` datetime NOT NULL,
            `reserved_until` datetime NOT NULL
          ) $charset_collate;

          ALTER TABLE $reserved_slots
          ADD PRIMARY KEY (`id`),
          ADD KEY `delivery_method_id` (`delivery_method_id`),
          ADD KEY `reserved` (`reserved`),
          ADD KEY `delivery_date` (`delivery_date`,`delivery_time`,`delivery_city`);
        ";

        dbDelta($sql);
    }
}