# Development log
Append-only project history. Every update records intent, implementation, files, actual verification, limitations and next action. Do not change old evidence to imply later tests were run.
## 2026-12-10 — Foundation / Golden Silence (first PR)
- Objective: establish a working, reviewable baseline from the empty repository, not a disconnected design mockup.
- Implemented: static multi-page site, editorial design tokens, safari catalogue and four detail pages, stay and combined enquiries, date/guest validation, email handoff and cross-links; privacy-safe preview indexing controls; Node build/preview/test scripts and browser QA workflow.
- Sources: operator website https://wanderlustcamelsafari.com/ (accessed 2026-12-10); room details remain unverified. User's master brief establishes the design and business direction.
- Files: src/site.mjs, src/style.css, src/enquiry.mjs, src/qa.mjs, scripts/, tests/, .github/workflows/, docs/, README.md, AGENTS.md.
- Verification: CI configured; no claim of successful browser tests, screenshots, Lighthouse or production acceptance until results are recorded.
- Decisions: first phase uses dependency-free static rendering and native browser APIs, avoiding external package downloads and server complexity. Photography withheld pending rights/asset verification. No production canonical hostname assumed.
- Next: inspect CI artifacts at six resolutions, fix visual defects, confirm property assets and room data, then extend catalogue, guide and policy pages.

## 2026-12-10 — QA environment correction
- Evidence: [Actions run 1](https://github.com/tchouhanjsm/wanderlust/actions/runs/48457229918): all four Node tests passed; build generated 11 pages. Playwright installation failed because ubuntu-latest resolved to unsupported Ubuntu 26.04. No screenshots generated. npm also flagged a high-severity issue in the old QA dependency.
- Correction: pinned ubuntu-24.04 and updated Playwright to 1.56.1 in .github/workflows/qa.yml. Test and screenshot results for the corrected workflow must be verified independently.

## 2026-12-10 — PHP migration and editorial design V2
- Previous [CI run 2](https://github.com/tchouhanjsm/wanderlust/actions/runs/48457381319) concluded success for the Node foundation. This is historical evidence, not proof of PHP quality.
- User requested PHP and the same PR. Replaced static generator with PHP 8.3+ front controller, reusable views, typed catalogue and server-side validation. Node is browser QA only. Removed obsolete Node runtime and build scripts.
- Homepage: oversized typographic hero with original decorative dune line illustration, embedded trip finder, signature safari feature, editorial itinerary list, distinct stay/combined pathways. Added private and cultural tour enquiry routes, published contact phone/address, and context-specific booking links.
- Source: https://wanderlustcamelsafari.com/ verified on 2026-12-10 (safari types, published operator email, phone, address). Accommodation information and imagery remain subject to verification; no actual property photos assumed.
- Security: public-only document root, escaped dynamic text, scalar validation, allowlisted routes, POST to prepare a draft only; no mail sent or data persisted. Preview stays noindex.
- PHP lint, unit/HTTP and responsive Playwright tests configured. Actual results and manual visual review must be recorded after execution.

### PHP QA evidence and design refinement
- [Run 3](https://github.com/tchouhanjsm/wanderlust/actions/runs/48459706934) passed PHP lint, domain tests, HTTP/browser QA, enquiry handoff, no-JS submission, invalid date handling, source isolation and responsive overflow checks. Produced 36 screenshots across six pages and six viewport widths.
- Manually inspected the homepage above-the-fold at 1440, 768 and 390px: clear positioning and primary CTA, cohesive palette, mobile navigation remains visible. Tablet finder controls were too narrow despite passing overflow checks; updated to a three-column grid on tablet and refined mobile CTA spacing in public/assets/site.css (404e996). Re-run required on updated source. Approved authentic photography is still the principal visual gap; decorative art is explicitly illustrative.

## 2026-12-10 — Shizuka visual direction + direct booking
- Prior PHP run 5 passed: https://github.com/tchouhanjsm/wanderlust/actions/runs/48459953813.
- Owner requested Japanese-inspired design, JPG preview, no channel manager and email/WhatsApp API.
- Warm paper, ink/moss, muted red accent, quiet landscape illustration and editorial spacing; Jaisalmer identity retained. No invented photography.
- Private SQLite persists requests first; session CSRF, nonce, throttle and honeypot. PHP mail and Meta template adapter record independent status, no confirmation/delivery claims. Staff CLI retrieval and provider configuration documented.
- PHP/browser tests updated including JPG capture and mocked notifications. Live credentials, staff operations, backups, abuse controls and actual provider delivery remain launch gates. Latest CI pending.

### Shizuka verification
[Run 9](https://github.com/tchouhanjsm/wanderlust/actions/runs/48461148204) passed PHP lint, domain/persistence and mocked notification tests, browser QA, no-JS form, invalid dates, receipt reload and six viewport overflow checks. Generated 36 PNG and 6 JPG captures. Reviewed 1440/768/390 homepage crops; restrained palette and dual commercial CTA visible. Mobile artwork crop and approved real photography remain refinement priorities. No live mail or Meta API delivery verified.

## 2026-12-10 — Owner review: distinct brand options
- Owner felt Shizuka resembled Garh Jaisal Haveli and requested more premium alternatives. Garh's public homepage is heritage-stay-led; Wanderlust must lead with desert travel and adventure rather than another heritage-hotel identity.
- Added three independent homepage studies: Thar Expedition (cinematic landscape/oversized serif), Desert Atlas (travel editorial/masthead and split spread), Nomad Club (retro travel poster/strong typography and warm clay). Each changes section rhythm, graphic identity and product composition, not just palette.
- Explicit allowlisted previews at /?theme=expedition, /?theme=atlas and /?theme=nomad; /?theme=shizuka retains prior baseline. Default and inner routes remain Shizuka pending owner selection. No public default theme switcher. Shared catalogue, booking form and integrations preserved.
- No new photography, prices, reviews or room details invented; all artwork is illustrative. Browser tests capture viewport and full-page JPGs at desktop, tablet and mobile and test each finder. Latest CI evidence pending.

## 2026-12-10 — Nomad Club selected
- Design-study CI run 16 passed: https://github.com/tchouhanjsm/wanderlust/actions/runs/48464169323.
- User chose Nomad Club. Promoted it to the default across homepage, safari catalogue and all five detail pages, stay, combined journeys, tours, contact, enquiry and error page. Refined poster art, itinerary and request panels, catalogue hierarchy, booking finder position, and shared responsive styling. Previous themes retained only in Git history; no theme query switches remain.
- Existing SQLite booking, receipt, email and Meta notification implementations unchanged. No invented photo, room, rate or review claims. Added route and booking-handoff regression checks plus real JPG capture. Latest CI pending. Remaining: approved photos/content, staff operations, provider configuration, accessibility/performance and release review.

## 2026-12-10 — Modular architecture and bulk page development
- Nomad-wide CI run 23 passed: https://github.com/tchouhanjsm/wanderlust/actions/runs/48464831124.
- Atomic refactor in 0d9a3f8: public/index.php is a bootstrap entry point; explicit route registry, controller, Domain, Content, Services, View and named templates. Shared components and four CSS layers. Existing SQLite path/schema and notification code preserved; old flat source paths retired.
- 22 public routes, 16 page templates including 404. Expanded existing safari, stay, package, tour and contact pages; added three tour details, About, Getting here, field guide + two guides, booking information and preview privacy notice. Operator source rechecked 2026-12-10; actual room inventory and cancellation terms not available.
- Added template/route and footer checks, crawl of all linked public routes, private path isolation, existing booking and notification regression, responsive screenshots. CI run 24 initiated; result pending. Architecture/handover in docs/ARCHITECTURE.md and README. Staff dashboard and production verification remain separate next work.

## 2026-12-10 — P0 staff booking operations
- PR #1 merged into main; architecture CI runs 24 and 25 passed. New feature branch from merge commit 459bea2.
- Private staff workspace with configured password hash, HTTPS, separate session, CSRF, persistent login throttling, expiry and rotation invalidation. No default credentials.
- Additive reservation state/history tables preserve existing website bookings and notification states. Search/filter/pagination, manual phone/email/WhatsApp/walk-in entries, explicit availability verification for confirmation, cancellation/decline, internal note and version checks. Calendar counts active request dates, not available inventory. Staff actions do not send guest messages.
- Staff services, controller, dedicated templates and CSS follow modular architecture. CI adds legacy migration, status, calendar, throttle and browser workflow tests. Latest CI pending. Production configuration, backup/restore, staff accounts/roles, amendments, inventory, and real provider verification remain outstanding.

## 2026-12-10 — Security and recovery hardening (PR #2)
- Staff workspace CI run 27 passed before this batch. Reviewed booking and staff controllers, persistence, authentication, notification behavior and hosting assumptions.
- Session-bound expiring form tokens, changed-payload replay rejection, persisted source/global submission quotas, validation of UTF-8/field lengths, 16 KiB POST cap, browser security headers and fail-closed session initialization. Staff search terms use POST/session rather than URLs; generic operational errors avoid exposing internals. Directory must be private and database sidecars cannot be symlinks. SQLite foreign keys enabled.
- CLI backup creates consistent verified private SQLite snapshots with row counts and SHA-256. Read-only verification and recovery-isolation tests; no destructive automatic restore. Host scheduling/off-host copy/retention remain deployment steps.
- Added negative tests covering forged and cross-session tokens, modified replay, bad input, request limits, backup corruption, recovery and permissions, HTTP headers and staff logout/search privacy. Latest regression pending. No changes to live provider credentials or room capacity.

## 2026-12-10 — Owner pivot: website launch first
- PR #2 staff/backup/security work remains open and deferred (run 34 passed). Website branch starts from merged main commit 459bea2, independent of staff system. No booking backend changes in this batch.
- Homepage gives safari and stay content priority over enquiry form; field guide made visible in main navigation, and original Nomad favicon added. All five safari details receive practical published itinerary facts; catalogue replaces duplicate quick-choice links with a useful comparison table. Photography placement documented; approved real assets still needed.
- Updated roadmap and AGENTS to prevent further staff-system scope drift. Browser tests cover comparison, facts and responsive routes; latest QA pending. Next: authentic photography, visual polish, verified accommodation content, technical SEO and launch review.

## 2026-12-10 — PR #3 reconciliation with main
- PR #2 was subsequently merged into main (c6906ee); its previous run 34 passed. PR #3 standalone run 35 passed. Reconciled five shared files while preserving staff/security/backup code, both test suites, original documentation history, safari content and public asset routing. No additional booking features. PR #3 remains website-focused. Combined CI must pass before merge.

## 2026-12-10 — Public experience and launch-readiness (PR #4)
- PR #3 was merged into main c0c888fa; combined CI run 37 passed. Downloaded genuine run-37 responsive screenshots and PHP server log. Reviewed desktop and mobile home hero, full home, safari catalogue and overnight detail: coherent theme, but generic experience headings, repeated illustrations and excessive vertical repetition. No warning/fatal/error lines found in server log. New branch feat/nomad-public-experience.
- Curated homepage to three featured journeys with all-five catalogue link; removed duplicate final booking CTA; compacted sections/mobile hero, made safari and stay headings explicit, added breadcrumb navigation and unique safari link labels. Information-first pages no longer repeat the same artwork.
- Approved photography registry, real path/type/dimension/crop validation, responsive image markup, prioritized hero and lazy galleries; absent photos use labelled illustrations and omit empty galleries. No authorized property photos supplied; no stock or AI property imagery substituted.
- Launch-safe page metadata, canonical origin validation, Open Graph, dynamic robots and sitemap. Preview remains noindex by default; explicit HTTPS origin AND indexing opt-in required, with private/draft routes excluded. No production toggle changed.
- Added PHP photo/SEO tests, full public route crawl for metadata, unique titles, errors and image checks, six-width screenshots, separate launch-mode HTTP regression. Existing staff, safety and enquiry tests retained; no booking backend features. New CI pending. Next: actual approved photographs, verified accommodation specifics, detailed content, legacy URL migration, accessibility/performance audit, production approval.

## 2026-12-10 — Content, individual experiences and launch audit (PR #5)
- PR #4 merged into main 2fd5350, run 39 completed successfully. Reviewed current route/content/templates, enquiry handoff and launch metadata. Rechecked existing operator site and Rajasthan Tourism destination page. Legacy robots/sitemaps inaccessible; no verified additional legacy paths or room specifications available.
- All five safari pages now have tailored timeline stages, fit guidance, a practical question and an alternative safari. Added meals to comparison table (previously promised but absent). Reworked stay page into a distinct city/desert planning sequence without claiming unverified room types or amenities. Added two original guides, anchored contents and contextual links. Tour detail CTA now prefills its selected title in the existing enquiry notes; no schema, booking logic or notifications changed.
- Added explicit public redirects for /index.php and known noncanonical slash variants, GET/HEAD only, no guessed WordPress routes; added launch-only verified Organization/WebSite/BreadcrumbList JSON-LD. Existing preview indexing remains off and unknown URLs remain 404.
- Expanded public routes from 22 to 24, six-width captures, full route crawl, keyboard skip link, no-JS tour handoff, photo lazy-load audit and launch-mode HTTP checks. PHP and browser tests preserved; new CI pending. Owner-approved photos/room data, policy approval, full legacy URL export and production acceptance still outstanding.

## 2026-12-10 — Public quality and launch readiness (PR #6)
- Verified PR #5 merged into main 8cb0f98 and CI run 41 passed. Reviewed shared public layout, responsive CSS, JavaScript, photo registry, routing and QA. No new booking or staff features.
- Mobile menu uses a progressive disclosure with aria-expanded, Escape/focus restoration and desktop reset; complete navigation remains without JS. Added clearer focus and improved secondary text contrast (previous earth on alternate card paper measured ~4.37:1; darkened token). Version CSS/JS using content hashes without build dependencies. Memoize photo validation per request and limit each approved variant to 600 KiB. Improve useful 404 recovery, about page and published-address Maps search without invented coordinates.
- Added test-only pinned axe-core, accessibility/performance budgets across all 24 public routes plus 404 at mobile and desktop, first-party resources/no overflow/error checks, mobile keyboard and no-JS navigation. Reports public-quality.json and website-preflight.json are CI artifacts; combined CI pending. Local transfer-size budgets are not real-device Core Web Vitals or full WCAG certification.
- Read-only CLI preflight reports route/asset checks and missing photo slots, explicit canonical origin and human approval gates. Updated QA checklist (retired obsolete Node runtime instructions), architecture, roadmap and asset guidance. Multilingual URL/content strategy documented; no English-only translated routes or fake language switch. Owner-approved photography, verified rooms, policy/legacy URL export, production host and final acceptance remain outstanding.

## 2026-12-10 — Commercial experience refinement (PR #7)
- Owner brief explicitly separates photography integration from structural development. PR #6 open/mergeable, run 43 success. Downloaded baseline screenshot artifact, inspected home first-fold at 360/390/768/1024/1440/1920 widths; hierarchy clear but date finder below long content, room path secondary, no preference decision system. Baseline public-quality.json: 50 cases, zero failures, maximum HTML 9,065 B, CSS 19,072 B, JS 1,580 B, 5 resources (local lab measurements). Direct clone blocked by DNS; no local browser execution claimed. Baseline artifact: run 43. After screenshots and regression audit generated by new PR CI.
- Reorganized home with two commercial actions, finder near top, signature trips, decision banner, stay/package spreads, useful trust and destination links, three grounded answers and final enquiry. No unverified guide names, testimonials or prices. Stable image frames with original labelled illustrations; room photo assets supplied later.
- Deterministic time/experience/group/arrangement finder, conflicting input recovery, private consultation path, date/guest context through detail to safari or combined enquiry. Expanded comparison and detail inclusions/fit/price-on-request, contextual CTA and combined package planning. Approved-only validated room registry, reusable room card/detail templates and empty state; no public demo room routes. Existing backend unchanged. Enquiry review, focusable error summary and submission feedback, configured WhatsApp product handoff without personal details.
- Added commercial unit and mobile/no-JS regression, dynamic route contract for approved room additions, audit of result states, preserved previous tests and security. SEO intent map and architecture/decision/roadmap updated. New CI pending. No merge/deploy. Actual room facts, photos, verified host profiles/guest stories, rates and policies remain content approval dependencies. Combined dates are planning preferences, not room inventory or confirmed safari date.

### PR #7 follow-up — fonts, display and content
- Run 44 completed successfully before refinement. Downloaded real CI screenshot artifact and inspected desktop and mobile home, safari catalogue, stay, detail and enquiry. Observed overly tight/heavy heading tracking, low visual separation between beige surfaces, repeated generic slogans, and wide mobile comparison. Refined local typography and lighter paper palette, spacing, form readability and factual safari card metadata. Rewrote key copy across home, safaris, stay, packages, tours, about, guide and enquiry; preserved verified data and all existing routes. Accommodation catalogue now follows its hero; no invented room information. Added mobile disclosure-based comparison using same facts as desktop, native no-JS interaction, new regression assertions. No runtime dependencies, booking changes or deployment. New CI and after-screenshot review pending.

## Boutique travel design — reconciliation
PR #7 merged into its feature-branch base after PR #6 had been merged to main. Verified main 6f43771 has identical files to PR #6 head 7ac86a1; the 42-file PR #7 commercial diff is absent from main. Recover the complete tested PR #7 tree (run 47 passed) on the new main-based branch before design changes; no force push or main mutation.
