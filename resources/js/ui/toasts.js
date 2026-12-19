// Flash toasts: close button, and auto-dismiss after a while unless the
// pointer or keyboard focus is on the toast.
const DELAY = 6000;

export function initToasts() {
    document.querySelectorAll('[data-toast]').forEach((toast) => {
        let timer;

        const dismiss = () => {
            clearTimeout(timer);
            toast.classList.add('is-leaving');
            toast.addEventListener('animationend', () => toast.remove(), { once: true });
            // Reduced motion: the animation is ~0ms, but make sure it goes.
            setTimeout(() => toast.remove(), 400);
        };
        const start = () => {
            clearTimeout(timer);
            timer = setTimeout(dismiss, DELAY);
        };
        const pause = () => clearTimeout(timer);

        toast.querySelector('[data-toast-close]')?.addEventListener('click', dismiss);
        toast.addEventListener('mouseenter', pause);
        toast.addEventListener('mouseleave', start);
        toast.addEventListener('focusin', pause);
        toast.addEventListener('focusout', start);
        start();
    });
}
