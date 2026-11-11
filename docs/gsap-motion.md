# ASAH GSAP Motion System

Updated: 12 November 2026

## Why

ASAH is a professional learning website with an unusually geometric, playful identity. Motion should express *alignment, refinement, discovery and mastery* without making training content hard to read or interrupting the games.

This is a deliberately small, reversible system, not a full-page animation theme.

## Dependency and bundle

- GSAP `^3.15.1` from npm; the ScrollTrigger plugin is imported from the same package.
- The existing `resources/js/app.js` remains the sole Vite JS entry. `resources/js/asah-motion.js` is loaded via `import()` only when the current page contains a relevant `data-asah-*` marker.
- All four game engines are left unchanged. GSAP animates the surrounding gallery and victory panels, not cube rotations, ray geometry, shadow matching or fold angles.
- CSS fallback remains present if JavaScript or the optional chunk fails.

## Motion vocabulary

| Surface | Mechanic | Intensity |
|---|---|---|
| Homepage artwork | Slow scale settle + short golden glint | Low |
| Why ASAH hero art | Small image drift and reveal | Low |
| Nothing clicks | Six floating facets converge, crossfade to the crisp image, golden light sweep | Medium, triggered only by visitor |
| Homepage Play Lab gallery | Staggered cards, once when visible | Medium |
| Play Lab lobby | Game cards and progress chips settle into view | Low |
| Game completed | Victory panel enters with restrained back ease | Medium, only on victory |

**Motion is an enhancement, not a reward for completing a skill assessment.**

## Lifecycle and safety

1. The motion module uses `gsap.context(callback, root)` scoped to `#main-content`.
2. `livewire:navigating` triggers `unmountMotion()`; each context and its ScrollTriggers are reverted to prevent detached-node leaks.
3. `livewire:navigated` initialises only the current page. A request token avoids a late dynamic import animating a page the user already left.
4. `gsap.matchMedia()` runs animations only while `(prefers-reduced-motion: no-preference)` matches. Users preferring reduced motion keep ordinary content and the functional CSS before/after interaction.
5. The existing native `asah-kinetic.js` remains the source of truth for `data-state`, button text and accessible live status of the forge. It dispatches `asah:forge-state`; GSAP only reacts to the state.
6. The victory overlays are watched with scoped MutationObservers; no puzzle engine needs to import or call GSAP.
7. All generated illustrations, SVG wordmarks, game controls, routes, and marketing content remain unchanged.

## Test manually

- `npm ci && npm run build` to validate the lockfile, dynamic imports and Vite chunk.
- `php artisan test --filter=AsahWebsiteTest` to verify page hooks, route integrity and the package contract.
- In Chromium at 1440, 1024, 768, 390 and 320 widths, verify the hero does not flash blank or clip its glint into the copy.
- Click `Bring it together`, `Watch it again`, and `See the fragments` repeatedly; the transition must reverse without flicker. Test at different scroll positions and after Livewire navigation.
- Verify four Play Lab cards link to their existing games and all four games remain playable.
- Win Prism, Shadow, Fold and Cube Shift; check the victory cards animate without blocking `Next challenge`.
- Toggle browser's reduced-motion emulation and repeat. It must disable GSAP motion while leaving all buttons functional.
- Try a slow connection / script-blocked browser. Content and games should still work; decorative animations can be absent.
- Check memory/tween counts after many visits via Livewire (no accumulating ScrollTriggers or duplicate listeners).

## Development guidance

- Follow the official [GSAP AI skills](https://github.com/greensock/gsap-skills), particularly gsap-timeline, gsap-scrolltrigger, gsap-performance and gsap-core.
- Do not animate layout-affecting dimensions, text heights or large box shadows on scroll. Prefer transforms and opacity.
- Never add a second broad `[data-reveal]` animation system. Legacy reveal is maintained for non-GSAP elements; opt in through `data-asah-motion`.
- Don't introduce scroll hijacking, auto-scrolling, animation walls, looping hero objects, glitter or continuous confetti.
- Avoid overwriting CSS hover transforms at the end of a tween. Explicitly clear animated inline props.
- Use short sequences rather than nested timeouts. Do not tie visual effects to correctness or scoring rules.

## Rollback

Revert the integration commit or remove `import('./asah-motion.js')` from `resources/js/app.js`, restore CSS/markup if needed, and run `npm run build`. ASAH's gameplay logic does not depend on GSAP.
