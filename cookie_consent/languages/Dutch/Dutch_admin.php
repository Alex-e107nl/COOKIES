<?php

/**
 * @file
 * Language file for "cookie_consent" plugin.
 */

define("LAN_COOKIE_CONSENT_ADMIN_01", "Instellingen");

define("LAN_COOKIE_CONSENT_ADMIN_TAB_BANNER", "Banner");
define("LAN_COOKIE_CONSENT_ADMIN_TAB_COOKIES", "Cookielijsten");

// Tab: Banner
define("LAN_COOKIE_CONSENT_ADMIN_TITLE", "Titel");
define("LAN_COOKIE_CONSENT_ADMIN_TITLE_HELP", "De koptekst die in de banner wordt getoond, bijv. \"Wij respecteren je privacy\".");

define("LAN_COOKIE_CONSENT_ADMIN_MESSAGE", "Bericht");
define("LAN_COOKIE_CONSENT_ADMIN_MESSAGE_HELP", "Het bericht dat door de banner wordt getoond.");

define("LAN_COOKIE_CONSENT_ADMIN_ACCEPT", "Accepteerknop");
define("LAN_COOKIE_CONSENT_ADMIN_ACCEPT_HELP", "De tekst op de accepteerknop, bijv. \"Alles accepteren\".");

define("LAN_COOKIE_CONSENT_ADMIN_DECLINE", "Weigerknop");
define("LAN_COOKIE_CONSENT_ADMIN_DECLINE_HELP", "De tekst op de weigerknop. Bezoekers mogen niet-noodzakelijke cookies altijd weigeren.");

define("LAN_COOKIE_CONSENT_ADMIN_CUSTOMIZE", "Aanpassknop");
define("LAN_COOKIE_CONSENT_ADMIN_CUSTOMIZE_HELP", "De tekst op de knop die het voorkeurenencentrum met de cookielijsten opent.");

define("LAN_COOKIE_CONSENT_ADMIN_MODALTITLE", "Titel van het voorkeurenencentrum");
define("LAN_COOKIE_CONSENT_ADMIN_MODALTITLE_HELP", "De koptekst van het aanpassscherm, bijv. \"Instellingen voor cookietoestemming aanpassen\".");

define("LAN_COOKIE_CONSENT_ADMIN_MODALMESSAGE", "Bericht in het voorkeurenencentrum");
define("LAN_COOKIE_CONSENT_ADMIN_MODALMESSAGE_HELP", "De introductietekst boven de cookiecategorieën in het voorkeurenencentrum.");

define("LAN_COOKIE_CONSENT_ADMIN_SAVEPREFS", "Knop 'Voorkeuren opslaan'");
define("LAN_COOKIE_CONSENT_ADMIN_SAVEPREFS_HELP", "De tekst op de knop om je keuzes in het voorkeurenencentrum op te slaan.");

define("LAN_COOKIE_CONSENT_ADMIN_REVISIT", "Cookie-instellingenknop (tooltip)");
define("LAN_COOKIE_CONSENT_ADMIN_REVISIT_HELP", "Tooltip van de zwevende cookie-knop waarmee bezoekers hun voorkeuren op elk moment kunnen wijzigen. Aanbevolen voor GDPR-naleving.");

define("LAN_COOKIE_CONSENT_ADMIN_EXPIRY", "Verlooptijd in dagen");
define("LAN_COOKIE_CONSENT_ADMIN_EXPIRY_HELP", "Het aantal dagen dat de cookiekeuze van de bezoeker wordt onthouden voordat opnieuw om toestemming wordt gevraagd.");

define("LAN_COOKIE_CONSENT_ADMIN_BLOCKSCRIPTS", "Scripts van derden blokkeren vóór toestemming");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKSCRIPTS_HELP", "Best-effort blokkering: scripttags van andere domeinen (bijv. analytics, embeds) worden uitgesteld tot de bezoeker toestemming geeft. Same-origin e107-scripts en je inlogsessie-cookie (strikt noodzakelijk volgens de GDPR) worden nooit geblokkeerd. Inline-scripts kunnen door geen enkele browseroplossing worden geblokkeerd.");

define("LAN_COOKIE_CONSENT_ADMIN_ALLOWEDHOSTS", "Toegestane script-domeinen");
define("LAN_COOKIE_CONSENT_ADMIN_ALLOWEDHOSTS_HELP", "Komma-gescheiden lijst van domeinen waarvan de scripts altijd mogen laden, ook vóór toestemming (bijv. cdn.voorbeeld.nl). Alleen relevant wanneer blokkering van scripts van derden is ingeschakeld.");

// Front-end style selector.
define("LAN_COOKIE_CONSENT_ADMIN_CSSSTYLE", "Stijl front-end");
define("LAN_COOKIE_CONSENT_ADMIN_CSSSTYLE_HELP", "Kies welke CSS de banner en het voorkeuren-centrum aan de voorkant van je site stijlt. \"Pluginontwerp\" is de meegeleverde CookieYes-achtige look (standaard, overal te gebruiken). Bootstrap 5.3 / Bootstrap 3 zorgen dat de knoppen de native Bootstrap-stijl van je theme volgen.");
define("LAN_COOKIE_CONSENT_ADMIN_CSSSTYLE_OWN", "Pluginontwerp (standaard)");

// Tab: Cookie Lists
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_NECESSARY", "Noodzakelijke cookies");
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_FUNCTIONAL", "Functionele cookies");
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_ANALYTICS", "Analytische cookies");
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_MARKETING", "Marketingcookies");
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_UNCLASSIFIED", "Niet-geclassificeerde cookies");
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_UNCLASSIFIED_HELP", "Een privé-taaklijst die bezoekers nooit zien. Parkeer hier cookies die je nu niet kunt classificeren en zet ze later in de juiste categorie.");

define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_HELP", "Eén cookie per regel, opmaak: naam | looptijd | beschrijving. Regels die met # beginnen zijn commentaar. Deze worden aan bezoekers getoond in het voorkeurenencentrum (knop Aanpassen). Voorbeeld: _ga | 1 jaar | Gebruikt door Google Analytics om bezoekers te onderscheiden.");

define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_NECESSARY", "Noodzakelijk — categoriebeschrijving");
define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_FUNCTIONAL", "Functioneel — categoriebeschrijving");
define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_ANALYTICS", "Analytisch — categoriebeschrijving");
define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_MARKETING", "Marketing — categoriebeschrijving");

define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_HELP", "Korte uitleg over deze cookiecategorie, getoond in het voorkeurenencentrum. Laat leeg om de vertaalde standaardbeschrijving uit het taalbestand te gebruiken.");

define("LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_NECESSARY", "Noodzakelijke cookies zijn vereist om de basisfuncties van deze site mogelijk te maken, zoals het veilig inloggen of het aanpassen van je cookiekeuzes. Deze cookies slaan geen persoonlijk identificeerbare gegevens op.");
define("LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_FUNCTIONAL", "Functionele cookies helpen bepaalde functies uit te voeren, zoals het delen van inhoud van de website op socialmediaplatforms, het verzamelen van feedback en andere functies van derden.");
define("LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_ANALYTICS", "Analytische cookies worden gebruikt om te begrijpen hoe bezoekers met de website omgaan. Deze cookies helpen informatie te verschaffen over statistieken zoals het aantal bezoekers, het percentage afhaakbeurten en de verkeersbron.");
define("LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_MARKETING", "Marketingcookies worden gebruikt om bezoekers op verschillende websites te volgen. Het doel is om advertenties te tonen die relevant en boeiend zijn voor de individuele gebruiker, zoals Facebook Pixel, Google Ads of ingebedde video's van YouTube.");

// Cookie scan (Cookie Lists tab)
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_BUTTON", "Cookies scannen");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_TITLE", "Cookiescan");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_INTRO", "Cookies gevonden in deze browser voor jouw site. Vink de cookies aan die je wilt toevoegen en kies hun categorie - ze worden onderaan in de juiste cookielijst geplaatst. Er wordt niets opgeslagen totdat je op Opslaan drukt.");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_NONE", "Geen cookies gevonden voor jouw site in deze browser. Bezoek eerst de pagina's van je site (en geef waar gevraagd toestemming), en scan daarna opnieuw.");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_ADD", "Toevoegen aan lijst");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_CLOSE", "Sluiten");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_CATEGORY", "Categorie");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_UNKNOWN", "Kies een categorie...");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_EXISTS", "staat al in de lijst");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_WHATIS", "Wat is deze cookie?");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_SKIPPED", "{n} cookies overgeslagen - geen categorie gekozen. Kies een categorie of kies Niet-geclassificeerde cookies.");

define("LAN_COOKIE_CONSENT_ADMIN_BLOCKEMBEDS", "Ingebedde inhoud (YouTube, Maps, etc.) blokkeren tot toestemming");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKEMBEDS_HELP", "Vervangt third-party iframes (YouTube-video's, Google Maps, etc.) door een neutrale placeholder-box totdat de bezoeker accepteert. Bezoekers die weigeren kunnen alsnog op een box klikken om slechts dat ene onderdeel te laden. De hierboven staande lijst met toegestane hosts geldt ook voor embeds.");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKIMAGES", "Externe afbeeldingen blokkeren");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKIMAGES_HELP", "Vervangt afbeeldingen van andere websites (ook 1px tracking-pixels) door een neutrale placeholder totdat de bezoeker instemt. Afbeeldingen tellen als Functionele inhoud. De whitelist voor toegestane hosts geldt ook hiervoor.");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_PRESET", "Kleuren voor geblokkeerde inhoud");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_PRESET_HELP", "Kleuren van de placeholder-kaders die worden getoond voor geblokkeerde embeds en externe afbeeldingen. Kies een contrastrijk preset, of stel je eigen hex-kleuren in.");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_BG", "Aangepakte achtergrondkleur (optioneel)");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_BG_HELP", "Hex-kleur van 6 cijfers, bijv. #212529. Laat leeg om het preset hierboven te gebruiken. Een aangepakte achtergrond krijgt ook een iets lichtere hoverkleur.");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_TEXT", "Aangepakte tekstkleur (optioneel)");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_TEXT_HELP", "Hex-kleur van 6 cijfers, bijv. #f8f9fa. Laat leeg om het preset te gebruiken. Zorg voor voldoende contrast met de achtergrond.");
