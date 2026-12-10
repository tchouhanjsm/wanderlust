# Wanderlust Jaisalmer
A locally led desert experience and guest house website. Safari conversion first, accommodation second, combined trips third.

## Run (PHP 8.3+)
```sh
php tests/run.php
php -S 127.0.0.1:4173 -t public public/router.php
```
Open http://localhost:4173. No Composer or Node runtime needed. PHP requires PDO SQLite; cURL for WhatsApp. Booking requests use a private SQLite database. For Apache, set the document root to `public/` and enable mod_rewrite / AllowOverride FileInfo. For Nginx, route non-file requests to public/index.php. Use a supported PHP-FPM/Apache deployment, not the development server. Deploy the entire repository outside the public document root. Preview is noindex until launch approval.

## Browser QA (optional Node 22)
```sh
npm install --no-save --package-lock=false playwright@1.56.1
npx playwright install chromium
npm run qa
```
Run the PHP server first. CI checks lint, domain logic, HTTP and screenshots at six widths.

## Developer handover
- Start with [Architecture and page workflow](docs/ARCHITECTURE.md).
- One route registry: `app/Http/routes.php`; templates: `views/pages/`; shared components: `views/components/`.
- Catalogue and validation: `app/Domain/`; tours and guides: `app/Content/`; persistence and provider adapters: `app/Services/`.
- CSS layers: `public/assets/css/`; browser script: `public/assets/js/`. Only `public/` is exposed to the web.
- Run `find app public views tests bin -name '*.php' -print0 | xargs -0 -n1 php -l` for syntax checks.

## Project record
- [Development log](docs/DEVELOPMENT_LOG.md)
- [Product charter](docs/PRODUCT_REQUIREMENTS.md)
- [Roadmap](docs/PROJECT_ROADMAP.md)
- [Design system](docs/DESIGN_SYSTEM.md)
- [Content and assets](docs/CONTENT_INVENTORY.md)
- [Booking architecture](docs/BOOKING_ARCHITECTURE.md)
- [QA](docs/QA_CHECKLIST.md)
- [SEO](docs/SEO_STRATEGY.md)
- [Decisions](docs/DECISIONS.md)

Forms save booking requests for manual confirmation, not confirmed reservations. No invented accommodation details, prices, photos or ratings.

See [Booking operations](docs/BOOKING_OPERATIONS.md) for mail, WhatsApp, secure storage and staff retrieval.

## Private staff workspace
Visit `/staff/` after setting the staff username and password hash, with HTTPS on production. See [Staff operations and setup](docs/STAFF_OPERATIONS.md). Existing requests remain intact; the calendar is a planning view, not an inventory engine.

## Verified backups
Run `php bin/backup.php` from the project root to create a private, integrity-checked SQLite snapshot. Verify with `php bin/backup.php verify /path/to/snapshot.sqlite`. See STAFF_OPERATIONS.md for offline restore, permissions and host scheduling. Existing data directories must be owner-only (0700).

## Website launch readiness
See docs/PHOTO_ASSETS.md for approved responsive photography and docs/SEO_STRATEGY.md for explicit indexing controls. Default is non-indexed preview; /robots.txt and /sitemap.xml are served dynamically. Do not set WANDERLUST_ENABLE_INDEXING=1 before owner launch approval and a verified HTTPS canonical origin.

## Public website quality gate
Run `php bin/website-preflight.php` for a read-only JSON checklist of structural checks and missing owner/host approvals. `--strict` returns nonzero while any review/blocker remains; it does not approve production. CI additionally runs the all-route axe and static-resource budget audit. No new production package dependency.

## Release and hosting handover
Follow [Website launch and rollback](docs/WEBSITE_LAUNCH.md). Successful QA runs publish a code-only `website-release` ZIP with commit and checksum. Use `php bin/website-smoke.php https://your-host preview` for read-only checks on staging, or `live` after approved publication. No credentials, private database or runtime dependencies are bundled.
