# HANDOFF_NOTES.md

Append-only log. See SKILL.md "HANDOFF_NOTES.md protocol" and "Wave plan & file ownership" for the rules — no agent edits another agent's owned files without adding a note here first.

---

## [Wave 0] Infra & Data Agent — 2026-12-11

**Completed:**
- Laravel 13 (PHP 8.3) project scaffolded at repo root (`composer create-project laravel/laravel`).
- `.env`/`.env.example` set for production target: `APP_NAME="Mobile Dog Groomer"`, `APP_URL=https://mobiledoggroomer.co.uk`, `APP_TIMEZONE=Europe/London`, `DB_CONNECTION=mysql` in `.env.example` (local dev `.env` left on `sqlite` for fast iteration — switch to `mysql` against the real Hostinger DB per PRD §10.1 steps 1–2 before deploy).
- 8 migrations: `add_role_to_users_table`, `create_counties_table`, `create_towns_table`, `create_groomers_table`, `create_media_table`, `create_leads_table`, `create_subscriptions_table`, `create_reviews_table`. All run clean (`php artisan migrate:fresh`).
- 7 Eloquent models (`County`, `Town`, `Groomer`, `Media`, `Lead`, `Subscription`, `Review`) plus `User` extended with `role` + `groomers()`/`isAdmin()`/`isGroomer()`. `Groomer` has a `nearest()` haversine scope (MySQL-specific SQL — `acos`/`radians`/`cos`/`sin` — will NOT work against the local sqlite dev DB, only MySQL; don't be alarmed if a local test of that scope errors) and an `orderedByTier()` scope for free/Featured/Video Premium ordering (PRD §7.4).
- `GroomerImportSeeder` (idempotent, place_id upsert) imports `database/seeders/data/groomers_25_counties_FINAL.csv` — the real Wave 0 pull (PRD §8.3): **1,195 rows imported, 0 skipped**, 25 counties, 192 towns. Verified against PRD §6's published per-county counts (spot-checked Kent = 91, matches exactly). `DatabaseSeeder` also creates one admin user (`admin@mobiledoggroomer.co.uk`) — **change this password before deploy, it's a factory default.**
- Data-pull scripts referenced by PRD §8.2/§8.4 (discovery, detail pull, county confirmation) already exist from the Wave 0 data work itself — **not copied into this repo as `/data-import/`**, since PRD §8.3 and SKILL.md are explicit this is a one-time, already-completed pull, not a recurring app job. If a future expansion wave re-runs a similar pull (e.g. against the 60 incidental neighbouring-county records, or a new batch of counties), rebuild the scripts fresh from PRD §8.2's documented steps rather than assuming old throwaway scripts still exist somewhere — they don't live in this repo on purpose.

**Decisions made:**
- **Groomer = Listing, one table, not two.** SKILL.md's repo-layout note listed `Groomer, Listing` as separate models. Every field in PRD §8.1/§7.2/§7.3/§7.4 describes one profile entity; a separate 1:1 `listings` table would just be a join with no distinct v1 behavior. If a real reason to split them emerges later (e.g. a groomer entity owning multiple listings/locations), it's a clean migration from here — `groomers.user_id` is already nullable/many-per-user-capable.
- **Lead = Booking, one table, not two.** Same reasoning — PRD §3 non-goals explicitly rules out real calendar/slot-locking for v1, so a "request to book" submission and a lead are the same record with the same lifecycle. Table is named `leads` (matches PRD §7.5's own language — "every submitted lead is logged").
- **Town = confirmed_district, not a separate curated town list.** The final seed CSV only carries `confirmed_district` (the postcodes.io-resolved local authority, e.g. "Croydon", "Guildford"), not a clean "town name" distinct from that — Google's `formattedAddress` doesn't reliably separate the two. Used `confirmed_district` as the town level throughout. This is good enough for the county→town→profile hierarchy (PRD §7.1) but means some "towns" are really boroughs/districts (e.g. Greater London's towns are boroughs like "Croydon", "Hackney") — worth knowing when the Core Directory Agent writes town-page copy at Wave 1, so it doesn't assume every "town" page is a literal small town.
- `subscriptions` table is a Wave 0 schema placeholder only, not wired to Stripe. If Laravel Cashier is adopted at Wave 2, its own migration may supersede/extend this — don't assume this exact shape survives untouched.
- Skipped installing Laravel Boost (the starter kit's `CLAUDE.md` suggests it) — genuinely useful but optional, and the sandbox's network was already slow on `composer install`. Worth adding at Wave 1 if an agent wants the AI-tooling integration, not a Wave 0 blocker.

**Open items for next wave:**
- Hostinger Shared Business env itself has **not** been physically set up (PRD §10.1's 9 steps are written but not executed against the real hosting account — that needs Praveen's hPanel access, which isn't available from here). Whoever runs Wave 1 either needs that done first, or needs to keep developing locally/in a cloud sandbox until deploy day.
- No `.github` CI workflow set up for deploy yet — not scoped into Wave 0, flagging since PRD §10.1 step 4 assumes a `git pull` deploy flow that isn't automated yet.
- MySQL-specific SQL in `Groomer::scopeNearest()` is untested against real MySQL (only verified against sqlite for the parts sqlite can run, i.e. everything except that scope) — test postcode/location search against the actual Hostinger MySQL instance early in Wave 1, don't assume the haversine SQL is correct until it's been run for real.
- No `services_offered`/`price_guide` data exists yet for any listing (correctly — PRD §8.1 says this isn't available from Google, only from the owner at claim time) — Wave 1/2's profile page templates need a sensible empty-state for this, not an assumption that it's populated.

**Files owned:** `database/migrations/*`, `database/seeders/GroomerImportSeeder.php`, `database/seeders/DatabaseSeeder.php`, `database/seeders/data/*`, `app/Models/*`, `.env.example`, `composer.json`/`composer.lock`.

---

## [Wave 0] Design System Agent — 2026-12-11

**Completed:**
- "Golden Hour" design system defined — full rationale, palette table, type pairing, and component rules in `design-system.md` (repo root).
- Tokens implemented as Tailwind v4 `@theme` CSS variables in `resources/css/app.css` (teal/amber/video/sage/error scales + Fraunces/Inter font tokens) — a working starting point for Wave 1, not just a doc.

**Decisions made:**
- Did **not** reuse seofreetoolkit.com's "Electric Citrus" palette, despite PRD §9 referencing that site's pattern as precedent. The pattern being followed is the *methodology* (named system, defined tokens, a considered type pairing) — the actual colors need to differ because this is a trust-forward local-services directory, not a tools SaaS, and Electric Citrus's cool, high-saturation palette works against the "warm, approachable... not twee" brief. Full reasoning in `design-system.md`.
- Gave Video Premium its own color family (`video-*`, a warm red-orange) distinct from the `amber-*` accent used for Featured/CTAs — PRD §7.4 frames video as the flagship differentiator vs. Groomeroo, so it needs to read as visually distinct at a glance in search results, not just "amber plus a play icon."
- Did not build a full component inventory (buttons/cards/badges/spacing scale) at Wave 0 — that's real work to do against real page templates, not speculatively ahead of them. Flagged as a Wave 1 open item in `design-system.md`.

**Open items for next wave:**
- Logo/wordmark not designed — placeholder is the "Mobile Dog Groomer" wordmark set in Fraunces, `teal-700`.
- Google Fonts loading (Fraunces + Inter) not wired into any Blade layout yet, since no layouts exist — Wave 1's Core Directory Agent should add this when it builds the base layout, with `font-display: swap`.
- No component inventory/spacing scale yet — see `design-system.md` "Open items for Wave 1."

**Files owned:** `resources/css/app.css`, `design-system.md`, future Tailwind config additions.

---

## [Wave 1] Frontend port of the ChatGPT mockup (v6) — 2026-12-11

**Completed:**
- Ported the ChatGPT-designed site (Next.js source in `Downloads/Mobile-Dog-Groomer-Mockup-Source-v6`) to Laravel Blade + Tailwind v4. The visual identity (deep teal `#073b3a`, coral `#ff6b5b`, cream base, system serif headings, real logo/favicon/hero) is the user's chosen design and **supersedes "Golden Hour"** (see note at top of `design-system.md`). The earlier Claude canvas mockups are discarded.
- Pages: `/` home, `/search?location=`, `/{county}`, `/{county}/{town}`, `/{county}/{town}/{groomer}` (PRD §7.1 URL hierarchy; wrong town segment 301s to the canonical URL), `/claim` (GET/POST), plus `POST .../enquire` which writes a `Lead`.
- Layout `resources/views/layouts/app.blade.php`; components `x-icon`, `x-groomer-card`; tokens + component classes in `resources/css/app.css`. No web fonts (system stack) and no JS framework; `app.js` is ~20 lines (today's opening hours + mobile menu).
- Images optimised: hero 2.3 MB PNG -> 85 KB / 40 KB WebP (srcset), logo, favicon.ico/png, apple-touch icon, OG icon in `public/images/`.
- New `claim_requests` table + `ClaimRequest` model (migration `2026_12_11_130000`). Run `php artisan migrate`.
- Added JSON-LD `LocalBusiness` + `AggregateRating` on profiles and per-page title/description/canonical/OG tags (SEO agent can extend).
- Verified in a cloud sandbox on sqlite with all 1,195 seeded rows: every page returns 200 at 1440px and 390px, no console errors, no horizontal scroll, claim + enquiry forms save, validation errors show, 404s/301s behave.

**Decisions made:**
- The mockup's data model (specialities, "from £" prices, accepting-new-clients, radius, verification levels, private-address claims) does NOT exist in our Google-seeded data, so those blocks are replaced with honest equivalents: Google rating + review count, Claimed/Listed-via-Google labels, tier labels, owner-fill empty states for services/pricing/service area. Nothing is invented.
- Dropped the mockup's fake "interactive map" (random pin positions) and "Save favourites" (no backend). Real map (Leaflet/OSM using `lat`/`lng`) is a good Wave 2 item.
- Dropped "Open now" (Google's `openNow` is frozen at seed time). Opening-hours "today" highlight is done client-side so full-page caching stays correct.
- Modified Wave 0 file `app/Models/Groomer.php` (Infra agent's): `scopeOrderedByTier` now uses a portable `CASE` instead of MySQL-only `FIELD()`; added `initials()`, `ratingValue()`, `hoursRows()`, `url()` helpers.
- Home county list is cached 1 hour as plain arrays (Laravel 13 refuses to unserialize Eloquent objects from cache by default).
- Mockup's admin dashboard + CSV import + ChatGPT sign-in were NOT ported (ChatGPT-hosting specific). Admin review of `claim_requests`/`leads` still needs building.
- Did not install Laravel Boost (unchanged decision above).

**Open items:**
- `resources/views/welcome.blade.php` is now unused and can be deleted.
- Postcode search: full postcodes use postcodes.io + `Groomer::nearest()` **only on MySQL** (15-mile radius); on sqlite/failed lookup it falls back to matching the outward code in `formatted_address`. The MySQL path is untested — test on Hostinger early.
- Run `npm install && npm run build` (the `bunny` font plugin was removed from `vite.config.js`).
- Footer has no Privacy/Terms/Contact pages yet (links omitted rather than dead).
- Sitemaps, robots, canonical tuning, town/county intro copy: SEO agent.
- Email notification for new enquiries/claims not wired (transactional provider still an open PRD item).
- Remember to delete/rotate the Google API key and change the seeded admin password.

**Files owned by this note:** `resources/views/**`, `resources/css/app.css`, `resources/js/app.js`, `app/Http/Controllers/*`, `app/Services/PostcodeLocator.php`, `app/Models/ClaimRequest.php`, `routes/web.php`, `public/images/*`.

## [Launch features] Legal pages, admin inbox, owner accounts, maps — 2026-12-11
Built overnight while the user slept; tested locally on sqlite (15 automated tests + a browser run of the full claim -> approve -> owner login -> edit flow). Not yet verified on Hostinger.

**Added**
- Legal/contact: `/privacy`, `/terms`, `/cookies`, `/contact` (form emails the admin, honeypot + throttle), footer links. Text is plain-English UK GDPR style written by Claude: it is NOT legal advice, get it reviewed, and add a postal address / ICO registration details if the operator needs them.
- SEO: `/sitemap.xml` (dynamic, cached 12h, ~1,400 URLs) and static `public/robots.txt` (blocks /admin, /account, /login, /search).
- Auth: `/login`, forgot/reset password, role middleware (`role:admin`, `role:groomer`; wrong role gets 404). Reset links valid 24h (config/auth.php).
- Admin (`/admin`): overview, claims (approve/reject; unlinked claims need a listing picked), enquiries with status. Approving creates a groomer user, links the listing (status claimed, phone/email set) and emails a set-password link.
- Owner (`/account`): edit own listing (description, services from `config/mdg.php`, service area, radius, phone, website, enquiry email), see/mark own enquiries, change password. Owners can only open their own listing (404 otherwise).
- Email alerts: new claim, new enquiry (to admin; also to the groomer ONLY if the listing is claimed and has an email), approved/rejected claims, contact form. All wrapped in try/catch so a mail failure never loses a submission. Default `MAIL_MAILER=log` until SMTP is configured.
- Maps: Leaflet 1.9.4 bundled with Vite as a lazy chunk (loads only when a map scrolls into view); pins are CSS divIcons (no marker images); popups built with DOM nodes. On groomer, county, town and search pages. OSM tiles are mentioned in the privacy/cookie text.

**Decisions / things to know**
- Contact address is `contact@mobiledoggroomer.co.uk` (two g's) via `CONTACT_EMAIL` in `.env`. The user typed `mobiledoggrommer.co.uk`, which does not resolve as a domain. Change the one env var if that was intentional. The mailbox must exist in hPanel Emails, and DNS must point at Hostinger before it can receive mail.
- Enquiry success message is now honest for unclaimed listings (no promise of a reply).
- HomeController no longer crashes when there are zero counties.
- Not built: new self-registered listings (claims with no matching Google listing must be handled by email), photos, price guide editing, opening-hours editing, payments / Featured tiers.
- Seeded admin user is still `admin@mobiledoggroomer.co.uk`; the user says the password was changed on the server.
