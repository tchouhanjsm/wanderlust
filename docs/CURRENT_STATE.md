# Current state — corrective sprint

| Area | State | Acceptance evidence / owner |
|---|---|---|
| Suna, 26 base routes, existing finder and gallery | Implemented, baseline tested | Merged PR #12, run 64 passed |
| Combined safari dates / stay placement | Implemented and tested | Run 64 Chromium and Firefox; legacy JSON compatibility |
| Durable requests, nonce, staff retrieval and backups | Implemented, baseline tested | Isolated SQLite regression; actual host backup/restore drill required |
| Email / WhatsApp staff alerts | Implemented, configuration dependent | Operator verifies actual receipt; provider acceptance not delivery; no automatic guest confirmation |
| Public WhatsApp handoff | Implemented, configured number required | Confirm operator number; no name/email/phone/notes in generated chat |
| Room categories / authentic photographs | Awaiting business information | Owner supplies ROOM_DATA_TEMPLATE and rights-approved images |
| Policy / legacy URL mapping | Awaiting owner evidence | Actual terms, retention and old URL export |
| Production readiness approvals | Implemented and tested | Release and canonical bound private attestation; no actual approvals recorded |
| Hosting / staging / actual production | Not verified or deployed | Host operator supplies PHP 8.3+ (PDO SQLite, cURL, session), public document root, rewrite, HTTPS, protected persistent storage, logs, backup, controlled delivery |
| Automatic availability, inventory, payment, expanded staff system, translations | Intentionally deferred | No new scope |

PR #12 merged, main f00ae33 tree identical to tested head 2eea7ee; run 64 passed all QA, including Chromium/Firefox, storage recovery and release packaging. The intended host is ordinary PHP hosting, not Hostinger Website Builder; actual plan/server configuration not established. Local CI smoke modes do not certify a deployed host.

Owner-requested navigation expansion: Food and cancellation/refund pages added, Blog uses existing guide content, dedicated policy footer. Actual restaurant/menu details and cancellation/refund terms remain unapproved; fresh QA pending.
