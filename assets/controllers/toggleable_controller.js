import { Controller } from '@hotwired/stimulus';
export default class extends Controller {
    async toggle() {
        this.element.querySelector(".toggle-hidden").classList.toggle('hidden')
    }
}
