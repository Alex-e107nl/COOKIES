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

define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_HELP", "Eén cookie per regel, opmaak: naam | looptijd | beschrijving. Regels die met # beginnen zijn commentaar. Deze worden aan bezoekers getoond in het voorkeurenencentrum (knop Aanpassen). Voorbeeld: _ga | 1 jaar | Gebruikt door Google Analytics om bezoekers te onderscheiden.");

define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_NECESSARY", "Noodzakelijk — categoriebeschrijving");
define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_FUNCTIONAL", "Functioneel — categoriebeschrijving");
define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_ANALYTICS", "Analytisch — categoriebeschrijving");

define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_HELP", "Korte uitleg over deze cookiecategorie, getoond in het voorkeurenencentrum. Laat leeg om de vertaalde standaardbeschrijving uit het taalbestand te gebruiken.");

define("LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_NECESSARY", "Noodzakelijke cookies zijn vereist om de basisfuncties van deze site mogelijk te maken, zoals het veilig inloggen of het aanpassen van je cookiekeuzes. Deze cookies slaan geen persoonlijk identificeerbare gegevens op.");
define("LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_FUNCTIONAL", "Functionele cookies helpen bepaalde functies uit te voeren, zoals het delen van inhoud van de website op socialmediaplatforms, het verzamelen van feedback en andere functies van derden.");
define("LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_ANALYTICS", "Analytische cookies worden gebruikt om te begrijpen hoe bezoekers met de website omgaan. Deze cookies helpen informatie te verschaffen over statistieken zoals het aantal bezoekers, het percentage afhaakbeurten en de verkeersbron.");