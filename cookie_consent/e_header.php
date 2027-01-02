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
			'marketing'  => self::parseCookieList(vartrue($prefs['cookiesMarketing'], '')),
		);

		// Privacy policy URL comes from e107 core's GDPR setting
		// (Admin UI -> Preferences -> GDPR Settings -> "URL to the Privacy Policy"),
		// so a single core setting drives both this plugin link and any other
		// core GDPR features. When empty, no link is rendered.
		// Decode first: e107 stores pref values entity-encoded, so a stored
		// "&amp;" would otherwise survive into the href. replaceConstants()
		// then expands e107 constants such as {e_BASE} (issue #2 - the core
		// signup page does the same with the same setting).
		$privacyLink = html_entity_decode(trim((string) e107::getPref('gdpr_privacypolicy', '')), ENT_QUOTES, 'UTF-8');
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

		// Placeholder box colours for blocked embeds/images: a preset combo
		// (all high-contrast dark box + light text), optionally overridden by
		// the admin's own hex pair. A custom background also gets a derived,
		// slightly lighter hover shade.
		$ccColorPresets = array(
			'slate'    => array('#565e64', '#f1f3f5', '#616971'), // the classic v2.4 look
			'charcoal' => array('#212529', '#f8f9fa', '#343a40'),
			'navy'     => array('#1d3557', '#f1faee', '#2a4a75'),
			'forest'   => array('#1b4332', '#d8f3dc', '#2d6a4f'),
			'wine'     => array('#6a040f', '#ffe5d9', '#9d021d'),
			'mono'     => array('#000000', '#ffffff', '#343a40'),
		);
		$ccPreset = (isset($prefs['blockColorPreset']) && isset($ccColorPresets[$prefs['blockColorPreset']]))
			? $prefs['blockColorPreset']
			: 'slate';
		$ccColors = $ccColorPresets[$ccPreset];
		if(isset($prefs['blockColorBg']) && preg_match('/^#[0-9a-fA-F]{6}$/', trim((string) $prefs['blockColorBg'])))
		{
			$ccColors[0] = strtolower(trim((string) $prefs['blockColorBg']));
		}
		if(isset($prefs['blockColorText']) && preg_match('/^#[0-9a-fA-F]{6}$/', trim((string) $prefs['blockColorText'])))
		{
			$ccColors[1] = strtolower(trim((string) $prefs['blockColorText']));
		}
		if($ccColors[0] !== $ccColorPresets[$ccPreset][0])
		{
			// Custom background: derive a slightly lighter hover shade.
			$ccColors[2] = self::lightenHex($ccColors[0], 0.12);
		}

		$settings = array(
			'title'              => self::prefText($prefs, 'title', LAN_COOKIE_CONSENT_FRONT_05),
			'message'            => self::prefText($prefs, 'message', LAN_COOKIE_CONSENT_FRONT_01),
			'accept'             => self::prefText($prefs, 'accept', LAN_COOKIE_CONSENT_FRONT_02),
			'decline'            => self::prefText($prefs, 'decline', LAN_COOKIE_CONSENT_FRONT_04),
			'customize'          => self::prefText($prefs, 'customize', LAN_COOKIE_CONSENT_FRONT_06),
			'closeLabel'         => self::prefText($prefs, 'closeLabel', LAN_COOKIE_CONSENT_FRONT_07),
			'revisitTitle'       => self::prefText($prefs, 'revisitTitle', LAN_COOKIE_CONSENT_FRONT_08),
			'modalTitle'         => self::prefText($prefs, 'modalTitle', LAN_COOKIE_CONSENT_FRONT_09),
			'modalMessage'       => self::prefText($prefs, 'modalMessage', LAN_COOKIE_CONSENT_FRONT_10),
			'savePreferences'    => self::prefText($prefs, 'savePreferences', LAN_COOKIE_CONSENT_FRONT_11),
			'alwaysActive'       => self::prefText($prefs, 'alwaysActive', LAN_COOKIE_CONSENT_FRONT_12),
			'emptyCookiesText'   => self::prefText($prefs, 'emptyCookiesText', LAN_COOKIE_CONSENT_FRONT_13),
			'categoryTitles'     => array(
				'necessary'  => self::prefText($prefs, 'catNecessaryTitle', LAN_COOKIE_CONSENT_FRONT_20),
				'functional' => self::prefText($prefs, 'catFunctionalTitle', LAN_COOKIE_CONSENT_FRONT_21),
				'analytics'  => self::prefText($prefs, 'catAnalyticsTitle', LAN_COOKIE_CONSENT_FRONT_22),
				'marketing'  => self::prefText($prefs, 'catMarketingTitle', LAN_COOKIE_CONSENT_FRONT_23),
			),
			// Category descriptions: fall back to the (translated) language
			// strings when the pref is empty, so they follow the site language.
			'categoryDescriptions' => array(
				'necessary'  => self::prefText($prefs, 'catNecessaryDesc', LAN_COOKIE_CONSENT_FRONT_30),
				'functional' => self::prefText($prefs, 'catFunctionalDesc', LAN_COOKIE_CONSENT_FRONT_31),
				'analytics'  => self::prefText($prefs, 'catAnalyticsDesc', LAN_COOKIE_CONSENT_FRONT_32),
				'marketing'  => self::prefText($prefs, 'catMarketingDesc', LAN_COOKIE_CONSENT_FRONT_34),
			),
			'cookies'            => $cookies,
			'privacyLink'        => $privacyLink !== '' ? $privacyLink : null,
			'privacyLinkLabel'   => LAN_COOKIE_CONSENT_FRONT_33,
			'style'              => $cssStyle,
			'theme'              => vartrue($prefs['theme'], 'light'),
			'expiryDays'         => (int) vartrue($prefs['expiryDays'], 180),
			'blockScripts'       => isset($prefs['blockScripts']) ? (int) $prefs['blockScripts'] : 0,
			'blockEmbeds'        => isset($prefs['blockEmbeds']) ? (int) $prefs['blockEmbeds'] : 1,
		'blockImages'        => isset($prefs['blockImages']) ? (int) $prefs['blockImages'] : 1,
			'blockBg'            => $ccColors[0],
			'blockText'          => $ccColors[1],
			'blockHover'         => $ccColors[2],
			'embedNote'          => LAN_COOKIE_CONSENT_FRONT_35,
			'embedPlaceholder'   => LAN_COOKIE_CONSENT_FRONT_36,
			'imageTooltip'       => LAN_COOKIE_CONSENT_FRONT_37,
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
	 * Resolve one text pref for the front end.
	 *
	 * - Empty pref: the translated default in the site language (LAN fallback),
	 *   so the banner follows every language switch.
	 * - A literal LAN constant name (left behind by v2.1 installs that stored
	 *   constant names as pref values): treated as empty, so the banner never
	 *   shows "LAN_COOKIE_CONSENT_..." to visitors before the admin migration
	 *   has run (issue #10).
	 * - Anything else: the admin's own text, HTML-decoded. e107 stores pref
	 *   values entity-encoded (e_parse::toDB()) and the JS renders them with
	 *   textContent, which would otherwise show literal &quot; / &#039;
	 *   (issue #8). The cookie lists were already decoded in parseCookieList().
	 *
	 * @param array  $prefs
	 * @param string $key
	 * @param string $default
	 * @return string
	 */
	protected static function prefText($prefs, $key, $default)
	{
		$value = isset($prefs[$key]) ? trim((string) $prefs[$key]) : '';

		if($value !== '' && preg_match('/^LAN_COOKIE_CONSENT_[A-Z0-9_]+$/', $value))
		{
			return $default;
		}

		return ($value === '') ? $default : html_entity_decode($value, ENT_QUOTES, 'UTF-8');
	}


	/**
	 * Lighten a hex colour towards white.
	 *
	 * @param string $hex Six-digit hex colour, e.g. #1d3557.
	 * @param float  $amt 0..1, how far towards white (0.12 = ~12%).
	 * @return string
	 */
	protected static function lightenHex($hex, $amt)
	{
		$m = array();
		if(!preg_match('/^#([0-9a-f]{6})$/i', (string) $hex, $m))
		{
			return $hex;
		}

		$n = hexdec($m[1]);
		$out = array();
		foreach(array(($n >> 16) & 255, ($n >> 8) & 255, $n & 255) as $c)
		{
			$out[] = (int) min(255, round($c + (255 - $c) * $amt));
		}

		return sprintf('#%02x%02x%02x', $out[0], $out[1], $out[2]);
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