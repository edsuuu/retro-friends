import flatpickr from 'flatpickr';
import { Portuguese } from 'flatpickr/dist/l10n/pt.js';

document.addEventListener('alpine:init', () => {
    Alpine.directive('datepicker', (el, _bindings, { cleanup }) => {
        const fp = flatpickr(el, {
            locale: Portuguese,
            dateFormat: 'Y-m-d',
            altInput: true,
            altFormat: 'd/m/Y',
            allowInput: true,
            onChange(_dates, dateStr) {
                el.value = dateStr;
                el.dispatchEvent(new Event('input', { bubbles: true }));
            },
        });

        cleanup(() => fp.destroy());
    });
});
