<?php

/**
 * @file
 * Language file for "cookie_consent" plugin.
 */

define("LAN_COOKIE_CONSENT_ADMIN_01", "Nastavenia");

define("LAN_COOKIE_CONSENT_ADMIN_TAB_BANNER", "Lišta");
define("LAN_COOKIE_CONSENT_ADMIN_TAB_COOKIES", "Zoznamy cookies");

// Tab: Banner
define("LAN_COOKIE_CONSENT_ADMIN_TITLE", "Nadpis");
define("LAN_COOKIE_CONSENT_ADMIN_TITLE_HELP", "Nadpis zobrazený v lište, napr. „Záleží nám na vašom súkromí“.");

define("LAN_COOKIE_CONSENT_ADMIN_MESSAGE", "Text");
define("LAN_COOKIE_CONSENT_ADMIN_MESSAGE_HELP", "Text zobrazený v lište.");

define("LAN_COOKIE_CONSENT_ADMIN_ACCEPT", "Tlačidlo prijatia");
define("LAN_COOKIE_CONSENT_ADMIN_ACCEPT_HELP", "Text na tlačidle prijatia, napr. „Prijať všetko“.");

define("LAN_COOKIE_CONSENT_ADMIN_DECLINE", "Tlačidlo odmietnutia");
define("LAN_COOKIE_CONSENT_ADMIN_DECLINE_HELP", "Text na tlačidle odmietnutia. Návštevník môže cookies, ktoré nie sú nevyhnutné, vždy odmietnuť.");

define("LAN_COOKIE_CONSENT_ADMIN_CUSTOMIZE", "Tlačidlo prispôsobenia");
define("LAN_COOKIE_CONSENT_ADMIN_CUSTOMIZE_HELP", "Text na tlačidle, ktoré otvorí centrum nastavení so zoznamami cookies.");

define("LAN_COOKIE_CONSENT_ADMIN_MODALTITLE", "Nadpis centra nastavení");
define("LAN_COOKIE_CONSENT_ADMIN_MODALTITLE_HELP", "Nadpis okna s nastaveniami, napr. „Prispôsobenie súhlasu s cookies“.");

define("LAN_COOKIE_CONSENT_ADMIN_MODALMESSAGE", "Text centra nastavení");
define("LAN_COOKIE_CONSENT_ADMIN_MODALMESSAGE_HELP", "Úvodný text nad kategóriami cookies v centre nastavení.");

define("LAN_COOKIE_CONSENT_ADMIN_SAVEPREFS", "Tlačidlo uloženia nastavení");
define("LAN_COOKIE_CONSENT_ADMIN_SAVEPREFS_HELP", "Text na tlačidle, ktorým návštevník uloží svoj výber v centre nastavení.");

define("LAN_COOKIE_CONSENT_ADMIN_REVISIT", "Tlačidlo nastavení cookies (popis)");
define("LAN_COOKIE_CONSENT_ADMIN_REVISIT_HELP", "Popis plávajúceho tlačidla s cookie, ktorým návštevník kedykoľvek znovu otvorí nastavenia. Odporúčané pre súlad s GDPR.");

define("LAN_COOKIE_CONSENT_ADMIN_EXPIRY", "Platnosť v dňoch");
define("LAN_COOKIE_CONSENT_ADMIN_EXPIRY_HELP", "Počet dní, počas ktorých sa voľba návštevníka pamätá. Potom sa lišta zobrazí znova.");

define("LAN_COOKIE_CONSENT_ADMIN_BLOCKSCRIPTS", "Blokovať skripty tretích strán pred súhlasom");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKSCRIPTS_HELP", "Externé skripty (napr. analytika, vložený obsah) počkajú, kým návštevník neudelí súhlas. Skripty z vlastnej domény a cookie prihlásenia (podľa GDPR nevyhnutná) sa nikdy neblokujú. Kód vložený priamo v stránke sa neblokuje.");

define("LAN_COOKIE_CONSENT_ADMIN_ALLOWEDHOSTS", "Povolené domény skriptov");
define("LAN_COOKIE_CONSENT_ADMIN_ALLOWEDHOSTS_HELP", "Domény oddelené čiarkou, ktorých skripty sa načítajú vždy, aj pred súhlasom (napr. cdn.example.com). Platí len pri zapnutom blokovaní skriptov tretích strán.");

// Front-end style selector.
define("LAN_COOKIE_CONSENT_ADMIN_CSSSTYLE", "Vzhľad na webe");
define("LAN_COOKIE_CONSENT_ADMIN_CSSSTYLE_HELP", "Určuje štýl lišty a centra nastavení na webe. „Vzhľad pluginu“ je pribalený vzhľad v štýle CookieYes (predvolený, funguje všade). Pri Bootstrap 5.3 a Bootstrap 3 tlačidlá prevezmú štýl Bootstrapu z vašej témy.");
define("LAN_COOKIE_CONSENT_ADMIN_CSSSTYLE_OWN", "Vzhľad pluginu (predvolený)");

// Tab: Cookie Lists
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_NECESSARY", "Nevyhnutné cookies");
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_FUNCTIONAL", "Funkčné cookies");
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_ANALYTICS", "Analytické cookies");

define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_HELP", "Jedna cookie na riadok vo formáte: názov | platnosť | popis. Riadky začínajúce znakom # sú komentáre. Zoznam sa zobrazí návštevníkom v centre nastavení (tlačidlo Prispôsobiť). Príklad: _ga | 1 rok | Google Analytics ňou rozlišuje návštevníkov.");

define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_NECESSARY", "Nevyhnutné — popis kategórie");
define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_FUNCTIONAL", "Funkčné — popis kategórie");
define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_ANALYTICS", "Analytické — popis kategórie");

define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_HELP", "Krátke vysvetlenie kategórie v centre nastavení. Ak pole necháte prázdne, použije sa preložený predvolený popis z jazykového súboru.");

define("LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_NECESSARY", "Nevyhnutné cookies zabezpečujú základné funkcie tohto webu, napríklad bezpečné prihlásenie alebo úpravu nastavení súhlasu. Tieto cookies neukladajú žiadne osobné údaje.");
define("LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_FUNCTIONAL", "Funkčné cookies pomáhajú vykonávať niektoré funkcie, napríklad zdieľanie obsahu webu na sociálnych sieťach, zber spätnej väzby a ďalšie funkcie tretích strán.");
define("LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_ANALYTICS", "Analytické cookies pomáhajú pochopiť, ako návštevníci používajú web. Poskytujú informácie o počte návštevníkov, miere okamžitých odchodov, zdroji návštevnosti a podobne.");
