/*!
 * e107 Cookie Consent v2.2
 * Self-contained cookie consent banner for the e107 CMS "Cookie Consent" plugin.
 * No external libraries, no jQuery, no CDN — everything ships with the plugin.
 *
 * Design inspired by CookieYes' "box" banner: floating card + preference-center
 * modal with per-category accordions and a viewable cookie list (audit table).
 *
 * - Stores the visitor's choice in localStorage (no cookies are set before consent).
 * - Optional best-effort blocking of third-party scripts until consent is given.
 * - Public API: window.e107CookieConsent.get() / .set(choice) / .open() / .close()
 * - Event: document fires "cookieconsentchange" with detail {choice, consented}.
 */
(function (window, document)
{
	'use strict';

	var STORAGE_KEY = 'e107CookieConsent';
	var DAY_MS = 86400000;

	// Settings are injected by e107 AFTER this file may have loaded (script order
	// is not guaranteed), so resolve them lazily — never cache at load time.
	function getSettings()
	{
		return (window.e107 && window.e107.settings && window.e107.settings.cookie_consent) || {};
	}

	var settings = getSettings();

	function refreshSettings()
	{
		settings = getSettings();
		return settings;
	}

	function getExpiryDays()
	{
		var days = parseInt(refreshSettings().expiryDays, 10);
		return (days > 0) ? days : 180;
	}

	function isBlockScriptsEnabled()
	{
		return !!parseInt(refreshSettings().blockScripts, 10);
	}

	function isBlockEmbedsEnabled()
	{
		return !!parseInt(refreshSettings().blockEmbeds, 10);
	}

	function isBlockImagesEnabled()
	{
		return !!parseInt(refreshSettings().blockImages, 10);
	}

	/* Cookie categories shown in the preference center. */
	var CATEGORIES = [
		{slug: 'necessary', necessary: true},
		{slug: 'functional', necessary: false},
		{slug: 'analytics', necessary: false},
		{slug: 'marketing', necessary: false}
	];

	/* --------------------------------------------------------------------- */
	/* Consent storage (localStorage — zero cookies before consent)           */
	/* --------------------------------------------------------------------- */

	function readConsent()
	{
		try
		{
			var raw = window.localStorage.getItem(STORAGE_KEY);
			if (!raw)
			{
				return null;
			}

			var data = JSON.parse(raw);

			if (!data || (data.choice !== 'accepted' && data.choice !== 'declined'))
			{
				return null;
			}

			if (typeof data.ts === 'number' && (Date.now() - data.ts) > getExpiryDays() * DAY_MS)
			{
				window.localStorage.removeItem(STORAGE_KEY); // consent expired — ask again
				return null;
			}

			return data;
		}
		catch (e)
		{
			return null;
		}
	}

	function writeConsent(choice, categories)
	{
		try
		{
			window.localStorage.setItem(STORAGE_KEY, JSON.stringify({
				choice: choice,
				categories: categories || {},
				ts: Date.now()
			}));
		}
		catch (e)
		{
			/* localStorage unavailable (private mode etc.) — banner will reappear each visit. */
		}
	}

	function applyState(choice, categories)
	{
		document.documentElement.setAttribute('data-cookie-consent', choice === 'accepted' ? 'granted' : 'denied');

		try
		{
			document.dispatchEvent(new CustomEvent('cookieconsentchange', {
				detail: {choice: choice, consented: choice === 'accepted', categories: categories || {}}
			}));
		}
		catch (e)
		{
			/* Very old browsers: ignore. */
		}

		if (choice === 'accepted')
		{
			releaseDeferredScripts();
		}

		// Per-category independence: re-park content whose category just went
		// OFF, even if it was released earlier in this page session.
		syncReleasedToCategories();
	}

	function categoryConsent(slug)
	{
		var data = readConsent();
		if (!data || !data.categories)
		{
			return false;
		}
		return !!data.categories[slug];
	}

	/* --------------------------------------------------------------------- */
	/* Best-effort third-party script, embed and image blocking                                */
	/* --------------------------------------------------------------------- */

	function allowedHosts()
	{
		var list = [];
		refreshSettings();
		if (settings.allowedHosts)
		{
			String(settings.allowedHosts).split(/[,\s]+/).forEach(function (host)
			{
				host = host.replace(/^\.+/, '').toLowerCase();
				if (host)
				{
					list.push(host);
				}
			});
		}
		return list;
	}

	/* True when src points at a third-party host that is NOT whitelisted. */
	function isThirdParty(src)
	{
		if (!src)
		{
			return false;
		}

		try
		{
			var url = new URL(src, window.location.href);

			// about: = our own parked placeholders; data: = inline content
			if (url.protocol === 'data:' || url.protocol === 'about:' || url.origin === window.location.origin)
			{
				return false;
			}

			var hostname = url.hostname.toLowerCase();
			var hosts = allowedHosts();

			for (var i = 0; i < hosts.length; i++)
			{
				if (hostname === hosts[i] || hostname.slice(-(hosts[i].length + 1)) === '.' + hosts[i])
				{
					return false; // whitelisted
				}
			}

			return true;
		}
		catch (e)
		{
			return false;
		}
	}

	function shouldDefer(src)
	{
		return blockingActive() && isThirdParty(src);
	}

	function shouldDeferEmbed(src)
	{
		return embedsBlockingActive() && isThirdParty(src);
	}

	function shouldDeferImage(src)
	{
		return imagesBlockingActive() && isThirdParty(src);
	}

	function deferScript(el)
	{
		if (!el || el.tagName !== 'SCRIPT' || !el.src || el.getAttribute('data-cc-src'))
		{
			return;
		}

		el.setAttribute('data-cc-src', el.src);
		el.type = 'text/plain'; // neutralises execution
		el.removeAttribute('src');
	}

	function deferIframe(el)
	{
		if (!el || el.tagName !== 'IFRAME' || !el.src || el.getAttribute('data-cc-src') || el.getAttribute('data-cc-loaded'))
		{
			return;
		}

		el.setAttribute('data-cc-src', el.src);

		// Navigating to about:blank CANCELS an in-flight load: a parser-inserted
		// iframe starts fetching its src long before the settings arrive, and
		// removeAttribute('src') alone does NOT stop it — the third-party
		// document would then paint over the placeholder (the "light square").
		try
		{
			el.src = 'about:blank';
		}
		catch (e)
		{
			el.removeAttribute('src');
		}

		if (el.classList)
		{
			el.classList.add('cc-embed-pending');
		}
		armEmbedClick(el);
	}

	/* 1x1 transparent GIF data URI: same-origin inline data (no request).
	   Neutralises a parked image the way about:blank neutralises an iframe. */
	var TRANSPARENT_PIXEL = 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';

	/*
	 * Park a third-party image: src moves to data-cc-src and a transparent
	 * pixel takes its place (cancelling any in-flight load). Images that are
	 * already invisible (display:none - most real tracking pixels) stay
	 * invisible; small images get a small cross box, larger content images a
	 * full dashed placeholder (styling in cookie_consent.css).
	 */
	function deferImg(el)
	{
		if (!el || el.tagName !== 'IMG' || !el.src || el.getAttribute('data-cc-src') || el.getAttribute('data-cc-loaded'))
		{
			return;
		}

		var hidden = false;
		try
		{
			var view = el.ownerDocument && el.ownerDocument.defaultView;
			hidden = !!(view && view.getComputedStyle && view.getComputedStyle(el).display === 'none');
		}
		catch (e)
		{
			hidden = false;
		}

		el.setAttribute('data-cc-src', el.src);

		try
		{
			el.src = TRANSPARENT_PIXEL;
		}
		catch (e)
		{
			el.removeAttribute('src');
		}

		if (el.classList)
		{
			el.classList.add('cc-img-pending');

			if (!hidden)
			{
				var w = parseInt(el.getAttribute('width'), 10) || el.offsetWidth || 0;
				var h = parseInt(el.getAttribute('height'), 10) || el.offsetHeight || 0;
				el.classList.add((w > 24 || h > 24) ? 'cc-img-big' : 'cc-img-tiny');
			}
		}

		// Hover helper text: explain the box (native title tooltip). Marked so
		// the release passes only remove tips WE set - an image's own title is
		// never touched.
		if (!el.getAttribute('title') && settings.imageTooltip && el.setAttribute)
		{
			el.setAttribute('data-cc-title', '1');
			el.setAttribute('title', settings.imageTooltip);
		}
	}

	/* Load one parked embed (click-to-load). No-op when nothing is parked. */
	function loadEmbed(el)
	{
		var src = el.getAttribute('data-cc-src');
		if (!src)
		{
			return;
		}
		el.removeAttribute('data-cc-src');
		el.setAttribute('data-cc-loaded', '1');
		if (el.classList)
		{
			el.classList.remove('cc-embed-pending');
		}
		el.src = src;
	}

	/*
	 * A click inside a src-less iframe happens in the iframe's OWN about:blank
	 * document, so a click listener on the parent document never sees it. Arm a
	 * listener on the blank document instead (same-origin, always reachable).
	 */
	function armEmbedClick(el, tries)
	{
		/*
		 * Painting/click-arming must always target the CURRENT blank document:
		 * when the browser commits the initial about:blank document it can
		 * REPLACE the Document object, killing listeners attached to an older
		 * reference (symptom: text visible only after a reload). The reliable
		 * signal is the IFRAME ELEMENT's own "load" event - it fires in the
		 * PARENT document whenever its content (re)loads, including the
		 * about:blank commit - so we re-fetch contentDocument on every arm.
		 */
		var arm = function ()
		{
			var cd = null;

			try
			{
				cd = el.contentDocument || (el.contentWindow ? el.contentWindow.document : null);
			}
			catch (e)
			{
				cd = null;
			}

			if (!cd || !cd.addEventListener)
			{
				return false;
			}

			if (cd.documentElement && cd.documentElement.style)
			{
				cd.documentElement.style.cursor = 'pointer'; // the blank doc paints its own cursor
			}

			paintEmbedPlaceholder(cd); // idempotent

			if (!cd.ccArmed) // never double-arm the same document
			{
				cd.ccArmed = true;
				cd.addEventListener('click', function ()
				{
					loadEmbed(el);
				}, true);

				// Hover feedback INSIDE the blank document: once the blank
				// document paints, the element's own :hover CSS can no longer
				// be seen, so mirror it here (base -> lighter shade).
				cd.addEventListener('mouseover', function ()
				{
					var b = cd.ccPaintedBody || cd.body;
					if (b && b.style)
					{
						b.style.background = blockColors().hover;
					}
				}, true);
				cd.addEventListener('mouseout', function ()
				{
					var b = cd.ccPaintedBody || cd.body;
					if (b && b.style)
					{
						b.style.background = blockColors().bg;
					}
				}, true);
			}

			return true;
		};

		// Re-arm on every (re)load of the blank document - registered once.
		if (el.addEventListener && !(el.getAttribute && el.getAttribute('data-cc-load-armed')))
		{
			if (el.setAttribute)
			{
				el.setAttribute('data-cc-load-armed', '1');
			}
			el.addEventListener('load', arm);
		}

		if (!arm() && (tries || 0) < 20 && window.setTimeout)
		{
			// Document not reachable yet and no load event to wait for:
			// retry briefly, only while this iframe is still parked.
			window.setTimeout(function ()
			{
				if (el.getAttribute && el.getAttribute('data-cc-src'))
				{
					armEmbedClick(el, (tries || 0) + 1);
				}
			}, 50);
		}
	}

	/*
	 * Placeholder box colours for parked embeds/images. Resolved server-side
	 * from an admin preset (or a custom hex pair); the regex guard keeps the
	 * default slate/light pair when settings are old or malformed.
	 */
	function blockColors()
	{
		var s = refreshSettings();
		var bg = /^#[0-9a-f]{6}$/i.test(s.blockBg || '') ? s.blockBg : '#565e64';
		var tx = /^#[0-9a-f]{6}$/i.test(s.blockText || '') ? s.blockText : '#f1f3f5';
		var hover = /^#[0-9a-f]{6}$/i.test(s.blockHover || '') ? s.blockHover : '#616971';
		return {bg: bg, tx: tx, hover: hover};
	}

	// Mirror the colours into CSS custom properties so the parked-image
	// stylesheet (cookie_consent.css) follows the same preset.
	function applyBlockColorVars()
	{
		var root = document.documentElement;
		if (!root || !root.style || !root.style.setProperty)
		{
			return;
		}
		var c = blockColors();
		root.style.setProperty('--cc-block-bg', c.bg);
		root.style.setProperty('--cc-block-text', c.tx);
		root.style.setProperty('--cc-block-hover', c.hover);
	}

	/*
	 * Paint a short explanation into the parked iframe's blank document, so a
	 * visitor never sees an unexplained grey square ("the website does not
	 * work"). Pure inline styles: the blank document has no access to the
	 * page stylesheet. Cosmetic only - failures are ignored.
	 */
	function paintEmbedPlaceholder(cd)
	{
		try
		{
			var text = settings.embedPlaceholder || '';
			if (!text || !cd.createElement)
			{
				return;
			}

			var colors = blockColors();

			if (cd.documentElement && cd.documentElement.style)
			{
				cd.documentElement.style.height = '100%';
				cd.documentElement.style.margin = '0';
				// Paint the background INTO the blank document itself:
				// a committed about:blank document can paint an opaque canvas
				// over the iframe element's CSS background, so relying on the
				// element alone can leave a white/light box.
				cd.documentElement.style.background = colors.bg;
			}

			var body = cd.body;
			if (!body)
			{
				body = cd.createElement('body');
				if (cd.documentElement && cd.documentElement.appendChild)
				{
					cd.documentElement.appendChild(body);
				}
			}
			if (!body || !body.style || !body.appendChild)
			{
				return;
			}

			// Idempotent: armEmbedClick repaints on the blank document's load
			// events (an early paint can be wiped by the async commit) - skip
			// when the message is already in place.
			if (body.getAttribute && body.getAttribute('data-cc-painted'))
			{
				return;
			}

			body.style.height = '100%';
			body.style.margin = '0';
			body.style.background = colors.bg; // same colour as the element CSS (see cookie_consent.css)
			body.style.boxSizing = 'border-box';
			body.style.display = 'flex';
			body.style.alignItems = 'center';
			body.style.justifyContent = 'center';
			body.style.padding = '12px';
			body.style.font = '13px/1.5 Arial, Helvetica, sans-serif';
			body.style.color = colors.tx; // preset/custom text colour (see cookie_consent.css)
			body.style.textAlign = 'center';

			var msg = cd.createElement('div');
			msg.textContent = text; // textContent: no HTML injection
			body.appendChild(msg);

			if (body.setAttribute)
			{
				body.setAttribute('data-cc-painted', '1');
			}

			// Keep a direct reference: the hover listeners below target this
			// body even if cd.body is not (yet) reflected on the document.
			cd.ccPaintedBody = body;
		}
		catch (e)
		{
			/* cosmetic only */
		}
	}

	// Guard so the attribute observer below does not re-defer scripts that
	// releaseDeferredScripts() is (re-)inserting after an "accepted" choice.
	var isReleasing = false;

	function releaseDeferredScripts()
	{
		isReleasing = true;

		var deferred = document.querySelectorAll('script[data-cc-src]');

		for (var i = 0; i < deferred.length; i++)
		{
			var el = deferred[i];
			var src = el.getAttribute('data-cc-src');
			el.removeAttribute('data-cc-src');
			el.type = '';
			el.src = src; // re-inserted into the document flow on next tick if already in DOM
		}

		// Parked third-party embeds are released too - but only when Marketing
		// was actually agreed (per-category gate).
		if (categoryAgreed('marketing'))
		{
			var frames = document.querySelectorAll('iframe[data-cc-src]');

			for (var j = 0; j < frames.length; j++)
			{
				var fr = frames[j];
				var fsrc = fr.getAttribute('data-cc-src');
				fr.setAttribute('data-cc-loaded', '1'); // never re-defer after acceptance
				fr.removeAttribute('data-cc-src');
				if (fr.classList)
				{
					fr.classList.remove('cc-embed-pending');
				}
				fr.src = fsrc;
			}
		}

		// Parked third-party images are released when Functional was agreed.
		if (categoryAgreed('functional'))
		{
			var imgs = document.querySelectorAll('img[data-cc-src]');

			for (var m = 0; m < imgs.length; m++)
			{
				var im = imgs[m];
				var isrc = im.getAttribute('data-cc-src');
				im.setAttribute('data-cc-loaded', '1'); // never re-defer after acceptance
				im.removeAttribute('data-cc-src');
				if (im.classList)
				{
					im.classList.remove('cc-img-pending');
					im.classList.remove('cc-img-big');
					im.classList.remove('cc-img-tiny');
				}
				if (im.getAttribute('data-cc-title'))
				{
					im.removeAttribute('data-cc-title'); // only remove the tip we added
					im.removeAttribute('title');
				}
				im.src = isrc;
			}
		}

		// Keep the guard until after the observer microtask triggered by
		// re-adding src (this setTimeout macrotask runs after it).
		window.setTimeout(function ()
		{
			isReleasing = false;
		}, 0);
	}

	/*
	 * True per-category independence: when a category is turned OFF and saved,
	 * content of that type that was already released earlier in this page
	 * session is parked again (the release passes above handle the OFF -> ON
	 * direction). Only elements WE released ourselves (data-cc-loaded) are
	 * candidates - same-origin and whitelisted content is never touched.
	 */
	function syncReleasedToCategories()
	{
		if (isBlockEmbedsEnabled() && !categoryAgreed('marketing'))
		{
			var frames = document.querySelectorAll('iframe[data-cc-loaded]');

			for (var i = 0; i < frames.length; i++)
			{
				frames[i].removeAttribute('data-cc-loaded');
				deferIframe(frames[i]);
			}
		}

		if (isBlockImagesEnabled() && !categoryAgreed('functional'))
		{
			var imgs = document.querySelectorAll('img[data-cc-loaded]');

			for (var j = 0; j < imgs.length; j++)
			{
				imgs[j].removeAttribute('data-cc-loaded');
				deferImg(imgs[j]);
			}
		}
	}

	/*
	 * Blocking stays ACTIVE while there is no stored choice or the stored
	 * choice is "declined" - a visitor who declined must not have third-party
	 * scripts released, and newly injected scripts must keep being deferred
	 * (issue #14). Only an "accepted" choice stops the blocking.
	 */
	function blockingActive()
	{
		if (!isBlockScriptsEnabled())
		{
			return false;
		}

		var consent = readConsent();

		return !consent || consent.choice !== 'accepted';
	}

	/*
	 * Per-category gate: embeds follow the Marketing toggle, external images
	 * follow the Functional toggle. A stored consent that carries no category
	 * info at all (a bare external API "accepted") keeps the legacy
	 * release-everything behaviour.
	 */
	function categoryAgreed(slug)
	{
		var consent = readConsent();

		if (!consent || consent.choice !== 'accepted')
		{
			return false;
		}

		var cats = consent.categories;

		// A bare "accepted" without category info (legacy storage or an
		// external API call) means "accept everything" - release. Any stored
		// category set is respected per purpose (issue #18): a visitor who
		// never agreed to Marketing must not get embeds, even on an old
		// all-accept consent from before the Marketing category existed.
		if (!cats || Object.keys(cats).length === 0)
		{
			return true;
		}

		return !!cats[slug];
	}

	/* Embeds stay blocked until Marketing is agreed (or everything accepted). */
	function embedsBlockingActive()
	{
		if (!isBlockEmbedsEnabled())
		{
			return false;
		}

		return !categoryAgreed('marketing');
	}

	/* External images stay blocked until Functional is agreed (or everything accepted). */
	function imagesBlockingActive()
	{
		if (!isBlockImagesEnabled())
		{
			return false;
		}

		return !categoryAgreed('functional');
	}

	function scanAndDefer(root)
	{
		if (!blockingActive() && !embedsBlockingActive() && !imagesBlockingActive())
		{
			return;
		}

		var scripts = (root && root.querySelectorAll) ? root.querySelectorAll('script[src]') : [];

		for (var i = 0; i < scripts.length; i++)
		{
			if (shouldDefer(scripts[i].src))
			{
				deferScript(scripts[i]);
			}
		}

		var frames = (root && root.querySelectorAll) ? root.querySelectorAll('iframe[src]') : [];

		for (var j = 0; j < frames.length; j++)
		{
			if (shouldDeferEmbed(frames[j].src))
			{
				deferIframe(frames[j]);
			}
		}

		var imgs = (root && root.querySelectorAll) ? root.querySelectorAll('img[src]') : [];

		for (var k = 0; k < imgs.length; k++)
		{
			if (shouldDeferImage(imgs[k].src))
			{
				deferImg(imgs[k]);
			}
		}
	}

	var blockingStarted = false;

	function initScriptBlocking()
	{
		if (blockingStarted)
		{
			return;
		}
		blockingStarted = true;

		applyBlockColorVars(); // placeholder colours follow the admin preset

		scanAndDefer(document);

		if ((!isBlockScriptsEnabled() && !isBlockEmbedsEnabled() && !isBlockImagesEnabled()) || !window.MutationObserver)
		{
			return;
		}

		var observer = new MutationObserver(function (mutations)
		{
			// Accepted or disabled: nothing may be deferred anymore (issue #14).
			if (!blockingActive() && !embedsBlockingActive() && !imagesBlockingActive())
			{
				return;
			}

			mutations.forEach(function (mutation)
			{
				if (mutation.type === 'attributes')
				{
					// Catches "append first, set src afterwards" injection (issue
					// #14). Skipped while releasing, so scripts/embeds released
					// after an "accepted" choice are not deferred again.
					var t = mutation.target;
					if (isReleasing || !t || !t.src || t.getAttribute('data-cc-src'))
					{
						return;
					}
					if (t.tagName === 'SCRIPT' && shouldDefer(t.src))
					{
						deferScript(t);
					}
					else if (t.tagName === 'IFRAME' && !t.getAttribute('data-cc-loaded') && shouldDeferEmbed(t.src))
					{
						deferIframe(t);
					}
					else if (t.tagName === 'IMG' && shouldDeferImage(t.src))
					{
						deferImg(t);
					}
					return;
				}

				for (var i = 0; i < mutation.addedNodes.length; i++)
				{
					var node = mutation.addedNodes[i];
					if (node.nodeType !== 1)
					{
						continue;
					}
					if (node.tagName === 'SCRIPT' && shouldDefer(node.src))
					{
						deferScript(node);
					}
					else if (node.tagName === 'IFRAME' && shouldDeferEmbed(node.src))
					{
						deferIframe(node);
					}
					else if (node.tagName === 'IMG' && shouldDeferImage(node.src))
					{
						deferImg(node);
					}
					scanAndDefer(node);
				}
			});
		});

		observer.observe(document.documentElement, {childList: true, subtree: true, attributes: true, attributeFilter: ['src']});
	}

	/*
	 * Click-to-load for parked embeds: an explicit click on the placeholder
	 * counts as per-content consent for that single item only - it is never
	 * released automatically, and other embeds stay parked. Fallback for the
	 * (rare) case where the blank document could not be armed above.
	 */
	document.addEventListener('click', function (ev)
	{
		var node = ev.target;

		while (node && node !== document)
		{
			if (node.tagName === 'IFRAME' && node.getAttribute('data-cc-src'))
			{
				loadEmbed(node);
				return;
			}
			node = node.parentNode;
		}
	});

	/*
	 * Settings-availability watcher (issue #14). e107 renders the settings JSON
	 * in the page FOOTER, while this file runs in the page HEADER - so when the
	 * file parses, isBlockScriptsEnabled() is still false and the early start
	 * below does nothing. Poll (cheap: ~20 checks over the first second) until
	 * the settings land, then start the MutationObserver while the page is
	 * still parsing instead of waiting for DOMContentLoaded - by then the
	 * browser has already executed every script above this file.
	 */
	function settingsAvailable()
	{
		return !!(window.e107 && window.e107.settings && window.e107.settings.cookie_consent);
	}

	function startBlockingWhenReady()
	{
		if (settingsAvailable())
		{
			if (isBlockScriptsEnabled() || isBlockEmbedsEnabled() || isBlockImagesEnabled())
			{
				initScriptBlocking();
			}
			return;
		}

		if (!window.setInterval) // no timers: init() at DOMContentLoaded is the fallback
		{
			return;
		}

		var tries = 0;
		var watcher = window.setInterval(function ()
		{
			tries++;
			if (settingsAvailable() || tries > 600) // give up after ~30 s
			{
				window.clearInterval(watcher);
				if (isBlockScriptsEnabled() || isBlockEmbedsEnabled() || isBlockImagesEnabled())
				{
					initScriptBlocking();
				}
			}
		}, 50);
	}

	/* --------------------------------------------------------------------- */
	/* DOM helpers                                                            */
	/* --------------------------------------------------------------------- */

	function el(tag, className, text)
	{
		var node = document.createElement(tag);
		if (className)
		{
			node.className = className;
		}
		if (text !== undefined && text !== null)
		{
			node.textContent = text; // safe: no HTML injection from admin prefs
		}
		return node;
	}

	function closeIcon()
	{
		// Inline SVG "X" — keeps us dependency-free (no image files, no icon fonts).
		var svgNS = 'http://www.w3.org/2000/svg';
		var svg = document.createElementNS(svgNS, 'svg');
		svg.setAttribute('viewBox', '0 0 14 14');
		svg.setAttribute('width', '12');
		svg.setAttribute('height', '12');
		svg.setAttribute('aria-hidden', 'true');

		var path = document.createElementNS(svgNS, 'path');
		path.setAttribute('d', 'M1.7.3L.3 1.7 5.6 7 .3 12.3l1.4 1.4L7 8.4l5.3 5.3 1.4-1.4L8.4 7l5.3-5.3L12.3.3 7 5.6 1.7.3z');
		path.setAttribute('fill', 'currentColor');

		svg.appendChild(path);
		return svg;
	}

	function chevron()
	{
		var i = el('i', 'cc-chevron');
		i.setAttribute('aria-hidden', 'true');
		return i;
	}

	/* When the admin selects a Bootstrap front-end style, the buttons use
	   ONLY native Bootstrap classes (the plugin's cc-btn* skin classes are
	   removed) so the site's own theme styles them unmodified. A small
	   data-cc-action attribute keeps a styling-free hook for the variant
	   stylesheets to reproduce the mobile button layout. */
	function applyFrameworkClasses(btn, primary, action)
	{
		var style = settings.style;

		if (action)
		{
			btn.setAttribute('data-cc-action', action);
		}

		if (style === 'bootstrap5' || style === 'bootstrap3')
		{
			// Drop every plugin skin class (cc-btn, cc-btn-accept, ...).
			btn.className = btn.className.split(/\s+/).filter(function (c)
			{
				return c.indexOf('cc-btn') !== 0;
			}).join(' ');

			if (style === 'bootstrap5')
			{
				btn.classList.add('btn', primary ? 'btn-primary' : 'btn-outline-secondary');
			}
			else
			{
				btn.classList.add('btn', primary ? 'btn-primary' : 'btn-default');
			}
		}

		return btn;
	}

	/* Privacy policy link (URL from plugin setting or e107 core GDPR prefs). */
	function buildPolicyLink()
	{
		var a = document.createElement('a');
		// Bootstrap modes: leave the link class-less so the theme styles it
		// natively (no cc-* skin classes in the markup). Only the plugin's own
		// design uses cc-policy-link; the variant CSS restores its spacing.
		if (settings.style !== 'bootstrap5' && settings.style !== 'bootstrap3')
		{
			a.className = 'cc-policy-link';
		}
		a.href = settings.privacyLink;
		a.textContent = settings.privacyLinkLabel || 'Privacy Policy';
		a.target = '_blank';
		a.rel = 'noopener noreferrer';

		return a;
	}

	/* --------------------------------------------------------------------- */
	/* Banner (CookieYes-style box, bottom-left)                              */
	/* --------------------------------------------------------------------- */

	var banner = null;
	var bannerRemovalTimer = null;
	var modal = null;
	var overlay = null;
	var revisitBtn = null;
	// Note about blocked embeds/images in the preference center; visibility
	// is re-evaluated on every open by syncModalState().
	var embedNoteEl = null;
	// Live references to the optional categories' switch/accordion/label,
	// filled in by buildModal() and used by syncModalState().
	var optionalControls = [];

	function buildBanner()
	{
		refreshSettings(); // settings may have arrived after script load
		banner = el('div', 'cc-consent-container');
		banner.setAttribute('tabindex', '0');

		var bar = el('div', 'cc-consent-bar');

		var closeBtn = el('button', 'cc-banner-btn-close');
		closeBtn.type = 'button';
		closeBtn.setAttribute('aria-label', settings.closeLabel || 'Close');
		closeBtn.appendChild(closeIcon());
		closeBtn.addEventListener('click', function ()
		{
			// Closing without a choice: remember as "declined" so we don't nag,
			// but keep it re-openable via the floating button.
			setChoice('declined');
		});
		bar.appendChild(closeBtn);

		var notice = el('div', 'cc-notice');

		if (settings.title)
		{
			var title = el('p', 'cc-title', settings.title);
			title.setAttribute('role', 'heading');
			title.setAttribute('aria-level', '1');
			notice.appendChild(title);
		}

		var group = el('div', 'cc-notice-group');

		var des = el('div', 'cc-notice-des', settings.message || 'This website uses cookies.');
		group.appendChild(des);

		if (settings.privacyLink)
		{
			group.appendChild(buildPolicyLink());
		}

		var btnWrap = el('div', 'cc-notice-btn-wrapper');

		var customizeBtn = applyFrameworkClasses(el('button', 'cc-btn cc-btn-customize', settings.customize || 'Customize'), false, 'customize');
		customizeBtn.type = 'button';
		customizeBtn.addEventListener('click', openModal);
		btnWrap.appendChild(customizeBtn);

		var declineBtn = applyFrameworkClasses(el('button', 'cc-btn cc-btn-reject', settings.decline || 'Decline'), false, 'decline');
		declineBtn.type = 'button';
		declineBtn.addEventListener('click', function ()
		{
			setChoice('declined');
		});
		btnWrap.appendChild(declineBtn);

		/* GDPR equal-weight: Accept All matches Decline styling in BS modes (no steering toward acceptance) */
		var acceptBtn = applyFrameworkClasses(el('button', 'cc-btn cc-btn-accept', settings.accept || 'Accept All'), false, 'accept');
		acceptBtn.type = 'button';
		acceptBtn.addEventListener('click', function ()
		{
			var allCategories = {};
			CATEGORIES.forEach(function (category)
			{
				allCategories[category.slug] = true;
			});

			setChoice('accepted', allCategories);
		});
		btnWrap.appendChild(acceptBtn);

		group.appendChild(btnWrap);
		notice.appendChild(group);
		bar.appendChild(notice);
		banner.appendChild(bar);

		return banner;
	}

	function showBanner()
	{
		// Cancel a pending removal from a previous hideBanner(): otherwise the
		// 350 ms timer can delete the banner right after it was re-shown (issue
		// #13 - pressing Esc within ~0.3 s of opening the preference center
		// made the banner vanish until the next page load).
		if (bannerRemovalTimer)
		{
			window.clearTimeout(bannerRemovalTimer);
			bannerRemovalTimer = null;
		}

		if (banner && banner.parentNode)
		{
			banner.classList.add('cc-visible'); // hideBanner() may have removed it
			return;
		}

		if (!banner)
		{
			buildBanner();
		}

		document.body.appendChild(banner);

		window.requestAnimationFrame(function ()
		{
			banner.classList.add('cc-visible');
		});

		showRevisitButton();
	}

	function hideBanner()
	{
		if (!banner || !banner.parentNode)
		{
			return;
		}

		banner.classList.remove('cc-visible');
		bannerRemovalTimer = window.setTimeout(function ()
		{
			bannerRemovalTimer = null;
			if (banner && banner.parentNode && !banner.classList.contains('cc-visible'))
			{
				banner.parentNode.removeChild(banner);
			}
		}, 350);
	}

	/* Floating "Cookie Settings" button (revisit consent), bottom-left. */
	function showRevisitButton()
	{
		if (revisitBtn && revisitBtn.parentNode)
		{
			return;
		}

		if (!revisitBtn)
		{
			revisitBtn = el('div', 'cc-revisit-wrapper');

			var btn = el('button', 'cc-btn-revisit');
			btn.type = 'button';
			btn.setAttribute('aria-label', settings.revisitTitle || 'Cookie Settings');
			btn.title = settings.revisitTitle || 'Cookie Settings';

			// Inline SVG: elegant line-art cookie with a subtle shine (classy, monochrome).
			var svgNS = 'http://www.w3.org/2000/svg';
			var svg = document.createElementNS(svgNS, 'svg');
			svg.setAttribute('viewBox', '0 0 32 32');
			svg.setAttribute('width', '26');
			svg.setAttribute('height', '26');
			svg.setAttribute('aria-hidden', 'true');
			svg.setAttribute('fill', 'none');
			svg.setAttribute('stroke', '#ffffff');
			svg.setAttribute('stroke-width', '1.6');
			svg.setAttribute('stroke-linecap', 'round');
			svg.setAttribute('stroke-linejoin', 'round');

			// Cookie outline with the classic "bite" on the top right.
			var body = document.createElementNS(svgNS, 'path');
			body.setAttribute('d', 'M17.5 4.1A12 12 0 1 0 27.9 14.5a4.6 4.6 0 0 1-5.4-5 4.6 4.6 0 0 1-5-5.4z');
			svg.appendChild(body);

			// Chocolate chips as small filled dots.
			[[11.5, 11], [18.5, 14.5], [10.5, 19], [16.5, 21.5], [21.5, 19.5]].forEach(function (p)
			{
				var chip = document.createElementNS(svgNS, 'circle');
				chip.setAttribute('cx', String(p[0]));
				chip.setAttribute('cy', String(p[1]));
				chip.setAttribute('r', '1.3');
				chip.setAttribute('fill', '#ffffff');
				chip.setAttribute('stroke', 'none');
				svg.appendChild(chip);
			});

			btn.appendChild(svg);
			btn.addEventListener('click', function ()
			{
				openModal();
			});

			revisitBtn.appendChild(btn);
		}

		document.body.appendChild(revisitBtn);
	}

	function hideRevisitButton()
	{
		if (revisitBtn && revisitBtn.parentNode)
		{
			revisitBtn.parentNode.removeChild(revisitBtn);
		}
	}

	/* --------------------------------------------------------------------- */
	/* Preference center modal with cookie list                               */
	/* --------------------------------------------------------------------- */

	function buildCookieTable(categorySlug)
	{
		var table = el('div', 'cc-audit-table');
		var cookies = (settings.cookies && settings.cookies[categorySlug]) || [];

		if (!cookies.length)
		{
			table.appendChild(el('p', 'cc-empty-cookies-text', settings.emptyCookiesText || 'No cookies to display.'));
			return table;
		}

		var ul = el('ul', 'cc-cookie-des-table');

		cookies.forEach(function (cookie)
		{
			var li = el('li');
			li.appendChild(el('div', 'cc-cookie-name', cookie.name || ''));
			li.appendChild(el('div', 'cc-cookie-desc', [cookie.duration, cookie.description].filter(Boolean).join(' — ')));
			ul.appendChild(li);
		});

		table.appendChild(ul);
		return table;
	}

	function buildModal()
	{
		refreshSettings(); // settings may have arrived after script load
		optionalControls = [];
		modal = el('div', 'cc-modal');
		modal.setAttribute('tabindex', '0');

		var center = el('div', 'cc-preference-center');

		// Header
		var header = el('div', 'cc-preference-header');
		var title = el('span', 'cc-preference-title', settings.modalTitle || 'Customize Consent Preferences');
		title.setAttribute('role', 'heading');
		title.setAttribute('aria-level', '1');
		header.appendChild(title);

		var closeBtn = el('button', 'cc-btn-close');
		closeBtn.type = 'button';
		closeBtn.setAttribute('aria-label', settings.closeLabel || 'Close');
		closeBtn.appendChild(closeIcon());
		closeBtn.addEventListener('click', closeModal);
		header.appendChild(closeBtn);

		center.appendChild(header);

		// Body
		var bodyWrap = el('div', 'cc-preference-body-wrapper');

		if (settings.modalMessage && settings.privacyLink)
		{
			// Privacy link appended INLINE to the end of the message — no
			// separate row, no extra vertical space in the preference center.
			var msgWrap = el('div', 'cc-preference-content-wrapper');
			msgWrap.appendChild(el('span', '', settings.modalMessage + ' '));
			msgWrap.appendChild(buildPolicyLink());
			bodyWrap.appendChild(msgWrap);
		}
		else
		{
			if (settings.modalMessage)
			{
				bodyWrap.appendChild(el('div', 'cc-preference-content-wrapper', settings.modalMessage));
			}

			if (settings.privacyLink)
			{
				var policyRow = el('div', 'cc-modal-policy-row');
				policyRow.appendChild(buildPolicyLink());
				bodyWrap.appendChild(policyRow);
			}
		}

		// Explains the Marketing toggle AND the click-to-load placeholders in
		// one line. Always built; syncModalState() fills the text and toggles
		// visibility on every open (only shown while embeds are blocked).
		embedNoteEl = el('p', 'cc-embed-note', '');
		bodyWrap.appendChild(embedNoteEl);

		bodyWrap.appendChild(el('div', 'cc-horizontal-separator'));

		var accordionWrap = el('div', 'cc-accordion-wrapper');

		CATEGORIES.forEach(function (category)
		{
			var acc = el('div', 'cc-accordion');
			acc.id = 'ccDetailCategory' + category.slug;

			var item = el('div', 'cc-accordion-item');

			var chevWrap = el('div', 'cc-accordion-chevron');
			chevWrap.appendChild(chevron());
			item.appendChild(chevWrap);

			var headerWrapper = el('div', 'cc-accordion-header-wrapper');
			var row = el('div', 'cc-accordion-header');

			var catBtn = el('button', 'cc-accordion-btn', settings.categoryTitles && settings.categoryTitles[category.slug] || category.slug);
			catBtn.type = 'button';
			catBtn.setAttribute('aria-expanded', 'false');
			row.appendChild(catBtn);

			if (category.necessary)
			{
				// Necessary category: "Always Active" label on the left,
				// disabled switch locked in the ON position on the right —
				// same alignment as the other categories' toggles.
				row.appendChild(el('span', 'cc-always-active', settings.alwaysActive || 'Always Active'));

				var necSw = el('div', 'cc-switch');
				var necInput = document.createElement('input');
				necInput.type = 'checkbox';
				necInput.id = 'ccSwitch' + category.slug;
				necInput.checked = true;
				necInput.disabled = true;
				necInput.setAttribute('aria-label', (settings.categoryTitles && settings.categoryTitles[category.slug] || category.slug) + ' — ' + (settings.alwaysActive || 'Always Active'));
				necSw.appendChild(necInput);
				row.appendChild(necSw);
			}
			else
			{
				var sw = el('div', 'cc-switch');
				var input = document.createElement('input');
				input.type = 'checkbox';
				input.id = 'ccSwitch' + category.slug;
				input.checked = categoryConsent(category.slug);
				input.setAttribute('aria-label', settings.categoryToggleLabel || 'Toggle category');
				sw.appendChild(input);
				row.appendChild(sw);
				optionalControls.push({ slug: category.slug, checkbox: input, acc: acc, catBtn: catBtn });

				(function (slug, checkbox)
				{
					checkbox.addEventListener('change', function ()
					{
						acc.classList.toggle('cc-accordion-active', checkbox.checked);
						catBtn.setAttribute('aria-expanded', checkbox.checked ? 'true' : 'false');
					});
				}(category.slug, input));
			}

			headerWrapper.appendChild(row);

			if (settings.categoryDescriptions && settings.categoryDescriptions[category.slug])
			{
				headerWrapper.appendChild(el('div', 'cc-accordion-header-des', settings.categoryDescriptions[category.slug]));
			}

			item.appendChild(headerWrapper);
			acc.appendChild(item);

			var body = el('div', 'cc-accordion-body');
			body.appendChild(buildCookieTable(category.slug));
			acc.appendChild(body);

			catBtn.addEventListener('click', function ()
			{
				var active = acc.classList.toggle('cc-accordion-active');
				catBtn.setAttribute('aria-expanded', active ? 'true' : 'false');
			});

			accordionWrap.appendChild(acc);
		});

		bodyWrap.appendChild(accordionWrap);
		center.appendChild(bodyWrap);

		// Footer buttons
		var footer = el('div', 'cc-footer-wrapper');
		var btnWrapper = el('div', 'cc-prefrence-btn-wrapper');

		var rejectBtn = applyFrameworkClasses(el('button', 'cc-btn cc-btn-reject', settings.decline || 'Decline'), false, 'decline');
		rejectBtn.type = 'button';
		rejectBtn.addEventListener('click', function ()
		{
			// Mirror of "Accept All": flip every optional toggle to OFF so the
			// visitor sees all switches in the OFF position. This is VISUAL ONLY -
			// nothing is committed here. Preferences change only when the visitor
			// presses "Save My Preferences"; closing via X or an overlay click
			// discards the changes (the next open re-syncs to the saved state).
			CATEGORIES.forEach(function (category)
			{
				if (category.necessary)
				{
					return;
				}

				var checkbox = document.getElementById('ccSwitch' + category.slug);
				if (checkbox)
				{
					checkbox.checked = false;
				}
			});
		});
		btnWrapper.appendChild(rejectBtn);

		var saveBtn = applyFrameworkClasses(el('button', 'cc-btn cc-btn-preferences', settings.savePreferences || 'Save My Preferences'), true, 'save');
		saveBtn.type = 'button';
		saveBtn.addEventListener('click', function ()
		{
			var categories = {};
			CATEGORIES.forEach(function (category)
			{
				if (category.necessary)
				{
					categories[category.slug] = true;
					return;
				}

				var checkbox = document.getElementById('ccSwitch' + category.slug);
				categories[category.slug] = !!(checkbox && checkbox.checked);
			});

			var anyOptional = CATEGORIES.some(function (c) { return !c.necessary && categories[c.slug]; });
			setChoice(anyOptional ? 'accepted' : 'declined', categories);
			closeModal();
		});
		btnWrapper.appendChild(saveBtn);

		/* GDPR equal-weight: Accept All matches Decline styling in BS modes (only Save keeps primary emphasis) */
		var acceptAllBtn = applyFrameworkClasses(el('button', 'cc-btn cc-btn-accept', settings.accept || 'Accept All'), false, 'accept');
		acceptAllBtn.type = 'button';
		acceptAllBtn.addEventListener('click', function ()
		{
			// Flip every optional toggle to ON so the visitor sees all switches
			// in the ON position. Accordions are left as they are (not force-opened).
			// This is VISUAL ONLY - nothing is committed here. Preferences change
			// only when the visitor presses "Save My Preferences"; closing via X
			// or an overlay click discards the changes (the next open re-syncs to
			// the saved state).
			CATEGORIES.forEach(function (category)
			{
				if (category.necessary)
				{
					return;
				}

				var checkbox = document.getElementById('ccSwitch' + category.slug);
				if (checkbox)
				{
					checkbox.checked = true;
				}
			});
		});
		btnWrapper.appendChild(acceptAllBtn);

		footer.appendChild(btnWrapper);
		center.appendChild(footer);
		modal.appendChild(center);

		return modal;
	}

	/*
	 * Re-syncs the optional switches with the SAVED consent every time the
	 * modal opens. The modal DOM persists between opens; without this, toggles
	 * the visitor changed but never saved (closed via X or overlay click
	 * instead of "Save My Preferences") would still be shown next time.
	 * Accordions always start collapsed - they are disclosure widgets for the
	 * cookie lists, not part of the saved preference.
	 */
	function syncModalState()
	{
		refreshSettings(); // settings may have arrived after the modal was built

		optionalControls.forEach(function (control)
		{
			control.checkbox.checked = categoryConsent(control.slug);
			control.acc.classList.remove('cc-accordion-active');
			control.catBtn.setAttribute('aria-expanded', 'false');
		});

		if (embedNoteEl)
		{
			// Shown while EITHER embeds or images are still blocked.
			var blocked = embedsBlockingActive() || imagesBlockingActive();
			var noteText = (settings.embedNote && blocked) ? settings.embedNote : '';
			embedNoteEl.textContent = noteText;
			embedNoteEl.style.display = noteText ? '' : 'none';
		}
	}

	/* Escape closes the preference center, same as the X button. */
	function onModalKeydown(e)
	{
		if (e.key === 'Escape' || e.key === 'Esc')
		{
			closeModal();
		}
	}

	function openModal()
	{
		if (!modal)
		{
			buildModal();
		}

		syncModalState(); // always show the saved settings, never stale un-saved toggles
		document.addEventListener('keydown', onModalKeydown);

		if (!overlay)
		{
			overlay = el('div', 'cc-overlay');
			overlay.addEventListener('click', closeModal);
			document.body.appendChild(overlay);
		}

		if (!modal.parentNode)
		{
			document.body.appendChild(modal);
		}

		overlay.classList.remove('cc-hide');
		window.requestAnimationFrame(function ()
		{
			modal.classList.add('cc-modal-open');
		});

		hideBanner();
	}

	function closeModal()
	{
		document.removeEventListener('keydown', onModalKeydown);

		if (modal)
		{
			modal.classList.remove('cc-modal-open');
		}
		if (overlay)
		{
			overlay.classList.add('cc-hide');
		}

		// A visitor who never made a choice must not be left without any cookie
		// UI: openModal() hid the banner, so bring it (and the floating button)
		// back when nothing has been saved yet.
		if (!readConsent())
		{
			showBanner();
		}
	}

	/* --------------------------------------------------------------------- */
	/* Choice handling                                                         */
	/* --------------------------------------------------------------------- */

	function setChoice(choice, categories)
	{
		writeConsent(choice, categories);
		applyState(choice, categories);
		hideBanner();
		closeModal();
		showRevisitButton(); // always allow changing the mind later

		if (choice !== 'accepted')
		{
			// Make sure blocking is live the moment a "declined" choice is
			// stored, even if the early start never ran (issue #14).
			initScriptBlocking();
		}
	}

	/* --------------------------------------------------------------------- */
	/* Public API                                                              */
	/* --------------------------------------------------------------------- */

	window.e107CookieConsent = {
		get: function ()
		{
			var data = readConsent();
			return data ? data.choice : null; // 'accepted' | 'declined' | null (no choice yet)
		},
		version: '2.5', // lets a tester confirm which script build is running
		set: setChoice,
		open: showBanner,   // re-show the banner
		customize: openModal, // open the preference center directly
		close: hideBanner
	};

	function init()
	{
		var consent = readConsent();

		if (consent)
		{
			applyState(consent.choice, consent.categories);
			showRevisitButton();
			if (consent.choice === 'accepted')
			{
				releaseDeferredScripts();
			}
		}
		else
		{
			document.documentElement.setAttribute('data-cookie-consent', 'pending');
			showBanner();
		}

		// Blocking starts regardless of a stored choice (issue #14): it stays
		// active while there is no choice OR the stored choice is "declined" -
		// a declined visitor's page must keep deferring newly injected scripts.
		initScriptBlocking();

	}

	// Start script blocking as early as possible (issue #14). The settings JSON
	// is rendered by e107 in the page footer, i.e. AFTER this file, so on a real
	// page load they are not available yet here: startBlockingWhenReady() waits
	// for them (polling) and starts the MutationObserver while the page is still
	// parsing. init() at DOMContentLoaded remains a fallback and builds the
	// banner. Note: scripts that already executed before this file loads cannot
	// be stopped - the blocking is best-effort by design (see README).
	startBlockingWhenReady();

	if (document.readyState === 'loading')
	{
		document.addEventListener('DOMContentLoaded', init);
	}
	else
	{
		init();
	}

})(window, document);