import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export class Parallax {
    static start() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        document.querySelectorAll('.retro-parallax:not([data-parallax], [inert] *)').forEach((element) => {
            element.dataset.parallax = 'on';

            gsap.fromTo(
                element,
                { backgroundPositionY: '30%' },
                {
                    backgroundPositionY: '70%',
                    ease: 'none',
                    scrollTrigger: { trigger: element, start: 'top bottom', end: 'bottom top', scrub: true },
                },
            );
        });
    }
}
