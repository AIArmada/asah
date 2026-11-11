# ASAH Visual Assets — Production Manifest and Integration Plan

Status: **Seven generated assets implemented in the `sharpen` branch.**  
Art direction: **Precision × Play**, derived from the approved faceted six-colour ASAH logo and the gold sharpening slash.

## Principles

1. **One site.** All art stays inside the existing Laravel layout; no game-specific header, theme switch, or microsite.
2. **People and ideas.** Editorial training pictures supply human context. Abstract geometry adds energy and identity. Neither substitutes for actual training-session evidence.
3. **Six cube colours, thoughtfully.** Blue `#126BEB`, red `#E91428`, orange `#FF821C`, yellow `#FFD329`, green `#12B93F`, white `#FFFFFF`; navy `#0B1D45` as the structural ink.
4. **Keep the approved logo authentic.** The raster illustration includes an A-like sculpture but **never replaces** `asah-mark.svg` or an official logo lockup.
5. **Honest provenance.** Generated people are visually labelled *Concept illustration*. Actual Real AI Stories retain their submitted real photos or honest empty states.
6. **Delight without interference.** The games remain interactive engines, not slideshows. Generated imagery sits in discovery cards and navigational ornamentation, never over the interactive play canvas.
7. **Performance.** All assets use locally committed `WebP` files, explicit dimensions, `loading=lazy` for below-fold images, and Vite-imported CSS. The primary hero uses `fetchpriority=high`.

## Asset production and placement

| Asset | Pixels | File size | Placement | Render context |
|---|---:|---:|---|---|
| `hero-precision.webp` | 1440 × 810 | 30,892 B | `resources/views/home.blade.php` | Homepage brand-visual hero, paired with a smaller illustrated human workshop inset |
| `hero-transformation.webp` | 1440 × 810 | 42,754 B | `resources/views/why-asah.blade.php`; CSS backgrounds | Wide conceptual feature band; soft closing CTA and empty-state accent |
| `hero-teams.webp` | 1440 × 810 | 85,184 B | `resources/views/for-teams.blade.php` | Editorial team scene labelled as generated/illustrative |
| `game-cube.webp` | 1000 × 750 | 43,894 B | `resources/views/play-lab/index.blade.php`; switcher | Cube Shift teaser image |
| `game-prism.webp` | 1000 × 750 | 53,086 B | Same | Prism teaser image |
| `game-shadow.webp` | 1000 × 750 | 31,740 B | Same | Shadow teaser image |
| `game-fold.webp` | 1000 × 750 | 26,640 B | Same | Fold teaser image |

All seven media files are version-controlled in `public/images/visuals/`. Combined assets: **314,190 bytes** (approximately 307 KiB), excluding git object overhead.

## Source integration

- `resources/css/asah/visual-assets.css`: new override layer for generated imagery, purposeful light geometry, responsive crops, CTA/footer transitions and image-preview motion.
- `resources/css/app.css`: imports the visual asset layer after the established `precision-play.css`.
- `resources/views/home.blade.php`: artwork replaces the large placeholder photo; the existing people-focused illustrative photo remains in a smaller captioned inset.
- `resources/views/why-asah.blade.php`: adds a conceptual wide band with editorial text; the existing original Why ASAH photography and manifesto stay intact.
- `resources/views/for-teams.blade.php`: new collaborative scene plus a clear visible *Concept illustration* label.
- `resources/views/past-trainings/index.blade.php`: empty state gains a quiet abstract background, but never invents a past session.
- `resources/views/livewire/course-catalog.blade.php`: no-programme empty state gains a soft abstract treatment without obscuring CTA buttons.
- `resources/views/play-lab/index.blade.php`: swaps four simple embedded SVG thumbnails for four tailored WebP illustrations, preserving links, local scores and gameplay.

## Distinctive imagery direction

- **Human** (training and testimonials): honest real-session photography when available, clearly identified illustration otherwise.
- **Geometric** (identity): sharp faceted planes, minimal but expressive colour, well-placed golden edge.
- **Optical** (Prism, Shadow): controlled light, unusual refraction and high-contrast silhouette.
- **Spatial** (Cube Shift, Fold): tactile surfaces, real volume, credible edge lighting, satisfying transformation.
- **Background**: quiet, low-opacity, cropped and secondary to text. Do **not** tile generated imagery across the entire site.

## Next production opportunities (not yet generated)

| Priority | Surface | Next asset | Reason |
|---|---|---|---|
| P1 | Individual game solve states | 4 subtle shimmering overlay textures | Reward completion without hiding scores |
| P1 | Actual Real AI Stories | Real event photographs and licensed covers | Credibility; synthetic people must not impersonate participants |
| P1 | Home methodology | Four compact purpose-designed icons or mini-scenes | Break dense method explanation into readable landmarks |
| P2 | Courses listing/detail | Cohesive programme cover templates | Useful when actual programmes are published |
| P2 | Team enquiry form | Quiet side artwork / outline motif | Reduce form fatigue without distracting from inputs |
| P2 | Why ASAH manifesto | A refined 6-facet explanatory diagram | Explain the visual metaphor, not just repeat the A |
| P3 | Footer / transitional dividers | SVG-based scalable six-colour edge patterns | Tiny weight and consistent responsive rendering |

## QA to run before release

1. `npm run build` and `php artisan test --filter=AsahWebsiteTest`.
2. `php artisan route:list --path=play-lab`, then visit `/play-lab` and all four named game routes.
3. Check `/images/visuals/hero-precision.webp` and the six other paths return HTTP 200 with image content types (not an HTML fallback).
4. At widths 320, 375, 390, 768, 1024, 1440 px, verify no horizontal overflow, legible white/navy contrast, usable team form fields, comfortable image crops.
5. Reload with browser cache disabled; test navigating via Livewire to and from the pages.
6. Verify Cube turn gestures, Prism mirror clicks, Shadow rotation, Fold hinges, hints and score persistence after the art changes.
7. In the Real AI Stories archive, visually distinguish real documentation from the *illustrative* brand image in the empty state.
8. Check `prefers-reduced-motion` and keyboard navigation.
9. If using a release workflow that only copies new files, make sure the seven WebP assets are deployed with the Blade/CSS change; do not deploy templates without images.

The code changes are additive to existing brand, training and Play Lab functionality. No database schema changes are needed.
