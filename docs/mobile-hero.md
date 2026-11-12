# ASAH Mobile Hero — Full-Bleed Background (2026-11-12)

## Design reference

The ilmu360 homepage's source uses one full-height hero with multiple **background layers**: a dark base, subtle patterns and light, gradient veils and foreground content. Its visitors do not scroll past a framed image before seeing the main interaction. For ASAH, we borrowed this **composition principle**, not the emerald/gold colour styling.

The live `ilmu360.masyuk.com` deployment was not accessible through the available web fetch. The reference was analysed from `AIArmada/ilmu360` main branch at `resources/views/components/pages/⚡home.blade.php`.

## Mobile ASAH hero

- Under 721px, `.as-hero::before` uses the already committed `/images/visuals/hero-mobile.webp` as a true CSS **cover background** under a navy scrim. `.as-hero::after` adds two quiet radial light fields. No new image assets.
- The HTML image is not presented as a separate card on mobile: `.as-hero__art--focused { display: none !important; }`. Desktop still uses the approved landscape hero, its original responsive `<picture>`, and the existing GSAP light glint.
- Live heading, mobile supporting copy, the primary Explore AI training button and the secondary team-training button appear sequentially without image-shaped empty spaces.
- A fixed minimum hero height adapts to the safe viewport but the section grows naturally with text size or a real proof link. It remains one continuous immersive surface.
- Primary text is white on the dark overlay, with a pale-gold accent. The primary action is white/navy and the secondary action is transparent with white border. Contrast stays high over the original vibrant sculpture.
- Reduced-motion support, no extra animation, no scroll hijacking, no added brand copy.

## Checks

Static: the CSS background file exists in `public/`, gradients load via root-relative URL, button links and semantic H1 are unchanged, and desktop styles are outside the breakpoint. Tests assert the background-image, no floating spacer, and that buttons remain present.

Isolated Chromium **mock layout** using the existing portrait artwork (not the full Laravel page) was checked at viewport widths 320, 355, 390 and 430px. All had no horizontal overflow and the primary CTA was within the viewport. No Play Lab game logic is changed.

To validate locally:

```bash
git switch main && git pull --ff-only origin main
npm ci && npm run build
php artisan optimize:clear
php artisan test --filter=AsahWebsiteTest
```

Review on an actual iPhone Safari at 320px–430px plus 720px/721px breakpoint, and on desktop. Confirm logo/header, image legibility, CTA fit, text scaling, no duplicated image requests or viewport overflow.
