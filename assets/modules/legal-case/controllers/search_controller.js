import { Controller } from '@hotwired/stimulus';

/**
 * Search page: updates the indicators and the results
 * without reloading. Without JavaScript, the form still works
 */
export default class extends Controller {
    static targets = [
        'form',
        'indicators',
        'results',
        'state',
        'loading',
        'error',
        'status',
    ];

    submit(event) {
        event.preventDefault();
        this.search();
    }

    sort() {
        this.search();
    }

    /**
     * Cleans the filters and keeps the sort
     */
    clear() {
        this.fill(new URLSearchParams());
        this.search();
    }

    retry() {
        this.load();
    }

    /**
     * "Back" and "Forward" buttons of the browser
     */
    navigate() {
        this.fill(new URLSearchParams(window.location.search));
        this.load();
    }

    /**
     * Puts the filters in the URL, so the search can be
     * shared, and loads it
     */
    search() {
        const url = new URL(window.location.pathname, window.location);
        const sort = new URLSearchParams(window.location.search)
            .get('ordenar');

        // An empty result has no sort select: keeps the last one
        if (sort) {
            url.searchParams.set('ordenar', sort);
        }

        for (const [name, value] of new FormData(this.formTarget)) {
            if (value.trim() !== '') {
                url.searchParams.set(name, value.trim());
            }
        }

        window.history.pushState(null, '', url);
        this.load();
    }

    /**
     * Fetches the page of the current URL and takes only
     * the indicators and the results from it
     */
    async load() {
        // Another search may still be loading
        this.request?.abort();

        const request = new AbortController();
        this.request = request;

        const focused = document.activeElement.id;

        this.statusTarget.textContent = '';
        this.showState(this.loadingTarget);

        try {
            const response = await fetch(window.location.href, {
                signal: request.signal,
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const page = new DOMParser().parseFromString(
                await response.text(),
                'text/html'
            );

            this.update(page, focused);
        } catch (error) {
            if (!request.signal.aborted) {
                this.showState(this.errorTarget);
            }
        }
    }

    update(page, focused) {
        for (const target of [
            this.indicatorsTarget,
            this.resultsTarget,
        ]) {
            const name = target.dataset.searchTarget;

            target.innerHTML = page.querySelector(
                `[data-search-target="${name}"]`
            ).innerHTML;
        }

        this.stateTarget.replaceChildren();
        this.resultsTarget.hidden = false;

        // Read aloud by screen readers
        this.statusTarget.textContent = this.resultsTarget
            .querySelector('.result-list-total, .state-message-title')
            .textContent;

        this.restoreFocus(focused);
    }

    /**
     * The focused element may be gone: goes to the new one
     * with the same id, or to the results
     */
    restoreFocus(id) {
        if (document.activeElement !== document.body) {
            return;
        }

        const element = id && document.getElementById(id);

        (element || this.resultsTarget).focus({
            preventScroll: true,
        });
    }

    /**
     * Shows "loading" or "error" in place of the results
     */
    showState(template) {
        this.resultsTarget.hidden = true;
        this.stateTarget.replaceChildren(
            template.content.cloneNode(true)
        );
    }

    fill(params) {
        for (const name of ['numero', 'parte', 'situacao']) {
            this.formTarget.elements[name].value =
                params.get(name) ?? '';
        }
    }

    disconnect() {
        this.request?.abort();
    }
}
