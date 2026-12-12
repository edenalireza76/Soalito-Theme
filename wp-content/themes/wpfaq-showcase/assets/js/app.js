/**
 * Soalito Landing 4.0 — front-end behaviour (no dependencies).
 */
(function () {
	'use strict';

	var doc = document;
	var root = doc.documentElement;
	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var $ = function (sel, ctx) { return (ctx || doc).querySelector(sel); };
	var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || doc).querySelectorAll(sel)); };
	var faDigits = function (s) { return String(s).replace(/\d/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'[d]; }); };

	/* ------------------------------------------------------------------
	 * Reveal on scroll
	 * ------------------------------------------------------------------ */
	if ('IntersectionObserver' in window && !reduceMotion && doc.body.classList.contains('has-reveal')) {
		root.classList.add('reveal-ready');
		var revealIO = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) {
				if (e.isIntersecting) {
					e.target.classList.add('is-in');
					revealIO.unobserve(e.target);
				}
			});
		}, { rootMargin: '0px 0px -10% 0px', threshold: 0.12 });
		$$('[data-reveal], [data-inview]').forEach(function (el) { revealIO.observe(el); });
	}

	/* ------------------------------------------------------------------
	 * Parallax: elements with data-parallax="speed" drift as they cross
	 * the viewport. Uses the `translate` property so their own transform
	 * animations (bob, tilt) keep running.
	 * ------------------------------------------------------------------ */
	var parallaxEls = reduceMotion ? [] : $$('[data-parallax]');
	var parallaxTick = false;
	function runParallax() {
		var vh = window.innerHeight;
		parallaxEls.forEach(function (el) {
			var r = el.getBoundingClientRect();
			if (r.bottom < -200 || r.top > vh + 200) return;
			var speed = parseFloat(el.getAttribute('data-parallax')) || 0;
			var offset = (r.top + r.height / 2 - vh / 2) * speed;
			el.style.translate = '0 ' + offset.toFixed(1) + 'px';
		});
		parallaxTick = false;
	}
	if (parallaxEls.length) {
		window.addEventListener('scroll', function () {
			if (!parallaxTick) { parallaxTick = true; window.requestAnimationFrame(runParallax); }
		}, { passive: true });
		window.addEventListener('resize', runParallax);
		runParallax();
	}

	/* ------------------------------------------------------------------
	 * Scroll-driven UI: header, progress, back-to-top, mobile bar
	 * ------------------------------------------------------------------ */
	var header = $('[data-header]');
	var progress = $('[data-progress]');
	var toTop = $('[data-to-top]');
	var mobileBar = $('[data-mobile-bar]');
	var topOffset = toTop ? parseInt(toTop.getAttribute('data-offset'), 10) || 600 : 600;
	var hideBarFor = $$('#pricing, #cta, .site-footer');
	var barBlocked = false;

	if (mobileBar && 'IntersectionObserver' in window && hideBarFor.length) {
		// Hide the sticky buy bar while a buy button is already on screen.
		var blockers = new Set();
		var barIO = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) {
				if (e.isIntersecting) blockers.add(e.target); else blockers.delete(e.target);
			});
			barBlocked = blockers.size > 0;
			onScroll();
		}, { threshold: 0.15 });
		hideBarFor.forEach(function (el) { barIO.observe(el); });
	}

	var ticking = false;
	function onScroll() {
		var y = window.scrollY || window.pageYOffset;
		var max = Math.max(1, root.scrollHeight - window.innerHeight);
		var ratio = Math.min(1, y / max);
		if (header) header.classList.toggle('is-scrolled', y > 8);
		if (progress) progress.style.transform = 'scaleX(' + ratio + ')';
		if (toTop) {
			toTop.classList.toggle('is-visible', y > topOffset);
			toTop.style.setProperty('--p', (ratio * 100).toFixed(1));
		}
		if (mobileBar) mobileBar.classList.toggle('is-visible', y > 640 && !barBlocked);
		ticking = false;
	}
	window.addEventListener('scroll', function () {
		if (!ticking) { ticking = true; window.requestAnimationFrame(onScroll); }
	}, { passive: true });
	onScroll();

	if (toTop) {
		toTop.addEventListener('click', function () {
			window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
			var skip = $('.skip-link');
			if (skip) skip.focus({ preventScroll: true });
		});
	}

	/* ------------------------------------------------------------------
	 * Mobile drawer
	 * ------------------------------------------------------------------ */
	var drawer = $('[data-drawer]');
	var navToggle = $('[data-nav-toggle]');
	function setDrawer(open) {
		if (!drawer || !navToggle) return;
		drawer.hidden = !open;
		navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		doc.body.style.overflow = open ? 'hidden' : '';
		if (open) {
			var first = $('a, button', drawer);
			if (first) first.focus();
		} else {
			navToggle.focus();
		}
	}
	if (drawer && navToggle) {
		navToggle.addEventListener('click', function () { setDrawer(true); });
		drawer.addEventListener('click', function (e) {
			if (e.target === drawer || e.target.closest('[data-nav-close]') || e.target.closest('a')) setDrawer(false);
		});
		doc.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && !drawer.hidden) setDrawer(false);
		});
	}

	/* ------------------------------------------------------------------
	 * Scrollspy for the header nav
	 * ------------------------------------------------------------------ */
	var navLinks = $$('.nav a[href^="#"]');
	if (navLinks.length && 'IntersectionObserver' in window) {
		var map = {};
		navLinks.forEach(function (a) {
			var t = doc.getElementById(a.getAttribute('href').slice(1));
			if (t) map[t.id] = a;
		});
		var spyIO = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) {
				if (e.isIntersecting && map[e.target.id]) {
					navLinks.forEach(function (a) { a.classList.remove('is-current'); });
					map[e.target.id].classList.add('is-current');
				}
			});
		}, { rootMargin: '-45% 0px -50% 0px' });
		Object.keys(map).forEach(function (id) { spyIO.observe(doc.getElementById(id)); });
	}

	/* ------------------------------------------------------------------
	 * FAQ accordion (the plugin's behaviour: single/multiple, keyboard,
	 * live search with highlight, expand all, hash deep-link)
	 * ------------------------------------------------------------------ */
	function escapeRe(s) { return s.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'); }

	function highlight(el, term) {
		if (!el.hasAttribute('data-orig')) el.setAttribute('data-orig', el.innerHTML);
		el.innerHTML = el.getAttribute('data-orig');
		if (!term) return;
		var re = new RegExp(escapeRe(term), 'gi');
		var walker = doc.createTreeWalker(el, NodeFilter.SHOW_TEXT, null);
		var nodes = [];
		while (walker.nextNode()) nodes.push(walker.currentNode);
		nodes.forEach(function (node) {
			if (!re.test(node.nodeValue)) return;
			re.lastIndex = 0;
			var frag = doc.createDocumentFragment();
			var last = 0;
			node.nodeValue.replace(re, function (m, idx) {
				frag.appendChild(doc.createTextNode(node.nodeValue.slice(last, idx)));
				var mark = doc.createElement('mark');
				mark.textContent = m;
				frag.appendChild(mark);
				last = idx + m.length;
			});
			frag.appendChild(doc.createTextNode(node.nodeValue.slice(last)));
			node.parentNode.replaceChild(frag, node);
		});
	}

	function initFaq(box) {
		if (box.__sq) return box.__sq;
		var api = {};
		var items = function () { return $$('.sq__item', box); };
		var buttons = function () { return $$('.sq__item:not([hidden]) .sq__q', box); };

		function setOpen(item, open) {
			item.classList.toggle('is-open', open);
			$('.sq__q', item).setAttribute('aria-expanded', open ? 'true' : 'false');
		}
		function toggle(item) {
			var willOpen = !item.classList.contains('is-open');
			if (willOpen && !box.hasAttribute('data-multiple')) {
				items().forEach(function (it) { if (it !== item) setOpen(it, false); });
			}
			setOpen(item, willOpen);
			syncAll();
		}
		var allBtn = $('[data-sq-all]', box);
		function syncAll() {
			if (!allBtn) return;
			var visible = items().filter(function (i) { return !i.hidden; });
			var allOpen = visible.length && visible.every(function (i) { return i.classList.contains('is-open'); });
			allBtn.textContent = allOpen ? 'بستن همه' : 'باز کردن همه';
			allBtn.setAttribute('aria-pressed', allOpen ? 'true' : 'false');
		}

		box.addEventListener('click', function (e) {
			var q = e.target.closest('.sq__q');
			if (q && box.contains(q)) toggle(q.closest('.sq__item'));
		});
		box.addEventListener('keydown', function (e) {
			if (!e.target.classList || !e.target.classList.contains('sq__q')) return;
			var list = buttons();
			var i = list.indexOf(e.target);
			var next = null;
			if (e.key === 'ArrowDown') next = list[(i + 1) % list.length];
			else if (e.key === 'ArrowUp') next = list[(i - 1 + list.length) % list.length];
			else if (e.key === 'Home') next = list[0];
			else if (e.key === 'End') next = list[list.length - 1];
			if (next) { e.preventDefault(); next.focus(); }
		});

		if (allBtn) {
			allBtn.addEventListener('click', function () {
				var visible = items().filter(function (i) { return !i.hidden; });
				var open = !visible.every(function (i) { return i.classList.contains('is-open'); });
				if (open) box.setAttribute('data-multiple', '');
				visible.forEach(function (it) { setOpen(it, open); });
				syncAll();
			});
		}

		var search = $('[data-sq-search]', box);
		var empty = $('.sq__empty', box);
		if (search) {
			search.addEventListener('input', function () {
				var term = search.value.trim();
				var low = term.toLowerCase();
				var shown = 0;
				items().forEach(function (it) {
					var qt = $('.sq__qt', it);
					var ap = $('.sq__ap', it);
					if (!qt.hasAttribute('data-orig')) qt.setAttribute('data-orig', qt.innerHTML);
					if (!ap.hasAttribute('data-orig')) ap.setAttribute('data-orig', ap.innerHTML);
					var hit = !low || (qt.textContent + ' ' + ap.textContent).toLowerCase().indexOf(low) !== -1;
					it.hidden = !hit;
					highlight(qt, hit ? term : '');
					highlight(ap, hit ? term : '');
					if (hit) shown++;
					if (hit && low && ap.textContent.toLowerCase().indexOf(low) !== -1) setOpen(it, true);
				});
				if (empty) empty.hidden = shown > 0;
				syncAll();
			});
		}

		api.reset = function () {
			if (search) { search.value = ''; search.dispatchEvent(new Event('input')); }
			items().forEach(function (it, i) { setOpen(it, i === 0); });
			syncAll();
		};
		box.classList.add('is-ready');
		syncAll();
		box.__sq = api;
		return api;
	}
	$$('[data-sq]').forEach(initFaq);

	function openFromHash() {
		var id = decodeURIComponent(location.hash.slice(1));
		if (!id) return;
		var item = doc.getElementById(id);
		if (item && item.classList.contains('sq__item')) {
			var box = item.closest('[data-sq]');
			if (box && !box.hasAttribute('data-multiple')) {
				$$('.sq__item', box).forEach(function (it) { it.classList.remove('is-open'); $('.sq__q', it).setAttribute('aria-expanded', 'false'); });
			}
			item.classList.add('is-open');
			$('.sq__q', item).setAttribute('aria-expanded', 'true');
			item.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
			$('.sq__q', item).focus({ preventScroll: true });
		}
	}
	window.addEventListener('hashchange', openFromHash);
	openFromHash();

	/* ------------------------------------------------------------------
	 * Helpers for class-based variant switching
	 * ------------------------------------------------------------------ */
	function swapClass(el, prefix, value) {
		el.className = el.className.split(/\s+/).filter(function (c) { return c.indexOf(prefix) !== 0; }).join(' ') + ' ' + prefix + value;
	}
	function pressInGroup(btn, attr) {
		var group = btn.parentNode;
		$$('[' + attr + ']', group).forEach(function (b) {
			var on = b === btn;
			b.classList.toggle('is-active', on);
			if (b.hasAttribute('role')) b.setAttribute('aria-checked', on ? 'true' : 'false');
			if (b.hasAttribute('aria-pressed')) b.setAttribute('aria-pressed', on ? 'true' : 'false');
		});
	}
	function radioKeys(group, attr) {
		group.addEventListener('keydown', function (e) {
			var list = $$('[' + attr + ']', group);
			var i = list.indexOf(doc.activeElement);
			if (i < 0) return;
			var dir = 0;
			if (e.key === 'ArrowLeft' || e.key === 'ArrowDown') dir = 1;
			if (e.key === 'ArrowRight' || e.key === 'ArrowUp') dir = -1;
			if (!dir) return;
			e.preventDefault();
			var n = list[(i + dir + list.length) % list.length];
			n.focus();
			n.click();
		});
	}

	/* ------------------------------------------------------------------
	 * Hero demo: scheme swatches
	 * ------------------------------------------------------------------ */
	var heroDemo = $('[data-hero-demo]');
	if (heroDemo) {
		var heroFaq = $('[data-sq]', heroDemo);
		$$('[data-hero-scheme]', heroDemo).forEach(function (b) {
			b.addEventListener('click', function () {
				pressInGroup(b, 'data-hero-scheme');
				if (heroFaq) swapClass(heroFaq, 'sq-scheme--', b.getAttribute('data-hero-scheme'));
			});
		});
	}

	/* ------------------------------------------------------------------
	 * Style lab (showcase)
	 * ------------------------------------------------------------------ */
	var lab = $('[data-lab]');
	if (lab) {
		var faq = $('[data-lab-canvas] [data-sq]', lab);
		var stage = $('.lab__stage', lab);
		var state = {
			style: lab.getAttribute('data-skin'),
			scheme: lab.getAttribute('data-scheme'),
			size: 'md',
			icon: 'chevron',
			search: false,
			multiple: false
		};
		var codeEl = $('[data-lab-code]', lab);

		function renderCode() {
			if (!codeEl) return;
			var parts = ['[wpfaq id="123"', 'style="' + state.style + '"', 'scheme="' + state.scheme + '"'];
			if (state.size !== 'md') parts.push('size="' + state.size + '"');
			if (state.icon !== 'chevron') parts.push('icon="' + state.icon + '"');
			if (state.search) parts.push('search="1"');
			if (state.multiple) parts.push('multiple="1"');
			codeEl.textContent = parts.join(' ') + ']';
		}
		function replay() {
			if (!faq || reduceMotion) return;
			faq.style.animation = 'none';
			void faq.offsetWidth;
			faq.style.animation = '';
		}
		// Search starts hidden in the lab until toggled.
		var tools = faq ? $('.sq__tools', faq) : null;
		if (tools) tools.hidden = true;

		$$('[data-style]', lab).forEach(function (btn) {
			btn.addEventListener('click', function () {
				pressInGroup(btn, 'data-style');
				state.style = btn.getAttribute('data-style');
				swapClass(faq, 'sq--', state.style);
				var t = $('strong', btn).textContent;
				var d = $('small', btn).textContent;
				$('[data-lab-style-name]', lab).textContent = t;
				$('[data-lab-style-desc]', lab).textContent = d;
				var c = $('[data-lab-count]', lab);
				if (c) c.textContent = btn.getAttribute('data-index');
				if (state.style === 'dark') {
					var darkBtn = $('.seg--mini [data-bg="dark"]', lab);
					if (darkBtn && stage.getAttribute('data-bg') === 'white') darkBtn.click();
				}
				replay();
				renderCode();
			});
		});
		radioKeys($('.lab__style-list', lab), 'data-style');

		$$('.ctrl__swatches [data-scheme]', lab).forEach(function (btn) {
			btn.addEventListener('click', function () {
				pressInGroup(btn, 'data-scheme');
				state.scheme = btn.getAttribute('data-scheme');
				swapClass(faq, 'sq-scheme--', state.scheme);
				$('[data-lab-scheme-name]', lab).textContent = btn.getAttribute('data-name');
				renderCode();
			});
		});
		radioKeys($('.ctrl__swatches', lab), 'data-scheme');

		$$('.lab__controls [data-size]', lab).forEach(function (btn) {
			btn.addEventListener('click', function () {
				pressInGroup(btn, 'data-size');
				state.size = btn.getAttribute('data-size');
				swapClass(faq, 'sq-size--', state.size);
				renderCode();
			});
		});
		$$('.lab__controls [data-icon]', lab).forEach(function (btn) {
			btn.addEventListener('click', function () {
				pressInGroup(btn, 'data-icon');
				state.icon = btn.getAttribute('data-icon');
				swapClass(faq, 'sq-icon--', state.icon);
				renderCode();
			});
		});
		$$('.seg--mini [data-bg]', lab).forEach(function (btn) {
			btn.addEventListener('click', function () {
				pressInGroup(btn, 'data-bg');
				stage.setAttribute('data-bg', btn.getAttribute('data-bg'));
			});
		});
		$$('.seg', lab).forEach(function (seg) {
			var attr = seg.querySelector('[data-size]') ? 'data-size' : seg.querySelector('[data-icon]') ? 'data-icon' : 'data-bg';
			radioKeys(seg, attr);
		});

		$$('[data-lab-toggle]', lab).forEach(function (input) {
			input.addEventListener('change', function () {
				var k = input.getAttribute('data-lab-toggle');
				if (k === 'search') {
					state.search = input.checked;
					if (tools) tools.hidden = !input.checked;
					if (!input.checked && faq.__sq) faq.__sq.reset();
				} else if (k === 'multiple') {
					state.multiple = input.checked;
					if (input.checked) faq.setAttribute('data-multiple', '');
					else { faq.removeAttribute('data-multiple'); faq.__sq && faq.__sq.reset(); }
				} else if (k === 'ltr') {
					faq.setAttribute('dir', input.checked ? 'ltr' : 'rtl');
				}
				renderCode();
			});
		});
		renderCode();
	}

	/* ------------------------------------------------------------------
	 * Tabs (WAI-ARIA, RTL arrow keys)
	 * ------------------------------------------------------------------ */
	$$('[data-tabs]').forEach(function (tabs) {
		var list = $$('[role="tab"]', tabs);
		function select(tab, focus) {
			list.forEach(function (t) {
				var on = t === tab;
				t.classList.toggle('is-active', on);
				t.setAttribute('aria-selected', on ? 'true' : 'false');
				t.tabIndex = on ? 0 : -1;
				var panel = doc.getElementById(t.getAttribute('aria-controls'));
				if (panel) panel.hidden = !on;
			});
			if (focus) tab.focus();
			tab.scrollIntoView({ block: 'nearest', inline: 'nearest', behavior: reduceMotion ? 'auto' : 'smooth' });
		}
		list.forEach(function (t, i) {
			t.addEventListener('click', function () { select(t); });
			t.addEventListener('keydown', function (e) {
				var n = null;
				if (e.key === 'ArrowLeft') n = list[(i + 1) % list.length];
				if (e.key === 'ArrowRight') n = list[(i - 1 + list.length) % list.length];
				if (e.key === 'Home') n = list[0];
				if (e.key === 'End') n = list[list.length - 1];
				if (n) { e.preventDefault(); select(n, true); }
			});
		});
	});

	/* ------------------------------------------------------------------
	 * Copy buttons
	 * ------------------------------------------------------------------ */
	$$('[data-copy-from]').forEach(function (btn) {
		var label = $('span', btn);
		var original = label ? label.textContent : '';
		btn.addEventListener('click', function () {
			var src = $(btn.getAttribute('data-copy-from'));
			if (!src) return;
			// innerText keeps one line per code line (lines are block spans).
			var text = (src.innerText || src.textContent).replace(/\n{2,}/g, '\n');
			var done = function () {
				btn.classList.add('is-done');
				if (label) label.textContent = 'کپی شد';
				setTimeout(function () { btn.classList.remove('is-done'); if (label) label.textContent = original; }, 1600);
			};
			if (navigator.clipboard && window.isSecureContext) {
				navigator.clipboard.writeText(text).then(done, fallback);
			} else {
				fallback();
			}
			function fallback() {
				var ta = doc.createElement('textarea');
				ta.value = text;
				ta.setAttribute('readonly', '');
				ta.style.position = 'fixed';
				ta.style.opacity = '0';
				doc.body.appendChild(ta);
				ta.select();
				try { doc.execCommand('copy'); done(); } catch (err) { /* ignore */ }
				doc.body.removeChild(ta);
			}
		});
	});

	/* ------------------------------------------------------------------
	 * Counters (Persian digits)
	 * ------------------------------------------------------------------ */
	var counters = $$('[data-count]');
	if (counters.length && 'IntersectionObserver' in window && !reduceMotion) {
		var countIO = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) {
				if (!e.isIntersecting) return;
				countIO.unobserve(e.target);
				var el = e.target;
				var target = parseFloat(el.getAttribute('data-count'));
				if (!target || isNaN(target)) return;
				var finalText = el.textContent;
				var start = null;
				var dur = 1100;
				function step(ts) {
					if (!start) start = ts;
					var p = Math.min(1, (ts - start) / dur);
					var eased = 1 - Math.pow(1 - p, 3);
					el.textContent = faDigits(Math.round(target * eased));
					if (p < 1) window.requestAnimationFrame(step);
					else el.textContent = finalText;
				}
				window.requestAnimationFrame(step);
			});
		}, { threshold: 0.6 });
		counters.forEach(function (c) { countIO.observe(c); });
	}
})();
