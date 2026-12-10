# Direct booking operations — no channel manager
The form saves a request first, then attempts independent staff email and WhatsApp notifications. The guest receives a reference, not a confirmed reservation. No automatic availability, payment or guest WhatsApp outbound messages. Staff replies manually. Optional public WhatsApp chat link is separate from Cloud API.

## Configure on hosting (never in Git)
PHP 8.3+ PDO SQLite and cURL. Persistent private writable directory outside public/ via WANDERLUST_DATA_DIR (default storage/ for local preview). Use HTTPS, correct HTTPS server variable, restricted filesystem access, encrypted backups and retention/deletion procedure. Configure host-level rate limits/bot controls before launch.
- WANDERLUST_MAIL_FROM: verified domain sender; hosting mail transport must be configured.
- WANDERLUST_MAIL_TO: staff inbox; defaults to published contact.
- WA_ACCESS_TOKEN: Meta system-user token with required messaging permission.
- WA_PHONE_NUMBER_ID: registered API sender ID.
- WA_GRAPH_VERSION: supported version selected in Meta dashboard.
- WA_STAFF_RECIPIENT: opted-in staff number, international digits, distinct from sender.
- WA_BOOKING_TEMPLATE: approved template name with four positional body variables: reference, journey type, arrival/departure date, guests.
- WA_TEMPLATE_LANGUAGE: approved language code (default en).
- WA_PUBLIC_CHAT_NUMBER: verified optional guest-facing WhatsApp number (international digits), not inferred from telephone listing.

Proposed template: "New Wanderlust booking request {{1}}. Journey: {{2}}. Date: {{3}}. Guests: {{4}}. Check your booking inbox before confirming." Meta determines approval/category. Provider fees may apply. Never expose tokens to browsers. Cloud API uses POST /{version}/{phone-number-id}/messages.

## Staff retrieval
SSH: php bin/bookings.php lists latest 100 references and notification states; php bin/bookings.php WL-... prints one record (personal data; restrict access). Monitor requests even when notifications fail. Statuses: accepted (provider accepted, not necessarily delivered), failed, unknown, not_configured, pending, sending. Reconcile unknown/sending before resending; no automatic retries. A protected browser inbox, manual booking status and guest acknowledgement are next, not implemented yet.
## Launch gate
Configure real credentials, verify controlled booking delivery, establish backup/restore, privacy/retention and staff access, host-level rate limiting. CI mocks notifications and uses no provider secrets.
Sources: https://www.postman.com/meta/whatsapp-business-platform/request/o65u5m5/send-message-template-text and https://www.php.net/manual/en/function.mail.php .
