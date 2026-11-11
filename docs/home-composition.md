# ASAH Home Composition — Hero, Forge and Play Lab

Updated 12 November 2026. This refinement uses the established design system and the seven existing WebP assets.

## Changes
- **Hero**: The geometric illustration is now the sole dominant visual on the right. The previous tiny workshop inset, duplicate logo mark and another copy of the golden slash were visually competing with the generated sculpture. The hero now activates its intended illustrated layout with `as-hero__art--illustrated` and uses a small editorial caption. Actual people and training evidence remain in the lower homepage sections.
- **The ASAH Effect / Nothing clicks**: Replace the unrelated dark floating polygons with the *generated* source image `hero-transformation.webp`, showing fragments converging toward an A, then crossfade on interaction to the sharp, finished `hero-precision.webp`. Retain accessible buttons and a gold light sweep. This is an illustrative visual demonstration, not a functional puzzle or skill test.
- **Play Lab invitation**: Use all four **existing** artworks from `/play-lab` in the homepage itself. Introduce a large Cube Shift tile, smaller Prism and Shadow tiles and a wide Fold tile. All four link via named Laravel routes and retain the shared ASAH header/footer.
- **Responsive**: 12-column mosaic on large screens, two columns on tablet, single column on small mobile. No navigation/engine changes.
- **Performance**: No new generated images or duplicate files. Reuse seven committed WebP assets, lazy-load below-the-fold images and keep the existing primary hero high priority.

## Files
- `resources/views/home.blade.php`
- `resources/views/partials/facet-field.blade.php`
- `resources/views/partials/play-lab-feature.blade.php`
- `resources/js/asah-kinetic.js` (visual interaction only)
- `resources/css/asah/home-refinement.css` (new, imported after visual-assets)
- `resources/css/app.css`
- `tests/Feature/AsahWebsiteTest.php`

## Quality check
Run `npm run build` and `php artisan test --filter=AsahWebsiteTest`. Visit `/` at 1440, 1024, 768, 390 and 320 widths and inspect all three sections; verify no clipping/overflow, visible focus rings, image loading and "Bring it together" / "Watch it again". Click each game from the homepage, verify its native Laravel route and play controls. Test with reduced motion enabled.
