import './asah-kinetic.js';
import { initialiseIdeaStudios, initialiseSoundSketch, unmountSoundSketch } from './asah-experiences.js';
import { initialiseAgentDemos, unmountAgentDemos } from './asah-agent-demo.js';
import { initialiseDiscovery } from './asah-discovery.js';

// GSAP is split into a separate Vite chunk and fetched only on pages that need it.
// The CSS/vanilla effects remain usable if that chunk cannot be loaded.
let gsapMotionModule;
let universeModule;
let universeRequest = 0;
let motionRequest = 0;
const motionSelector = '[data-asah-motion], [data-asah-forge], [data-asah-playlab]';

const initialiseMotion = () => {
    const request = ++motionRequest;
    if (!document.querySelector(motionSelector)) return;

    gsapMotionModule ||= import('./asah-motion.js');

    gsapMotionModule.then(({ mountMotion }) => {
        if (request !== motionRequest || !document.querySelector(motionSelector)) return;
        mountMotion();
    }).catch((error) => {
        // The main page and all puzzle mechanics remain usable on a failed chunk.
        console.warn('Optional ASAH motion unavailable:', error);
        gsapMotionModule = null;
    });
};

const initialiseUniverse = () => {
    const request = ++universeRequest;
    if (!document.querySelector('[data-asah-universe]')) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce), (max-width: 680px)').matches) return;
    if (navigator.connection?.saveData) return;

    universeModule ||= import('./asah-universe.js');
    universeModule.then(({ mountUniverse }) => {
        if (request !== universeRequest || !document.querySelector('[data-asah-universe]')) return;
        mountUniverse();
    }).catch((error) => {
        console.warn('Optional ASAH 3D scene unavailable:', error);
        universeModule = null;
    });
};

document.addEventListener('livewire:navigating', () => {
    ++universeRequest;
    universeModule?.then(({ unmountUniverse }) => unmountUniverse()).catch(() => {});
    unmountSoundSketch();
    unmountAgentDemos();
    ++motionRequest;
    gsapMotionModule?.then(({ unmountMotion }) => unmountMotion()).catch(() => {});
});


const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');

const initialiseReveal = () => {
    const revealElements = document.querySelectorAll('[data-reveal]');

    if (reducedMotionQuery.matches || !('IntersectionObserver' in window)) {
        revealElements.forEach((element) => element.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver((entries, currentObserver) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            entry.target.classList.remove('is-reveal-pending');
            entry.target.classList.add('is-visible');
            currentObserver.unobserve(entry.target);
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

    revealElements.forEach((element) => {
        element.style.setProperty('--reveal-delay', `${Number(element.dataset.revealDelay) || 0}ms`);

        if (element.getBoundingClientRect().top < window.innerHeight * 0.92) {
            element.classList.add('is-visible');
            return;
        }

        element.classList.add('is-reveal-pending');
        observer.observe(element);
    });
};

const initialiseMenu = () => {
    const toggle = document.querySelector('[data-menu-toggle]');
    const panel = document.querySelector('[data-menu-panel]');

    if (!toggle || !panel || toggle.dataset.ready) {
        return;
    }

    toggle.dataset.ready = 'true';

    const focusableSelector = 'a[href], button:not([disabled]), input, select, textarea, [tabindex]:not([tabindex="-1"])';
    let previousFocus = null;

    const setOpen = (open) => {
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.querySelector('.sr-only').textContent = open ? 'Close menu' : 'Open menu';
        panel.hidden = !open;
        document.body.classList.toggle('as-menu-open', open);

        if (open) {
            previousFocus = document.activeElement;
            const firstLink = panel.querySelector(focusableSelector);
            firstLink?.focus();
        } else if (previousFocus instanceof HTMLElement) {
            previousFocus.focus();
        }
    };

    toggle.addEventListener('click', () => {
        setOpen(toggle.getAttribute('aria-expanded') !== 'true');
    });

    panel.querySelectorAll('[data-menu-link]').forEach((link) => {
        link.addEventListener('click', () => setOpen(false));
    });

    panel.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setOpen(false);
            return;
        }

        if (event.key !== 'Tab') {
            return;
        }

        const focusable = Array.from(panel.querySelectorAll(focusableSelector)).filter((element) => element.offsetParent !== null);

        if (focusable.length === 0) {
            return;
        }

        const first = focusable[0];
        const last = focusable[focusable.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > 1080 && toggle.getAttribute('aria-expanded') === 'true') {
            setOpen(false);
        }
    });
};

const initialiseSiteExperience = () => {
    document.documentElement.classList.add('js-ready');
    initialiseMenu();
    initialiseReveal();
    initialiseDiscovery();
    initialiseIdeaStudios();
    initialiseSoundSketch();
    initialiseAgentDemos();
    initialiseUniverse();
    initialiseMotion();
};

document.addEventListener('DOMContentLoaded', initialiseSiteExperience);
document.addEventListener('livewire:navigated', initialiseSiteExperience);
