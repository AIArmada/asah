# Mobile Homepage Hero — ASAH

## Purpose
Mobile shouldn't be the desktop homepage compressed into one column. The first mobile impression should show the headline and *the actual six-colour visual* together, before the long body copy and action buttons.

## Implementation

- Mobile portrait artwork: `public/images/visuals/hero-mobile.webp` (720 × 850 WebP, approximately 18 KB). Art-directed from the generated ASAH concept, without mockup text, buttons, labels or watermarks.
- Keep the existing desktop landscape `hero-precision.webp` untouched.
- Use one semantic `<picture>` element. Serve the mobile artwork at `(max-width: 720px)`, desktop otherwise. `img` carries the accessible alternative text and `fetchpriority="high"`.
- The heading/support copy is grouped inside the existing `as-hero__copy` wrapper. Desktop keeps the same two-column structure, with the same full paragraph and both CTAs.
- On mobile only, the wrapper becomes `display: contents`, allowing heading → image → short paragraph → buttons without duplicate H1s, duplicated links, or JavaScript-controlled reordering.
- The mobile body copy is intentionally short while desktop retains its original paragraph. Two mutually exclusive CSS treatments prevent both from being displayed simultaneously.
- Mobile artwork is roughly 70vw high: enough to keep the A legible while allowing the start of the call to action within a typical phone viewport. Avoid forcing a 100vh hero or hiding the image until GSAP completes.
- Mobile GSAP settles in ~0.56 seconds and does **not** play the longer golden sweep; reduced-motion preferences are respected.

## Files
- `resources/views/home.blade.php`
- `resources/css/asah/mobile-hero.css` (new)
- `resources/css/app.css`
- `resources/js/asah-motion.js`
- `tests/Feature/AsahWebsiteTest.php`

## QA
Run `npm ci && npm run build` and `php artisan test --filter=AsahWebsiteTest`.

Inspect portrait 320×640, 360×780, 390×844, 430×932; then test 720px, 721px, 768px, 1080px and 1440px:
- portrait art appears directly beneath the headline, not after the buttons;
- no clipped A, horizontal overflow, crowded navigation, or duplicated body copy;
- primary button visible quickly without excessive empty space;
- desktop still uses the original hero and full copy;
- image loads on mobile and desktop with JavaScript disabled;
- browser screen readers encounter only one headline and the same two links;
- desktop and mobile GSAP settle naturally and respect reduced-motion;
- Livewire navigation back home retains correct page order and images.

The static checks in the repository verify paths, hooks and the CSS contract; visual browser QA is needed before declaring final layout perfection.
