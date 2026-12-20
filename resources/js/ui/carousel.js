// Rows of games that scroll sideways ([data-carousel]). The arrow buttons
// page through the row and switch off at either end. Without JS the row
// still scrolls by swipe or trackpad, and the arrows stay hidden (CSS).
export function initCarousels() {
    const smooth = () => (window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth');

    document.querySelectorAll('[data-carousel]').forEach((root) => {
        const track = root.querySelector('[data-carousel-track]');
        const prev = root.querySelector('[data-carousel-prev]');
        const next = root.querySelector('[data-carousel-next]');
        if (!track || !prev || !next) return;

        const update = () => {
            const max = track.scrollWidth - track.clientWidth;
            prev.disabled = track.scrollLeft <= 1;
            next.disabled = track.scrollLeft >= max - 1;
            // Everything fits: no arrows needed.
            root.classList.toggle('is-static', max <= 1);
        };

        const page = (direction) => track.scrollBy({ left: direction * track.clientWidth, behavior: smooth() });

        prev.addEventListener('click', () => page(-1));
        next.addEventListener('click', () => page(1));
        track.addEventListener('scroll', update, { passive: true });
        window.addEventListener('resize', update);
        update();
    });
}
