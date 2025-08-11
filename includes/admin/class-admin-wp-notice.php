<?php

/**
 * Digiproduct WooCommerce Delivery Slots / Class WP notice handler
 *
 * @package   WooCommerce Delivery Slots
 * @author    Digiproduct
 * @license   GPL-2.0+
 * @since     1.0.0
 */

defined( 'ABSPATH' ) || exit;

class DWDS_Admin_WP_Notice_Handler {
    private $wp_notices = [ 'success' => [], 'error' => [] ];

    public function __construct($notices = [], $is_tailwind = false)
    {
        $this->wp_notices = $notices;

        if ( ! $is_tailwind )
            $this->render_notices();
        else
            $this->render_tailwind_notices();
    }

    private function render_notices()
    {
        if (!empty($this->wp_notices['error'])) {
            echo '<div class="notice notice-error notice-alt"><p>' . esc_html($this->wp_notices['error']) . '</p></div>';
        }

        if (!empty($this->wp_notices['success'])) {
            echo '<div class="notice notice-success is-dismissible"><p>' . esc_html($this->wp_notices['success']) . '</p></div>';
        }
    }

    private function render_tailwind_notices()
    {
        if (!empty($this->wp_notices['success'])) {
            echo '<div class="wrap"><div role="alert" class="mb-4 relative flex w-full p-3 text-sm text-white bg-green-600 rounded-md">
            ' . esc_html($this->wp_notices['success']) . '
            <button class="flex items-center justify-center transition-all w-8 h-8 rounded-md text-white hover:bg-white/10 active:bg-white/10 absolute top-1.5 right-1.5 alert-close" type="button">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-5 w-5" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
          </div></div>';
        }
    }
}