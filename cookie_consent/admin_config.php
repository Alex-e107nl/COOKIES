<?php

/**
 * @file
 * Class installations to handle configuration forms on Admin UI.
 */

require_once('../../class2.php');

if(!e107::isInstalled('cookie_consent') || !getperms("P"))
{
	e107::redirect(e_BASE . 'index.php');
}

// [PLUGINS]/cookie_consent/languages/[LANGUAGE]/[LANGUAGE]_admin.php
e107::lan('cookie_consent', true, true);

// Front-end strings are needed too (for seeding default pref values below).
e107::lan('cookie_consent', false, true);


/**
 * Class cookie_consent_admin.
 */
class cookie_consent_admin extends e_admin_dispatcher
{

	/**
	 * Required (set by child class).
	 *
	 * @var array
	 */
	protected $modes = array(
		'main' => array(
			'controller' => 'cookie_consent_admin_ui',
			'path'       => null,
		),
	);

	/**
	 * Optional (set by child class).
	 *
	 * @var array
	 */
	protected $adminMenu = array(
		'main/prefs' => array(
			'caption' => LAN_COOKIE_CONSENT_ADMIN_01,
			'perm'    => 'P',
		),
	);

	/**
	 * Optional (set by child class).
	 *
	 * @var string
	 */
	protected $menuTitle = LAN_PLUGIN_COOKIE_CONSENT_NAME;

}


/**
 * Class cookie_consent_admin_ui.
 */
class cookie_consent_admin_ui extends e_admin_ui
{

	/**
	 * Plugin name.
	 *
	 * @var string
	 */
	protected $pluginTitle = LAN_PLUGIN_COOKIE_CONSENT_NAME;

	/**
	 * Plugin name.
	 *
	 * @var string
	 */
	protected $pluginName = "cookie_consent";

	/**
	 * Edit form tabs.
	 *
	 * @var array
	 */
	protected $preftabs = array(
		LAN_COOKIE_CONSENT_ADMIN_TAB_BANNER,
		LAN_COOKIE_CONSENT_ADMIN_TAB_COOKIES,
	);

	/**
	 * Plugin Preference description array.
	 *
	 * @var array
	 */
	protected $prefs = array(
		// Tab 0 — Banner
		'title'          => array(
			'title' => LAN_COOKIE_CONSENT_ADMIN_TITLE,
			'help'  => LAN_COOKIE_CONSENT_ADMIN_TITLE_HELP,
			// Placeholder only - shown greyed-out when the field is empty, never saved.
			'writeParms' => array('placeholder' => LAN_COOKIE_CONSENT_FRONT_05),
			'type'  => 'text',
			'data'  => 'str',
			'tab'   => 0,
		),
		'message'        => array(
			'title' => LAN_COOKIE_CONSENT_ADMIN_MESSAGE,
			'help'  => LAN_COOKIE_CONSENT_ADMIN_MESSAGE_HELP,
			'writeParms' => array('placeholder' => LAN_COOKIE_CONSENT_FRONT_01),
			'type'  => 'text',
			'data'  => 'str',
			'tab'   => 0,
		),
		'accept'         => array(
			'title' => LAN_COOKIE_CONSENT_ADMIN_ACCEPT,
			'help'  => LAN_COOKIE_CONSENT_ADMIN_ACCEPT_HELP,
			'writeParms' => array('placeholder' => LAN_COOKIE_CONSENT_FRONT_02),
			'type'  => 'text',
			'data'  => 'str',
			'tab'   => 0,
		),
		'decline'        => array(
			'title' => LAN_COOKIE_CONSENT_ADMIN_DECLINE,
			'help'  => LAN_COOKIE_CONSENT_ADMIN_DECLINE_HELP,
			'writeParms' => array('placeholder' => LAN_COOKIE_CONSENT_FRONT_04),
			'type'  => 'text',
			'data'  => 'str',
			'tab'   => 0,
		),
		'customize'      => array(
			'title' => LAN_COOKIE_CONSENT_ADMIN_CUSTOMIZE,
			'help'  => LAN_COOKIE_CONSENT_ADMIN_CUSTOMIZE_HELP,
			'writeParms' => array('placeholder' => LAN_COOKIE_CONSENT_FRONT_06),
			'type'  => 'text',
			'data'  => 'str',
			'tab'   => 0,
		),
		'modalTitle'     => array(
			'title' => LAN_COOKIE_CONSENT_ADMIN_MODALTITLE,
			'help'  => LAN_COOKIE_CONSENT_ADMIN_MODALTITLE_HELP,
			'writeParms' => array('placeholder' => LAN_COOKIE_CONSENT_FRONT_09),
			'type'  => 'text',
			'data'  => 'str',
			'tab'   => 0,
		),
		'modalMessage'   => array(
			'title' => LAN_COOKIE_CONSENT_ADMIN_MODALMESSAGE,
			'help'  => LAN_COOKIE_CONSENT_ADMIN_MODALMESSAGE_HELP,
			'writeParms' => array('placeholder' => LAN_COOKIE_CONSENT_FRONT_10),
			'type'  => 'text',
			'data'  => 'str',
			'tab'   => 0,
		),
		'savePreferences' => array(
			'title' => LAN_COOKIE_CONSENT_ADMIN_SAVEPREFS,
			'help'  => LAN_COOKIE_CONSENT_ADMIN_SAVEPREFS_HELP,
			'writeParms' => array('placeholder' => LAN_COOKIE_CONSENT_FRONT_11),
			'type'  => 'text',
			'data'  => 'str',
			'tab'   => 0,
		),
		'revisitTitle'   => array(
			'title' => LAN_COOKIE_CONSENT_ADMIN_REVISIT,
			'help'  => LAN_COOKIE_CONSENT_ADMIN_REVISIT_HELP,
			'writeParms' => array('placeholder' => LAN_COOKIE_CONSENT_FRONT_08),
			'type'  => 'text',
			'data'  => 'str',
			'tab'   => 0,
		),
		'expiryDays'     => array(
			'title' => LAN_COOKIE_CONSENT_ADMIN_EXPIRY,
			'help'  => LAN_COOKIE_CONSENT_ADMIN_EXPIRY_HELP,
			'type'  => 'number',
			'data'  => 'int',
			'tab'   => 0,
		),
		'blockScripts'   => array(
			'title'      => LAN_COOKIE_CONSENT_ADMIN_BLOCKSCRIPTS,
			'help'       => LAN_COOKIE_CONSENT_ADMIN_BLOCKSCRIPTS_HELP,
			'type'       => 'boolean',
			'writeParms' => 'label=yesno',
			'data'       => 'int',
			'tab'        => 0,
		),
		'allowedHosts'   => array(
			'title' => LAN_COOKIE_CONSENT_ADMIN_ALLOWEDHOSTS,
			'help'  => LAN_COOKIE_CONSENT_ADMIN_ALLOWEDHOSTS_HELP,
			'type'  => 'text',
			'data'  => 'str',
			'tab'   => 0,
		),
		'cssStyle'       => array(
			'title'      => LAN_COOKIE_CONSENT_ADMIN_CSSSTYLE,
			'help'       => LAN_COOKIE_CONSENT_ADMIN_CSSSTYLE_HELP,
			'type'       => 'dropdown',
			'writeParms' => array(
				'optArray' => array(
					'own'        => LAN_COOKIE_CONSENT_ADMIN_CSSSTYLE_OWN,
					'bootstrap5' => 'Bootstrap 5.3',
					'bootstrap3' => 'Bootstrap 3',
				),
			),
			'data'       => 'str',
			'tab'        => 0,
		),

		// Tab 1 — Cookie lists (viewable in the preference center)
		'cookiesNecessary'  => array(
			'title' => LAN_COOKIE_CONSENT_ADMIN_COOKIES_NECESSARY,
			'help'  => LAN_COOKIE_CONSENT_ADMIN_COOKIES_HELP,
			'type'  => 'textarea',
			'data'  => 'str',
			'tab'   => 1,
		),
		'catNecessaryDesc'  => array(
			'title' => LAN_COOKIE_CONSENT_ADMIN_CATDESC_NECESSARY,
			'help'  => LAN_COOKIE_CONSENT_ADMIN_CATDESC_HELP,
			'writeParms' => array('placeholder' => LAN_COOKIE_CONSENT_FRONT_30),
			'type'  => 'text',
			'data'  => 'str',
			'tab'   => 1,
		),
		'cookiesFunctional' => array(
			'title' => LAN_COOKIE_CONSENT_ADMIN_COOKIES_FUNCTIONAL,
			'help'  => LAN_COOKIE_CONSENT_ADMIN_COOKIES_HELP,
			'type'  => 'textarea',
			'data'  => 'str',
			'tab'   => 1,
		),
		'catFunctionalDesc' => array(
			'title' => LAN_COOKIE_CONSENT_ADMIN_CATDESC_FUNCTIONAL,
			'help'  => LAN_COOKIE_CONSENT_ADMIN_CATDESC_HELP,
			'writeParms' => array('placeholder' => LAN_COOKIE_CONSENT_FRONT_31),
			'type'  => 'text',
			'data'  => 'str',
			'tab'   => 1,
		),
		'cookiesAnalytics'  => array(
			'title' => LAN_COOKIE_CONSENT_ADMIN_COOKIES_ANALYTICS,
			'help'  => LAN_COOKIE_CONSENT_ADMIN_COOKIES_HELP,
			'type'  => 'textarea',
			'data'  => 'str',
			'tab'   => 1,
		),
		'catAnalyticsDesc'  => array(
			'title' => LAN_COOKIE_CONSENT_ADMIN_CATDESC_ANALYTICS,
			'help'  => LAN_COOKIE_CONSENT_ADMIN_CATDESC_HELP,
			'writeParms' => array('placeholder' => LAN_COOKIE_CONSENT_FRONT_32),
			'type'  => 'text',
			'data'  => 'str',
			'tab'   => 1,
		),
	);

	/**
	 * User defined init. Migrates preferences from v1.x/v2.0 installs and
	 * seeds sensible default cookie lists on first run.
	 */
	public function init()
	{
		$config = e107::getPlugConfig('cookie_consent');
		$prefs = $config->getPref();

		// Tracks whether this run modified anything, so the seeded/migrated
		// values can be persisted immediately at the end of init(). Without
		// that, set()/remove() only live in memory for the duration of one
		// request and every page load starts from scratch.
		$changed = false;

		// Text prefs must NEVER hold resolved language text: an empty pref
		// means "use the default in the site language" - e_header.php falls
		// back to the LAN strings, so the banner follows every language
		// switch. Text an admin typed themselves is kept and shown as typed.
		// Seeding resolved text (as older versions did) pins the banner to
		// one language, so that behaviour is migrated away below.
		//
		// Values removed here (on the next admin visit after an upgrade):
		//  - literal LAN constant names from the old plugin.xml install
		//    defaults, and
		//  - exact matches of a default text in one of our languages. e107
		//    stores pref values HTML-encoded (e_parse::toDB()), so both
		//    sides are html_entity_decode()d before comparing. Admin-written
		//    custom text never matches and is never touched.
		$knownTexts = array();
		foreach(array('English', 'Dutch', 'French', 'Czech', 'Slovak') as $lang)
		{
			$lanFile = __DIR__ . '/languages/' . $lang . '/' . $lang . '_front.php';
			if(is_file($lanFile))
			{
				$lanSrc = (string) file_get_contents($lanFile);
				// Captures the define() string incl. backslash escapes (FRONT_01
				// contains \" sequences), then unescapes them.
				if(preg_match_all('/define\(\s*"LAN_COOKIE_CONSENT_FRONT_\d+"\s*,\s*"((?:\\\\.|[^"\\\\])*)"\s*\)\s*;/', $lanSrc, $matches))
				{
					foreach($matches[1] as $txt)
					{
						$txt = trim(html_entity_decode(stripcslashes($txt), ENT_QUOTES, 'UTF-8'));
						if($txt !== '')
						{
							$knownTexts[$txt] = true;
						}
					}
				}
			}
		}

		foreach(array('title', 'message', 'accept', 'decline', 'customize', 'modalTitle', 'modalMessage', 'savePreferences', 'revisitTitle') as $key)
		{
			if(!isset($prefs[$key]))
			{
				continue;
			}
			$storedText = trim((string) $prefs[$key]);
			if($storedText === '')
			{
				continue; // empty = site-language default, nothing to do
			}
			if(preg_match('/^LAN_COOKIE_CONSENT_[A-Z0-9_]+$/', $storedText)
				|| isset($knownTexts[html_entity_decode($storedText, ENT_QUOTES, 'UTF-8')]))
			{
				$config->remove($key);
				$changed = true;
			}
		}

		// Category descriptions: do NOT auto-seed any text into the database.
		// Empty values are intentional — e_header.php falls back to the
		// translated language strings (LAN_COOKIE_CONSENT_FRONT_30/31/32),
		// so the descriptions follow the site language automatically.
		// If an earlier version auto-seeded a description (in any of our
		// languages), remove that exact text so the fallback kicks in.

		// Every auto-seeded category description this plugin has ever written,
		// read straight from our English + Dutch admin language files. LAN
		// constants can't be used here: they only hold the CURRENT site
		// language's text, so seeds written by another language would never
		// match. NOTE: do not change the DEFAULT_DESC texts in those lan
		// files - they are frozen migration data. Exact matches only; text an
		// admin wrote themselves is never touched.
		$knownSeeds = array();
		foreach(array('English', 'Dutch', 'French', 'Czech', 'Slovak') as $lang)
		{
			$lanFile = __DIR__ . '/languages/' . $lang . '/' . $lang . '_admin.php';
			if(is_file($lanFile))
			{
				$lanSrc = (string) file_get_contents($lanFile);
				if(preg_match_all('/define\(\s*"LAN_COOKIE_CONSENT_ADMIN_DEFAULT_DESC_\w+"\s*,\s*"(.*?)"\s*\)\s*;/', $lanSrc, $matches))
				{
					foreach($matches[1] as $seed)
					{
						$knownSeeds[] = trim(html_entity_decode($seed, ENT_QUOTES, 'UTF-8'));
					}
				}
			}
		}

		foreach(array('catNecessaryDesc', 'catFunctionalDesc', 'catAnalyticsDesc') as $key)
		{
			if(isset($prefs[$key]) && trim((string) $prefs[$key]) !== '')
			{
				$stored = trim((string) $prefs[$key]);

				// Exact match against the auto-seeded defaults collected above,
				// or a literal LAN constant name from the plugin.xml install
				// defaults - both are removed so the translated fallback applies.
				if(in_array(html_entity_decode($stored, ENT_QUOTES, 'UTF-8'), $knownSeeds, true) || preg_match('/^LAN_COOKIE_CONSENT_[A-Z0-9_]+$/', $stored))
				{
					// IMPORTANT: use remove(), NOT delete()! On e_plugin_pref,
					// delete() removes the ENTIRE plugin prefs row from the
					// database and destroys the in-memory object (that bug made
					// all form fields render empty until a refresh). remove()
					// deletes just this one pref key.
					$config->remove($key);
					$changed = true;
				}
			}
		}

		// Migrate old 'dismiss' pref to new 'accept' pref (v1.x -> v2.0).
		if(!empty($prefs['dismiss']) && empty($prefs['accept']))
		{
			$config->set('accept', $prefs['dismiss']);
			$changed = true;
		}

		// Migrate old Silktide theme names / remove obsolete prefs (v1.x -> v2.x).
		foreach(array('cdn', 'container', 'path', 'domain', 'theme', 'position', 'target', 'link', 'learnMore') as $obsolete)
		{
			if(isset($prefs[$obsolete]))
			{
				// remove() for a single key - see note above about delete().
				$config->remove($obsolete);
				$changed = true;
			}
		}

		// Sensible defaults for fresh installs.
		if(empty($prefs['expiryDays']))
		{
			$config->set('expiryDays', 180);
			$changed = true;
		}

		if(!in_array(vartrue($prefs['cssStyle'], ''), array('own', 'bootstrap5', 'bootstrap3'), true))
		{
			$config->set('cssStyle', 'own');
			$changed = true;
		}

		// Seed default cookie lists ONCE per list, and only for installs that
		// predate the pref entirely (key missing from the stored prefs). Each
		// list is checked individually: a list an admin cleared is a stored
		// empty value and is NEVER overwritten again (issue #9 - the old code
		// checked cookiesNecessary only, then re-seeded all three lists, so
		// clearing Necessary wiped custom Functional/Analytics lines).
		$defaultLists = array(
			'cookiesNecessary' => implode("\n", array(
				'# One cookie per line:  name | duration | description',
				'PHPSESSID | session | e107 login/session cookie. Strictly necessary — cannot be disabled.',
				'e107_csrf | session | CSRF protection token for guest forms (e107 2.4+). Strictly necessary — removed after login.',
			)),
			'cookiesFunctional' => implode("\n", array(
				'# One cookie per line:  name | duration | description',
				'e107_tzOffset | session | Remembers the user\'s timezone offset setting.',
			)),
			'cookiesAnalytics' => '# One cookie per line:  name | duration | description',
		);

		foreach($defaultLists as $listKey => $listValue)
		{
			if(!isset($prefs[$listKey]))
			{
				$config->set($listKey, $listValue);
				$changed = true;
			}
		}

		// Persist immediately (no POST merge, no user-facing messages). Without
		// this the seeded values would only exist in memory for this one request:
		// e107 never wrote a plugin_cookie_consent row until an admin explicitly
		// clicked Save, so every page load started from empty prefs. force=true
		// because remove() does not flip the internal data_has_changed flag; when
		// nothing actually differs, persist() detects 'unchanged' and skips the
		// database write anyway.
		if($changed)
		{
			$config->save(false, true, false);
		}
	}

}


new cookie_consent_admin();

require_once(e_ADMIN . "auth.php");
e107::getAdminUI()->runPage();
require_once(e_ADMIN . "footer.php");
exit;