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
let revealObserver;
let menuController;
let menuToggle;
let activeRoot;
const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
const motionSelector = '[data-asah-motion], [data-asah-forge], [data-asah-playlab]';

const initialiseMotion = () => {
    const request = ++motionRequest;
    if (reducedMotionQuery.matches || !document.querySelector(motionSelector)) return;

    gsapMotionModule ||= import('./asah-motion.js');

    gsapMotionModule.then(({ mountMotion }) => {
        if (request !== motionRequest || reducedMotionQuery.matches || !document.querySelector(motionSelector)) return;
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
    activeRoot = null;
    revealObserver?.disconnect();
    revealObserver = null;
    menuController?.abort();
    menuController = null;
    menuToggle = null;
    gsapMotionModule?.then(({ unmountMotion }) => unmountMotion()).catch(() => {});
});


const initialiseReveal = () => {
    revealObserver?.disconnect();
    revealObserver = null;
    const revealElements = document.querySelectorAll('[data-reveal]');
    if (!revealElements.length) return;

    if (reducedMotionQuery.matches || !('IntersectionObserver' in window)) {
        revealElements.forEach((element) => {
            element.classList.remove('is-reveal-pending');
            element.classList.add('is-visible');
        });
        return;
    }

    const observer = revealObserver = new IntersectionObserver((entries, currentObserver) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            entry.target.classList.remove('is-reveal-pending');
            entry.target.classList.add('is-visible');
            currentObserver.unobserve(entry.target);
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

    const viewportThreshold = window.innerHeight * 0.92;
    const visibleElements = Array.from(revealElements, (element) => element.getBoundingClientRect().top < viewportThreshold);

    revealElements.forEach((element, index) => {
        element.style.setProperty('--reveal-delay', `${Number(element.dataset.revealDelay) || 0}ms`);

        if (visibleElements[index] || element.classList.contains('is-visible')) {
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

    if (!toggle || !panel || (toggle === menuToggle && menuController)) {
        return;
    }

    menuController?.abort();
    menuController = new AbortController();
    menuToggle = toggle;
    const { signal } = menuController;
    const toggleLabel = toggle.querySelector('.sr-only');

    signal.addEventListener('abort', () => {
        toggle.setAttribute('aria-expanded', 'false');
        toggleLabel.textContent = 'Open menu';
        panel.hidden = true;
        document.body.classList.remove('as-menu-open');
    }, { once: true });

    const focusableSelector = 'a[href], button:not([disabled]), input, select, textarea, [tabindex]:not([tabindex="-1"])';
    let previousFocus = null;

    const setOpen = (open) => {
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggleLabel.textContent = open ? 'Close menu' : 'Open menu';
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
    }, { signal });

    panel.querySelectorAll('[data-menu-link]').forEach((link) => {
        link.addEventListener('click', () => setOpen(false), { signal });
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
    }, { signal });

    window.addEventListener('resize', () => {
        if (window.innerWidth > 1080 && toggle.getAttribute('aria-expanded') === 'true') {
            setOpen(false);
        }
    }, { signal });
};

const initialiseSiteExperience = () => {
    const root = document.getElementById('main-content');
    if (!root || root === activeRoot) return;
    activeRoot = root;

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

reducedMotionQuery.addEventListener('change', () => {
    if (!activeRoot) return;
    initialiseReveal();
    initialiseMotion();
});

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initialiseSiteExperience, { once: true });
} else {
    initialiseSiteExperience();
}
document.addEventListener('livewire:navigated', initialiseSiteExperience);
