<?php
/**
 * Tamplate for dilivery slots popup
 * 
 * This template can be overridden by copying it to yourtheme/digiproduct-woo-delivery-slots/expired-slot-popup.php.
 */
?>
<div id="dwds-expired-slot-popup" class="dwds-popup-wrapper" style="display:flex">
    <div class="dwds-popup-container">
        <button class="dwds-popup-close" aria-label="סגור חלון">
            <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="20" height="20" viewBox="0 0 50 50">
                <path
                    d="M 7.71875 6.28125 L 6.28125 7.71875 L 23.5625 25 L 6.28125 42.28125 L 7.71875 43.71875 L 25 26.4375 L 42.28125 43.71875 L 43.71875 42.28125 L 26.4375 25 L 43.71875 7.71875 L 42.28125 6.28125 L 25 23.5625 Z">
                </path>
            </svg>
        </button>

        <div class="content">
            <h3 class="title"><?= $popup_title; ?></h3>
            <p class="description"><?= $popup_description; ?></p>
            <button><?= $popup_button_text; ?></button>
        </div>
    </div>
</div>