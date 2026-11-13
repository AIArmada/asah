# ASAH — Creative Experience & Production Art Direction

## Intent

ASAH is not a catalogue of AI tools. It is an invitation to discover what a person can make, solve or change after gaining practical skills. The guiding homepage question is **“What could you do if you knew how?”**

The visual expression must be **varied but recognisably ASAH**. Do not replicate the same purple-blue neon gradient across all assets, and do not replace it with an equally repetitive golden sunrise. Brand continuity comes from:
- prismatic, sharpened faceted geometry and the six-colour ASAH mark;
- people with curiosity and agency rather than generic robots doing everything;
- tangible outcomes and glimpses of practice, with clear links to real training;
- confident layout, expressive visual composition and warm writing;
- a progression from wonder → experiment → skill → meaningful work.

## Art families and palette

A single website needs distinct emotional registers:

| Family | Use | Visual references | Tonal emphasis |
|---|---|---|---|
| Wonder | Homepage hero, opening invitation | Editorial outdoor exploration, sunrise world, large spacious photography/illustration | Cream `#FFF9EC`, orange `#F4A24B`, pine `#275946` |
| Making | Artwork, video, music, brand concepts | Mixed media, visual collage, hands-on workshops, studio atmosphere | Coral `#E76F4B`, paper white, amber, rose-red |
| Thinking | Finance, productivity, research | Legible dashboards, realistic workspaces, green graphics | Forest `#1B3C32`, moss, lime `#E4F27C` |
| Play | Play Lab, games, 3D | Floating islands, cartoon environments, physical or digital puzzles | Fresh greens, sky cyan, golden-yellow, natural white |
| People | Training, real stories, teams | Diverse learners, workshops, candid-feeling group scenes | Linen, soft sage, terracotta, natural skin tones |
| Building | Agents, tools, MCP, coding, CLI | Geometric diagrams, charcoal code, citrus-green technical elements | Graphite `#172B29`, sharp lime, green, selective coral |

**Never assign one colour to every image.** Even within a family, combine different artistic mediums—photography, collage, isometric diagrams, illustration and useful product screenshots.

## The asset library

All **65 regenerated individual JPEGs** are committed in `public/images/asah-v2/`; the two original atlas images are retained as composition references. Production pages use named individual images, not runtime background cropping. JPEGs are optimised for web cards and background usage; replace particularly large heroes with `<picture>` variants if warranted during performance review.

### Examples

- Home: `hero-possibilities.jpg`; gallery: `project-finance.jpg`, `project-illustration.jpg`, `project-music.jpg`, `project-3d.jpg`, `project-games.jpg`, `project-ai-integrations.jpg`.
- Idea Studio: `project-games.jpg`, `project-branding.jpg`, `project-finance.jpg`, `project-illustration.jpg`, `project-3d.jpg`.
- Team training: `hero-teams.jpg`, `project-business-team.jpg`, `project-workflow-team.jpg`, `scene-workshop-discussion.jpg`.
- Course listing: `hero-community.jpg`; cards without published media use `App\Support\AsahArtwork::course()`.
- Why ASAH: `hero-exploration.jpg`, `hero-possibility-mountain.jpg`, `scene-thoughtful-learner.jpg`.
- Play Lab: `hero-play-lab.jpg` as an atmospheric enhancement; keep existing real playable game thumbnails.
- Stories: use real consented media first. Where unavailable, clearly mark `scene-team-learning.jpg` or other artwork **editorial illustration**.
- Textures: `pattern-botanical.jpg`, `pattern-green-contours.jpg`, `pattern-confetti.jpg`, `pattern-cream-paper.jpg`, `pattern-torn-yellow.jpg`.
- Learning-step mascots: `mini-explorer.jpg`, `mini-teacher.jpg`, `mini-analyst.jpg`, `mini-builder.jpg`.

## Page composition

**Homepage:** high-contrast readable message alongside an immersive hero; Idea Studio (choose a path), eight project possibilities (filter), ten inspiration examples (scrollable mobile gallery), you-don't-have-to-stay-in-your-lane human story, imagine-connect-create, simulated agent workflow, ASAH’s kinetic prism field, four hands-on practice steps, native Play Lab, real course and upcoming session data, real published training stories, clear individual/team CTA.

**Training catalogue:** framing around what the visitor could do, Idea Studio, then dynamic programme filters and actual course data; no invented classes, places, pricing or session dates.

**Course detail:** published cover art when available; editorial subject-specific fallback otherwise. Session booking, payment, metadata and registration forms must not be changed as part of an art-direction revision.

**Teams:** grounded examples of data, ideas and workflows; vivid human-centric illustrations; keep the actual enquiry form and validation unchanged.

**Stories:** documentary records win over generated art; never turn an invented generated scene into evidence or use it as an unnamed customer photo.

**Play Lab:** keep all four working puzzle engines; add visual atmosphere without changing controls, physics or score persistence.

## Motion & accessibility

GSAP and the optional Three.js universe should support, not compete with, the narrative. Respect `prefers-reduced-motion`, bandwidth-saving, visibility and mobile constraints. Preserve native links, semantic headings, lazy loading below the first fold, visible focus states and good contrast. All audio must be opt-in; the existing tiny sound sketch is browser-made and is never described as an AI-rendered recording. The agent workbench is a labelled simulation: no actual AI or API calls.

## Implementation conventions

- No new database schema was required.
- Styles load in order via `resources/css/app.css`: existing tokens/components → discovery → experience → chroma → inspiration.
- Decorative images should use `alt=""`; concept images should be labelled illustration; verified customer/session photographs should use grounded, factual alt text.
- The visual components are standard Blade/CSS/JS and are compatible with existing Laravel/Livewire navigation.
- The course artwork fallback is centralised in `App\Support\AsahArtwork`. Extend its keywords when a new category is published; do not duplicate mapping logic across views.
- The generated library may be replaced selectively by verified trainee-created outputs when permitted and genuinely available.

## Review & acceptance

1. Run `php artisan test --compact tests/Feature/AsahWebsiteTest.php` and `npm run build`.
2. Verify 65 non-atlas JPEG assets are present and all referenced paths resolve.
3. At desktop 1440px, tablet 768px and phone 390px, review first-fold copy, hero contrast and card crops.
4. Explore each Idea Studio choice, gallery filter, agent simulation, audio sketch and four working games.
5. Navigate back and forth with Livewire; ensure controls re-initialise and no JS listeners multiply.
6. Verify real course dates, prices, booking flow, team enquiry submissions, privacy, and documented story photos.
7. Performance: inspect mobile LCP, CLS, JS bundle size and 3D GPU impact. Disable or defer optional effects if they compromise usability.

**Release gate:** no merge into `main` until tests and browser QA pass. The PR remains in draft.
