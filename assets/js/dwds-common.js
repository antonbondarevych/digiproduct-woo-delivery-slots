document.addEventListener('DOMContentLoaded', () => {
  // const deliveryData = window.dwdsDeliveryData || {};
  let $ = jQuery;

  // initial constants
  let deliveryData = {};
  const deliverySettings = window.dwdsDeliverySettings || {};
  const branchId = 1;
  const defaultDeliveryId = parseInt(deliverySettings.defaultDeliveryId - 1);
  const orderAgainBtn = document.getElementById('order-again-button');

  // settings
  const typeOfButtons = deliverySettings.type_of_buttons;
  const autoselect_first_delivery_method = deliverySettings.autoselect_first_delivery_method;
  const searchByCities = deliverySettings.search_by_cities;
  const noCityDelivery = deliverySettings.no_city_delivery;
  const googleImage = deliverySettings.google_image;
  const isSingleProduct = deliverySettings.is_single_product;
  const isDebugMode = deliverySettings.debug_mode;
  let isTimeslotChoosen = deliverySettings.timeslot_choosen;
  const always_show_timeslot_popup = deliverySettings.always_show_timeslot_popup;
  const deliveriesDescription = deliverySettings.deliveries_description;
  let cityChoosenObj = getCityFromCookie();

  // popup
  const popup = document.getElementById('dwds-delivery-slots-popup');
  const submitTimeslotBtn = document.getElementById('dwds-sumbit-timeslot');
  const messageContainer = document.getElementById('dwds-message-container');
  const dataLoader = document.getElementById('dwds-data-loader');
  const hiddenContent = popup.querySelector('.hidden-content');
  const citySelector = popup.querySelector('#dwds-city-selector');
  const popupContainer = popup.querySelector('.dwds-popup-container');
  const selectorAnswer = document.getElementById('dwds-city-selector-answer');
  const closePopupButton = document.getElementById('dwds-popup-close');
  const deliveryDescription = document.getElementById('dwds-delivery-description');

  const autocompleteList = document.getElementById('dwds-autocomplete-list');
  const citySearchInput = document.getElementById('dwds-city-search');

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
  const siteLanguageWeekdayNames = deliverySettings.site_language_weekday_names;
  const weekdaysLables = deliverySettings.translations.weekdays_lables;

  const siteLocale = (deliverySettings.site_locale || 'en_US').replace('_', '-');
  const admin_ajax = deliverySettings.admin_ajax;

  let globalProductId = 0;
  let orderAgainInit = 0;
  let orderAgainId = 0;

  logStyled('DWDS PLUGIN INITIATED');
  if (isTimeslotChoosen == 1) {
    logStyled('DWDS PLUGIN TIMESLOT IS ALREADY CHOOSEN', 'info');
  }

  // build pop on add to cart button click on single product page
  document.addEventListener('click', function (e) {
    if (e.target && e.target.classList.contains('single_add_to_cart_button')) {
      e.preventDefault();

      if (e.target.value !== undefined) {
        var productId = e.target.value;
      }

      const wooProductQnt = document.querySelector('form.cart input.qty');
      const wooProductQntValue = wooProductQnt.value;
      const wooProductQntMax = wooProductQnt.getAttribute('max');

      console.log(Number(wooProductQntValue));
      console.log(Number(wooProductQntMax));

      if (Number(wooProductQntValue) > Number(wooProductQntMax)) {
        alert(`Maximum availability of products: ${wooProductQntMax}`);
        return;
      }

      showPopup();

      fetchDeliveryData(productId).then(() => {
        displayPopupContent();
        renderMethods();
      });
    }
  });
  if (orderAgainBtn) {
    orderAgainBtn.addEventListener('click', function (e) {
      e.preventDefault();
      showPopup();
      orderAgainInit = 1;
      orderAgainId = orderAgainBtn.dataset.orderid;
      fetchDeliveryData().then(() => {
        displayPopupContent();
        renderMethods();
      });
    });
  }
  //END SINGLE PRODUCT PAGE ADD TO CART BUTTON

  document.addEventListener('click', function (e) {
    const button = e.target.closest('.add_to_cart_button');
    if (button) {
      var productId = button.dataset.productId;
    }
    if (button) {
      e.preventDefault();
      showPopup();

      fetchDeliveryData(productId).then(() => {
        displayPopupContent();
        renderMethods();
      });

      globalProductId = button.dataset.productId;
    }
  });

  // clicking on the button in the cart
  document.querySelectorAll('#cartChooseCityPopup').forEach((button) => {
    button.addEventListener('click', (e) => {
      e.preventDefault();

      showPopup(true);

      fetchDeliveryData().then(() => {
        displayPopupContent();
        renderMethods();
      });

      // globalProductId = button.dataset.productId;
    });
  });

  async function fetchDeliveryData(productId) {
    const params = new URLSearchParams({
      action: 'dwds_get_delivery_schedule',
    });

    if (productId) {
      params.append('product_id', productId);
    }

    try {
      const response = await fetch(`${dwdsDeliveryData.ajax_url}?${params.toString()}`);
      const data = await response.json();
      deliveryData = data;
      // console.log(data);
    } catch (error) {
      logStyled('DWDS PLUGIN FETCH JSON ERROR: ' + error, 'error');
    }
  }

  function displayPopupContent() {
    dataLoader.classList.remove('visible');
    hiddenContent.classList.add('visible');
  }

  function showPopup(forceShow = false) {
    // check if need to show timeslot popup
    if (always_show_timeslot_popup == 0 && dwdsDeliverySettings.timeslot_choosen == 1 && forceShow === false) return;

    logStyled('DWDS PLUGIN POP UP SHOWED');
    messageContainer.innerHTML = '';
    popup.style.display = 'flex';
    // if (searchByCities == 0) {
    dataLoader.classList.add('visible');
    hiddenContent.classList.remove('visible');
    // }

    if (searchByCities) {
      // submitTimeslotBtn.classList.add('hidden-content');
      submitTimeslotBtn.setAttribute('disabled', 'disabled');
      if (cityChoosenObj.title !== undefined) {
        citySearchInput.value = cityChoosenObj.title;
      }
    }
    focusCitySearchWhenReady();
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
          btn.setAttribute('role', 'button');
          btn.setAttribute('aria-expanded', 'false');
          btn.setAttribute('tabindex', '0');

          if (id == 1) {
            btn.setAttribute('aria-controls', 'dwds-city-selector');
          } else {
            btn.setAttribute('aria-controls', 'dwds-delivery-description');
          }

          // btn.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';
          if (autoselect_first_delivery_method == 1) {
            if (index === defaultDeliveryId) btn.classList.add('active');
            btn.setAttribute('aria-expanded', 'true');
          }

          btn.addEventListener('click', (e) => {
            e.preventDefault();
            document.querySelectorAll('.delivery-method-button').forEach((b) => b.classList.remove('active'));
            document.querySelectorAll('.delivery-method-button').forEach((b) => b.setAttribute('aria-expanded', 'false'));
            btn.classList.add('active');
            btn.setAttribute('aria-expanded', 'true');
            dwdsDeliveryMethod.value = id;
            renderDates(id);
            dwdsDeliveryDate.value = '';
            dwdsDeliveryTimeSlot.value = '';
            checkSubmitButtonState();
          });

          container.appendChild(btn);
        }
      });
    }

    if (typeOfButtons == 'select') {
      const select = document.createElement('select');
      select.className = 'delivery-method-select';
      select.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';

      select.addEventListener('change', (e) => {
        const selectedId = e.target.value;
        dwdsDeliveryMethod.value = selectedId;
        renderDates(selectedId);
      });

      Object.entries(methods).forEach(([id, method], index) => {
        const option = document.createElement('option');
        option.textContent = method.name;
        option.value = id;

        if (index === defaultDeliveryId) {
          option.selected = true;
        }

        select.appendChild(option);
      });

      const defaultId = Object.keys(methods)[defaultDeliveryId];
      dwdsDeliveryMethod.value = defaultId;

      container.appendChild(select);

      renderDates(defaultId);
      checkSubmitButtonState();
    }

    if (autoselect_first_delivery_method == 1) {
      renderDates(methodIds[defaultDeliveryId]); // auto open first method delivery
    }

    if (searchByCities == 1) {
      // if (Object.keys(cityChoosenObj).length === 0) {
      var service = new google.maps.places.AutocompleteService();

      citySearchInput.addEventListener('input', function () {
        var query = citySearchInput.value.trim();

        if (!query) {
          autocompleteList.classList.add('hidden-content');
          return;
        }

        autocompleteList.classList.remove('hidden-content');

        service.getPlacePredictions(
          {
            input: query,
            types: ['(cities)'],
          },
          function (predictions, status) {
            if (status !== google.maps.places.PlacesServiceStatus.OK || !predictions) {
              autocompleteList.classList.add('hidden-content');
              return;
            }
            showPredictions(predictions);
          }
        );
      });

      $(autocompleteList).on('click', 'li', function () {
        sendAjaxCheckCity($(this));
      });

      $(autocompleteList).on('keydown', 'li', function (e) {
        if (e.key === 'Enter' || e.keyCode === 13) {
          sendAjaxCheckCity($(this));
        }
      });
      // }
    }

    dwdsDeliveryMethod.value = methodIds[defaultDeliveryId];
    document.dispatchEvent(new Event('dwds:methodSelector:render'));
  }

  function renderDates(methodId) {
    const branchIds = Object.keys(deliveryData);
    if (!branchIds.length) return;
    selectorAnswer.innerHTML = '';

    const dateContainer = popup.querySelector('#dwds-date-selector');

    const deliveryDatesArr = Object.keys(deliverySettings.deliveryDates);

    if (deliveriesDescription !== undefined) {
      const description = deliveriesDescription[methodId].description;

      if (description !== '') {
        deliveryDescription.innerHTML = description;
      } else {
        deliveryDescription.innerHTML = '';
      }
    }

    if (searchByCities) {
      dateContainer.innerHTML = '';
      popup.querySelector('#dwds-time-slots').innerHTML = '';
      //if courier and city not choosen
      if (methodId == 1) {
        citySearchInput.classList.remove('hidden-content');

        if (cityChoosenObj.id === 0) {
          selectorAnswer.innerHTML = noCityDelivery;
        }

        if (Object.keys(cityChoosenObj).length === 0 || cityChoosenObj.id === 0) {
          return;
        }
      } else {
        citySearchInput.classList.add('hidden-content');
      }
    }

    let slots = {};

    Object.keys(deliveryDatesArr).forEach((date_key) => {
      const date = deliveryDatesArr[date_key];

      Object.keys(branchIds).forEach((key) => {
        const branchId = branchIds[key];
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
        const dateObj = new Date(dateStr);
        let weekday;
        weekday = dateObj.toLocaleDateString(siteLanguageWeekdayNames == 1 ? siteLocale : 'en-US', { weekday: 'long' });
        weekday = weekdaysLables[weekday.toLowerCase()];

        const dateShort = dateObj.toLocaleDateString(siteLocale, {
          month: 'numeric',
          day: 'numeric',
        }); // m.dd

        const validSlots = timeSlots.filter((slot) => {
          if (dateObj.toDateString() !== today.toDateString()) return true;

          const [h, m] = slot.time_from.split(':').map(Number);
          return h * 60 + m > nowTime;
        });

        const container = document.createElement('div');
        container.dataset.date = dateStr;
        container.className = 'date-item';

        if (validSlots.length === 0) {
          container.classList.add('disabled'); // just set as disabled
          return; // totaly remove it
        }

        const dayDiv = document.createElement('div');
        dayDiv.textContent = weekday;
        dayDiv.className = 'date-item-top-part';

        const dateDiv = document.createElement('div');
        dateDiv.textContent = dateShort;
        dateDiv.className = 'date-item-bottom-part';

        container.appendChild(dayDiv);
        container.appendChild(dateDiv);

        container.addEventListener('click', (e) => {
          e.preventDefault();
          console.log('click on', e.target);
          if (container.classList.contains('disabled')) return;
          document.querySelectorAll('.date-item').forEach((b) => b.classList.remove('active'));
          container.classList.add('active');

          dwdsDeliveryDate.value = dateStr;

          renderTimeSlots(methodId, dateStr, slots[dateStr]);
          dwdsDeliveryTimeSlot.value = '';
          checkSubmitButtonState();
        });

        const wrapper = document.createElement('button');
        wrapper.className = 'date-button';
        wrapper.setAttribute('role', 'button');
        wrapper.appendChild(container);
        divWrapper.appendChild(wrapper);

        wrapper.addEventListener('keydown', (e) => {
          if (e.key === 'Enter' || e.keyCode === 13) {
            e.preventDefault();
            console.log('click enter');
            if (container.classList.contains('disabled')) return;
            document.querySelectorAll('.date-item').forEach((b) => b.classList.remove('active'));
            container.classList.add('active');

            dwdsDeliveryDate.value = dateStr;

            renderTimeSlots(methodId, dateStr, slots[dateStr]);
            dwdsDeliveryTimeSlot.value = '';
            checkSubmitButtonState();
          }
        });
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
      checkSubmitButtonState();
    }

    popup.querySelector('#dwds-time-slots').innerHTML = '';
    document.dispatchEvent(new Event('dwds:dateSelector:render'));
  }

  function renderTimeSlots(methodId, dateStr, slotsObj) {
    const container = popup.querySelector('#dwds-time-slots');
    // const slots = deliveryData[branchId].methods[methodId].slots[dateStr] || [];
    let slots = Object.values(slotsObj);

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
        // btn.textContent = `${slot.time_from} – ${slot.time_to} (мест: ${slot.capacity})`;
        const disabled = slot.capacity > 0 ? '' : 'disabled';

        if (slot.capacity === 0) {
          return;
        }

        btn.textContent = `${slot.time_from} – ${slot.time_to}`;
        btn.className = `timeslot-button ${disabled}`;
        btn.setAttribute('role', 'radio');
        // btn.style.cssText = 'margin:5px;padding:5px 10px;border-radius:5px;';
        btn.value = `${slot.time_from}–${slot.time_to}`;

        btn.addEventListener('click', (e) => {
          e.preventDefault();
          if (btn.classList.contains('disabled')) return;
          document.querySelectorAll('.date-button button').forEach((b) => b.classList.remove('active'));
          btn.classList.add('active');
          dwdsDeliveryTimeSlot.value = btn.value;
          checkSubmitButtonState();
        });

        const wrapper = document.createElement('div');
        wrapper.className = 'date-button';
        wrapper.setAttribute('role', 'radio');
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

  function closePopupWindow() {
    popup.style.display = 'none';
    dwdsDeliveryMethod.value = '';
    dwdsDeliveryDate.value = '';
    dwdsDeliveryTimeSlot.value = '';
    autocompleteList.classList.add('hidden-content');
    autocompleteList.innerHTML = '';
  }

  closePopupButton.addEventListener('click', function (e) {
    e.preventDefault();
    closePopupWindow();
  });

  popup.addEventListener('click', function (e) {
    const isClickInside = e.target.closest('.dwds-popup-container');
    if (isClickInside) return;
    e.preventDefault();
    closePopupWindow();
  });

  popupContainer.addEventListener('click', function (e) {
    const isClickInside = e.target.closest('#dwds-city-search');
    if (isClickInside) return;
    autocompleteList.classList.add('hidden-content');
  });

  submitTimeslotBtn.addEventListener('click', function (e) {
    e.preventDefault();
    messageContainer.innerHTML = '';
    let productId;
    let productQnt;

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
      if (orderAgainInit == 0) {
        if (isSingleProduct == 1) {
          // this is single product page
          const wooAddToCartBtn = document.querySelector('form.cart .single_add_to_cart_button');
          const wooProductQnt = document.querySelector('form.cart input.qty');
          productId = wooAddToCartBtn.value;
          productQnt = wooProductQnt.value;
        } else {
          productId = globalProductId;
          productQnt = 1;
        }

        // if (productId == 0) {
        //   logStyled('DWDS PLUGIN ADD TO CART ERROR: productId = 0', 'error');
        //   return;
        // }
      }
      // const data = {
      //     action: 'woocommerce_ajax_add_to_cart',
      //     product_id: productId,
      //     quantity: productQnt,
      //     dwds_delivery_method: dwdsDeliveryMethod.value,
      //     dwds_delivery_date: dwdsDeliveryDate.value,
      //     dwds_delivery_timeslot: dwdsDeliveryTimeSlot.value,
      // };

      const data = {
        action: 'dwds_add_to_cart_with_delivery',
        product_id: productId,
        quantity: productQnt,
        order_again: orderAgainInit,
        order_again_id: orderAgainId,
        dwds_delivery_method: dwdsDeliveryMethod.value,
        dwds_delivery_date: dwdsDeliveryDate.value,
        dwds_delivery_timeslot: dwdsDeliveryTimeSlot.value,
        dwds_city_selector: citySearchInput.value,
      };

      addToCartHandler(data);
    }
  });

  function checkSubmitButtonState() {
    if (!dwdsDeliveryMethod.value || !dwdsDeliveryDate.value || !dwdsDeliveryTimeSlot.value) {
      submitTimeslotBtn.setAttribute('disabled', 'disabled');
    } else {
      submitTimeslotBtn.removeAttribute('disabled', 'disabled');
    }
  }

  function addToCartHandler(data) {
    const formData = new FormData();
    formData.append('action', data.action);
    formData.append('product_id', data.product_id);

    formData.append('quantity', data.quantity);
    formData.append('dwds_delivery_method', data.dwds_delivery_method);
    formData.append('dwds_delivery_date', data.dwds_delivery_date);
    formData.append('dwds_delivery_timeslot', data.dwds_delivery_timeslot);
    if (orderAgainInit > 0) {
      formData.append('order_again', data.order_again);
      formData.append('order_again_id', data.order_again_id);
    }
    // formData.append('dwds_delivery_city', data.dwds_city_selector);
    formData.append('dwds_delivery_city', JSON.stringify(cityChoosenObj));

    // fetch(wc_add_to_cart_params.ajax_url, {
    //     method: 'POST',
    //     credentials: 'same-origin',
    //     body: formData,
    // })
    //     .then((response) => response.json())
    //     .then((data) => {
    //         // console.log('WooCommerce:', data);
    //         messageContainer.innerHTML = '<p>Product added</p>';
    //     })
    //     .catch((error) => {
    //         console.error('Error: ', error);
    //     });

    fetch(dwdsDeliveryData.ajax_url, {
      method: 'POST',
      body: formData,
    })
      .then((res) => res.json())
      .then((data) => {
        if (data.data.redirect_to) {
          window.location.href = data.data.redirect_to;
        } else if (data.success) {
          logStyled('DWDS PLUGIN PRODUCT ADDED TO CART');
          closePopupWindow();
          dwdsStartReserveTimer();
          dwdsDeliverySettings.timeslot_choosen = true;
          window.location.reload();
        } else {
          messageContainer.innerHTML = `<p style="color:red">${data.data.message}</p>`;
          logStyled('DWDS PLUGIN ADD TO CART ERROR: ' + data.data.message, 'error');
        }
      });
  }

  function showPredictions(predictions) {
    let html = '';

    predictions.forEach(function (prediction) {
      var cityOnly = prediction.description.split(',')[0];
      html += '<li tabindex="0" role="option" data-placeid="' + prediction.place_id + '" aria-label="' + cityOnly + '">' + cityOnly + '</li>';
    });

    if (predictions.length > 0) {
      html += '<img class="powered-by-google-img" src="' + googleImage + '" alt="Powered by Google">';
    }

    if (predictions.length === 0) {
      autocompleteList.style.display = 'none';
      return;
    }

    autocompleteList.innerHTML = html;
    autocompleteList.setAttribute('role', 'listbox');
    autocompleteList.style.display = 'block';
  }

  function sendAjaxCheckCity(li) {
    var cityName = li.text();
    var placeId = li.data('placeid');

    $(citySearchInput).val(cityName);

    var cityData = {
      action: 'show_choosed_city_popup_price',
      cityname: cityName,
    };

    $.ajax({
      url: admin_ajax,
      type: 'POST',
      data: cityData,
      beforeSend: function () {
        $('#searchTextResult').html('');
        $('#searchTextSubresult').html('');
      },
      success: function (result) {
        // if (result == 'shippings missing') {
        //     $('#searchTextResult').html('<div class="missing-shippings-wrapper">' + '<h3>מצטערים אנו לא מגיעים לעיר שלך: (</h3>' + '<span>לבירורים נוספים 03 - 7889999</span>' + '</div>');
        // } else {
        //     $('#searchTextResult').fadeIn().html(result);
        // }
        $('#dwds-city-selector-answer').html('');
        if (result.exists) {
          cityChoosenObj.id = result.id;
          cityChoosenObj.title = result.title;
          cityChoosenObj.price = result.price;

          renderDates(1);

          saveCityToCookie(cityChoosenObj);
        } else {
          cityChoosenObj.id = result.id;
          // cityChoosenObj.title = cityName;
          cityChoosenObj.title = '';
          cityChoosenObj.price = result.price;
          // document.cookie = 'cityChoosen=; path=/; max-age=0';
          saveCityToCookie(cityChoosenObj);
          $('#dwds-city-selector-answer').html(result.text);
          $('#dwds-date-selector, #dwds-time-slots').html('');
        }
      },
    });

    $(autocompleteList).addClass('hidden-content');
  }

  function saveCityToCookie(cityObj) {
    const jsonStr = JSON.stringify(cityObj);
    document.cookie = `cityChoosen=${encodeURIComponent(jsonStr)}; path=/; max-age=${60 * 60 * 24 * 7}`; // 7 days
  }

  function getCityFromCookie() {
    const cookies = document.cookie.split(';');
    for (let cookie of cookies) {
      const [name, value] = cookie.trim().split('=');
      if (name === 'cityChoosen') {
        try {
          return JSON.parse(decodeURIComponent(value));
        } catch (e) {
          logStyled('DWDS PLUGIN ERROR COOCKIE READING: ' + e, 'error');
          return {};
        }
      }
    }
    return {};
  }

  function focusCitySearchWhenReady() {
    const tryFocus = () => {
      const input = document.getElementById('dwds-city-search');
      if (input && input.offsetParent !== null) {
        input.focus();
        return true;
      }
      return false;
    };

    if (!tryFocus()) {
      const interval = setInterval(() => {
        if (tryFocus()) {
          clearInterval(interval);
        }
      }, 1000);
    }
  }
});
