# Corrective engineering register — baseline 2026-12-10

Baseline: main ebcff0a (tree identical to PR #10 tested head 2816c18); PR #11 open, mergeable, head e3d8c97, run 61 successful. Corrective branch contains PR #11's tested tree; PR against main includes its changes. Review as one integrated change, not two competing releases. Release artifacts verified SHA256; 54 public audits, zero failures in run 61. Local PHP 8.4.24 ran public HTTP (200), but lacks PDO SQLite and cURL; git clone failed DNS, local Chromium navigation blocked by environment policy. Full persistence/provider/browser tests use CI's PHP 8.3 and disposable DB. No staging credentials or real provider delivery. CI images and logs are baseline evidence, not a live host.

| ID / severity | Reproduction or source evidence | Expected / actual and root cause | Correction / verification |
|---|---|---|---|
| D01 / P0 | php bin/website-preflight.php --strict; exit 1; inspect unconditional foreach review states | Approved launch should pass; six permanent review states prevent it | Private release/domain-bound operator approvals, distinct preview/production gate and tests |
| D02 / P1 | /safaris/ recommendation date → detail → Add accommodation; recommendationEnquiry copies start | Departure should survive as safari date; currently silently treated as stay arrival | Separate optional preferred safari date, accommodation placement and compatible validation |
| D03 / P1 | Inspect booking-form.php, bookingRecord, staff detail | Combined dates and stay placement should reach record and staff; only start/end currently stored | Add optional JSON fields, no DB rewrite; verify legacy retry and staff summary |
| D04 / P1 | BookingController calls notifyBooking before 303; WhatsApp timeout 8s; mail latency host-dependent | Saved request receipt must not imply provider delivery; actual host delay unmeasured | Keep durable save first; instrument controlled QA latency, no speculative worker; provider outcome visible to staff |
| D05 / P2 | Enquiry WhatsApp link built from initial GET product, never updated on edits | Handoff should include current safe planning context; stale product and no dates/count | Regenerate from allowlisted fields only; no contact/notes |
| D06 / P2 | AGENTS.md repeats obsolete Nomad and olive directions | One current design guide | Consolidate current rules and retain history in decisions |
| D07 / P2 | Combined planning calendar labels occupied nights | Combined stay window is not inventory or continuous room occupancy | Clarify semantics, surface safari date in request details |
| External gates | Photo registry and room registry empty; no approved hosting or policy evidence | Not defects; intentional content/preview limitations | Owner supplies factual content and authorization; staging host operator verifies config/delivery |

Actual test status is recorded in DEVELOPMENT_LOG and PR checks. No fabricated data or production changes.

## Follow-up after merged PR #12
Run 64 completed all QA successfully. Main f00ae33 tree matches tested head 2eea7ee. Source review identified D08: homepage/package finder lacks a separate safari departure field; changing journey mode can relabel the existing date as a different event. Enquiry mode switching also preserves a stale safari date and loses previously entered accommodation arrival on repeated switches. Correct using separate in-memory arrival/departure context and an optional combined safari date in the finder. Regression: switch safari → combined → safari → combined, edit departure, preserve arrival separately, and verify GET handoff. No data schema changes.
