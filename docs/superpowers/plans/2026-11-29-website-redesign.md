# alekseipoponin.com Rebuild & Redesign Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Replace the Laravel 9 site with a fresh Laravel 13 + Inertia 2 + Vue 3.5 + Tailwind 4 app that keeps the original layout identity, with updated content (Amsterdam, nina.care, OpenD2K) and an OpenStreetMap contact map.

**Architecture:** Fresh Laravel 13 skeleton copied into the existing repo on branch `redesign` (git history kept). One Inertia page (`Home`) with a photo card + section panel + floating menu; all copy lives in `resources/js/content.js`. Backend is only `POST /mail` (contact form → mail), no database.

**Tech Stack:** PHP 8.4, Laravel 13, inertiajs/inertia-laravel 2.x, @inertiajs/vue3 2.x, Vue 3.5, Vite (current), Tailwind CSS 4 (`@tailwindcss/vite`), Leaflet, Font Awesome Free, PHPUnit.

**Spec:** `docs/superpowers/specs/2026-11-29-website-redesign-design.md` — read it fully before any task; facts and copy there are fixed.

## Global Constraints

- PHP ≥ 8.3 (local 8.4.27); Laravel 13.x; no database usage (session/cache/rate limiter = file locally, array in tests).
- Title on card: `Senior Full Stack Web Developer`. Bio says `12+ years`. Location: `Amsterdam, Netherlands`.
- nina.care: `2024 — present`, "Platform matching families with au pairs & babysitters.", link `https://nina.care`.
- IMEMO: `2014 — 2024`.
- No phone number, no Facebook, no primakovreadings.com, no Google Maps (key `AIzaSy...` must not appear anywhere in the working tree).
- Card links: LinkedIn `https://linkedin.com/in/aleksei-poponin-495465ab`, GitHub `https://github.com/Alexpop2`, email `mailto:alekseipoponin@alekseipoponin.com`.
- Contact mail goes to `alekseipoponin@alekseipoponin.com`, from `noreply@alekseipoponin.com` ("No Reply"), reply-to = sender.
- Fonts: Cinzel (headings), Inter (body) — via fonts.bunny.net.
- Palette: page bg radial `#3a3f47 → #1b1e23 → #121418`; cards `#f5f5f4`; tiles white with `#e7e5e4` border; dark accent `#111`; muted text `#78716c`.
- Map centre `[52.3676, 4.9041]`, zoom 12, OSM tiles `https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png` with attribution `© OpenStreetMap contributors`, grayscale via CSS filter.
- Commit after each task on branch `redesign`. Never touch the server.

## Review Focus

1. Narrow phones (320–390px wide): no tile, chip row, or card overflows horizontally; stack chips wrap as whole chips. → Task 5/6 browser checks at 375px.
2. Rapid repeated form submits: the 6th within a minute shows a friendly error under the form, not Inertia's raw 429 modal. → Task 3 test `test_rate_limit_returns_validation_error`.
3. Real-world form input: emails up to 254 chars, non-Latin names (e.g. "Алексей"), multi-line messages with `<script>` are accepted and rendered escaped in the mail. → Task 3 tests.
4. Map tiles fail / offline: contact details and form still visible and usable; map area shows a neutral background, no JS error breaks the page. → Task 7 step (block tile host in devtools, check).
5. Keyboard & screen-reader users on desktop: hidden sections are not focusable/announced (`inert`), menu buttons have `aria-current`. → Task 4 step + Task 4 check.

---

### Task 1: Fresh Laravel 13 skeleton on branch `redesign`

**Files:**
- Replace: everything except `.git/`, `public/assets/`, `public/*.png|ico|svg|xml|webmanifest` (favicons), `docs/`, `.superpowers/`
- Modify: `.gitignore` (skeleton's + `.superpowers/` + `.DS_Store`), `.env.example`
- Test: `tests/Feature/HealthTest.php`

**Interfaces:**
- Produces: working Laravel 13 app, `php artisan test` green, `.env` local with `SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`, `MAIL_MAILER=log`, `DB_CONNECTION=sqlite` (unused).

- [ ] **Step 1:** `git checkout -b redesign` from `dev`.
- [ ] **Step 2:** `composer create-project laravel/laravel <scratchpad>/skel "^13.0"` (no starter kit). Delete old app files (keeping the list above), copy skeleton in (`rsync -a --exclude .git`). Delete the skeleton's `database/migrations/*` and `database/database.sqlite` (no DB is used); leave `config/database.php` default.
- [ ] **Step 3:** Set `.env.example` / `.env`: `APP_NAME="Aleksei Poponin"`, `APP_URL=http://localhost:8000`, the drivers above, `MAIL_FROM_ADDRESS=noreply@alekseipoponin.com`, `MAIL_FROM_NAME="No Reply"`. `php artisan key:generate`.
- [ ] **Step 4:** Write `tests/Feature/HealthTest.php::test_up_endpoint_ok` — `GET /up` assertOk. Delete skeleton example tests.
- [ ] **Step 5:** Run `php artisan test` → PASS. `php artisan about` shows Laravel 13.x, PHP 8.4.
- [ ] **Step 6:** Commit `chore: fresh Laravel 13 skeleton` (include the spec and plan docs).

### Task 2: Inertia + Vue + Tailwind 4 shell, meta tags, content file

**Files:**
- Create: `resources/js/app.js`, `resources/js/Pages/Home.vue` (placeholder), `resources/js/content.js`, `resources/css/app.css`, `app/Http/Middleware/HandleInertiaRequests.php` (via `php artisan inertia:middleware`)
- Modify: `resources/views/app.blade.php` (rename from welcome), `routes/web.php`, `bootstrap/app.php`, `vite.config.js`, `package.json`
- Test: `tests/Feature/HomePageTest.php`, `tests/Feature/ContentTest.php`

**Interfaces:**
- Produces: route `GET /` named `home` → `Inertia::render('Home')`; shared prop `flash.message` (string|null) from `session('message')`; `content.js` default export:
  ```js
  export default {
    person: { name, title, location, bioShort, years: '12+', photo: '/assets/aleksei_poponin.png',
              links: [{ label, href, icon }] },          // LinkedIn, GitHub, Email only
    current: { company: 'nina.care', since: 2024, url: 'https://nina.care' },
    stack: ['PHP','Laravel','Vue','Inertia.js','Kotlin','Swift','C++'],
    experience: [{ years, company, role, note }],
    education: [{ years, school, degree }],
    skills: [/* existing 12 + 'Inertia.js','Kotlin','C++' */],
    languages: [{ name, level, extra? }],
    also: [string],
    projects: [{ id, title, kind, years?, role?, summary, details?: [string],
                 images: [{ src, alt }], links: [{ label, href }], featured?: bool, credit?: string, version?: string }],
    contact: { email, location, map: { lat: 52.3676, lng: 4.9041, zoom: 12 } },
  }
  ```
  Fill every value from the spec + current components (`git show dev:resources/js/Components/Resume.vue` etc.). Project order: opend2k, ninacare, imemo, afjournal, coopnotes.

- [ ] **Step 1: Failing tests.**
  `HomePageTest::test_home_renders_inertia_page` — `withoutVite()`, `GET /` → `assertInertia(fn ($p) => $p->component('Home'))`.
  `HomePageTest::test_home_has_seo_meta` — response `assertSee('<meta name="description"', false)`, `assertSee('og:title', false)`, `assertSee('og:image', false)`, `assertSee('Aleksei Poponin', false)`.
  `ContentTest::test_content_file_has_required_facts_and_no_forbidden_data` — read `resources/js/content.js` as text; assertStringContainsString for `Senior Full Stack Web Developer`, `12+`, `Amsterdam`, `nina.care`, `au pairs & babysitters`, `OpenD2K`, `2014 — 2024`, `Inertia.js`; assertStringNotContainsString (case-insensitive) for `facebook`, `tel:`, `+90`, `primakovreadings`, `Patience`.
  `ContentTest::test_no_google_maps_key_in_repo` — recursively scan `app/ resources/ routes/ config/ public/` (excluding `public/build`) for `AIzaSy` and `maps.googleapis`; assert none.
- [ ] **Step 2:** `php artisan test` → the three content/home tests FAIL.
- [ ] **Step 3:** Install: `composer require inertiajs/inertia-laravel:^2.0`; `npm i vue @inertiajs/vue3 leaflet @fortawesome/fontawesome-free` and `npm i -D @vitejs/plugin-vue @tailwindcss/vite tailwindcss laravel-vite-plugin vite`. Register middleware in `bootstrap/app.php` (`$middleware->web(append: [HandleInertiaRequests::class])`). `app.blade.php`: `@vite`, `@inertiaHead`, `@inertia`, fonts link, favicon links (copy from `git show dev:resources/js/Layouts/AppLayout.vue`), `<meta name="description">`, OG/Twitter tags (`og:image` = `/assets/og.png`, create a 1200×630 image from the photo + name on dark bg). Tailwind 4: `@import "tailwindcss";` + `@theme` tokens for the palette and fonts (`--font-display: "Cinzel"`, `--font-sans: "Inter"`).
- [ ] **Step 4:** Write `content.js`. Copy OpenD2K images: `~/Projects/opend2k/docs/media/3d-dusk.jpg` → `public/assets/projects/opend2k-3d.jpg`, `enhanced-night.jpg` → `public/assets/projects/opend2k-night.jpg` (resize to ≤1600px wide, ≤300KB). Move existing project PNGs to `public/assets/projects/`; delete `primakovreadings.png`.
- [ ] **Step 5:** `php artisan test` → PASS; `npm run build` → succeeds.
- [ ] **Step 6:** Commit `feat: inertia/vue/tailwind shell, seo meta, content file`.

### Task 3: Contact form backend

**Files:**
- Create: `app/Http/Controllers/ContactController.php`, `app/Http/Requests/ContactRequest.php`, `app/Mail/ContactMessage.php`, `resources/views/emails/contact.blade.php`
- Modify: `routes/web.php`, `app/Providers/AppServiceProvider.php`
- Test: `tests/Feature/ContactTest.php`

**Interfaces:**
- Produces: `POST /mail` named `mail`, middleware `throttle:contact`; fields `name`, `email`, `message`, honeypot `website`. On success: `redirect()->back()->with('message', 'Your message has been sent')`. Validation errors in standard error bag (`name`, `email`, `message`).
- `ContactMessage::__construct(public string $senderName, public string $senderEmail, public string $body)`; envelope from `noreply@alekseipoponin.com`/"No Reply", `replyTo` sender, subject `Website contact: {name}`.

- [ ] **Step 1: Failing tests** (all use `Mail::fake()`):
  - `test_valid_message_is_mailed` — post name `Алексей`, 254-char valid email, multi-line message with `<script>x</script>` → redirect, session `message` = `Your message has been sent`, `Mail::assertSent(ContactMessage::class, fn ($m) => $m->hasTo('alekseipoponin@alekseipoponin.com') && $m->hasReplyTo($email))`.
  - `test_mail_body_escapes_html` — render `new ContactMessage(...)` → contains `&lt;script&gt;`, not `<script>`.
  - `test_validation` — missing fields → errors on `name`,`email`,`message`; name 101 chars, message 5001 chars, `email`=`not-an-email` → errors.
  - `test_honeypot_fakes_success` — `website`=`http://spam` → same success redirect/flash, `Mail::assertNothingSent()`.
  - `test_rate_limit_returns_validation_error` — 5 valid posts OK; 6th → redirect back with error on `message` containing `Too many messages`, `Mail::assertSentCount(5)`.
- [ ] **Step 2:** Run `php artisan test --filter=ContactTest` → FAIL.
- [ ] **Step 3:** Implement. Rules: `name required|string|max:100`, `email required|email|max:254`, `message required|string|max:5000`, `website nullable`. Rate limiter in `AppServiceProvider::boot`: `RateLimiter::for('contact', fn (Request $r) => Limit::perMinute(5)->by($r->ip())->response(fn () => back()->withErrors(['message' => 'Too many messages. Please try again in a minute.'])->withInput()))`. Email view: escaped `{{ }}`, message with `white-space: pre-wrap`.
- [ ] **Step 4:** Run → PASS.
- [ ] **Step 5:** Commit `feat: contact form with honeypot and rate limit`.

### Task 4: Layout shell — photo card, section panel, floating menu

**Files:**
- Create: `resources/js/Layouts/AppLayout.vue`, `resources/js/Components/PersonCard.vue`, `resources/js/Components/SectionPanel.vue`, `resources/js/Components/SectionHeading.vue`, `resources/js/Components/FloatingMenu.vue`, `resources/js/Components/Tile.vue`
- Modify: `resources/js/Pages/Home.vue`

**Interfaces:**
- Consumes: `content.js` (`person`, `current`).
- Produces: `Home.vue` holds `const section = ref<'about'|'resume'|'projects'|'contact'>('about')`; renders `<SectionPanel :id :active>` per section with slot. `FloatingMenu` props `{ modelValue: string }`, emits `update:modelValue`. `Tile` props `{ dark?: boolean, as?: string }`, slot. `SectionHeading` slot (Cinzel + 12×3px black dash).
- Behaviour (match mockup `evolved-original-v4.html` and the original `dev` branch Container/DescriptionCard/Menu):
  - lg+: centred container `max-w-7xl`, height `min(85vh, 720px)`; card fixed width 420–460px left; panels absolutely stacked on the right, inactive ones `opacity-0 invisible` + `inert`, 300ms fade; panel content scrolls internally.
  - <lg: card on top (full width, max 500px), all panels stacked vertically, menu fixed bottom full-width; menu click smooth-scrolls to the section (`scrollIntoView`) and an IntersectionObserver updates the active item.
  - Menu: icon + label per item (Font Awesome: `fa-regular fa-user`, `fa-regular fa-rectangle-list`, `fa-solid fa-briefcase`, `fa-regular fa-envelope`), active item `aria-current="true"` and bold black.
  - PersonCard: photo box 62% height, `background: url(photo) 50% 0 / auto 135% no-repeat, radial-gradient(...)`, `grayscale`, bottom fade to card colour; head must never be cropped at any breakpoint. Name in Cinzel, title, dark pill `● nina.care · Amsterdam`, icon links with `aria-label`s.

- [ ] **Step 1:** Build components; temporary placeholder text in each panel.
- [ ] **Step 2:** `npm run build` passes; `php artisan test` passes.
- [ ] **Step 3: Browser check** (`php artisan serve` + `npm run dev`, use a browser tool): at 1440×900 only About visible, menu switches panels with fade, Tab key never focuses into hidden panels; at 375×812 card on top, sections stacked, menu fixed bottom, active item follows scroll; photo shows the full head at both sizes. Screenshot both.
- [ ] **Step 4:** Commit `feat: layout shell with photo card, panels and floating menu`.

### Task 5: About and Resume sections

**Files:**
- Create: `resources/js/Sections/AboutSection.vue`, `resources/js/Sections/ResumeSection.vue`, `resources/js/Components/Chip.vue`, `resources/js/Components/TimelineItem.vue`

**Interfaces:**
- Consumes: `Tile`, `SectionHeading`, `content.js` (`person`, `current`, `stack`, `projects[0]`, `experience`, `education`, `skills`, `languages`, `also`).

- [ ] **Step 1: About** — bento grid (3 cols lg, 2 cols sm, 1 col <400px): bio tile full width; dark "Currently · nina.care · since 2024" tile (1×2); OpenD2K tile 2×2 using `opend2k-night.jpg` with caption, clicking switches to Projects; "Based in Amsterdam" tile with a CSS grid-paper map look and dot (no Leaflet here); "Find me · GitHub · LinkedIn" tile; full-width stack tile with `Chip`s (`whitespace-nowrap`, row wraps between chips).
- [ ] **Step 2: Resume** — two-column on md+: Experience (nina.care then IMEMO) and Education via `TimelineItem` (years badge, title, subtitle); Skills as chips; Languages; Also. No soft skills.
- [ ] **Step 3:** `npm run build`, `php artisan test` pass. Browser check at 1440, 768, 375 (Review Focus 1): no horizontal scroll (`document.documentElement.scrollWidth <= innerWidth`), no chip broken across lines.
- [ ] **Step 4:** Commit `feat: about and resume sections`.

### Task 6: Projects section

**Files:**
- Create: `resources/js/Sections/ProjectsSection.vue`, `resources/js/Components/ProjectTile.vue`

**Interfaces:**
- Consumes: `Tile`, `content.js` `projects`.
- ProjectTile props `{ project: Project, size: 'featured'|'tall'|'wide'|'small' }`.

- [ ] **Step 1:** Bento (4 cols lg): OpenD2K featured 3×3 (`opend2k-3d.jpg`, "Open source · featured" tag, summary, buttons Trailer / GitHub / `v{version}`, small credit line `Original game art © Westwood Studios / Electronic Arts`); nina.care dark tall 1×3 (Work · 2024 — now, title, summary, link); IMEMO wide 2×2 (imemo + reb images `object-contain`, summary; button "Details" toggles an inline list of `details` with `aria-expanded`); afjournal and Coopnotes small 1×2 with screenshot + title, whole tile is a link (`target="_blank" rel="noopener"`). On <lg all tiles full width, stacked in the same order.
- [ ] **Step 2:** Try resolving each t.ly link (`curl -sI`); if it redirects to a stable final URL, put the final URL in `content.js`, else keep t.ly.
- [ ] **Step 3:** Build + tests pass; browser check 1440 and 375, all links open correct targets.
- [ ] **Step 4:** Commit `feat: projects section`.

### Task 7: Contact section with OpenStreetMap

**Files:**
- Create: `resources/js/Sections/ContactSection.vue`, `resources/js/Components/OsmMap.vue`, `resources/js/Components/Form/TextInput.vue`, `resources/js/Components/Form/TextArea.vue`

**Interfaces:**
- Consumes: `content.contact`, `POST /mail` (Task 3), shared `flash.message`.
- `OsmMap` props `{ lat: number, lng: number, zoom: number }`; imports `leaflet` + `leaflet/dist/leaflet.css` in `onMounted` (dynamic import), `scrollWheelZoom: false`, one circle marker; container `bg-stone-200`, tiles `filter: grayscale(1) contrast(.95)`; destroys map `onBeforeUnmount`; `invalidateSize()` when its panel becomes active.

- [ ] **Step 1:** Contact section: map tile (h-56), "Location: Amsterdam, Netherlands", email link; form with labelled inputs, hidden honeypot `website` (`tabindex="-1"`, `autocomplete="off"`, visually hidden, not `display:none`), `useForm` from `@inertiajs/vue3`, `preserveScroll: true`, reset on success, success alert from `flash.message`, field errors under fields, submit disabled while processing.
- [ ] **Step 2:** Build + tests pass.
- [ ] **Step 3: Browser check:** submit valid form → success alert and `storage/logs/laravel.log` contains the mail; submit 6 times → "Too many messages" under message field (Review Focus 2); block `tile.openstreetmap.org` in devtools/route → page still works, no console errors besides failed tile requests (Review Focus 4); map displays correctly after switching from About to Contact on desktop.
- [ ] **Step 4:** Commit `feat: contact section with OpenStreetMap`.

### Task 8: Final cleanup and verification

**Files:**
- Modify: `README.md` (how to run locally, where content lives, deploy needs PHP ≥ 8.3)
- Delete: any leftover old files (`resources/sass`, `vue3-google-map`, Ziggy, `@vueuse/motion`, old components)

- [ ] **Step 1:** `grep -rn "AIzaSy\|facebook\|+90\|primakov\|maps.googleapis" --exclude-dir={vendor,node_modules,.git,public/build,docs,.superpowers} .` → no hits.
- [ ] **Step 2:** `php artisan test` all PASS; `npm run build` succeeds; `composer audit` and `npm audit --omit=dev` show no high/critical.
- [ ] **Step 3:** Full browser pass at 1440×900, 1024×768, 390×844, 320×640: compare with mockups, screenshots saved to the scratchpad; Lighthouse (or equivalent) accessibility ≥ 90.
- [ ] **Step 4:** Commit `chore: cleanup and docs`. Report to Aleksei with screenshots; remind to revoke the old Google Maps key.
