# QA checklist
- Run npm test, npm run build, npm start; test all links, error route, keyboard flow, enquiry mode, valid and invalid dates and guest counts.
- Browser CI: 360, 390, 768, 1024, 1440, 1920 px; screenshot homepage, safari catalogue, detail, stay and enquiry; assert no overflow, no page errors, one H1 and working navigation. Check enquiry cross-links and validation.
- Inspect screenshots manually for editorial rhythm, readability, mobile navigation, touch targets, form contrast, focus, reduced motion and no misleading imagery.
- Before release: verify asset rights, room information, contact, rates, policies, indexing, privacy, accessibility (manual + automated), Lighthouse on representative network/device, browser compatibility. Record measured results separately from goals.

## PHP baseline
Use `php tests/run.php`, `find app public tests -name '*.php' -print0 | xargs -0 -n1 php -l`, `php -S 127.0.0.1:4173 -t public public/router.php`, and `npm run qa` after Playwright installation. Node build/test commands in earlier historical entries are obsolete. Browser checks cover finder, no-JS submit, invalid input, actual 404 status and private source isolation.
