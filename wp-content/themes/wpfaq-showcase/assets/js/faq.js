/**
 * Sovalito — اسکریپت تعاملی FAQ
 * Version: 2.2.1
 *
 * وانیلا جاوااسکریپت (بدون jQuery). باز و بسته شدن با کلاس انجام می‌شود و
 * انیمیشن ارتفاع را CSS بر عهده دارد؛ اینجا فقط وضعیت و دسترسی‌پذیری مدیریت می‌شود.
 */
(function () {
    'use strict';

    var Q = '.wpfaq-modern-question';
    var ITEM = '.wpfaq-modern-item';
    var CONTAINER = '.wpfaq-modern-container';

    function items(container) {
        return Array.prototype.slice.call(container.querySelectorAll(ITEM));
    }

    function setOpen(item, open) {
        var button = item.querySelector(Q);
        item.classList.toggle('is-open', open);
        if (button) {
            button.classList.toggle('active', open);
            button.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
    }

    function toggle(container, item, force) {
        var open = typeof force === 'boolean' ? force : !item.classList.contains('is-open');

        if (open && container.dataset.multiple !== 'yes') {
            items(container).forEach(function (other) {
                if (other !== item) setOpen(other, false);
            });
        }

        setOpen(item, open);
        syncToggleAll(container);
    }

    function isDesktopSplit(container) {
        return container.classList.contains('wpfaq-style-split') &&
            window.matchMedia && window.matchMedia('(min-width: 861px)').matches;
    }

    /** در طرح دو ستونه دسکتاپ پاسخ‌ها همیشه دیده می‌شوند؛ وضعیت ARIA و کنترل‌ها
     * نیز باید با ظاهر واقعی همگام باشند. */
    function syncSplitState(container) {
        var split = isDesktopSplit(container);
        items(container).forEach(function (item) {
            var button = item.querySelector(Q);
            if (split) setOpen(item, true);
            if (button) {
                button.disabled = split;
                if (split) button.setAttribute('aria-expanded', 'true');
            }
        });

        var toggleAll = container.querySelector('.wpfaq-toggle-all');
        if (toggleAll) toggleAll.hidden = split;
    }

    /* ---------- باز/بستن همه ---------- */
    function syncToggleAll(container) {
        var btn = container.querySelector('.wpfaq-toggle-all');
        if (!btn) return;
        var visible = items(container).filter(function (i) { return !i.hidden; });
        var allOpen = visible.length > 0 && visible.every(function (i) { return i.classList.contains('is-open'); });
        btn.textContent = allOpen ? btn.dataset.collapse : btn.dataset.expand;
        btn.setAttribute('aria-pressed', allOpen ? 'true' : 'false');
    }

    /* ---------- جستجو ---------- */
    function highlight(el, term) {
        var text = el.dataset.text || el.textContent;
        el.dataset.text = text;

        if (!term) {
            el.textContent = text;
            return;
        }

        var index = text.toLowerCase().indexOf(term);
        if (index < 0) {
            el.textContent = text;
            return;
        }

        el.textContent = '';
        el.appendChild(document.createTextNode(text.slice(0, index)));
        var mark = document.createElement('mark');
        mark.textContent = text.slice(index, index + term.length);
        el.appendChild(mark);
        el.appendChild(document.createTextNode(text.slice(index + term.length)));
    }

    function search(container, raw) {
        var term = raw.trim().toLowerCase();
        var matches = 0;

        items(container).forEach(function (item) {
            var questionEl = item.querySelector('.wpfaq-question-text');
            var answerEl = item.querySelector('.wpfaq-modern-answer');
            var haystack = ((questionEl ? questionEl.textContent : '') + ' ' + (answerEl ? answerEl.textContent : '')).toLowerCase();
            var hit = !term || haystack.indexOf(term) > -1;

            item.hidden = !hit;
            if (hit) matches++;
            if (questionEl) highlight(questionEl, term);
            if (hit && term) setOpen(item, true);
        });

        container.classList.toggle('is-empty', matches === 0);
        syncToggleAll(container);
    }

    /* ---------- ناوبری با کیبورد ---------- */
    function moveFocus(container, current, step) {
        var buttons = items(container)
            .filter(function (i) { return !i.hidden; })
            .map(function (i) { return i.querySelector(Q); })
            .filter(Boolean);

        if (!buttons.length) return;

        var index = buttons.indexOf(current);
        var next = step === 'first' ? 0
            : step === 'last' ? buttons.length - 1
            : (index + step + buttons.length) % buttons.length;

        buttons[next].focus();
    }

    /* ---------- راه‌اندازی یک کانتینر ---------- */
    function init(container) {
        if (container.dataset.wpfaqReady) return;
        container.dataset.wpfaqReady = '1';
        container.classList.add('wpfaq-js');

        items(container).forEach(function (item, i) {
            item.style.setProperty('--wpfaq-index', i);
            setOpen(item, item.classList.contains('is-open'));
        });
        syncSplitState(container);

        container.addEventListener('click', function (e) {
            var button = e.target.closest(Q);
            if (button && container.contains(button)) {
                e.preventDefault();
                toggle(container, button.closest(ITEM));
                return;
            }

            var toggleAll = e.target.closest('.wpfaq-toggle-all');
            if (toggleAll && container.contains(toggleAll)) {
                e.preventDefault();
                var open = toggleAll.getAttribute('aria-pressed') !== 'true';
                items(container).forEach(function (item) {
                    if (!item.hidden) setOpen(item, open);
                });
                syncToggleAll(container);
            }
        });

        container.addEventListener('keydown', function (e) {
            var button = e.target.closest(Q);
            if (!button) return;

            var keys = {
                ArrowDown: 1, ArrowUp: -1,
                Home: 'first', End: 'last'
            };

            if (keys[e.key] !== undefined) {
                e.preventDefault();
                moveFocus(container, button, keys[e.key]);
            }
        });

        var input = container.querySelector('.wpfaq-search input');
        if (input) {
            var timer;
            input.addEventListener('input', function () {
                clearTimeout(timer);
                timer = setTimeout(function () { search(container, input.value); }, 150);
            });
            input.addEventListener('search', function () { search(container, input.value); });
        }

        syncToggleAll(container);
    }

    /* ---------- باز کردن آیتم مرتبط با هش آدرس ---------- */
    function openFromHash() {
        var id = window.location.hash.slice(1);
        if (!id) return;

        var target = document.getElementById(id);
        if (!target) return;

        var item = target.closest(ITEM);
        var container = target.closest(CONTAINER);
        if (!item || !container) return;

        toggle(container, item, true);
        item.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function boot() {
        document.querySelectorAll(CONTAINER).forEach(init);
        openFromHash();
    }

    window.MoghimWPSovalitoFAQ = { refresh: boot };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }

    window.addEventListener('hashchange', openFromHash);

    var resizeTimer;
    window.addEventListener('resize', function () {
        window.clearTimeout(resizeTimer);
        resizeTimer = window.setTimeout(function () {
            document.querySelectorAll(CONTAINER).forEach(function (container) {
                syncSplitState(container);
                syncToggleAll(container);
            });
        }, 120);
    });

    // ویجت‌هایی که بعداً تزریق می‌شوند (المنتور، بلوک‌ها، AJAX)
    if (window.MutationObserver) {
        new MutationObserver(function () {
            document.querySelectorAll(CONTAINER + ':not([data-wpfaq-ready])').forEach(init);
        }).observe(document.documentElement, { childList: true, subtree: true });
    }
})();
