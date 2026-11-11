# ASAH Play Lab

Four genuinely interactive puzzles, not training quizzes:

| Experience | Path | Mechanics |
|---|---|---|
| Cube Shift | `/play-lab/cube/index.html` | Full twisty-cube cubie state; slice turns, scrambling, inverse-move hints, best times; 2×2 and 3×3 |
| Prism | `/play-lab/prism/index.html` | Discrete ray casting across a grid, 90-degree reflection from `/` and `\` mirrors, emitter-to-receiver solve test; four puzzles |
| Shadow | `/play-lab/shadow/index.html` | User-controlled 3D orientation of polygonal objects, orthographic silhouette projection, real-time pixel-mask IoU comparison; five forms |
| Fold | `/play-lab/fold/index.html` | Hierarchical 3D hinge transforms of a six-face connected cube net; five foldable panels, undo, four starting challenges |

Entry: `/play-lab/index.html`; `/play-lab` and the legacy `/sharpen` URLs redirect there through Laravel routes. Existing ASAH homepage, navigation, footer and Why ASAH pages link to the Lab.

## Run

No npm packages are required for the games. Their HTML/CSS/JS ships in `public/play-lab`, so any normal Laravel web server will serve them directly. In a development environment:

```bash
php artisan serve
# open http://localhost:8000/play-lab
```

The original branch retains Three.js for other areas. Play Lab intentionally uses native CSS 3D for Cube Shift and custom Canvas projection/math for the other experiences. That keeps it lightweight and avoids remote runtime dependencies. Future Three.js rendering can be swapped in without changing the puzzle-state rules.

## Controls

- **Cube:** click tiles for face turns; drag cube orbit; U/D/L/R/F/B controls, scramble, undo and inverse-history hint; six increasingly difficult challenges.
- **Prism:** click mirrored glass prisms to flip between `/` and `\`; hint highlights one prism from a known valid solution.
- **Shadow:** drag the 3D object, use arrow keys or on-screen buttons; match the projected silhouette to the gold outline. A match above 94% triggers success.
- **Fold:** click face panels to add 30°; Shift-click or right-click to unfold, orbit via drag, and use numbered panel controls. Complete all five 90° hinges to close the cube.

## Persistence

Best times, level completion and solve counts are stored in browser-local `localStorage`, not a global server leaderboard. Everything is optional: no account, tracking pixel, payments or external service required to play.

## Implementation notes

- Puzzle-state logic is deterministic; progression uses score/time only as motivation, never as a claimed IQ or professional skill assessment.
- `public/play-lab/assets/puzzle-math.js` contains the shared geometry primitives.
- All four puzzles use the same six-colour ASAH identity. Gold marks clarity/success.
- Games can be visited independently, and the home page remains about AI training rather than turning into an arcade.
- Canvas fallbacks require modern JavaScript; older browsers may not support module scripts. Keyboard controls are provided on Shadow and Fold, and buttons on all games.
- The earlier `/sharpen` Blade/Three.js files remain in the repository for reference but are no longer routed. They can be deleted after confirmation.

## Verification

- JavaScript source syntax checked with `node --check`.
- Prism: independent ray tracing validated all four canonical routes including decoy mirrors, and ensured all initial states are unsolved.
- Node mocked-DOM smoke run initialized Prism, Shadow and Fold, solved Prism level 1 through three clicks, and closed all Fold hinges.
- The previously verified Cube prototype retained its known turn mechanics.
- Full browser interaction tests were blocked by the current Chromium environment policy. Run Playwright/E2E in a standard developer or CI environment before treating these as production-hardened games.