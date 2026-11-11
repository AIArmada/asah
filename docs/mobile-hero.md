# Mobile homepage hero — integrated background

The phone homepage uses the existing portrait sculpture as a continuous **background layer**, not a separate image card below the headline.

## Behaviour

- Under 721px, the single existing portrait `<picture>` sits absolutely behind the heading, benefit statement and CTAs. The colourful letter A is sized by width, **not** `object-fit: cover`, to avoid cropping its left/right wings.
- The artwork has no border, framed panel, clip-path or box shadow. Soft white fade layers between it and the text preserve contrast at the top and lower action area.
- Heading, links, main content and the full-page screen-reader reading order remain unchanged. No duplicate H1 or duplicate CTAs. The original desktop landscape hero and its two-column layout remain intact.
- Mobile takes a natural content-driven height rather than `100vh` so small phones and larger text sizes can scroll normally.
- The GSAP mobile animation remains short and optional; reduced-motion and no-JavaScript users see the background.
- Existing artwork: `public/images/visuals/hero-mobile.webp` (720×850 portrait); no extra copy or image asset was introduced.

## QA

After updating `main`, run `npm ci && npm run build && php artisan optimize:clear` and `php artisan test --filter=AsahWebsiteTest`.

Visually inspect 320×640, 360×780, 390×844, 430×932 and 720px widths, plus 721px and desktop:
- The A should appear as an edge-to-edge hero backdrop with no framed image box.
- H1 is above the background visually; CTA and body text sit on a soft fade over the lower illustration.
- There are no doubled images, clipped faces of the A, horizontal overflows or invisible actions.
- Accessibility: high contrast, keyboard access and reduced motion.
- Desktop uses the original landscape illustration without the mobile overlay.

The portrait image is in the repository already. This change is CSS, test and documentation only.
