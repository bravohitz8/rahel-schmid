/* Rahel Schmid – Live-Bearbeitung direkt auf der Webseite (nur für eingeloggte Redakteure) */
(function ($) {
	'use strict';
	if (!window.rsLive) { return; }

	var editing = false;
	var changes = {}; // key -> {scope,id,key,value}
	var bar, btnEdit, btnSave, btnCancel, info;

	function idOf(el) { return el.dataset.rsScope + ':' + el.dataset.rsId + ':' + el.dataset.rsKey; }

	/* HTML aus dem Editierfeld → Text mit *fett* und Zeilenumbrüchen */
	function serialize(el) {
		if (el.dataset.rsType !== 'rich') {
			return el.textContent.replace(/\s+/g, ' ').trim();
		}
		var clone = el.cloneNode(true);
		clone.querySelectorAll('b, strong').forEach(function (b) {
			var t = b.textContent;
			b.replaceWith(t.trim() ? '*' + t.trim() + '*' + (/\s$/.test(t) ? ' ' : '') : t);
		});
		clone.querySelectorAll('br').forEach(function (br) { br.replaceWith('\n'); });
		clone.querySelectorAll('li').forEach(function (d) { d.prepend('\n- '); });
		clone.querySelectorAll('ul').forEach(function (d) { d.prepend('\n'); });
		clone.querySelectorAll('div, p').forEach(function (d) { d.prepend('\n\n'); });
		return clone.textContent.replace(/ /g, ' ').replace(/[ \t]+\n/g, '\n').replace(/\n{3,}/g, '\n\n').trim();
	}

	function updateBar() {
		var n = Object.keys(changes).length;
		info.textContent = n ? (n === 1 ? '1 Änderung' : n + ' Änderungen') : 'Klicke auf einen Text oder ein Bild';
		btnSave.disabled = !n;
	}

	function track(el) {
		var k = idOf(el);
		var val = serialize(el);
		if (val === el.dataset.rsOrig) { delete changes[k]; } else {
			changes[k] = { scope: el.dataset.rsScope, id: +el.dataset.rsId, key: el.dataset.rsKey, value: val };
		}
		// gleiche Felder an anderer Stelle der Seite mitziehen
		document.querySelectorAll('.rs-live').forEach(function (other) {
			if (other !== el && idOf(other) === k && document.activeElement !== other) { other.innerHTML = el.innerHTML; }
		});
		updateBar();
	}

	function start() {
		editing = true;
		document.body.classList.add('rs-editing');
		document.querySelectorAll('.rs-live').forEach(function (el) {
			el.dataset.rsOrig = serialize(el);
			el.dataset.rsHtml = el.innerHTML;
			el.setAttribute('contenteditable', el.dataset.rsType === 'rich' ? 'true' : 'plaintext-only');
			el.setAttribute('spellcheck', 'true');
		});
		btnEdit.hidden = true; btnSave.hidden = false; btnCancel.hidden = false;
		updateBar();
	}

	function stop(restore) {
		editing = false;
		document.body.classList.remove('rs-editing');
		document.querySelectorAll('.rs-live').forEach(function (el) {
			el.removeAttribute('contenteditable');
			if (restore && el.dataset.rsHtml !== undefined) { el.innerHTML = el.dataset.rsHtml; }
		});
		if (restore) {
			document.querySelectorAll('[data-rs-img]').forEach(function (img) {
				if (img.dataset.rsOrigSrc) { img.src = img.dataset.rsOrigSrc; img.removeAttribute('srcset'); }
			});
		}
		changes = {};
		btnEdit.hidden = false; btnSave.hidden = true; btnCancel.hidden = true;
		info.textContent = '';
	}

	function save() {
		var items = Object.keys(changes).map(function (k) { return changes[k]; });
		if (!items.length) { return; }
		btnSave.disabled = true; btnSave.textContent = 'Speichert …';
		fetch(rsLive.url, {
			method: 'POST',
			credentials: 'same-origin',
			headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': rsLive.nonce },
			body: JSON.stringify({ items: items })
		}).then(function (r) {
			if (!r.ok) { throw new Error(r.status); }
			return r.json();
		}).then(function () {
			changes = {};
			btnSave.textContent = 'Gespeichert ✓';
			window.location.reload();
		}).catch(function () {
			btnSave.disabled = false; btnSave.textContent = 'Speichern';
			info.textContent = 'Speichern fehlgeschlagen – bitte erneut versuchen.';
		});
	}

	function pickImage(img) {
		var frame = wp.media({ title: 'Bild auswählen', multiple: false, library: { type: 'image' } });
		frame.on('select', function () {
			var a = frame.state().get('selection').first().toJSON();
			if (!img.dataset.rsOrigSrc) { img.dataset.rsOrigSrc = img.currentSrc || img.src; }
			img.removeAttribute('srcset');
			img.src = (a.sizes && a.sizes.large ? a.sizes.large.url : a.url);
			changes['img:' + idOf(img)] = { scope: img.dataset.rsScope, id: +img.dataset.rsId, key: img.dataset.rsKey, value: String(a.id) };
			updateBar();
		});
		frame.open();
	}

	$(function () {
		if (!document.querySelector('.rs-live, [data-rs-img]')) { return; }
		bar = $('<div class="rs-livebar" role="region" aria-label="Seite bearbeiten">' +
			'<span class="rs-livebar__info" aria-live="polite"></span>' +
			'<button type="button" class="rs-livebar__btn rs-livebar__cancel" hidden>Abbrechen</button>' +
			'<button type="button" class="rs-livebar__btn rs-livebar__save" hidden disabled>Speichern</button>' +
			'<button type="button" class="rs-livebar__btn rs-livebar__edit">✎ Seite bearbeiten</button>' +
			'</div>').appendTo(document.body)[0];
		info = bar.querySelector('.rs-livebar__info');
		btnEdit = bar.querySelector('.rs-livebar__edit');
		btnSave = bar.querySelector('.rs-livebar__save');
		btnCancel = bar.querySelector('.rs-livebar__cancel');

		btnEdit.addEventListener('click', start);
		btnSave.addEventListener('click', save);
		btnCancel.addEventListener('click', function () {
			if (!Object.keys(changes).length || window.confirm('Änderungen verwerfen?')) { stop(true); }
		});

		document.addEventListener('input', function (e) {
			var el = e.target.closest && e.target.closest('.rs-live');
			if (editing && el) { track(el); }
		});
		// Einzeilige Felder: Enter beendet die Eingabe
		document.addEventListener('keydown', function (e) {
			var el = e.target.closest && e.target.closest('.rs-live');
			if (!editing || !el) { return; }
			if (e.key === 'Enter' && el.dataset.rsType !== 'rich') { e.preventDefault(); el.blur(); }
			if (e.key === 'Escape') { el.blur(); }
		});
		// Einfügen nur als reiner Text
		document.addEventListener('paste', function (e) {
			var el = e.target.closest && e.target.closest('.rs-live');
			if (!editing || !el) { return; }
			e.preventDefault();
			var text = (e.clipboardData || window.clipboardData).getData('text/plain');
			document.execCommand('insertText', false, text);
		});
		// Im Bearbeiten-Modus: Links nicht öffnen, Bilder austauschen
		document.addEventListener('click', function (e) {
			if (!editing) { return; }
			var img = e.target.closest('[data-rs-img]');
			if (img) { e.preventDefault(); e.stopPropagation(); pickImage(img); return; }
			if (e.target.closest('.rs-livebar')) { return; }
			var link = e.target.closest('a, button:not(.rs-livebar__btn)');
			if (link) { e.preventDefault(); }
		}, true);
		window.addEventListener('beforeunload', function (e) {
			if (editing && Object.keys(changes).length) { e.preventDefault(); e.returnValue = ''; }
		});
	});
})(jQuery);
