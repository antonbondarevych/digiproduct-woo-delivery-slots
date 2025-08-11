const deliverySettings = window.dwdsDeliverySettings || {};
const isDebugMode = deliverySettings.debug_mode;

window.logStyled = function (message, type) {
    if (isDebugMode == 0) return;

    let style;
    if (type === 'error') {
        style = 'color: white; background: red; font-weight: bold; padding: 2px 6px; border-radius: 4px;';
    } else if (type === 'info') {
        style = 'color: white; background: #3d7adb; font-weight: bold; padding: 2px 6px; border-radius: 4px;';
    } else {
        style = 'color: white; background: green; font-weight: bold; padding: 2px 6px; border-radius: 4px;';
    }
    console.log(`%c${message}`, style);
};
