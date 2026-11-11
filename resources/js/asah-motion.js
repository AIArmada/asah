/* ASAH motion direction — GSAP owns timelines and orchestration, CSS owns static appearance.
   This module is lazy-loaded only for tagged pages; games continue using their own engines.
   All tweens are scoped to #main-content and torn down for Livewire navigation. */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

let mediaContext = null;

export function unmountMotion() {
    if (!mediaContext) return;
    mediaContext.revert();
    mediaContext = null;
}

const animateEntry = (target, trigger, options = {}) => {
    if (!target.length) return;
    gsap.fromTo(target,
        { y: options.y ?? 20, autoAlpha: 0, scale: options.scale ?? 1 },
        {
            y: 0,
            scale: 1,
            autoAlpha: 1,
            duration: options.duration ?? 0.72,
            stagger: options.stagger ?? 0.09,
            ease: 'power2.out',
            clearProps: 'transform,opacity,visibility',
            scrollTrigger: { trigger, start: 'top 88%', once: true },
        }
    );
};

function mountHero(root) {
    const hero = root.querySelector('[data-asah-motion="hero"]');
    if (!hero) return;

    const image = hero.querySelector('.as-hero__photo--brand-art img');
    const edge = hero.querySelector('.as-hero__motion-glint');
    const compact = window.matchMedia('(max-width: 720px)').matches;

    // The portrait image is a mobile background, not an entering card.
    // Leave it visible from first paint; only the desktop illustration animates.
    if (compact) return;

    if (image) {
        gsap.fromTo(image,
            { scale: compact ? 1.014 : 1.065, xPercent: compact ? 0 : 1.7 },
            {
                scale: 1,
                xPercent: 0,
                duration: compact ? 0.56 : 1.5,
                ease: 'power3.out',
                clearProps: 'transform',
                scrollTrigger: { trigger: hero, start: 'top 90%', once: true },
            }
        );
    }

    // Mobile puts the image near the top of the page: skip the long light sweep.
    if (edge && !compact) {
        gsap.fromTo(edge,
            { xPercent: -125, autoAlpha: 0 },
            {
                xPercent: 155,
                autoAlpha: 0.65,
                duration: 1.02,
                delay: 0.42,
                ease: 'power2.inOut',
                clearProps: 'transform,opacity,visibility',
                scrollTrigger: { trigger: hero, start: 'top 90%', once: true },
            }
        );
    }
}

function mountEditorialImages(root) {
    root.querySelectorAll('[data-asah-motion="editorial-image"]').forEach(figure => {
        const image = figure.querySelector('img');
        if (!image) return;

        gsap.fromTo(image, { xPercent: 2.5, scale: 1.055 },
            {
                xPercent: 0,
                scale: 1,
                duration: 1.2,
                ease: 'power2.out',
                clearProps: 'transform',
                scrollTrigger: { trigger: figure, start: 'top 90%', once: true },
            }
        );
    });
}

function mountPlayGallery(root) {
    root.querySelectorAll('[data-asah-motion="play-gallery"]').forEach(gallery => {
        animateEntry(gallery.querySelectorAll('.as-playlab-feature__game'), gallery, {
            y: 28, duration: 0.76, stagger: 0.11, scale: 0.985,
        });
    });

    const hub = root.querySelector('.as-playlab-app--hub');
    if (!hub) return;

    const cards = hub.querySelector('.cards');
    if (cards) {
        animateEntry(cards.querySelectorAll('.card'), cards, {
            y: 25, duration: 0.7, stagger: 0.09, scale: 0.98,
        });
    }

    const progress = hub.querySelector('.lab-progress-panel');
    if (progress) {
        animateEntry(progress.querySelectorAll('.lab-progress-chips a'), progress, {
            y: 16, duration: 0.58, stagger: 0.06,
        });
    }
}

function mountForge(root, cleanup) {
    const stage = root.querySelector('[data-asah-forge]');
    if (!stage) return;

    const before = stage.querySelector('.as-forge-visual__image--fragments');
    const after = stage.querySelector('.as-forge-visual__image--aligned');
    const gleam = stage.querySelector('.as-forge-visual__gold-sweep');
    const facets = Array.from(stage.querySelectorAll('[data-forge-facet]'));

    if (!before || !after || !gleam || facets.length !== 6) return;

    stage.dataset.gsapReady = 'true';

    gsap.set(before, { autoAlpha: 1, scale: 1.04, xPercent: -1.5 });
    gsap.set(after, { autoAlpha: 0, scale: 1.075 });
    gsap.set(gleam, { autoAlpha: 0, xPercent: -130 });
    gsap.set(facets, { autoAlpha: 0.95, x: 0, y: 0, scale: 1 });

    const offsets = [
        { x: 80, y: 30 }, { x: -105, y: 48 }, { x: 95, y: -56 },
        { x: -60, y: -88 }, { x: 58, y: 85 }, { x: -42, y: 28 },
    ];

    const timeline = gsap.timeline({
        paused: true,
        defaults: { ease: 'power3.inOut' },
    });

    timeline
        .to(facets, {
            x: i => offsets[i].x,
            y: i => offsets[i].y,
            rotation: i => (i % 2 ? -27 : 27),
            scale: 0.34,
            autoAlpha: 0,
            duration: 0.76,
            stagger: 0.025,
        }, 0)
        .to(before, { scale: 1.01, xPercent: -3, autoAlpha: 0, duration: 0.75 }, 0.12)
        .to(after, { scale: 1, autoAlpha: 1, duration: 0.88 }, 0.29)
        .to(gleam, { xPercent: 130, autoAlpha: 0.74, duration: 0.77, ease: 'power2.out' }, 0.63)
        .to(gleam, { autoAlpha: 0, duration: 0.18 }, 1.29);

    const onChange = event => {
        if (event.detail?.aligned) timeline.play();
        else timeline.reverse();
    };

    stage.addEventListener('asah:forge-state', onChange);
    cleanup.push(() => {
        stage.removeEventListener('asah:forge-state', onChange);
        delete stage.dataset.gsapReady;
    });

    if (stage.dataset.state === 'aligned') timeline.progress(1).pause();
}

function mountCompletion(root, cleanup) {
    const playlab = root.querySelector('[data-asah-playlab]');
    if (!playlab || playlab.dataset.asahPlaylab === 'index') return;

    const game = playlab.dataset.asahPlaylab;
    const overlay = game === 'cube'
        ? playlab.querySelector('#overlay')
        : playlab.querySelector('#success');

    if (!overlay) return;

    const complete = () => {
        if (!overlay.classList.contains(game === 'cube' ? 'visible' : 'show')) return;
        const card = overlay.querySelector(game === 'cube' ? '.overlay-card' : '.success-card');
        if (!card) return;

        gsap.fromTo(card,
            { y: 28, scale: 0.95, autoAlpha: 0 },
            {
                y: 0, scale: 1, autoAlpha: 1,
                duration: 0.62, ease: 'back.out(1.45)',
                overwrite: 'auto',
                clearProps: 'transform,opacity,visibility',
            }
        );

        const heading = card.querySelector('h2');
        if (heading) {
            gsap.fromTo(heading, { y: 9, autoAlpha: 0 },
                {
                    y: 0, autoAlpha: 1, duration: 0.45,
                    delay: 0.2, ease: 'power2.out',
                    clearProps: 'transform,opacity,visibility',
                }
            );
        }
    };

    const observer = new MutationObserver(complete);
    observer.observe(overlay, { attributes: true, attributeFilter: ['class'] });
    cleanup.push(() => observer.disconnect());
}

export function mountMotion() {
    unmountMotion();

    const root = document.getElementById('main-content');
    if (!root) return;

    const media = gsap.matchMedia();
    mediaContext = media;

    media.add('(prefers-reduced-motion: no-preference)', () => {
        const cleanup = [];

        const context = gsap.context(() => {
            mountHero(root);
            mountEditorialImages(root);
            mountPlayGallery(root);
            mountForge(root, cleanup);
            mountCompletion(root, cleanup);
        }, root);

        return () => {
            cleanup.forEach(fn => fn());
            context.revert();
        };
    });
}
