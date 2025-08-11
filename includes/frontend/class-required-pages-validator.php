<?php

/**
 * Digiproduct WooCommerce Delivery Slots / Class for checking required pages and conditions
 *
 * @package   WooCommerce Delivery Slots
 * @author    Digiproduct
 * @license   GPL-2.0+
 * @since     1.0.0
 */

class DWDS_Required_Pages_Validator
{
    private $dwds_options;

    function __construct() {
        $this->dwds_options = new DWDS_General_Options();
    }


    /**
     * @return bool
     */
    function is_plugin_required()
    {
        $plugin_enabled = $this->dwds_options->get_plugin_enabled();

        if ( ! $plugin_enabled ) {
            return false;
        }

        // if ( ! (is_shop() || is_product_category() || is_product() || is_front_page()) ) {
        //     return false;
        // }
        
        return true;
    }
 
}
