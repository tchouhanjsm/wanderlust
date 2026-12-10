# Wanderlust development rules
Read the product charter, roadmap, decisions and development log before editing. Preserve existing working features. Safari conversion is primary, rooms secondary, combined trips third. Golden Silence: editorial serif, earth/ivory palette, authentic approved photography, asymmetric layouts, mobile-first, no generic cards or excessive motion. Never invent inventory, prices, testimonials, credentials or property assets. No fake booking confirmations. Prefer accessible HTML and minimal dependencies; do not add a CMS, database or payment system without a real need. Each PR must append dated changes, files, tests actually executed, screenshots if available, limitations and next steps to docs/DEVELOPMENT_LOG.md. Test at 360,390,768,1024,1440,1920px. Keep preview noindex until publication is approved. Do not merge your own PR or force push. Use reversible changes.

Runtime decision: use PHP 8.3+ with public/ as document root. Node is test tooling only. Keep shared content in app/catalogue.php, rendering in app/views.php, and validation in app/enquiry.php.

Shizuka: Japanese-inspired restraint, authentic Rajasthan content. Direct booking requests are private SQLite records, not confirmed reservations. Provider credentials never in Git, guest data never public, live notifications only with verified configuration and consent.

Latest owner decision overrides earlier theme directions: Nomad Club is the sole active design system. Preserve bold retro travel typography, clay/forest palette and adventure-first hierarchy; do not revive alternate theme switches or Garh Jaisal styling. Maintain shared PHP booking workflow.

## Current architecture (supersedes older flat app paths)
Read docs/ARCHITECTURE.md first. Register routes in app/Http/routes.php; one named template under views/pages/; shared UI in views/components/; domain data/validation in app/Domain/; tour and guide content in app/Content/; booking persistence and email/WhatsApp in app/Services/. Use public/assets/css/base.css, marketing.css, booking.css, responsive.css and public/assets/js/site.js. Do not duplicate routes, headers, forms, booking logic or catalogue data. Update docs and tests in every batch. Never expose app/, views/, storage/ or provider secrets publicly.

## Current owner priority — website first (2026-12-10)
Public-facing Nomad Club website is the only active development focus until launch: page completeness, authentic photography, responsive UI, navigation, concise content, SEO/AEO/GEO, accessibility and performance. Preserve direct enquiry; defer all staff reservation/inventory/calendar/dashboard expansions. PR #2 has since been merged into main; preserve its existing safeguards and tests but do not extend staff operations or make staff workspace configuration a prerequisite for website launch. Read the updated roadmap before selecting the next task.

## Commercial refinement direction (owner brief, 2026-12-10)
Photography and room facts are not development blockers: complete responsive presentation and decision workflows using explicitly labelled artwork and private test fixtures. Never publish fixture categories or invented business facts. Preserve Nomad Club, existing enquiry/SQLite/staff/security infrastructure, preview indexing protections and all tests. Treat mobile as a separate commercial experience, connect safari, accommodation and combined journeys, and use focused PRs with rendered before/after evidence. Do not merge or deploy without approval.

## Current visual direction (owner-approved Serenity reference)
Evolve Nomad Club into a quiet, premium boutique-travel editorial identity inspired by Hostinger Serenity Retreat, not a second theme or a builder migration. Preserve all commercial workflows and PHP structure. The editorial stylesheet is the shared final presentation layer; retain accessible responsive layouts, original labelled illustrations until approved photos arrive, and no external font dependency. Do not copy proprietary template code, assets or Bali content.

## Final-stage priorities
Verify actual main tree and CI artifacts after merge; do not infer deployment or successful visual rendering from PR status. Preserve the Serenity-inspired editorial design and complete the release checklist in docs/WEBSITE_LAUNCH.md. Use approved data/photos only and keep the production database outside release directories. Do not enable indexing or deploy without owner authorization. No extra features unless they resolve a genuine guest/launch blocker.

## Current colour direction
Owner approved Jaisalmer sandstone as the public palette, replacing the earlier olive/green direction. Keep the Serenity-inspired editorial layout and use shared palette tokens in base.css; do not reintroduce separate green overrides or theme switching. Keep error/status semantics and readable contrast. Staff workspace is out of scope.

## Current selected direction — Suna
The owner chose Suna over the earlier brown sandstone palette. Keep the panoramic image above centered paper-backed copy, quiet four-tone identity, reduced dark surfaces, ink primary buttons and restrained gold. Do not add another theme variant; preserve all routes and existing commercial and operational functionality.
