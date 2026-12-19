// Forms marked data-autosubmit submit as soon as a select changes, so the
// "Apply" button (marked data-js-hidden) is only needed without JS.
export function initAutoSubmit() {
    document.querySelectorAll('form[data-autosubmit]').forEach((form) => {
        form.querySelectorAll('select').forEach((select) => {
            select.addEventListener('change', () => form.requestSubmit());
        });
    });
}
