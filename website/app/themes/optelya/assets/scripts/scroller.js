// Rows that scroll (components/scroller.php): shows the arrows, each moving
// the row by almost its width. Without this script the row still scrolls by
// swipe, trackpad or keyboard, and no arrow is shown.
export function initScrollers() {
    document.querySelectorAll('[data-scroller]').forEach((scroller) => {
        const track = scroller.querySelector('.scroller__track');
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        scroller.querySelector('.scroller__nav').hidden = false;
        scroller.querySelectorAll('[data-dir]').forEach((button) => {
            button.addEventListener('click', () => {
                track.scrollBy({ left: Number(button.dataset.dir) * track.clientWidth * 0.9, behavior: reduceMotion ? 'auto' : 'smooth' });
            });
        });
    });
}
