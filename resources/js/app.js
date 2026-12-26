import { GoogleAuth } from './google-auth.js';
import { Lightbox } from './lightbox.js';
import { Parallax } from './parallax.js';

document.addEventListener('alpine:init', () => {
    Alpine.data('googleAuth', (config = {}) => new GoogleAuth(config));

    Alpine.data('lightbox', (images = []) => new Lightbox(images));
});

Parallax.start();

document.addEventListener('livewire:navigated', () => Parallax.start());
document.addEventListener('livewire:init', () => Livewire.hook('morph.updated', () => Parallax.start()));
