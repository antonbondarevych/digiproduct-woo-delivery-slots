<?php
/**
 * Tamplate for dilivery slots popup
 * 
 * This template can be overridden by copying it to yourtheme/digiproduct-woo-delivery-slots/delivery-slots-popup.php.
 */
?>
<div id="dwds-delivery-slots-popup" role="dialog" aria-modal="true" style="display: none;">
    <div class="dwds-popup-container">
        <div id="dwds-data-loader"></div>
        <div id="dwds-popup-close">
            <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="20" height="20" viewBox="0 0 50 50">
                <path
                    d="M 7.71875 6.28125 L 6.28125 7.71875 L 23.5625 25 L 6.28125 42.28125 L 7.71875 43.71875 L 25 26.4375 L 42.28125 43.71875 L 43.71875 42.28125 L 26.4375 25 L 43.71875 7.71875 L 42.28125 6.28125 L 25 23.5625 Z">
                </path>
            </svg>
        </div>

        <div class="hidden-content">
            <input type="hidden" name="dwds-delivery-method" id="dwds-delivery-method" value="">
            <input type="hidden" name="dwds-delivery-date" id="dwds-delivery-date" value="">
            <input type="hidden" name="dwds-delivery-timeslot" id="dwds-delivery-timeslot" value="">


            <h3><?= esc_html($select_shipping_method); ?></h3>
            <div id="dwds-delivery-methods"></div>
            <div id="dwds-city-selector">
                <input id="dwds-city-search" placeholder="שם היישוב" />
                <div class="dwds-autocomplete-wrap">
                    <ul id="dwds-autocomplete-list" style="display: none;"></ul>
                </div>
            </div>
            <div id="dwds-date-selector"></div>
            <div id="dwds-time-slots"></div>
            <div id="dwds-message-container"></div>

            <input type="submit" id="dwds-sumbit-timeslot" value="<?= esc_html($submit_button_label); ?>">
        </div>
    </div>
</div>