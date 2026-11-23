import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

export const initMotion = () => {
    ScrollTrigger.getAll().forEach((trigger) => trigger.kill());
    gsap.killTweensOf('*');

    if (reduceMotion.matches) {
        gsap.set(['.js-hero-item', '.js-reveal'], { clearProps: 'all' });
        return;
    }

    const context = gsap.context(() => {
        gsap.fromTo('.js-hero-item', {
            yPercent: 32,
            opacity: 0,
        }, {
            yPercent: 0,
            opacity: 1,
            duration: 1.15,
            stagger: .1,
            ease: 'power4.out',
            delay: .12,
        });

        gsap.utils.toArray('.js-reveal').forEach((element) => {
            gsap.fromTo(element, {
                y: 52,
                opacity: 0,
            }, {
                y: 0,
                opacity: 1,
                duration: .95,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: element,
                    start: 'top 84%',
                    once: true,
                },
            });
        });

        gsap.utils.toArray('.media-frame img').forEach((image) => {
            gsap.fromTo(image, { scale: 1.12, yPercent: -3 }, {
                scale: 1,
                yPercent: 3,
                ease: 'none',
                scrollTrigger: {
                    trigger: image,
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: .9,
                },
            });
        });

        gsap.utils.toArray('.service-panel').forEach((panel, index) => {
            if (index === 0) return;
            gsap.fromTo(panel.querySelectorAll('.service-panel-copy > *, .service-panel-media'), {
                y: 55,
                opacity: 0,
            }, {
                y: 0,
                opacity: 1,
                stagger: .08,
                duration: .8,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: panel,
                    start: 'top top',
                    toggleActions: 'play none none reverse',
                },
            });
        });

        document.querySelectorAll('[data-counter]').forEach((counter) => {
            const finalValue = Number(counter.dataset.value || 0);
            const decimals = Number(counter.dataset.decimals || 0);
            const state = { value: 0 };
            const suffix = counter.textContent.match(/[^0-9.,]+$/)?.[0] || '';
            const prefix = counter.textContent.match(/^[^0-9]+/)?.[0] || '';
            gsap.to(state, {
                value: finalValue,
                duration: 1.7,
                ease: 'power2.out',
                onUpdate: () => { counter.textContent = `${prefix}${state.value.toFixed(decimals)}${suffix}`; },
                scrollTrigger: { trigger: counter, start: 'top 88%', once: true },
            });
        });
    });

    window.addEventListener('pagehide', () => context.revert(), { once: true });
};
