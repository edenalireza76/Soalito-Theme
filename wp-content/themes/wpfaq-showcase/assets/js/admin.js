/* Soalito settings panel. */
jQuery(function ($) {
	'use strict';

	var $form = $('#so-form');
	var images = (window.soalitoPanel && window.soalitoPanel.images) || {};
	var toneColors = { teal: '#12A088', mint: '#59D6BF', blue: '#2280DA', purple: '#7347DA', orange: '#F45D2E', pink: '#DB2777', amber: '#F2A93B', ink: '#173634' };

	/* Tabs ---------------------------------------------------------------- */
	function showTab(id) {
		$('.so-nav__item').removeClass('is-active').filter('[data-tab="' + id + '"]').addClass('is-active');
		$('.so-pane').removeClass('is-active').filter('[data-pane="' + id + '"]').addClass('is-active');
		$('[data-so-tab-input]').val(id);
		if (history.replaceState) {
			var url = new URL(window.location.href);
			url.searchParams.set('tab', id);
			url.searchParams.delete('notice');
			history.replaceState(null, '', url.toString());
		}
	}
	$('.so-nav').on('click', '.so-nav__item', function (e) {
		e.preventDefault();
		$('[data-so-search]').val('').trigger('input');
		showTab($(this).data('tab'));
	});
	$('.so-sections').on('click', '[data-goto]', function (e) {
		e.preventDefault();
		showTab($(this).data('goto'));
		window.scrollTo(0, 0);
	});

	/* Search across all settings ----------------------------------------- */
	$('[data-so-search]').on('input', function () {
		var term = $.trim($(this).val()).toLowerCase();
		var $wrap = $('.so-wrap');
		if (!term) {
			$wrap.removeClass('is-searching');
			$('.so-field').show();
			$('[data-so-empty]').prop('hidden', true);
			return;
		}
		$wrap.addClass('is-searching');
		var hits = 0;
		$('.so-pane .so-field').each(function () {
			var hay = ($(this).data('search') + ' ' + $(this).find('input[type=text],textarea').map(function () { return this.value; }).get().join(' ')).toLowerCase();
			var hit = hay.indexOf(term) !== -1;
			$(this).toggle(hit);
			if (hit) hits++;
		});
		$('[data-so-empty]').prop('hidden', hits > 0);
	});

	/* Colour pickers ------------------------------------------------------ */
	function initColors($ctx) {
		$ctx.find('.so-color').each(function () {
			if (!$(this).closest('template').length && !$(this).hasClass('wp-color-picker')) {
				$(this).wpColorPicker({ change: markDirty });
			}
		});
	}
	initColors($form);

	/* Media buttons ------------------------------------------------------- */
	$form.on('click', '.so-media-btn', function (e) {
		e.preventDefault();
		var $input = $(this).siblings('input');
		var frame = wp.media({ title: 'انتخاب فایل', button: { text: 'استفاده از این فایل' }, multiple: false });
		frame.on('select', function () {
			var file = frame.state().get('selection').first().toJSON();
			$input.val(file.url).trigger('input');
		});
		frame.open();
	});

	/* Icon preview -------------------------------------------------------- */
	function renderIcon($wrap) {
		var v = $.trim($wrap.find('.so-icon__input').val());
		var $p = $wrap.find('.so-icon__preview').empty().removeAttr('style');
		if (images[v]) {
			$p.append($('<img>', { src: images[v], alt: '' }));
		} else if (v.indexOf('tile:') === 0) {
			var parts = v.split(':');
			$p.css('background', toneColors[parts[2]] || toneColors.teal).text((parts[1] || '').slice(0, 2));
		} else if (/^(https?:)?\/\//.test(v)) {
			$p.append($('<img>', { src: v, alt: '' }));
		} else {
			$p.text(v.slice(0, 2));
		}
	}
	$form.find('.so-icon').each(function () { renderIcon($(this)); });
	$form.on('input change', '.so-icon__input', function () { renderIcon($(this).closest('.so-icon')); });

	/* Repeaters ----------------------------------------------------------- */
	var uid = Date.now();
	function rowLabel($row) {
		var text = '';
		$row.find('.so-rep__body input[type=text], .so-rep__body textarea').each(function () {
			if (!text && $.trim(this.value) && !$(this).hasClass('so-icon__input')) text = $.trim(this.value);
		});
		$row.find('.so-rep__label').text(text ? (text.length > 60 ? text.slice(0, 60) + '…' : text) : 'ردیف جدید');
	}
	function newRow($rep, html) {
		var idx = 'n' + (uid++);
		var $row = $(html.replace(/__i__/g, idx));
		$rep.find('.so-rep__list').append($row);
		initColors($row);
		$row.find('.so-icon').each(function () { renderIcon($(this)); });
		markDirty();
		return $row;
	}
	$form.on('click', '.so-rep__add', function () {
		var $rep = $(this).closest('.so-rep');
		var $row = newRow($rep, $rep.find('.so-rep__tpl').html());
		$row.addClass('is-open').find('input, textarea').first().trigger('focus');
	});
	$form.on('click', '.so-rep__toggle', function () {
		$(this).closest('.so-rep__row').toggleClass('is-open');
	});
	$form.on('click', '.so-rep__del', function () {
		var $row = $(this).closest('.so-rep__row');
		if (window.confirm('این ردیف حذف شود؟')) {
			$row.slideUp(150, function () { $row.remove(); markDirty(); });
		}
	});
	$form.on('click', '.so-rep__dup', function () {
		var $row = $(this).closest('.so-rep__row');
		var $rep = $row.closest('.so-rep');
		// Rebuild from the template, then copy values over.
		var $copy = newRow($rep, $rep.find('.so-rep__tpl').html());
		var $src = $row.find('.so-rep__body').find('input, textarea, select').not('.wp-picker-clear');
		var $dst = $copy.find('.so-rep__body').find('input, textarea, select').not('.wp-picker-clear');
		$src.each(function (i) {
			var $d = $dst.eq(i);
			if (this.type === 'checkbox') $d.prop('checked', this.checked);
			else $d.val($(this).val());
		});
		$copy.find('.so-color').each(function () { $(this).wpColorPicker('color', $(this).val()); });
		$copy.find('.so-icon').each(function () { renderIcon($(this)); });
		$row.after($copy);
		rowLabel($copy);
	});
	$form.on('input', '.so-rep__body input, .so-rep__body textarea', function () {
		rowLabel($(this).closest('.so-rep__row'));
	});
	$('.so-rep__list').sortable({ handle: '.so-rep__handle', axis: 'y', placeholder: 'so-rep__ph', update: markDirty });
	$('.so-sections').sortable({ axis: 'y', placeholder: 'so-rep__ph', update: markDirty });

	/* Dirty state + confirm ---------------------------------------------- */
	var dirty = false;
	function markDirty() {
		dirty = true;
		$('[data-so-dirty]').prop('hidden', false);
	}
	$form.on('input change', 'input, textarea, select', function () {
		if (!$(this).is('[data-so-search], #so-import')) markDirty();
	});
	$form.on('click', '[data-confirm]', function (e) {
		if (!window.confirm($(this).data('confirm'))) e.preventDefault();
		else dirty = false;
	});
	$form.on('submit', function () { dirty = false; });
	$(window).on('beforeunload', function () {
		if (dirty) return 'تغییرات ذخیره نشده‌اند.';
	});
	$(document).on('keydown', function (e) {
		if ((e.ctrlKey || e.metaKey) && e.key === 's') {
			e.preventDefault();
			dirty = false;
			$form.trigger('submit');
		}
	});
});
