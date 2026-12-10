# Booking architecture
Enquiry-only baseline. Safari: departure date and guests; stay: check-in/out and guests; combined: stay dates plus safari choice. HTML controls and shared validation reject invalid dates and guest counts. An explicit mailto handoff builds a message to the published operator email; no data is stored or submitted by this website. Guests may copy the draft or contact the operator directly. Availability and prices are confirmed by the operator, not the website.
Future: separate departure/capacity and room-night inventory adapters; validate on server, use idempotency, verified payment webhooks, consent and limited PII. Never show a confirmation until operationally confirmed. Keep manual handoff if no provider exists.

## PHP implementation
GET finder pre-fills the enquiry screen; POST prepares an escaped message using server-side allowlisted journey and experience, valid ISO calendar dates in Asia/Kolkata and integer guest count. JS only toggles irrelevant form fields. No session, storage, mail transport or booking mutation. Direct mailto and tel handoff only.

## Direct booking (supersedes draft-only flow)
SQLite stores a request before provider calls; name, email, optional phone/notes. Server validation, CSRF, unique nonce, session throttle and honeypot. POST redirects to a receipt. Independent staff email and Meta template states; manual confirmation only. See BOOKING_OPERATIONS.md for deployment and remaining release gates.
