// Submit data-autosubmit forms when a select changes.
export function initAutoSubmit() {
    document.querySelectorAll('form[data-autosubmit]').forEach((form) => {
        form.querySelectorAll('select').forEach((select) => {
            select.addEventListener('change', () => form.requestSubmit());
        });
    });
}
