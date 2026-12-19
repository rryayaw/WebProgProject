// Long review bodies are clamped to a few lines (CSS). When a body really
// overflows, add a "Read more" toggle; short ones stay as they are.
export function initClamps() {
    document.querySelectorAll('[data-clamp]').forEach((body) => {
        if (body.scrollHeight <= body.clientHeight + 2) {
            body.classList.add('is-short');
            return;
        }

        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'gt-clamp-toggle';
        button.textContent = 'Read more';
        button.setAttribute('aria-expanded', 'false');
        button.addEventListener('click', () => {
            const open = body.classList.toggle('is-open');
            button.textContent = open ? 'Show less' : 'Read more';
            button.setAttribute('aria-expanded', String(open));
        });
        body.after(button);
    });
}
