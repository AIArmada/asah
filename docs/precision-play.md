# ASAH Precision × Play — Design Identity Implementation
Updated 12 November 2026. Companion to `design.md` v1.1.

## Objective
Carry the approved six-colour A and its sharp diagonal slash into the *actual site*, not by repeating a giant logo or adding rainbow wallpaper, but through a consistent geometric visual language: faceted framing, precise cuts, dimensional composition, occasional chromatic accents, earned gold light and interactive discovery.

## Files
- `resources/css/asah/precision-play.css` — progressive enhancement across homepage, methods, stories, team training, courses, Play Lab and shared navigation.
- `resources/views/partials/facet-field.blade.php` — the ASAH Effect, an independent interactive visual chapter beneath the six-facet introduction.
- `resources/js/asah-kinetic.js` — pointer parallax and the six-piece scatter/align composition. No external dependencies. Loaded with the standard Vite app entry point.
- Existing `resources/views/home.blade.php`, `why-asah.blade.php`, `play-lab/index.blade.php` gain opt-in motion hooks.
- `resources/css/app.css` imports the new design layer *last* so it refines existing foundations, rather than forking a new theme.

## Design rules
1. The site remains light and editorial for readable paragraphs, forms and training information; Play Lab's game canvases keep their focus-friendly darker stages.
2. The standard cube hues remain blue #126BEB, red #E91428, orange #FF821C, yellow #FFD329, green #12B93F, white #FFFFFF, with navy #0B1D45 as structural ink.
3. Do not introduce misleading programme statistics or fabricated testimonials. All existing content and backend data sources stay unchanged.
4. Prefer the real `asah-mark.svg` on the reveal. Do not redraw the selected master logo into a generic letter A.
5. Button cut corners are modest; all focus/keyboard targets remain accessible. No pointer-only interactive controls, and no keyboard focus traps.
6. Motion is optional, reduced for touch devices and disabled under `prefers-reduced-motion`. DOM animations operate only where content opts in with `data-asah-tilt` or `data-asah-forge`.
7. Geometry and movement are branding, not the sole means of conveying information.

## Manual QA
- Desktop: homepage facets hover, six-piece shuffle/align, header/footer layout; Play Lab cards tilt; typography remains legible.
- Mobile at 320, 375, 390 and 768 px: no overflow, forge pieces remain inside their art panel, action buttons remain usable and navigation works.
- Keyboard: tab to both forge buttons, enter/space to activate; no animation required for content or links.
- Reduced-motion: mark reveals immediately and parallax is inactive; all meaningful interactions still function.
- Check individual/training/team/story pages retain readable text and working enquiry buttons.
- Check Play Lab cube/sound/touch, Prism/mirrors, Shadow/drag and Fold/hinge unaffected.
- Run `npm run build`, `php artisan test` and browser test suite before production.
