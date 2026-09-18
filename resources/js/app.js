const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');

const updateParallaxState = () => {
    if (reducedMotionQuery.matches) {
        return;
    }

    document.querySelectorAll('[data-parallax]').forEach((element) => {
        const rect = element.getBoundingClientRect();
        const speed = Number(element.dataset.parallax) || 0.06;
        const distanceFromCenter = window.innerHeight / 2 - (rect.top + rect.height / 2);
        const offset = Math.max(-28, Math.min(28, distanceFromCenter * speed));

        element.style.setProperty('--parallax-y', `${offset}px`);
    });
};

const updateScrollState = () => {
    const progress = document.querySelector('[data-scroll-progress] span');
    const header = document.querySelector('[data-site-header]');
    const scrollableHeight = document.documentElement.scrollHeight - window.innerHeight;
    const scrollProgress = scrollableHeight > 0 ? window.scrollY / scrollableHeight : 0;

    progress?.style.setProperty('transform', `scaleX(${Math.min(scrollProgress, 1)})`);
    header?.classList.toggle('is-scrolled', window.scrollY > 12);
    updateParallaxState();
};

const initialiseReveal = () => {
    const revealElements = document.querySelectorAll('[data-reveal]');

    revealElements.forEach((element) => {
        element.style.setProperty('--reveal-delay', `${Number(element.dataset.revealDelay) || 0}ms`);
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
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

    revealElements.forEach((element) => observer.observe(element));
};

const initialiseMenus = () => {
    document.querySelectorAll('.site-menu').forEach((menu) => {
        const summary = menu.querySelector('summary');

        if (!summary || menu.dataset.ready) {
            return;
        }

        const updateLabel = () => summary.setAttribute('aria-label', menu.open ? 'Close menu' : 'Open menu');
        menu.dataset.ready = 'true';
        menu.addEventListener('toggle', updateLabel);
        updateLabel();
    });
};

const initialiseSiteExperience = () => {
    document.documentElement.classList.add('js-ready');
    initialiseMenus();
    initialiseReveal();
    updateScrollState();
};

if (!window.asahExperienceInitialised) {
    window.asahExperienceInitialised = true;
    window.addEventListener('scroll', updateScrollState, { passive: true });
    window.addEventListener('resize', updateScrollState);
}

document.addEventListener('DOMContentLoaded', initialiseSiteExperience);
document.addEventListener('livewire:navigated', initialiseSiteExperience);
