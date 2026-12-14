// Rows that scroll (components/scroller.php): shows the arrows, each moving
// the row by almost its width. Without this script the row still scrolls by
// swipe, trackpad or keyboard, and no arrow is shown.
// data-drag: the mouse drags the row. data-autoplay: the row scrolls by
// itself, in a loop, never for reduced motion (see autoplay()).
const SPEED = 40; // px per second
const HOLD_AFTER_USE = 3000; // ms without moving after the visitor scrolled

export function initScrollers() {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    document.querySelectorAll('[data-scroller]').forEach((scroller) => {
        const track = scroller.querySelector('.scroller__track');

        scroller.querySelector('.scroller__nav').hidden = false;
        scroller.querySelectorAll('[data-dir]').forEach((button) => {
            button.addEventListener('click', () => {
                track.scrollBy({ left: Number(button.dataset.dir) * track.clientWidth * 0.9, behavior: reduceMotion ? 'auto' : 'smooth' });
            });
        });

        if ('drag' in scroller.dataset) {
            drag(track);
        }

        if ('autoplay' in scroller.dataset && !reduceMotion) {
            autoplay(scroller, track);
        }
    });
}

// Touch already swipes: only the mouse needs it.
function drag(track) {
    let start = null;
    const end = () => {
        start = null;
        track.classList.remove('is-dragging');
    };

    track.addEventListener('pointerdown', (event) => {
        if (event.pointerType !== 'mouse' || event.button !== 0) {
            return;
        }

        start = { x: event.clientX, left: track.scrollLeft };
        track.setPointerCapture(event.pointerId);
        track.classList.add('is-dragging');
    });
    track.addEventListener('pointermove', (event) => {
        if (start) {
            track.scrollLeft = start.left - (event.clientX - start.x);
        }
    });
    track.addEventListener('pointerup', end);
    track.addEventListener('pointercancel', end);
}

// A loop: the items are followed by a copy hidden from screen readers, and the
// row jumps back by one set when it reaches the copy. It stops while hovered,
// focused, dragged, for a moment after the visitor scrolls, and for good with
// the pause button (RGAA 13.8).
function autoplay(scroller, track) {
    if (track.scrollWidth <= track.clientWidth) {
        return;
    }

    const items = [...track.children];
    items.forEach((item) => {
        const copy = item.cloneNode(true);
        copy.setAttribute('aria-hidden', 'true');
        copy.setAttribute('inert', '');
        track.append(copy);
    });

    const loop = track.children[items.length].offsetLeft - items[0].offsetLeft;
    const pause = scroller.querySelector('[data-pause]');
    const state = { paused: false, hovered: false, focused: false, holdUntil: 0 };
    let position = track.scrollLeft;
    let last = performance.now();

    const hold = () => {
        state.holdUntil = performance.now() + HOLD_AFTER_USE;
    };

    const labels = { stop: pause.getAttribute('aria-label'), play: pause.dataset.play };

    pause.hidden = false;
    pause.addEventListener('click', () => {
        state.paused = !state.paused;
        pause.setAttribute('aria-pressed', String(state.paused));
        pause.setAttribute('aria-label', state.paused ? labels.play : labels.stop);
        pause.firstElementChild.textContent = state.paused ? '▶︎' : '❚❚';
    });

    scroller.addEventListener('mouseenter', () => { state.hovered = true; });
    scroller.addEventListener('mouseleave', () => { state.hovered = false; });
    scroller.addEventListener('focusin', () => { state.focused = true; });
    scroller.addEventListener('focusout', () => { state.focused = false; });
    ['wheel', 'touchstart', 'pointerdown', 'keydown'].forEach((type) => track.addEventListener(type, hold, { passive: true }));
    scroller.querySelectorAll('[data-dir]').forEach((button) => button.addEventListener('click', hold));

    const step = (now) => {
        const elapsed = Math.min(now - last, 100);
        last = now;

        // The visitor moved the row: go on from where they left it.
        if (Math.abs(track.scrollLeft - position) > 2) {
            position = track.scrollLeft;
        }

        if (!state.paused && !state.hovered && !state.focused && !track.classList.contains('is-dragging') && now > state.holdUntil) {
            position += (SPEED * elapsed) / 1000;

            if (position >= loop) {
                position -= loop;
            }

            track.scrollLeft = position;
        }

        requestAnimationFrame(step);
    };

    requestAnimationFrame(step);
}
