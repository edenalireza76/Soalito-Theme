<?php
/**
 * Icon system:
 *  - soalito_glyph( 'name' )      → inline line-icon SVG (24px grid, currentColor).
 *  - soalito_icon3d( $value )     → 3D icon. $value can be:
 *        an image preset key        e.g. "woocommerce"
 *        a clay tile "tile:glyph:tone"  e.g. "tile:search:teal"
 *        an image URL (uploaded via the media library)
 *
 * @package Soalito
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function soalito_glyph_paths() {
	return array(
		'question'  => '<path d="M9.2 9.2a2.9 2.9 0 1 1 4.4 2.5c-.9.5-1.6 1.2-1.6 2.3v.5"/><circle cx="12" cy="18" r=".6" fill="currentColor"/>',
		'search'    => '<circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.2-4.2"/>',
		'schema'    => '<path d="m8 7-5 5 5 5M16 7l5 5-5 5M13.5 5l-3 14"/>',
		'keyboard'  => '<rect x="2.5" y="6" width="19" height="12" rx="2.5"/><path d="M6.5 10h.01M10 10h.01M13.5 10h.01M17 10h.01M7.5 14h9"/>',
		'link'      => '<path d="M10 14a4.5 4.5 0 0 0 6.4 0l3-3a4.5 4.5 0 0 0-6.4-6.4l-1 1"/><path d="M14 10a4.5 4.5 0 0 0-6.4 0l-3 3a4.5 4.5 0 0 0 6.4 6.4l1-1"/>',
		'bolt'      => '<path d="M13 2.5 4.5 13.5H12l-1 8 8.5-11H12z"/>',
		'shortcode' => '<path d="M8 4H5v16h3M16 4h3v16h-3"/>',
		'block'     => '<rect x="3.5" y="3.5" width="7" height="7" rx="1.6"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.6"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.6"/><path d="M17 13.5v7M13.5 17h7"/>',
		'api'       => '<path d="M4 8h16M4 16h16"/><circle cx="8" cy="8" r="1.8" fill="currentColor"/><circle cx="16" cy="16" r="1.8" fill="currentColor"/>',
		'shield'    => '<path d="M12 3 4.5 6v5.5c0 4.6 3.2 8.2 7.5 9.5 4.3-1.3 7.5-4.9 7.5-9.5V6z"/><path d="m8.8 12 2.2 2.2 4.2-4.4"/>',
		'refresh'   => '<path d="M20 11a8 8 0 0 0-14.5-4.5L4 8M4 4v4h4M4 13a8 8 0 0 0 14.5 4.5L20 16M20 20v-4h-4"/>',
		'headset'   => '<path d="M4 14v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="13.5" width="4.5" height="6" rx="1.6"/><rect x="16.5" y="13.5" width="4.5" height="6" rx="1.6"/><path d="M18.5 19.5c0 1.2-1.5 2-4 2H12"/>',
		'doc'       => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h4"/>',
		'cart'      => '<circle cx="9" cy="20" r="1.4"/><circle cx="17" cy="20" r="1.4"/><path d="M3 4h2.2l2.4 11.2a1.5 1.5 0 0 0 1.5 1.3h7.8a1.5 1.5 0 0 0 1.4-1.1L20 8H6.3"/>',
		'check'     => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
		'arrow-up'  => '<path d="M12 19V5M5.5 11.5 12 5l6.5 6.5"/>',
		'arrow-l'   => '<path d="M19 12H5M11 5.5 4.5 12l6.5 6.5"/>',
		'chevron'   => '<path d="m6 9 6 6 6-6"/>',
		'plus'      => '<path d="M12 5v14M5 12h14"/>',
		'copy'      => '<rect x="8.5" y="8.5" width="12" height="12" rx="2.5"/><path d="M15.5 8.5V6a2.5 2.5 0 0 0-2.5-2.5H6A2.5 2.5 0 0 0 3.5 6v7A2.5 2.5 0 0 0 6 15.5h2.5"/>',
		'star'      => '<path d="m12 3.5 2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.9l-5.2 2.7 1-5.8L3.5 9.7l5.9-.9z" fill="currentColor"/>',
		'quote'     => '<path d="M10 7H6.5A2.5 2.5 0 0 0 4 9.5V13h6V7zm0 6c0 2.5-1.5 4-4 4.5M20 7h-3.5A2.5 2.5 0 0 0 14 9.5V13h6V7zm0 6c0 2.5-1.5 4-4 4.5"/>',
		'sparkle'   => '<path d="M12 3c.6 4.2 2.8 6.4 7 7-4.2.6-6.4 2.8-7 7-.6-4.2-2.8-6.4-7-7 4.2-.6 6.4-2.8 7-7z" fill="currentColor"/>',
		'eye'       => '<path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z"/><circle cx="12" cy="12" r="3"/>',
		'type'      => '<path d="M5 7V5h14v2M12 5v14M9 19h6"/>',
		'layers'    => '<path d="m12 3 9 5-9 5-9-5z"/><path d="m3 13 9 5 9-5"/>',
		'phone'     => '<path d="M5 4h3.5l1.5 4.5-2.2 1.3a11 11 0 0 0 6.4 6.4l1.3-2.2L20 15.5V19a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
		'telegram'  => '<path d="M21 4 2.5 11.3l6 2.2M21 4l-3 16-7.3-6.5M21 4 8.5 13.5v5.5l2.2-5.5"/>',
		'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r=".8" fill="currentColor"/>',
		'linkedin'  => '<rect x="3.5" y="3.5" width="17" height="17" rx="3"/><path d="M8 10.5V17M8 7.5v.01M11.5 17v-6.5M11.5 13.5c0-2 1-3 2.6-3s2.4 1 2.4 3V17"/>',
		'github'    => '<path d="M9 19c-4 1.3-4-2-5.5-2.5M15 21v-3.4a3 3 0 0 0-.8-2.3c2.7-.3 5.5-1.3 5.5-6a4.6 4.6 0 0 0-1.3-3.2 4.3 4.3 0 0 0-.1-3.2s-1-.3-3.4 1.3a11.6 11.6 0 0 0-6 0C6.6 2.6 5.6 2.9 5.6 2.9a4.3 4.3 0 0 0-.1 3.2 4.6 4.6 0 0 0-1.3 3.2c0 4.6 2.8 5.7 5.5 6a3 3 0 0 0-.8 2.3V21"/>',
		'x'         => '<path d="M4 4l16 16M20 4 4 20"/>',
		'globe'     => '<circle cx="12" cy="12" r="8.5"/><path d="M3.5 12h17M12 3.5c2.3 2.4 3.5 5.2 3.5 8.5S14.3 18.1 12 20.5C9.7 18.1 8.5 15.3 8.5 12S9.7 5.9 12 3.5z"/>',
		'menu'      => '<path d="M4 7h16M4 12h16M4 17h10"/>',
		'close'     => '<path d="M6 6l12 12M18 6 6 18"/>',
		'play'      => '<path d="M8 5.5v13l10.5-6.5z" fill="currentColor"/>',
	);
}

/**
 * Inline line-icon.
 */
function soalito_glyph( $name, $class = '' ) {
	$paths = soalito_glyph_paths();
	if ( ! isset( $paths[ $name ] ) ) {
		$name = 'sparkle';
	}
	return '<svg class="glyph ' . esc_attr( $class ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/**
 * 3D image presets (files in assets/img/3d).
 */
function soalito_icon_images() {
	return array(
		'soalito-mark'  => 'نمادک سوالیتو',
		'swatch-orange' => 'پالت نارنجی',
		'swatch-teal'   => 'پالت فیروزه‌ای',
		'layout-purple' => 'چیدمان بنفش',
		'palette-blue'  => 'پالت آبی',
		'woocommerce'   => 'ووکامرس',
		'elementor'     => 'المنتور',
		'yoast'         => 'یوست',
		'rankmath'      => 'رنک‌مث',
		'aioseo'        => 'AIOSEO',
	);
}

function soalito_icon_tones() {
	return array( 'teal', 'blue', 'purple', 'orange', 'pink', 'amber', 'ink', 'mint' );
}

/**
 * All choices for the icon field in the settings panel.
 */
function soalito_icon_choices() {
	$out = array();
	foreach ( soalito_icon_images() as $k => $label ) {
		$out[ $k ] = 'تصویر سه‌بعدی: ' . $label;
	}
	foreach ( array_keys( soalito_glyph_paths() ) as $g ) {
		foreach ( array( 'teal', 'blue', 'purple', 'orange', 'ink' ) as $tone ) {
			$out[ 'tile:' . $g . ':' . $tone ] = 'کاشی سه‌بعدی: ' . $g . ' / ' . $tone;
		}
	}
	return $out;
}

/**
 * Render a 3D icon.
 *
 * @param string $value Preset key, "tile:glyph:tone" or image URL.
 * @param string $size  xs|sm|md|lg|xl.
 * @param string $label Accessible label; empty = decorative.
 */
function soalito_icon3d( $value, $size = 'md', $label = '' ) {
	$value  = trim( (string) $value );
	$images = soalito_icon_images();
	$cls    = 'ico3d ico3d--' . sanitize_html_class( $size );
	$aria   = $label ? ' role="img" aria-label="' . esc_attr( $label ) . '"' : ' aria-hidden="true"';

	if ( '' === $value ) {
		$value = 'tile:sparkle:teal';
	}

	if ( isset( $images[ $value ] ) ) {
		$src = SOALITO_URI . '/assets/img/3d/' . $value . '.webp';
		return '<span class="' . esc_attr( $cls ) . ' ico3d--img"' . $aria . '><img src="' . esc_url( $src ) . '" alt="" width="160" height="160" loading="lazy" decoding="async"></span>';
	}

	if ( 0 === strpos( $value, 'tile:' ) ) {
		$parts = explode( ':', $value );
		$glyph = isset( $parts[1] ) ? $parts[1] : 'sparkle';
		$tone  = isset( $parts[2] ) && in_array( $parts[2], soalito_icon_tones(), true ) ? $parts[2] : 'teal';
		return '<span class="' . esc_attr( $cls ) . ' ico3d--tile tone-' . esc_attr( $tone ) . '"' . $aria . '><span class="ico3d__face">' . soalito_glyph( $glyph ) . '</span></span>';
	}

	if ( preg_match( '~^(https?:)?//|^/~', $value ) ) {
		return '<span class="' . esc_attr( $cls ) . ' ico3d--img"' . $aria . '><img src="' . esc_url( $value ) . '" alt="" loading="lazy" decoding="async"></span>';
	}

	// Plain text / emoji fallback inside a tile.
	return '<span class="' . esc_attr( $cls ) . ' ico3d--tile tone-teal"' . $aria . '><span class="ico3d__face ico3d__text">' . esc_html( $value ) . '</span></span>';
}
