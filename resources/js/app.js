import flatpickr from 'flatpickr';
import { Portuguese } from 'flatpickr/dist/l10n/pt.js';
import { GoogleAuth } from './google-auth.js';
import { Lightbox } from './lightbox.js';
import { Parallax } from './parallax.js';

document.addEventListener('alpine:init', () => {
    Alpine.data('googleAuth', (config = {}) => new GoogleAuth(config));

    Alpine.data('lightbox', (images = []) => new Lightbox(images));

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

Parallax.start();

document.addEventListener('livewire:navigated', () => Parallax.start());
document.addEventListener('livewire:init', () => Livewire.hook('morph.updated', () => Parallax.start()));
