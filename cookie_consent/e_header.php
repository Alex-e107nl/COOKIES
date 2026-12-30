<?php

/**
 * @file
 * Class instantiation to prepare JavaScript configurations and include the
 * bundled (local) css/js files in the page header. No external libraries,
 * no CDN - everything ships with this plugin.
 */

if(!defined('e107_INIT'))
{
	exit;
}

// [PLUGINS]/cookie_consent/languages/[LANGUAGE]/[LANGUAGE]_front.php
e107::lan('cookie_consent', false, true);

/**
 * Class cookie_consent_e_header.
 */
class cookie_consent_e_header
{

	/**
	 * Constructor.
	 */
	function __construct()
	{
		if(USER_AREA)
		{
			self::include_components();
		}
	}


	/**
	 * Include bundled CSS and JS files (local only).
	 */
	function include_components()
	{
		$prefs = e107::getPlugConfig('cookie_consent')->getPref();

		// Cookie categories with their cookie lists, shown in the preference center.
		$cookies = array(
			'necessary'  => self::parseCookieList(vartrue($prefs['cookiesNecessary'], '')),
			'functional' => self::parseCookieList(vartrue($prefs['cookiesFunctional'], '')),
			'analytics'  => self::parseCookieList(vartrue($prefs['cookiesAnalytics'], '')),
		);

		// Privacy policy URL comes from e107 core's GDPR setting
		// (Admin UI -> Preferences -> GDPR Settings -> "URL to the Privacy Policy"),
		// so a single core setting drives both this plugin link and any other
		// core GDPR features. When empty, no link is rendered.
		$privacyLink = trim((string) e107::getPref('gdpr_privacypolicy', ''));
		$privacyLink = e107::getParser()->replaceConstants($privacyLink, 'full');

		// Front-end style: the bundled design (default), or native Bootstrap 5.3 /
		// Bootstrap 3 button styling for sites running those frameworks. The base
		// stylesheet always loads (layout); a variant file overrides the skin and
		// the JS adds real Bootstrap classes so the theme can style buttons too.
		$cssStyle = strtolower(trim((string) vartrue($prefs['cssStyle'], 'own')));

		if(!in_array($cssStyle, array('own', 'bootstrap5', 'bootstrap3'), true))
		{
			$cssStyle = 'own';
		}

		$settings = array(
			'title'              => deftrue($prefs['title'], LAN_COOKIE_CONSENT_FRONT_05),
			'message'            => deftrue($prefs['message'], LAN_COOKIE_CONSENT_FRONT_01),
			'accept'             => deftrue($prefs['accept'], LAN_COOKIE_CONSENT_FRONT_02),
			'decline'            => deftrue($prefs['decline'], LAN_COOKIE_CONSENT_FRONT_04),
			'customize'          => deftrue($prefs['customize'], LAN_COOKIE_CONSENT_FRONT_06),
			'closeLabel'         => deftrue($prefs['closeLabel'], LAN_COOKIE_CONSENT_FRONT_07),
			'revisitTitle'       => deftrue($prefs['revisitTitle'], LAN_COOKIE_CONSENT_FRONT_08),
			'modalTitle'         => deftrue($prefs['modalTitle'], LAN_COOKIE_CONSENT_FRONT_09),
			'modalMessage'       => deftrue($prefs['modalMessage'], LAN_COOKIE_CONSENT_FRONT_10),
			'savePreferences'    => deftrue($prefs['savePreferences'], LAN_COOKIE_CONSENT_FRONT_11),
			'alwaysActive'       => deftrue($prefs['alwaysActive'], LAN_COOKIE_CONSENT_FRONT_12),
			'emptyCookiesText'   => deftrue($prefs['emptyCookiesText'], LAN_COOKIE_CONSENT_FRONT_13),
			'categoryTitles'     => array(
				'necessary'  => deftrue($prefs['catNecessaryTitle'], LAN_COOKIE_CONSENT_FRONT_20),
				'functional' => deftrue($prefs['catFunctionalTitle'], LAN_COOKIE_CONSENT_FRONT_21),
				'analytics'  => deftrue($prefs['catAnalyticsTitle'], LAN_COOKIE_CONSENT_FRONT_22),
			),
			// Category descriptions: fall back to the (translated) language
			// strings when the pref is empty, so they follow the site language.
			'categoryDescriptions' => array(
				'necessary'  => deftrue($prefs['catNecessaryDesc'], LAN_COOKIE_CONSENT_FRONT_30),
				'functional' => deftrue($prefs['catFunctionalDesc'], LAN_COOKIE_CONSENT_FRONT_31),
				'analytics'  => deftrue($prefs['catAnalyticsDesc'], LAN_COOKIE_CONSENT_FRONT_32),
			),
			'cookies'            => $cookies,
			'privacyLink'        => $privacyLink !== '' ? $privacyLink : null,
			'privacyLinkLabel'   => LAN_COOKIE_CONSENT_FRONT_33,
			'style'              => $cssStyle,
			'theme'              => vartrue($prefs['theme'], 'light'),
			'expiryDays'         => (int) vartrue($prefs['expiryDays'], 180),
			'blockScripts'       => (int) vartrue($prefs['blockScripts'], 0),
			'allowedHosts'       => vartrue($prefs['allowedHosts'], ''),
		);

		e107::css('cookie_consent', 'css/cookie_consent.css');

		if($cssStyle === 'bootstrap5')
		{
			e107::css('cookie_consent', 'css/cookie_consent_bs5.css');
		}
		elseif($cssStyle === 'bootstrap3')
		{
			e107::css('cookie_consent', 'css/cookie_consent_bs3.css');
		}

		e107::js('settings', array('cookie_consent' => $settings));
		e107::js('cookie_consent', 'js/cookie_consent.js');
	}


	/**
	 * Parse a cookie list pref into an array of cookie arrays.
	 *
	 * Format (one cookie per line): name | duration | description
	 * Lines starting with # and empty lines are ignored.
	 *
	 * @param string $raw
	 * @return array
	 */
	protected static function parseCookieList($raw)
	{
		$cookies = array();

		foreach(explode("\n", str_replace("\r", '', (string) $raw)) as $line)
		{
			$line = trim($line);

			if($line === '' || $line[0] === '#')
			{
				continue;
			}

			$parts = array_map('trim', explode('|', $line));
			$name = array_shift($parts);

			if($name === '')
			{
				continue;
			}

			$cookies[] = array(
				'name'        => $name,
				// Decode HTML entities: e107 escapes pref values on storage/render,
				// which would otherwise show literal "&#039;" etc. in the banner.
				'duration'    => html_entity_decode(vartrue($parts[0], ''), ENT_QUOTES, 'UTF-8'),
				'description' => html_entity_decode(vartrue($parts[1], ''), ENT_QUOTES, 'UTF-8'),
			);
		}

		return $cookies;
	}

}


// Class instantiation.
new cookie_consent_e_header;