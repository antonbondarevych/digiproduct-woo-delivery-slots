(function ($) {
    'use strict';
    const { __, _x, _n, _nx } = wp.i18n;
    $(document).ready(function ($) {
        // create namespace to avoid any possible conflicts
        $.dwds_woo_delivery_slots = {
            init: function () {
                $.dwds_woo_delivery_slots.addNewSlot();
                $.dwds_woo_delivery_slots.addDeliveryTabs();
                $.dwds_woo_delivery_slots.branchEnabledToogle();
                $.dwds_woo_delivery_slots.tailwindTabsInit();
            },
            addNewSlot: function () {
                $('.add-slot').on('click', function (e) {
                    const deliveryID = $(this).parents('.tabs-content').data('delivery-id');
                    const deliveryContainer = $(this).parents('.tabs-content');

                    const day = $(this).data('day');
                    const container = $(deliveryContainer).find('.slots[data-day="' + day + '"]');
                    const content = `<div class="flex gap-3 items-center slot-group">
                        <input type="time" class="border rounded px-2 py-1 w-20" value="" name="from[${deliveryID}][${day}][]">
                        <span>&#8594;</span>  
                        <input type="time" class="border rounded px-2 py-1 w-20" value="" name="to[${deliveryID}][${day}][]">
                        <input type="number" class="border rounded px-2 py-1 w-20" value="" name="capacity[${deliveryID}][${day}][]" placeholder="Capacity">
                        <button type="button" class="remove-slot text-red-600 hover:underline">Del</button>
                    `;
                    container.append(content);
                });

                document.addEventListener('click', function (e) {
                    if (e.target.classList.contains('remove-slot')) {
                        e.target.closest('.slot-group').remove();
                    }
                });
            },
            addDeliveryTabs: function () {
                $(function () {
                    $('#delivery-tabs').tabs({
                        activate: function (event, ui) {
                            $('#delivery-tabs li').removeClass('nav-tab-active');
                            $(ui.newTab).addClass('nav-tab-active');
                        },
                    });
                });
            },
            branchEnabledToogle: function () {
                document.querySelectorAll('.toggle-branch-enabled').forEach((checkbox) => {
                    checkbox.addEventListener('change', function () {
                        const branchId = this.getAttribute('data-branch-id');
                        const isEnabled = this.checked ? 1 : 0;

                        console.log(branchId);

                        fetch(ajaxurl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                            },
                            body: new URLSearchParams({
                                action: 'dwds_branch_toogle_ajax',
                                branch_id: branchId,
                                enabled: isEnabled,
                                _wpnonce: dwds_branch_toogle_ajax.nonce,
                            }),
                        })
                            .then((res) => res.json())
                            .then((data) => {
                                if (data.success) {
                                    console.log('Updated successfully');
                                } else {
                                    console.error(data.data || 'Update failed');
                                }
                            })
                            .catch((err) => {
                                console.error('AJAX error:', err);
                            });
                    });
                });
            },
            tailwindTabsInit: function () {
                const buttons = document.querySelectorAll('.tab-button');
                const contents = document.querySelectorAll('.tab-content');

                function clearActive() {
                    buttons.forEach((btn) => {
                        btn.classList.remove('border-l-blue-500', 'bg-gray-100');
                        btn.classList.add('border-transparent');
                    });
                    contents.forEach((c) => c.classList.add('hidden'));
                }

                buttons.forEach((btn) => {
                    btn.addEventListener('click', (e) => {
                        e.preventDefault();
                        clearActive();
                        btn.classList.add('border-l-blue-500', 'bg-gray-100');
                        document.getElementById(btn.dataset.tab).classList.remove('hidden');
                    });
                });

                buttons[0].click();

                document.querySelectorAll('.alert-close').forEach((button) => {
                    button.addEventListener('click', () => {
                        const alert = button.closest('[role="alert"]');
                        if (alert) {
                            alert.remove();
                        }
                    });
                });
            },
        };

        $.dwds_woo_delivery_slots.init();
    });
})(jQuery);
