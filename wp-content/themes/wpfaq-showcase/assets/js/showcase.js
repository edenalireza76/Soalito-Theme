/**
 * Sovalito showcase — hero slider and the interactive FAQ style gallery.
 * Depends on faq.js (window.MoghimWPSovalitoFAQ) for the accordion behaviour.
 */
(function () {
	'use strict';

	var doc = document;
	var reduce = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : { matches: false };

	/* ====================================================================
	 * Hero slider — advance is driven by the CSS progress animation, so
	 * pausing, reduced motion and tab visibility all "just work".
	 * ================================================================== */
	function initSlider() {
		var root = doc.querySelector('[data-sov-slider]');
		if (!root) return;

		var shell = root.closest('.win') || root.parentNode;
		var ctrl = shell.querySelector('.slider-ctrl');
		var slides = [].slice.call(root.querySelectorAll('.slide'));
		var dots = [].slice.call(shell.querySelectorAll('[data-slide-dot]'));
		var prev = shell.querySelector('[data-slide-prev]');
		var next = shell.querySelector('[data-slide-next]');
		var toggle = shell.querySelector('[data-slide-toggle]');
		if (slides.length < 2 || !ctrl) return;

		var index = 0;
		var stopped = !!reduce.matches; // no autoplay for people who asked for less motion
		var rtl = window.getComputedStyle(root).direction === 'rtl';

		function setStopped(value) {
			stopped = value;
			ctrl.classList.toggle('is-stopped', stopped);
			if (toggle) toggle.setAttribute('aria-label', stopped ? 'پخش خودکار اسلاید‌ها' : 'توقف نمایش خودکار');
			root.setAttribute('aria-live', stopped ? 'polite' : 'off');
		}

		function show(n) {
			index = (n % slides.length + slides.length) % slides.length;
			slides.forEach(function (slide, i) {
				var on = i === index;
				slide.classList.toggle('is-active', on);
				slide.setAttribute('aria-hidden', on ? 'false' : 'true');
			});
			dots.forEach(function (dot, i) {
				var on = i === index;
				dot.classList.toggle('is-active', on);
				if (on) dot.setAttribute('aria-current', 'true'); else dot.removeAttribute('aria-current');
			});
		}

		function restart() { // replay the progress bar of the current slide
			var dot = dots[index];
			if (!dot) return;
			dot.classList.remove('is-active');
			void dot.offsetWidth;
			dot.classList.add('is-active');
		}

		ctrl.addEventListener('animationend', function (e) {
			if (e.animationName === 'sov-progress' && !stopped) show(index + 1);
		});

		if (prev) prev.addEventListener('click', function () { show(index - 1); });
		if (next) next.addEventListener('click', function () { show(index + 1); });
		dots.forEach(function (dot) {
			dot.addEventListener('click', function () {
				var n = parseInt(dot.getAttribute('data-slide-dot'), 10);
				if (!isNaN(n)) show(n);
			});
		});
		if (toggle) {
			toggle.addEventListener('click', function () {
				setStopped(!stopped);
				if (!stopped) restart();
			});
		}

		// Hold while the user is interacting (WCAG 2.2.2) or while the hero is off-screen.
		var holds = { hover: false, focus: false, offscreen: false };
		function applyHold() { ctrl.classList.toggle('is-held', holds.hover || holds.focus || holds.offscreen); }
		shell.addEventListener('mouseenter', function () { holds.hover = true; applyHold(); });
		shell.addEventListener('mouseleave', function () { holds.hover = false; applyHold(); });
		shell.addEventListener('focusin', function () { holds.focus = true; applyHold(); });
		shell.addEventListener('focusout', function (e) {
			if (!shell.contains(e.relatedTarget)) { holds.focus = false; applyHold(); }
		});
		if ('IntersectionObserver' in window) {
			new IntersectionObserver(function (entries) {
				holds.offscreen = !entries[0].isIntersecting;
				applyHold();
			}, { threshold: 0.2 }).observe(shell);
		}

		// In RTL the "next" control sits on the left, so ArrowLeft advances.
		root.addEventListener('keydown', function (e) {
			var forward = rtl ? 'ArrowLeft' : 'ArrowRight';
			var back = rtl ? 'ArrowRight' : 'ArrowLeft';
			if (e.key === forward) { e.preventDefault(); show(index + 1); }
			else if (e.key === back) { e.preventDefault(); show(index - 1); }
			else if (e.key === 'Home') { e.preventDefault(); show(0); }
			else if (e.key === 'End') { e.preventDefault(); show(slides.length - 1); }
		});

		setStopped(stopped);
		show(0);
	}

	/* ====================================================================
	 * Style gallery
	 * ================================================================== */
	var styles = [
		['default', 'پیش‌فرض', 'Default', 'blue', 'ظاهر متعادل برای بیشتر سایت‌ها.'],
		['minimal', 'مینیمال', 'Minimal', 'slate', 'خلوت و خوانا، بدون قاب اضافه.'],
		['boxed', 'کادربندی‌شده', 'Boxed', 'indigo', 'تفکیک واضح هر سوال با قاب مستقل.'],
		['outline', 'حاشیه‌ای', 'Outline', 'violet', 'حاشیه رنگی و سطح روشن.'],
		['card', 'کارت شناور', 'Card', 'emerald', 'کارت‌های مستقل با عمق بیشتر.'],
		['flat', 'تخت', 'Flat', 'teal', 'ساده و مستقیم، بدون سایه.'],
		['accent', 'نوار تأکیدی', 'Accent Bar', 'amber', 'خط رنگی برای تأکید روی سوال.'],
		['pill', 'کپسولی', 'Pill', 'rose', 'گوشه‌های گرد با حس دوستانه.'],
		['gradient', 'گرادیانی', 'Gradient', 'pink', 'رنگ بیشتر برای صفحات پرانرژی.'],
		['glass', 'شیشه‌ای', 'Glass', 'violet', 'نیمه‌شفاف و مناسب طراحی مدرن.'],
		['numbered', 'شماره‌دار', 'Numbered', 'indigo', 'برای سوال‌های مرحله‌ای.'],
		['timeline', 'خط زمانی', 'Timeline', 'emerald', 'مناسب راهنماها و روندهای مرحله‌ای.'],
		['dark', 'تیره', 'Dark', 'dark', 'کنتراست بالا برای رابط‌های تیره.'],
		['split', 'دو ستونه', 'Split Columns', 'blue', 'سوال و پاسخ کنار هم در دسکتاپ.']
	];

	var faqs = [
		['سوالیتو برای چه نوع محتوایی مناسب است؟', 'برای <strong>نوشته‌ها، برگه‌ها، دسته‌های وبلاگ و دسته‌های محصولات ووکامرس</strong> می‌توانید FAQ داشته باشید و همان داده را در مسیرهای مختلف نمایش دهید.'],
		['آیا لازم است برای هر صفحه FAQ را دوباره بسازم؟', 'خیر. داده FAQ به محتوای مربوط به خودش متصل می‌شود و خروجی را با نمایش خودکار، شورت‌کد، بلوک Gutenberg یا ویجت Elementor ارائه می‌کنید.'],
		['ظاهر سوالات متداول چقدر قابل تنظیم است؟', 'رنگ، اندازه، آیکون، فاصله، شعاع گوشه، تایپوگرافی، حالت باز شدن و جستجو از تنظیمات افزونه قابل کنترل هستند.'],
		['برای سایت فارسی و راست‌چین آماده است؟', 'بله. خروجی با RTL، تایپوگرافی فارسی و چیدمان واکنش‌گرا طراحی شده و برای موبایل و دسکتاپ آماده است.']
	];

	// One distinct glyph per style (24×24 grid, stroke only; the 3D tile adds colour and depth).
	var glyphs = [
		'<path d="m3.75 7.5 8.25-4 8.25 4-8.25 4-8.25-4Z"/><path d="m3.75 12 8.25 4 8.25-4M3.75 16.5l8.25 4 8.25-4"/>',
		'<path d="M4.5 7h15M4.5 12h15M4.5 17h15"/>',
		'<rect x="4" y="4" width="16" height="16" rx="2.5"/><path d="M8 9h8M8 13h8M8 16.5h4.5"/>',
		'<rect x="4.5" y="4.5" width="15" height="15" rx="3.5" stroke-dasharray="3 3"/><path d="M9 12h6"/>',
		'<rect x="5" y="4.5" width="14" height="11" rx="2.5"/><path d="M8.5 19.5h7"/>',
		'<rect x="4" y="6" width="16" height="12" rx="2"/>',
		'<path d="M5 5.5v13M9.5 8h9M9.5 12h9M9.5 16h5"/>',
		'<rect x="3.5" y="8" width="17" height="8" rx="4"/><path d="M8 12h5"/>',
		'<path d="m12 3 2.1 6.4L21 12l-6.9 2.6L12 21l-2.1-6.4L3 12l6.9-2.6L12 3Z"/>',
		'<path d="m12 3.5 7 6-7 11-7-11 7-6Z"/><path d="M5 9.5h14"/>',
		'<path d="M9.5 6.5h10M9.5 12h10M9.5 17.5h10"/><circle cx="5" cy="6.5" r=".9" fill="currentColor"/><circle cx="5" cy="12" r=".9" fill="currentColor"/><circle cx="5" cy="17.5" r=".9" fill="currentColor"/>',
		'<path d="M6 4.5v15M10.5 7h8M10.5 12h8M10.5 17h5"/><circle cx="6" cy="7" r="1.1" fill="currentColor"/><circle cx="6" cy="12" r="1.1" fill="currentColor"/><circle cx="6" cy="17" r="1.1" fill="currentColor"/>',
		'<path d="M20 14.5A8 8 0 0 1 9.5 4 8 8 0 1 0 20 14.5Z"/>',
		'<rect x="4" y="5" width="16" height="14" rx="2.5"/><path d="M12 5v14"/>'
	];

	function tile(i) {
		return '<span class="icon3d icon3d--sm" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" focusable="false"><g class="ic-b" transform="translate(.8 1.2)">' + glyphs[i] + '</g><g class="ic-f">' + glyphs[i] + '</g></svg></span>';
	}

	var chevron = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m8.5 9 3.5 3.5L15.5 9"/></svg>';

	function faqItem(style, i) {
		var id = 'demo-' + style + '-' + i;
		var open = i === 0;
		return '<div class="wpfaq-modern-item' + (open ? ' is-open' : '') + '" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">' +
			'<button type="button" id="q-' + id + '" class="wpfaq-modern-question" aria-expanded="' + open + '" aria-controls="a-' + id + '">' +
			'<span class="wpfaq-question-text" itemprop="name">' + faqs[i][0] + '</span><span class="wpfaq-modern-icon" aria-hidden="true">' + chevron + '</span></button>' +
			'<div id="a-' + id + '" class="wpfaq-modern-answer" role="region" aria-labelledby="q-' + id + '" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">' +
			'<div class="wpfaq-answer-inner"><div class="wpfaq-answer-content" itemprop="text"><p>' + faqs[i][1] + '</p></div></div></div></div>';
	}

	function initGallery() {
		var preview = doc.getElementById('showcasePreview');
		var stage = doc.getElementById('showcaseStage');
		var canvas = doc.getElementById('showcaseCanvas');
		var list = doc.getElementById('styleJumps');
		if (!preview || !stage || !canvas || !list) return;

		var statusEl = doc.getElementById('stageStatus');
		var live = doc.getElementById('sovLive');
		var empty = doc.getElementById('styleEmpty');
		var search = doc.getElementById('styleSearch');
		var dirBtn = doc.getElementById('directionToggle');
		var expandBtn = doc.getElementById('expandDemo');
		var current = null;
		var swapTimer = 0;
		var statusTimer = 0;

		/* ---- picker ---- */
		list.innerHTML = styles.map(function (s, i) {
			return '<button type="button" class="picker__item" data-style="' + s[0] + '" aria-pressed="false">' + tile(i) +
				'<span class="picker__text"><strong>' + s[1] + '</strong><small>' + s[4] + '</small></span></button>';
		}).join('');
		var pickers = [].slice.call(list.querySelectorAll('.picker__item'));

		/* ---- stage ---- */
		function container() { return preview.querySelector('.wpfaq-modern-container'); }

		function isDesktopSplit() {
			var c = container();
			return !!c && c.classList.contains('wpfaq-style-split') && window.matchMedia('(min-width: 861px)').matches;
		}

		function syncExpand() {
			if (!expandBtn) return;
			var items = [].slice.call(preview.querySelectorAll('.wpfaq-modern-item')).filter(function (i) { return !i.hidden; });
			var all = items.length > 0 && items.every(function (i) { return i.classList.contains('is-open'); });
			expandBtn.textContent = all ? 'بستن همه' : 'باز کردن همه';
			expandBtn.hidden = isDesktopSplit(); // the split layout always shows every answer
		}

		function render(s) {
			var key = s[0];
			var cls = ['wpfaq-modern-container', 'wpfaq-style-' + key, 'wpfaq-scheme-' + s[3], 'wpfaq-size-md', 'wpfaq-icon-chevron'].join(' ');

			canvas.setAttribute('data-style', key);
			preview.innerHTML =
				'<div class="demo-head"><div><span class="demo-head__label">سوالیتو / FAQ</span><h4>سوالات متداول</h4>' +
				'<p>پاسخ‌های مهم، دقیقاً جایی که کاربر به آن‌ها نیاز دارد.</p></div><span class="demo-head__tag" dir="ltr">' + s[2] + '</span></div>' +
				'<div class="' + cls + '" data-multiple="yes" itemscope itemtype="https://schema.org/FAQPage">' +
				'<div class="wpfaq-toolbar"><div class="wpfaq-search"><input type="search" placeholder="جستجو در سوالات…" aria-label="جستجو در سوالات"></div>' +
				'<button type="button" class="wpfaq-toggle-all" aria-pressed="false" data-expand="باز کردن همه پاسخ‌ها" data-collapse="بستن همه پاسخ‌ها">باز کردن همه پاسخ‌ها</button></div>' +
				'<div class="wpfaq-modern-list">' + faqs.map(function (_, i) { return faqItem(key, i); }).join('') + '</div>' +
				'<p class="wpfaq-no-results">سوالی مطابق جستجوی شما پیدا نشد.</p></div>';

			if (window.MoghimWPSovalitoFAQ) window.MoghimWPSovalitoFAQ.refresh();
			syncExpand();
		}

		function flashStatus(s) {
			if (live) live.textContent = 'طرح «' + s[1] + '» فعال شد';
			if (!statusEl) return;
			statusEl.classList.add('is-on');
			window.clearTimeout(statusTimer);
			statusTimer = window.setTimeout(function () { statusEl.classList.remove('is-on'); }, 1800);
		}

		function activate(key, initial) {
			var s = styles.filter(function (x) { return x[0] === key; })[0] || styles[0];
			if (current === s[0]) return;
			current = s[0];

			pickers.forEach(function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-style') === s[0] ? 'true' : 'false'); });
			doc.getElementById('activeStyleLabel').textContent = s[1];
			doc.getElementById('activeStyleEnglish').textContent = s[2];
			doc.getElementById('activeStyleTitle').textContent = s[1];

			window.clearTimeout(swapTimer);
			if (initial || reduce.matches) {
				render(s);
				if (!initial) flashStatus(s);
				return;
			}
			stage.classList.add('is-loading'); // skeleton while the new layout is swapped in
			swapTimer = window.setTimeout(function () {
				render(s);
				stage.classList.remove('is-loading');
				flashStatus(s);
			}, 280);
		}

		list.addEventListener('click', function (e) {
			var b = e.target.closest('.picker__item');
			if (!b) return;
			activate(b.getAttribute('data-style'));
			b.scrollIntoView({ block: 'nearest', inline: 'center', behavior: reduce.matches ? 'auto' : 'smooth' });
		});

		list.addEventListener('keydown', function (e) {
			var keys = { ArrowDown: 1, ArrowUp: -1, Home: 'first', End: 'last' };
			if (keys[e.key] === undefined) return;
			var visible = pickers.filter(function (b) { return !b.hidden; });
			var at = visible.indexOf(doc.activeElement);
			if (at < 0 || !visible.length) return;
			e.preventDefault();
			var to = keys[e.key] === 'first' ? 0 : keys[e.key] === 'last' ? visible.length - 1 : (at + keys[e.key] + visible.length) % visible.length;
			visible[to].focus();
		});

		if (search) {
			search.addEventListener('input', function () {
				var t = search.value.trim().toLowerCase();
				var shown = 0;
				pickers.forEach(function (b, i) {
					var hit = !t || styles[i].join(' ').toLowerCase().indexOf(t) > -1;
					b.hidden = !hit;
					if (hit) shown++;
				});
				if (empty) empty.hidden = shown > 0;
			});
		}

		/* ---- stage tools ---- */
		if (dirBtn) {
			dirBtn.addEventListener('click', function () {
				// Direction applies to the sample only, never to the whole page.
				var toLtr = canvas.getAttribute('dir') !== 'ltr';
				canvas.setAttribute('dir', toLtr ? 'ltr' : 'rtl');
				dirBtn.textContent = toLtr ? 'RTL' : 'LTR';
				dirBtn.setAttribute('aria-label', 'تغییر جهت نمونه به ' + (toLtr ? 'RTL' : 'LTR'));
			});
		}

		if (expandBtn) {
			expandBtn.addEventListener('click', function () {
				var c = container();
				var all = c && c.querySelector('.wpfaq-toggle-all');
				if (all) all.click(); // let faq.js own the state so styles and ARIA stay in sync
				syncExpand();
			});
		}

		preview.addEventListener('click', function () { window.setTimeout(syncExpand, 0); });
		preview.addEventListener('input', function () { window.setTimeout(syncExpand, 220); });
		window.addEventListener('resize', function () { window.setTimeout(syncExpand, 160); });

		activate('default', true);
	}

	function boot() {
		initSlider();
		initGallery();
	}

	if (doc.readyState === 'loading') doc.addEventListener('DOMContentLoaded', boot);
	else boot();
})();
