# QA checklist
- Use PHP baseline commands below. Test all links, error route, keyboard flow, enquiry mode, valid and invalid dates and guest counts.
- Browser CI: 360, 390, 768, 1024, 1440, 1920 px; screenshot homepage, safari catalogue, detail, stay and enquiry; assert no overflow, no page errors, one H1 and working navigation. Check enquiry cross-links and validation.
- Inspect screenshots manually for editorial rhythm, readability, mobile navigation, touch targets, form contrast, focus, reduced motion and no misleading imagery.
- Before release: verify asset rights, room information, contact, rates, policies, indexing, privacy, accessibility (manual + automated), Lighthouse on representative network/device, browser compatibility. Record measured results separately from goals.

## PHP baseline
Use `php tests/run.php`, `find app public tests -name '*.php' -print0 | xargs -0 -n1 php -l`, `php -S 127.0.0.1:4173 -t public public/router.php`, and `npm run qa` after Playwright installation. Browser checks cover the finder, both homepage-to-product-to-enquiry paths through saved requests without JavaScript, invalid input, actual 404 status and private source isolation.

## Public quality gate
CI installs pinned Playwright and axe-core for QA only. `tests/public-quality.mjs` crawls all 24 public routes and the 404 page at 390/1440px, checks WCAG 2.0/2.1 A/AA automated rules, errors, overflow and first-party resources, then tests direct Rooms and Desert safari navigation at 390px and 320px without JavaScript. It publishes public-quality.json in the screenshot artifact. Budgets per page are 100 KiB HTML, 50 KiB CSS and 15 KiB JS, measured uncompressed. All resources must be first-party. Before launch, measure real-device performance and manually test keyboard, screen reader, focus, zoom and touch.
