<?php

/**
 * @file
 * Language file for "cookie_consent" plugin.
 */

define("LAN_COOKIE_CONSENT_ADMIN_01", "Nastavení");

define("LAN_COOKIE_CONSENT_ADMIN_TAB_BANNER", "Lišta");
define("LAN_COOKIE_CONSENT_ADMIN_TAB_COOKIES", "Seznamy cookies");

// Tab: Banner
define("LAN_COOKIE_CONSENT_ADMIN_TITLE", "Nadpis");
define("LAN_COOKIE_CONSENT_ADMIN_TITLE_HELP", "Nadpis zobrazený v liště, např. „Záleží nám na vašem soukromí“.");

define("LAN_COOKIE_CONSENT_ADMIN_MESSAGE", "Text");
define("LAN_COOKIE_CONSENT_ADMIN_MESSAGE_HELP", "Text zobrazený v liště.");

define("LAN_COOKIE_CONSENT_ADMIN_ACCEPT", "Tlačítko přijetí");
define("LAN_COOKIE_CONSENT_ADMIN_ACCEPT_HELP", "Text na tlačítku přijetí, např. „Přijmout vše“.");

define("LAN_COOKIE_CONSENT_ADMIN_DECLINE", "Tlačítko odmítnutí");
define("LAN_COOKIE_CONSENT_ADMIN_DECLINE_HELP", "Text na tlačítku odmítnutí. Návštěvník může cookies, které nejsou nezbytné, vždy odmítnout.");

define("LAN_COOKIE_CONSENT_ADMIN_CUSTOMIZE", "Tlačítko přizpůsobení");
define("LAN_COOKIE_CONSENT_ADMIN_CUSTOMIZE_HELP", "Text na tlačítku, které otevře centrum nastavení se seznamy cookies.");

define("LAN_COOKIE_CONSENT_ADMIN_MODALTITLE", "Nadpis centra nastavení");
define("LAN_COOKIE_CONSENT_ADMIN_MODALTITLE_HELP", "Nadpis okna s nastavením, např. „Přizpůsobení souhlasu s cookies“.");

define("LAN_COOKIE_CONSENT_ADMIN_MODALMESSAGE", "Text centra nastavení");
define("LAN_COOKIE_CONSENT_ADMIN_MODALMESSAGE_HELP", "Úvodní text nad kategoriemi cookies v centru nastavení.");

define("LAN_COOKIE_CONSENT_ADMIN_SAVEPREFS", "Tlačítko uložení nastavení");
define("LAN_COOKIE_CONSENT_ADMIN_SAVEPREFS_HELP", "Text na tlačítku, kterým návštěvník uloží svůj výběr v centru nastavení.");

define("LAN_COOKIE_CONSENT_ADMIN_REVISIT", "Tlačítko nastavení cookies (popisek)");
define("LAN_COOKIE_CONSENT_ADMIN_REVISIT_HELP", "Popisek plovoucího tlačítka s cookie, kterým návštěvník kdykoli znovu otevře nastavení. Doporučeno pro soulad s GDPR.");

define("LAN_COOKIE_CONSENT_ADMIN_EXPIRY", "Platnost ve dnech");
define("LAN_COOKIE_CONSENT_ADMIN_EXPIRY_HELP", "Počet dní, po které se volba návštěvníka pamatuje. Potom se lišta zobrazí znovu.");

define("LAN_COOKIE_CONSENT_ADMIN_BLOCKSCRIPTS", "Blokovat skripty třetích stran před souhlasem");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKSCRIPTS_HELP", "Externí skripty (např. analytika, vložený obsah) počkají, dokud návštěvník neudělí souhlas. Skripty z vlastní domény a cookie přihlášení (podle GDPR nezbytná) se nikdy neblokují. Kód vložený přímo ve stránce se neblokuje.");

define("LAN_COOKIE_CONSENT_ADMIN_ALLOWEDHOSTS", "Povolené domény skriptů");
define("LAN_COOKIE_CONSENT_ADMIN_ALLOWEDHOSTS_HELP", "Domény oddělené čárkou, jejichž skripty se načtou vždy, i před souhlasem (např. cdn.example.com). Platí jen při zapnutém blokování skriptů třetích stran.");

// Front-end style selector.
define("LAN_COOKIE_CONSENT_ADMIN_CSSSTYLE", "Vzhled na webu");
define("LAN_COOKIE_CONSENT_ADMIN_CSSSTYLE_HELP", "Určuje styl lišty a centra nastavení na webu. „Vzhled pluginu“ je přibalený vzhled ve stylu CookieYes (výchozí, funguje všude). U Bootstrap 5.3 a Bootstrap 3 převezmou tlačítka styl Bootstrapu z vašeho tématu.");
define("LAN_COOKIE_CONSENT_ADMIN_CSSSTYLE_OWN", "Vzhled pluginu (výchozí)");

// Tab: Cookie Lists
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_NECESSARY", "Nezbytné cookies");
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_FUNCTIONAL", "Funkční cookies");
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_ANALYTICS", "Analytické cookies");
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_MARKETING", "Marketingové cookies");
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_UNCLASSIFIED", "Neklasifikované cookies");
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_UNCLASSIFIED_HELP", "Soukromý seznam úkolů, který návštěvníci nikdy neuvidí. Odložte sem cookies, které zatím neumíte zařadit, a později je převeďte do správné kategorie.");

define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_HELP", "Jedna cookie na řádek ve formátu: název | platnost | popis. Řádky začínající znakem # jsou komentáře. Seznam se zobrazí návštěvníkům v centru nastavení (tlačítko Přizpůsobit). Příklad: _ga | 1 rok | Google Analytics pomocí ní rozlišuje návštěvníky.");

define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_NECESSARY", "Nezbytné — popis kategorie");
define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_FUNCTIONAL", "Funkční — popis kategorie");
define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_ANALYTICS", "Analytické — popis kategorie");
define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_MARKETING", "Marketing — popis kategorie");

define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_HELP", "Krátké vysvětlení kategorie v centru nastavení. Pokud pole necháte prázdné, použije se přeložený výchozí popis z jazykového souboru.");

define("LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_NECESSARY", "Nezbytné cookies zajišťují základní funkce tohoto webu, například bezpečné přihlášení nebo úpravu nastavení souhlasu. Tyto cookies neukládají žádné osobní údaje.");
define("LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_FUNCTIONAL", "Funkční cookies pomáhají provádět některé funkce, například sdílení obsahu webu na sociálních sítích, sběr zpětné vazby a další funkce třetích stran.");
define("LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_ANALYTICS", "Analytické cookies pomáhají pochopit, jak návštěvníci web používají. Poskytují informace o počtu návštěvníků, míře okamžitého opuštění, zdroji návštěvnosti a podobně.");
define("LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_MARKETING", "Marketingové soubory cookie se používají ke sledování návštěvníků napříč weby. Jejich cílem je zobrazovat reklamy, které jsou pro jednotlivého uživatele relevantní a poutavé, např. Facebook Pixel, Google Ads nebo vložená videa z YouTube.");

// Cookie scan (Cookie Lists tab)
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_BUTTON", "Skenovat cookies");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_TITLE", "Kontrola cookies");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_INTRO", "V tomto prohlížeči nalezené cookies pro vaše stránky. Zaškrtněte cookies, které chcete přidat, a vyberte jejich kategorii - budou vloženy do příslušného seznamu cookie níže. Dokud nestisknete Uložit, nic se neuloží.");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_NONE", "V tomto prohlížeči nebyly nalezeny žádné cookies pro vaše stránky. Nejprve navštivte stránky svého webu (a kde je vyžadováno, udělte souhlas) a pak skenujte znova.");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_ADD", "Přidat do seznamu");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_CLOSE", "Zavřít");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_CATEGORY", "Kategorie");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_UNKNOWN", "Vyberte kategorii...");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_EXISTS", "již v seznamu");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_WHATIS", "Co je to za cookie?");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_SKIPPED", "{n} cookies přeskočeno - nebyla zvolena žádná kategorie. Vyberte kategorii nebo Neklasifikované cookies.");

define("LAN_COOKIE_CONSENT_ADMIN_BLOCKEMBEDS", "Blokovat vložený obsah (YouTube, Maps apod.) do udělení souhlasu");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKEMBEDS_HELP", "Nahrazuje iframe z cizích domén (videa z YouTube, Google Maps apod.) neutrálním náhradním boxem, dokud návštěvník neposkytne souhlas. Návštěvníci, kteří odmítnou, mohou na box kliknout a načíst tak jen tento konkrétní obsah. Stejný seznam povolených domén výše platí i pro vložený obsah.");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKIMAGES", "Blokovat externí obrázky");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKIMAGES_HELP", "Nahrazuje obrázky načítané z jiných webů (včetně 1px sledovacích pixelů) neutrálním náhradním boxem, dokud návštěvník neposkytne souhlas. Obrázky patří do funkčního obsahu. Platí i seznam povolených hostitelů.");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_PRESET", "Barvy blokovaného obsahu");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_PRESET_HELP", "Barvy náhradních rámečků zobrazovaných u blokovaného vloženého obsahu a externích obrázků. Vyberte vysoce kontrastní předvolbu nebo zadejte vlastní hex barvy.");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_BG", "Vlastní barva pozadí (volitelné)");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_BG_HELP", "Šesticiferná hex barva, např. #212529. Nechte prázdné pro použití předvolby výše. Vlastní pozadí také získá o trochu světlejší barvu při najetí myší.");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_TEXT", "Vlastní barva textu (volitelná)");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_TEXT_HELP", "Šesticiferná hex barva, např. #f8f9fa. Nechte prázdné pro použití předvolby. Zachovejte dostatečný kontrast s pozadím.");
