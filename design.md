# ASAH — Website Design System & End-to-End Redesign Playbook

> **Status:** Authoritative product design specification (implementation-aware) · **Version:** 2.0 · **Updated:** 12 November 2026  
> **Website:** https://asah.masyuk.com/  
> **Approved visual anchor:** owner-selected faceted A reference (retained in the original handoff); **repository SVG master:** `public/images/brand/asah-logo-stacked.svg`  
> **Purpose:** Maintain one coherent ASAH identity, site and Play Lab, with practical AI training and genuinely playable puzzles. Keep real content, working routes and accessibility intact.


> **Implementation reference:** `sharpen` branch, reviewed against commit `d8bb5d0` (12 November 2026). This document specifies the intended experience; source code and tests determine what is *actually implemented*. Do not equate a committed feature with a browser-tested or production-verified feature.
>
> **Companion implementation notes:** [`docs/precision-play.md`](docs/precision-play.md) and [`docs/play-lab.md`](docs/play-lab.md). **Repository:** https://github.com/AIArmada/asah/tree/sharpen.

### How to use this document

- **Sections 0–25** preserve the original comprehensive design handoff, updated where source code supersedes earlier assumptions.
- **Sections 26–32** are the November 2026 addendum: Precision × Play, all four games, the ASAH Effect, actual file ownership, responsive/accessibility contracts, QA and development priorities.
- **Brand intent takes precedence over decorative convenience; route definitions and live data take precedence over old snapshots.** The owner-approved logo is not a suggestion to redesign the mark.
- **Status words:** *Implemented* = the code exists on `sharpen`; *Specified* = design intent, not necessarily implemented; *Unverified* = needs hands-on, automated or production QA. Avoid turning design aspirations into deployment claims.

---

## 0. Non-negotiable brief

ASAH is a practical AI learning brand for people and organisations doing real work. Its existing positioning—**People × AI × A brighter tomorrow**—should remain the strategic north star. The chosen logo is the visual source of truth: a **sharp, faceted A**, composed from the **six standard Rubik's Cube colours**, crossed by a brilliant diagonal sharpening slash, above a dark navy lowercase `asah` wordmark **with no period**.

The website must feel deliberately designed, not assembled from default SaaS/AI landing-page templates. It must combine:

1. **Precision:** sharp geometry, intentional edges, excellent alignment, clear decisions.
2. **Possibility:** vibrant colour, confident motion, curiosity, fresh thinking.
3. **Practice:** practical exercises, real work, outcomes and useful next steps.
4. **Humanity:** actual people and their context, meaningful copy, warmth without childishness.
5. **Trust:** legibility, accessibility, real evidence, honest content states and working interactions.

**Core creative platform: `SHARPEN YOUR EDGE.`** This is a design concept, not an instruction to replace every current headline or the established tagline. It translates the Malay word *asah* into a visual and experiential metaphor: capability is sharpened through repeated practice. The six facets speak to interconnected skills and a solvable challenge, rather than merely decoration. The diagonal light represents the moment practice produces clarity.

**One-sentence creative ambition:** *A lively editorial learning experience where geometric precision meets real people, and each interaction makes the visitor's next step clearer.*

**Absolutely avoid:** robot heads, anonymous glowing brains, holographic interface wallpaper, generic purple-blue gradients, gratuitous glassmorphism, all-rounded pastel cards, fake social proof, invented session dates, performative AI slogans, flashing gradients and excessive animated particles.

---

## 1. Audit of current live site and migration boundaries

### 1.1 Historical site snapshot (11 November 2026) and updated source review (12 November 2026)

| Existing route | Confirmed purpose and content | Design response |
|---|---|---|
| `/` | Homepage with practical AI proposition, training/team/story paths, a four-game Play Lab feature, the ASAH Effect, and sessions driven by data. The 11 Nov snapshot showed no open public sessions; this is **not** a permanent availability claim. | Preserve substantive narrative; use Precision × Play geometry and truthful real-time content states. |
| `/courses` | Livewire-backed catalogue. The 11 Nov public snapshot showed **0 published programmes**; availability can change. | Keep data-driven cards, filtering and honest empty/loading/error states. Never fabricate a course or session. |
| `/why-asah` | Brand rationale, human judgement, beliefs, reflection prompts, four-step method, and a Play Lab invitation. | Express the colour/geometry story with strong editorial copy; do not reduce it to icon captions. |
| `/past-trainings` | Dynamic training-story archive; show records when present and an honest archive-in-progress state when empty. | Editorial story gallery with verified photography and permissions. No invented proof. |

**Source-verified additions (12 November 2026):** `/for-teams` is a working team-enquiry pathway; `/play-lab` is a native Laravel page with `/play-lab/cube`, `/play-lab/prism`, `/play-lab/shadow` and `/play-lab/fold`; existing `/sharpen` redirects to `/play-lab`. Course details, checkout, order confirmation, story details and privacy also have routes. The homepage now contains a Play Lab feature and an interactive ASAH Effect. Do not infer published-course counts or currently open sessions from older snapshots. Existing site and puzzle pages **must share the same ASAH header/footer**.

**Audit limitations:** The original specification began as a public-web review. The 12 Nov update examined the `sharpen` source tree, route definitions, layouts, styles and game documentation, but **did not validate the deployed app, database state, build, Laravel test suite, visual regressions, or image rights**. Confirm all of those before calling an implementation production-ready.

### 1.2 What to preserve

- Brand message: *People × AI × A brighter tomorrow*.
- Clear promise: practical learning for work; no technical background required as a general invitation, where applicable to actual programmes.
- Human-centred conviction: better capability and judgement matter more than mere access to tools.
- Both audiences: individuals and teams/organisations.
- Existing reflection questions and the four-step ASAH method (can be refined in presentation, not quietly eliminated).
- Real-work narrative and story archive as a credible future proof layer.
- Existing URLs, current content records, metadata, accessible labels and SEO equity.

### 1.3 What must change

- **Brand mismatch:** replace any old mark, period-bearing wordmark, unrelated motifs, or inherited colours with the selected logo system.
- **Visual repetition:** pages should not all be variations of the same generic hero + heading + cards.
- **Navigation ambiguity:** make Why ASAH, individual training, team training and real stories immediately discoverable.
- **Empty-list dead ends:** visitors need a useful next action when courses or sessions are unavailable.
- **Visual proof:** show real outcomes and authentic workshop photography *when those assets exist and consent is verified*.
- **Copy hierarchy:** retain a developed narrative; do not shorten every paragraph merely to fit cards.
- **Mobile experience:** deliberate type, section rhythm, semantic priorities and non-overflowing graphics.
- **Accessibility/performance:** motion controls, responsive image handling, contrast and measurable experience budgets.

---

## 2. Brand platform and concept logic

### 2.1 The metaphor

**The A is the challenge.** Its coloured, differently angled facets represent separate abilities, perspectives and problems that appear complex at first. **The six Rubik colours are the ingredients.** Progress comes from recognising patterns, practising deliberate moves and solving more efficiently. **The brilliant diagonal slash is the sharpening action.** Its light is earned through practice, not magical AI. **The navy wordmark is the anchor:** straightforward, serious, readable and stable.

Make this metaphor readable *without explaining it on every page*. It may be explained once, elegantly, on Why ASAH or in an optional short visual essay.

### 2.2 Brand personality sliders

| Trait | Target | Implication |
|---|---|---|
| Expressive ←→ restrained | 65% expressive | Surprising layouts, selective colour, strong editorial rhythms. |
| Playful ←→ authoritative | 55% authoritative | Optimistic and friendly without toy-store styling. |
| Futuristic ←→ relatable | 70% relatable | Real people and work before spectacle. |
| Decorative ←→ functional | 75% functional | Graphics reinforce content and direction. |
| Formal ←→ conversational | 65% conversational | Helpful, polished language with few slogans. |

### 2.3 Voice and wording

Prefer **clear action verbs**: understand, try, sharpen, decide, improve, create, question, apply, practise. Make concrete offers. Use longer sentences when they carry meaningful explanation, and short lines when they create editorial emphasis. Avoid universal promises such as “master AI in one day,” “100× faster,” “guaranteed transformation,” or unsupported quantified success.

**Priority language:** English matches the current site. The architecture should allow Bahasa Melayu later without changing the logo or hard-coding copy into image files. Do not mix language conventions arbitrarily inside a page.

---

## 3. Logo system — exact design to honour

### 3.1 Approved source

The owner-approved image from the original design handoff remains the **visual reference** (not committed as an asset in this repository). The current repository vector is `public/images/brand/asah-logo-stacked.svg` (plus related variants listed below). The reconstruction is an approximation of the original PNG lighting and requires owner review before final sign-off. It shows:

- Tall open triangular A with a flattened/precisely trimmed apex.
- Left-side yellow/orange/red facets; right-side vivid blue/green facets.
- Silver-white lower-left/diagonal region and crisp internal seams.
- Strong, bright, rising slash extending beyond the right leg.
- Dark navy, thick, lowercase `asah` wordmark; **no terminal dot**.
- White background; luminous highlights and controlled dimensionality.

**Do not distort this logo into a rounded A, a cube, a play button, a sunrise, or an abstract swoosh.** Such ideas were explored and explicitly not chosen.

### 3.2 Production assets required

**Updated 12 Nov 2026:** The repository contains `public/images/brand/asah-logo-stacked.svg`, `asah-logo-horizontal.svg`, `asah-mark.svg`, `asah-wordmark.svg`, `asah-logo-reverse.svg`, and `asah-logo-monochrome.svg`; `public/images/brand/asah-icon-512.png` also exists. These are source assets, not proof of formal brand-owner approval or perfect raster-to-vector fidelity. Inspect them visually, compare to the original selected image and validate each tiny-size export. The prior handoff's `assets/` paths were package-local and **must not be used as live web paths**.

A reconstructed, **editable vector master is stored in the repository** with separately editable A facets, slash/highlights and wordmark (`public/images/brand/asah-logo-stacked.svg`). Avoid blindly auto-tracing or replacing this with a raster embed. Check every corner, intersection, interior cutout and stroke at 400% magnification. No clipping, ragged anti-aliasing, uneven facet joins or glow artifacts.

Create and review these exports:

| Asset | Requirement | Where used |
|---|---|---|
| `public/images/brand/asah-logo-horizontal.svg` | A to left, authentic wordmark right; optically balanced | Desktop header; partner graphics |
| `public/images/brand/asah-logo-stacked.svg` | Closest to approved original | Hero, closing CTA, official brand use |
| `asah-mark.svg` | A and slash only, no wordmark | Favicon, social avatar, loader, accents |
| `asah-wordmark.svg` | Navy text only; `asah` not `asah.` | Dense layouts and contextual headings |
| `public/images/brand/asah-logo-reverse.svg` | Accessible light/colour-correct version | Dark navy sections |
| `public/images/brand/asah-logo-monochrome.svg` | Single-colour simplified paths | Tiny sizes, engraving, print |
| PNG WebP/AVIF derivatives | Transparent, high-resolution, correctly sized | Fallback/sharing; raster-only channels |
| `favicon.svg`, ICO/PNG 32/48/180/192/512 | Tested at tiny dimensions | Browser and PWA |

**Critical:** the white facet disappears against white if unbounded. Preserve separation with neighbouring coloured facets and minimal neutral edging where needed. Do not put a heavy black outline around the entire A.

### 3.3 Clear space, minimum sizes, scaling

- Let `x` equal the width of the A's interior triangular negative-space opening at mid-height. Keep at least **0.5 × x** empty around the complete lockup, including the slash tip. Prefer `1 × x` for hero use.
- Minimum horizontal lockup width **132 CSS px**, conditional on manual small-size legibility review; use the simplified mark at 24–40 px.
- Full stacked lockup only at widths that allow both the light slash and the wordmark to read cleanly; normally **180 CSS px+**.
- Never independently scale, stretch or relocate the golden slash. It is part of the master symbol.
- Never apply a generic CSS drop shadow to the entire raster logo; its lighting must be authored in the artwork.
- Avoid placing the full six-colour logo over six-colour backgrounds. Use a near-white plane or the approved reverse lockup.

### 3.4 Logo animation

Default logo **static**. Optional 1.0–1.4 s intro *once only* on intentional brand moments: a thin highlight follows the slash from left to right while individual facets stay stable. The logo must never spin like a cube, continuously shimmer, or flicker. Reduced-motion users see the static mark. Do not hide meaningful page content while a logo animation plays.

### 3.5 Meaning of the six colours

The six base colours represent the **standard Rubik's Cube faces**: blue, red, orange, yellow, green and white. This is a conceptual palette, **not** an instruction to claim any official endorsement, affiliation, or licensed Rubik's branding. Do not place the Rubik's trademark/logo on the site without clearance.

The logo may contain darker/lighter facets, navy letters and silver highlights: those are **shades and neutrals**, not extra brand colours.

---

## 4. Colour design system

### 4.1 Philosophy: a restrained interface, colourful intelligence

The logo owns the full spectrum. The UI **does not** display all six colours in every card or section. Each chapter may spotlight one colour while navigation, long-form reading, controls and typography remain consistent. Use colour to distinguish **meaning, focus and progression**; do not assign arbitrary colours to random elements.

Recommended average visual distribution across a full page (not a pixel-level constraint):

- 65–75% white/soft neutral.
- 15–22% navy and other dark structural areas.
- 5–12% focused blue/red/green/orange/yellow accent regions and illustrations.

The hero can be more expressive; subsequent sections should breathe.

### 4.2 Tokens

These are **proposed production UI approximations** based on the chosen image. The vector artist must reconcile exact facets from the final master logo. Classic cube colour values vary across manufacturers; **the six hues and their semantic roles are fixed, while hex values remain design tokens**.

| Token | Hex | Role | Text guidance |
|---|---|---|---|
| `navy-950` | `#0B1D45` | Main headings, body strong, primary buttons, deep sections | White text works |
| `navy-800` | `#0D2E62` | Header/footer layers, deep surface | White text works |
| `blue-500` | `#126BEB` | Leading energetic accent, focus candidates, charts | White text meets ~4.85:1 at specified hex; verify states |
| `blue-700` | `#1259C9` | Blue CTA on white, active links | White text meets ~6.37:1 |
| `red-500` | `#E91428` | Bold visual accent, not default error/CTA | White text ~4.57:1; use with care |
| `orange-500` | `#FF821C` | Warm visual energy, tags, illustration facets | **Use navy text**, not white small text |
| `yellow-400` | `#FFD329` | Light slash, sparks, featured panels | **Use navy text**, not white |
| `green-500` | `#12B93F` | Growth and positive capability illustrations | **Use navy text**, not white |
| `green-700` | `#167C43` | Accessible green links/labels | White text ~5.25:1 |
| `cube-white` | `#FFFFFF` | Sixth cube colour / whitespace | Needs bordering/negative-space on white |
| `surface-0` | `#FFFFFF` | Base surface | Navy text |
| `surface-50` | `#F7FAFF` | Alternate panels | Navy text |
| `surface-100` | `#EEF3FA` | Controls, selected panels | Navy text |
| `line-200` | `#D7E1EF` | Separators and borders | Not body text |
| `muted-700` | `#334361` | Secondary body copy | Readable on white |
| `blue-900` | `#0B438E` | Dark blue interaction/background | White text works |

**Contrast warning:** Orange, yellow and bright green are not viable white-on-colour body-copy surfaces at their base hues. Do not use those pairings merely because they look cheerful. For body copy, aim for WCAG AA 4.5:1, including button labels; large text minimum 3:1. All colours must be retested after implementation, especially opacity blends, gradients and hover states.

### 4.3 Colour roles by narrative

- **Blue:** initial capability, discovery, tools, direction; primary digital-navigation accent.
- **Yellow:** the *aha* moment, clarity, insight; use sparingly as the slash/attention highlight.
- **Orange:** initiative and doing; invitations to act and workshops.
- **Red:** challenge, friction, intensity; never imply an error unless in a real error state.
- **Green:** improvement, practice, progress; learning results and credible progress cues.
- **White:** openness, human possibility, space to think; not a sixth bright stripe.
- **Navy (neutral):** trust, structure, reading, conversion; can surround six cube colours.

### 4.4 Suggested CSS foundation

```css
:root {
  color-scheme: light;
  --asah-navy: #0B1D45;
  --asah-navy-800: #0D2E62;
  --asah-blue: #126BEB;
  --asah-blue-strong: #1259C9;
  --asah-red: #E91428;
  --asah-orange: #FF821C;
  --asah-yellow: #FFD329;
  --asah-green: #12B93F;
  --asah-green-strong: #167C43;
  --asah-cube-white: #FFFFFF;
  --asah-text: #0B1D45;
  --asah-text-muted: #334361;
  --asah-bg: #FFFFFF;
  --asah-surface: #F7FAFF;
  --asah-surface-raised: #EEF3FA;
  --asah-border: #D7E1EF;
  --asah-focus: #1259C9;
  --asah-shadow: 11 29 69;
}

:focus-visible {
  outline: 3px solid var(--asah-focus);
  outline-offset: 3px;
}
```

### 4.5 Gradient constraints

Prefer sharp facets with **controlled internal shading** to full-section rainbow gradients. Allowed high-polish accents:

- `blue highlight`: cobalt → azure, **within blue family**.
- `sharpening light`: white → yellow → orange; used as luminous material, not text background.
- `warm facet`: yellow → orange → red; constrained to emblem-derived geometric shapes.
- `growth facet`: green shadow → green light.

Do not introduce purple or pink as a seventh brand colour. Where RGB lighting yields subtle transitional tints, that is material rendering, not a new token.

---

## 5. Typography and reading system

### 5.1 Recommended type pair

- **Display:** **Sora**, 600/700/800 for confident, contemporary geometry. Use sparingly in very large sizes; tune optical tracking.
- **Body/UI:** **Inter**, 400/500/600/700 for excellent legibility at all sizes.
- **Optional expressive numeric style:** Sora 700 for chapter numbers, `01 / 02`, event dates and outcome labels.
- **Fallback:** `ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif`.

Verify licensing and **self-host WOFF2 subsets** if approved. Avoid more than two families. Do not use the text font to recreate the trademarked custom wordmark: keep it artwork.

### 5.2 Responsive type scale

| Element | Desktop typical | Mobile typical | Leading |
|---|---:|---:|---:|
| Display hero | `clamp(3.25rem, 5.2vw, 5.75rem)` | 2.6–3.25rem | 1.00–1.09 |
| H1 interior | `clamp(2.75rem, 4vw, 4.8rem)` | 2.25–2.75rem | 1.06–1.14 |
| H2 | `clamp(2.2rem, 3.2vw, 3.65rem)` | 1.85–2.4rem | 1.09–1.18 |
| H3 | 1.5–2rem | 1.3–1.65rem | 1.2–1.3 |
| Intro paragraph | 1.15–1.35rem | 1.06–1.15rem | 1.55–1.7 |
| Body | 1.0–1.125rem | 1rem | 1.65–1.8 |
| Small UI | .875–1rem | .875–1rem | 1.4–1.55 |
| Editorial kicker | .75–.85rem uppercase | .75–.8rem | 1.2–1.4 |

- Maximum long-form paragraph measure: **62–72 characters** (roughly 62–72ch); no stretched full-width prose.
- Avoid all-caps body text. Kicker labels can have `letter-spacing: .08em`.
- Use typographic emphasis to make writing *more readable*, not to replace explanations with slogans.
- No orphaned one-word lines when preventable; apply `text-wrap: balance` on headings, `pretty` on body as a progressive enhancement, and editorially review actual wraps.

### 5.3 Copy and layout partnership

Each major section should include **(a) an idea, (b) its human meaning, (c) what the user can do with it**. A full-sentence explanation often deserves room beside the image. Do not compress 100 words of useful clarity into three generic icons.

---

## 6. Grid, rhythm, surfaces and shape language

### 6.1 Grid and breakpoints

- Overall content max width: **1280px**; main reading columns 720–800px.
- Desktop layout: **12-column grid**, 24px gutters.
- Tablet: 8 columns; mobile: 4 conceptual columns (implemented with CSS grid/flex as appropriate).
- Outer padding: mobile `20px` (16px on very small devices), tablet `32px`, desktop `48–80px` depending on viewport.
- Breakpoints to test: 320, 375, 390, 430, 768, 1024, 1280, 1440, 1920 CSS px. These are test targets, not a requirement to create nine separate CSS breakpoints.
- Desktop typical section space 96–144px; mobile 60–88px. Dense sequences may use 48px when intentional.

### 6.2 Spacing tokens

`4 / 8 / 12 / 16 / 24 / 32 / 40 / 48 / 64 / 80 / 96 / 128` px. Use design-system aliases for section, gap, card and control space; do not spread arbitrary values through components.

### 6.3 Shape language — critical identity transfer

This brand is **faceted, not bubbly**. Use:

- Large angled panels that echo the A's geometry (one purposeful cut, not random polygons).
- Crisp diagonal masks, clean cutouts and anchored slash motifs.
- Horizontal composition that alternates precise grid with one controlled break of the grid.
- Moderate control radii (buttons ~10–12px, cards ~14–18px) for usability, while feature graphics stay sharply faceted.
- 1px neutral keylines, selective navy blocks, and **very restrained** elevation.
- Decorative 6-facet or 3×2 tile arrays *only* where they convey skills or sequences; don't fake a physical cube across the whole site.

Avoid uniformly pill-shaped everything; no gratuitous circles around every icon; no repeated identical gradient cards.

### 6.4 Page chapter rhythm

A strong page alternates:

1. expressive, branded opening;
2. calm reading chapter;
3. one graphic/data/photographic moment;
4. practical decision interaction;
5. clear CTA.

Vary layout grammar by page. The same design system is not the same layout everywhere.

---

## 7. Photography, illustration and iconography

### 7.1 Photography direction

ASAH is about **real work, real people**. Prefer candid Malaysian/regionally relevant training situations: participants discussing, hands on laptops, an instructor facilitating, real collaborative work, meaningful close-ups of notes/screens that do not reveal private data.

Existing homepage hero asset presents a professional woman and Kuala Lumpur skyline with a light trail. It may be retained **if approved and licensed**, with its dark navy atmosphere providing a useful bridge to the new logo. Its role must be grounded in ASAH's story—not merely a decorative tech model. Avoid synthetic workshop imagery being presented as photographic evidence of delivered sessions.

Art direction:

- Natural gesture, authentic expressions, subject not staring at camera in every frame.
- Human skin tones preserved. Subtle cool navy in shadows and warm amber sunlight; avoid over-saturation.
- Realistic workplaces; no meaningless holograms superimposed over faces.
- Crop with copy-safe negative space. Maintain multiple art-directed crops for desktop and mobile.
- Use sharp triangular/diagonal photo masks for **one high-impact use per chapter**, not every image.
- Use good alt descriptions for informational photos; empty alt for purely decorative images.

### 7.2 Graphic language

Create a **Facet Library** consisting of 6–10 reusable, abstract, hand-designed vector assets based on the approved A geometry:

- `Facet / Split`: overlapping sharp planes used for visual transitions.
- `Facet / Progression`: 3-step or 4-step directional facets.
- `Facet / Six`: six-colour organised skills system, not random rainbow strips.
- `Facet / Reveal`: white negative space cut through a coloured plane.
- `Facet / Light`: static diagonal luminous accent for a key proof or CTA.
- `Facet / Frame`: photo mask with restrained colour border.

Every graphic must survive at least one **monochrome/high-contrast variation** or have an accessible equivalent. Decorative motifs must not obstruct live text.

### 7.3 Icons

One consistent optical family—simple geometry, 1.75–2px stroke at 24px, occasionally one solid facet as emphasis. Do not mix emoji, outline icons, full-colour clip art and pseudo-3D stock icons. Illustrate outcomes where helpful; icons are not replacements for substantive copy.

---

## 8. Motion, interactions and behavioural language

**Motion principle:** a skill improves through *one clear move*. Motion should be directional, purposeful and brief.

| Interaction | Specification | Reduced motion |
|---|---|---|
| Page content reveal | 220–380ms, small y-offset 12–18px, opacity | Instant |
| Card hover | 160–220ms translateY -3px or subtle outline | No translation; show underline/border |
| Button | 140–180ms colour/border/arrow movement ≤4px | Instant colour state |
| Facet assembly in hero | Optional 700–1100ms stagger on initial load **only**, not blocking text | Static final composition |
| Slash highlight | Optional one-pass sheen 850–1300ms on hero illustration | No sheen |
| Sticky nav | Surface change 160ms, no aggressive shrinking | Instant |
| Accordions | Native details or height animation ≤250ms; maintain focus | Instant |
| Anchor navigation | Respect prefers-reduced-motion | No smooth scroll |

No autoplay background videos with unmuted audio. No scroll-jacking, endless cube spinning, blinking sparkles or cursor-following decoration. `prefers-reduced-motion: reduce` must be applied globally.

---

## 9. Information architecture and navigation

### 9.1 Recommended sitemap

```text
/
├── /courses                         AI Training catalogue [existing]
│   └── /courses/{slug}              Course detail [when records exist]
├── /for-teams                       Team/organisation pathway [implemented]
├── /why-asah                        Our belief and method [existing]
├── /past-trainings                  Real AI Stories [implemented]
│   └── /past-trainings/{event:slug}  Story detail [implemented]
├── /play-lab                        Native ASAH Play Lab [implemented]
│   ├── /play-lab/cube               CUBE SHIFT [implemented]
│   ├── /play-lab/prism              PRISM [implemented]
│   ├── /play-lab/shadow             SHADOW [implemented]
│   └── /play-lab/fold               FOLD [implemented]
├── /sharpen                         Permanent redirect to /play-lab
├── /privacy                         Privacy policy [implemented]
├── /sessions or existing event URLs Future sessions listing [only if supported]
├── /contact or section/form         Help me choose [optional]
└── legal/privacy/terms              As required by actual collection/data use
```

**Preserve public route aliases and add 301 redirects only if a URL is intentionally replaced.** Use structured content records when they exist; do not create dummy courses or stories to fill the UI.

### 9.2 Primary navigation

Desktop: left **horizontal ASAH lockup**, `Play Lab` · `AI Training` · `For Teams` · `Why ASAH` · `Real AI Stories`, followed by the **Find my training** CTA. All these routes currently exist. Do **not** create a second Play Lab header or duplicate navigation inside games; game pages inherit the same site shell.

- Use a true active-page state and `aria-current="page"`.
- Keep top navigation readable against both a white page and dark hero; use an intentional solid/near-white header rather than a transparent logo over chaotic art.
- On mobile: mark left, accessible menu toggle right; opened panel shows all navigation and the primary CTA, with scroll lock, Escape dismissal and focus management.
- `Upcoming Sessions` must not occupy the main nav when there are no upcoming sessions. Offer programme discovery, team contact or notifications instead.

### 9.3 CTA hierarchy

| Tier | Style | Typical labels | Constraint |
|---|---|---|---|
| Primary | Navy fill / white text | `Explore AI training`, `Find my next step`, `Discuss team training` | One main goal per content chapter |
| Secondary | Outlined navy or strong blue text | `See how ASAH works`, `Read real AI stories` | Still looks clickable |
| Tertiary | Text + arrow | `Explore the approach` | Avoid using as only CTA for high-value actions |
| Contextual | In-form or within course card | `View programme`, `Enquire`, `Join waitlist` | Must reflect real availability/status |

Do not place three equally weighted CTAs next to each other. Button labels should describe a true destination/action; avoid generic `Learn More` repeated across the page.

---

## 10. Reusable component inventory and contracts

All components have desktop, tablet, mobile, hover, focus, disabled/loading, empty and error treatments as relevant. Create implementation stories and visual fixtures for each.

### 10.1 Site shell

- `SiteHeader`: accessible navigation, dark-on-light by default; responsive drawer.
- `SiteFooter`: logo, small positioning paragraph, Training/Company/Stories/Contact/legal links, email, legitimate subscription only if backend exists.
- `AnnouncementBar`: optional, only for real upcoming sessions/updates, dismissible; does not become permanent marketing noise.
- `SkipLink`: visible on keyboard focus; directs to `#main`.
- `Breadcrumbs`: programme and story detail pages; not essential on home.

### 10.2 Identity and editorial primitives

- `BrandLogo` variants stacked/horizontal/icon/reverse.
- `FacetIllustration` with finite approved compositions, no random inline polygon generation.
- `SectionIntro`: kicker, headline, full explanation, optional contextual action.
- `EditorialSplit`: text and photo/graphic, robust order swapping.
- `ColourChapter`: neutral, deep navy, blue-tinted, warm accent; no rainbow all at once.
- `PullQuote`, `KeyIdea`, `ProcessStep`, `BeforeAfter`, `OutcomeProof`.
- `InPageAnchorNav` for very long Why ASAH only; optional on desktop.

### 10.3 Product and proof primitives

- `LearningChallengeCard`: task/problem category, sample relevance, CTA to filtered courses or recommendation action. **Category is not a fabricated course.**
- `CourseCard`: dynamic title, audience, format, level, duration, availability status, genuine thumbnail, one obvious CTA. Omit fields not known.
- `CourseFilters`: category, format, audience, level when data supports those facets; query-string-persisted, resettable and keyboard-accessible.
- `SessionCard`: real date/time/timezone, location/online, availability, CTA tied to actual registration, no invented urgency.
- `StoryCard`: real workshop imagery if permitted, category, client/sector if publishable, one meaningful observed detail, real link.
- `EmptyState`: warm, specific explanation and useful next action; do not invent records.
- `NewsletterForm` / `ContactForm`: implement only with actual server handling, consent and retention policy.
- `FAQAccordion`: accessible native button/details patterns; hidden content remains discoverable.

### 10.4 Form standards

Inputs 44–48px minimum touch target, visible labels (not placeholder-only), useful helper text, required marker, inline validation after interaction, safe error summary, working submission success. Use server-side validation, CSRF, bot protection where appropriate, rate limiting, no storing sensitive work samples by default. Give `email` or enquiry field a real destination; do not simulate a submission with a toast.

### 10.5 Empty-state examples

**Courses empty**

> **Your next skill is worth exploring.**  
> We're preparing our next set of practical AI programmes. Tell us what kind of work you'd like to improve and we'll help you find a sensible starting point.
>
> `[Ask for guidance]` `[Talk to the team]`

**Sessions empty**

> **No public sessions are open right now.**  
> You can still explore what ASAH teaches, or ask about a session for your team.
>
> `[Explore training]` `[Enquire for my team]`

**Stories empty**

> **The stories are being gathered.**  
> We are documenting real sessions and the lessons people carried back into their work. In the meantime, see how the ASAH method works.
>
> `[Discover our approach]`

These are **suggested copy**, not claims that any waitlist or contact response guarantee exists. Only advertise notifications if a working signup flow exists.

---

## 11. Homepage (`/`) — detailed storyboard

**Primary job:** In under ten seconds a visitor should understand *what ASAH helps them do*, *whether it suits them*, and *where to go next*. The page also needs emotional depth and a memorable visual experience. Do not limit total page length arbitrarily; every section must earn its place.

### H01 — Hero: “work better, sharper”

**Layout desktop:** 12-column split. Text spans 6–7 columns. Right visual spans 5–6 columns. Distinctive faceted A illustration/real-person photography composition within a restrained navy/white setting; logo **not** a billboard that displaces the actual message. Alternate full-bleed navy hero with controlled white text if contrast and art direction work. **Mobile:** text → actions → image; no fixed-height hero that crops headings or buttons.

- Eyebrow: `PRACTICAL AI TRAINING FOR REAL WORK`
- H1: **Work better with AI.**  
  Secondary line: **Sharpen what you can do.**
- Supporting copy (draft): *AI changes the way we work. But knowing which tool to open is only the beginning. ASAH helps people build the judgement, confidence and practical skills to use AI on the work in front of them—through guided practice, useful examples and room to ask real questions.*
- Primary CTA: `Explore AI training` → `/courses`.
- Secondary CTA: `Bring ASAH to my team` → `/for-teams` if live, otherwise team section or direct contact.
- Supporting line: `Real work. Practical skills. Human judgement.`
- Visual idea: **the approved A appears as an architectural faceted plane**, cutting through a candid training/work photo or forming a 3D abstract focal point. Use only one bright spectrum moment; text remains clean.

Avoid rendering a huge logo and enormous hero slogan at the expense of what the site actually offers.

### H02 — The work reality / problem recognition

A calm, white editorial section. Headline: **The work is changing. The need to think clearly isn't.** Write 2–3 considered paragraphs about everyday workload, uncertainty, experimentation, judgement and responsible AI usage. Then show real work challenges in an asymmetric two-column arrangement:

- Too much information, not enough clarity.
- Writing, analysis and everyday work taking too long.
- New tools appearing faster than teams can adopt them.
- Good ideas not becoming repeatable workflows.

Each challenge links to a relevant category *if it exists*, otherwise to the guidance/contact path. Distinguish conceptual need categories from available programmes.

### H03 — The six facets of capability

This is the **signature graphic moment**: a precise six-part faceted composition derived from the A; **use exactly the six cube face colours**. It is an editorial model of learning, **not** a claim that six official courses exist.

**Proposed capability lenses:** `Think` · `Research` · `Create` · `Analyse` · `Decide` · `Apply`. Validate these against the actual ASAH curriculum before public launch. On desktop, arrange in a striking 3×2 facet matrix with a serious explanation beside it; on mobile, a readable vertical list with tiny facet chips, not six miniature panels that require zoom.

Suggested headline: **Six colours. Many possibilities. One skill at a time.** Explain the Rubik-inspired model in plain language and connect it to the name ASAH: the point is not solving a toy but improving decisions with practice.

### H04 — What changes after useful training

A white or very pale blue section with three substantial outcome essays, not an icon wall:

1. **Clearer thinking** — frame tasks and ask better questions.
2. **More useful output** — test approaches against actual work, not a perfect demo.
3. **Confidence to keep improving** — evaluate results, revise decisions, adapt as tools change.

Use realistic examples and diagrams. Do not promise quantified gains without evidence.

### H05 — The ASAH method (four steps)

Reuse the existing four-step philosophy: **Start with intention → Make it matter → Keep going → Put it to work.** Present a visual sharpening line moving through four sharply aligned segments. Each step gets a full explanatory sentence and one grounded example. A `Learn why ASAH exists` link leads to `/why-asah`.

### H06 — Choose your path

Two emphatic, different editorial panels, **not identical pricing cards**:

- **For individuals:** *A clearer next step starts with the work you already do.* Explain independent learning, practical workshops and programme exploration. CTA → `/courses`.
- **For teams:** *When people learn together, better work becomes a shared habit.* Explain in-house adaptation, role-specific needs and team context. CTA → `/for-teams` or real contact.

A third smaller bridge leads to `Real AI Stories`. Make the team route feel equally important, not hidden in footer email text.

### H07 — Real programmes / availability-aware module

**If published course records exist:** curated cards (prefer 3, maximum 4), one realistic field of focus per card and real availability. **If none:** use the truthful courses empty state above, paired with a clear guidance CTA. Avoid showing `0 programmes` as the biggest decorative number on the homepage.

### H08 — One story / evidence chapter

**If actual approved stories exist:** one large image-led story with problem → hands-on intervention → what participants actually did/learned (avoid unsupported business outcome claims). Add a link to all stories. **If not:** a beautifully designed `Why real practice matters` mini-essay plus a link to the method, rather than fabricated testimonial cards.

### H09 — What learning looks like in the room

Two deliberately different pictures or visual panels: online participation and in-person practical exercise. Use the verified site content as the starting point. Show facilitation, discussion and hands-on work. Add full-sentence descriptions (not just bullet features).

### H10 — FAQ / objections

Suggested actual questions:

- Do I need a technical background to begin?
- Can my organisation request a tailored session?
- What happens during an ASAH workshop?
- Are sessions online or in person?
- What if no public course is currently available?

Answers must follow real delivery policy; do not automatically promise certificates, support, recordings or personalised plans.

### H11 — Closing brand statement

A deep navy, carefully spotlighted closing section; one elegant facet slash cutting through the navy, not full rainbow. Copy:

> **A brighter tomorrow isn't something we wait for.**  
> It begins with the questions we ask, the skills we practise and the next useful thing we do.

CTA `Find my next step` → programme exploration/guidance. Secondary `Let's discuss training for my team` → team contact. Logo lockup and meaningful footer follow.

### Homepage composition notes

- Prefer 2–3 major visual peaks, balanced by calm long-form sections.
- Allow paragraph density where it develops story; adjust photos/typography rather than cutting meaning.
- Keep a predictable action at the end of every 2–3 major sections, not after each paragraph.
- Use sticky navigation; avoid sticky conversion bars that cover content on small screens.

---

## 12. AI Training index (`/courses`)

**Primary job:** Help a visitor map a work problem to the right type of training; show *real* programmes when published.

### Page architecture

1. **Editorial opening:** `Practical AI training, built around work worth improving.` Intro explains what is taught, whom it suits, and how learning happens.
2. **Problem selector:** content cards or compact filters for research, writing, analysis, creation, decisions, workflow, etc. **These are learning-intent categories, not fake training titles.**
3. **How to choose:** choose by goal, role, format, confidence; a short supportive explanation and actual recommendation route.
4. **Programme results area:** available content with filters only when enough records exist; show count accurately but do not make empty numeric count the hero.
5. **Programme cards:** level, audience, online/in person, format, actual date/status; fields displayed conditionally.
6. **Current empty-state experience:** useful description and contact action, as above.
7. **Team branch:** one strong panel for organisations, with benefits grounded in programme design.
8. **FAQ and closing CTA:** address no-code confidence, applicability and session availability.

### Programmes are data, not artwork

- Never hard-code programme titles, durations, badges or prices into the homepage graphic.
- Course cards become active only for published/live records. Use backend availability and canonical URLs.
- Cards must not claim `Popular`, `Limited seats`, `Certified`, `Beginner-friendly`, `HRD Corp claimable`, etc. unless an authoritative field or operational source verifies each claim.
- Search/filter with query state and accessible feedback; do not render an empty filtering UI with zero records.

### Future course detail contract (`/courses/{slug}`)

Render only when the course model exists:

- Clear title, target learner, actual modality, level and prerequisites.
- A real-world opening scenario and the work problem being addressed.
- What participants will **do**, **practise** and **take away**, separately.
- Detailed modules/timeline (if approved), logistics, instructor info (if verified), genuine price/date/availability.
- Policy links, cancellation terms where relevant, FAQ, related real courses.
- Sticky desktop registration card only when there is an actual registration flow; mobile inline CTA, no screen-blocking footer.
- Honest statuses: open, waitlist, coming soon, closed, sold out; map each to real actions.

---

## 13. Why ASAH (`/why-asah`) — the brand's intellectual centre

**Primary job:** Make the name, philosophy, logo and human approach understandable and worth caring about. This page should have the most sophisticated editorial storytelling, not a second homepage.

### W01 — Human manifesto

Start with the current strong premise: *The advantage is not access to AI; it is knowing what to do with it.* Lead with a striking type-led layout: bold navy text, an angled white slash cutting through one rich blue panel, and one humane photograph. Preserve the nuance that judgement, choices and real constraints matter.

### W02 — Why the name ASAH

A dedicated section which should not be omitted:

> **Asah means to sharpen.**  
> Good judgement is practised. Skills improve through use. Confidence grows when we learn to ask better questions, try real things and refine what doesn't work yet.

Include the approved A mark large enough to read its six differently coloured facets. Explain that the six Rubik colours symbolise different parts of learning and problem-solving working together; the bright diagonal slice represents clarity through practice. **Do not imply an official partnership with the Rubik's Cube brand.**

### W03 — The human advantage

Turn existing belief copy into a long-form editorial narrative with 2–3 full paragraphs. Contrast capability with mere tool access; visualise a simple chain `Work problem → Better question → Careful experiment → Human judgement → Useful result`. Keep paragraphs readable beside a crisp illustration.

### W04 — Four beliefs

Rework the four existing propositions without changing their meaning:

1. Understand enough to make better choices.
2. Turn knowledge into something useful.
3. Improve work people can actually see and feel.
4. Keep moving as the tools change.

Each gets space for a thoughtful paragraph and a real example. Alternate text-only editorial and one photograph/illustration rather than four identical cards.

### W05 — Four-step ASAH method

Expand intention → relevance → repetition → application. A precise visual timeline can use four different cube colours but must still provide an accessible text sequence. Optional small interaction lets visitors see one actual example evolving through steps; **no user-uploaded confidential data**.

### W06 — Online and in-person experiences

Keep the two delivery formats found on the live page; use real photos or licensed editorial images. Explain what the learner actually does in each, not merely bullet lists. Only promise small groups, live mentoring, recordings, certificates or support if operations can fulfil them.

### W07 — Self-reflection / choose a direction

Keep the current thoughtful reflection prompts: *What keeps repeating? What would feel lighter? What are you willing to try?* Let these guide to an enquiry path. If an interactive mini-assessment is created, make privacy and non-storage explicit, use no diagnostic scoring and offer a manual route.

### W08 — Closing essay

Conclude with *People × AI × A brighter tomorrow* framed as the consequence of better human decisions. CTA → programmes and team pathway.

---

## 14. Real AI Stories (`/past-trainings`)

**Primary job:** Prove the philosophy through honest accounts, not generic testimonials.

### Index design

- Hero: `Real people. Real questions. Progress worth sharing.`
- A rich editorial introduction explaining what a good story reveals: context, challenge, activity and what was learned.
- Gallery grid with different crop ratios but consistent accessibility and metadata.
- Filters only when relevant content volume supports them; categories could be public sector, teams, individuals, education, etc., subject to actual permission and accurate tagging.
- Feature one thoughtful long-form story at top, if it exists.
- **Current empty state** uses a respectful message and link to method. It should not feature fake photo placeholders as if workshops occurred.
- Gentle team CTA at end.

### Future story detail contract (`/past-trainings/{slug}`)

Story pages should answer:

1. **Context:** who the participants were, what work they do, whether the organisation may be identified.
2. **Challenge:** the problem or question participants brought to the room.
3. **Learning design:** which exercises, tools or ways of thinking were introduced.
4. **In the room:** what people actually did; captions on consented images.
5. **What changed:** observable learning and credible takeaways; distinguish participant feedback from independently measured results.
6. **Continuing the work:** sensible next steps and a relevant course/team CTA.

Optional quotes require speaker permission and exact approved wording. Never reconstruct quotes or outcomes for visual completeness.

---

## 15. Team training pathway (`/for-teams`, implemented)

This route is a **new recommendation**, not a currently verified live page. It can first be implemented as a robust section within `/` if the project needs a smaller first release.

### Page sections

1. **Hero:** `Build an AI-capable team, not just a room full of tool users.` Explain practical, role-aware learning.
2. **Team problems:** inconsistent adoption, unclear use cases, output quality, decision-making, confidence and oversight.
3. **How ASAH approaches teams:** discovery → relevant exercises → facilitated learning → useful next actions. Describe actual arrangements and programme scope accurately; do not promise commitments beyond the verified enquiry offering.
4. **What a tailored session might address:** selectable examples such as communications, research, operations, analysis; explicitly illustrative until programme scope is confirmed.
5. **Delivery formats:** online/in-person, specific logistics only when verified.
6. **Stories:** real case studies when available.
7. **Enquiry form:** organisation, contact person, work email, team size band, work challenge, preferred format, optional timing, consent. Minimise personal information and validate on server.
8. **FAQ:** timelines, customisation, participant prerequisites, scope and pricing process based on actual policy.

**Primary conversion:** a real enquiry submission, with thank-you state and operational routing. Email fallback: `hello@asah.ai`, as observed on the current site.

---

## 16. Mobile-first specifications

### 16.1 390px design reference

- Hero content order: label, H1, explanation, primary CTA, secondary CTA, visual. Both CTAs use full width only where that genuinely improves tap targets.
- Do not overlay large text across the multi-colour A facets on mobile.
- Mobile logo header uses simplified A icon + compact real wordmark, not a microscopic stacked full logo.
- Page sections stack in correct reading order; editorial photo can interrupt after an explanatory paragraph, not before context.
- Six-facet system becomes vertically readable. No horizontal scroll is required to read an essential description.
- Cards become 1-up, large touch areas, consistent insets; no three-column miniature grids.
- Simple, fixed-size iconography. Avoid motion-heavy effects that degrade low-end phones.
- Menus and filters operate as logical panels with accessible close controls, not hover-only UIs.
- Never use a fixed CTA bar that covers form fields, legal links, or Android/iOS browser UI.

### 16.2 Responsive variants

| UI | Desktop | Tablet | Mobile |
|---|---|---|---|
| Header | 4 links + CTA | Condensed links or drawer | Logo + menu drawer |
| Hero | Editorial split | Staggered split | Vertical text then art |
| Capability facets | 3×2 visual + explanation | 2×3 | 1-up list or 2-up compact with readable supporting text |
| Course grid | 3-up | 2-up | 1-up |
| Story gallery | 2–3 varying editorial cards | 2-up | 1-up |
| Four-step method | Horizontal directional timeline | 2×2 | Vertical ordered sequence |
| Team enquiry | 2-column form/aside | Stacked | Single column |
| Footer | Multi-column | 2-column | Stacked, navigable groups |

### 16.3 Device checks

Test at browser zoom 200%, high system text size, iOS Safari, Android Chrome, reduced-motion setting, coarse-pointer devices and low-bandwidth emulation. No truncated wordmark, clipped slash, horizontal text overflow, unreachable controls or tap targets below 44×44px without approved exception.

---

## 17. Accessibility and inclusion

Target **WCAG 2.2 AA** as a release gate, not a future enhancement.

- Semantic headings: one H1 per page; headings describe actual sections, not decorative word fragments.
- Landmark structure: header/nav/main/footer; functional skip link.
- Contrast: at least 4.5:1 for ordinary text and essential controls; 3:1 for large text/non-text UI where applicable.
- A multi-coloured facet must never be the only indicator of status, level or progress. Include text and/or shape.
- Clear visible focus states; keyboard operation for nav, filters, accordion, modal, forms and CTA.
- Focus moves intentionally when menus/dialogues open/close; Escape closes dismissible overlays.
- Mobile controls at least 44px target where feasible; error messages are associated with fields.
- Screenshots and training photos have truthful alternative text; decoration uses `alt=""` and appropriate hiding.
- `prefers-reduced-motion` governs every animation and smooth-scrolling effect.
- Don't autoplay content or use carousels that silently move focus/reading order.
- No non-essential CAPTCHA that blocks assistive technologies; use accessible anti-spam measures.
- Content and contact details remain usable even if visual enhancements fail or JavaScript is unavailable (where practical).

---

## 18. Performance and technical delivery

### 18.1 Performance budgets

Targets for representative public pages on an agreed mobile test profile:

- **LCP ≤ 2.5s**, **INP ≤ 200ms**, **CLS ≤ 0.1** (Core Web Vitals good thresholds).
- Avoid oversized image payloads; define responsive `srcset` and `sizes`.
- Preload only the true LCP image/font; lazy-load below-fold assets.
- Render critical hero content in HTML; do not make it wait for a client-side reveal animation.
- Self-host optimised WOFF2 fonts with `font-display: swap` and planned fallbacks.
- Prefer SVG for crisp static facets/icons; CSS gradients for small controlled accents.
- Use AVIF/WebP with fallback as appropriate; no giant uncompressed full-page assets.
- Defer noncritical scripts and analytics; do not import animation libraries merely for a 3px hover transition.
- Static pages/cacheable fragments should use normal HTTP caching/CDN policy; invalidate on published content changes.

### 18.2 Actual framework and component boundaries

The application is Laravel/Blade/Livewire, as verified in the repository. The following **historical illustrative architecture** from the original handoff is *not* a literal directory map; use the real file ownership in §31 instead. Suggested conceptual layers:

```text
resources/ or src/
  styles/
    tokens.css
    typography.css
    foundations.css
    components/
    pages/
  components/
    layout/
    brand/
    editorial/
    training/
    stories/
    forms/
  pages/ or views/
    home
    courses-index
    course-detail
    why-asah
    stories-index
    story-detail
    for-teams
public/assets/asah/
  logo/
  facets/
  imagery/
```

**Confirmed implementation:** Laravel 13, Blade, Livewire 4, Filament 5, Vite/Tailwind CSS, Pest 5 and PostgreSQL (per repository README). Continue using native Laravel route names, shared Blade shell and Livewire only where app state warrants it. **Do not migrate frameworks simply to apply a redesign.** Verify content models, mail handlers, current deployment and real database records before any further refactor.

### 18.3 Example markup architecture (conceptual only; actual Blade shell already exists)

```html
<header class="site-header">...</header>
<main id="main">
  <section class="home-hero" aria-labelledby="home-title">...</section>
  <section class="work-reality" aria-labelledby="work-reality-title">...</section>
  <section class="capability-facets" aria-labelledby="facets-title">...</section>
  <section class="asah-method" aria-labelledby="method-title">...</section>
  <section class="learning-paths" aria-labelledby="paths-title">...</section>
  <!-- Availability-dependent programmes and stories -->
  <section class="next-step" aria-labelledby="next-step-title">...</section>
</main>
<footer class="site-footer">...</footer>
```

Use design tokens rather than page-scoped hex codes. Implement components with variants and snapshots/story fixtures; keep decorative geometry separate from accessible text and live data.

### 18.4 Data and content states

For every listing: `loading | populated | empty | filtered_empty | error`. For sessions: `upcoming | full | registration_closed | past | none`. For enquiries: `idle | validating | submitting | success | failure`. Never treat a network error as “no courses.” Preserve input when form submission fails and show a retry path.

### 18.5 Content/schema recommendations (verify against code)

```text
Program:
  id, slug, title, summary, body, audience[], skills[], delivery_format,
  level?, duration?, hero_media?, modules[], instructor?, status,
  published_at, seo_title?, seo_description?

Session:
  id, program_id, start_at, timezone, end_at?, venue_or_online?,
  registration_url?, capacity?, seats_remaining?, status

Story:
  id, slug, title, excerpt, narrative, category?, organisation_name?,
  consent_status, hero_media?, gallery[], verified_observations[],
  quotes_with_attribution[], published_at

Enquiry:
  id, person_name, email, organisation?, team_size?, work_challenge,
  preferred_format?, consent_at, source_page, status
```

Fields marked `?` must be genuinely optional. Avoid exposing unpublished/internal information in public HTML, APIs, open graph previews or cached content. Define privacy retention/access policy before collecting work challenges.

---

## 19. SEO, content integrity and trust

- Retain canonical URLs and sensible page titles; update descriptions to the real content, not keyword-stuffed generic AI promises.
- Unique one-H1 page headings; semantic breadcrumbs on detail pages.
- Open Graph/Twitter images using genuine brand assets and content-specific artwork, without misleading event availability.
- `Organization` schema may include verified name, logo, site and contact. Use `Course`/`Event`/`Article` schema only when corresponding published records actually exist and fields are correct. Do not inject misleading review stars or fake events.
- Public story photos need rights/consent and descriptive filenames; strip unnecessary metadata.
- Contact and legal pages must explain data handling, especially if individual work challenges are collected.
- `hello@asah.ai` and any newsletter are shown only if delivery and handling are operational.
- Check 404, 500, search states and disabled links with the same visual care as marketing pages.
- Ensure copy about no coding required, formats, live support, tailored programmes and sessions is checked against current operations before publishing.

---

## 20. Measurement, analytics and experiments

Define goals before launch. Suggested anonymous/consented events:

- `training_explore_click` (source section).
- `course_view` (real course ID/slug).
- `course_registration_click` (actual open session).
- `team_enquiry_start` / `team_enquiry_submit` / `team_enquiry_success`.
- `recommendation_request`.
- `story_open`.
- `navigation_open` on mobile.
- `newsletter_success` only if the feature exists.

**Do not include free-text work challenges or email addresses in analytics event properties.** Monitor traffic by landing page, device, source and completed high-value intent; do not optimise only for button clicks. Test whether a concise or story-led hero better helps visitors take a meaningful next step—but keep the brand identity and accessibility fixed.

---

## 21. Build plan and ordering

### Phase 0 — Discovery and asset acceptance

- Inventory route tree, layouts, current CSS/Tailwind styles, CMS/data, media, fonts, tracking, SEO, forms and tests.
- Export existing content and preserve redirects; identify content and photo permissions.
- Review the approved raster logo with the brand owner; trace the vector master and obtain sign-off at full size and favicon scale.
- Photograph/image rights verification and content gaps register.
- Capture baseline screenshots and key Core Web Vitals metrics.

### Phase 1 — Foundations and visual prototype

- Implement official tokens, typography, spacing, grid, buttons, section patterns and header/footer.
- Prepare six-colour facet library and logo variants; keep colour contrast compliant.
- Prototype one hero, one long reading section, one course card, one empty state and one mobile navigation menu.
- Validate on 1440px desktop and 390px mobile before building all pages.

### Phase 2 — Core website experience

- Build redesigned homepage.
- Rebuild `/courses` with live data and availability-aware empty states.
- Rebuild `/why-asah` with full narrative depth and logo meaning.
- Rebuild `/past-trainings` with real-content handling.
- Wire every CTA to a valid route, anchor, mailto or functioning form.

### Phase 3 — Conversion and content depth

- Maintain and continuously verify the implemented `/for-teams` enquiry flow (validation, throttling, email delivery and privacy); redesign it without severing the workflow.
- Add course detail and story detail templates if backend records support them.
- Deliver real imagery, legal text, policies, content authoring rules, visual QA and metadata.

### Phase 4 — Hardening and launch

- WCAG audit, Lighthouse/Core Web Vitals, keyboard and assistive technology checks.
- Performance and responsive review; device matrix, empty/error states and form failure tests.
- SEO/canonical/redirect audit; tracking and conversion validation.
- Staged rollout, backups/rollback, error monitoring and editorial approval.

**Do not launch visual placeholders as live offerings.** When a dependency is not ready, omit or display an intentional truthful state.

---

## 22. Detailed implementation acceptance checklist

### Brand and visuals

- [ ] Selected logo silhouette, slash, facets, six colours and wordmark preserved accurately.
- [ ] `asah` has no terminal period in the official artwork and default brand lockups.
- [ ] Logo vector master is clean at 400% zoom and favicon size; white facet readable on white.
- [ ] Exactly the classic six Rubik colour families constitute the brand spectrum (neutral navy and material shading allowed).
- [ ] Full-spectrum colour is selective, not repeated in every UI component.
- [ ] Site looks distinctive without dependence on hero art alone.
- [ ] Photos used as real-event proof have verified rights and truthful captions.
- [ ] Page compositions vary while preserving a coherent design language.

### Functional journeys

- [ ] Individual can understand offer, explore training, and reach an honest current state.
- [ ] Team decision-maker can find the organisational pathway and initiate a working enquiry.
- [ ] Why ASAH meaning and method can be understood independently of homepage.
- [ ] Real AI Stories shows real records or a valid archive-in-progress state.
- [ ] Every nav item, CTA, filter, anchor and footer link resolves correctly.
- [ ] Forms validate, persist correctly, handle errors and show verified submission outcomes.
- [ ] Courses/sessions/stories are not invented for visual completeness.

### Engineering and quality

- [ ] 320px–1920px responsive; no important clipping or horizontal overflow.
- [ ] Keyboard navigation, focus visibility, semantics and accessible menus pass.
- [ ] WCAG 2.2 AA target met, including text/colour contrast and motion.
- [ ] Main content readable without motion and under slow-network conditions.
- [ ] Images deliver responsive crops, alt text and appropriate loading priorities.
- [ ] LCP/INP/CLS measured against targets on realistic mobile profiles.
- [ ] Unique titles/meta, correct canonicals, redirects and schemas verified.
- [ ] Empty vs API failure states distinguished correctly.
- [ ] No sensitive free-text sent to analytics.
- [ ] Regression tests cover routes, nav, form validation, data states and publish visibility.
- [ ] Production deployment has tested rollback and monitoring.

### Editorial release

- [ ] All programme claims, formats, prerequisites, prices, dates and support promises verified.
- [ ] All client names, testimonials and training photos have explicit permission.
- [ ] Navigation names and user-facing copy have consistent English and casing.
- [ ] Final page read-through completed at desktop width **and** mobile width.
- [ ] No lorem ipsum, generic “AI empowers the future” filler or empty click targets.
- [ ] Brand owner has approved headline, hero art, icon, logo variants and page composition.

---

## 23. Suggested design deliverables / Figma handoff

Design files should include:

1. **Brand foundation:** raster reference, vector master, lockup/reverse/icon variants, six-colour facet grammar, spacing and misuse examples.
2. **Tokens:** colours and contrast pairs, type styles, grids, elevations, borders, breakpoints, motion settings.
3. **Components:** stateful button, input, accordion, header, drawer, card, story module, listing state, consent/error treatment.
4. **Desktop pages (1440):** homepage, courses, why ASAH, stories, for teams, course detail template, story detail template, enquiry states.
5. **Mobile pages (390):** corresponding layouts plus mobile drawer, form, filters and expanded FAQ.
6. **Tablet exceptions (768/1024):** especially hero, capability graphic and two-column editorial patterns.
7. **Asset package:** source SVGs, optimised raster art direction crops, OG templates, icons/facets.
8. **Annotated prototypes:** actual mobile nav, course filtering with data, forms, logo intro/reduced motion.
9. **Content map:** CMS field-to-component mappings; clearly distinguish confirmed production records from proposed content.
10. **QA sheet:** review criteria, visual diffs, permission status, accessibility and release sign-off.

### Naming convention

`asah/{foundation|component|page}/{name}/{variant}/{breakpoint}/{state}`. Example: `asah/component/course-card/default/mobile/empty`.

### Source of truth

- Logo: approved reference image + final signed-off vector artwork.
- Design: Figma components/tokens linked to coded tokens (no one-off visual values).
- Content: existing CMS/database, approved editorial copy; never screenshots as live text.
- Availability: backend/publication and registration data.
- Behaviour: implementation component contracts, accessibility tests and QA.

---

## 24. Avoid these 15 failure modes

1. Treating the selected A like a random gradient icon.
2. Putting a dot after the `asah` wordmark.
3. Inventing purple/pink as a seventh colour.
4. Recreating the exact logo with shaky auto-traced vectors.
5. Using all six colours in every single section.
6. Making every component circular or over-rounded, opposing the sharp facets.
7. Reducing thoughtful paragraphs to slogans just to fit illustrations.
8. Giving every page the same giant hero and same card layout.
9. Generating fake workshop/testimonial imagery as proof.
10. Displaying imaginary courses or dates to improve design screenshots.
11. Using nonfunctional `Join now` / `Subscribe` buttons.
12. Displaying white text on bright yellow/orange/green backgrounds.
13. Animating the logo endlessly or blocking the hero while animations load.
14. Hiding team-training enquiries behind an obscure footer email.
15. Shipping only desktop screenshots without mobile, keyboard, empty-state or content QA.

---

## 25. Final art direction summary

ASAH should have the **visual confidence of a contemporary technology brand**, the **clarity of a well-designed learning product**, and the **human presence of an excellent facilitator**. The identity's power is not simply its colours. It is the combination of **many facets brought into one clear, sharpened direction**.

**Use the logo's luminous cutting diagonal as the punctuation of the visual system—not a literal period after the name.** Keep the text calm and legible, allow photographs and stories to convey real humanity, and reserve the full six-colour impact for moments that deserve to be remembered.

**Design validation question for every section:** *Does this help someone understand, feel or do something meaningful—or is it merely decoration?*

If it does not, simplify it until it does.

---

### References used for content audit and current implementation

- Repository branch: https://github.com/AIArmada/asah/tree/sharpen
- Source-level integration notes: [`docs/precision-play.md`](docs/precision-play.md) and [`docs/play-lab.md`](docs/play-lab.md)
- ASAH homepage: https://asah.masyuk.com/
- AI Training: https://asah.masyuk.com/courses
- Why ASAH: https://asah.masyuk.com/why-asah
- Real AI Stories: https://asah.masyuk.com/past-trainings
- Approved original logo image: retained in the initial handoff; current SVG files: `public/images/brand/`

*End of the original sections (0–25); the implementation addendum follows.*


---

## 26. Precision × Play — the 2026 creative direction (authoritative)

### 26.1 Product intent

**People should recognise ASAH from the work of its design, even when the logo is not visible.** The owner explicitly rejected both generic corporate-training styling and a disconnected, full-screen game microsite. The site needs the **clarity of an educational product**, **creative confidence of an interactive gallery**, **precision of a finely cut object**, and **warmth of real human learning**.

The six-colour ASAH A is not a wallpaper pattern. Translate its behaviour into the interface:

1. **Facets** — differently angled surfaces meet at precise seams; they can frame an image, introduce a concept or present a meaningful choice.
2. **Rotation** — a change of viewpoint exposes something new; always user-controlled or short-lived.
3. **Alignment** — separate parts become legible together; use it for an actual reveal, selected state, completion or demonstration.
4. **Cutting edge** — the original logo's gold slash is a brief punctuation to a meaningful event, not an always-on neon stripe.
5. **Materiality** — fine internal shading and restrained specular highlights; no heavy glassmorphism or chrome coating on every component.
6. **Progression** — a player becomes faster because they practise; the interface can acknowledge achievement without claiming any measurable increase in intelligence.

**Never render every page in the same arrangement, and never put all six colours into every card.** Repetition is the enemy of creativity. Strong contrasts rely on neutral breathing room.

### 26.2 Three deliberate modes, one ASAH website

| Mode | Purpose | Palette, geometry, behaviour | Typical locations |
|---|---|---|---|
| **Clarity** | Reading, deciding, forms | White/pale blue, navy text, generous space, sharp restrained trims | Courses, stories, team enquiry, FAQ, long-form paragraphs |
| **Expression** | Discovery, personality, surprises | Select six-colour planes, asymmetry, scale, faceted masks | Homepage art, selected chapter openers, Play Lab gallery |
| **Precision** | Concentration, interaction, earned rewards | Deep navy stage, tactile objects, controlled lighting and gold finishing line | Individual puzzle stage, ASAH Effect reveal, challenge completion |

The modes are **chapters of one design language**, not separate skins or site shells. Never wrap a Play Lab page in a second `html`, `body`, header, footer or global typography reset.

### 26.3 Exact production tokens and roles

The current application owns its canonical tokens in `resources/css/asah/tokens.css`:

| Token | HEX | Design role |
|---|---|---|
| `--as-navy` | `#0B1D45` | reading, structural ink, dependable shell |
| `--as-blue` | `#126BEB` | primary action and focal colour |
| `--as-red` | `#E91428` | contrast, an expressive facet; do not imply danger everywhere |
| `--as-orange` | `#FF821C` | experimentation and transition |
| `--as-yellow` | `#FFD329` | focused light and small completion rewards |
| `--as-green` | `#12B93F` | progress and successful alignment |
| `--as-white` | `#FFFFFF` | the sixth cube colour; negative space and openness |
| `--as-surface` | `#F7FAFF` | calm alternative surface |
| `--as-line` | `#D7E1EF` | precise borders/keylines |

White is an actual cube colour, **not an invisible or expendable sixth colour**. Its facet must remain perceptible against pale backgrounds through geometry, a subtle boundary or neighbouring colour. Navy is a neutral base outside the six-colour set. Do not introduce purple/pink as a seventh signature colour. Faceted gradients may adjust lightness *within a colour family*; text contrast remains governed by WCAG requirements.

The root token file is the source of truth. Existing `resources/css/asah/precision-play.css` defines derived effects and geometry; treat these as follow-on layers, not alternative conflicting palettes. No unreviewed one-off colour values in feature markup. Refactor hardcoded chapter values into named tokens when evolving the design.

### 26.4 Geometry vocabulary and when *not* to use it

| Primitive | Geometry | Use | Avoid |
|---|---|---|---|
| **Facet cut** | 8–18px trimmed corner on large panels | Hero imagery, feature blocks, chapter art | Cropping faces, long reading paragraphs, focus outlines |
| **Offset plane** | Two aligned polygons with slight overlap | Editorial image/illustration relationships | Arbitrary “floating cards” behind every item |
| **Sharp action** | Small corner cut and a 3px leading accent | Primary CTA and selected option | Controls smaller than 44px or clipped keyboard focus |
| **Six-segment composition** | All standard colours in a considered arrangement | Signature mark reveal, one chapter-level motif | Tiny unreadable swatches across every row |
| **Golden slash** | Thin diagonal, controlled shading | Successful completion, hero punctuation | Endless animated beams, large hard-to-read overlays |
| **Precision frame** | 1px neutral line, clipped image with safe focal area | Stories, case-study hero | A heavy border around every image |

For a visually rich section, add **one** dominant geometric gesture and one quiet supporting detail. The overall effect should be sophisticated, not a Rubik's Cube toy catalogue.

### 26.5 Creativity and accessibility are not opposites

- Motion should express **cause and effect**; users should be able to trigger it and understand its result.
- Avoid paint-heavy animation on large photographs. Prefer transforms, opacity and smaller GPU-friendly layers.
- Do not use motion to convey the only evidence of success; show a visible textual state.
- Preserve clear reading columns with real sentences and paragraph rhythm.
- Prefer honest photography and existing substantive copy to synthetic “AI brilliance” imagery or slogans.
- At `prefers-reduced-motion: reduce`, the final meaning must remain available immediately, without a required animation.

### 26.6 Current code locations (implemented on `sharpen`)

| Responsibility | Code |
|---|---|
| Central tokens/fonts | `resources/css/asah/tokens.css` (`Sora` + `Inter`) |
| Layout, reading and base mechanics | `resources/css/asah/base.css` |
| Header/footer/components | `resources/css/asah/components.css`; `resources/views/partials/site-header.blade.php`; `site-footer.blade.php` |
| General page layouts | `resources/css/asah/pages.css` |
| Precision × Play refinements | `resources/css/asah/precision-play.css` |
| Home Play Lab feature | `resources/views/partials/play-lab-feature.blade.php`; `resources/css/asah/play-lab-feature.css` |
| Native Play Lab responsive surfaces | `resources/css/asah/play-lab-pages.css` |
| Kinetic identity/ASAH Effect | `resources/js/asah-kinetic.js`; `resources/views/partials/facet-field.blade.php` |
| Vite entry/import order | `resources/js/app.js`, `resources/css/app.css` |
| Brand assets | `public/images/brand/`; `resources/views/components/brand/logo.blade.php` |
| Site-wide wrapper | `resources/views/layouts/app.blade.php` |

**Conformance note:** The interactive components above are implemented in the source tree, but this update does not claim that their visual behaviour has passed a production browser QA sweep. See §32 for release verification.

---

## 27. ASAH Play Lab — a first-class product experience

### 27.1 Why Play Lab exists

**The visitor should enjoy the puzzle before considering what it develops.** No “six skills in the correct order” quizzes, business simulations disguised as entertainment, or productivity advice interrupting play. Cube Shift is a true twisting object; Prism is light routing; Shadow is a change-of-perspective puzzle; Fold is a hinged geometric-net puzzle. Those are enjoyable puzzles in their own right. Any cognitive benefit is incidental; **do not claim clinical, IQ or professional-skill improvement** from a score.

Play Lab belongs under ASAH's one site shell. It offers an experiential expression of the brand but does not replace honest AI-training content or navigable programme discovery.

### 27.2 Canonical information architecture and routes (implemented)

```text
/                         ASAH homepage with Play Lab entry point
/play-lab                 Play Lab gallery, progress overview
/play-lab/cube            CUBE SHIFT
/play-lab/prism           PRISM
/play-lab/shadow          SHADOW
/play-lab/fold            FOLD
/sharpen                  Permanent 301 redirect to /play-lab
```

Old `.../index.html` paths redirect to canonical Laravel routes. All links use Laravel `route('play-lab')`, `route('play-lab.cube')`, `route('play-lab.prism')`, `route('play-lab.shadow')` and `route('play-lab.fold')` whenever authored inside Blade. Never use server-dependent `/play-lab/` directory links or reintroduce a `public/play-lab/` directory that can intercept Laravel routing.

### 27.3 One shell — non-negotiable

- All five pages extend `resources/views/layouts/app.blade.php`.
- The real `partials.site-header` and `partials.site-footer` are shown once; no second game-specific header/footer.
- The **body/background remain the same editorial ASAH system**. Only the bounded gameplay stage may be navy/dark to provide focus and material contrast.
- Header links must be genuine website navigation; game routes must offer a clear breadcrumb back to Play Lab and natural next-game links.
- Do not enable Livewire SPA navigation when leaving an active animation/game loop unless the game is explicitly disposed first. Current integration uses full navigation from these pages; preserve lifecycle safety.
- Game CSS must be scoped to `.as-playlab-app`; do not reintroduce global selectors (`body`, `header`, `h1`, `a`) that override the website.
- Preserve native HTML semantics. The global layout already provides `<main id="main-content">`; nested game templates must not add a second `<main>`.

**The previous approach—standalone static microsites with separate navigation, background, typography and broken paths—is explicitly rejected.**

### 27.4 Game-by-game contract

| Game | Visitor action | Success state | Replay/progression | Accessibility/QA priority |
|---|---|---|---|---|
| **CUBE SHIFT** | Physically twist visible layers of a 2×2 / 3×3 cube; orbit the viewpoint; optionally use face-notation buttons | Every coloured face is aligned | Six challenges, scramble, undo, hint, timer, personal best, sound toggle | Touch layer turns, camera gestures, notation buttons and keyboard controls must work at small widths |
| **PRISM** | Change mirror orientation to reflect a live beam across the field | Light reaches the destination under deterministic reflection rules | Increasingly intricate routes, timer, moves, hints, repeatable level selection | Mirrors have discernible controls; canvas feedback is not only colour-based |
| **SHADOW** | Rotate a three-dimensional form to match a silhouette | Target shadow becomes aligned | Distinct silhouettes, time/move tracking, hint/undo where implemented | Drag/touch control and visible target comparison; offer understandable instructions |
| **FOLD** | Manipulate a flat connected net via its hinged faces | A 3D cube is correctly formed | Progressively harder folding configurations and hint/undo/reset | Touch-friendly folding, discernible face controls and state feedback |

**Preserve engine rules.** When doing visual work, do not casually rewrite solved-state detection, score timing, puzzle generators, mirror math, face transforms or storage keys. Test each independently after CSS/layout changes.

### 27.5 Native page and asset contract

| Asset | Intended responsibility |
|---|---|
| `resources/views/play-lab/index.blade.php` | Gallery + progress overview |
| `resources/views/play-lab/{cube,prism,shadow,fold}.blade.php` | Individual game pages inside standard ASAH shell |
| `resources/views/play-lab/partials/switcher.blade.php` | Cross-game links and current page state |
| `public/assets/play-lab/cube.js` | Cube engine |
| `public/assets/play-lab/{common,prism,shadow,fold,puzzle-math,integration}.js` | Shared helpers, other engines, local progress integration |
| `public/assets/play-lab/{cube-scoped,lab-scoped}.css` | Game-specific styles confined to the game root |
| `resources/css/asah/play-lab-pages.css` | Shared site-consistent game-page editorial styling |

Individual game engines remain separate assets, **not loaded on the marketing homepage**. No Three.js is necessary merely because the experiences are spatial; use a library only when it demonstrably improves tactile feel, fidelity or maintainability. Current implementations use browser-rendered 3D/CSS/Canvas techniques, and should not be represented as using Three.js where they do not.

### 27.6 Progress and trust

- Local scoring/times are device/browser-local; **do not promise cloud sync, global leaderboard or account persistence**.
- Cube uses its existing `asah-cube-*` browser keys, and the other engines use `asahlab:*` keys. Keep historical progress after a visual redesign.
- Scoreboards should identify what is recorded (e.g., time, moves, hints, completed levels) and handle localStorage being blocked or cleared.
- “You got better” should refer only to observed performance within a game (e.g., *faster than your last completed run*), not inferred cognitive ability.
- Each game must include a usable hint path without forcing a tutorial or breaking replay value.

### 27.7 Play Lab art direction and discovery

The game gallery should read as an interactive design exhibition, not a grid of generic SaaS cards. Each game has a distinct featured geometry and dominant colour family:

| Game | Visual motif | Palette hierarchy | Discoverability |
|---|---|---|---|
| Cube Shift | Interlocking, rotational coloured planes | All six colours within cube, navy/blue frame | Suggest tactile rotation and multi-face challenge |
| Prism | Sharp optics, reflected line and focal glow | Gold/yellow and white on deep blue focus stage | Suggest beam steering; no fake physics claims |
| Shadow | Solid object with an unexpected silhouette | Red/blue/white contrast | Suggest “what could this become?” |
| Fold | Flat segments transforming into volume | Green and multicolour panel joins | Suggest unfolding/folding and third dimension |

At the **gallery** level, prefer responsive small interactive previews that **do not run full games and timers in the background**. Current committed gallery art is lightweight SVG with pointer tilt. Richer previews are **specified future enhancements**, not a claim they ship today. All game cards must remain usable as simple links on touch, keyboard and motion-reduced devices.

---

## 28. The ASAH Effect — kinetic identity interaction

### 28.1 Behavioural brief

**One small moment of wonder.** Six differently coloured facets are scattered in a contained composition. The visitor presses **Bring it together**, and the shapes resolve into the authentic approved A mark, accompanied by a brief, fine gold slash. **Shuffle the pieces** returns to a new arrangement. The interaction is optional and does not block any core content or booking journey.

This interaction is intentionally *not a fifth game*. It is an identity reveal. It should take seconds to understand, have an unmistakable completion state and offer a clear route to Play Lab for a deeper challenge.

### 28.2 Existing implementation and improvement boundary

- Markup: `resources/views/partials/facet-field.blade.php`; included on the homepage between the facets chapter and outcomes chapter.
- Script: `resources/js/asah-kinetic.js`; imported by `resources/js/app.js`. Pointer tilt is opted into via `data-asah-tilt` and the identity reveal through `data-asah-forge`.
- Styles: `resources/css/asah/precision-play.css` with isolated `.as-forge-*` classes.
- Graphic: `resources/views/components/brand/logo.blade.php` with `variant="mark"` references the real `public/images/brand/asah-mark.svg`.
- Visitors can use the button controls via keyboard. The output status is exposed through an aria-live region.

**Important artistic constraint:** The scattered decorative polygons are not themselves the final signed-off vector. The moment of alignment must **reveal the real approved mark** rather than substituting an inaccurate hand-built A. The current overlay does this; any future 3D version must honour that master. If the gold slash visually doubles the existing logo slash, refine the timing/placement rather than increasing glow.

### 28.3 Motion and performance envelope

- Animate only transform/opacity when possible. Limit GPU memory on mobile; do not render a scene continuously when not visible.
- Give both shuffle and align a strong initial/final state; no “forever rotating” object.
- At reduced motion, the reveal should be immediate and understandable; button actions must still work.
- Use pointer tilt only on fine pointers; disable on coarse/touch input to prevent interfering with scrolling.
- Pause decorative updates outside the viewport or when the page is hidden; avoid unbounded event listeners after navigation.
- The interaction must never hijack keyboard shortcuts, scroll, gestures or pointer events intended for games.

### 28.4 Future art-quality improvements (not yet signed off)

Potential exploration: actual Three.js facets with a physically plausible edge highlight, slight depth and precise joins. This is **optional** and should be measured against the current lightweight SVG/CSS approach. Do not ship a more expensive scene just because it looks more technical. Aim for a calm static frame, user-triggered rearrangement and a single exceptional moment of sharpness.

---

## 29. Page-by-page integration and composition direction

### 29.1 Home `/`

- Retain the full practical AI proposition and real training enquiry paths; Play Lab complements rather than consumes the entire conversion hierarchy.
- The approved hero remains human-centred; the branded geometry frames it instead of replacing genuine people with a glittering abstract graphic.
- A six-colour, precise line, careful asymmetry and clipped photography should appear as intentional page composition, not a rainbow background.
- The **ASAH Effect** is a substantial self-contained editorial chapter. Preserve real paragraph copy alongside its visual moment, not a one-line slogan.
- The Play Lab feature should show four distinct, useful choices that resolve to named Laravel routes. No redundant giant logo image at the expense of game discovery.
- Course, availability and story chapters must read actual data and retain the complete empty states.

### 29.2 AI Training `/courses` and course detail

- Keep catalog cards scannable, with one focus accent per topic/card; never color-code programme availability by an arbitrary brand hue.
- Distinguish actual course records, available occurrences and unknown/no-session states. A beautiful empty state is still an honest empty state.
- Preserve filters, prices, dates and registration route functionality; graphics cannot obscure critical information.
- Use a single geometric feature art per long reading section; don't clamp real course outcomes into tiny labels.

### 29.3 Team training `/for-teams`

- The team-training path and enquiry are implemented. Present it as a confident professional offer, not a Play Lab game or novelty animation.
- Use facets sparingly around human collaboration photos. Keep labels, validation errors, consent and submission feedback legible.
- Provide realistic copy about the training offer without claiming an unverified outcome or client result.

### 29.4 Why ASAH `/why-asah`

- Treat this as the intellectual centre: explain “asah = sharpen”, the colours and the gold slash **once**, through an editorial narrative.
- Retain the existing reflection questions and full beliefs; support them with deliberate colour and geometry.
- Play Lab is evidence of the brand's love of practice, **not proof that a visitor has become measurably more intelligent**.

### 29.5 Stories `/past-trainings` and story detail

- Editorial honesty beats a visually full archive. Never fabricate testimonials, clients, programme counts or workshop scenes.
- Let actual photographs, consented quotes and case-study outcomes lead; use geometric framing only as a secondary accent.
- When records are absent, show a warm archive-in-progress narrative with a useful next action.

### 29.6 Play Lab and four game pages

- Keep the white site context, global header/footer and breadcrumbs. The enclosed game stage may be deep navy for immersion.
- Place the interactive object large enough to feel tactile without hiding controls below a long decorative introduction.
- Mobile order should favour *a concise title + the object + controls + optional explanation + next-game links*.
- Preserve first meaningful interaction on small screens without accidental scroll capture. Game geometry should be the protagonist, not an ornamental giant background logo.

---

## 30. Interaction engineering and accessibility contracts

### 30.1 Interaction quality

- A user action should cause one **clear response**: visible motion/state update, meaningful feedback, then readiness for the next action.
- Provide hover only as enhancement. Real actions require buttons, links or touch/keyboard operability.
- Do not make audio a condition of understanding success. Sound is optional, user-controllable and never auto-unmutes.
- Avoid animation competing with a player's gesture. Canvas/3D game interaction takes priority over pointer tilts and page chrome.
- Do not call `preventDefault` on scrolling/touch except within a designated interactive stage where appropriate.

### 30.2 Contrast and readability

- Dark text on yellow/orange/bright green; light text over navy; do not put small white copy on a bright red/yellow facet without contrast verification.
- Body copy should remain readable without text embedded into imagery.
- Ensure focus indicators are not clipped by `clip-path`, especially on cut-corner controls. Use a visible alternative outline or an internal focus ring when required.
- All controls should meet a usable touch target; WCAG 2.2 AA is the target, not an assumption of compliance.

### 30.3 Responsive QA matrix

| Width / context | Essential check |
|---|---|
| 320–390px | No horizontal scrolling; game controls and feedback remain reachable; aligned/scattered facets stay contained |
| 430–768px | Drawer nav, hero art, larger type, gallery wrapping and game stage aspect ratios |
| 1024px | Header breathing room and stage/control columns |
| 1280–1920px | Text columns remain readable; no empty oversized canvas or accidental cropped facets |
| Keyboard only | Global nav, home ASAH Effect, game level and hint controls, next-game links |
| Screen reader | Route hierarchy, titles, breadcrumb, button purpose, progress text and dynamic completion announcements |
| Reduced motion | Skip ornamental travel/glows; preserve final mark and puzzle controls |
| Low-powered device | Idle background loops absent; page usable with WebGL unavailable or reduced graphics |

**When game mechanics are not fully playable using a keyboard or screen reader, document the limitation transparently and offer equivalent instructions or alternate controls where feasible.** Do not falsely label an inaccessible canvas as accessible.

### 30.4 Lifecycle and error handling

- The marketing layout owns navigation. Game scripts own only their stages and their local controls.
- Reinitialise lightweight kinetic elements after Livewire navigation **without binding duplicate listeners**.
- On navigation away from a live puzzle, stop its timers, input listeners and draw loops, or use full navigation until explicit cleanup is implemented.
- Handle storage permission denials, stale score values, navigation from a finished round and missing canvas support gracefully.
- All important route changes require deep-link and back/forward testing, not only homepage-click testing.

---

## 31. Source ownership, change rules and release sequencing

### 31.1 Repository map (as of 12 November 2026)

```text
resources/
  views/
    layouts/app.blade.php          ASAH global shell (once)
    partials/site-header.blade.php Shared site navigation
    partials/site-footer.blade.php Shared footer
    partials/play-lab-feature.blade.php
    partials/facet-field.blade.php ASAH Effect
    play-lab/
      index.blade.php
      cube.blade.php
      prism.blade.php
      shadow.blade.php
      fold.blade.php
      partials/switcher.blade.php
  css/
    app.css                       Vite style manifest
    asah/
      tokens.css
      base.css
      components.css
      pages.css
      play-lab-feature.css
      play-lab-pages.css
      precision-play.css
  js/
    app.js                        Site entry and kinetic import
    asah-kinetic.js               ASAH Effect and fine-pointer tilt
public/
  images/brand/                   Approved-brand SVG reconstructions
  assets/play-lab/                Puzzle engines, local progress, scoped CSS
routes/web.php                     Canonical Play Lab and all site routes
tests/Feature/AsahWebsiteTest.php  Public route/content regressions
docs/play-lab.md                  Play Lab technical integration notes
docs/precision-play.md            Kinetic identity implementation notes
design.md                         This specification (canonical design reference)
```

### 31.2 Order of precedence when instructions conflict

1. **Brand owner intent and approved original logo** (including the rejection of disconnected game microsites).
2. **This `design.md`** for design intent, colour hierarchy and interaction experience.
3. **Actual routes, model constraints and validated content** for functionality and factual claims.
4. **Existing reusable design tokens and components** for implementation consistency.
5. **Companion docs** for technical detail. Update these if the architecture changes.

Never let a purely decorative experiment override navigation, contrast, submission handling, game correctness or recorded content.

### 31.3 Work in small, reviewable improvements

- The current branch already contains the initial Precision × Play enhancements; treat them as a **baseline, not a finished visual acceptance**.
- First verify whether existing clipping, sticky header, breakpoints, overlays and palette usage actually render correctly on mobile and desktop.
- Improve one chapter or game experience, capture before/after screenshots and measure regressions.
- Do not replace all production Blade templates with experimental HTML. Keep Laravel boundaries intact.
- Maintain the four existing game mechanics and browser progress semantics while restyling.
- Prefer one shared CSS/JS implementation point over copied style blocks across five pages.
- When significant design rules change, update this root document and companion docs in the same pull request/commit.

### 31.4 Required design review artifacts

For each major page: desktop (1440px), tablet (768px) and mobile (390px) screenshots including hover/focus states; for each game: a playable mobile/desktop demonstration; for the ASAH Effect: scattered/aligned and reduced-motion states. Review actual screenshots, not just source code or an SVG illustration. Screenshots are design evidence, **not evidence of working backend or successful payments**.

---

## 32. Acceptance gates, known risks and next steps

### 32.1 Must-pass product checks

- [ ] One real ASAH header/footer is visible across homepage, catalogue, Why ASAH, team enquiry, stories, Play Lab and all four games.
- [ ] All in-site Play Lab links use working named Laravel routes and all historical public HTML links redirect correctly.
- [ ] Selected ASAH mark, wordmark, slash and exactly six standard cube colours retain fidelity at wide and small sizes.
- [ ] No heavy logo re-animation on every page; ASAH Effect is optional, user-triggered, keyboard-usable and replayable.
- [ ] All games can be played, completed, hinted and replayed on actual mobile touch devices; no broken links or invisible controls.
- [ ] All game state/times remain consistent with previously saved browser data.
- [ ] Homepage and supporting pages present full substantive copy, not slogans replacing narrative.
- [ ] Team form, course detail, availability and checkout journeys continue to work after design updates.
- [ ] Colour contrast, focus states, screen-reader names and reduced-motion behaviour are checked.
- [ ] Tablet/mobile layouts do not introduce horizontal overflow or giant decorative gaps.
- [ ] `npm run build`, `php artisan test` and any configured CI workflow finish successfully before release.
- [ ] Visual regression screenshots are reviewed by the brand owner.

### 32.2 Useful validation commands

```bash
composer install
npm install
npm run build
php artisan optimize:clear
php artisan route:list --path=play-lab
php artisan test
```

For browser QA, check the canonical local routes `/`, `/courses`, `/why-asah`, `/for-teams`, `/past-trainings`, `/play-lab`, `/play-lab/cube`, `/play-lab/prism`, `/play-lab/shadow` and `/play-lab/fold`; verify back/forward navigation and links from the global site header and homepage feature.

**The presence of a test in source code is not proof it has passed.** Full Laravel execution, browser/visual QA and production deployment require a verified environment. Do not mark the checkboxes complete without evidence.

### 32.3 Known design-quality and technical risks

1. **SVG reconstruction fidelity:** the repo vector should be visually compared with the original selected high-resolution image before final sign-off.
2. **CSS overrides:** three page/style layers can conflict; consolidate duplicated values as the design matures.
3. **Clip-path and focus:** a cut-corner button can clip the focus indicator. Confirm keyboard-visible states.
4. **Kinetic code scope:** pointer effects must remain optional and avoid fighting game input.
5. **Static-to-Laravel migration:** ensure deploys remove stale `public/play-lab/` files if the deployment platform does not prune deleted assets; avoid directory shadowing of Laravel routes.
6. **Live data:** sessions, stories and programmes change. Historical empty-state observations are not permanent facts.
7. **Performance:** SVG/CSS geometry is often cheaper than WebGL; use Three.js only with a clear visual/interaction benefit and real performance budgets.

### 32.4 Experience north star

**ASAH is not a training website with four tacked-on games; it is one creative, human-centred learning brand that values the joy of getting better.** The visitor can explore, play, read, discover a genuine programme, or enquire for their team without crossing into another visual universe. The result should feel **unmistakably ASAH**: faceted, colourful, kinetic when earned, precise when quiet, and genuinely fun.

---

*End of design.md — Version 2.0 · 12 November 2026.*
