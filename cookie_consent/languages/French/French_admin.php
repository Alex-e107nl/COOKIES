<?php

/**
 * @file
 * Language file for "cookie_consent" plugin.
 */

define("LAN_COOKIE_CONSENT_ADMIN_01", "Paramètres");

define("LAN_COOKIE_CONSENT_ADMIN_TAB_BANNER", "Bannière");
define("LAN_COOKIE_CONSENT_ADMIN_TAB_COOKIES", "Listes de cookies");

// Tab: Banner
define("LAN_COOKIE_CONSENT_ADMIN_TITLE", "Titre");
define("LAN_COOKIE_CONSENT_ADMIN_TITLE_HELP", "Le titre affiché dans la bannière, ex. « Nous respectons votre vie privée ».");

define("LAN_COOKIE_CONSENT_ADMIN_MESSAGE", "Message");
define("LAN_COOKIE_CONSENT_ADMIN_MESSAGE_HELP", "Le message affiché par la bannière.");

define("LAN_COOKIE_CONSENT_ADMIN_ACCEPT", "Bouton Accepter");
define("LAN_COOKIE_CONSENT_ADMIN_ACCEPT_HELP", "Le texte du bouton d'acceptation, ex. « Tout accepter ».");

define("LAN_COOKIE_CONSENT_ADMIN_DECLINE", "Bouton Refuser");
define("LAN_COOKIE_CONSENT_ADMIN_DECLINE_HELP", "Le texte du bouton de refus. Les visiteurs peuvent toujours refuser les cookies non essentiels.");

define("LAN_COOKIE_CONSENT_ADMIN_CUSTOMIZE", "Bouton Personnaliser");
define("LAN_COOKIE_CONSENT_ADMIN_CUSTOMIZE_HELP", "Le texte du bouton qui ouvre le centre de préférences avec les listes de cookies.");

define("LAN_COOKIE_CONSENT_ADMIN_MODALTITLE", "Titre du centre de préférences");
define("LAN_COOKIE_CONSENT_ADMIN_MODALTITLE_HELP", "Le titre de la fenêtre de personnalisation, ex. « Personnaliser les préférences de consentement ».");

define("LAN_COOKIE_CONSENT_ADMIN_MODALMESSAGE", "Message du centre de préférences");
define("LAN_COOKIE_CONSENT_ADMIN_MODALMESSAGE_HELP", "Le texte d'introduction affiché au-dessus des catégories de cookies dans le centre de préférences.");

define("LAN_COOKIE_CONSENT_ADMIN_SAVEPREFS", "Bouton Enregistrer les préférences");
define("LAN_COOKIE_CONSENT_ADMIN_SAVEPREFS_HELP", "Le texte du bouton « enregistrer mes choix » dans le centre de préférences.");

define("LAN_COOKIE_CONSENT_ADMIN_REVISIT", "Bouton Paramètres des cookies (infobulle)");
define("LAN_COOKIE_CONSENT_ADMIN_REVISIT_HELP", "Infobulle du bouton flottant qui permet aux visiteurs de rouvrir les préférences à tout moment. Recommandé pour la conformité RGPD.");

define("LAN_COOKIE_CONSENT_ADMIN_EXPIRY", "Jours de validité");
define("LAN_COOKIE_CONSENT_ADMIN_EXPIRY_HELP", "Le nombre de jours pendant lesquels le choix de consentement du visiteur est mémorisé avant de lui être redemandé.");

define("LAN_COOKIE_CONSENT_ADMIN_BLOCKSCRIPTS", "Bloquer les scripts tiers avant le consentement");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKSCRIPTS_HELP", "Blocage au mieux : les scripts d'origines externes (analytics, embeds, etc.) sont différés jusqu'au consentement du visiteur. Les scripts e107 de la même origine et le cookie de session de connexion (strictement nécessaire au sens du RGPD) ne sont jamais bloqués. Les scripts inline ne peuvent pas être bloqués par une solution côté navigateur.");

define("LAN_COOKIE_CONSENT_ADMIN_ALLOWEDHOSTS", "Hôtes de scripts autorisés");
define("LAN_COOKIE_CONSENT_ADMIN_ALLOWEDHOSTS_HELP", "Liste de domaines séparés par des virgules dont les scripts doivent toujours être chargés, même avant le consentement (ex. cdn.example.com). Pertinent uniquement si le blocage des scripts tiers est activé.");

// Front-end style selector.
define("LAN_COOKIE_CONSENT_ADMIN_CSSSTYLE", "Style d'affichage");
define("LAN_COOKIE_CONSENT_ADMIN_CSSSTYLE_HELP", "Choisissez le style CSS de la bannière et du centre de préférences sur votre site. « Design du plugin » est l'apparence CookieYes intégrée (par défaut, fonctionne partout). Bootstrap 5.3 / Bootstrap 3 font suivre aux boutons le style Bootstrap natif de votre thème.");
define("LAN_COOKIE_CONSENT_ADMIN_CSSSTYLE_OWN", "Design du plugin (par défaut)");

// Tab: Cookie Lists
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_NECESSARY", "Cookies nécessaires");
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_FUNCTIONAL", "Cookies fonctionnels");
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_ANALYTICS", "Cookies analytiques");
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_MARKETING", "Cookies marketing");
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_UNCLASSIFIED", "Cookies non classés");
define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_UNCLASSIFIED_HELP", "Une liste privée jamais montrée aux visiteurs. Rangez-y les cookies que vous ne pouvez pas encore classer, puis placez-les dans la bonne catégorie plus tard.");

define("LAN_COOKIE_CONSENT_ADMIN_COOKIES_HELP", "Un cookie par ligne, format : nom | durée | description. Les lignes commençant par # sont des commentaires. Elles sont affichées aux visiteurs dans le centre de préférences (bouton Personnaliser). Exemple : _ga | 1 an | Utilisé par Google Analytics pour distinguer les utilisateurs.");

define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_NECESSARY", "Nécessaire — description de la catégorie");
define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_FUNCTIONAL", "Fonctionnel — description de la catégorie");
define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_ANALYTICS", "Analytique — description de la catégorie");
define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_MARKETING", "Marketing — description de la catégorie");

define("LAN_COOKIE_CONSENT_ADMIN_CATDESC_HELP", "Brève explication de cette catégorie de cookies affichée dans le centre de préférences. Laissez vide pour utiliser la description par défaut traduite du fichier de langue.");

define("LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_NECESSARY", "Les cookies nécessaires sont indispensables au fonctionnement des fonctionnalités de base de ce site, telles que la connexion sécurisée ou la gestion de vos préférences de consentement. Ces cookies ne stockent aucune donnée personnellement identifiable.");
define("LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_FUNCTIONAL", "Les cookies fonctionnels permettent d'effectuer certaines fonctions, comme le partage du contenu du site sur les réseaux sociaux, la collecte de commentaires et d'autres fonctionnalités tierces.");
define("LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_ANALYTICS", "Les cookies analytiques sont utilisés pour comprendre la façon dont les visiteurs interagissent avec le site. Ils aident à fournir des informations sur des indicateurs tels que le nombre de visiteurs, le taux de rebond, la source du trafic, etc.");
define("LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_MARKETING", "Les cookies marketing sont utilisés pour suivre les visiteurs d'un site à l'autre. L'objectif est d'afficher des publicités pertinentes et attrayantes pour l'utilisateur, par exemple Facebook Pixel, Google Ads ou des vidéos YouTube intégrées.");

// Cookie scan (Cookie Lists tab)
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_BUTTON", "Analyser les cookies");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_TITLE", "Analyse de cookies");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_INTRO", "Cookies trouvés dans ce navigateur pour votre site. Cochez les cookies à ajouter et choisissez leur catégorie - ils seront insérés dans la liste de cookies correspondante ci-dessous. Rien n'est enregistré tant que vous n'appuyez pas sur Enregistrer.");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_NONE", "Aucun cookie trouvé pour votre site dans ce navigateur. Visitez d'abord les pages de votre site (et donnez votre consentement lorsqu'il est demandé), puis relancez l'analyse.");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_ADD", "Ajouter à la liste");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_CLOSE", "Fermer");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_CATEGORY", "Catégorie");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_UNKNOWN", "Choisir une catégorie...");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_EXISTS", "déjà dans la liste");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_WHATIS", "Qu’est-ce que ce cookie ?");
define("LAN_COOKIE_CONSENT_ADMIN_SCAN_SKIPPED", "{n} cookies ignorés - aucune catégorie choisie. Choisissez une catégorie ou Cookies non classés.");

define("LAN_COOKIE_CONSENT_ADMIN_BLOCKEMBEDS", "Bloquer les contenus intégrés (YouTube, Maps, etc.) avant le consentement");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKEMBEDS_HELP", "Remplace les iframes tiers (vidéos YouTube, Google Maps, etc.) par un encadré neutre jusqu'à ce que le visiteur accepte. Les visiteurs qui refusent peuvent quand même cliquer sur un encadré pour ne charger que ce contenu. La liste d'hôtes autorisés ci-dessus s'applique également aux intégrations.");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKIMAGES", "Bloquer les images externes");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKIMAGES_HELP", "Remplace les images chargées depuis d'autres sites web (y compris les pixels de suivi 1px) par un encadré neutre jusqu'à ce que le visiteur accepte. Les images relèvent du contenu Fonctionnel. La liste d'hôtes autorisés s'y applique.");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_PRESET", "Couleurs du contenu bloqué");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_PRESET_HELP", "Couleurs des encadrés d’attente affichés pour les contenus intégrés et les images externes bloqués. Choisissez un préréglage contrasté ou définissez vos propres couleurs hexadécimales.");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_BG", "Couleur de fond personnalisée (facultatif)");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_BG_HELP", "Couleur hexadécimale à 6 chiffres, ex. #212529. Laissez vide pour utiliser le préréglage ci-dessus. Un fond personnalisé reçoit aussi une nuance de survol légèrement plus claire.");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_TEXT", "Couleur de texte personnalisée (facultatif)");
define("LAN_COOKIE_CONSENT_ADMIN_BLOCKCOLOR_TEXT_HELP", "Couleur hexadécimale à 6 chiffres, ex. #f8f9fa. Laissez vide pour utiliser le préréglage. Veillez à conserver un contraste suffisant avec le fond.");
