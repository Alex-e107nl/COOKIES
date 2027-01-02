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
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_MARKETING", "Marketingové cookies");
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_UNCLASSIFIED", "Nezaradené cookies");
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_UNCLASSIFIED_HELP", "Súkromný zoznam úloh, ktorý návštevníci nikdy neuvidia. Odložte sem cookies, ktoré zatiaľ neviete zaradiť, a neskôr ich presuňte do správnej kategórie.");

define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_HELP", "Jedna cookie na riadok vo formáte: názov | platnosť | popis. Riadky začínajúce znakom # sú komentáre. Zoznam sa zobrazí návštevníkom v centre nastavení (tlačidlo Prispôsobiť). Príklad: _ga | 1 rok | Google Analytics ju používa na rozlíšenie návštevníkov.");

define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_NECESSARY", "Nevyhnutné — popis kategórie");
define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_FUNCTIONAL", "Funkčné — popis kategórie");
define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_ANALYTICS", "Analytické — popis kategórie");
define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_MARKETING", "Marketing — popis kategórie");

define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_HELP", "Krátke vysvetlenie kategórie v centre nastavení. Ak pole necháte prázdne, použije sa preložený predvolený popis z jazykového súboru.");

define("LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_NECESSARY", "Nevyhnutné cookies zabezpečujú základné funkcie tohto webu, napríklad bezpečné prihlásenie alebo úpravu nastavení súhlasu. Tieto cookies neukladajú žiadne osobné údaje.");
define("LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_FUNCTIONAL", "Funkčné cookies pomáhajú vykonávať niektoré funkcie, napríklad zdieľanie obsahu webu na sociálnych sieťach, zber spätnej väzby a ďalšie funkcie tretích strán.");
define("LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_ANALYTICS", "Analytické cookies pomáhajú pochopiť, ako návštevníci používajú web. Poskytujú informácie o počte návštevníkov, miere okamžitých odchodov, zdroji návštevnosti a podobne.");
define("LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_MARKETING", "Marketingové cookies sa používajú na sledovanie návštevníkov naprieč webmi. Ich cieľom je zobrazovať reklamy, ktoré sú pre jednotlivého používateľa relevantné a pútavé, napr. Facebook Pixel, Google Ads alebo vložené videá z YouTube.");

// Cookie scan (Cookie Lists tab)
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_BUTTON", "Skontrolovať cookies");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_TITLE", "Kontrola cookies");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_INTRO", "V tomto prehliadači nájdené cookies pre vaše stránky. Zaškrtnite cookies, ktoré chcete pridať, a vyberte ich kategóriu - budú vložené do príslušného zoznamu cookie nižšie. Kým nestlačíte Uložiť, nič sa neuloží.");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_NONE", "V tomto prehliadači sa nenašli žiadne cookies pre vaše stránky. Najprv navštívte stránky svojho webu (a kde je to vyžadované, udeľte súhlas) a potom skontrolujte znova.");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_ADD", "Pridať do zoznamu");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_CLOSE", "Zavrieť");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_CATEGORY", "Kategória");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_UNKNOWN", "Vyberte kategóriu...");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_EXISTS", "už v zozname");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_WHATIS", "Čo je to za cookie?");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_SKIPPED", "{n} cookies preskočených - nebola zvolená žiadna kategória. Vyberte kategóriu alebo Nezaradené cookies.");

define("LAN_COOKIE_CONSENT_ADMIN_BLOCKEMBEDS", "Blokovať vložený obsah (YouTube, Maps a pod.) do udelenia súhlasu");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKEMBEDS_HELP", "Nahrádza iframe z cudzích domén (videá z YouTube, Google Maps a pod.) neutrálnym náhradným boxom, kým návštevník neposkytne súhlas. Návštevníci, ktorí odmietnu, môžu na box kliknuť a načítať tak len tento konkrétny obsah. Rovnaký zoznam povolených domén vyššie platí aj pre vložený obsah.");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKIMAGES", "Blokovať externé obrázky");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKIMAGES_HELP", "Nahrádza obrázky načítané z iných webov (vrátane 1px sledovacích pixelov) neutrálnym náhradným boxom, kým návštevník neposkytne súhlas. Obrázky patria do funkčného obsahu. Platí aj zoznam povolených hostiteľov.");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_PRESET", "Farby blokovaného obsahu");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_PRESET_HELP", "Farby náhradných rámečkov zobrazovaných pri blokovanom vloženom obsahu a externých obrázkoch. Vyberte vysoko kontrastnú predvoľbu alebo zadajte vlastné hex farby.");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_BG", "Vlastná farba pozadia (voliteľná)");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_BG_HELP", "Šesťciferná hex farba, např. #212529. Nechajte prázdne na použitie predvoľby vyššie. Vlastné pozadie tiež získa o trochu svetlejšiu farbu pri prejetí myšou.");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_TEXT", "Vlastná farba textu (voliteľná)");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_TEXT_HELP", "Šesťciferná hex farba, např. #f8f9fa. Nechajte prázdne na použitie predvoľby. Zachovajte dostatočný kontrast s pozadím.");
