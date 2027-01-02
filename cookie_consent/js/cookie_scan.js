/*!
 * e107 Cookie Consent v2.2 - admin cookie scan (phase 1).
 * Own-domain cookies only: merges the server-side $_COOKIE list (injected as
 * window.e107CookieScan by admin_config.php, includes HttpOnly cookies) with
 * document.cookie, matches names against a small known-cookie table, and lets
 * the admin assign categories in a modal. Checked cookies are inserted into
 * the matching cookie-list textarea; NOTHING is saved until the admin presses
 * the normal e107 Save button.
 *
 * Vanilla JS, no dependencies, admin-zone only (loaded by admin_config.php).
 */
(function (window, document)
{
	'use strict';

	function cfg()
	{
		return window.e107CookieScan || null;
	}

	function el(tag, className, text)
	{
		var node = document.createElement(tag);
		if (className) { node.className = className; }
		if (text !== undefined && text !== null) { node.textContent = text; }
		return node;
	}

	/* ------------------------------------------------------------------ */
	/* Data                                                                */
	/* ------------------------------------------------------------------ */

	function jsCookieNames()
	{
		var out = [];
		String(document.cookie || '').split(';').forEach(function (part)
		{
			var name = part.split('=')[0].trim();
			if (name) { out.push(name); }
		});
		return out;
	}

	function matchKnown(name, known)
	{
		if (Object.prototype.hasOwnProperty.call(known, name)) { return known[name]; }

		// Longest prefix wins (e.g. _ga_ABC123 matches the _ga entry,
		// _pk_id.1.abc matches _pk_id).
		var best = null;
		Object.keys(known).forEach(function (key)
		{
			if (name.indexOf(key) === 0 && (!best || key.length > best.length)) { best = key; }
		});
		return best ? known[best] : null;
	}

	// True when the cookie name already appears as the first column of any
	// cookie-list textarea (name | duration | description).
	function alreadyListed(name)
	{
		var c = cfg();
		var lists = (c && c.lists) || [];
		for (var i = 0; i < lists.length; i++)
		{
			var field = findField(lists[i]);
			if (!field || !field.value) { continue; }
			var lines = field.value.split(/\r?\n/);
			for (var j = 0; j < lines.length; j++)
			{
				var first = lines[j].split('|')[0].trim();
				if (first === name) { return true; }
			}
		}
		return false;
	}

	function findField(key)
	{
		var nodes = document.querySelectorAll('textarea[name], textarea[id], input[name], input[id]');
		for (var i = 0; i < nodes.length; i++)
		{
			var n = nodes[i];
			if (n.name === key || n.id === key ||
				n.name === 'prefs[' + key + ']' || n.id === 'prefs-' + key)
			{
				return n;
			}
		}
		return null;
	}

	/* ------------------------------------------------------------------ */
	/* Modal                                                               */
	/* ------------------------------------------------------------------ */

	var overlay = null;

	function closeModal()
	{
		if (overlay && overlay.parentNode) { overlay.parentNode.removeChild(overlay); }
		overlay = null;
		document.removeEventListener('keydown', onKeydown);
	}

	function onKeydown(e)
	{
		if (e.key === 'Escape' || e.key === 'Esc') { closeModal(); }
	}

	function buildRow(item, cats, i18n)
	{
		var row = el('div', 'ccs-row');

		var check = document.createElement('input');
		check.type = 'checkbox';
		check.checked = !!item.known && !item.exists;
		check.disabled = !!item.exists;
		row.appendChild(check);

		var info = el('div', 'ccs-info');
		var name = el('span', 'ccs-name', item.name);
		info.appendChild(name);

		if (item.exists)
		{
			// "already listed" is the actionable info; it outranks the
			// known-cookie description for cookies that are in a list already.
			info.appendChild(el('div', 'ccs-meta', i18n.exists));
		}
		else if (item.known)
		{
			info.appendChild(el('div', 'ccs-meta', item.known[1] + ' - ' + item.known[2]));
		}
		else if (i18n.whatis)
		{
			// Unknown cookie: a plain lookup link (Cookiepedia), so the plugin
			// itself never loads anything external.
			var link = el('a', 'ccs-whatis', i18n.whatis);
			link.href = 'https://cookiepedia.co.uk/cookies/' + encodeURIComponent(item.name);
			link.target = '_blank';
			link.rel = 'noopener';
			var meta = el('div', 'ccs-meta');
			meta.appendChild(link);
			info.appendChild(meta);
		}
		row.appendChild(info);

		var select = document.createElement('select');
		// form-control = the class e107's own selects use, so the dropdown
		// looks like the rest of the admin theme; ccs-select only adds sizing.
		select.className = 'ccs-select form-control';
		var optUnknown = document.createElement('option');
		optUnknown.value = '';
		optUnknown.textContent = i18n.unknown;
		select.appendChild(optUnknown);
		Object.keys(cats).forEach(function (slug)
		{
			var opt = document.createElement('option');
			opt.value = slug;
			opt.textContent = cats[slug];
			select.appendChild(opt);
		});
		if (item.known) { select.value = item.known[0]; }
		row.appendChild(select);

		return {row: row, check: check, select: select, item: item};
	}

	function openModal(items)
	{
		var c = cfg();
		var cats = c.cats || {};
		var i18n = c.i18n || {};

		closeModal(); // one at a time

		overlay = el('div', 'ccs-overlay');

		var modal = el('div', 'ccs-modal');
		modal.setAttribute('role', 'dialog');
		modal.setAttribute('aria-modal', 'true');

		var head = el('div', 'ccs-head');
		head.appendChild(el('span', 'ccs-title', i18n.title || 'Cookie scan'));
		var x = el('button', 'ccs-x', '\u00d7');
		x.type = 'button';
		x.setAttribute('aria-label', i18n.close || 'Close');
		x.addEventListener('click', closeModal);
		head.appendChild(x);
		modal.appendChild(head);

		var body = el('div', 'ccs-body');
		body.appendChild(el('p', 'ccs-intro', i18n.intro || ''));

		var rows = [];
		if (!items.length)
		{
			body.appendChild(el('p', 'ccs-none', i18n.none || 'No cookies found.'));
		}
		items.forEach(function (item)
		{
			var r = buildRow(item, cats, i18n);
			rows.push(r);
			body.appendChild(r.row);
		});
		modal.appendChild(body);

		// Visible warning for checked cookies without a category (replaces the
		// old silent skip). Hidden until an Add press needs it.
		var skipMsg = el('div', 'ccs-skip', '');
		skipMsg.style.display = 'none';
		modal.appendChild(skipMsg);

		var foot = el('div', 'ccs-foot');
		var closeBtn = el('button', 'ccs-close', i18n.close || 'Close');
		closeBtn.type = 'button';
		closeBtn.addEventListener('click', closeModal);
		foot.appendChild(closeBtn);

		if (items.length)
		{
			var addBtn = el('button', 'ccs-add', i18n.add || 'Add to list');
			addBtn.type = 'button';
			addBtn.addEventListener('click', function ()
			{
				// Checked cookies without a category are NEVER dropped silently:
				// point them out and keep the modal open until they have one
				// (Unclassified counts as a category).
				var skipped = 0;
				rows.forEach(function (r)
				{
					if (r.check.checked && !r.select.value) { skipped++; }
				});
				if (skipped)
				{
					skipMsg.textContent = String(i18n.skipped || '').replace('{n}', skipped);
					skipMsg.style.display = '';
					return;
				}
				skipMsg.style.display = 'none';

				rows.forEach(function (r)
				{
					if (!r.check.checked) { return; }
					var slug = r.select.value;
					if (!slug) { return; }

					var field = findField('cookies' + slug.charAt(0).toUpperCase() + slug.slice(1));
					if (!field) { return; }

					var line = r.item.name;
					if (r.item.known) { line += ' | ' + r.item.known[1] + ' | ' + r.item.known[2]; }

					var value = String(field.value || '').replace(/\s+$/, '');
					field.value = value ? value + '\n' + line : line;
				});
				closeModal(); // admin reviews the textareas, then presses Save
			});
			foot.appendChild(addBtn);
		}
		modal.appendChild(foot);

		overlay.appendChild(modal);
		// Click on the dark area closes; clicks inside do not.
		overlay.addEventListener('click', function (e)
		{
			if (e.target === overlay) { closeModal(); }
		});
		document.body.appendChild(overlay);
		document.addEventListener('keydown', onKeydown);
	}

	function onScan()
	{
		var c = cfg();
		if (!c) { return; }

		var known = c.known || {};
		var seen = {};
		var items = [];

		// Server-side list first (includes HttpOnly cookies PHP can see),
		// then anything else document.cookie reports.
		((c.cookies || []).concat(jsCookieNames())).forEach(function (name)
		{
			if (!name || seen[name]) { return; }
			seen[name] = true;
			items.push({name: name, known: matchKnown(name, known), exists: alreadyListed(name)});
		});

		openModal(items);
	}

	/* ------------------------------------------------------------------ */
	/* Button placement                                                     */
	/* ------------------------------------------------------------------ */

	function placeButton()
	{
		var c = cfg();
		if (!c) { return; } // settings blob not here; nothing to do

		// The Cookie Lists tab pane (e107 renders numeric tab keys as
		// #tab-N); fall back to the top of the settings form.
		var target = document.getElementById('tab-1');
		if (!target)
		{
			var forms = document.querySelectorAll("form[id$='-form']");
			target = forms.length ? forms[forms.length - 1] : document.body;
		}

		var i18n = c.i18n || {};

		// Preferred: a row inside the settings table (table.table.adminform),
		// exactly like the other fields - explanation on the left, the button
		// on the right. e107 renders each pref as <tr><td>label</td><td>
		// control</td></tr>, so we prepend one identical row.
		var tables = target.querySelectorAll ? target.querySelectorAll('table') : [];
		var table = null;
		for (var i = 0; i < tables.length; i++)
		{
			if (String(tables[i].className || '').indexOf('adminform') !== -1)
			{
				table = tables[i];
				break;
			}
		}

		if (table)
		{
			var tr = document.createElement('tr');

			var left = document.createElement('td');
			left.appendChild(el('span', null, i18n.title || ''));
			if (i18n.intro)
			{
				left.appendChild(el('div', 'ccs-desc', i18n.intro));
			}
			tr.appendChild(left);

			var right = document.createElement('td');
			var rowBtn = el('button', 'ccs-btn', i18n.button || 'Scan cookies');
			rowBtn.type = 'button';
			rowBtn.addEventListener('click', onScan);
			right.appendChild(rowBtn);
			tr.appendChild(right);

			// First row of the table; the reference row lives in <tbody>, so
			// insert relative to ITS parent (insertBefore across parents throws).
			var rows = table.querySelectorAll('tr');
			if (rows.length && rows[0].parentNode)
			{
				rows[0].parentNode.insertBefore(tr, rows[0]);
			}
			else
			{
				table.appendChild(tr);
			}
			return;
		}

		// Fallback: a simple bar above the pane content.
		var bar = el('div', 'ccs-bar');
		var btn = el('button', 'ccs-btn', i18n.button || 'Scan cookies');
		btn.type = 'button';
		btn.addEventListener('click', onScan);
		bar.appendChild(btn);

		if (target.insertBefore) { target.insertBefore(bar, target.firstChild); }
		else { target.appendChild(bar); }
	}

	if (document.readyState === 'loading')
	{
		document.addEventListener('DOMContentLoaded', placeButton);
	}
	else
	{
		placeButton();
	}
})(window, document);