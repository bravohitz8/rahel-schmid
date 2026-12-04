/* Rahel Schmid – Navigation, Themen-Kacheln, Karte */
(function () {
	'use strict';

	/* Mobile Navigation */
	var toggle = document.querySelector('.nav-toggle');
	if (toggle) {
		toggle.addEventListener('click', function () {
			var open = document.body.classList.toggle('nav-open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && document.body.classList.contains('nav-open')) {
				document.body.classList.remove('nav-open');
				toggle.setAttribute('aria-expanded', 'false');
				toggle.focus();
			}
		});
	}

	/* Themen-Kacheln auf der Startseite: Klick zeigt das passende Feld */
	var tabs = Array.prototype.slice.call(document.querySelectorAll('.tile[role="tab"]'));
	function select(tab, focus) {
		tabs.forEach(function (t) {
			var on = t === tab;
			t.setAttribute('aria-selected', on ? 'true' : 'false');
			t.tabIndex = on ? 0 : -1;
			var panel = document.getElementById(t.getAttribute('aria-controls'));
			if (panel) { panel.hidden = !on; }
		});
		if (focus) { tab.focus(); }
	}
	tabs.forEach(function (tab, i) {
		tab.tabIndex = tab.getAttribute('aria-selected') === 'true' ? 0 : -1;
		tab.addEventListener('click', function () {
			select(tab, false);
			// Auf kleinen Bildschirmen zum Textfeld scrollen
			if (window.matchMedia('(max-width: 600px)').matches) {
				var panel = document.getElementById(tab.getAttribute('aria-controls'));
				if (panel) { panel.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
			}
		});
		tab.addEventListener('keydown', function (e) {
			var n = null;
			if (e.key === 'ArrowRight' || e.key === 'ArrowDown') { n = tabs[(i + 1) % tabs.length]; }
			if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') { n = tabs[(i - 1 + tabs.length) % tabs.length]; }
			if (e.key === 'Home') { n = tabs[0]; }
			if (e.key === 'End') { n = tabs[tabs.length - 1]; }
			if (n) { e.preventDefault(); select(n, true); }
		});
	});

	/* Angebot: aktiven Bereich in der Umschaltung markieren */
	var seg = Array.prototype.slice.call(document.querySelectorAll('.seg__item'));
	if (seg.length && 'IntersectionObserver' in window) {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (en.isIntersecting) {
					seg.forEach(function (a) { a.classList.toggle('is-active', a.getAttribute('href') === '#' + en.target.id); });
				}
			});
		}, { rootMargin: '-40% 0px -55% 0px' });
		seg.forEach(function (a) {
			var el = document.querySelector(a.getAttribute('href'));
			if (el) { io.observe(el); }
		});
	}

	/* Google-Karte erst nach Klick laden (Datenschutz) */
	document.querySelectorAll('.karte__load').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var box = btn.closest('.karte');
			if (!box || box.classList.contains('is-loaded')) { return; }
			var f = document.createElement('iframe');
			f.src = box.getAttribute('data-embed');
			f.title = 'Karte: Praxis Rahel Schmid';
			f.loading = 'lazy';
			f.referrerPolicy = 'no-referrer-when-downgrade';
			box.appendChild(f);
			box.classList.add('is-loaded');
		});
	});
})();
