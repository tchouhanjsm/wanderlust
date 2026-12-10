# QA checklist
- Use PHP baseline commands below. Test all links, error route, keyboard flow, enquiry mode, valid and invalid dates and guest counts.
- Browser CI: 360, 390, 768, 1024, 1440, 1920 px; screenshot homepage, safari catalogue, detail, stay and enquiry; assert no overflow, no page errors, one H1 and working navigation. Check enquiry cross-links and validation.
- Inspect screenshots manually for editorial rhythm, readability, mobile navigation, touch targets, form contrast, focus, reduced motion and no misleading imagery.
- Before release: verify asset rights, room information, contact, rates, policies, indexing, privacy, accessibility (manual + automated), Lighthouse on representative network/device, browser compatibility. Record measured results separately from goals.

## PHP baseline
Use `php tests/run.php`, `find app public tests -name '*.php' -print0 | xargs -0 -n1 php -l`, `php -S 127.0.0.1:4173 -t public public/router.php`, and `npm run qa` after Playwright installation. Node build/test commands in earlier historical entries are obsolete. Browser checks cover finder, no-JS submit, invalid input, actual 404 status and private source isolation.

## Public quality gate
CI installs pinned Playwright and axe-core for QA only. `tests/public-quality.mjs` crawls all 24 public routes and the 404 page at 390/1440px, checks WCAG 2.0/2.1 A/AA automated rules, errors, overflow and first-party resources, then tests mobile disclosure and 320px no-JS navigation. It publishes public-quality.json in the screenshot artifact. Budgets per page (uncompressed): HTML 100 KiB, CSS 50 KiB, JS 15 KiB; no third-party resource requests. These deterministic local checks are not field Core Web Vitals measurements, WCAG certification or real-device acceptance. Review actual results and manually test keyboard, screen reader, focus, zoom and touch before launch.

## Final release gate
Review the actual merged tree, not just PR status. Assert that panoramic media covers the full hero width (overflow tests alone missed the original defect), both hero CTAs are visible and accommodation fallback does not repeat the hero. CI additionally executes GET-only website-smoke.php in preview and launch configurations, verifies served static bytes against the checked-out release, checks private path denial, and creates a code-only release archive only after all tests pass. The artifact contains COMMIT.txt and SHA256SUMS; extract it to a private staging directory and run preflight. See WEBSITE_LAUNCH.md for owner-controlled cutover and rollback.
