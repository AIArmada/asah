# ASAH Play Lab — Native Laravel Integration
Updated 12 November 2026.

## The defect corrected
The former implementation served separate documents from `public/play-lab/`, which created an independent header, background and navigation, plus broken or server-dependent directory/index routes. That directory has been removed entirely.

## Canonical routes
- `/play-lab` — ASAH Play Lab index (`play-lab`)
- `/play-lab/cube` — Cube Shift (`play-lab.cube`)
- `/play-lab/prism` — Prism (`play-lab.prism`)
- `/play-lab/shadow` — Shadow (`play-lab.shadow`)
- `/play-lab/fold` — Fold (`play-lab.fold`)
- `/sharpen` and old `index.html` routes redirect permanently to their canonical pages.

All five pages are native `resources/views/play-lab/*.blade.php` views using `layouts.app`, the existing `partials.site-header` and `partials.site-footer`. The header, typography, light background, responsive container, footer and navigation come from the real ASAH website. Only the inner interactive stage uses an immersive dark panel.

## Asset structure
The legacy `public/play-lab/` directory was deleted (important: it otherwise conflicts with a Laravel route on common Nginx/Apache configurations).
- `public/assets/play-lab/{cube.js,common.js,prism.js,shadow.js,fold.js,puzzle-math.js,integration.js}`
- `public/assets/play-lab/{cube-scoped.css,lab-scoped.css}`
- `resources/css/asah/play-lab-pages.css` (shared ASAH page styling via Vite)

Game styles are scoped to `.as-playlab-app` to prevent global rules from replacing ASAH's page header and footer. Each engine is loaded on its own route; no costly game engine is bundled into the regular homepage.

Cube's sound toggle was moved into the actual game area. The existing game control IDs, puzzle algorithms, hints, scores, achievements and browser storage are preserved.

## Navigation and lifecycle
All hub cards, homepage feature cards, cross-game links, breadcrumbs, and historical links now point to named Laravel routes. The game pages use full-page navigation (not Livewire SPA interception) when leaving via the shared ASAH header/footer, preventing old canvas animation loops from surviving after departure.

## Deployment
```bash
git fetch origin && git switch sharpen && git pull --ff-only origin sharpen
npm install && npm run build
php artisan optimize:clear
php artisan route:list --path=play-lab
php artisan test --filter='Play Lab|playable ASAH puzzles|historical Play Lab'
```
Check deployment tooling removes previously deployed `public/play-lab/` files; the repository no longer contains them. Remove that old folder manually on a deployment that does not delete stale static files.

## Quality gate
Verify all five canonical pages respond 200 and share the real header/footer, four levels/game engines work on desktop and mobile, old HTML paths redirect to canonical URLs, and no homepage CSS is affected. Verify keyboard controls and touch rotation/folding with a real browser. Server-side feature tests were updated; CI/browser results require running in the project environment.
