(function () {
    const deliverySettings = window.dwdsDeliverySettings || {};

    const popup = document.getElementById('dwds-expired-slot-popup');
    const reservationTime = parseInt(deliverySettings.reservation_time);
    const RESERVE_KEY = 'dwdsReserveStart';
    const TIME_LIMIT_MS = reservationTime * 60 * 1000 - 60 * 1000; // -1 min
    // const TIME_LIMIT_MS = 10000;

    const dwdsPoupWrapper = document.querySelectorAll('.dwds-popup-wrapper');
    const closePopupButton = document.querySelectorAll('.dwds-popup-close');
    const extendTimeslotButton = document.getElementById('dwds-extend-timeslot');
    const errorsHolder = document.getElementById('dwds-expired-popup-errors-holder');

    // translations
    const expiredSlotPopupTitle = deliverySettings.translations.expired_slot_popup_title;
    const expired_slot_popup_description = deliverySettings.translations.expired_slot_popup_description;
    const expired_slot_popup_button_text = deliverySettings.translations.expired_slot_popup_button_text;

    closePopupButton.forEach((el) => {
        el.addEventListener('click', (e) => {
            e.preventDefault();
            closePopupWindow();
        });
    });

    extendTimeslotButton.addEventListener('click', function (e) {
        e.preventDefault();
        logStyled('DWDS PLUGIN EXTEND TIMESLOT');

        sendExtendRequest();
    });

    function sendExtendRequest() {
        errorsHolder.innerHTML = '';

        fetch(dwdsDeliveryData.ajax_url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                action: 'dwds_extend_timeslot',
            }),
        })
            .then((response) => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then((data) => {
                if (data.success) {
                    localStorage.setItem(RESERVE_KEY, Date.now().toString());
                    dwdsScheduleCheck();
                    closePopupWindow();
                    logStyled('DWDS PLUGIN EXTEND TIMESLOT TIME UPDATED');
                } else {
                    errorsHolder.innerHTML = data.data;
                }
            })
            .catch((error) => {
                console.error('update timeslot error: ', error);
            });
    }

    function openPopupWindow() {
        popup.style.display = 'flex';
        logStyled('DWDS PLUGIN OPEN EXPIRED POPUP');
        // if (document.getElementById(popupWrapper)) return;
        // document.getElementById('dwds-extend-btn').addEventListener('click', () => {
        //     localStorage.setItem(RESERVE_KEY, Date.now().toString());
        //     removePopup();
        //     dwdsScheduleCheck();
        //     // TODO: call ajax for extend reserve
        // });
        // document.getElementById('dwds-cancel-btn').addEventListener('click', () => {
        //     localStorage.removeItem(RESERVE_KEY);
        //     removePopup();
        //     // Здесь можешь вызывать свою функцию отмены резерва
        // });
    }

    function closePopupWindow() {
        dwdsPoupWrapper.forEach((el) => {
            el.style.display = 'none';
        });
    }

    function dwdsScheduleCheck() {
        const start = localStorage.getItem(RESERVE_KEY);
        if (!start) return;
        logStyled(`DWDS PLUGIN TIME START ${start}`, 'info');

        const elapsed = Date.now() - parseInt(start, 10);
        const remaining = TIME_LIMIT_MS - elapsed;

        if (remaining <= 0) {
            logStyled('DWDS PLUGIN SLOT EXPIRED', 'error');
            openPopupWindow();
            // clean up
            localStorage.removeItem(RESERVE_KEY);
        } else {
            setTimeout(openPopupWindow, remaining);
        }
    }

    // init code
    document.addEventListener('DOMContentLoaded', () => {
        dwdsScheduleCheck();
    });

    // public init method
    window.dwdsStartReserveTimer = function () {
        localStorage.setItem(RESERVE_KEY, Date.now().toString());
        dwdsScheduleCheck();
        logStyled('DWDS PLUGIN OPEN START RESERVE TIMER');
    };
})();
