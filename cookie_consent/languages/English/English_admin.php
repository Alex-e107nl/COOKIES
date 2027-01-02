<?php

/**
 * @file
 * Language file for "cookie_consent" plugin.
 */

define("LAN_COOKIE_CONSENT_ADMIN_01", "Settings");

define("LAN_COOKIE_CONSENT_ADMIN_TAB_BANNER", "Banner");
define("LAN_COOKIE_CONSENT_ADMIN_TAB_COOKIES", "Cookie Lists");

// Tab: Banner
define("LAN_COOKIE_CONSENT_ADMIN_TITLE", "Title");
define("LAN_COOKIE_CONSENT_ADMIN_TITLE_HELP", "The heading shown in the banner, e.g. \"We value your privacy\".");

define("LAN_COOKIE_CONSENT_ADMIN_MESSAGE", "Message");
define("LAN_COOKIE_CONSENT_ADMIN_MESSAGE_HELP", "The message shown by the banner.");

define("LAN_COOKIE_CONSENT_ADMIN_ACCEPT", "Accept button");
define("LAN_COOKIE_CONSENT_ADMIN_ACCEPT_HELP", "The text used on the accept button, e.g. \"Accept All\".");

define("LAN_COOKIE_CONSENT_ADMIN_DECLINE", "Decline button");
define("LAN_COOKIE_CONSENT_ADMIN_DECLINE_HELP", "The text used on the decline button. Visitors may always refuse non-essential cookies.");

define("LAN_COOKIE_CONSENT_ADMIN_CUSTOMIZE", "Customize button");
define("LAN_COOKIE_CONSENT_ADMIN_CUSTOMIZE_HELP", "The text used on the button that opens the preference center with the cookie lists.");

define("LAN_COOKIE_CONSENT_ADMIN_MODALTITLE", "Preference center title");
define("LAN_COOKIE_CONSENT_ADMIN_MODALTITLE_HELP", "The heading of the customization modal, e.g. \"Customize Consent Preferences\".");

define("LAN_COOKIE_CONSENT_ADMIN_MODALMESSAGE", "Preference center message");
define("LAN_COOKIE_CONSENT_ADMIN_MODALMESSAGE_HELP", "The introductory text shown above the cookie categories in the preference center.");

define("LAN_COOKIE_CONSENT_ADMIN_SAVEPREFS", "Save preferences button");
define("LAN_COOKIE_CONSENT_ADMIN_SAVEPREFS_HELP", "The text used on the \"save my choices\" button in the preference center.");

define("LAN_COOKIE_CONSENT_ADMIN_REVISIT", "Cookie settings button (tooltip)");
define("LAN_COOKIE_CONSENT_ADMIN_REVISIT_HELP", "Tooltip of the floating cookie button that lets visitors re-open the preferences at any time. Recommended for GDPR compliance.");

define("LAN_COOKIE_CONSENT_ADMIN_EXPIRY", "Expiry days");
define("LAN_COOKIE_CONSENT_ADMIN_EXPIRY_HELP", "The number of days the visitor's consent choice is remembered before being asked again.");

define("LAN_COOKIE_CONSENT_ADMIN_BLOCKSCRIPTS", "Block third-party scripts before consent");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKSCRIPTS_HELP", "Best-effort blocking: cross-origin script tags (e.g. analytics, embeds) are deferred until the visitor gives consent. Same-origin e107 scripts and your login session cookie (strictly necessary under GDPR) are never blocked. Inline scripts cannot be blocked by any browser-side solution.");

define("LAN_COOKIE_CONSENT_ADMIN_ALLOWEDHOSTS", "Allowed script hosts");
define("LAN_COOKIE_CONSENT_ADMIN_ALLOWEDHOSTS_HELP", "Comma-separated list of domains whose scripts should always load, even before consent (e.g. cdn.example.com). Only relevant when third-party script blocking is enabled.");

// Front-end style selector.
define("LAN_COOKIE_CONSENT_ADMIN_CSSSTYLE", "Front-end style");
define("LAN_COOKIE_CONSENT_ADMIN_CSSSTYLE_HELP", "Choose which CSS styles the banner and preference center on the front of your site. \"Plugin design\" is the bundled CookieYes-style look (default, works everywhere). Bootstrap 5.3 / Bootstrap 3 make the buttons follow your theme's native Bootstrap styling.");
define("LAN_COOKIE_CONSENT_ADMIN_CSSSTYLE_OWN", "Plugin design (default)");

// Tab: Cookie Lists
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_NECESSARY", "Necessary cookies");
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_FUNCTIONAL", "Functional cookies");
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_ANALYTICS", "Analytics cookies");
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_MARKETING", "Marketing cookies");
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_UNCLASSIFIED", "Unclassified cookies");
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_UNCLASSIFIED_HELP", "A private to-do list that is never shown to visitors. Park cookies you cannot classify yet here, then move them to a proper category once you know what they do.");

define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_HELP", "One cookie per line, format: name | duration | description. Lines starting with # are comments. These are shown to visitors in the preference center (Customize button). Example: _ga | 1 year | Used by Google Analytics to distinguish users.");

define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_NECESSARY", "Necessary — category description");
define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_FUNCTIONAL", "Functional — category description");
define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_ANALYTICS", "Analytics — category description");
define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_MARKETING", "Marketing — category description");

define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_HELP", "Short explanation of this cookie category shown in the preference center. Leave empty to use the translated default description from the language file.");

define("LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_NECESSARY", "Necessary cookies are required to enable the basic features of this site, such as providing secure log-in or adjusting your consent preferences. These cookies do not store any personally identifiable data.");
define("LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_FUNCTIONAL", "Functional cookies help perform certain functionalities like sharing the content of the website on social media platforms, collecting feedback, and other third-party features.");
define("LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_ANALYTICS", "Analytical cookies are used to understand how visitors interact with the website. These cookies help provide information on metrics such as the number of visitors, bounce rate, traffic source, etc.");
define("LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_MARKETING", "Marketing cookies are used to track visitors across websites. The intention is to display ads that are relevant and engaging for the individual user, e.g. Facebook Pixel, Google Ads or embedded videos from YouTube.");

// Cookie scan (Cookie Lists tab)
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_BUTTON", "Scan cookies");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_TITLE", "Cookie scan");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_INTRO", "Cookies found in this browser for your site. Tick the cookies you want to add and choose their category - they are inserted into the matching cookie list below. Nothing is saved until you press Save.");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_NONE", "No cookies found for your site in this browser. Visit your site's pages first (and give consent where asked), then scan again.");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_ADD", "Add to list");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_CLOSE", "Close");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_CATEGORY", "Category");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_UNKNOWN", "Choose a category...");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_EXISTS", "already listed");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_WHATIS", "What is this cookie?");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_SKIPPED", "{n} cookies skipped - no category chosen. Pick a category or choose Unclassified.");

define("LAN_COOKIE_CONSENT_ADMIN_BLOCKEMBEDS", "Block embedded content (YouTube, Maps, etc.) before consent");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKEMBEDS_HELP", "Replaces third-party iframes (YouTube videos, Google Maps, etc.) with a neutral placeholder box until the visitor accepts. Visitors who declined can still click a box to load just that one piece of content. The allowed-hosts list above applies to embeds as well.");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKIMAGES", "Block external images");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKIMAGES_HELP", "Replaces images loaded from other websites (including 1px tracking pixels) with a neutral placeholder until the visitor agrees. Images count as Functional content. The allowed-hosts whitelist applies.");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_PRESET", "Blocked-content colours");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_PRESET_HELP", "Colours of the placeholder boxes shown for blocked embedded content and external images. Choose a high-contrast preset, or override it with your own hex colours below.");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_BG", "Custom background colour (optional)");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_BG_HELP", "Six-digit hex colour, e.g. #212529. Leave empty to use the preset above. A custom background also gets a slightly lighter hover colour.");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_TEXT", "Custom text colour (optional)");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_TEXT_HELP", "Six-digit hex colour, e.g. #f8f9fa. Leave empty to use the preset. Keep enough contrast with the background.");
