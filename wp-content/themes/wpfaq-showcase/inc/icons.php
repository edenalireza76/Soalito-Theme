<?php
/**
 * Icon system: one soft-3D tile style, one distinct glyph per concept.
 *
 * @package MoghimWP_Sovalito
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Glyph geometry on a 24×24 grid (stroke only; the tile supplies colour and depth).
 *
 * @return array<string,string>
 */
function moghimwp_sovalito_glyphs() {
	return array(
		'layout'    => '<rect x="3.5" y="4" width="17" height="16" rx="3"/><path d="M3.5 9.5h17M9.5 9.5V20"/>',
		'search'    => '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/>',
		'palette'   => '<path d="M12 3.75a8.25 8.25 0 1 0 0 16.5h1.25a1.75 1.75 0 0 0 1.06-3.14 1.75 1.75 0 0 1 1.06-3.14h1.13A4.5 4.5 0 0 0 12 3.75Z"/><circle cx="8.25" cy="10" r=".7" fill="currentColor"/><circle cx="12" cy="7.75" r=".7" fill="currentColor"/><circle cx="15.75" cy="10" r=".7" fill="currentColor"/>',
		'plug'      => '<path d="M9 3.5v4M15 3.5v4M6.5 7.5h11V11a5.5 5.5 0 0 1-11 0V7.5ZM12 16.5v4"/>',
		'globe'     => '<circle cx="12" cy="12" r="8.5"/><path d="M3.5 12h17M12 3.5c2.6 2.4 3.9 5.2 3.9 8.5s-1.3 6.1-3.9 8.5c-2.6-2.4-3.9-5.2-3.9-8.5S9.4 5.9 12 3.5Z"/>',
		'cart'      => '<path d="M3.5 4.5h2l2.1 10.3a1 1 0 0 0 1 .8h8.4a1 1 0 0 0 1-.75l1.8-6.35H6.4"/><circle cx="9.5" cy="19" r="1.3"/><circle cx="16.5" cy="19" r="1.3"/>',
		'sliders'   => '<path d="M4 7h8M18 7h2M4 17h2M12 17h8"/><circle cx="15" cy="7" r="2.2"/><circle cx="9" cy="17" r="2.2"/>',
		'blocks'    => '<rect x="4" y="4" width="7" height="7" rx="1.5"/><rect x="13" y="4" width="7" height="7" rx="1.5"/><rect x="4" y="13" width="7" height="7" rx="1.5"/><path d="M16.5 13.5v7M13 17h7"/>',
		'elementor' => '<path d="M8 5v14M12.5 5H18M12.5 12H18M12.5 19H18"/>',
		'bag'       => '<path d="M5.5 8.5h13l-1 11.5h-11l-1-11.5ZM9 8.5V7a3 3 0 0 1 6 0v1.5"/>',
		'api'       => '<path d="M9 4.5c-2 0-3 1-3 3V10c0 1.2-.8 1.8-2 2 1.2.2 2 .8 2 2v2.5c0 2 1 3 3 3M15 4.5c2 0 3 1 3 3V10c0 1.2.8 1.8 2 2-1.2.2-2 .8-2 2v2.5c0 2-1 3-3 3"/>',
	);
}

/**
 * Soft-3D icon tile. Output is static, trusted markup.
 *
 * @param string $name Glyph key.
 * @param string $size sm|md|lg or empty for the default 56px.
 * @param string $tone teal|deep|light|glass.
 */
function moghimwp_sovalito_icon( $name, $size = '', $tone = 'teal' ) {
	$glyphs = moghimwp_sovalito_glyphs();
	if ( ! isset( $glyphs[ $name ] ) ) {
		return '';
	}

	$classes = 'icon3d';
	if ( $size ) {
		$classes .= ' icon3d--' . sanitize_html_class( $size );
	}
	if ( 'teal' !== $tone ) {
		$classes .= ' icon3d--' . sanitize_html_class( $tone );
	}

	return sprintf(
		'<span class="%1$s" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" focusable="false"><g class="ic-b" transform="translate(.8 1.2)">%2$s</g><g class="ic-f">%2$s</g></svg></span>',
		esc_attr( $classes ),
		$glyphs[ $name ] // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup above.
	);
}

/**
 * Plain UI glyphs (arrows, chevrons) used inside buttons and controls.
 *
 * @param string $name Glyph key.
 * @param string $class Optional class.
 */
function moghimwp_sovalito_glyph( $name, $class = '' ) {
	$ui = array(
		'arrow-start' => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
		'arrow-up'    => '<path d="M12 19V5M6 11l6-6 6 6"/>',
		'chev-start'  => '<path d="m14.5 5-7 7 7 7"/>',
		'chev-end'    => '<path d="m9.5 5 7 7-7 7"/>',
		'chev-down'   => '<path d="m6 9 6 6 6-6"/>',
		'chev-up'     => '<path d="m6 15 6-6 6 6"/>',
		'pause'       => '<path d="M9 5v14M15 5v14"/>',
		'play'        => '<path d="M8 5.5v13l10-6.5-10-6.5Z" fill="currentColor"/>',
		'search'      => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'check'       => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
	);
	if ( ! isset( $ui[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg class="%1$s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%2$s</svg>',
		esc_attr( $class ),
		$ui[ $name ] // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup above.
	);
}

/** Brand mark: the Persian question mark on a 3D tile. */
function moghimwp_sovalito_brand_mark( $size = 'md' ) {
	return sprintf(
		'<span class="icon3d icon3d--%s" aria-hidden="true"><span class="icon3d__glyph">؟</span></span>',
		esc_attr( $size )
	);
}
