# Cookie Consent — e107 plugin v2.5

A GDPR/AVG-compliant cookie consent banner for [e107 CMS](https://e107.org) **2.3.13+** (verified against v2.3.14) — fully local, no external libraries, no CDN, no jQuery. Everything ships inside the plugin folder.

## Warning / Disclaimer

Please note! Although we have made every effort and conducted extensive testing, 
you must ALWAYS create a system backup before applying our code. We are under no 
circumstances responsible for any damage or data loss resulting from the use of 
our code. It is impossible to test every possible combination of systems, CMS 
versions, servers, and PHP versions currently in use.

---

## Highlights

- **Fully self-contained.** The old v1.x relied on Silktide's abandoned `cookieconsent2` library (CDN or manual install). v2.x bundles its own vanilla JavaScript (~800 lines) and CSS — nothing is downloaded at runtime, no jQuery dependency.
- **Zero cookies before consent.** The visitor's choice is stored in `localStorage`, so the plugin itself never sets a cookie until consent is given — a GDPR advantage over cookie-based banners.
- **CookieYes-style design.** Floating card (bottom-left) with a preference-center modal: per-category accordions and a viewable cookie list (name | duration | description), modeled after CookieYes' "box" banner but rebuilt natively with `cc-*` classes — no copied code.
- **Real choice, every time.** Accept All / Decline / Customize in the banner; inside the modal, Accept All flips all toggles ON and Decline flips them OFF (the modal stays open), and only **"Save My Preferences"** commits the current toggle states and closes it. Necessary cookies are "Always Active" with a locked switch.
- **Cookie lists per category.** Admins maintain one cookie list per category (Necessary / Functional / Analytics / Marketing) in `name | duration | description` format; visitors can inspect exactly which cookies each category uses.
- **Privacy policy link from e107 core.** When the URL is filled in under **Admin UI → Preferences → GDPR Settings → "URL to the Privacy Policy"**, a translated "Privacybeleid / Privacy Policy" link appears in the banner and the preference center automatically.
- **Floating cookie settings button.** A classy line-art cookie icon (bottom-left) lets visitors re-open their preferences at any time — consent can always be changed or withdrawn.
- **Optional third-party script blocking.** Cross-origin `<script>` tags are neutralized (`type="text/plain"` + `data-cc-src` restore) until consent, with a per-domain whitelist and a MutationObserver (including `src` attribute changes) for dynamically added scripts. Blocking stays active after a **Decline** — only an **Accept** releases the scripts. Best-effort by nature (see limitations).
- **Optional third-party embed blocking.** Third-party `<iframe>` embeds (YouTube videos, Google Maps, social embeds, ...) are parked behind a neutral placeholder until consent: no request is made and no third-party cookie is set. Visitors who **Decline** can still click a placeholder to load just that one piece of content - explicit per-item consent. One admin switch ("Block embedded content", on by default); the allowed-hosts whitelist applies to embeds as well.
- **Optional third-party image blocking.** Images loaded from other websites (including 1px tracking pixels) are parked behind a neutral cross placeholder until consent; already-hidden images stay invisible.
- **Multilingual.** English, Dutch, French, Czech and Slovak language files included; all texts follow the site language. Category descriptions fall back to translated language strings unless overridden in the admin.
- **Accessible & theme-proof.** Keyboard-friendly, ARIA labels, hardened CSS (`!important` on shape-critical properties) so e107/Bootstrap themes can't turn buttons into rectangles.

## Requirements

- [e107 CMS](https://e107.org) **2.3.13+** (verified against v2.3.14)
- PHP 7.4+ / 8.x

## Installation

1. Copy the `cookie_consent` folder into `e107_plugins/`.
2. Activate the plugin in **Admin UI → e107 → Plugin Manager**.
   Upgrading from v1.x? Settings are migrated automatically (obsolete Silktide prefs like `cdn`, `container`, `link`, `learnMore` are removed on first admin visit). You can delete any old `cookieconsent2` folder from `e107_web/lib/` — it is no longer used.
3. Optionally fill in **Admin UI → Preferences → GDPR Settings → "URL to the Privacy Policy"** to show a privacy link in the banner and preference center.
4. Configure texts and cookie lists at **Admin UI → Cookie Consent**.

## Configuration (Admin UI → Cookie Consent)

### Banner tab

| Setting | Description |
|---|---|
| Title / Message | Banner headline and body text (defaults from the language file). |
| Accept All / Decline / Customize button labels | Banner button texts. |
| Preference center title / message | Modal header and intro text. |
| Save My Preferences label | The single commit-and-close button in the modal. |
| Cookie settings button tooltip | Tooltip of the floating revisit button. |
| Expiry days | How long the consent choice is remembered (default 180) before asking again. |
| Block third-party scripts before consent | Enable best-effort deferral of cross-origin scripts until consent. |
| Block embedded content | Park third-party `<iframe>` embeds (YouTube, Maps, ...) behind a click-to-load placeholder until consent (on by default). |
| Block external images | Park images loaded from other websites (including 1px tracking pixels) behind a neutral cross placeholder until consent. Images count as Functional content. |\r\n| Blocked-content colours | Preset colour combinations (slate, charcoal, deep navy, forest, burgundy, black & white - all high contrast) for the placeholder boxes, plus optional custom hex background/text colours. |
| Allowed script hosts | Comma-separated whitelist for script and embed blocking, e.g. `cdn.example.com`. |
| Front-end style | **Plugin design** (default, bundled CookieYes-style look), **Bootstrap 5.3**, or **Bootstrap 3**. With a Bootstrap option selected, buttons *and* the privacy-policy link are rendered with no plugin skin classes at all — buttons get only native Bootstrap classes ("Save My Preferences": `btn btn-primary`; Accept All / Decline / Customize: `btn-outline-secondary` / `btn-default`), the policy link is left class-less so your theme styles it natively. The variant stylesheet only adds mobile layout, toggle-switch and floating revisit-button colour (theme primary) and card radii from Bootstrap's CSS variables. |

> **Note on language:** leaving a text field **empty** makes the banner use the translated default in the site language — it then follows every language switch. Empty admin fields show that default as a greyed-out **placeholder** (in the current site language) as a hint; the placeholder is never saved. Text you type in the admin always wins over the default and stays as typed, even after a language switch; clear the field again to return to the language-following default.

> **Note on button design (GDPR / no dark patterns):** in many countries you may not steer visitors towards one cookie choice, so the plugin never gives Accept more visual weight than Decline. The bundled "Plugin design" deliberately gives Accept, Decline and Customize the *same* outline style. In Bootstrap modes Accept All and Decline share the same outline style (e.g. `btn-outline-secondary` in Bootstrap 5); only the "Save My Preferences" button in the preference center uses the theme's primary emphasis, since saving is an explicit confirmation inside the form rather than a banner choice.

### Cookie Lists tab

A **Scan cookies** button (top of the tab) finds the cookies this browser currently holds for your site - see *Cookie scan* below. Below it, one textarea per category (Necessary / Functional / Analytics / Marketing), one cookie per line:

```
# name | duration | description
PHPSESSID | Session | Maintains your login session.
e107_tzOffset | 1 year | Remembers the user's timezone offset setting.
```

Lines starting with `#` and empty lines are ignored. HTML entities in descriptions are decoded automatically. Category descriptions can be overridden per category; when left at their default they follow the site language via the language files.

## Developer API

```js
e107CookieConsent.get();           // 'accepted' | 'declined' | null (no choice yet)
e107CookieConsent.set('accepted'); // or 'declined' — programmatic consent
e107CookieConsent.open();          // re-show the banner
e107CookieConsent.customize();     // open the preference center directly
e107CookieConsent.close();         // hide the banner

document.addEventListener('cookieconsentchange', function (e) {
    if (e.detail.consented) { /* load optional scripts here */ }
});
```

The `<html>` element carries `data-cookie-consent="granted|denied|pending"` so themes and CSS can react to the state. Consent is stored in `localStorage` under the key `e107CookieConsent`:

```json
{ "choice": "accepted", "categories": { "necessary": true, "functional": true, "analytics": false, "marketing": true }, "ts": 1733865600000 }
```

## GDPR / AVG notes

The banner mechanics follow European requirements: prior consent before non-essential cookies, a genuine Accept **and** Decline option with equal prominence, freely withdrawable consent (floating button), and the strictly-necessary exemption for session/CSRF cookies. For full compliance you should still have:

1. A public privacy & cookie policy page — easily covered by e107's core GDPR setting (see Installation step 3).
2. Server-side proof of consent (Article 7 record-keeping) if your legal situation requires it — the `cookieconsentchange` event makes this straightforward to wire up.

## Honest limitations

- **Strictly necessary cookies are never blocked.** The e107 login session (`PHPSESSID`) and CSRF tokens are exempt under GDPR/ePrivacy — blocking them would break login for everyone.
- The **cookie scan** only sees cookies on your own domain, and only those your browser actually holds: visit your site's pages first (and give consent where asked) before scanning. Cookies that third parties set on *their* domain (e.g. youtube.com, facebook.com) are never visible to PHP or JavaScript on your site and therefore cannot be scanned - detect those services by the scripts they load (a future enhancement) or list them manually.
- Script blocking is **best-effort**: blocking starts while the page is still parsing (the settings watcher fires as soon as e107's footer settings JSON lands, and stays active for a stored "declined" choice), so it works for parser-inserted and dynamically added `<script src>` tags. But *inline* scripts and anything already executed before the banner script is parsed cannot be stopped by any purely client-side solution. For hard guarantees, gate optional cookies/scripts server-side on the consent state/event.
- Embed blocking has the same best-effort nature: an `<iframe>` that already loaded before the plugin script runs cannot be un-loaded. Parked embeds are force-navigated to `about:blank`, which cancels an in-flight load so the third-party document never paints over the placeholder - but be aware the browser may already have sent the third-party request for an embed that was in the page HTML before the settings arrive (e107 delivers the settings with the page). A hard zero-request guarantee would need server-side gating.
- Image blocking has the same best-effort nature: an `<img>` already requested in the page HTML may have left before the plugin acts, and images loaded via CSS `background-image` are not covered. Already-hidden images (`display:none`) are neutralised but never shown as a placeholder.

## File overview

```
cookie_consent/
├── plugin.xml                  Plugin manifest (v2.5, compatible 2.3.13+)
├── e_header.php                Loads bundled css/js; builds JS settings incl. privacy link
├── admin_config.php            Admin UI: Banner + Cookie Lists tabs, v1.x migration
├── js/cookie_consent.js        Vanilla-JS banner, preference center, revisit button
├── js/cookie_scan.js           Admin "Scan cookies" helper for the Cookie Lists tab (scan modal, known-cookie table)
├── css/cookie_consent.css      CookieYes-style design, theme-proof cc-* classes (base + default skin)
├── css/cookie_consent_bs5.css  Bootstrap 5.3 style variant (mobile layout, switch + revisit colour, card radii)
├── css/cookie_consent_bs3.css  Bootstrap 3 style variant (mobile layout, switch + revisit colour, card radii)
├── css/cookie_scan.css         Admin scan-modal styles (ccs-* classes, no overlap with the front-end cc-* skin)
├── images/                     Plugin icons (line-art cookie)
├── LICENSE                     GNU GPL v3 full text
└── languages/
    ├── English/                front + admin + global language files
    ├── Dutch/                  Volledig vertaald (Nederlands)
    ├── French/                 Entièrement traduit (Français)
    ├── Czech/                  Přeloženo (čeština)
    └── Slovak/                 Preložené (slovenčina)
```

## Changelog

### v2.5 — January 2027

- **Blocked-content colour choice**: the placeholder boxes for blocked embeds and images no longer have a single fixed colour - the Banner tab gets a "Blocked-content colours" preset dropdown (Slate (the classic v2.4 look, default), Charcoal, Deep navy, Forest, Burgundy, Black & white - all high-contrast dark box + light text pairs) plus two optional hex fields to override the background and text colours yourself. A custom background also gets a derived, slightly lighter hover shade; invalid hex values safely fall back to the preset.

### v2.4 — January 2027

- **Third-party image blocking**: images loaded from other websites (including 1px tracking pixels) are parked before consent *and* after **Decline** and neutralised with a transparent pixel - small images get a small cross box, larger content images a dashed slate box with a cross. The two categories are fully independent: images are released when **Functional** is agreed, embedded content when **Marketing** is agreed (Accept All agrees to everything) - and turning a category back OFF parks its already-loaded content again on the next Save; the allowed-hosts whitelist applies. The new "Block external images" switch (Banner tab, on by default) controls it; images count as Functional content. The preference-centre note now mentions external images too, and parked images carry a hover tooltip explaining why they are blocked (an image's own existing title is never overridden).
- **Fix (issue #19, reported by Jimmi08)**: "Block embedded content" and "Block external images" could not be switched off - `vartrue()` treats a stored `0` as empty and returned the default `1`. The three blocking prefs are now read with `isset()`, so No/Yes works as expected.
- Cookie scan modal: the category dropdown got a theme-proof fixed width (260px), so the longest "Choose a category..." translation stays fully visible.
- **Slovak and Czech typo fixes (issue #20, reported by Jimmi08)**: corrected several typing errors in the scan modal, marketing and help texts (e.g. "naprieč weby" → "naprieč webmi", "prohlíželi" → "prohlížeči", "už v zoznamu" → "už v zozname").
- **Strict per-purpose consent (issue #18, reported by Jimmi08)**: stored category sets are now respected per purpose - a visitor who never agreed to Marketing never gets embedded content, including on an old "accept all" consent from before the Marketing category existed. Only a bare "accepted" without category info (external API call) still releases everything.
- **Cookie scan improvements (idea by Jimmi08, issue #16)**: a fifth, admin-only cookie list - "Unclassified cookies" - joins the Cookie Lists tab; it is never shown to visitors and works as a to-do list for cookies you cannot classify yet. Unknown cookies in the scan modal get a "What is this cookie?" link to cookiepedia.co.uk (a plain link - the plugin loads nothing itself), and pressing **Add to list** with a checked cookie that has no category chosen now shows a visible count message instead of silently skipping it.

### v2.3 — January 2027

- **Marketing cookie category**: a fourth category (slug `marketing`) joins Necessary / Functional / Analytics, with its own cookie list, preference-center accordion and translated title + default description in all five languages. Rationale: Facebook Pixel, Google Ads and embedded videos are neither functional nor analytics, and EU/SK guidance expects a separate, individually refuseable marketing purpose (same category as Cookie-Script / CookieYes). The preference center stays the same size: the modal is capped at 79vh with a scrolling body, so the extra accordion adds one row inside the existing scroll area.
- **Cookie Lists tab: description above the list** — every category now shows its description field directly ABOVE its cookie-list textarea (it used to sit below), so the explanation is read before the list is edited. The order is identical for all four categories.
- **Cookie scan (admin)**: a "Scan cookies" button on the Cookie Lists tab reads the cookies this browser holds for the site - the server-side list (`$_COOKIE`, includes HttpOnly cookies, and honours a renamed core session cookie from Preferences -> Security) merged with `document.cookie` - and matches them against a small built-in table (e107 core, Google Analytics/Ads, Meta, self-hosted Matomo/Piwik). A modal lets the admin tick cookies and assign a category; checked cookies are inserted into the matching list textarea (known cookies with duration + description, unknown ones as a bare name) and nothing is saved until the admin presses the normal Save button. Cookies already listed are detected and skipped. Unknown cookies carry a "What is this cookie?" reference link (cookiepedia.co.uk - a plain link, the plugin loads nothing itself), and checked cookies without a chosen category are pointed out with a visible message instead of being silently skipped; cookies that cannot be classified yet can be parked in the admin-only "Unclassified" list, which is never shown to visitors. Own-domain only, by necessity - see *Honest limitations*.
- **Third-party embed blocking (click-to-load)**: cross-origin `<iframe>` embeds (YouTube videos, Google Maps, social embeds, ...) are parked before consent *and* after **Decline** - the `src` is moved to `data-cc-src` and a neutral placeholder box is shown, so the placeholder is shown and the player never runs (the third-party request itself may already have left for embeds in the page HTML - see the limitations note above). The new "Block embedded content" switch (Banner tab, on by default) controls it; the allowed-hosts whitelist applies to embeds as well, and same-origin embeds are never touched. Visitors who declined can click a placeholder to load just that one embed (explicit per-item consent, never released automatically); **Accept** releases all parked embeds. While embeds are blocked, the preference center shows one translated note (LAN_COOKIE_CONSENT_FRONT_35, all 5 languages) explaining the Marketing toggle and the click-to-load boxes. The placeholder box itself carries a short translated message (LAN_COOKIE_CONSENT_FRONT_36, all 5 languages) - "blocked until you agree, click to load" - painted into the box, so visitors never see an unexplained grey square. Polish in the same vein: the preference center appends the privacy-policy link inline to the end of its intro message (no separate row, saving vertical space), and the click-to-load placeholder is always a muted dark-grey box with light text - visible and readable on every theme, light or dark, with no theme detection at all.

### v2.2 — December 2026

- **Front-end text bugfix (reported by a tester)**: all front-end strings are now read with `vartrue()` instead of `deftrue()`. e107's `deftrue()` resolves *constant names*, not values, so custom texts typed in the admin were silently ignored and the language defaults were always shown. Now: the admin's own text is shown, and an empty field falls back to the translated default in the site language.
- **UX fixes for the floating cookie button and preference center**: the *entire* circular button is now clickable (previously only the small icon area in the middle responded), and the **Esc** key closes the preference center just like the X button or an overlay click.
- **Complete French translation** (front + admin + global), contributed for sites running in French. The default-text cleanup migration now also recognises the French default texts (same exact-match policy as English/Dutch; admin-written custom text is never touched).
- **Complete Czech and Slovak translations** (front + admin + global) by **Jimmi08** — verified constant-for-constant against the English files; the default-text cleanup migration recognises both languages as well.
- **Cookie icon fix**: the SVG cookie outline and its "bite" are drawn as one closed path — the old code set two `d` attributes on the same `<path>`, so the second overwrote the first and only the dots remained visible (issue #4).
- **Privacy-policy link constants** (issue #2): the core GDPR URL is now expanded with `e107::getParser()->replaceConstants(..., 'full')` (and HTML-decoded first), so values like `{e_BASE}privacy-policy` work — the same conversion the core signup page applies.
- **e107_csrf in the default Necessary list** (issue #3): fresh installs on e107 2.4+ now list the `e107_csrf` CSRF-protection cookie alongside `PHPSESSID`. Lists already stored on installed sites are never touched, and each list is seeded independently — clearing one list no longer re-seeds/overwrites the other two (issue #9).
- **Custom texts show quotes and apostrophes correctly** (issue #8): pref values are HTML-decoded before being handed to the banner script (e107 stores them entity-encoded; the JS renders with `textContent`), so `My "own" title, it's here` no longer appears as `My &quot;own&quot; title, it&#039;s here`.
- **Upgrade safety for v2.1 installs** (issue #10): if a stored text is still a literal `LAN_COOKIE_CONSENT_*` constant name (v2.1 stored those as pref values), the front end falls back to the site-language default instead of showing the constant name — even before the plugin settings have been opened once to run the migration.
- **Dark-theme readability in Bootstrap modes** (issue #11): the banner and preference center are white cards, so a dark theme's light text/link colours vanished on them. The BS5/BS3 variant stylesheets now pin readable colours (theme primary for links, grey for the outline buttons) — Accept, Customize, Decline and the privacy link are all legible on any theme.
- **Banner re-show race fixed** (issue #13): closing the preference center within ~0.3 s of opening it (Esc/X/overlay) no longer makes the banner disappear until the next page load — the pending removal timer is cancelled when the banner is re-shown.
- **Script-blocking improvements** (issue #14): blocking now stays active after **Decline** (only **Accept** releases deferred scripts), the observer also watches `src` attribute changes (catches "append first, set src afterwards" injection), and blocking starts as early as the settings allow instead of waiting for `DOMContentLoaded`. A follow-up fix closes the two remaining gaps: e107 renders the settings JSON in the page **footer** (after this file), so the early start used to be a no-op on a real page load - the script now watches for the settings to appear and starts blocking mid-parse; and a stored **"declined"** choice now also (re)starts blocking on every page load and when it is stored, so declining no longer leaves later-injected scripts running. Scripts that already executed before the banner script loads still cannot be stopped by any client-side solution — see *Honest limitations*.
- **Preference center: only "Save My Preferences" changes anything**: every time the modal opens, the category switches are re-synced with the choice that is actually stored and all accordions start collapsed. "Accept All" and "Decline" inside the modal now only flip the switches visually — closing via the X or an overlay click discards un-saved changes; the stored preference changes only when "Save My Preferences" is pressed. (If no choice has been made yet, closing the modal brings the banner back so the cookie settings stay accessible.)
- **Equal-weight Accept/Decline buttons (GDPR / no dark patterns)**: in many countries you may not steer visitors towards a cookie choice, so in Bootstrap modes "Accept All" now uses the exact same style as "Decline" (outline button: `btn-outline-secondary` in Bootstrap 5, `btn-default` in Bootstrap 3) instead of the theme's primary colour. Only the preference center's "Save My Preferences" button keeps the primary emphasis. The "Plugin design" mode now follows the same pattern: Accept, Decline and Customize are identical outline buttons, and only "Save My Preferences" is a solid filled button.
- **Admin placeholders for empty text fields**: the nine banner-text fields and the four category descriptions now show their translated default line as a greyed-out HTML `placeholder` (via `writeParms.placeholder`, current site language) when the field is empty. Placeholders are display-only — untouched fields still save empty, so language-following is preserved; typed text is stored as the field value and used on the front end.
- **plugin.xml install defaults fixed + language-following restored**: text and category-description prefs previously shipped as literal `LAN_COOKIE_CONSENT_*` placeholder names, and older versions also seeded resolved default texts into them — both pinned the banner to one language (and showed placeholder names in the admin). Prefs now install empty and are never auto-seeded: an empty field always shows the translated default in the current site language. On existing installs, placeholder names and previously seeded default texts are removed automatically on the next admin visit (encoding-aware exact matching against the bundled language files; admin-written custom text is never touched).

### v2.1 — December 2026

- CookieYes-style "box" banner with preference-center modal, per-category accordions and viewable cookie lists (rebuilt natively, no copied code).
- **Front-end style selector**: bundled design (default), Bootstrap 5.3 or Bootstrap 3 button styling (`cssStyle` pref + `cookie_consent_bs5.css` / `cookie_consent_bs3.css`).
- Privacy policy link automatically taken from e107 core's GDPR setting ("URL to the Privacy Policy"), shown in banner and preference center with a translated label.
- Modal buttons reworked: Accept All flips all toggles ON, Decline flips them OFF; only "Save My Preferences" commits and closes.
- Complete Dutch translation (front + admin), category descriptions follow the site language.
- **Admin fix**: obsolete v1.x pref cleanup used `e_pref::delete()`, which on plugin prefs removes the *entire* preferences row from the database — this could empty all form fields until a refresh. Now uses `remove()` per key, and seeded/migrated defaults are persisted immediately instead of living in memory for one request only.
- Hardened button CSS against theme overrides; new line-art cookie plugin icons.
- **e107 v2.3.14 compatibility audit**: every core API used was verified against the v2.3.14 release source — prefs `remove()`/`save()`, `e107::lan()/css()/js()`, admin-UI dropdowns and tabs, `getperms()`. Language files use plain `define()` only; no newer-style APIs (e.g. `createQueryBuilder()`) are used anywhere in the plugin.
- Category descriptions are no longer auto-seeded into the database: they stay empty so the translated language fallback applies and follows the site language. Old auto-seeds — English *and* Dutch — are detected via the frozen default texts in the bundled lan files (language-independent, replaces a no-op English lan load) and cleaned up on the next admin visit. The category-description help text now mentions this.

### v1.x (legacy)

- Wrapper around the Silktide `cookieconsent2` library (CDN or manual install). Superseded by v2.x — settings are migrated automatically on first admin visit.

## Credits

- **lonalore** — for [e107 CMS](https://e107.org) and years of dedicated stewardship of the project.
- **Alex-e107nl** — plugin development & Dutch translation, [www.e107.nl](http://www.e107.nl)
- **Jimmi08** — Czech & Slovak translations, plus thorough testing and detailed issue reports.

## License

GNU GPL v3 — the same license as e107 core.
