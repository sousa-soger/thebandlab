import './bootstrap';
import '@fontsource-variable/outfit';
import '@fontsource-variable/geist';
import '@fontsource/space-mono';
import '@phosphor-icons/web/regular';
import { initMotion } from './motion';
import { mountWebglScenes } from './webgl/scene-manager';

const initNavigation = () => {
    const header = document.querySelector('[data-site-header]');
    const toggle = document.querySelector('[data-nav-toggle]');
    const menu = document.querySelector('[data-nav-menu]');

    if (header) {
        const observer = new IntersectionObserver(([entry]) => {
            header.classList.toggle('is-scrolled', !entry.isIntersecting);
        });
        const sentinel = document.createElement('span');
        sentinel.setAttribute('aria-hidden', 'true');
        sentinel.style.cssText = 'position:absolute;top:0;width:1px;height:1px;pointer-events:none';
        document.body.prepend(sentinel);
        observer.observe(sentinel);
    }

    if (toggle && menu) {
        toggle.addEventListener('click', () => {
            const open = toggle.getAttribute('aria-expanded') !== 'true';
            toggle.setAttribute('aria-expanded', String(open));
            menu.classList.toggle('is-open', open);
            document.body.classList.toggle('nav-open', open);
            toggle.querySelector('i')?.classList.toggle('ph-x', open);
            toggle.querySelector('i')?.classList.toggle('ph-list', !open);
        });

        menu.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => {
            toggle.setAttribute('aria-expanded', 'false');
            menu.classList.remove('is-open');
            document.body.classList.remove('nav-open');
        }));
    }

    document.querySelectorAll('.nav-group-trigger').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const open = trigger.getAttribute('aria-expanded') !== 'true';
            document.querySelectorAll('.nav-group-trigger').forEach((item) => item.setAttribute('aria-expanded', 'false'));
            trigger.setAttribute('aria-expanded', String(open));
        });
    });
};

const boot = () => {
    initNavigation();
    initMotion();
    mountWebglScenes();
};

document.addEventListener('DOMContentLoaded', boot, { once: true });
