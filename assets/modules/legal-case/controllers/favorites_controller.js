import { Controller } from '@hotwired/stimulus';
import { favorites } from '../favorites.js';

/**
 * Favorites page: a case leaves the list when its star
 * is turned off, and comes back if it is turned on again
 */
export default class extends Controller {
    static targets = ['list', 'empty'];

    refresh() {
        const saved = favorites();
        const rows = [
            ...this.listTarget.querySelectorAll('.result-item'),
        ];
        const current = rows.findIndex(
            (row) => row.contains(document.activeElement)
        );

        for (const row of rows) {
            row.hidden = !saved.includes(this.star(row)
                .dataset.favoriteNumberValue);
        }

        const visible = rows.filter((row) => !row.hidden);

        this.listTarget.hidden = visible.length === 0;
        this.emptyTarget.hidden = visible.length > 0;

        this.listTarget
            .querySelector('.result-list-total')
            .textContent = visible.length === 1
                ? '1 processo'
                : `${visible.length} processos`;

        if (rows[current]?.hidden) {
            this.focusAfter(rows, current);
        }
    }

    /**
     * The clicked star is gone: goes to the next one, to the
     * last one, or to the button of the empty message
     */
    focusAfter(rows, index) {
        const row = rows.slice(index).find((item) => !item.hidden)
            ?? rows.findLast((item) => !item.hidden);

        const element = row
            ? this.star(row)
            : this.emptyTarget.querySelector('.btn');

        element.focus();
    }

    /**
     * "Back" button: the browser shows an old copy of the page
     */
    restore(event) {
        if (event.persisted) {
            window.location.reload();
        }
    }

    star(row) {
        return row.querySelector('.favorite-button');
    }
}
