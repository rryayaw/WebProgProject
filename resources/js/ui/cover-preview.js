// Admin game form: show the chosen cover file before uploading it.
export function initCoverPreview() {
    document.querySelectorAll('[data-cover-input]').forEach((input) => {
        const preview = document.querySelector(input.dataset.coverInput);
        if (!preview) return;

        input.addEventListener('change', () => {
            const file = input.files?.[0];
            if (!file || !file.type.startsWith('image/')) return;

            const url = URL.createObjectURL(file);
            let img = preview.querySelector('img');
            if (!img) {
                preview.replaceChildren();
                img = document.createElement('img');
                img.alt = 'Preview of the new cover';
                preview.append(img);
            }
            img.onload = () => URL.revokeObjectURL(url);
            img.src = url;
            preview.closest('[data-cover-field]')?.classList.add('has-new-cover');
        });
    });
}
