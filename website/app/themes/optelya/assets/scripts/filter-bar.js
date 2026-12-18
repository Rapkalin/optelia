// Filters of the list of studies (components/filter-bar.php): each choice
// fetches the filtered list and swaps its results and its count, the focus
// kept in the field (no change of context, RGAA 7.5). The address follows, so
// the list can be shared. Without this script the form is sent as is.
const SEARCH_DELAY = 400;

export function initFilterBar() {
    const form = document.querySelector('[data-filter-bar]');

    if (!form) {
        return;
    }

    let request = null;
    let timer = 0;

    const update = async () => {
        const url = new URL(form.action);
        new FormData(form).forEach((value, name) => {
            if (String(value).trim() !== '') {
                url.searchParams.set(name, String(value).trim());
            }
        });

        request?.abort();
        request = new AbortController();

        try {
            const response = await fetch(url, { signal: request.signal, headers: { Accept: 'text/html' } });
            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            document.querySelector('[data-filter-results]').replaceWith(page.querySelector('[data-filter-results]'));
            // Only the text of the count changes: a live region swapped whole is not read out.
            form.querySelector('[data-filter-count]').textContent = page.querySelector('[data-filter-count]').textContent;
            form.querySelector('[data-filter-reset]').replaceWith(page.querySelector('[data-filter-reset]'));
            window.history.replaceState(null, '', url);
        } catch (error) {
            if (error.name !== 'AbortError') {
                form.submit();
            }
        }
    };

    form.addEventListener('change', (event) => {
        if (event.target.matches('select')) {
            update();
        }
    });
    form.addEventListener('input', (event) => {
        if (event.target.matches('input[type="search"]')) {
            window.clearTimeout(timer);
            timer = window.setTimeout(update, SEARCH_DELAY);
        }
    });
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        window.clearTimeout(timer);
        update();
    });
}
