import { Controller } from '@hotwired/stimulus';
export default class extends Controller {
    static targets = ['select', 'input'];
    changeInput() {
        const selectedOption = this.selectTarget.querySelector('select').value;
        let inputValue = null;
        switch (selectedOption) {
            case 'stocks':
                inputValue = 8;
                break;
            case 'commodities':
                inputValue = 3;
                break;
            case 'bonds':
                inputValue = 2;
                break;
            case 'cash':
                inputValue = 0;
                break;
            default:
                inputValue = null;
        }
        if (Number.isInteger(inputValue)) {
            const input = this.inputTarget.querySelector('input');
            input.value = inputValue;
            input.dispatchEvent(new Event('change', { bubbles: true }));
        }
    }
}
