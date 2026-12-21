// Press "/" anywhere (outside a text field) to jump to the game search.
export function initSearchShortcut() {
    document.addEventListener('keydown', (event) => {
        if (event.key !== '/' || event.metaKey || event.ctrlKey || event.altKey) return;

        const target = event.target;
        if (target.closest('input, textarea, select, [contenteditable="true"]')) return;

        // Prefer the catalog search, then the visible header field.
        const field = [...document.querySelectorAll('[data-search-primary], [data-search-shortcut]')]
            .find((el) => el.offsetParent !== null);
        if (!field) return;

        event.preventDefault();
        field.focus();
        field.select();
    });
}
