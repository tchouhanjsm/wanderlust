# Website release and handover

This is a PHP website release, not a database installation or a migration into Hostinger Website Builder. Use PHP 8.3+ with PDO SQLite and cURL. The code-only CI package is reproducible from a reviewed commit; it does not include the existing live database, secrets or server configuration. Treat a passing smoke check as technical evidence, not owner approval.

## 1. Build and stage
- Review the actual main tree after merge. Download the **website-release** artifact from the successful QA run for that commit, or run `bash bin/package-website.sh` in a clean checked-out repository.
- Verify SHA256SUMS and COMMIT.txt. Extract into a new private release directory, **not** the existing site's web root. Never overwrite the existing website, database or environment in place.
- Configure the domain's document root to the release's **public/** directory; PHP-FPM/Apache with rewrite rules (or equivalent Nginx routing). Do not expose app/, views/, bin/, docs/ or storage/. If your hosting plan cannot set the public document root, ask the host for a supported private-directory layout rather than uploading the entire archive into public_html.
- Configure a persistent, owner-only (0700) data directory outside every release and public directory using WANDERLUST_DATA_DIR. Back up any existing production data and legacy site before changing the document root. Do not reset or migrate live data as part of packaging.
- Configure PHP display_errors=Off, restricted error logs, working sessions, HTTPS and secure host settings. Disable directory indexing. Set provider secrets through the host environment; never Git or public files. Leave WANDERLUST_ENABLE_INDEXING=0.

## 2. Verify staging
- Run `php bin/website-preflight.php` from the release root. This reports incomplete content and configuration; do not bypass the review items.
- Run `php bin/website-smoke.php https://STAGING-HOST preview` from the same release. It checks all registered routes, key assets against the release bytes, security headers, preview robots/sitemap, canonical slash redirects, 404s and private-path denial. No live booking submission is made.
- Inspect homepage, safari pages, stay, tours and enquiry on actual phones and desktop. Insert approved photos and room facts through the existing registries; review policies. Compare old URLs against Search Console, sitemap or server access log export. The public legacy homepage is accessible but a full legacy sitemap could not be retrieved; no speculative URL mapping.
- Conduct one owner-authorized synthetic enquiry on the staging host with controlled contact details. Confirm private storage and actual notification receipt, then remove the test record through an authorized process. Do not use guest data or send test messages to unapproved recipients. Provider acceptance alone is not receipt.
- Get written approval of privacy, retention, payment and cancellation arrangements; the current privacy page is draft. Confirm the published business address, contact details, room categories and photographic rights. Existing images are explicitly illustrative.

## 3. Cutover and rollback
- Only after acceptance and owner approval, point the production document root to the verified release. Keep the previous release intact for rollback and persistent data separate. Keep HTTPS and backups operational.
- Set WANDERLUST_CANONICAL_ORIGIN to the verified production HTTPS origin; enable WANDERLUST_ENABLE_INDEXING=1 only after launch approval. Verify `php bin/website-smoke.php https://PRODUCTION-HOST live`; ensure actual production hostname and canonical agree. No automatic indexing or deployment in CI.
- Submit sitemap in Search Console after successful cutover. Review real 404s and redirects and test live delivery separately. Measure Core Web Vitals with real traffic; local CI budgets are not field measurements.
- If verification fails, disable indexing and restore the previous document-root target; keep the persistent database untouched. Do not restore an old database unless explicitly required by a tested recovery procedure.

## Production approval record
Default preflight is preview engineering readiness: missing content/configuration/manual acceptance is visible but does not fail development. `--production` (legacy `--strict` alias) requires every check to pass. Run preview preflight to obtain release_fingerprint. Create a private 0600 JSON record in a 0700 directory outside all releases and document roots; set WANDERLUST_LAUNCH_APPROVALS to its path. Example structure (not approvals):

```json
{"origin":"https://YOUR-APPROVED-HOST","release_fingerprint":"COPY-FROM-PREFLIGHT","approvals":{"room_information":{"approved":false,"approved_by":"","approved_at":"","evidence":""}}}
```
Repeat for policy_approval, legacy_urls, hosting_and_delivery, visual_and_accessibility_acceptance and launch_authorization. Only the operator records true after the relevant work is accepted; use ISO 8601 timestamp with offset (e.g. 2026-12-10T12:00:00+05:30) and specific evidence reference. Never commit the file or put guest information or secrets in evidence. Re-approve changed releases/origins. These are trusted local attestations, not cryptographic proof or substitute for host verification. CLI does not turn on indexing, send messages or write bookings. Before cutover, run production preflight with actual persistent storage, provider configuration, approved content and signed-off evidence. Production may pass with indexing off; only enable after authorization.

Host smoke additionally verifies actual HTTP session persistence (same CSRF, new nonce), HttpOnly and SameSite=Lax; Secure and HSTS are required on HTTPS. Loopback HTTP is QA only. Inspect PHP error logging and filesystem ownership under the actual web user, run backup/restore drill and controlled delivery before recording hosting approval. The CLI does not establish these by itself.
