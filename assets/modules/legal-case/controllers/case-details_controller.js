import { Controller } from '@hotwired/stimulus';

/**
 * Details drawer: loads the case of the clicked button
 */
export default class extends Controller {
    static targets = ['content', 'loading', 'error'];

    /**
     * The drawer is opening. Bootstrap tells which
     * button opened it in "relatedTarget"
     */
    open(event) {
        this.url = event.relatedTarget.dataset.caseDetailsUrl;
        this.load();
    }

    /**
     * The clicked button will disappear, so the focus
     * goes to the drawer. Without it, Esc stops working
     */
    retry() {
        this.element.focus();
        this.load();
    }

    async load() {
        // Another case may still be loading
        this.cancel();

        const request = new AbortController();
        this.request = request;

        this.show(this.loadingTarget);

        try {
            const response = await fetch(this.url, {
                signal: request.signal,
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            this.contentTarget.innerHTML = await response.text();
        } catch (error) {
            if (!request.signal.aborted) {
                this.show(this.errorTarget);
            }
        }
    }

    cancel() {
        this.request?.abort();
    }

    disconnect() {
        this.cancel();
    }

    show(template) {
        this.contentTarget.replaceChildren(
            template.content.cloneNode(true)
        );
    }
}
