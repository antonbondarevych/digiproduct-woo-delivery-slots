// document.addEventListener('DOMContentLoaded', () => {
//     const deliveryData = window.dwdsDeliveryData || {};
//     const deliverySettings = window.dwdsDeliverySettings || {};
//     const branchId = 1;
//     const defaultDeliveryId = parseInt(deliverySettings.defaultDeliveryId - 1);
//     const closePopupButton = document.getElementById('dwds-popup-close');
//     const popup = document.getElementById('dwds-delivery-slots-popup');
//     const submitTimeslotBtn = document.getElementById('dwds-sumbit-timeslot');
//     const messageContainer = document.getElementById('dwds-message-container');

//     // hidden inputs
//     const dwdsDeliveryMethod = document.getElementById('dwds-delivery-method');
//     const dwdsDeliveryDate = document.getElementById('dwds-delivery-date');
//     const dwdsDeliveryTimeSlot = document.getElementById('dwds-delivery-timeslot');

//     // translations
//     const labelButtonText = deliverySettings.translations.button_text;
//     const labelSelectDate = deliverySettings.translations.select_date;
//     const labelShippingMethod = deliverySettings.translations.select_shipping_method;
//     const labelSelectTimeslot = deliverySettings.translations.select_timeslot;
//     const noSlotsAvalible = deliverySettings.translations.no_slots_avalible;

//     document.querySelectorAll('.single_add_to_cart_button').forEach((button) => {
//         button.addEventListener('click', (e) => {
//             e.preventDefault();
//             showPopup();
//         });
//     });

//     function showPopup() {
//         renderMethods();
//         popup.style.display = 'flex';
//     }

//     function renderMethods() {
//         const container = popup.querySelector('#dwds-delivery-methods');
//         container.innerHTML = '';

//         const methods = deliveryData[branchId]?.methods || {};
//         const methodIds = Object.keys(methods);

//         if (!methodIds.length) {
//             container.innerHTML = '<p>Нет доступных способов доставки</p>';
//             return;
//         }

//         methodIds.forEach((id, index) => {
//             const method = methods[id];
//             const btn = document.createElement('button');
//             btn.textContent = method.name;
//             btn.dataset.id = id;
//             btn.className = 'delivery-method-button';
//             btn.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';
//             if (index === defaultDeliveryId) btn.classList.add('active');

//             btn.addEventListener('click', (e) => {
//                 e.preventDefault();
//                 document.querySelectorAll('.delivery-method-button').forEach((b) => b.classList.remove('active'));
//                 btn.classList.add('active');
//                 dwdsDeliveryMethod.value = id;
//                 renderDates(id);
//             });

//             container.appendChild(btn);
//         });

//         renderDates(methodIds[defaultDeliveryId]); // auto open first method delivery
//         dwdsDeliveryMethod.value = methodIds[defaultDeliveryId];
//     }

//     function renderDates(methodId) {
//         const branchIds = Object.keys(deliveryData);
//         if (!branchIds.length) return;

//         const dateContainer = popup.querySelector('#dwds-date-selector');
//         const deliveryDatesArr = Object.keys(deliverySettings.deliveryDates);

//         let slots = {};

//         Object.keys(deliveryDatesArr).forEach((date_key) => {
//             const date = deliveryDatesArr[date_key];

//             Object.keys(branchIds).forEach((key) => {
//                 const branchId = branchIds[key];
//                 // console.log(branchID);
//                 if (deliveryData[branchId] && deliveryData[branchId].methods && deliveryData[branchId].methods[methodId] && deliveryData[branchId].methods[methodId].slots && deliveryData[branchId].methods[methodId].slots[date]) {
//                     if (!(date in slots)) {
//                         slots[date] = deliveryData[branchId].methods[methodId].slots[date];
//                     } else {
//                         slots[date] = slots[date].concat(deliveryData[branchId].methods[methodId].slots[date]);
//                     }
//                 }
//             });
//         });

//         dateContainer.innerHTML = '<h4>' + labelSelectDate + '</h4>';

//         const today = new Date();
//         const nowTime = today.getHours() * 60 + today.getMinutes();

//         Object.entries(slots).forEach(([dateStr, timeSlots]) => {
//             const dateObj = new Date(dateStr);
//             const label = dateObj.toLocaleDateString('en-EN', { weekday: 'long', day: 'numeric', month: 'short' });

//             // фильтрация слотов по времени
//             const validSlots = timeSlots.filter((slot) => {
//                 if (dateObj.toDateString() !== today.toDateString()) return true;
//                 const [h, m] = slot.time_from.split(':').map(Number);
//                 return h * 60 + m > nowTime;
//             });

//             // if (!validSlots.length) return;

//             const btn = document.createElement('button');
//             btn.textContent = label;
//             btn.dataset.date = dateStr;
//             btn.className = 'date-button';
//             btn.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';

//             btn.addEventListener('click', (e) => {
//                 e.preventDefault();
//                 document.querySelectorAll('.date-button').forEach((b) => b.classList.remove('active'));
//                 btn.classList.add('active');

//                 dwdsDeliveryDate.value = dateStr;

//                 renderTimeSlots(methodId, dateStr, slots[dateStr]);
//             });

//             dateContainer.appendChild(btn);
//         });

//         popup.querySelector('#dwds-time-slots').innerHTML = '';
//     }

//     function renderTimeSlots(methodId, dateStr, slotsObj) {
//         const container = popup.querySelector('#dwds-time-slots');
//         // const slots = deliveryData[branchId].methods[methodId].slots[dateStr] || [];
//         let slots = Object.values(slotsObj);
//         // console.log(slots.length);

//         if (!slots.length) {
//             container.innerHTML = '<p>' + noSlotsAvalible + '</p>';
//             return;
//         }

//         container.innerHTML = '<h4>' + labelSelectTimeslot + '</h4>';

//         slots.forEach((slot) => {
//             const btn = document.createElement('button');
//             btn.textContent = `${slot.time_from} – ${slot.time_to} (мест: ${slot.capacity})`;
//             btn.className = 'slot-button';
//             btn.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';
//             btn.value = `${slot.time_from}–${slot.time_to}`;

//             btn.addEventListener('click', (e) => {
//                 e.preventDefault();
//                 document.querySelectorAll('.slot-button').forEach((b) => b.classList.remove('active'));
//                 btn.classList.add('active');
//                 dwdsDeliveryTimeSlot.value = btn.value;
//             });

//             container.appendChild(btn);
//         });
//     }

//     function closePopupWindow() {
//         popup.style.display = 'none';
//         dwdsDeliveryMethod.value = '';
//         dwdsDeliveryDate.value = '';
//         dwdsDeliveryTimeSlot.value = '';
//     }

//     closePopupButton.addEventListener('click', function (e) {
//         e.preventDefault();
//         closePopupWindow();
//     });

//     popup.addEventListener('click', function (e) {
//         const isClickInside = e.target.closest('.dwds-popup-container');
//         if (isClickInside) return;
//         e.preventDefault();
//         closePopupWindow();
//     });

//     submitTimeslotBtn.addEventListener('click', function (e) {
//         e.preventDefault();
//         messageContainer.innerHTML = '';

//         if (dwdsDeliveryMethod.value == '') {
//             messageContainer.innerHTML = '<p>You must choose delivery method</p>';
//             return;
//         }
//         if (dwdsDeliveryDate.value == '') {
//             messageContainer.innerHTML = '<p>You must choose delivery date</p>';
//             return;
//         }
//         if (dwdsDeliveryTimeSlot.value == '') {
//             messageContainer.innerHTML = '<p>You must choose delivery time slot</p>';
//             return;
//         }

//         if (deliverySettings.ajax_add_to_cart) {
//             const wooAddToCartBtn = document.querySelector('form.cart .single_add_to_cart_button');
//             const wooProductQnt = document.querySelector('form.cart input.qty');
//             const productId = wooAddToCartBtn.value;
//             const productQnt = wooProductQnt.value;

//             const data = {
//                 action: 'woocommerce_ajax_add_to_cart',
//                 product_id: productId,
//                 quantity: productQnt,
//                 dwds_delivery_method: dwdsDeliveryMethod.value,
//                 dwds_delivery_date: dwdsDeliveryDate.value,
//                 dwds_delivery_timeslot: dwdsDeliveryTimeSlot.value,
//             };

//             AddToCartHandler(data);
//         }
//     });

//     function AddToCartHandler(data) {
//         console.log(data);

//         const formData = new FormData();
//         formData.append('action', data.action);
//         formData.append('product_id', data.product_id);
//         formData.append('quantity', data.quantity);
//         formData.append('dwds_delivery_method', data.dwds_delivery_method);
//         formData.append('dwds_delivery_date', data.dwds_delivery_date);
//         formData.append('dwds_delivery_timeslot', data.dwds_delivery_timeslot);

//         fetch(wc_add_to_cart_params.ajax_url, {
//             method: 'POST',
//             credentials: 'same-origin', // важно для передачи cookies
//             body: formData,
//         })
//             .then((response) => response.json())
//             .then((data) => {
//                 console.log('Ответ от WooCommerce:', data);
//                 // Можно запустить кастомные события, обновить корзину и т.п.
//             })
//             .catch((error) => {
//                 console.error('Ошибка добавления в корзину:', error);
//             });
//     }
// });

// choose branch
// document.addEventListener('DOMContentLoaded', () => {
//     const deliveryData = window.deliveryData || {};
//     const branchId = 1; // используем нужный филиал, можно динамически
//     const popup = createPopup();
//     document.body.appendChild(popup);

//     document.querySelectorAll('.single_add_to_cart_button').forEach((button) => {
//         button.addEventListener('click', (e) => {
//             e.preventDefault();
//             showPopup();
//         });
//     });

//     function createPopup() {
//         const wrapper = document.createElement('div');
//         wrapper.id = 'delivery-popup';
//         wrapper.style.cssText = 'position:fixed;top:0;left:0;width:100%;height:100%;background:#00000080;display:none;justify-content:center;align-items:center;z-index:9999;';
//         wrapper.innerHTML = `
//             <div style="background:white;padding:20px;border-radius:10px;max-width:500px;width:100%;position:relative;">
//                 <button id="popup-close" style="position:absolute;right:10px;top:10px;">×</button>
//                 <h3>Выберите способ доставки</h3>
//                 <div id="delivery-methods"></div>
//                 <div id="date-selector" style="margin-top:20px;"></div>
//                 <div id="time-slots" style="margin-top:10px;"></div>
//             </div>
//         `;
//         wrapper.querySelector('#popup-close').addEventListener('click', () => {
//             wrapper.style.display = 'none';
//         });
//         return wrapper;
//     }

//     function showPopup() {
//         renderMethods();
//         popup.style.display = 'flex';
//     }

//     function renderMethods() {
//         const container = popup.querySelector('#delivery-methods');
//         container.innerHTML = '';

//         const methods = deliveryData[branchId]?.methods || {};
//         console.log(methods);
//         const methodIds = Object.keys(methods);

//         if (!methodIds.length) {
//             container.innerHTML = '<p>Нет доступных способов доставки</p>';
//             return;
//         }

//         methodIds.forEach((id, index) => {
//             const method = methods[id];
//             const btn = document.createElement('button');
//             btn.textContent = method.name;
//             btn.dataset.id = id;
//             btn.className = 'delivery-method-button';
//             btn.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';
//             if (index === 0) btn.classList.add('active');

//             btn.addEventListener('click', () => {
//                 document.querySelectorAll('.delivery-method-button').forEach((b) => b.classList.remove('active'));
//                 btn.classList.add('active');
//                 renderDates(id);
//             });

//             container.appendChild(btn);
//         });

//         renderDates(methodIds[0]); // авто-открытие первого метода
//     }

//     function renderDates(methodId) {
//         const dateContainer = popup.querySelector('#date-selector');
//         const slots = deliveryData[branchId].methods[methodId].slots;
//         dateContainer.innerHTML = '<h4>Выберите дату:</h4>';

//         const today = new Date();
//         const nowTime = today.getHours() * 60 + today.getMinutes();

//         Object.entries(slots).forEach(([dateStr, timeSlots]) => {
//             const dateObj = new Date(dateStr);
//             const label = dateObj.toLocaleDateString('ru-RU', { weekday: 'long', day: 'numeric', month: 'short' });

//             // фильтрация слотов по времени
//             const validSlots = timeSlots.filter((slot) => {
//                 if (dateObj.toDateString() !== today.toDateString()) return true;
//                 const [h, m] = slot.time_from.split(':').map(Number);
//                 return h * 60 + m > nowTime;
//             });

//             // if (!validSlots.length) return;

//             const btn = document.createElement('button');
//             btn.textContent = label;
//             btn.dataset.date = dateStr;
//             btn.className = 'date-button';
//             btn.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';

//             btn.addEventListener('click', () => {
//                 document.querySelectorAll('.date-button').forEach((b) => b.classList.remove('active'));
//                 btn.classList.add('active');
//                 renderTimeSlots(methodId, dateStr);
//             });

//             dateContainer.appendChild(btn);
//         });

//         popup.querySelector('#dwds-time-slots').innerHTML = '';
//     }

//     function renderTimeSlots(methodId, dateStr) {
//         const container = popup.querySelector('#dwds-time-slots');
//         const slots = deliveryData[branchId].methods[methodId].slots[dateStr] || [];

//         console.log(slots);

//         if (!slots.length) {
//             container.innerHTML = '<p>Нет доступных слотов на этот день</p>';
//             return;
//         }

//         container.innerHTML = '<h4>Выберите время:</h4>';

//         slots.forEach((slot) => {
//             const btn = document.createElement('button');
//             btn.textContent = `${slot.time_from} – ${slot.time_to} (мест: ${slot.capacity})`;
//             btn.className = 'slot-button';
//             btn.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';

//             btn.addEventListener('click', () => {
//                 document.querySelectorAll('.slot-button').forEach((b) => b.classList.remove('active'));
//                 btn.classList.add('active');
//                 // можно отправить слот в форму, передать в hidden input и т.д.
//             });

//             container.appendChild(btn);
//         });
//     }
// });

document.addEventListener('DOMContentLoaded', () => {
    // const deliveryData = window.dwdsDeliveryData || {};
    let deliveryData = {};
    const deliverySettings = window.dwdsDeliverySettings || {};
    const branchId = 1;
    const defaultDeliveryId = parseInt(deliverySettings.defaultDeliveryId - 1);
    const closePopupButton = document.getElementById('dwds-popup-close');
    const typeOfButtons = deliverySettings.type_of_buttons;

    //popup
    const popup = document.getElementById('dwds-delivery-slots-popup');
    const submitTimeslotBtn = document.getElementById('dwds-sumbit-timeslot');
    const messageContainer = document.getElementById('dwds-message-container');
    const dataLoader = document.getElementById('dwds-data-loader');
    const hiddenContent = popup.querySelector('.hidden-content');

    // hidden inputs
    const dwdsDeliveryMethod = document.getElementById('dwds-delivery-method');
    const dwdsDeliveryDate = document.getElementById('dwds-delivery-date');
    const dwdsDeliveryTimeSlot = document.getElementById('dwds-delivery-timeslot');

    // translations
    const labelButtonText = deliverySettings.translations.button_text;
    const labelSelectDate = deliverySettings.translations.select_date;
    const labelShippingMethod = deliverySettings.translations.select_shipping_method;
    const labelSelectTimeslot = deliverySettings.translations.select_timeslot;
    const noSlotsAvalible = deliverySettings.translations.no_slots_avalible;
    const noDeliveryMethodsAvalible = deliverySettings.translations.no_delivery_methods_avalible;
    const chooseDeliveryMethod = deliverySettings.translations.choose_delivery_method;
    const chooseDeliveryDate = deliverySettings.translations.choose_delivery_date;
    const chooseTimeSlot = deliverySettings.translations.choose_time_slot;

    const siteLocale = (deliverySettings.site_locale || 'en_US').replace('_', '-');

    // build pop on add to cart button click
    document.querySelectorAll('.single_add_to_cart_button').forEach((button) => {
        button.addEventListener('click', (e) => {
            e.preventDefault();

            showPopup();

            fetchDeliveryData().then(() => {
                displayPopupContent();
                renderMethods();
            });
        });
    });

    async function fetchDeliveryData() {
        const params = new URLSearchParams({
            action: 'dwds_get_delivery_schedule',
        });

        try {
            const response = await fetch(`${dwdsDeliveryData.ajax_url}?${params.toString()}`);
            const data = await response.json();
            deliveryData = data;
        } catch (error) {
            console.error('Error :', error);
        }
    }

    function displayPopupContent() {
        dataLoader.classList.remove('visible');
        hiddenContent.classList.add('visible');
    }

    function showPopup() {
        messageContainer.innerHTML = '';
        popup.style.display = 'flex';
        dataLoader.classList.add('visible');
        hiddenContent.classList.remove('visible');
    }

    function renderMethods() {
        const container = popup.querySelector('#dwds-delivery-methods');
        container.innerHTML = '';

        const methods = deliveryData[branchId]?.methods || {};
        const methodIds = Object.keys(methods);

        if (!methodIds.length) {
            container.innerHTML = '<p>' + noDeliveryMethodsAvalible + '</p>';
            return;
        }

        if (typeOfButtons == 'button') {
            methodIds.forEach((id, index) => {
                const method = methods[id];

                if (typeOfButtons == 'button') {
                    const btn = document.createElement('button');
                    btn.textContent = method.name;
                    btn.dataset.id = id;
                    btn.className = 'delivery-method-button';
                    btn.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';
                    if (index === defaultDeliveryId) btn.classList.add('active');

                    btn.addEventListener('click', (e) => {
                        e.preventDefault();
                        document.querySelectorAll('.delivery-method-button').forEach((b) => b.classList.remove('active'));
                        btn.classList.add('active');
                        dwdsDeliveryMethod.value = id;
                        renderDates(id);
                        console.log('method button click');
                    });

                    container.appendChild(btn);
                }
            });
        }

        if (typeOfButtons == 'select') {
            const select = document.createElement('select');
            select.className = 'delivery-method-select';
            select.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';

            // Обработка изменения выбора
            select.addEventListener('change', (e) => {
                const selectedId = e.target.value;
                dwdsDeliveryMethod.value = selectedId;
                renderDates(selectedId);
            });

            // Создание опций из объекта
            Object.entries(methods).forEach(([id, method], index) => {
                const option = document.createElement('option');
                option.textContent = method.name;
                option.value = id;

                if (index === defaultDeliveryId) {
                    option.selected = true;
                }

                select.appendChild(option);
            });

            // Установка значения по умолчанию
            const defaultId = Object.keys(methods)[defaultDeliveryId];
            dwdsDeliveryMethod.value = defaultId;

            // Добавление select в контейнер
            container.appendChild(select);

            // Отображение дат сразу
            renderDates(defaultId);
        }

        renderDates(methodIds[defaultDeliveryId]); // auto open first method delivery
        dwdsDeliveryMethod.value = methodIds[defaultDeliveryId];
        document.dispatchEvent(new Event('dwds:methodSelector:render'));
    }

    function renderDates(methodId) {
        const branchIds = Object.keys(deliveryData);
        if (!branchIds.length) return;

        const dateContainer = popup.querySelector('#dwds-date-selector');
        const deliveryDatesArr = Object.keys(deliverySettings.deliveryDates);

        let slots = {};

        Object.keys(deliveryDatesArr).forEach((date_key) => {
            const date = deliveryDatesArr[date_key];

            Object.keys(branchIds).forEach((key) => {
                const branchId = branchIds[key];
                // console.log(branchID);
                if (deliveryData[branchId] && deliveryData[branchId].methods && deliveryData[branchId].methods[methodId] && deliveryData[branchId].methods[methodId].slots && deliveryData[branchId].methods[methodId].slots[date]) {
                    if (!(date in slots)) {
                        slots[date] = deliveryData[branchId].methods[methodId].slots[date];
                    } else {
                        slots[date] = slots[date].concat(deliveryData[branchId].methods[methodId].slots[date]);
                    }
                }
            });
        });

        dateContainer.innerHTML = '<h4>' + labelSelectDate + '</h4>';

        const today = new Date();
        const nowTime = today.getHours() * 60 + today.getMinutes();

        if (typeOfButtons == 'button') {
            const divWrapper = document.createElement('div');
            divWrapper.className = 'buttons-wrapper';

            Object.entries(slots).forEach(([dateStr, timeSlots]) => {
                // const dateObj = new Date(dateStr);
                // const label = dateObj.toLocaleDateString(siteLocale, { weekday: 'long', day: 'numeric', month: 'numeric' });

                // const validSlots = timeSlots.filter((slot) => {
                //     if (dateObj.toDateString() !== today.toDateString()) return true;
                //     const [h, m] = slot.time_from.split(':').map(Number);
                //     return h * 60 + m > nowTime;
                // });

                // const btn = document.createElement('button');
                // btn.textContent = label;
                // btn.dataset.date = dateStr;
                // btn.className = 'date-button';
                // btn.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';

                // Отдельно получаем день недели и дату
                const dateObj = new Date(dateStr);
                const weekday = dateObj.toLocaleDateString(siteLocale, { weekday: 'long' });
                const dateShort = dateObj.toLocaleDateString(siteLocale, { month: 'numeric', day: 'numeric' }); // m.dd

                const validSlots = timeSlots.filter((slot) => {
                    if (dateObj.toDateString() !== today.toDateString()) return true;

                    const [h, m] = slot.time_from.split(':').map(Number);
                    return h * 60 + m > nowTime;
                });

                // Создаём div-кнопку
                const container = document.createElement('div');
                container.dataset.date = dateStr;
                container.className = 'date-tile cursor-pointer border border-gray-300 rounded-md px-4 py-2 m-2 text-center hover:bg-gray-100';

                if (validSlots.length === 0) {
                    container.classList.add('opacity-50', 'cursor-not-allowed');
                }

                // Верхняя часть — день недели
                const dayDiv = document.createElement('div');
                dayDiv.textContent = weekday;
                dayDiv.className = 'text-sm font-medium text-gray-700';

                // Нижняя часть — дата
                const dateDiv = document.createElement('div');
                dateDiv.textContent = dateShort;
                dateDiv.className = 'text-lg font-semibold text-gray-900';

                // Вставляем внутрь
                container.appendChild(dayDiv);
                container.appendChild(dateDiv);

                container.addEventListener('click', (e) => {
                    e.preventDefault();
                    document.querySelectorAll('.date-button').forEach((b) => b.classList.remove('active'));
                    btn.classList.add('active');

                    dwdsDeliveryDate.value = dateStr;

                    renderTimeSlots(methodId, dateStr, slots[dateStr]);
                });

                const wrapper = document.createElement('div');
                wrapper.className = 'date-button';
                wrapper.appendChild(container);
                divWrapper.appendChild(wrapper);
            });

            dateContainer.appendChild(divWrapper);
        }

        if (typeOfButtons == 'select') {
            const select = document.createElement('select');
            select.className = 'date-select';
            select.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';

            // Создание опций
            Object.entries(slots).forEach(([dateStr, timeSlots]) => {
                const dateObj = new Date(dateStr);
                const label = dateObj.toLocaleDateString('en-EN', {
                    weekday: 'long',
                    day: 'numeric',
                    month: 'short',
                });

                const validSlots = timeSlots.filter((slot) => {
                    if (dateObj.toDateString() !== today.toDateString()) return true;
                    const [h, m] = slot.time_from.split(':').map(Number);
                    return h * 60 + m > nowTime;
                });

                const option = document.createElement('option');
                option.textContent = label;
                option.value = dateStr;

                select.appendChild(option);
            });

            // Обработка выбора
            select.addEventListener('change', (e) => {
                const dateStr = e.target.value;
                dwdsDeliveryDate.value = dateStr;
                renderTimeSlots(methodId, dateStr, slots[dateStr]);
            });

            // Установка значения по умолчанию (первое доступное)
            if (select.options.length > 0) {
                const firstDate = select.options[0].value;
                dwdsDeliveryDate.value = firstDate;
                renderTimeSlots(methodId, firstDate, slots[firstDate]);
            }

            dateContainer.appendChild(select);
        }

        popup.querySelector('#dwds-time-slots').innerHTML = '';
        document.dispatchEvent(new Event('dwds:dateSelector:render'));
    }

    function renderTimeSlots(methodId, dateStr, slotsObj) {
        const container = popup.querySelector('#dwds-time-slots');
        // const slots = deliveryData[branchId].methods[methodId].slots[dateStr] || [];
        let slots = Object.values(slotsObj);
        // console.log(slots.length);

        if (!slots.length) {
            container.innerHTML = '<p>' + noSlotsAvalible + '</p>';
            return;
        }

        container.innerHTML = '<h4>' + labelSelectTimeslot + '</h4>';

        if (typeOfButtons == 'button') {
            const divWrapper = document.createElement('div');
            divWrapper.className = 'buttons-wrapper';

            slots.forEach((slot) => {
                const btn = document.createElement('button');
                btn.textContent = `${slot.time_from} – ${slot.time_to} (мест: ${slot.capacity})`;
                btn.className = 'timeslot-button';
                btn.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';
                btn.value = `${slot.time_from}–${slot.time_to}`;

                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    document.querySelectorAll('.slot-button').forEach((b) => b.classList.remove('active'));
                    btn.classList.add('active');
                    dwdsDeliveryTimeSlot.value = btn.value;
                });

                const wrapper = document.createElement('div');
                wrapper.className = 'date-button';
                wrapper.appendChild(btn);
                divWrapper.appendChild(wrapper);
            });

            container.appendChild(divWrapper);
        }

        if (typeOfButtons == 'select') {
            const select = document.createElement('select');
            select.className = 'slot-select';
            select.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';

            slots.forEach((slot) => {
                const option = document.createElement('option');
                option.textContent = `${slot.time_from} – ${slot.time_to} (мест: ${slot.capacity})`;
                option.value = `${slot.time_from}–${slot.time_to}`;
                select.appendChild(option);
            });

            select.addEventListener('change', (e) => {
                dwdsDeliveryTimeSlot.value = e.target.value;
            });

            if (slots.length > 0) {
                dwdsDeliveryTimeSlot.value = `${slots[0].time_from}–${slots[0].time_to}`;
            }

            container.appendChild(select);
        }

        document.dispatchEvent(new Event('dwds:timeslotSelector:render'));
    }

    function closePopupWindows() {
        popup.style.display = 'none';
        dwdsDeliveryMethod.value = '';
        dwdsDeliveryDate.value = '';
        dwdsDeliveryTimeSlot.value = '';
    }

    closePopupButton.addEventListener('click', function (e) {
        e.preventDefault();
        closePopupWindows();
    });

    popup.addEventListener('click', function (e) {
        const isClickInside = e.target.closest('.dwds-popup-container');
        if (isClickInside) return;
        e.preventDefault();
        closePopupWindows();
    });

    submitTimeslotBtn.addEventListener('click', function (e) {
        e.preventDefault();
        messageContainer.innerHTML = '';

        if (dwdsDeliveryMethod.value == '') {
            messageContainer.innerHTML = '<p>' + chooseDeliveryMethod + '</p>';
            return;
        }
        if (dwdsDeliveryDate.value == '') {
            messageContainer.innerHTML = '<p>' + chooseDeliveryDate + '</p>';
            return;
        }
        if (dwdsDeliveryTimeSlot.value == '') {
            messageContainer.innerHTML = '<p>' + chooseTimeSlot + '</p>';
            return;
        }

        //TODO : add code if add to cart is not ajax
        if (deliverySettings.ajax_add_to_cart) {
            const wooAddToCartBtn = document.querySelector('form.cart .single_add_to_cart_button');
            const wooProductQnt = document.querySelector('form.cart input.qty');
            const productId = wooAddToCartBtn.value;
            const productQnt = wooProductQnt.value;

            const data = {
                action: 'woocommerce_ajax_add_to_cart',
                product_id: productId,
                quantity: productQnt,
                dwds_delivery_method: dwdsDeliveryMethod.value,
                dwds_delivery_date: dwdsDeliveryDate.value,
                dwds_delivery_timeslot: dwdsDeliveryTimeSlot.value,
            };

            addToCartHandler(data);
        }
    });

    function addToCartHandler(data) {
        const formData = new FormData();
        formData.append('action', data.action);
        formData.append('product_id', data.product_id);
        formData.append('quantity', data.quantity);
        formData.append('dwds_delivery_method', data.dwds_delivery_method);
        formData.append('dwds_delivery_date', data.dwds_delivery_date);
        formData.append('dwds_delivery_timeslot', data.dwds_delivery_timeslot);

        fetch(wc_add_to_cart_params.ajax_url, {
            method: 'POST',
            credentials: 'same-origin',
            body: formData,
        })
            .then((response) => response.json())
            .then((data) => {
                // console.log('WooCommerce:', data);
                messageContainer.innerHTML = '<p>Product added</p>';
            })
            .catch((error) => {
                console.error('Error: ', error);
            });
    }
});

// document.addEventListener('DOMContentLoaded', () => {
//     const deliveryData = window.dwdsDeliveryData || {};
//     const deliverySettings = window.dwdsDeliverySettings || {};
//     const branchId = 1;
//     const defaultDeliveryId = parseInt(deliverySettings.defaultDeliveryId - 1);
//     const closePopupButton = document.getElementById('dwds-popup-close');
//     const popup = document.getElementById('dwds-delivery-slots-popup');
//     const submitTimeslotBtn = document.getElementById('dwds-sumbit-timeslot');
//     const messageContainer = document.getElementById('dwds-message-container');

//     // hidden inputs
//     const dwdsDeliveryMethod = document.getElementById('dwds-delivery-method');
//     const dwdsDeliveryDate = document.getElementById('dwds-delivery-date');
//     const dwdsDeliveryTimeSlot = document.getElementById('dwds-delivery-timeslot');

//     // translations
//     const labelButtonText = deliverySettings.translations.button_text;
//     const labelSelectDate = deliverySettings.translations.select_date;
//     const labelShippingMethod = deliverySettings.translations.select_shipping_method;
//     const labelSelectTimeslot = deliverySettings.translations.select_timeslot;
//     const noSlotsAvalible = deliverySettings.translations.no_slots_avalible;

//     document.querySelectorAll('.single_add_to_cart_button').forEach((button) => {
//         button.addEventListener('click', (e) => {
//             e.preventDefault();
//             showPopup();
//         });
//     });

//     function showPopup() {
//         renderMethods();
//         popup.style.display = 'flex';
//     }

//     function renderMethods() {
//         const container = popup.querySelector('#dwds-delivery-methods');
//         container.innerHTML = '';

//         const methods = deliveryData[branchId]?.methods || {};
//         const methodIds = Object.keys(methods);

//         if (!methodIds.length) {
//             container.innerHTML = '<p>Нет доступных способов доставки</p>';
//             return;
//         }

//         methodIds.forEach((id, index) => {
//             const method = methods[id];
//             const btn = document.createElement('button');
//             btn.textContent = method.name;
//             btn.dataset.id = id;
//             btn.className = 'delivery-method-button';
//             btn.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';
//             if (index === defaultDeliveryId) btn.classList.add('active');

//             btn.addEventListener('click', (e) => {
//                 e.preventDefault();
//                 document.querySelectorAll('.delivery-method-button').forEach((b) => b.classList.remove('active'));
//                 btn.classList.add('active');
//                 dwdsDeliveryMethod.value = id;
//                 renderDates(id);
//             });

//             container.appendChild(btn);
//         });

//         renderDates(methodIds[defaultDeliveryId]); // auto open first method delivery
//         dwdsDeliveryMethod.value = methodIds[defaultDeliveryId];
//     }

//     function renderDates(methodId) {
//         const branchIds = Object.keys(deliveryData);
//         if (!branchIds.length) return;

//         const dateContainer = popup.querySelector('#dwds-date-selector');
//         const deliveryDatesArr = Object.keys(deliverySettings.deliveryDates);

//         let slots = {};

//         Object.keys(deliveryDatesArr).forEach((date_key) => {
//             const date = deliveryDatesArr[date_key];

//             Object.keys(branchIds).forEach((key) => {
//                 const branchId = branchIds[key];
//                 // console.log(branchID);
//                 if (deliveryData[branchId] && deliveryData[branchId].methods && deliveryData[branchId].methods[methodId] && deliveryData[branchId].methods[methodId].slots && deliveryData[branchId].methods[methodId].slots[date]) {
//                     if (!(date in slots)) {
//                         slots[date] = deliveryData[branchId].methods[methodId].slots[date];
//                     } else {
//                         slots[date] = slots[date].concat(deliveryData[branchId].methods[methodId].slots[date]);
//                     }
//                 }
//             });
//         });

//         dateContainer.innerHTML = '<h4>' + labelSelectDate + '</h4>';

//         const today = new Date();
//         const nowTime = today.getHours() * 60 + today.getMinutes();

//         Object.entries(slots).forEach(([dateStr, timeSlots]) => {
//             const dateObj = new Date(dateStr);
//             const label = dateObj.toLocaleDateString('en-EN', { weekday: 'long', day: 'numeric', month: 'short' });

//             // фильтрация слотов по времени
//             const validSlots = timeSlots.filter((slot) => {
//                 if (dateObj.toDateString() !== today.toDateString()) return true;
//                 const [h, m] = slot.time_from.split(':').map(Number);
//                 return h * 60 + m > nowTime;
//             });

//             // if (!validSlots.length) return;

//             const btn = document.createElement('button');
//             btn.textContent = label;
//             btn.dataset.date = dateStr;
//             btn.className = 'date-button';
//             btn.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';

//             btn.addEventListener('click', (e) => {
//                 e.preventDefault();
//                 document.querySelectorAll('.date-button').forEach((b) => b.classList.remove('active'));
//                 btn.classList.add('active');

//                 dwdsDeliveryDate.value = dateStr;

//                 renderTimeSlots(methodId, dateStr, slots[dateStr]);
//             });

//             dateContainer.appendChild(btn);
//         });

//         popup.querySelector('#dwds-time-slots').innerHTML = '';
//     }

//     function renderTimeSlots(methodId, dateStr, slotsObj) {
//         const container = popup.querySelector('#dwds-time-slots');
//         // const slots = deliveryData[branchId].methods[methodId].slots[dateStr] || [];
//         let slots = Object.values(slotsObj);
//         // console.log(slots.length);

//         if (!slots.length) {
//             container.innerHTML = '<p>' + noSlotsAvalible + '</p>';
//             return;
//         }

//         container.innerHTML = '<h4>' + labelSelectTimeslot + '</h4>';

//         slots.forEach((slot) => {
//             const btn = document.createElement('button');
//             btn.textContent = `${slot.time_from} – ${slot.time_to} (мест: ${slot.capacity})`;
//             btn.className = 'slot-button';
//             btn.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';
//             btn.value = `${slot.time_from}–${slot.time_to}`;

//             btn.addEventListener('click', (e) => {
//                 e.preventDefault();
//                 document.querySelectorAll('.slot-button').forEach((b) => b.classList.remove('active'));
//                 btn.classList.add('active');
//                 dwdsDeliveryTimeSlot.value = btn.value;
//             });

//             container.appendChild(btn);
//         });
//     }

//     function closePopupWindows() {
//         popup.style.display = 'none';
//         dwdsDeliveryMethod.value = '';
//         dwdsDeliveryDate.value = '';
//         dwdsDeliveryTimeSlot.value = '';
//     }

//     closePopupButton.addEventListener('click', function (e) {
//         e.preventDefault();
//         closePopupWindows();
//     });

//     popup.addEventListener('click', function (e) {
//         const isClickInside = e.target.closest('.dwds-popup-container');
//         if (isClickInside) return;
//         e.preventDefault();
//         closePopupWindows();
//     });

//     submitTimeslotBtn.addEventListener('click', function (e) {
//         e.preventDefault();
//         messageContainer.innerHTML = '';

//         if (dwdsDeliveryMethod.value == '') {
//             messageContainer.innerHTML = '<p>You must choose delivery method</p>';
//             return;
//         }
//         if (dwdsDeliveryDate.value == '') {
//             messageContainer.innerHTML = '<p>You must choose delivery date</p>';
//             return;
//         }
//         if (dwdsDeliveryTimeSlot.value == '') {
//             messageContainer.innerHTML = '<p>You must choose delivery time slot</p>';
//             return;
//         }

//         if (deliverySettings.ajax_add_to_cart) {
//             const wooAddToCartBtn = document.querySelector('form.cart .single_add_to_cart_button');
//             const wooProductQnt = document.querySelector('form.cart input.qty');
//             const productId = wooAddToCartBtn.value;
//             const productQnt = wooProductQnt.value;

//             const data = {
//                 action: 'woocommerce_ajax_add_to_cart',
//                 product_id: productId,
//                 quantity: productQnt,
//                 dwds_delivery_method: dwdsDeliveryMethod.value,
//                 dwds_delivery_date: dwdsDeliveryDate.value,
//                 dwds_delivery_timeslot: dwdsDeliveryTimeSlot.value,
//             };

//             AddToCartHandler(data);
//         }
//     });

//     function AddToCartHandler(data) {
//         console.log(data);

//         const formData = new FormData();
//         formData.append('action', data.action);
//         formData.append('product_id', data.product_id);
//         formData.append('quantity', data.quantity);
//         formData.append('dwds_delivery_method', data.dwds_delivery_method);
//         formData.append('dwds_delivery_date', data.dwds_delivery_date);
//         formData.append('dwds_delivery_timeslot', data.dwds_delivery_timeslot);

//         fetch(wc_add_to_cart_params.ajax_url, {
//             method: 'POST',
//             credentials: 'same-origin', // важно для передачи cookies
//             body: formData,
//         })
//             .then((response) => response.json())
//             .then((data) => {
//                 console.log('Ответ от WooCommerce:', data);
//                 // Можно запустить кастомные события, обновить корзину и т.п.
//             })
//             .catch((error) => {
//                 console.error('Ошибка добавления в корзину:', error);
//             });
//     }
// });

// choose branch
// document.addEventListener('DOMContentLoaded', () => {
//     const deliveryData = window.deliveryData || {};
//     const branchId = 1; // используем нужный филиал, можно динамически
//     const popup = createPopup();
//     document.body.appendChild(popup);

//     document.querySelectorAll('.single_add_to_cart_button').forEach((button) => {
//         button.addEventListener('click', (e) => {
//             e.preventDefault();
//             showPopup();
//         });
//     });

//     function createPopup() {
//         const wrapper = document.createElement('div');
//         wrapper.id = 'delivery-popup';
//         wrapper.style.cssText = 'position:fixed;top:0;left:0;width:100%;height:100%;background:#00000080;display:none;justify-content:center;align-items:center;z-index:9999;';
//         wrapper.innerHTML = `
//             <div style="background:white;padding:20px;border-radius:10px;max-width:500px;width:100%;position:relative;">
//                 <button id="popup-close" style="position:absolute;right:10px;top:10px;">×</button>
//                 <h3>Выберите способ доставки</h3>
//                 <div id="delivery-methods"></div>
//                 <div id="date-selector" style="margin-top:20px;"></div>
//                 <div id="time-slots" style="margin-top:10px;"></div>
//             </div>
//         `;
//         wrapper.querySelector('#popup-close').addEventListener('click', () => {
//             wrapper.style.display = 'none';
//         });
//         return wrapper;
//     }

//     function showPopup() {
//         renderMethods();
//         popup.style.display = 'flex';
//     }

//     function renderMethods() {
//         const container = popup.querySelector('#delivery-methods');
//         container.innerHTML = '';

//         const methods = deliveryData[branchId]?.methods || {};
//         console.log(methods);
//         const methodIds = Object.keys(methods);

//         if (!methodIds.length) {
//             container.innerHTML = '<p>Нет доступных способов доставки</p>';
//             return;
//         }

//         methodIds.forEach((id, index) => {
//             const method = methods[id];
//             const btn = document.createElement('button');
//             btn.textContent = method.name;
//             btn.dataset.id = id;
//             btn.className = 'delivery-method-button';
//             btn.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';
//             if (index === 0) btn.classList.add('active');

//             btn.addEventListener('click', () => {
//                 document.querySelectorAll('.delivery-method-button').forEach((b) => b.classList.remove('active'));
//                 btn.classList.add('active');
//                 renderDates(id);
//             });

//             container.appendChild(btn);
//         });

//         renderDates(methodIds[0]); // авто-открытие первого метода
//     }

//     function renderDates(methodId) {
//         const dateContainer = popup.querySelector('#date-selector');
//         const slots = deliveryData[branchId].methods[methodId].slots;
//         dateContainer.innerHTML = '<h4>Выберите дату:</h4>';

//         const today = new Date();
//         const nowTime = today.getHours() * 60 + today.getMinutes();

//         Object.entries(slots).forEach(([dateStr, timeSlots]) => {
//             const dateObj = new Date(dateStr);
//             const label = dateObj.toLocaleDateString('ru-RU', { weekday: 'long', day: 'numeric', month: 'short' });

//             // фильтрация слотов по времени
//             const validSlots = timeSlots.filter((slot) => {
//                 if (dateObj.toDateString() !== today.toDateString()) return true;
//                 const [h, m] = slot.time_from.split(':').map(Number);
//                 return h * 60 + m > nowTime;
//             });

//             // if (!validSlots.length) return;

//             const btn = document.createElement('button');
//             btn.textContent = label;
//             btn.dataset.date = dateStr;
//             btn.className = 'date-button';
//             btn.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';

//             btn.addEventListener('click', () => {
//                 document.querySelectorAll('.date-button').forEach((b) => b.classList.remove('active'));
//                 btn.classList.add('active');
//                 renderTimeSlots(methodId, dateStr);
//             });

//             dateContainer.appendChild(btn);
//         });

//         popup.querySelector('#dwds-time-slots').innerHTML = '';
//     }

//     function renderTimeSlots(methodId, dateStr) {
//         const container = popup.querySelector('#dwds-time-slots');
//         const slots = deliveryData[branchId].methods[methodId].slots[dateStr] || [];

//         console.log(slots);

//         if (!slots.length) {
//             container.innerHTML = '<p>Нет доступных слотов на этот день</p>';
//             return;
//         }

//         container.innerHTML = '<h4>Выберите время:</h4>';

//         slots.forEach((slot) => {
//             const btn = document.createElement('button');
//             btn.textContent = `${slot.time_from} – ${slot.time_to} (мест: ${slot.capacity})`;
//             btn.className = 'slot-button';
//             btn.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';

//             btn.addEventListener('click', () => {
//                 document.querySelectorAll('.slot-button').forEach((b) => b.classList.remove('active'));
//                 btn.classList.add('active');
//                 // можно отправить слот в форму, передать в hidden input и т.д.
//             });

//             container.appendChild(btn);
//         });
//     }
// });

// ANOTHER CODE

document.addEventListener('DOMContentLoaded', () => {
    // const deliveryData = window.dwdsDeliveryData || {};
    let deliveryData = {};
    const deliverySettings = window.dwdsDeliverySettings || {};
    const branchId = 1;
    const defaultDeliveryId = parseInt(deliverySettings.defaultDeliveryId - 1);
    const closePopupButton = document.getElementById('dwds-popup-close');
    const typeOfButtons = deliverySettings.type_of_buttons;

    //popup
    const popup = document.getElementById('dwds-delivery-slots-popup');
    const submitTimeslotBtn = document.getElementById('dwds-sumbit-timeslot');
    const messageContainer = document.getElementById('dwds-message-container');
    const dataLoader = document.getElementById('dwds-data-loader');
    const hiddenContent = popup.querySelector('.hidden-content');

    // hidden inputs
    const dwdsDeliveryMethod = document.getElementById('dwds-delivery-method');
    const dwdsDeliveryDate = document.getElementById('dwds-delivery-date');
    const dwdsDeliveryTimeSlot = document.getElementById('dwds-delivery-timeslot');

    // translations
    const labelButtonText = deliverySettings.translations.button_text;
    const labelSelectDate = deliverySettings.translations.select_date;
    const labelShippingMethod = deliverySettings.translations.select_shipping_method;
    const labelSelectTimeslot = deliverySettings.translations.select_timeslot;
    const noSlotsAvalible = deliverySettings.translations.no_slots_avalible;
    const noDeliveryMethodsAvalible = deliverySettings.translations.no_delivery_methods_avalible;
    const chooseDeliveryMethod = deliverySettings.translations.choose_delivery_method;
    const chooseDeliveryDate = deliverySettings.translations.choose_delivery_date;
    const chooseTimeSlot = deliverySettings.translations.choose_time_slot;

    const siteLocale = (deliverySettings.site_locale || 'en_US').replace('_', '-');

    // build pop on add to cart button click
    document.querySelectorAll('.single_add_to_cart_button').forEach((button) => {
        button.addEventListener('click', (e) => {
            e.preventDefault();

            showPopup();

            fetchDeliveryData().then(() => {
                displayPopupContent();
                renderMethods();
            });
        });
    });

    async function fetchDeliveryData() {
        const params = new URLSearchParams({
            action: 'dwds_get_delivery_schedule',
        });

        try {
            const response = await fetch(`${dwdsDeliveryData.ajax_url}?${params.toString()}`);
            const data = await response.json();
            deliveryData = data;
        } catch (error) {
            console.error('Error :', error);
        }
    }

    function displayPopupContent() {
        dataLoader.classList.remove('visible');
        hiddenContent.classList.add('visible');
    }

    function showPopup() {
        messageContainer.innerHTML = '';
        popup.style.display = 'flex';
        dataLoader.classList.add('visible');
        hiddenContent.classList.remove('visible');
    }

    function renderMethods() {
        const container = popup.querySelector('#dwds-delivery-methods');
        container.innerHTML = '';

        const methods = deliveryData[branchId]?.methods || {};
        const methodIds = Object.keys(methods);

        if (!methodIds.length) {
            container.innerHTML = '<p>' + noDeliveryMethodsAvalible + '</p>';
            return;
        }

        if (typeOfButtons == 'button') {
            methodIds.forEach((id, index) => {
                const method = methods[id];

                if (typeOfButtons == 'button') {
                    const btn = document.createElement('button');
                    btn.textContent = method.name;
                    btn.dataset.id = id;
                    btn.className = 'delivery-method-button';
                    btn.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';
                    if (index === defaultDeliveryId) btn.classList.add('active');

                    btn.addEventListener('click', (e) => {
                        e.preventDefault();
                        document.querySelectorAll('.delivery-method-button').forEach((b) => b.classList.remove('active'));
                        btn.classList.add('active');
                        dwdsDeliveryMethod.value = id;
                        renderDates(id);
                        console.log('method button click');
                    });

                    container.appendChild(btn);
                }
            });
        }

        if (typeOfButtons == 'select') {
            const select = document.createElement('select');
            select.className = 'delivery-method-select';
            select.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';

            // Обработка изменения выбора
            select.addEventListener('change', (e) => {
                const selectedId = e.target.value;
                dwdsDeliveryMethod.value = selectedId;
                renderDates(selectedId);
            });

            // Создание опций из объекта
            Object.entries(methods).forEach(([id, method], index) => {
                const option = document.createElement('option');
                option.textContent = method.name;
                option.value = id;

                if (index === defaultDeliveryId) {
                    option.selected = true;
                }

                select.appendChild(option);
            });

            // Установка значения по умолчанию
            const defaultId = Object.keys(methods)[defaultDeliveryId];
            dwdsDeliveryMethod.value = defaultId;

            // Добавление select в контейнер
            container.appendChild(select);

            // Отображение дат сразу
            renderDates(defaultId);
        }

        renderDates(methodIds[defaultDeliveryId]); // auto open first method delivery
        dwdsDeliveryMethod.value = methodIds[defaultDeliveryId];
        document.dispatchEvent(new Event('dwds:methodSelector:render'));
    }

    function renderDates(methodId) {
        const branchIds = Object.keys(deliveryData);
        if (!branchIds.length) return;

        const dateContainer = popup.querySelector('#dwds-date-selector');
        const deliveryDatesArr = Object.keys(deliverySettings.deliveryDates);

        let slots = {};

        Object.keys(deliveryDatesArr).forEach((date_key) => {
            const date = deliveryDatesArr[date_key];

            Object.keys(branchIds).forEach((key) => {
                const branchId = branchIds[key];
                // console.log(branchID);
                if (deliveryData[branchId] && deliveryData[branchId].methods && deliveryData[branchId].methods[methodId] && deliveryData[branchId].methods[methodId].slots && deliveryData[branchId].methods[methodId].slots[date]) {
                    if (!(date in slots)) {
                        slots[date] = deliveryData[branchId].methods[methodId].slots[date];
                    } else {
                        slots[date] = slots[date].concat(deliveryData[branchId].methods[methodId].slots[date]);
                    }
                }
            });
        });

        dateContainer.innerHTML = '<h4>' + labelSelectDate + '</h4>';

        const today = new Date();
        const nowTime = today.getHours() * 60 + today.getMinutes();

        if (typeOfButtons == 'button') {
            const divWrapper = document.createElement('div');
            divWrapper.className = 'buttons-wrapper';

            Object.entries(slots).forEach(([dateStr, timeSlots]) => {
                // const dateObj = new Date(dateStr);
                // const label = dateObj.toLocaleDateString(siteLocale, { weekday: 'long', day: 'numeric', month: 'numeric' });

                // const validSlots = timeSlots.filter((slot) => {
                //     if (dateObj.toDateString() !== today.toDateString()) return true;
                //     const [h, m] = slot.time_from.split(':').map(Number);
                //     return h * 60 + m > nowTime;
                // });

                // const btn = document.createElement('button');
                // btn.textContent = label;
                // btn.dataset.date = dateStr;
                // btn.className = 'date-button';
                // btn.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';

                // Отдельно получаем день недели и дату
                const dateObj = new Date(dateStr);
                const weekday = dateObj.toLocaleDateString(siteLocale, { weekday: 'long' });
                const dateShort = dateObj.toLocaleDateString(siteLocale, { month: 'numeric', day: 'numeric' }); // m.dd

                const validSlots = timeSlots.filter((slot) => {
                    if (dateObj.toDateString() !== today.toDateString()) return true;

                    const [h, m] = slot.time_from.split(':').map(Number);
                    return h * 60 + m > nowTime;
                });

                // Создаём div-кнопку
                const container = document.createElement('div');
                container.dataset.date = dateStr;
                container.className = 'date-tile cursor-pointer border border-gray-300 rounded-md px-4 py-2 m-2 text-center hover:bg-gray-100';

                if (validSlots.length === 0) {
                    container.classList.add('opacity-50', 'cursor-not-allowed');
                }

                // Верхняя часть — день недели
                const dayDiv = document.createElement('div');
                dayDiv.textContent = weekday;
                dayDiv.className = 'text-sm font-medium text-gray-700';

                // Нижняя часть — дата
                const dateDiv = document.createElement('div');
                dateDiv.textContent = dateShort;
                dateDiv.className = 'text-lg font-semibold text-gray-900';

                // Вставляем внутрь
                container.appendChild(dayDiv);
                container.appendChild(dateDiv);

                container.addEventListener('click', (e) => {
                    e.preventDefault();
                    document.querySelectorAll('.date-button').forEach((b) => b.classList.remove('active'));
                    btn.classList.add('active');

                    dwdsDeliveryDate.value = dateStr;

                    renderTimeSlots(methodId, dateStr, slots[dateStr]);
                });

                const wrapper = document.createElement('div');
                wrapper.className = 'date-button';
                wrapper.appendChild(container);
                divWrapper.appendChild(wrapper);
            });

            dateContainer.appendChild(divWrapper);
        }

        if (typeOfButtons == 'select') {
            const select = document.createElement('select');
            select.className = 'date-select';
            select.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';

            // Создание опций
            Object.entries(slots).forEach(([dateStr, timeSlots]) => {
                const dateObj = new Date(dateStr);
                const label = dateObj.toLocaleDateString('en-EN', {
                    weekday: 'long',
                    day: 'numeric',
                    month: 'short',
                });

                const validSlots = timeSlots.filter((slot) => {
                    if (dateObj.toDateString() !== today.toDateString()) return true;
                    const [h, m] = slot.time_from.split(':').map(Number);
                    return h * 60 + m > nowTime;
                });

                const option = document.createElement('option');
                option.textContent = label;
                option.value = dateStr;

                select.appendChild(option);
            });

            // Обработка выбора
            select.addEventListener('change', (e) => {
                const dateStr = e.target.value;
                dwdsDeliveryDate.value = dateStr;
                renderTimeSlots(methodId, dateStr, slots[dateStr]);
            });

            // Установка значения по умолчанию (первое доступное)
            if (select.options.length > 0) {
                const firstDate = select.options[0].value;
                dwdsDeliveryDate.value = firstDate;
                renderTimeSlots(methodId, firstDate, slots[firstDate]);
            }

            dateContainer.appendChild(select);
        }

        popup.querySelector('#dwds-time-slots').innerHTML = '';
        document.dispatchEvent(new Event('dwds:dateSelector:render'));
    }

    function renderTimeSlots(methodId, dateStr, slotsObj) {
        const container = popup.querySelector('#dwds-time-slots');
        // const slots = deliveryData[branchId].methods[methodId].slots[dateStr] || [];
        let slots = Object.values(slotsObj);
        // console.log(slots.length);

        if (!slots.length) {
            container.innerHTML = '<p>' + noSlotsAvalible + '</p>';
            return;
        }

        container.innerHTML = '<h4>' + labelSelectTimeslot + '</h4>';

        if (typeOfButtons == 'button') {
            const divWrapper = document.createElement('div');
            divWrapper.className = 'buttons-wrapper';

            slots.forEach((slot) => {
                const btn = document.createElement('button');
                btn.textContent = `${slot.time_from} – ${slot.time_to} (мест: ${slot.capacity})`;
                btn.className = 'timeslot-button';
                btn.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';
                btn.value = `${slot.time_from}–${slot.time_to}`;

                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    document.querySelectorAll('.slot-button').forEach((b) => b.classList.remove('active'));
                    btn.classList.add('active');
                    dwdsDeliveryTimeSlot.value = btn.value;
                });

                const wrapper = document.createElement('div');
                wrapper.className = 'date-button';
                wrapper.appendChild(btn);
                divWrapper.appendChild(wrapper);
            });

            container.appendChild(divWrapper);
        }

        if (typeOfButtons == 'select') {
            const select = document.createElement('select');
            select.className = 'slot-select';
            select.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';

            slots.forEach((slot) => {
                const option = document.createElement('option');
                option.textContent = `${slot.time_from} – ${slot.time_to} (мест: ${slot.capacity})`;
                option.value = `${slot.time_from}–${slot.time_to}`;
                select.appendChild(option);
            });

            select.addEventListener('change', (e) => {
                dwdsDeliveryTimeSlot.value = e.target.value;
            });

            if (slots.length > 0) {
                dwdsDeliveryTimeSlot.value = `${slots[0].time_from}–${slots[0].time_to}`;
            }

            container.appendChild(select);
        }

        document.dispatchEvent(new Event('dwds:timeslotSelector:render'));
    }

    function closePopupWindows() {
        popup.style.display = 'none';
        dwdsDeliveryMethod.value = '';
        dwdsDeliveryDate.value = '';
        dwdsDeliveryTimeSlot.value = '';
    }

    closePopupButton.addEventListener('click', function (e) {
        e.preventDefault();
        closePopupWindows();
    });

    popup.addEventListener('click', function (e) {
        const isClickInside = e.target.closest('.dwds-popup-container');
        if (isClickInside) return;
        e.preventDefault();
        closePopupWindows();
    });

    submitTimeslotBtn.addEventListener('click', function (e) {
        e.preventDefault();
        messageContainer.innerHTML = '';

        if (dwdsDeliveryMethod.value == '') {
            messageContainer.innerHTML = '<p>' + chooseDeliveryMethod + '</p>';
            return;
        }
        if (dwdsDeliveryDate.value == '') {
            messageContainer.innerHTML = '<p>' + chooseDeliveryDate + '</p>';
            return;
        }
        if (dwdsDeliveryTimeSlot.value == '') {
            messageContainer.innerHTML = '<p>' + chooseTimeSlot + '</p>';
            return;
        }

        //TODO : add code if add to cart is not ajax
        if (deliverySettings.ajax_add_to_cart) {
            const wooAddToCartBtn = document.querySelector('form.cart .single_add_to_cart_button');
            const wooProductQnt = document.querySelector('form.cart input.qty');
            const productId = wooAddToCartBtn.value;
            const productQnt = wooProductQnt.value;

            const data = {
                action: 'woocommerce_ajax_add_to_cart',
                product_id: productId,
                quantity: productQnt,
                dwds_delivery_method: dwdsDeliveryMethod.value,
                dwds_delivery_date: dwdsDeliveryDate.value,
                dwds_delivery_timeslot: dwdsDeliveryTimeSlot.value,
            };

            addToCartHandler(data);
        }
    });

    function addToCartHandler(data) {
        const formData = new FormData();
        formData.append('action', data.action);
        formData.append('product_id', data.product_id);
        formData.append('quantity', data.quantity);
        formData.append('dwds_delivery_method', data.dwds_delivery_method);
        formData.append('dwds_delivery_date', data.dwds_delivery_date);
        formData.append('dwds_delivery_timeslot', data.dwds_delivery_timeslot);

        fetch(wc_add_to_cart_params.ajax_url, {
            method: 'POST',
            credentials: 'same-origin',
            body: formData,
        })
            .then((response) => response.json())
            .then((data) => {
                // console.log('WooCommerce:', data);
                messageContainer.innerHTML = '<p>Product added</p>';
            })
            .catch((error) => {
                console.error('Error: ', error);
            });
    }
});

// document.addEventListener('DOMContentLoaded', () => {
//     const deliveryData = window.dwdsDeliveryData || {};
//     const deliverySettings = window.dwdsDeliverySettings || {};
//     const branchId = 1;
//     const defaultDeliveryId = parseInt(deliverySettings.defaultDeliveryId - 1);
//     const closePopupButton = document.getElementById('dwds-popup-close');
//     const popup = document.getElementById('dwds-delivery-slots-popup');
//     const submitTimeslotBtn = document.getElementById('dwds-sumbit-timeslot');
//     const messageContainer = document.getElementById('dwds-message-container');

//     // hidden inputs
//     const dwdsDeliveryMethod = document.getElementById('dwds-delivery-method');
//     const dwdsDeliveryDate = document.getElementById('dwds-delivery-date');
//     const dwdsDeliveryTimeSlot = document.getElementById('dwds-delivery-timeslot');

//     // translations
//     const labelButtonText = deliverySettings.translations.button_text;
//     const labelSelectDate = deliverySettings.translations.select_date;
//     const labelShippingMethod = deliverySettings.translations.select_shipping_method;
//     const labelSelectTimeslot = deliverySettings.translations.select_timeslot;
//     const noSlotsAvalible = deliverySettings.translations.no_slots_avalible;

//     document.querySelectorAll('.single_add_to_cart_button').forEach((button) => {
//         button.addEventListener('click', (e) => {
//             e.preventDefault();
//             showPopup();
//         });
//     });

//     function showPopup() {
//         renderMethods();
//         popup.style.display = 'flex';
//     }

//     function renderMethods() {
//         const container = popup.querySelector('#dwds-delivery-methods');
//         container.innerHTML = '';

//         const methods = deliveryData[branchId]?.methods || {};
//         const methodIds = Object.keys(methods);

//         if (!methodIds.length) {
//             container.innerHTML = '<p>Нет доступных способов доставки</p>';
//             return;
//         }

//         methodIds.forEach((id, index) => {
//             const method = methods[id];
//             const btn = document.createElement('button');
//             btn.textContent = method.name;
//             btn.dataset.id = id;
//             btn.className = 'delivery-method-button';
//             btn.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';
//             if (index === defaultDeliveryId) btn.classList.add('active');

//             btn.addEventListener('click', (e) => {
//                 e.preventDefault();
//                 document.querySelectorAll('.delivery-method-button').forEach((b) => b.classList.remove('active'));
//                 btn.classList.add('active');
//                 dwdsDeliveryMethod.value = id;
//                 renderDates(id);
//             });

//             container.appendChild(btn);
//         });

//         renderDates(methodIds[defaultDeliveryId]); // auto open first method delivery
//         dwdsDeliveryMethod.value = methodIds[defaultDeliveryId];
//     }

//     function renderDates(methodId) {
//         const branchIds = Object.keys(deliveryData);
//         if (!branchIds.length) return;

//         const dateContainer = popup.querySelector('#dwds-date-selector');
//         const deliveryDatesArr = Object.keys(deliverySettings.deliveryDates);

//         let slots = {};

//         Object.keys(deliveryDatesArr).forEach((date_key) => {
//             const date = deliveryDatesArr[date_key];

//             Object.keys(branchIds).forEach((key) => {
//                 const branchId = branchIds[key];
//                 // console.log(branchID);
//                 if (deliveryData[branchId] && deliveryData[branchId].methods && deliveryData[branchId].methods[methodId] && deliveryData[branchId].methods[methodId].slots && deliveryData[branchId].methods[methodId].slots[date]) {
//                     if (!(date in slots)) {
//                         slots[date] = deliveryData[branchId].methods[methodId].slots[date];
//                     } else {
//                         slots[date] = slots[date].concat(deliveryData[branchId].methods[methodId].slots[date]);
//                     }
//                 }
//             });
//         });

//         dateContainer.innerHTML = '<h4>' + labelSelectDate + '</h4>';

//         const today = new Date();
//         const nowTime = today.getHours() * 60 + today.getMinutes();

//         Object.entries(slots).forEach(([dateStr, timeSlots]) => {
//             const dateObj = new Date(dateStr);
//             const label = dateObj.toLocaleDateString('en-EN', { weekday: 'long', day: 'numeric', month: 'short' });

//             // фильтрация слотов по времени
//             const validSlots = timeSlots.filter((slot) => {
//                 if (dateObj.toDateString() !== today.toDateString()) return true;
//                 const [h, m] = slot.time_from.split(':').map(Number);
//                 return h * 60 + m > nowTime;
//             });

//             // if (!validSlots.length) return;

//             const btn = document.createElement('button');
//             btn.textContent = label;
//             btn.dataset.date = dateStr;
//             btn.className = 'date-button';
//             btn.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';

//             btn.addEventListener('click', (e) => {
//                 e.preventDefault();
//                 document.querySelectorAll('.date-button').forEach((b) => b.classList.remove('active'));
//                 btn.classList.add('active');

//                 dwdsDeliveryDate.value = dateStr;

//                 renderTimeSlots(methodId, dateStr, slots[dateStr]);
//             });

//             dateContainer.appendChild(btn);
//         });

//         popup.querySelector('#dwds-time-slots').innerHTML = '';
//     }

//     function renderTimeSlots(methodId, dateStr, slotsObj) {
//         const container = popup.querySelector('#dwds-time-slots');
//         // const slots = deliveryData[branchId].methods[methodId].slots[dateStr] || [];
//         let slots = Object.values(slotsObj);
//         // console.log(slots.length);

//         if (!slots.length) {
//             container.innerHTML = '<p>' + noSlotsAvalible + '</p>';
//             return;
//         }

//         container.innerHTML = '<h4>' + labelSelectTimeslot + '</h4>';

//         slots.forEach((slot) => {
//             const btn = document.createElement('button');
//             btn.textContent = `${slot.time_from} – ${slot.time_to} (мест: ${slot.capacity})`;
//             btn.className = 'slot-button';
//             btn.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';
//             btn.value = `${slot.time_from}–${slot.time_to}`;

//             btn.addEventListener('click', (e) => {
//                 e.preventDefault();
//                 document.querySelectorAll('.slot-button').forEach((b) => b.classList.remove('active'));
//                 btn.classList.add('active');
//                 dwdsDeliveryTimeSlot.value = btn.value;
//             });

//             container.appendChild(btn);
//         });
//     }

//     function closePopupWindows() {
//         popup.style.display = 'none';
//         dwdsDeliveryMethod.value = '';
//         dwdsDeliveryDate.value = '';
//         dwdsDeliveryTimeSlot.value = '';
//     }

//     closePopupButton.addEventListener('click', function (e) {
//         e.preventDefault();
//         closePopupWindows();
//     });

//     popup.addEventListener('click', function (e) {
//         const isClickInside = e.target.closest('.dwds-popup-container');
//         if (isClickInside) return;
//         e.preventDefault();
//         closePopupWindows();
//     });

//     submitTimeslotBtn.addEventListener('click', function (e) {
//         e.preventDefault();
//         messageContainer.innerHTML = '';

//         if (dwdsDeliveryMethod.value == '') {
//             messageContainer.innerHTML = '<p>You must choose delivery method</p>';
//             return;
//         }
//         if (dwdsDeliveryDate.value == '') {
//             messageContainer.innerHTML = '<p>You must choose delivery date</p>';
//             return;
//         }
//         if (dwdsDeliveryTimeSlot.value == '') {
//             messageContainer.innerHTML = '<p>You must choose delivery time slot</p>';
//             return;
//         }

//         if (deliverySettings.ajax_add_to_cart) {
//             const wooAddToCartBtn = document.querySelector('form.cart .single_add_to_cart_button');
//             const wooProductQnt = document.querySelector('form.cart input.qty');
//             const productId = wooAddToCartBtn.value;
//             const productQnt = wooProductQnt.value;

//             const data = {
//                 action: 'woocommerce_ajax_add_to_cart',
//                 product_id: productId,
//                 quantity: productQnt,
//                 dwds_delivery_method: dwdsDeliveryMethod.value,
//                 dwds_delivery_date: dwdsDeliveryDate.value,
//                 dwds_delivery_timeslot: dwdsDeliveryTimeSlot.value,
//             };

//             AddToCartHandler(data);
//         }
//     });

//     function AddToCartHandler(data) {
//         console.log(data);

//         const formData = new FormData();
//         formData.append('action', data.action);
//         formData.append('product_id', data.product_id);
//         formData.append('quantity', data.quantity);
//         formData.append('dwds_delivery_method', data.dwds_delivery_method);
//         formData.append('dwds_delivery_date', data.dwds_delivery_date);
//         formData.append('dwds_delivery_timeslot', data.dwds_delivery_timeslot);

//         fetch(wc_add_to_cart_params.ajax_url, {
//             method: 'POST',
//             credentials: 'same-origin', // важно для передачи cookies
//             body: formData,
//         })
//             .then((response) => response.json())
//             .then((data) => {
//                 console.log('Ответ от WooCommerce:', data);
//                 // Можно запустить кастомные события, обновить корзину и т.п.
//             })
//             .catch((error) => {
//                 console.error('Ошибка добавления в корзину:', error);
//             });
//     }
// });

// choose branch
// document.addEventListener('DOMContentLoaded', () => {
//     const deliveryData = window.deliveryData || {};
//     const branchId = 1; // используем нужный филиал, можно динамически
//     const popup = createPopup();
//     document.body.appendChild(popup);

//     document.querySelectorAll('.single_add_to_cart_button').forEach((button) => {
//         button.addEventListener('click', (e) => {
//             e.preventDefault();
//             showPopup();
//         });
//     });

//     function createPopup() {
//         const wrapper = document.createElement('div');
//         wrapper.id = 'delivery-popup';
//         wrapper.style.cssText = 'position:fixed;top:0;left:0;width:100%;height:100%;background:#00000080;display:none;justify-content:center;align-items:center;z-index:9999;';
//         wrapper.innerHTML = `
//             <div style="background:white;padding:20px;border-radius:10px;max-width:500px;width:100%;position:relative;">
//                 <button id="popup-close" style="position:absolute;right:10px;top:10px;">×</button>
//                 <h3>Выберите способ доставки</h3>
//                 <div id="delivery-methods"></div>
//                 <div id="date-selector" style="margin-top:20px;"></div>
//                 <div id="time-slots" style="margin-top:10px;"></div>
//             </div>
//         `;
//         wrapper.querySelector('#popup-close').addEventListener('click', () => {
//             wrapper.style.display = 'none';
//         });
//         return wrapper;
//     }

//     function showPopup() {
//         renderMethods();
//         popup.style.display = 'flex';
//     }

//     function renderMethods() {
//         const container = popup.querySelector('#delivery-methods');
//         container.innerHTML = '';

//         const methods = deliveryData[branchId]?.methods || {};
//         console.log(methods);
//         const methodIds = Object.keys(methods);

//         if (!methodIds.length) {
//             container.innerHTML = '<p>Нет доступных способов доставки</p>';
//             return;
//         }

//         methodIds.forEach((id, index) => {
//             const method = methods[id];
//             const btn = document.createElement('button');
//             btn.textContent = method.name;
//             btn.dataset.id = id;
//             btn.className = 'delivery-method-button';
//             btn.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';
//             if (index === 0) btn.classList.add('active');

//             btn.addEventListener('click', () => {
//                 document.querySelectorAll('.delivery-method-button').forEach((b) => b.classList.remove('active'));
//                 btn.classList.add('active');
//                 renderDates(id);
//             });

//             container.appendChild(btn);
//         });

//         renderDates(methodIds[0]); // авто-открытие первого метода
//     }

//     function renderDates(methodId) {
//         const dateContainer = popup.querySelector('#date-selector');
//         const slots = deliveryData[branchId].methods[methodId].slots;
//         dateContainer.innerHTML = '<h4>Выберите дату:</h4>';

//         const today = new Date();
//         const nowTime = today.getHours() * 60 + today.getMinutes();

//         Object.entries(slots).forEach(([dateStr, timeSlots]) => {
//             const dateObj = new Date(dateStr);
//             const label = dateObj.toLocaleDateString('ru-RU', { weekday: 'long', day: 'numeric', month: 'short' });

//             // фильтрация слотов по времени
//             const validSlots = timeSlots.filter((slot) => {
//                 if (dateObj.toDateString() !== today.toDateString()) return true;
//                 const [h, m] = slot.time_from.split(':').map(Number);
//                 return h * 60 + m > nowTime;
//             });

//             // if (!validSlots.length) return;

//             const btn = document.createElement('button');
//             btn.textContent = label;
//             btn.dataset.date = dateStr;
//             btn.className = 'date-button';
//             btn.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';

//             btn.addEventListener('click', () => {
//                 document.querySelectorAll('.date-button').forEach((b) => b.classList.remove('active'));
//                 btn.classList.add('active');
//                 renderTimeSlots(methodId, dateStr);
//             });

//             dateContainer.appendChild(btn);
//         });

//         popup.querySelector('#dwds-time-slots').innerHTML = '';
//     }

//     function renderTimeSlots(methodId, dateStr) {
//         const container = popup.querySelector('#dwds-time-slots');
//         const slots = deliveryData[branchId].methods[methodId].slots[dateStr] || [];

//         console.log(slots);

//         if (!slots.length) {
//             container.innerHTML = '<p>Нет доступных слотов на этот день</p>';
//             return;
//         }

//         container.innerHTML = '<h4>Выберите время:</h4>';

//         slots.forEach((slot) => {
//             const btn = document.createElement('button');
//             btn.textContent = `${slot.time_from} – ${slot.time_to} (мест: ${slot.capacity})`;
//             btn.className = 'slot-button';
//             btn.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';

//             btn.addEventListener('click', () => {
//                 document.querySelectorAll('.slot-button').forEach((b) => b.classList.remove('active'));
//                 btn.classList.add('active');
//                 // можно отправить слот в форму, передать в hidden input и т.д.
//             });

//             container.appendChild(btn);
//         });
//     }
// });
