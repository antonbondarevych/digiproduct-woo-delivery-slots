document.addEventListener('DOMContentLoaded', function () {
    const calendarElem = document.getElementById('calendar');
    const hiddenInput = document.getElementById('holiday-dates');
    const displaySpan = document.getElementById('selected-dates');
    const accordion = document.getElementById('accordion-collapse');

    // json settings
    let jsonCalendar = dwdsHolidaysCalendar.calendar;
    const holidaysData = dwdsHolidaysCalendar.holidays_data;
    const jsonBranches = dwdsHolidaysCalendar.branches;

    // init calendar
    const datepicker = new Datepicker(calendarElem, {
        maxNumberOfDates: 0,
        // autohide: false,
        // inline: true,
        // multidate: true,
        format: 'yyyy-mm-dd',
        // rangePicker: true,
        // language: 'ru',
    });

    datepicker.setDate(jsonCalendar);

    calendarElem.addEventListener('changeDate', function (e) {
        let date = datepicker.getDate('yyyy-mm-dd');
        jsonCalendar = date;

        updateAccordionTabs();
    });

    // init
    updateAccordionTabs();
    attachAccordionHandlers();

    // const accordionButtons = document.querySelectorAll('[data-accordion-target]');

    // accordionButtons.forEach((button) => {
    //     button.addEventListener('click', function () {
    //         const targetSelector = button.getAttribute('data-accordion-target');
    //         const content = document.querySelector(targetSelector);
    //         const isExpanded = button.getAttribute('aria-expanded') === 'true';

    //         // Закрываем все панели, если нужен режим "только один открыт"
    //         accordionButtons.forEach((btn) => {
    //             const target = document.querySelector(btn.getAttribute('data-accordion-target'));
    //             btn.setAttribute('aria-expanded', 'false');
    //             target.classList.add('hidden');
    //             target.previousElementSibling.querySelector('[data-accordion-icon]')?.classList.remove('rotate-180');
    //         });

    //         // Если текущая панель была закрыта — открываем
    //         if (!isExpanded) {
    //             button.setAttribute('aria-expanded', 'true');
    //             content.classList.remove('hidden');
    //             button.querySelector('[data-accordion-icon]')?.classList.add('rotate-180');
    //         }
    //     });
    // });

    function addAccordionTab(date, contentHtml, index) {
        const tabIndex = index || document.querySelectorAll('[data-accordion-target]').length + 1;

        const headingId = `accordion-collapse-heading-${tabIndex}`;
        const bodyId = `accordion-collapse-body-${tabIndex}`;

        // Создаем заголовок
        const h2 = document.createElement('h2');
        h2.id = headingId;
        h2.dataset.date = date;

        if (!jsonBranches) return;

        const button = document.createElement('button');
        button.type = 'button';
        button.className =
            'flex items-center justify-between w-full p-5 font-medium rtl:text-right text-gray-500 border border-b-0 border-gray-200   dark:border-gray-700 dark:text-gray-400 hover:bg-blue-100 dark:hover:bg-gray-800 gap-3' +
            (tabIndex === 'accordion-collapse-body-1' ? ' rounded-t-xl' : '');
        button.setAttribute('data-accordion-target', `#${bodyId}`);
        button.setAttribute('aria-expanded', 'false');
        button.setAttribute('aria-controls', bodyId);

        button.innerHTML = `
            <span>${date}</span>
            <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5" />
        </svg>
        `;
        h2.appendChild(button);

        // Создаем тело
        const body = document.createElement('div');
        body.id = bodyId;
        body.className = 'hidden accordion-collapse-body';
        body.setAttribute('aria-labelledby', headingId);
        body.setAttribute('data-date', date);

        const bodyInner = document.createElement('div');
        bodyInner.className = 'p-5 border border-b-0 border-gray-200 dark:border-gray-700 dark:bg-gray-900';
        // bodyInner.innerHTML = contentHtml;

        let tabContainer;

        let dayOff;
        if (holidaysData[date]?.day_off !== undefined) {
            dayOff = ' checked="checked"';
        }

        tabContainer = '<div class="mb-4 border-b border-gray-200 dark:border-gray-700">';
        tabContainer = `<div class="flex items-center gap-4 mb-4 pb-[20px]">
        <div class="label-content">
            <strong>
                <label class="block mb-2 text-sm text-slate-600 min-w-[300px]" for="${date}[day_off]">
                    Non-working day
                </label>
            </strong>
            <p>All branches are closed</p>
        </div>
        <label class="flex items-center cursor-pointer relative">
            <input type="checkbox" ${dayOff} class="peer h-5 w-5 cursor-pointer transition-all appearance-none rounded shadow hover:shadow-md border border-slate-300 checked:bg-blue-600 checked:border-blue-600" name="holidays_calendar[${date}][day_off]" id="${date}[day_off]" value="1">
        
            <span class="absolute text-white opacity-0 peer-checked:opacity-100 top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" stroke="currentColor" stroke-width="1">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                </svg>
            </span>
        </label>

    </div>`;
        tabContainer += '<ul class="flex flex-wrap -mb-px text-sm font-medium text-center" data-tabs-toggle="#default-tab-content" role="tablist">';
        jsonBranches.forEach((branch, el) => {
            tabContainer += `<li class="me-2" role="presentation">
                            <button class="inline-block tab-button p-4 border-b-2 rounded-t-lg' 
                            ${el === 0 ? ' border-l-blue-500 bg-gray-100' : ''}" data-tabs-target="#profile" type="button" role="tab" aria-controls="branch-${branch.id}-${index}" aria-selected="false">${branch.name}</button>
                        </li>`;
        });
        tabContainer += '</ul>';
        tabContainer += '<div class="default-tab-content">';
        jsonBranches.forEach((branch, el) => {
            let rowsData;
            let timeSlotHtml = '';
            if (holidaysData[date] !== undefined && holidaysData[date][branch.id] !== undefined) {
                rowsData = holidaysData[date][branch.id];

                rowsData.forEach((row, rowId) => {
                    timeSlotHtml = getTimeSlotHtml(date, branch.id, rowId, row.start_time, row.end_time, row.capacity);
                });
            }

            // ${branch.id}-${index}
            tabContainer += `
            <div class="p-4 rounded-lg bg-gray-50 dark:bg-gray-800 tab-content ${el !== 0 ? ' hidden' : ''}" id="branch-${branch.id}-${index}" role="tabpanel" aria-labelledby="profile-tab" data-branchId="${branch.id}">
                <div class="text-sm text-gray-500 dark:text-gray-400">
                    <div class="timeslots-wrapper">${timeSlotHtml}</div>
                    <button type="button" class="add-slot mt-2 text-sm text-blue-600 hover:underline" >+ Add timeslot</button>
                </div>
            </div>`;
        });
        tabContainer += '</div>'; // div.#default-tab-content
        tabContainer += '</div>';

        bodyInner.innerHTML = tabContainer;

        // bodyInner.innerHTML = `
        //      <div class="mb-4 border-b border-gray-200 dark:border-gray-700">
        //     <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="default-tab" data-tabs-toggle="#default-tab-content" role="tablist">
        //         <li class="me-2" role="presentation">
        //             <button class="inline-block tab-button p-4 border-b-2 rounded-t-lg" id="profile-tab" data-tabs-target="#profile" type="button" role="tab" aria-controls="profile-${index}" aria-selected="false">Profile</button>
        //         </li>
        //         <li class="me-2" role="presentation">
        //             <button class="inline-block tab-button p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="dashboard-tab" data-tabs-target="#dashboard" type="button" role="tab" aria-controls="dashboard-${index}" aria-selected="false">Dashboard</button>
        //         </li>
        //         <li class="me-2" role="presentation">
        //             <button class="inline-block tab-button p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="settings-tab" data-tabs-target="#settings" type="button" role="tab" aria-controls="settings-${index}" aria-selected="false">Settings</button>
        //         </li>
        //         <li role="presentation">
        //             <button class="inline-block tab-button p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="contacts-tab" data-tabs-target="#contacts" type="button" role="tab" aria-controls="contacts-${index}" aria-selected="false">Contacts</button>
        //         </li>
        //     </ul>
        // </>
        // <div id="default-tab-content">
        //     <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800 tab-content" id="profile-${index}" role="tabpanel" aria-labelledby="profile-tab">
        //         <p class="text-sm text-gray-500 dark:text-gray-400">This is some placeholder content the <strong class="font-medium text-gray-800 dark:text-white">Profile tab's associated content</strong>. Clicking another tab will toggle the visibility of this one for the next. The tab JavaScript swaps classes to control the content visibility and styling.</p>
        //     </div>
        //     <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800 tab-content" id="dashboard-${index}" role="tabpanel" aria-labelledby="dashboard-tab">
        //         <p class="text-sm text-gray-500 dark:text-gray-400">This is some placeholder content the <strong class="font-medium text-gray-800 dark:text-white">Dashboard tab's associated content</strong>. Clicking another tab will toggle the visibility of this one for the next. The tab JavaScript swaps classes to control the content visibility and styling.</p>
        //     </div>
        //     <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800 tab-content" id="settings-${index}" role="tabpanel" aria-labelledby="settings-tab">
        //         <p class="text-sm text-gray-500 dark:text-gray-400">This is some placeholder content the <strong class="font-medium text-gray-800 dark:text-white">Settings tab's associated content</strong>. Clicking another tab will toggle the visibility of this one for the next. The tab JavaScript swaps classes to control the content visibility and styling.</p>
        //     </div>
        //     <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800 tab-content" id="contacts-${index}" role="tabpanel" aria-labelledby="contacts-tab">
        //         <p class="text-sm text-gray-500 dark:text-gray-400">This is some placeholder content the <strong class="font-medium text-gray-800 dark:text-white">Contacts tab's associated content</strong>. Clicking another tab will toggle the visibility of this one for the next. The tab JavaScript swaps classes to control the content visibility and styling.</p>
        //     </div>
        // </div>
        // `;

        body.appendChild(bodyInner);

        // Добавляем элементы в аккордеон
        accordion.appendChild(h2);
        accordion.appendChild(body);

        // Повторно инициализируем обработчики кликов (если не использовалась делегация)
        attachAccordionHandlers();
    }

    function attachAccordionHandlers() {
        const buttons = document.querySelectorAll('[data-accordion-target]');

        buttons.forEach((button) => {
            // Сначала удалим старый обработчик, если уже есть (предотвращает дублирование)
            button.removeEventListener('click', accordionClickHandler);

            // Добавим новый
            button.addEventListener('click', accordionClickHandler);
        });

        // const tabButtons = document.querySelectorAll('.tab-button');
        // const tabContents = document.querySelectorAll('.tab-content');

        // function clearActive() {
        //     tabButtons.forEach((btn) => {
        //         btn.classList.remove('border-l-blue-500', 'bg-gray-100');
        //         btn.classList.add('border-transparent');
        //     });
        //     tabContents.forEach((c) => c.classList.add('hidden'));
        // }

        // tabButtons.forEach((btn) => {
        //     btn.addEventListener('click', (e) => {
        //         console.log(1233123);
        //         e.preventDefault();
        //         clearActive();
        //         btn.classList.add('border-l-blue-500', 'bg-gray-100');
        //         document.getElementById(btn.getAttribute('aria-controls')).classList.remove('hidden');
        //     });
        // });
    }
    function clearTabActive() {
        const tabButtons = document.querySelectorAll('.tab-button');
        const tabContents = document.querySelectorAll('.tab-content');
        tabButtons.forEach((btn) => {
            btn.classList.remove('border-l-blue-500', 'bg-gray-100');
            btn.classList.add('border-transparent');
        });
        tabContents.forEach((c) => c.classList.add('hidden'));
    }

    accordion.addEventListener('click', (e) => {
        if (e.target.matches('.tab-button')) {
            e.preventDefault();
            clearTabActive();
            e.target.classList.add('border-l-blue-500', 'bg-gray-100');
            document.getElementById(e.target.getAttribute('aria-controls')).classList.remove('hidden');
        }
    });

    accordion.addEventListener('click', (e) => {
        if (e.target.matches('button.add-slot')) {
            e.preventDefault();
            // find date
            const accordionCollapseBody = e.target.closest('.accordion-collapse-body');
            const date = accordionCollapseBody.dataset.date;

            // find branch id
            const tabContentBody = e.target.closest('.tab-content');
            const branchId = tabContentBody.dataset.branchid;

            // find timeslot row
            const tabContent = e.target.closest('.default-tab-content');

            const rows = tabContent.querySelectorAll('.timeslot-row');
            const lastRow = rows[rows.length - 1];

            let rowId;

            if (lastRow) {
                rowId = parseInt(lastRow.dataset.rowid) + 1;
            } else {
                rowId = 0;
            }

            const timeSlotHtml = getTimeSlotHtml(date, branchId, rowId);
            // e.target.parentElement.getElementsByClassName('timeslots-wrapper').insertAdjacentHTML('beforeend', timeSlotHtml);
            const wrapper = e.target.parentElement.querySelector('.timeslots-wrapper');
            wrapper.insertAdjacentHTML('beforeend', timeSlotHtml);
        }
    });

    function accordionClickHandler(event) {
        const button = event.currentTarget;
        const targetSelector = button.getAttribute('data-accordion-target');
        const content = document.querySelector(targetSelector);
        const isExpanded = button.getAttribute('aria-expanded') === 'true';

        // close all sections
        document.querySelectorAll('[data-accordion-target]').forEach((btn, el) => {
            const tgt = document.querySelector(btn.getAttribute('data-accordion-target'));
            btn.setAttribute('aria-expanded', 'false');
            tgt.classList.add('hidden');
            btn.querySelector('[data-accordion-icon]')?.classList.add('rotate-180');
            btn.className =
                'flex items-center justify-between w-full p-5 font-medium rtl:text-right text-gray-500 border border-b-0 border-gray-200   dark:border-gray-700 dark:text-gray-400 hover:bg-blue-100 dark:hover:bg-gray-800 gap-3' +
                (el === 0 ? ' rounded-t-xl' : '');
        });

        // open current
        if (!isExpanded) {
            button.setAttribute('aria-expanded', 'true');
            content.classList.remove('hidden');
            button.querySelector('[data-accordion-icon]')?.classList.remove('rotate-180');
            button.className =
                'flex items-center justify-between w-full p-5 font-medium rtl:text-right border border-b-0 border-gray-200  dark:border-gray-700 hover:bg-blue-100 dark:hover:bg-gray-800 gap-3 bg-blue-100 dark:bg-gray-800 text-blue-600 dark:text-white' +
                (button.dataset.accordionTarget === '#accordion-collapse-body-accordion-collapse-body-1' ? ' rounded-t-xl' : '');

            const contentButtons = content.querySelectorAll('button.tab-button[type="button"]');
            // contentButtons.classList.remove('border-l-blue-500', 'bg-gray-100');
            contentButtons.forEach((el, index) => {
                el.classList.remove('border-l-blue-500', 'bg-gray-100');
            });
            const contentButton = content.querySelector('button.tab-button[type="button"]');
            const contentContainers = content.querySelectorAll('.default-tab-content > div');
            contentContainers.forEach((el, index) => {
                el.classList.add('hidden');
            });

            const contentContainer = content.querySelector('.default-tab-content > div:first-child');
            contentContainer.classList.remove('hidden');

            if (contentButton) {
                contentButton.classList.add('border-l-blue-500', 'bg-gray-100');
            }
        }
    }

    function updateAccordionTabs() {
        if (!jsonCalendar) return;

        jsonCalendar.forEach((dateStr, index) => {
            const tabId = `accordion-collapse-body-${index + 1}`;
            const headingId = `accordion-collapse-heading-${index + 1}`;
            const isFirst = index === 0;

            const exists = accordion.querySelector('h2[data-date="' + dateStr + '"]') !== null;

            if (exists) return;

            addAccordionTab(dateStr, 'test' + index, tabId);
        });

        const tabs = accordion.querySelectorAll('h2');

        tabs.forEach((el, index) => {
            const dateId = el.dataset.date;
            if (!jsonCalendar.includes(dateId)) {
                removeAccordionTabByDate(dateId);
            }
        });
    }

    function getTimeSlotHtml(date, branchId, rowId, start_time = '', end_time = '', capacity = '') {
        return `<div class="text-sm text-gray-500 dark:text-gray-400 timeslot-row" data-rowid="${rowId}">
            <div class="flex items-center space-x-3 mb-2">
                <input type="time" name="holidays_calendar[${date}][${branchId}][${rowId}][start_time]" value="${start_time}" class="border rounded px-2 py-1 text-sm" />
                <span>-</span>
                <input type="time" name="holidays_calendar[${date}][${branchId}][${rowId}][end_time]" value="${end_time}" class="border rounded px-2 py-1 text-sm" />
                <input type="number" name="holidays_calendar[${date}][${branchId}][${rowId}][capacity]" value="${capacity}" class="border rounded px-2 py-1 w-20 text-sm" placeholder="Capacity" />
                <button type="button" class="text-red-500 hover:text-red-700" onclick="this.parentElement.remove()">
                    Del
                </button>
            </div>
        </div>`;
    }

    function removeAccordionTabByDate(dateStr) {
        const heading = document.querySelector(`h2[data-date="${dateStr}"]`);
        if (heading) {
            // Получаем ID тела по data-accordion-target у кнопки
            const button = heading.querySelector('[data-accordion-target]');
            const targetSelector = button?.getAttribute('data-accordion-target');
            const content = targetSelector ? document.querySelector(targetSelector) : null;

            // Удаляем оба элемента
            heading.remove();
            content?.remove();
        }
    }
});
