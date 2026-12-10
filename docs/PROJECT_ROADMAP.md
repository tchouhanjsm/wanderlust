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

## Boutique design evolution
PR #7 was merged into the earlier PR #6 feature branch, not main. Main matches the PR #6 tree; PR #8 recovers the verified PR #7 tree and introduces the owner-approved boutique aesthetic directly against main. Review all six-width screenshots and commercial/security/accessibility gates before merge. Keep 24 base routes and approved-room extension, existing enquiry/storage/security, and private operations. Approved photography and actual room details remain a separate content phase.
