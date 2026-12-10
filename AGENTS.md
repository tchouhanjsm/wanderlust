# Wanderlust development rules
Read the product charter, roadmap, decisions and development log before editing. Preserve existing working features. Safari conversion is primary, rooms secondary, combined trips third. Golden Silence: editorial serif, earth/ivory palette, authentic approved photography, asymmetric layouts, mobile-first, no generic cards or excessive motion. Never invent inventory, prices, testimonials, credentials or property assets. No fake booking confirmations. Prefer accessible HTML and minimal dependencies; do not add a CMS, database or payment system without a real need. Each PR must append dated changes, files, tests actually executed, screenshots if available, limitations and next steps to docs/DEVELOPMENT_LOG.md. Test at 360,390,768,1024,1440,1920px. Keep preview noindex until publication is approved. Do not merge your own PR or force push. Use reversible changes.

Runtime decision: use PHP 8.3+ with public/ as document root. Node is test tooling only. Keep shared content in app/catalogue.php, rendering in app/views.php, and validation in app/enquiry.php.

Shizuka: Japanese-inspired restraint, authentic Rajasthan content. Direct booking requests are private SQLite records, not confirmed reservations. Provider credentials never in Git, guest data never public, live notifications only with verified configuration and consent.

Latest owner decision overrides earlier theme directions: Nomad Club is the sole active design system. Preserve bold retro travel typography, clay/forest palette and adventure-first hierarchy; do not revive alternate theme switches or Garh Jaisal styling. Maintain shared PHP booking workflow.

## Current architecture (supersedes older flat app paths)
Read docs/ARCHITECTURE.md first. Register routes in app/Http/routes.php; one named template under views/pages/; shared UI in views/components/; domain data/validation in app/Domain/; tour and guide content in app/Content/; booking persistence and email/WhatsApp in app/Services/. Use public/assets/css/base.css, marketing.css, booking.css, responsive.css and public/assets/js/site.js. Do not duplicate routes, headers, forms, booking logic or catalogue data. Update docs and tests in every batch. Never expose app/, views/, storage/ or provider secrets publicly.

## Current owner priority — website first (2026-12-10)
Public-facing Nomad Club website is the only active development focus until launch: page completeness, authentic photography, responsive UI, navigation, concise content, SEO/AEO/GEO, accessibility and performance. Preserve direct enquiry; defer all staff reservation/inventory/calendar/dashboard expansions. PR #2 is preserved separately and must not be a dependency of website launch. Read the updated roadmap before selecting the next task.
