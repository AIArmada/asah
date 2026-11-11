# ASAH Play Lab integration — Design System v1.1
This chapter follows the approved `design.md`: navy foundations, six purposeful cube colours, the selected faceted A, readable copy and a clear path back to AI training.
## Architecture
- Main Laravel site retains its existing Blade layout, header, footer, Vite and Livewire navigation.
- `resources/views/partials/play-lab-feature.blade.php` is the homepage chapter. `resources/css/asah/play-lab-feature.css` styles it. No course/training availability is fabricated.
- Four puzzle engines remain intact in `public/play-lab/` to keep heavy game code off the marketing app bundle. Each HTML page uses the same real ASAH logo and a unified header/menu/footer plus a cross-game switcher.
- `public/play-lab/assets/brand.css` is the shared visual bridge. The dark play area is intentional, like opening an immersive theatre from the light editorial main website.
- `public/play-lab/assets/integration.js` reads existing local-only game records and powers progress on the homepage, lobby and game switchers. No new cookie, database or leaderboard is introduced.
## Quality and safeguards
1. Landing route: `/play-lab` → `/play-lab/index.html`. Keep historical `/sharpen` redirect.
2. Original four game control IDs, puzzle algorithms, hints, timers, and completion storage must not change during styling work.
3. Prefer the real production vector `/images/brand/asah-logo-reverse.svg`, not typographic imitation or a generic icon.
4. Test all four games on mouse, keyboard and touch; especially Cube (2×2/3×3), Prism, Shadow, Fold. Navigation must not obstruct canvas gestures.
5. Run `php artisan route:list`, `npm run build`, `php artisan test` and Playwright on desktop/mobile in CI before release.
6. The six colours are an independent ASAH design metaphor; no Rubik's trademark affiliation.
7. Copy stays playful and experiential: none of these puzzles are advertised as intelligence tests or AI proficiency assessments.

## Automated regression checks
The existing `AsahWebsiteTest.php` now verifies the approved vector lockup, shared game styles/scripts, site links and consistent footer in every puzzle document. Game engines should be tested in a browser separately; the GitHub commit status did not expose an automated CI run at integration time.
