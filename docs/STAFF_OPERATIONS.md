# Staff booking workspace

## Access and setup
The private workspace is /staff/. It is disabled until both WANDERLUST_STAFF_USER and WANDERLUST_STAFF_PASSWORD_HASH are configured on the PHP host. Use a long unique password and a PHP password_hash(..., PASSWORD_DEFAULT) hash. Generate it interactively, not as a command-line argument or in Git:
```sh
read -r -s -p 'Staff password: ' PW; echo
printf '%s' "$PW" | php -r 'echo password_hash(stream_get_contents(STDIN), PASSWORD_DEFAULT), PHP_EOL;'
unset PW
```
Set the hash as a literal value in your hosting secret/environment configuration. Never commit credentials. The app requires HTTPS in production (configure trusted server HTTPS detection); localhost PHP development server allows HTTP for testing. No default account. Initially one configured staff account; individual staff roles and per-person audit identity are future work. Password rotation invalidates old sessions. Separate cookie path, session ID regeneration, CSRF protection, 30-minute idle and 8-hour absolute session limits, persistent per-source/global login throttling. Protect the endpoint with hosting access controls if possible; shared IPs may encounter throttling.

## Daily workflow
1. Sign in and review pending website requests. Search by reference/name, filter by status and inspect notification states.
2. Check actual room/safari capacity externally and agree price and arrangements with the guest. Confirm explicitly in the workspace, or decline. Confirmation is internal only; contact the guest separately.
3. Record enquiries received through phone, email, WhatsApp, walk-in or other channels using New request. Email or phone required. Manual entries start pending and do not send notifications.
4. Use the calendar for active requests and confirmed dates. Stay and combined entries cover nights (checkout excluded); safari and tour entries mark departure dates only. No physical-room inventory, capacity guarantee, payment ledger, or automatic blocking.
5. Cancel confirmed bookings if appropriate; record the internal note and inform the guest independently. No automatic refunds. Declined and cancelled records remain for history. No delete operation. Date/contact amendments and room allocation are not included in this batch.

## Persistence and security
The existing bookings table is untouched. Additive reservation_state, reservation_events and staff_login_attempts tables are created on demand. Existing requests appear as pending website enquiries. Status changes and notes use a transaction and optimistic version check. Do not expose storage/, app/ or views/ in web root. Back up SQLite consistently using SQLite online backup or hosting procedure, restrict directory permissions and test restore. Staff search now uses CSRF-protected POST and session filters; search terms are not placed in URLs. Disable request-body logging, restrict access logs and configure retention/privacy/access controls before deployment. Staff pages are no-store and noindex; no public navigation links.

## Verification and deployment
CI uses disposable database and generated test credentials; never real WhatsApp or email credentials. Confirm deployment-specific HTTPS, authentication, backups and actual provider deliveries before public release. No guest auto-confirmation, channel manager or new recurring dependency.

## Safety hardening and backups
- Set the storage directory (default storage/) to owner-only 0700; files are 0600. Existing shared directories must be corrected by the host administrator, not silently changed by the application. No symlink database or journal files. Configure the web server document root as public/ and disable directory indexes at the virtual host level. In production use HTTPS, display_errors=Off, protected error logs, request-body size limits and host-level rate limits. Trust only correctly configured server HTTPS and REMOTE_ADDR, not client forwarding headers.
- Public booking nonce is session-bound, expires after two hours, and the most recent 20 issued forms are retained. Exact retries reuse the saved reference. Changed payloads with the same nonce are rejected; guests should submit a new request deliberately if needed. Submission limits: five per session and 12 per source / 120 global per ten minutes (shared-IP traffic can hit limits). Host-level abuse controls remain necessary.
- Run `php bin/backup.php` on the host as the application account. It uses SQLite VACUUM INTO, verifies integrity and foreign keys, then publishes a uniquely named private snapshot under storage/backups/ (or WANDERLUST_DATA_DIR/backups/), with row counts and SHA-256. `php bin/backup.php verify /path/to/snapshot.sqlite` verifies independently, read-only. Copy snapshots to a separate protected location; schedule through host cron, monitor failures and define retention. Snapshots contain personal data and are not encrypted by the app.
- Restore drill: stop writes and the application, preserve the current database and sidecars, verify the chosen snapshot, copy it to an isolated private directory and test the staff workspace using WANDERLUST_DATA_DIR there. Only then, with explicit operator authorization, replace the live database offline, ensuring no stale WAL/journal sidecars. Do not automatically overwrite live data. Application-side backups do not protect against entire host loss until copied off-host.
