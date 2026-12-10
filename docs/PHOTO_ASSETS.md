# Approved website photography

Place owner-authorized assets in public/assets/images/, not screenshots, external hotlinks, AI property images or unverified stock.

Suggested structure:
- brand/ — approved logo and sharing artwork
- home/ — landscape desert hero and genuine stay image
- safaris/ — sunset, overnight, full-day, two-day, private
- stay/ — verified exterior, rooms and bathrooms
- tours/ — cultural, village and transfers
- guides/ — practical travel photos
- gallery/ — curated photography not already shown elsewhere

Use lowercase hyphenated names, WebP/AVIF and appropriate responsive widths. Keep source originals outside the public document root. Document usage rights, subject consent and descriptive alt text in docs/CONTENT_INVENTORY.md. Never imply an illustration represents real accommodation.

## Integration (PR #4)
Populate `approvedPhotography()` in `app/Content/photography.php` only after owner approval. Keys are stable presentation slots; for example, `home/hero` may map to `['alt'=>'Actual descriptive alt text','variants'=>[480=>'home/hero-480.webp',960=>'home/hero-960.webp',1440=>'home/hero-1440.webp']]`. This is a configuration example, not an existing photograph.

Supported slots: home/hero, home/stay, safaris/hero, safaris/{slug}/hero, safaris/{slug}/card, safaris/{slug}/01–03, stay/hero, stay/01–03, tours/hero, tours/{slug}/hero, tours/{slug}/01–03, packages/hero, brand/social. All widths are real pixel widths (160–2400); variants must be same crop ratio and validated JPEG/WebP/AVIF. Use at least two widths for responsive photos, landscape hero crops, meaningful alt text. Below-fold photos lazy-load; the main hero is eager and prioritized. Missing/invalid photos fall back to labelled illustration; galleries are omitted unless approved images exist. No owner-approved photographs were supplied in this batch.

PR #6: validated variants are limited to 600 KiB each; cache photo validation per PHP request. Prefer 480/960/1440px WebP or AVIF variants, strip private metadata and confirm rights before committing. About gallery slots about/01–03 are available; galleries remain absent without approved assets. Run php bin/website-preflight.php to see missing priority slots.

## Commercial phase
Photography is a later content operation, not a development blocker. Room slots rooms/{approved-slug}/hero and rooms/{approved-slug}/01–03 are supported. Product cards reserve their 16:10 image frames even with illustrations; actual galleries appear only when approved images exist. Do not source stock or publish synthetic property photos.

## Suna content handover
Run `php bin/content-handover.php` for the actual slot inventory, missing/ready/invalid status, responsive widths, and required room fields. The JSON is included in QA artifacts; it is read-only, not a CMS. A safari card can reuse its own approved hero if no separate card crop is supplied. Gallery slots remain optional, duplicate asset URLs are removed within a gallery, and unknown manifest slots fail preflight. Approved thumbnails open a native dialog with previous/next, keyboard arrows, Escape and return focus; without JavaScript the same links open the original approved image. No external lightbox dependency. The browser test uses intercepted synthetic images, never shipped photo fixtures.

The content browser test uses a temporary copied release with synthetic room entries and JPEGs, exercises real room routes, photo decoding, duplicate gallery slots, draft exclusion, six viewport widths and room-to-combined enquiry links. Fixtures are not added to source or included in deployable releases. Approved image alt text must be valid UTF-8, nonempty and at most 300 bytes.
