# alekseipoponin.com — rebuild & redesign

Date: 2026-11-29 · Status: draft for approval

## Intent

alekseipoponin.com was built in 2022 (Laravel 9, Inertia, Vue 3, Tailwind 3). It feels outdated and
Aleksei is getting more visibility (OpenD2K), so the site needs to look current and say what he does
now. He explicitly does **not** want a generic "AI-made" portfolio that looks like every other site:
the original design's identity must survive.

Content is also stale: he moved to Amsterdam, has worked at nina.care since 2024, and has a new
flagship open-source project, OpenD2K.

The stack is end-of-life (Laravel 9, PHP 8.1) and gets replaced as part of this work.

## Scope of this document

This covers **building the new site locally** only. The server upgrade (Ubuntu 22.04 → current LTS,
PHP 8.4, in place, on 46.254.21.84, which also runs mail and VPN) is a separate, later project and is
a prerequisite for deploying, since Laravel 13 needs PHP ≥ 8.3 and the server has 8.1.

## Goals

- Modern stack: PHP 8.4, Laravel 13, Inertia 2, Vue 3.5, Tailwind 4, Vite (current).
- Redesign that keeps the original layout and character (see Design) and evolves it.
- Updated content: Amsterdam, nina.care, OpenD2K, 12+ years, new title.
- Google Maps replaced by OpenStreetMap; the hard-coded Google Maps API key is gone from the code.
- Contact form keeps working (sends to alekseipoponin@alekseipoponin.com via the existing mail server).
- All page text lives in one data file so future content edits don't touch components.

## Non-goals

- Server/OS upgrade and deployment (separate project).
- CMS, admin panel, database-backed content, blog, i18n.
- Inertia SSR (dropped; see Decisions).

## Anti-goals (failure even if it works)

- Looking like a template / generic bento portfolio. The photo card + switching panel + floating
  menu + Cinzel + grayscale identity must be recognisably the same site.
- Publishing a phone number or a Facebook profile.
- Any Google Maps key or other secret in frontend code.

## Approaches considered

- **A. Fresh Laravel 13 skeleton in the same repo, port the small backend** (one controller, one form
  request, one mailable, one email view, favicons/assets), rebuild the frontend. **Chosen.** The app
  is tiny and the frontend is being rewritten anyway; this avoids four upgrade guides and leaves no
  Laravel 9 config cruft.
- B. Step-by-step upgrade 9 → 10 → 11 → 12 → 13. Rejected: lots of work to preserve files that are
  mostly being replaced.
- C. Static site, no Laravel. Rejected: Aleksei wants the PHP stack updated, and the contact form needs
  a backend to send through his own mail server.

Work happens on a new branch off `dev` (e.g. `redesign`); git history is kept.

## Design (agreed via mockups)

Reference mockups: `.superpowers/brainstorm/94737-1795980958/content/evolved-original-v4.html` (About)
and `projects-v3.html` (Projects). Not committed (gitignored); they are throwaway HTML but show the
intended look.

### What stays from the original

- Desktop (lg+): a tall **photo card on the left** and a **panel on the right** that shows one section
  at a time, switched by a **floating menu at the bottom** (About · Resume · Projects · Contact) with
  a fade transition. Mobile: card on top, sections stacked, menu fixed at the bottom (as today).
- **Cinzel** for headings, with the short dash before section titles.
- **Grayscale** palette.
- The cut-out photo (`public/assets/aleksei_poponin.png`, transparent PNG) on a soft gray glow.

### What changes

- Page background: deep charcoal radial gradient (≈ #3a3f47 → #121418) so the cards stand out.
- Cards: off-white (≈ #f5f5f4), larger radius (~14px), deeper shadow.
- Body type: regular/medium weight sans (system/Inter-like), replacing the very thin extralight text.
- Photo: grayscale, aligned to top and horizontally centred on the face (`background-size` taller than
  the box, `background-position: 50% 0`), fades into the card at the bottom. Must not crop the head.
- Card shows: name (Cinzel), **Senior Full Stack Web Developer**, a dark pill "● nina.care ·
  Amsterdam", and icon links: LinkedIn, GitHub, email. **No phone, no Facebook.**
- Sections use **bento tiles** inside the panel (white tiles, thin border, ~10px radius); dark accent
  tile (#111) for "current job".
- Section header style: Cinzel, slight letter-spacing, black dash.

### Sections & content

**About** (bento):
- Bio tile (full width): "Full-stack developer, 12+ years. Web at nina.care; native C++ game engines in
  my spare time." (wording may be polished, facts fixed).
- "Currently" dark tile: nina.care, since 2024.
- OpenD2K tile (2×2) with screenshot.
- "Based in Amsterdam" tile with small map-like visual (static styling, not the live map).
- "Find me" tile: GitHub · LinkedIn.
- Stack tile (full width) as chips: PHP · Laravel · Vue · Inertia.js · Kotlin · Swift · C++. Chips must
  not wrap mid-tile awkwardly (this was explicitly flagged).
- The old "My Services: Frontend / Backend" block is removed.

**Resume:**
- Experience: nina.care, 2024 – present, Senior Full Stack Web Developer (au pair & babysitter
  platform). IMEMO RAS (Primakov National Research Institute of World Economy and International
  Relations), 2014 – 2024, Full Stack Web Developer.
- Education: unchanged (Master's MIREA 2015–2018; Bachelor's MESI 2011–2015, full names as today).
- Skills: existing tags + Inertia.js, Kotlin, C++.
- Soft-skills tag list: **removed** (builder's proposal accepted by default; user did not object).
- Languages: English (professional working), German (elementary, Goethe A1), Russian (native) —
  unchanged.
- "Also": unchanged (Primakov Readings 2019 certificate; cameraman/video editor with polit.ru).

**Projects** (bento, order as below):
1. **OpenD2K** — featured, large tile, `docs/media/3d-dusk.jpg` from `~/Projects/opend2k`. "Native
   open-source rebuild of Dune 2000 (1998). C++20 · SDL3 · Metal / D3D12 / Vulkan. macOS, Windows,
   Linux, Android, iOS." Buttons: Trailer (https://www.youtube.com/watch?v=pWEZdnSceE8), GitHub
   (https://github.com/OpenD2K/opend2k), latest release (https://github.com/OpenD2K/opend2k/releases/latest).
   Show the version label from the content file (currently 0.0.3). Add the copyright note
   "Original game art © Westwood Studios / Electronic Arts" if a screenshot shows original art (3D
   dusk shot uses redesigned models; keep a small credit line anyway, as OpenD2K's README does).
2. **nina.care** — dark tile: "Work · 2024 — now", Senior Full Stack Web Developer, "Platform matching
   families with au pairs & babysitters." Link: https://nina.care. No screenshot.
3. **IMEMO RAS** — tile with imemo.png + reb.png and summary; full list (postgraduate application
   system, competition voting, academic council voting, REB statistics graphs, energy-economics
   graphs) shown on click/expand. Existing links kept.
4. **afjournal.ru** — screenshot tile, existing link.
5. **Coopnotes** — screenshot tile, existing link.
- **primakovreadings.com removed.**

Project links currently use t.ly short links; keep them unless the builder can verify the real
target URLs, in which case use the direct URLs.

**Contact:**
- OpenStreetMap via Leaflet, centred on Amsterdam (city level, ~52.3676, 4.9041, zoom ~11–12), no
  marker on a specific address (a subtle city marker is fine), grayscale-styled tiles (CSS filter) to
  match the palette, required OSM attribution visible.
- "Location: Amsterdam, Netherlands", email link.
- Contact form: name, email, message → POST `/mail` → mail to alekseipoponin@alekseipoponin.com,
  flash success message (as today).

## Decisions made by the builder (Claude) — user may override

- **No Inertia SSR.** Instead: proper `<title>`, meta description, Open Graph/Twitter tags and an OG
  image in the Blade root template.
- **Content in one data file** (e.g. `resources/js/content.js` or a PHP config passed as Inertia
  props — builder's choice) holding bio, jobs, education, skills, languages, projects, links.
- **Contact form hardening:** honeypot field + rate limit (e.g. 5/min per IP) on `/mail`; loosen
  validation limits (name ≤ 100, email ≤ 254, message ≤ 5000); escape output in the email (Blade
  default) and set reply-to to the sender's address.
- **No database.** Sessions, cache and rate limiter use file/array drivers instead of the Laravel 13
  skeleton's default SQLite/database drivers.
- Honeypot hits get a fake success response (bots learn nothing).
- Where mockup text and this document disagree, this document wins.
- Mail settings come from `.env` (no secrets committed). Local dev uses `MAIL_MAILER=log`.
- Font Awesome kept for icons (already used) unless the builder prefers an SVG icon set; either is fine.
- Ziggy (`route()` in JS) can be dropped if only one route is used from the frontend.
- `@vueuse/motion` may be replaced by CSS transitions.

## Constraints

- Local: PHP 8.4.27, Composer 2.8, Node 26 available.
- Server currently PHP 8.1 → **cannot deploy until the server project is done.** Do not touch the
  server in this project.
- The old Google Maps API key remains in git history; recommend Aleksei revoke it in Google Cloud.
- Responsive: must work well on phones (menu at bottom, stacked sections) and desktop.
- Accessibility basics: alt text, sufficient contrast, keyboard-usable menu and form.

## Left to the builder

- Exact component structure, file names, Tailwind theme tokens.
- Exact tile sizes per breakpoint, as long as the look matches the mockups and nothing wraps badly.
- Copy polish (facts above are fixed).
- Tests: at least feature tests for the contact form (validation, honeypot, rate limit, mail sent).
