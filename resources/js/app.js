const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');

const updateScrollState = () => {
    const progress = document.querySelector('[data-scroll-progress] span');
    const header = document.querySelector('[data-site-header]');
    const scrollableHeight = document.documentElement.scrollHeight - window.innerHeight;
    const scrollProgress = scrollableHeight > 0 ? window.scrollY / scrollableHeight : 0;

    progress?.style.setProperty('transform', `scaleX(${Math.min(scrollProgress, 1)})`);
    header?.classList.toggle('is-scrolled', window.scrollY > 18);

    if (reducedMotionQuery.matches) {
        return;
    }

    document.querySelectorAll('[data-parallax]').forEach((element) => {
        const rect = element.getBoundingClientRect();
        const strength = Number(element.dataset.parallax) || 0.12;
        const viewportProgress = (window.innerHeight - rect.top) / (window.innerHeight + rect.height);
        const offset = (viewportProgress - 0.5) * strength * 120;

        element.style.setProperty('--parallax-y', `${offset.toFixed(2)}px`);
    });
};

const scheduleScrollStateUpdate = () => {
    if (window.asahScrollFrame) {
        return;
    }

    window.asahScrollFrame = window.requestAnimationFrame(() => {
        window.asahScrollFrame = null;
        updateScrollState();
    });
};

const initialiseReveal = () => {
    const revealElements = document.querySelectorAll('[data-reveal]');

    revealElements.forEach((element) => {
        const delay = Number(element.dataset.revealDelay) || 0;

        element.style.setProperty('--reveal-delay', `${delay}ms`);
    });

    if (reducedMotionQuery.matches || !('IntersectionObserver' in window)) {
        revealElements.forEach((element) => element.classList.add('is-visible'));

        return;
    }

    const observer = new IntersectionObserver((entries, currentObserver) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            entry.target.classList.add('is-visible');
            currentObserver.unobserve(entry.target);
        });
    }, {
        rootMargin: '0px 0px -10% 0px',
        threshold: 0.08,
    });

    revealElements.forEach((element) => {
        if (!element.classList.contains('is-visible')) {
            observer.observe(element);
        }
    });
};

const initialiseMenu = () => {
    const menu = document.querySelector('.site-menu');
    const summary = menu?.querySelector('summary');

    if (!menu || !summary || menu.dataset.menuReady) {
        return;
    }

    const updateMenuLabel = () => {
        summary.setAttribute('aria-label', menu.open ? 'Close menu' : 'Open menu');
    };

    menu.dataset.menuReady = 'true';
    menu.addEventListener('toggle', updateMenuLabel);
    updateMenuLabel();
};

const initialiseSiteExperience = () => {
    document.documentElement.classList.add('js-ready');
    initialiseMenu();
    initialiseReveal();
    updateScrollState();
};

if (!window.asahExperienceInitialised) {
    window.asahExperienceInitialised = true;
    window.addEventListener('scroll', scheduleScrollStateUpdate, { passive: true });
    window.addEventListener('resize', scheduleScrollStateUpdate, { passive: true });
    reducedMotionQuery.addEventListener?.('change', scheduleScrollStateUpdate);
}

document.addEventListener('DOMContentLoaded', initialiseSiteExperience);
document.addEventListener('livewire:navigated', initialiseSiteExperience);
