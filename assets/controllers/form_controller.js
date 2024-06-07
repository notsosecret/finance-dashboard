import { Controller } from '@hotwired/stimulus';
export default class extends Controller {
    setValue() {
        const value = this.element.getAttribute('data-value');
        document.querySelector('input').value = value;
        document.querySelector("[type='submit']").click();
    }
}
