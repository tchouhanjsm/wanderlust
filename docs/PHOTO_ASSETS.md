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

## Golden City preview imagery

The `concept/` subdirectory contains responsive WebP crops from an OpenAI ImageGen design study. The images depict the Thar dunes and Jaisalmer’s old city. The templates label each as an AI concept image. They are separate from the approved photography registry and are suppressed in launch mode. Use the `home/hero`, `home/stay`, `safaris/hero` and `stay/hero` slots to replace them with approved photographs.
