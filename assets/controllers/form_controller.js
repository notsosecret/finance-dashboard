import { Controller } from '@hotwired/stimulus';
export default class extends Controller {
    setValue() {
        const value = this.element.getAttribute('data-value');
        const input = document.querySelector('input');

        input.value = value;
        input.dispatchEvent(new Event('change', { bubbles: true }));
        document.querySelector("[type='submit']").click();
    }
}
