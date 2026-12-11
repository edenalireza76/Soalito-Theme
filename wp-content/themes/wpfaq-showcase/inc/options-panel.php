<?php
/**
 * Native settings panel, generated from soalito_schema().
 * Works with or without Redux; both write to the same option ("soalito_opt").
 *
 * @package Soalito
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SOALITO_PANEL_SLUG', 'soalito-settings' );

function soalito_panel_menu() {
	add_menu_page(
		'تنظیمات قالب سوالیتو',
		'تنظیمات سوالیتو',
		'manage_options',
		SOALITO_PANEL_SLUG,
		'soalito_panel_render',
		'dashicons-editor-help',
		59
	);
}
add_action( 'admin_menu', 'soalito_panel_menu' );

function soalito_panel_assets( $hook ) {
	if ( 'toplevel_page_' . SOALITO_PANEL_SLUG !== $hook ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_style( 'soalito-admin', SOALITO_URI . '/assets/css/admin.css', array(), SOALITO_VERSION );
	wp_enqueue_script( 'soalito-admin', SOALITO_URI . '/assets/js/admin.js', array( 'jquery', 'wp-color-picker', 'jquery-ui-sortable' ), SOALITO_VERSION, true );
	$images = array();
	foreach ( array_keys( soalito_icon_images() ) as $k ) {
		$images[ $k ] = SOALITO_URI . '/assets/img/3d/' . $k . '.webp';
	}
	wp_localize_script( 'soalito-admin', 'soalitoPanel', array( 'images' => $images ) );
}
add_action( 'admin_enqueue_scripts', 'soalito_panel_assets' );

/* -------------------------------------------------------------------------
 * Saving (POST → redirect → GET)
 * ---------------------------------------------------------------------- */

function soalito_sanitize_value( $f, $raw, $old ) {
	$type = $f['type'];
	switch ( $type ) {
		case 'text':
		case 'icon':
			return sanitize_text_field( wp_unslash( (string) $raw ) );
		case 'textarea':
			return sanitize_textarea_field( wp_unslash( (string) $raw ) );
		case 'html':
			return wp_kses_post( wp_unslash( (string) $raw ) );
		case 'code':
			$raw = wp_unslash( (string) $raw );
			if ( 'custom_css' === $f['id'] ) {
				return wp_strip_all_tags( $raw );
			}
			if ( in_array( $f['id'], array( 'custom_js', 'head_code', 'footer_badges' ), true ) ) {
				return current_user_can( 'unfiltered_html' ) ? $raw : (string) $old;
			}
			return sanitize_textarea_field( $raw );
		case 'color':
			$c = sanitize_hex_color( wp_unslash( (string) $raw ) );
			return $c ? $c : ( isset( $f['default'] ) ? $f['default'] : '' );
		case 'media':
			return esc_url_raw( wp_unslash( (string) $raw ) );
		case 'switch':
			return $raw ? '1' : '0';
		case 'number':
			return is_numeric( $raw ) ? (string) ( 0 + $raw ) : ( isset( $f['default'] ) ? $f['default'] : '' );
		case 'select':
			$raw = sanitize_key( (string) $raw );
			return isset( $f['options'][ $raw ] ) ? $raw : ( isset( $f['default'] ) ? $f['default'] : '' );
		case 'repeater':
			$rows = array();
			if ( is_array( $raw ) ) {
				foreach ( $raw as $i => $row ) {
					if ( ! is_array( $row ) || '__i__' === (string) $i ) {
						continue;
					}
					$clean = array();
					foreach ( $f['fields'] as $sub ) {
						$old_sub          = '';
						$clean[ $sub['id'] ] = soalito_sanitize_value( $sub, isset( $row[ $sub['id'] ] ) ? $row[ $sub['id'] ] : '', $old_sub );
					}
					if ( '' !== implode( '', $clean ) ) {
						$rows[] = $clean;
					}
				}
			}
			return $rows;
		case 'sections':
			$rows    = array();
			$catalog = soalito_section_catalog();
			if ( is_array( $raw ) ) {
				foreach ( $raw as $row ) {
					$k = isset( $row['key'] ) ? sanitize_key( $row['key'] ) : '';
					if ( isset( $catalog[ $k ] ) ) {
						$rows[] = array( 'key' => $k, 'on' => empty( $row['on'] ) ? '0' : '1' );
					}
				}
			}
			return $rows;
	}
	return sanitize_text_field( wp_unslash( (string) $raw ) );
}

/**
 * Convert a sanitised value to the stored shape. The shapes match what Redux
 * writes, so the native panel and the optional Redux panel share one option.
 */
function soalito_to_storage( $f, $clean ) {
	switch ( $f['type'] ) {
		case 'repeater':
			$rows = is_array( $clean ) ? array_values( $clean ) : array();
			$out  = array( 'redux_repeater_data' => array_fill( 0, count( $rows ), array( 'title' => '' ) ) );
			foreach ( $f['fields'] as $sub ) {
				$out[ $sub['id'] ] = array();
				foreach ( $rows as $row ) {
					$out[ $sub['id'] ][] = isset( $row[ $sub['id'] ] ) ? $row[ $sub['id'] ] : '';
				}
			}
			return $out;
		case 'sections':
			$out = array();
			foreach ( (array) $clean as $row ) {
				if ( isset( $row['key'] ) ) {
					$out[ $row['key'] ] = empty( $row['on'] ) || '0' === (string) $row['on'] ? '' : '1';
				}
			}
			return $out;
		case 'media':
			return '' === (string) $clean ? '' : array( 'url' => (string) $clean );
	}
	return $clean;
}

function soalito_panel_handle_post() {
	if ( empty( $_POST['soalito_action'] ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	check_admin_referer( 'soalito_panel' );
	$action = sanitize_key( wp_unslash( $_POST['soalito_action'] ) );
	$tab    = isset( $_POST['soalito_tab'] ) ? sanitize_key( wp_unslash( $_POST['soalito_tab'] ) ) : '';
	$notice = 'saved';
	$old    = get_option( 'soalito_opt', array() );
	$old    = is_array( $old ) ? $old : array();

	if ( 'save' === $action ) {
		$new = $old;
		foreach ( soalito_fields() as $id => $f ) {
			$raw        = isset( $_POST['so'][ $id ] ) ? $_POST['so'][ $id ] : ( 'switch' === $f['type'] ? '0' : ( in_array( $f['type'], array( 'repeater', 'sections' ), true ) ? array() : '' ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanitised per type below.
			$clean      = soalito_sanitize_value( $f, $raw, isset( $old[ $id ] ) ? $old[ $id ] : '' );
			$new[ $id ] = soalito_to_storage( $f, $clean );
		}
		update_option( 'soalito_opt', $new );
	} elseif ( 'reset' === $action ) {
		$new = array();
		foreach ( soalito_fields() as $id => $f ) {
			$new[ $id ] = soalito_to_storage( $f, isset( $f['default'] ) ? $f['default'] : '' );
		}
		update_option( 'soalito_opt', $new );
		$notice = 'reset';
	} elseif ( 'import' === $action ) {
		$json    = isset( $_POST['soalito_import'] ) ? wp_unslash( $_POST['soalito_import'] ) : ''; // phpcs:ignore
		$decoded = json_decode( (string) $json, true );
		if ( is_array( $decoded ) && $decoded ) {
			$new = array();
			foreach ( soalito_fields() as $id => $f ) {
				if ( array_key_exists( $id, $decoded ) ) {
					$val        = wp_slash( soalito_normalize( $f, $decoded[ $id ] ) );
					$clean      = soalito_sanitize_value( $f, $val, isset( $old[ $id ] ) ? $old[ $id ] : '' );
					$new[ $id ] = soalito_to_storage( $f, $clean );
				}
			}
			update_option( 'soalito_opt', array_merge( $old, $new ) );
			$notice = 'imported';
		} else {
			$notice = 'bad-json';
		}
	}
	wp_safe_redirect( add_query_arg( array( 'page' => SOALITO_PANEL_SLUG, 'notice' => $notice, 'tab' => $tab ), admin_url( 'admin.php' ) ) );
	exit;
}
add_action( 'admin_init', 'soalito_panel_handle_post' );

/* -------------------------------------------------------------------------
 * Field rendering
 * ---------------------------------------------------------------------- */

function soalito_field_name( $id, $sub = null, $index = null ) {
	if ( null === $sub ) {
		return 'so[' . $id . ']';
	}
	return 'so[' . $id . '][' . $index . '][' . $sub . ']';
}

function soalito_render_control( $f, $name, $value, $dom_id ) {
	$value = is_array( $value ) ? '' : (string) $value;
	switch ( $f['type'] ) {
		case 'textarea':
			printf( '<textarea class="so-input" name="%s" id="%s" rows="3">%s</textarea>', esc_attr( $name ), esc_attr( $dom_id ), esc_textarea( $value ) );
			break;
		case 'html':
			printf( '<textarea class="so-input" name="%s" id="%s" rows="4">%s</textarea><small class="so-hint">HTML ساده مجاز است: &lt;strong&gt;، &lt;a&gt;، &lt;code&gt;</small>', esc_attr( $name ), esc_attr( $dom_id ), esc_textarea( $value ) );
			break;
		case 'code':
			printf( '<textarea class="so-input so-code" name="%s" id="%s" rows="5" dir="ltr" spellcheck="false">%s</textarea>', esc_attr( $name ), esc_attr( $dom_id ), esc_textarea( $value ) );
			break;
		case 'color':
			printf( '<input type="text" class="so-color" name="%s" id="%s" value="%s" data-default-color="%s">', esc_attr( $name ), esc_attr( $dom_id ), esc_attr( $value ), esc_attr( isset( $f['default'] ) ? $f['default'] : '' ) );
			break;
		case 'switch':
			printf(
				'<label class="so-switch"><input type="hidden" name="%1$s" value="0"><input type="checkbox" name="%1$s" id="%2$s" value="1" %3$s><span aria-hidden="true"></span></label>',
				esc_attr( $name ),
				esc_attr( $dom_id ),
				checked( '1', $value, false )
			);
			break;
		case 'number':
			printf( '<input type="number" class="so-input so-input--short" name="%s" id="%s" value="%s">', esc_attr( $name ), esc_attr( $dom_id ), esc_attr( $value ) );
			break;
		case 'select':
			printf( '<select class="so-input" name="%s" id="%s">', esc_attr( $name ), esc_attr( $dom_id ) );
			foreach ( $f['options'] as $k => $label ) {
				printf( '<option value="%s" %s>%s</option>', esc_attr( $k ), selected( $value, (string) $k, false ), esc_html( $label ) );
			}
			echo '</select>';
			break;
		case 'media':
			printf(
				'<div class="so-media"><input type="url" class="so-input" name="%s" id="%s" value="%s" dir="ltr" placeholder="https://"><button type="button" class="button so-media-btn">انتخاب از رسانه</button></div>',
				esc_attr( $name ),
				esc_attr( $dom_id ),
				esc_attr( $value )
			);
			break;
		case 'icon':
			printf(
				'<div class="so-icon"><span class="so-icon__preview" aria-hidden="true"></span><input type="text" class="so-input so-icon__input" name="%s" id="%s" value="%s" list="so-icon-list" dir="ltr"><button type="button" class="button so-media-btn">آپلود تصویر</button></div>',
				esc_attr( $name ),
				esc_attr( $dom_id ),
				esc_attr( $value )
			);
			break;
		default:
			printf( '<input type="text" class="so-input" name="%s" id="%s" value="%s">', esc_attr( $name ), esc_attr( $dom_id ), esc_attr( $value ) );
	}
}

function soalito_render_repeater( $f, $rows ) {
	$id = $f['id'];
	?>
	<div class="so-rep" data-rep="<?php echo esc_attr( $id ); ?>">
		<ol class="so-rep__list">
			<?php foreach ( $rows as $i => $row ) {
				soalito_render_repeater_row( $f, $row, $i );
			} ?>
		</ol>
		<template class="so-rep__tpl"><?php soalito_render_repeater_row( $f, array(), '__i__' ); ?></template>
		<button type="button" class="button so-rep__add"><span class="dashicons dashicons-plus-alt2"></span> افزودن ردیف</button>
	</div>
	<?php
}

function soalito_render_repeater_row( $f, $row, $i ) {
	$first = '';
	foreach ( $f['fields'] as $sub ) {
		if ( in_array( $sub['type'], array( 'text', 'textarea' ), true ) && ! empty( $row[ $sub['id'] ] ) ) {
			$first = $row[ $sub['id'] ];
			break;
		}
	}
	?>
	<li class="so-rep__row<?php echo '__i__' === $i ? ' is-open' : ''; ?>">
		<div class="so-rep__head">
			<span class="so-rep__handle dashicons dashicons-move" title="جابه‌جایی با کشیدن"></span>
			<button type="button" class="so-rep__toggle"><span class="so-rep__label"><?php echo esc_html( $first ? wp_html_excerpt( $first, 60, '…' ) : 'ردیف جدید' ); ?></span></button>
			<button type="button" class="so-rep__btn so-rep__dup" title="تکثیر"><span class="dashicons dashicons-admin-page"></span></button>
			<button type="button" class="so-rep__btn so-rep__del" title="حذف"><span class="dashicons dashicons-trash"></span></button>
		</div>
		<div class="so-rep__body">
			<?php foreach ( $f['fields'] as $sub ) :
				$dom = 'so-' . $f['id'] . '-' . $i . '-' . $sub['id'];
				?>
				<div class="so-sub so-sub--<?php echo esc_attr( $sub['type'] ); ?>">
					<label for="<?php echo esc_attr( $dom ); ?>"><?php echo esc_html( $sub['title'] ); ?></label>
					<?php soalito_render_control( $sub, soalito_field_name( $f['id'], $sub['id'], $i ), isset( $row[ $sub['id'] ] ) ? $row[ $sub['id'] ] : '', $dom ); ?>
				</div>
			<?php endforeach; ?>
		</div>
	</li>
	<?php
}

function soalito_render_sections_field( $f, $rows ) {
	$catalog = soalito_section_catalog();
	$seen    = array();
	$ordered = array();
	foreach ( $rows as $r ) {
		if ( isset( $catalog[ $r['key'] ] ) && ! isset( $seen[ $r['key'] ] ) ) {
			$seen[ $r['key'] ] = true;
			$ordered[]         = $r;
		}
	}
	foreach ( array_keys( $catalog ) as $k ) {
		if ( ! isset( $seen[ $k ] ) ) {
			$ordered[] = array( 'key' => $k, 'on' => '1' );
		}
	}
	echo '<ol class="so-sections">';
	foreach ( $ordered as $i => $r ) {
		printf(
			'<li class="so-sections__item"><span class="dashicons dashicons-menu" aria-hidden="true"></span><input type="hidden" name="so[%1$s][%2$d][key]" value="%3$s"><label><input type="hidden" name="so[%1$s][%2$d][on]" value="0"><input type="checkbox" name="so[%1$s][%2$d][on]" value="1" %4$s> %5$s</label><a href="#tab-%3$s" class="so-sections__edit" data-goto="%3$s">ویرایش</a></li>',
			esc_attr( $f['id'] ),
			(int) $i,
			esc_attr( $r['key'] ),
			checked( '1', (string) $r['on'], false ),
			esc_html( $catalog[ $r['key'] ] )
		);
	}
	echo '</ol>';
}

/* -------------------------------------------------------------------------
 * Page
 * ---------------------------------------------------------------------- */

function soalito_panel_render() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'شما اجازه دسترسی به این بخش را ندارید.', 'soalito' ) );
	}
	$opts    = soalito_options( true );
	$schema  = soalito_schema();
	$tab     = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general'; // phpcs:ignore WordPress.Security.NonceVerification
	$notice  = isset( $_GET['notice'] ) ? sanitize_key( wp_unslash( $_GET['notice'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$notices = array(
		'saved'    => array( 'success', 'تنظیمات ذخیره شد.' ),
		'reset'    => array( 'warning', 'همه تنظیمات به حالت پیش‌فرض برگشت.' ),
		'imported' => array( 'success', 'تنظیمات از فایل پشتیبان درون‌ریزی شد.' ),
		'bad-json' => array( 'error', 'کد JSON معتبر نیست؛ چیزی تغییر نکرد.' ),
	);
	?>
	<div class="wrap so-wrap" dir="rtl">
		<header class="so-top">
			<div class="so-top__brand">
				<img src="<?php echo esc_url( SOALITO_URI . '/assets/img/3d/soalito-mark.webp' ); ?>" alt="" width="48" height="48">
				<div>
					<h1>تنظیمات قالب سوالیتو</h1>
					<p>نسخه <?php echo esc_html( SOALITO_VERSION ); ?> · همه متن‌ها، رنگ‌ها، آیکون‌ها و چیدمان لندینگ</p>
				</div>
			</div>
			<div class="so-top__actions">
				<label class="so-search"><span class="dashicons dashicons-search"></span><input type="search" placeholder="جستجو در تنظیمات…" data-so-search></label>
				<a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener">مشاهده سایت</a>
			</div>
		</header>

		<?php if ( isset( $notices[ $notice ] ) ) : ?>
			<div class="notice notice-<?php echo esc_attr( $notices[ $notice ][0] ); ?> is-dismissible"><p><?php echo esc_html( $notices[ $notice ][1] ); ?></p></div>
		<?php endif; ?>
		<?php if ( class_exists( 'Redux' ) ) : ?>
			<div class="notice notice-info"><p>Redux فعال است؛ همین تنظیمات از منوی «نمایش ← تنظیمات سوالیتو (Redux)» هم قابل ویرایش است و هر دو یک داده مشترک دارند.</p></div>
		<?php endif; ?>

		<datalist id="so-icon-list">
			<?php foreach ( soalito_icon_choices() as $k => $label ) : ?>
				<option value="<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</datalist>

		<form method="post" class="so-form" id="so-form">
			<?php wp_nonce_field( 'soalito_panel' ); ?>
			<input type="hidden" name="soalito_action" value="save">
			<input type="hidden" name="soalito_tab" value="<?php echo esc_attr( $tab ); ?>" data-so-tab-input>

			<div class="so-layout">
				<nav class="so-nav" aria-label="بخش‌های تنظیمات">
					<?php foreach ( $schema as $section ) : ?>
						<a href="#tab-<?php echo esc_attr( $section['id'] ); ?>" class="so-nav__item<?php echo $tab === $section['id'] ? ' is-active' : ''; ?>" data-tab="<?php echo esc_attr( $section['id'] ); ?>">
							<span class="dashicons <?php echo esc_attr( $section['icon'] ); ?>"></span><?php echo esc_html( $section['title'] ); ?>
						</a>
					<?php endforeach; ?>
					<a href="#tab-backup" class="so-nav__item<?php echo 'backup' === $tab ? ' is-active' : ''; ?>" data-tab="backup"><span class="dashicons dashicons-database"></span>پشتیبان‌گیری</a>
				</nav>

				<div class="so-panes">
					<?php foreach ( $schema as $section ) : ?>
						<section class="so-pane<?php echo $tab === $section['id'] ? ' is-active' : ''; ?>" id="tab-<?php echo esc_attr( $section['id'] ); ?>" data-pane="<?php echo esc_attr( $section['id'] ); ?>">
							<h2 class="so-pane__title"><span class="dashicons <?php echo esc_attr( $section['icon'] ); ?>"></span><?php echo esc_html( $section['title'] ); ?></h2>
							<?php foreach ( $section['fields'] as $f ) :
								$val = isset( $opts[ $f['id'] ] ) ? $opts[ $f['id'] ] : '';
								$dom = 'so-' . $f['id'];
								$wide = in_array( $f['type'], array( 'repeater', 'sections' ), true );
								?>
								<div class="so-field so-field--<?php echo esc_attr( $f['type'] ); ?><?php echo $wide ? ' so-field--wide' : ''; ?>" data-search="<?php echo esc_attr( $f['title'] . ' ' . $f['id'] ); ?>">
									<div class="so-field__label">
										<label for="<?php echo esc_attr( $dom ); ?>"><?php echo esc_html( $f['title'] ); ?></label>
										<?php if ( ! empty( $f['desc'] ) ) : ?><p><?php echo esc_html( $f['desc'] ); ?></p><?php endif; ?>
									</div>
									<div class="so-field__control">
										<?php
										if ( 'repeater' === $f['type'] ) {
											soalito_render_repeater( $f, is_array( $val ) ? $val : array() );
										} elseif ( 'sections' === $f['type'] ) {
											soalito_render_sections_field( $f, is_array( $val ) ? $val : array() );
										} else {
											soalito_render_control( $f, soalito_field_name( $f['id'] ), $val, $dom );
										}
										?>
									</div>
								</div>
							<?php endforeach; ?>
						</section>
					<?php endforeach; ?>

					<section class="so-pane<?php echo 'backup' === $tab ? ' is-active' : ''; ?>" id="tab-backup" data-pane="backup">
						<h2 class="so-pane__title"><span class="dashicons dashicons-database"></span>پشتیبان‌گیری و بازنشانی</h2>
						<div class="so-field so-field--wide">
							<div class="so-field__label"><label for="so-export">خروجی تنظیمات (JSON)</label><p>این متن را در یک فایل نگه دارید.</p></div>
							<div class="so-field__control"><textarea id="so-export" class="so-input so-code" rows="8" readonly dir="ltr"><?php echo esc_textarea( wp_json_encode( get_option( 'soalito_opt', soalito_defaults() ), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ) ); ?></textarea></div>
						</div>
						<div class="so-field so-field--wide">
							<div class="so-field__label"><label for="so-import">درون‌ریزی</label><p>JSON خروجی را اینجا بچسبانید.</p></div>
							<div class="so-field__control">
								<textarea id="so-import" name="soalito_import" class="so-input so-code" rows="5" dir="ltr"></textarea>
								<button type="submit" class="button" name="soalito_action" value="import" data-confirm="تنظیمات فعلی با فایل پشتیبان جایگزین شود؟">درون‌ریزی تنظیمات</button>
							</div>
						</div>
						<div class="so-field so-field--wide">
							<div class="so-field__label"><label>بازنشانی کامل</label><p>همه متن‌ها و رنگ‌ها به مقدار پیش‌فرض قالب برمی‌گردند. این کار قابل بازگشت نیست مگر از روی خروجی JSON بالا.</p></div>
							<div class="so-field__control"><button type="submit" class="button so-danger" name="soalito_action" value="reset" data-confirm="همه تنظیمات به پیش‌فرض برگردد؟ این کار قابل بازگشت نیست.">بازنشانی به پیش‌فرض</button></div>
						</div>
					</section>
					<p class="so-empty" hidden data-so-empty>تنظیمی با این عبارت پیدا نشد.</p>
				</div>
			</div>

			<div class="so-savebar">
				<span class="so-savebar__hint" data-so-dirty hidden>تغییرات ذخیره نشده دارید</span>
				<button type="submit" class="button button-primary button-hero">ذخیره تنظیمات</button>
			</div>
		</form>
	</div>
	<?php
}
