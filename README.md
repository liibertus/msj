# Mentawai Surf Journey — msjv34

## Previous update (v30)
- Removed the extra FAQ closing call-to-action because it repeated the site-wide footer CTA. The global footer CTA remains available.
- Replaced the FAQ “Need a hand?” question-mark badge with a clear telephone handset icon; the icon also appears in the FAQ empty state.
- Removed the obsolete FAQ closing CTA fields from Site Settings so the CMS only exposes settings still used by the page.
- Audited other public pages: the homepage closing feature, destination planning panel, and Stay/Gallery parallax sections remain because their content and page-specific purpose differ from the duplicate FAQ closing band.
- No database schema migration is required. Legacy `faq_cta_title` and `faq_cta_body` values, if present from earlier versions, are no longer read or editable.

## Local run / upgrade
Keep your existing `.env` and `storage/app/public` when upgrading. From the project root:

```bash
composer install
npm install
php artisan optimize:clear
npm run build
php artisan serve
```

Do not run `migrate:fresh` or regenerate `APP_KEY` for this update.


## v31 revision notes

- Redesigned the How We Work section on The Surfcamp page with three clearer process cards and a local-host note.
- Stay, Getting Here, Destinations, and Gallery each retain one bespoke main CTA section. The shared footer CTA band is hidden on those four routes to avoid repetition.
- Removed the extra Stay hero button row and FAQ teaser CTA section, and removed the Getting Here fallback CTA duplicate.
- Gallery's parallax CTA uses a horizontal, responsive layout distinct from Stay, Getting Here, and Destinations.
- No database migrations are required for this presentation-only revision.


## v32 revision notes

- Redesigned the homepage “THE ESCAPE BEGINS HERE” section with a stronger editorial layout, a contrasting trip-planning panel, and three responsive feature cards. The inline “Discover The Surfcamp” link was removed from this intro to reduce competing actions.
- Removed the separate Google Reviews CTA band from the homepage; the final “Start planning” section remains as the single dedicated closing CTA section.
- Removed card-wide divider rules around the Surf Journal article footer while preserving the existing “Read story” link treatment.
- Added like and approved-comment counts with matching line icons to the Surf Journal article cards, plus a functional share action and persistent share counter.
- Added migration `2026_10_15_000002_add_shares_count_to_journal_posts.php`. A successful native share or link-copy action increments `journal_posts.shares_count`; the operation does not change the article's editorial `updated_at` timestamp.



## v33 revision notes

- Removed the homepage closing CTA section headed “YOUR NEXT CHAPTER IS OUT THERE” / “The ocean is calling. Will you answer?”.
- Hid the global navigation and footer CTA bands on Sign In and Register pages; the authentication form actions and Sign In/Create Account links remain available.
- Vertically centred the left-side visual copy on Sign In and Register pages while keeping the text left-aligned.
- Applied a consistent card refresh across public pages and CMS areas, including improved surfaces, rounded corners, restrained shadows, hover states, and responsive spacing.
- Updated SPA navigation to scroll smoothly to the top when changing pages. Standard scroll behaviour stays smooth and respects the user's reduced-motion preference.
- No database migration is required for this presentation and interaction update.


## Fresh local setup (msjv33)

Run these commands from the project root in the order shown:

```bash
cp .env.example .env
composer install
npm install
php artisan key:generate
php artisan migrate
php artisan db:seed --class=GettingHereContentSeeder
php artisan optimize:clear
npm run build
php artisan storage:link
php artisan serve
```

Configure the database connection in `.env` before running migrations. For an existing working install, keep your existing `.env`, `APP_KEY`, database and `storage/app/public` uploads; run the migration and asset build instead of regenerating the key or replacing environment values.


## v34 revision notes

- Simplified the homepage hero by removing the partner watermark line, “Made for surf travellers”, the slide count, location strip and scroll prompt. Removed decorative destination-card index/category badges while preserving the image links and titles.
- Cleaned demo accommodation/facility illustration SVGs by removing embedded partner branding and category/slogan text. The artwork remains in place until host-approved photography is uploaded through the CMS.
- Redesigned Stay content rows as restrained, padded cards. Removed image number/category overlays, repeated category kicker/rule, “Confirm with local host” status text and the bottom divider/“Ask about this space” link.
- Restored the “Plan Your Trip” navbar CTA on Sign In and Register to match the rest of the site.
- Kept the homepage free of the closing “YOUR NEXT CHAPTER IS OUT THERE” CTA band; the reusable band remains available on other pages where previously configured.
- No database migration is required.

## Fresh local setup (msjv34)

For a clean local setup, run the existing project setup commands from the project root:

```bash
cp .env.example .env
composer install
npm install
php artisan key:generate
php artisan migrate
php artisan db:seed --class=GettingHereContentSeeder
php artisan optimize:clear
npm run build
php artisan storage:link
php artisan serve
```

For an existing site, keep the existing `.env`, `APP_KEY`, database and user-uploaded files under `storage/app/public`; do not regenerate your key or overwrite host uploads.


## MSJ v35 revision notes

- Refined Stay & Accommodation cards using the existing CMS-managed category, title, description, room configuration, guest capacity, highlights, and locally uploaded image fields.
- Removed placeholder `SAMPLE CONTENT` copy from the starter facility records; the seeder refreshes only obvious legacy placeholder descriptions and preserves editor-written copy and uploaded imagery.
- Added editable CMS settings for Stay section headings/labels so public copy is managed from Site Settings → Stay & Accommodation Page.
- Grouped the Stay content editor fields and added a CMS list preview that shows each card image, category, capacity/configuration, and internal availability status.
- “Not available” Stay entries are hidden from the public list while remaining editable in CMS. No database table columns were added; one additive settings migration seeds only missing CMS keys.
- Reworked Surf Journal card internals with a dedicated padded content wrapper to keep article titles and descriptions away from the card edges.

After extracting the ZIP, run the project setup commands from this README. To populate or refresh the standard travel and accommodation starter content on a development database, run `php artisan db:seed --class=GettingHereContentSeeder`. The seeder preserves editor-written facility text and uploaded images.


## msjv2 revision notes — Promotions edit form

- Fixed the Promotions CMS edit form to preserve configured field keys during field grouping. Existing promotion title, slug, selected package, description, dates, conditions, image, and active status now bind to their saved values instead of rendering as blank inputs.
- Preserved the existing grouping behavior for every CMS resource other than Promotions. No schema migration or changes to package/public-page logic are required for this follow-up fix.


## msjv3 revision notes — CMS edit values across all content CRUD modules

- Fixed the shared CMS content form to preserve configured field-name keys when grouping fields into sections.
- This applies consistently to Packages, Promotions, Destinations, Getting Here, Stay & Accommodation, FAQs, Gallery, Surf Journal, and other content resources rendered through the shared form.
- This corrects edit forms that previously rendered blank values because numeric indexes were used instead of database attribute names. Existing records and schema are unchanged; no database migration is required.
- The fix is limited to the shared CMS form and this README. No controller, model, package pricing, promotion logic, or public page behavior was changed for this revision.

For an existing local installation, keep your current `.env`, `APP_KEY`, database, and uploaded files. From the project root run:

```bash
php artisan optimize:clear
php artisan serve
```
