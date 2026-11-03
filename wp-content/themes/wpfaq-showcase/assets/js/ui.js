/**
 * Sovalito UI layer — header, scroll reveal, parallax, scroll-spy, custom cursor.
 * Vanilla JS, no dependencies. Everything degrades to plain, fully visible HTML.
 */
(function () {
	'use strict';

	var doc = document;
	var root = doc.documentElement;
	var win = window;
	var mq = function (q) { return win.matchMedia ? win.matchMedia(q) : { matches: false, addEventListener: function () {} }; };
	var reduce = mq('(prefers-reduced-motion: reduce)');
	var fine = mq('(hover: hover) and (pointer: fine)');
	var wide = mq('(min-width: 768px)');

	function listen(query, fn) {
		if (query.addEventListener) query.addEventListener('change', fn);
		else if (query.addListener) query.addListener(fn);
	}

	/* ------------------------------------------------------------------
	 * Header: sticky state, mobile drawer
	 * ---------------------------------------------------------------- */
	function initHeader() {
		var header = doc.querySelector('[data-header]');
		if (!header) return;

		var toggle = header.querySelector('[data-nav-toggle]');
		var nav = header.querySelector('.site-nav');

		function setOpen(open) {
			header.classList.toggle('is-open', open);
			if (!toggle) return;
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			toggle.setAttribute('aria-label', open ? 'بستن منو' : 'باز کردن منو');
		}

		if (toggle) {
			toggle.addEventListener('click', function () { setOpen(!header.classList.contains('is-open')); });
		}
		if (nav) {
			nav.addEventListener('click', function (e) { if (e.target.closest('a')) setOpen(false); });
		}
		doc.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && header.classList.contains('is-open')) {
				setOpen(false);
				if (toggle) toggle.focus();
			}
		});
		doc.addEventListener('click', function (e) {
			if (header.classList.contains('is-open') && !header.contains(e.target)) setOpen(false);
		});
		listen(wide, function () { setOpen(false); });

		var stuck = false;
		function onScroll() {
			var next = (win.pageYOffset || root.scrollTop) > 8;
			if (next !== stuck) {
				stuck = next;
				header.classList.toggle('is-stuck', stuck);
			}
		}
		win.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	}

	/* ------------------------------------------------------------------
	 * Scroll-spy: mark the nav link of the section being read
	 * ---------------------------------------------------------------- */
	function initSpy() {
		if (!('IntersectionObserver' in win)) return;

		var links = [];
		[].slice.call(doc.querySelectorAll('.site-nav a')).forEach(function (a) {
			try {
				var url = new URL(a.href, win.location.href);
				if (url.hash.length > 1 && url.pathname === win.location.pathname) {
					links.push({ a: a, id: url.hash.slice(1) });
				}
			} catch (err) { /* ignore malformed hrefs */ }
		});
		if (!links.length) return;

		function setActive(id) {
			links.forEach(function (l) {
				if (l.id === id) l.a.setAttribute('aria-current', 'true');
				else if (l.a.getAttribute('aria-current') === 'true') l.a.removeAttribute('aria-current');
			});
		}

		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) setActive(entry.target.id);
			});
		}, { rootMargin: '-40% 0px -55% 0px' });

		[].slice.call(doc.querySelectorAll('main section[id]')).forEach(function (section) {
			observer.observe(section);
		});
	}

	/* ------------------------------------------------------------------
	 * Scroll reveal (opacity + transform only)
	 * ---------------------------------------------------------------- */
	function initReveal() {
		var items = [].slice.call(doc.querySelectorAll('[data-reveal]'));
		if (!items.length || reduce.matches || !('IntersectionObserver' in win)) return;

		[].slice.call(doc.querySelectorAll('[data-stagger]')).forEach(function (group) {
			var kids = [].slice.call(group.children).filter(function (c) { return c.hasAttribute('data-reveal'); });
			kids.forEach(function (kid, i) { kid.style.setProperty('--i', i); });
		});

		var vh = win.innerHeight || 800;
		var pending = items.filter(function (el) {
			// Anything already on screen at load needs no entrance: avoids a hide-then-show flash.
			if (el.getBoundingClientRect().top < vh * 0.9) {
				el.removeAttribute('data-reveal');
				return false;
			}
			return true;
		});

		root.classList.add('sov-ui');

		function finish(el) {
			el.removeAttribute('data-reveal');
			el.classList.remove('is-in');
			el.style.removeProperty('--i');
		}

		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (!entry.isIntersecting) return;
				var el = entry.target;
				observer.unobserve(el);
				el.classList.add('is-in');
				var done = false;
				var end = function () { if (!done) { done = true; finish(el); } };
				el.addEventListener('transitionend', function (e) { if (e.target === el && e.propertyName === 'opacity') end(); });
				win.setTimeout(end, 1600);
			});
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.1 });

		pending.forEach(function (el) { observer.observe(el); });
	}

	/* ------------------------------------------------------------------
	 * Parallax: a few decorative layers, desktop only
	 * ---------------------------------------------------------------- */
	function initParallax() {
		if (reduce.matches || !wide.matches || !('IntersectionObserver' in win)) return;

		var layers = [].slice.call(doc.querySelectorAll('[data-parallax]')).map(function (el) {
			return { el: el, speed: parseFloat(el.getAttribute('data-parallax')) || 0, host: el.parentElement, visible: false };
		});
		if (!layers.length) return;

		var visibility = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				layers.forEach(function (l) { if (l.host === entry.target) l.visible = entry.isIntersecting; });
			});
			request();
		}, { rootMargin: '120px 0px' });
		layers.forEach(function (l) { visibility.observe(l.host); });

		var queued = false;
		function request() {
			if (queued) return;
			queued = true;
			win.requestAnimationFrame(frame);
		}
		function frame() {
			queued = false;
			var half = (win.innerHeight || 800) / 2;
			layers.forEach(function (l) {
				if (!l.visible) return;
				var r = l.host.getBoundingClientRect();
				var offset = r.top + r.height / 2 - half;
				l.el.style.transform = 'translate3d(0,' + (-offset * l.speed).toFixed(1) + 'px,0)';
			});
		}

		win.addEventListener('scroll', request, { passive: true });
		win.addEventListener('resize', request);
		frame();
	}

	/* ------------------------------------------------------------------
	 * Custom cursor
	 *  - dot: exact pointer position
	 *  - ring: eases behind the dot, wraps controls, spotlights surfaces
	 *  - magnetic pull on [data-magnetic] controls
	 * Created only for fine pointers; never blocks events (pointer-events:none).
	 * ---------------------------------------------------------------- */
	function initCursor() {
		if (!fine.matches || reduce.matches) return;

		var el = doc.createElement('div');
		el.className = 'cursor';
		el.setAttribute('aria-hidden', 'true');
		el.innerHTML = '<span class="cursor__ring"></span><span class="cursor__dot"></span>';
		doc.body.appendChild(el);
		var ring = el.firstChild;
		var dot = el.lastChild;

		var SNAP = 'a[href],button,[role="button"],summary,label[for]';
		var TEXT = 'input,textarea,select,[contenteditable="true"]';

		var mx = -100, my = -100;   // pointer
		var rx = -100, ry = -100;   // ring (eased)
		var scale = 1, scaleTarget = 1;
		var snapEl = null, magnet = null;
		var raf = 0, active = false;

		function reset(m) {
			m.style.removeProperty('--mx');
			m.style.removeProperty('--my');
			m.classList.remove('is-pulled');
		}

		function describe(target) {
			if (!target || !target.closest) return;

			var isText = !!target.closest(TEXT);
			el.classList.toggle('is-text', isText);
			el.classList.toggle('is-dark', !!target.closest('[data-cursor-theme="dark"],[data-style="dark"]'));

			var snap = isText ? null : target.closest(SNAP);
			var surface = !snap && !isText && !!target.closest('[data-cursor="surface"]');

			if (snap) {
				var r = snap.getBoundingClientRect();
				if (r.width > 360 || r.height > 96) { // big rows (accordion, nav drawer): spotlight, don't morph
					surface = true;
					snap = null;
				}
			}

			snapEl = snap;
			el.classList.toggle('is-snap', !!snap);
			el.classList.toggle('is-surface', surface);

			if (snap) {
				var box = snap.getBoundingClientRect();
				var radius = parseFloat(win.getComputedStyle(snap).borderTopLeftRadius) || 0;
				ring.style.width = (box.width + 12) + 'px';
				ring.style.height = (box.height + 12) + 'px';
				ring.style.borderRadius = (radius + 6) + 'px';
			} else {
				ring.style.width = ring.style.height = ring.style.borderRadius = '';
			}
		}

		function tick() {
			var tx = mx, ty = my;
			if (snapEl) {
				var r = snapEl.getBoundingClientRect();
				var cx = r.left + r.width / 2, cy = r.top + r.height / 2;
				tx = cx + (mx - cx) * 0.14;
				ty = cy + (my - cy) * 0.14;
			}
			var k = snapEl ? 0.3 : 0.2;
			rx += (tx - rx) * k;
			ry += (ty - ry) * k;
			scale += (scaleTarget - scale) * 0.3;
			ring.style.transform = 'translate3d(' + rx.toFixed(1) + 'px,' + ry.toFixed(1) + 'px,0) scale(' + scale.toFixed(3) + ')';
			raf = win.requestAnimationFrame(tick);
		}

		function show() {
			if (active) return;
			active = true;
			root.classList.add('has-cursor');
			el.classList.add('is-visible');
			rx = mx; ry = my;
			raf = win.requestAnimationFrame(tick);
		}
		function hide() {
			if (!active) return;
			active = false;
			root.classList.remove('has-cursor');
			el.classList.remove('is-visible');
			win.cancelAnimationFrame(raf);
			if (magnet) { reset(magnet); magnet = null; }
		}

		doc.addEventListener('mousemove', function (e) {
			mx = e.clientX;
			my = e.clientY;
			dot.style.transform = 'translate3d(' + mx + 'px,' + my + 'px,0)';
			show();

			var m = e.target.closest ? e.target.closest('[data-magnetic]') : null;
			if (magnet && magnet !== m) { reset(magnet); magnet = null; }
			if (m) {
				var r = m.getBoundingClientRect();
				var dx = (mx - (r.left + r.width / 2)) * 0.22;
				var dy = (my - (r.top + r.height / 2)) * 0.28;
				m.style.setProperty('--mx', Math.max(-8, Math.min(8, dx)).toFixed(1) + 'px');
				m.style.setProperty('--my', Math.max(-6, Math.min(6, dy)).toFixed(1) + 'px');
				m.classList.add('is-pulled');
				magnet = m;
			}
		}, { passive: true });

		doc.addEventListener('mouseover', function (e) { describe(e.target); }, { passive: true });
		doc.addEventListener('mousedown', function () { scaleTarget = 0.84; });
		doc.addEventListener('mouseup', function () { scaleTarget = 1; });
		doc.documentElement.addEventListener('mouseleave', hide);
		win.addEventListener('blur', hide);
		doc.addEventListener('visibilitychange', function () { if (doc.hidden) hide(); });
		doc.addEventListener('scroll', function () { if (snapEl) describe(snapEl); }, { passive: true, capture: true });

		listen(fine, function () { if (!fine.matches) { hide(); el.remove(); } });
	}

	function boot() {
		initHeader();
		initSpy();
		initReveal();
		initParallax();
		initCursor();
	}

	if (doc.readyState === 'loading') doc.addEventListener('DOMContentLoaded', boot);
	else boot();
})();
