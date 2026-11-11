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

const initialiseSharpen = () => {
    if (!document.querySelector('[data-sharpen-game]') || window.asahSharpenLoaded) {
        return;
    }

    window.asahSharpenLoaded = true;

    import('./sharpen.js')
        .then(({ initSharpen }) => initSharpen())
        .catch((error) => {
            console.error('The sharpening challenge could not start.', error);

            const status = document.querySelector('[data-game-status]');

            if (status) {
                status.textContent = 'The interactive challenge could not load. You can still read the six-move method on the Why ASAH page.';
            }
        });
};

const initialiseSiteExperience = () => {
    document.documentElement.classList.add('js-ready');
    initialiseMenu();
    initialiseReveal();
    initialiseSharpen();
};

document.addEventListener('DOMContentLoaded', initialiseSiteExperience);
document.addEventListener('livewire:navigated', initialiseSiteExperience);
