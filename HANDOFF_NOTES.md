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

## [Rating honesty and freshness] 2026-12-14
- Ratings: `Groomer::hasReliableRating()` (5+ Google reviews) gates the star score. Fewer reviews shows "N Google reviews so far". `<x-rating>` renders cards and the profile panel, with an "as of Mon YYYY" date (`google_synced_at`, else `seeded_at`).
- Ranking: `scopeOrderedByQuality()` weights rating by review count (prior 4.6, weight 10), unrated last. Used on county, town, search (default sort) and nearby.
- Profile has "Read recent reviews on Google" (official Maps URL from the place ID). Claimed profiles show "Updated by owner <date>" (`owner_updated_at`, set when the owner saves).
- Removed `aggregateRating` from the JSON-LD (third-party ratings are not eligible) and fixed a real bug: a literal `@context` inside a Blade echo was compiled as the `@context` directive and corrupted the JSON-LD. It is now built in an `@php` block. Do not put `@context` directly in Blade echoes.
- `php artisan mdg:refresh-google [--dry-run] [--county=slug] [--limit=N]` refreshes rating, count and business status only (needs GOOGLE_PLACES_API_KEY in .env, remove it afterwards). Hides permanently closed unclaimed listings, reports claimed or not-found ones. Not scheduled; run by hand.
- Admin Listings has a "Claim prospects" filter (unclaimed, 10+ reviews, has a website).
- Google Maps Platform terms limit how long Places content (beyond place IDs) may be stored. Review them before relying on stored ratings long term.

## [Local content and add-your-business] 2026-12-14
- County pages: hand-written intro and 2 county FAQs per county in `config/county_content.php` (25 counties, shared FAQs at the top). `App\Support\LocalContent` adds data-driven sentences (counts, top areas, claimed). Town pages get a data-driven intro, nearby areas and the shared FAQs. FAQPage JSON-LD is built in `components/faq.blade.php` inside an `@php` block (never put a literal `@context` in a Blade echo).
- Add your business: `/add-business` (public form, honeypot, throttled) writes to `business_submissions` (pending). Admin > New businesses (`/admin/submissions`) shows possible duplicates (same phone or similar name), then Approve (choose county, optional area) creates a published, owner-claimed listing (`source=self_registered`, `status=claimed`), emails a set-password link; Reject emails the owner.
- Self-registered listings: no formatted address, lat/lng rounded to 2 decimals (about 1 km, search only), no map pin, no Google link, profile tile says "Added by owner".
- Counties we do not cover yet: the owner types it in "county_other"; admin can only approve under an existing county, otherwise reject.
- Cached county/town data sentences (`local:county:{id}`, `local:town:{id}`, 1 hour) are cleared on approval.
