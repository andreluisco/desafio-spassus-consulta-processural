import { Controller } from '@hotwired/stimulus';
import { favorites, toggleFavorite } from '../favorites.js';

/**
 * Star button of one case
 */
export default class extends Controller {
    static values = { number: String };

    connect() {
        this.refresh();
    }

    /**
     * "favorite:change" tells the other stars of the same
     * case, and the favorites page
     */
    toggle() {
        toggleFavorite(this.numberValue);
        this.dispatch('change');
    }

    refresh() {
        this.element.setAttribute(
            'aria-pressed',
            favorites().includes(this.numberValue)
        );
    }
}
