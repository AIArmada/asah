# ASAH Mobile Background Hero — Corrective Layout (12 November 2026)

## Issue confirmed from production mobile screenshot

The original portrait artwork was technically positioned behind the page but retained a **330–540px margin spacer** before the supporting copy, creating the impression of a separate hero image and pushing the primary button off the first screen. The iOS volume overlay in the screenshot also covered part of the headline, so it is not reliable evidence that the text itself was clipped.

## Fix

- Keep the existing responsive `<picture>` (portrait WebP mobile, landscape desktop) and real mobile/desktop copy, no extra image request.
- On mobile (up to 720px), render the art as a fully absolute, non-interactive layer behind the live text: no framed photo, shape clipping or shadow.
- Restore a normal, semantic `.as-hero__copy` wrapper instead of `display:contents` (more reliable on iOS). Keep one H1 and the existing navigation/actions.
- Shorten the gap between the heading and supporting copy to `clamp(122px,39vw,192px)`; the earlier `330–540px` void is removed. Heading, image and primary CTA share the initial phone experience.
- Fade the background at the top and bottom **below the text layer**, so accessibility contrast remains practical. Width-based image sizing avoids cropping the six-colour A.
- Disable GSAP hero entrance on mobile, and override pending reveal opacity so the background appears immediately.
- Desktop layout and animation remain unchanged.

## Verification

Static checks: CSS balance, paths, picture source, all CTA hrefs and source presence. Isolated Playwright (Chromium) layout at 320, 355, 390, 430px with the actual portrait WebP showed no horizontal overflow; primary button bounds were within the visible viewport (y=372–438px in a mock header/layout).

This browser prototype does **not** load the full Laravel runtime or ASAH font stack. It is not a substitute for real Safari QA.

## Manual QA

```bash
npm ci
npm run build
php artisan optimize:clear
php artisan test --filter=AsahWebsiteTest
```

Inspect iPhone Safari (including 320/355/390px CSS widths), Android Chrome, 720px breakpoint and desktop. Verify the actual Sora font wrapping, text contrast, main button visibility without scrolling excessively, no clipping, and navigation back to home with Livewire. Also test reduced-motion and text enlargement.
