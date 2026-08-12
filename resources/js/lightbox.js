import gsap from 'gsap';

export class Lightbox {
    constructor(images = []) {
        this.images = images;
        this.index = 0;
        this.open = false;
    }

    show(index) {
        this.index = index;
        this.open = true;

        this.$nextTick(() => {
            gsap.fromTo(this.$refs.backdrop, { opacity: 0 }, { opacity: 1, duration: 0.25 });
            gsap.fromTo(this.$refs.figure, { opacity: 0, scale: 0.94 }, { opacity: 1, scale: 1, duration: 0.35, ease: 'power2.out' });
        });
    }

    close() {
        gsap.to(this.$refs.figure, { opacity: 0, scale: 0.96, duration: 0.2 });
        gsap.to(this.$refs.backdrop, {
            opacity: 0,
            duration: 0.2,
            onComplete: () => {
                this.open = false;
            },
        });
    }

    go(step) {
        if (this.images.length < 2) {
            return;
        }

        this.index = (this.index + step + this.images.length) % this.images.length;

        gsap.fromTo(
            this.$refs.figure,
            { opacity: 0, x: step * 60 },
            { opacity: 1, x: 0, duration: 0.35, ease: 'power2.out' },
        );
    }

    get current() {
        return this.images[this.index];
    }
}
