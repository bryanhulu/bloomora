import './bootstrap';
import Lenis from 'lenis';
import { gsap } from 'gsap';
import { animate, inView } from 'motion';

if (document.body.classList.contains('public-site')) {
    const lenis = new Lenis({ autoRaf: true });

    document.documentElement.dataset.smoothScroll = String(Boolean(lenis));

    const heroCopy = document.querySelectorAll('[data-hero-copy] > *');
    if (heroCopy.length) {
        gsap.from(heroCopy, {
            opacity: 0,
            y: 22,
            duration: 0.75,
            stagger: 0.1,
            ease: 'power2.out',
        });
    }

    const heroImage = document.querySelector('[data-hero-image]');
    if (heroImage) {
        gsap.from(heroImage, {
            opacity: 0,
            scale: 0.97,
            duration: 1,
            delay: 0.2,
            ease: 'power2.out',
        });
    }

    inView('[data-product-card]', (element) => {
        animate(element, { opacity: [0, 1], y: [18, 0] }, { duration: 0.45, ease: 'easeOut' });
    });
}
