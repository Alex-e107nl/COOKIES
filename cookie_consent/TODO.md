# Cookie Consent Plugin — Modernization TODO

Target: e107 v2.3.x (tested against 2.3.14), PHP 8.x, **no external libraries, fully local**.

## Phase 1 — Remove external dependencies (local-only) ✅ DONE
- [x] Delete the `cdn` preference everywhere (`plugin.xml`, `admin_config.php`, `e_header.php`) and the cdnjs CDN option.
- [x] Remove the Silktide `cookieconsent2` library definition — `e_library.php` deleted entirely.
- [x] Remove the library-manager cache-clearing hack in `admin_config.php::init()`.
- [x] Update `README.md`: no more "download cookieconsent2 into e107_web/lib" instructions.

## Phase 2 — New self-contained banner (vanilla JS/CSS, bundled) ✅ DONE (pending test-server verification)
- [x] `js/cookie_consent.js` rewritten from scratch: vanilla JS, no jQuery, no dependencies.
- [x] `css/cookie_consent.css`: modern responsive design (floating card + bottom bar), light/dark themes, mobile-friendly, accessible (ARIA, focus styles), respects `prefers-reduced-motion`.
- [x] Both loaded via `e107::css()` / `e107::js()` from the plugin folder — nothing outside `e107_plugins/cookie_consent/`.
- [x] Accept + Decline buttons; "Learn more" link to configurable privacy page.
- [x] Consent choice stored in **localStorage** (zero cookies set by the plugin before consent), with expiry re-ask.
- [x] Re-openable banner via `window.e107CookieConsent.open()` API + `cookieconsentchange` event + `data-cookie-consent` attribute on `<html>`.

## Phase 3 — Block ALL e107 cookies before consent 🔶 PARTIAL (client-side done, needs test-server work)
- [x] Best-effort third-party script blocking: cross-origin `<script>` tags deferred until consent (`blockScripts` pref + `allowedHosts` whitelist).
- [ ] Inventory all cookies e107 core + installed plugins/themes set on the **test server** (PHPSESSID, remember-me, plugin-specific ones) — requires access to the test site.
- [ ] Add hook points so optional cookies/scripts of *specific* plugins are gated behind consent (depends on inventory above).
- [x] `PHPSESSID` / CSRF classified as strictly necessary and documented in admin UI + README (blocking them breaks login; GDPR exemption).

## Phase 4 — e107 v2.3.x compatibility & PHP 8 🔶 MOSTLY DONE
- [x] Bump `plugin.xml`: `version="2.0"`, date 2026-12-10, `compatibility="2.3"`.
- [x] All PHP files pass `php -l` (PHP 8); modern syntax only, no deprecated calls.
- [ ] Verify admin config page renders and saves correctly on the test server.
- [ ] Test front-end banner with e107's default Bootstrap theme + a custom theme.

## Phase 5 — Admin configuration improvements ✅ DONE
- [x] Prefs: message, accept, decline (new), learnMore, link, theme (light/dark), position (floating/bottom), expiryDays, target, blockScripts, allowedHosts.
- [x] Obsolete prefs (`cdn`, `container`, `path`, `domain`) removed; automatic v1.x → v2.0 migration in `admin_config.php::init()` (dismiss→accept, Silktide theme names→bundled themes).
- [x] Language files rewritten with semantic constant names and help texts.

## Phase 6 — Testing on test server 🔶 IN PROGRESS (https://flyenv-test-xx1lovtm.exas/)
- [x] Plugin installed and active on e107 v2.3.x test site — CSS/JS served locally from `/e107_plugins/cookie_consent/` (HTTP 200, byte-identical to source), settings JSON injected correctly.
- [x] No CDN/Silktide references anywhere in the page HTML; **no `Set-Cookie` headers at all** before consent (verified via curl).
- [ ] Browser-level check: banner visible & styled, Accept/Decline work, choice persists after reload (dev tools → Application → Cookies/localStorage).
- [ ] Verify banner reappears after clearing localStorage; choice persists across pages/reloads; expiry works.
- [ ] Test script blocking: add a dummy third-party script, confirm it's deferred until Accept and executes after.
- [ ] Cross-browser + mobile check (Chrome, Firefox, Edge, Safari).
- [ ] Lighthouse/accessibility pass on the banner.

## Phase 7 — Release ⏳ PENDING
- [x] README rewritten with new install steps, config table, developer API, and honest limitations section.
- [ ] Tag v2.0 release; note breaking changes vs. 1.x in changelog.