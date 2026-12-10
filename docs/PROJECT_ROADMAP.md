# Website-first roadmap
Owner direction (2026-12-10): make the public website excellent and launch it first. Defer reservation management until the site is running. Do not make public website delivery depend on staff booking software.

| Phase | Deliverable | State |
|---|---|---|
| 1 | Nomad Club design and modular PHP public site (22 routes) | Merged; CI passed |
| 2 | Guest-first content, safari detail/comparison, navigation, photography structure | PR #3 merged; CI run 37 passed |
| 3 | Authentic approved photographs, accommodation specifics, gallery, brand polish and visual QA | PR #5 merged; CI run 41 passed; actual approved assets and room specifics still needed |
| 4 | Destination guides, useful FAQs where needed, SEO/AEO/GEO, accessibility and performance | PR #6 mobile navigation, automated accessibility/performance budgets, trust and recovery pages; translations deferred until approved |
| 5 | Production host, verified contact/enquiry delivery, privacy/cancellation terms, redirects, indexing controls, launch review | PR #6 read-only preflight report; external owner/host acceptance pending |
| Later | Private staff dashboard, room inventory, calendar, amendments, backups and advanced notification automation | Further development deferred; existing PR #2 merged into main |

Keep the existing direct enquiry workflow functioning, without building more booking-system features. Only fix public contact/enquiry blockers necessary for launch. No channel manager or paid subscription requirement. Never merge or deploy without review. Do not invent property facts, prices, photos or policies.

## Commercial refinement (owner brief supersedes earlier asset sequencing)
PR #6 baseline: run 43 green, unmerged at start of PR #7. PR #7 is stacked on the PR #6 feature branch; review/merge #6 first and then retarget #7 to main if necessary. This batch implements safari matching, approved-only room catalogue/detail infrastructure, home and package flow, comparison and contextual enquiry review. Photography insertion is explicitly deferred to a later content phase, not a development gate. Real room facts, actual rates/policies, host profiles and guest stories remain approval dependencies before publication. Remaining engineering: review after screenshots and CI, refine any visual issues, independently verify live hosting and delivery, then further approved content and translations.

## Serenity-inspired visual evolution
PR #8 restores the tested PR #7 commercial changes missing from main and delivers the newly approved visual direction. Current priority: inspect rendered panorama, typography, page layouts and mobile controls after CI; integrate approved photos and verified room data in the separate content phase. No builder migration or new booking-system development. Review tree contents after merge.

## Final website stage — PR #10
PR #8 merged; main c06167c tree verified identical to PR #8 head, run 51 passed (54 public page/viewport cases, zero reported failures). Visual inspection identified a desktop panorama width defect missed by earlier overflow checks and duplicate stay artwork; corrected both and added explicit regression checks. Final content, contact/arrival, metadata and date-finder placement refined. Code-only release ZIP/checksum, read-only preview/live HTTP verification and hosting/rollback instructions added; latest CI pending. Remaining are final rendered review and owner/host acceptance, approved photos/room facts and policies, delivery verification and legacy URL export. No booking expansion, no new public route proliferation, no deployment or indexing change.

## Suna content integration stage
PR #10 merged, tree verified and run 59 passed. Next batch completes photo viewer and content handover inventory without a CMS. Continue only with approved content integration, verified visual corrections and host acceptance. No further feature expansion or design variants; missing photos and actual room details remain external dependencies.

## Corrective stabilization (current)
See STABILIZATION_DEFECTS.md and CURRENT_STATE.md. Preserve Suna and 24 base public routes, recover approved content and host acceptance without further feature expansion. PR #11 passed; corrective branch integrates its tree so gallery and handover work is not lost. Main remains unchanged until authorized merge.
