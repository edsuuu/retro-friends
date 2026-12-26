export class Lightbox {
    constructor(images = []) {
        this.images = images;
        this.index = 0;
    }

    show(index) {
        this.index = index;
        this.$refs.dialog.showModal();
    }

    go(step) {
        if (this.images.length < 2) {
            return;
        }

        this.index = (this.index + step + this.images.length) % this.images.length;

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        this.$refs.photo.animate(
            [{ opacity: 0, translate: `${step * 40}px` }, { opacity: 1, translate: '0px' }],
            { duration: 240, easing: 'cubic-bezier(0.2, 0.7, 0.2, 1)' },
        );
    }

    get current() {
        return this.images[this.index];
    }
}
