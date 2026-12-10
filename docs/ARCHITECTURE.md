# Developer architecture
One PHP app, no framework, one Nomad Club brand. Keep the public document root strictly public/. No secret or database file belongs there.

```
app/
  bootstrap.php            explicit load order
  Domain/                  catalogue, input validation and enquiry text
  Content/                 tour and guide data
  Http/                    route registry, dispatcher, booking controller
  Services/                SQLite persistence and independent notification adapters
  View/                    escaping, URL helpers, shared layout / rendering
views/
  components/              reusable poster, intro, finder, safari catalogue, form
  pages/                   one template per page type, no database/provider work
public/
  index.php                HTTP entry point
  router.php               local PHP dev router
  assets/css/              base, marketing, booking, responsive
  assets/js/               form progressive enhancement
bin/                       private staff CLI
storage/                   private runtime database, gitignored
tests/                     PHP and Playwright regression
docs/                      decisions, roadmap, content inventory and handover
```

## Add a page
1. Add verified content in app/Content or a named page template under views/pages. Do not create a new route for a duplicate topic.
2. Register title, description and fixed internal template in app/Http/routes.php. Safari detail routes derive from the single catalogue. Never derive a template filename from a request.
3. Link it from the relevant page or footer; use linkTo/e to escape values.
4. Use shared poster, finder and enquiry components. Add styles to the matching CSS layer; preserve mobile and keyboard accessibility.
5. Run php tests/run.php and npm run qa with the local PHP server running. Update the development log and source/content inventory.

## Booking changes
The controller orchestrates validation, storage and notification. Services retain the original SQLite schema and environment settings; no data relocation or migration needed. Guest information remains outside public/. Do not send live notifications in CI.

## Content and release
Preview remains noindex. Room categories, photos, rates, actual cancellation terms, privacy retention and provider setup require operator approval. Guides are planning material, not guaranteed itineraries.

## Private staff module
- app/Services/reservations.php: additive state, events, manual requests and date calendar.
- app/Services/staff-auth.php: configured authentication, isolated session and persistent login throttling.
- app/Http/StaffController.php: private /staff/ routes, authorization, CSRF, input checks and view selection.
- views/staff/: separate operational layout and named templates; public/assets/css/staff.css: workspace styles.
- tests/staff.php and browser.mjs: operation and auth regression. See STAFF_OPERATIONS.md. No changes to public route registry or original booking table.

## Public photo and metadata modules
`app/Content/photography.php` is the owner-approved asset registry; `views/components/photography.php` renders responsive images, labelled fallback artwork and optional galleries. `app/View/metadata.php` owns public metadata, canonical URLs and launch-gated robots/sitemap. Use stable slot keys and route registry; do not hard-code image paths in individual templates. See PHOTO_ASSETS.md and SEO_STRATEGY.md.

## Guest content and launch audit
`app/Content/experience.php` owns each safari's fit, timeline, practical answer and related experience, plus stay planning. `views/components/experience.php` renders these using shared styles. `app/Content/journeys.php` is the registry for four guides and three tour pages. `app/Http/redirects.php` owns explicit public aliases; do not use a wildcard redirect. Structured data remains in the launch-gated metadata module. Tests: content-launch.php, seo-http.mjs and browser.mjs. Public booking services are unchanged.

## Public quality and launch readiness
Shared layout uses assetUrl() content hashes on CSS/JS; no build step or production Node dependency. Mobile menu is a progressive enhancement; HTML navigation remains available without JS. Photo validation is request-local and weight-limited. bin/website-preflight.php is a read-only diagnostic, not a deployment tool. Axe and Playwright remain test-only.

### Future multilingual routing
Keep English routes canonical. When approved translations exist, add explicit locale-prefixed route registrations (e.g. /fr/guide/...), a translated route/title/description registry, localized templates or content fields, correct HTML lang and reciprocal hreflang only for real equivalent pages. Do not serve English under translated URLs, infer language from IP, create empty language links or auto-redirect crawlers. Localized enquiry labels must preserve existing backend field values and security. No untranslated routes or language selector added before real content is approved.

## Commercial presentation
app/Domain/recommendations.php owns allowed finder preferences, deterministic itinerary matching, safe planning context and preselected enquiry URLs. app/Content/rooms.php owns the approved room registry and validation. Only validated, explicitly approved room categories register /stay/{slug}/ routes; tests use private fixture data, never public inventory. views/components/decision.php and rooms.php render these flows; views/pages/room-detail.php is the shared detail template. Dates and guest counts use existing fields, preferences and room names use the existing notes field. No schema migration, availability engine, payment or new booking service. The existing request form has progressive summary and submit feedback. Test crawls derive the expected routes from the registry; PHP separately asserts the 24 base routes plus approved rooms.
