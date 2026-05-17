import flatpickr from 'flatpickr';
import { Portuguese } from 'flatpickr/dist/l10n/pt.js';
import Collapse from '@alpinejs/collapse';

document.addEventListener('alpine:init', () => {
    Alpine.plugin(Collapse);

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
