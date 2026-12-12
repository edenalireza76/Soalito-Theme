<?php
/**
 * Option access and small helpers.
 *
 * @package Soalito
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Flat map of field id => field definition.
 */
function soalito_fields() {
	static $fields = null;
	if ( null === $fields ) {
		$fields = array();
		foreach ( soalito_schema() as $section ) {
			foreach ( $section['fields'] as $f ) {
				$fields[ $f['id'] ] = $f;
			}
		}
	}
	return $fields;
}

function soalito_defaults() {
	$out = array();
	foreach ( soalito_fields() as $id => $f ) {
		$out[ $id ] = isset( $f['default'] ) ? $f['default'] : ( 'repeater' === $f['type'] ? array() : '' );
	}
	return $out;
}

/**
 * Normalise a stored value to the shape the templates expect.
 * Handles native panel values and Redux values (media arrays, grouped repeaters, switch booleans).
 */
function soalito_normalize( $f, $val ) {
	switch ( $f['type'] ) {
		case 'media':
			if ( is_array( $val ) ) {
				if ( ! empty( $val['url'] ) ) {
					return $val['url'];
				}
				return ! empty( $val['id'] ) && function_exists( 'wp_get_attachment_url' ) ? (string) wp_get_attachment_url( $val['id'] ) : '';
			}
			return (string) $val;

		case 'switch':
			return ( true === $val || '1' === (string) $val || 'on' === $val ) ? '1' : '0';

		case 'repeater':
		case 'sections':
			if ( is_string( $val ) ) {
				$decoded = json_decode( $val, true );
				$val     = is_array( $decoded ) ? $decoded : array();
			}
			if ( ! is_array( $val ) ) {
				return array();
			}
			// Sortable shape: array( 'hero' => '1', 'compat' => '' ).
			if ( 'sections' === $f['type'] && $val && ! isset( $val[0] ) && is_scalar( reset( $val ) ) ) {
				$rows = array();
				foreach ( $val as $k => $on ) {
					$rows[] = array( 'key' => $k, 'on' => $on ? '1' : '0' );
				}
				return $rows;
			}
			// Redux "group_values" shape: array( 'sub' => array( 0 => v, 1 => v ) ).
			$first = reset( $val );
			if ( $val && ! isset( $val[0] ) && is_array( $first ) && isset( $first[0] ) ) {
				$rows = array();
				foreach ( $val as $sub => $col ) {
					if ( ! is_array( $col ) ) {
						continue;
					}
					foreach ( $col as $i => $v ) {
						$rows[ $i ][ $sub ] = $v;
					}
				}
				$val = $rows;
			}
			$rows = array();
			foreach ( array_values( $val ) as $row ) {
				if ( ! is_array( $row ) ) {
					continue;
				}
				if ( 'repeater' === $f['type'] && ! empty( $f['fields'] ) ) {
					foreach ( $f['fields'] as $sub ) {
						if ( ! isset( $row[ $sub['id'] ] ) ) {
							$row[ $sub['id'] ] = '';
						}
						if ( 'media' === $sub['type'] ) {
							$row[ $sub['id'] ] = soalito_normalize( $sub, $row[ $sub['id'] ] );
						}
					}
					if ( '' === implode( '', array_map( 'strval', array_filter( $row, 'is_scalar' ) ) ) ) {
						continue; // Skip completely empty rows.
					}
				}
				$rows[] = $row;
			}
			return $rows;

		default:
			return is_scalar( $val ) ? (string) $val : '';
	}
}

/**
 * All options (defaults merged with saved values), cached per request.
 */
function soalito_options( $refresh = false ) {
	static $opts = null;
	if ( null !== $opts && ! $refresh ) {
		return $opts;
	}
	global $soalito_opt; // Redux global, when Redux is active.
	$saved = get_option( 'soalito_opt', array() );
	if ( is_array( $soalito_opt ) && $soalito_opt ) {
		$saved = array_merge( is_array( $saved ) ? $saved : array(), $soalito_opt );
	}
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$opts = array();
	foreach ( soalito_fields() as $id => $f ) {
		$has = array_key_exists( $id, $saved );
		$val = $has ? $saved[ $id ] : ( isset( $f['default'] ) ? $f['default'] : '' );
		$opts[ $id ] = soalito_normalize( $f, $val );
	}
	return $opts;
}

/**
 * Get a scalar option.
 */
function soalito_opt( $key, $fallback = '' ) {
	$o = soalito_options();
	if ( ! isset( $o[ $key ] ) || '' === $o[ $key ] || array() === $o[ $key ] ) {
		return $fallback;
	}
	if ( 'switch' === ( soalito_fields()[ $key ]['type'] ?? '' ) ) {
		return '1' === $o[ $key ];
	}
	return $o[ $key ];
}

/**
 * Get repeater rows.
 */
function soalito_rows( $key ) {
	$o = soalito_options();
	return isset( $o[ $key ] ) && is_array( $o[ $key ] ) ? $o[ $key ] : array();
}

/**
 * Ordered list of enabled section keys.
 */
function soalito_sections() {
	$catalog = soalito_section_catalog();
	$rows    = soalito_rows( 'sections' );
	$seen    = array();
	$out     = array();
	foreach ( $rows as $r ) {
		$k = isset( $r['key'] ) ? $r['key'] : '';
		if ( ! isset( $catalog[ $k ] ) || isset( $seen[ $k ] ) ) {
			continue;
		}
		$seen[ $k ] = true;
		if ( ! empty( $r['on'] ) && '0' !== (string) $r['on'] ) {
			$out[] = $k;
		}
	}
	// New sections added in a theme update default to "on" at the end.
	foreach ( array_keys( $catalog ) as $k ) {
		if ( ! isset( $seen[ $k ] ) ) {
			$out[] = $k;
		}
	}
	return $out;
}

function soalito_section_enabled( $key ) {
	return in_array( $key, soalito_sections(), true );
}

/**
 * Colour palette — presets in the teal family, or custom colours.
 */
function soalito_palette() {
	$presets = array(
		'teal'   => array( 'brand' => '#0E7F72', 'brand_bright' => '#17A08F', 'mint' => '#7FE3D2', 'ink' => '#0A2528', 'text' => '#22393C', 'muted' => '#557074', 'paper' => '#F3F7F6', 'night' => '#06201F', 'night_2' => '#0C2F2D', 'sun' => '#F2A93B' ),
		'lagoon' => array( 'brand' => '#0B7285', 'brand_bright' => '#1597AE', 'mint' => '#86E1F0', 'ink' => '#09222B', 'text' => '#213940', 'muted' => '#53707A', 'paper' => '#F2F7F9', 'night' => '#061C24', 'night_2' => '#0B2C36', 'sun' => '#F2A93B' ),
		'pine'   => array( 'brand' => '#18794E', 'brand_bright' => '#22A06B', 'mint' => '#8BE3B5', 'ink' => '#0B2418', 'text' => '#22392D', 'muted' => '#56705F', 'paper' => '#F3F7F4', 'night' => '#071D14', 'night_2' => '#0D2D20', 'sun' => '#F2A93B' ),
	);
	$key = soalito_opt( 'palette', 'teal' );
	if ( isset( $presets[ $key ] ) ) {
		$p = $presets[ $key ];
	} else {
		$p = array(
			'brand'        => soalito_opt( 'c_brand', '#0E7F72' ),
			'brand_bright' => soalito_opt( 'c_brand_bright', '#17A08F' ),
			'mint'         => soalito_opt( 'c_mint', '#7FE3D2' ),
			'ink'          => soalito_opt( 'c_ink', '#0A2528' ),
			'text'         => soalito_opt( 'c_text', '#22393C' ),
			'muted'        => soalito_opt( 'c_muted', '#557074' ),
			'paper'        => soalito_opt( 'c_paper', '#F3F7F6' ),
			'night'        => soalito_opt( 'c_night', '#06201F' ),
			'night_2'      => soalito_opt( 'c_night_2', '#0C2F2D' ),
			'sun'          => soalito_opt( 'c_sun', '#F2A93B' ),
		);
	}
	$p['brand_strong'] = soalito_shade( $p['brand'], -0.22 );
	foreach ( $p as $k => $v ) {
		$p[ $k ] = soalito_sanitize_hex( $v, '#0E7F72' );
	}
	return $p;
}

function soalito_sanitize_hex( $hex, $fallback ) {
	$hex = trim( (string) $hex );
	return preg_match( '/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $hex ) ? $hex : $fallback;
}

function soalito_hex_parts( $hex ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( 6 !== strlen( $hex ) ) {
		return array( 14, 127, 114 );
	}
	return array( hexdec( substr( $hex, 0, 2 ) ), hexdec( substr( $hex, 2, 2 ) ), hexdec( substr( $hex, 4, 2 ) ) );
}

function soalito_hex_to_rgb( $hex ) {
	return implode( ' ', soalito_hex_parts( $hex ) );
}

/**
 * Lighten (positive) or darken (negative) a hex colour.
 */
function soalito_shade( $hex, $amount ) {
	$rgb = soalito_hex_parts( $hex );
	foreach ( $rgb as $i => $c ) {
		$rgb[ $i ] = $amount < 0 ? (int) round( $c * ( 1 + $amount ) ) : (int) round( $c + ( 255 - $c ) * $amount );
	}
	return sprintf( '#%02X%02X%02X', $rgb[0], $rgb[1], $rgb[2] );
}

function soalito_css_length( $v ) {
	$v = trim( (string) $v );
	if ( is_numeric( $v ) ) {
		return $v . 'px';
	}
	return preg_match( '/^\d+(\.\d+)?(px|rem|em|%)$/', $v ) ? $v : '14px';
}

/**
 * English → Persian digits.
 */
function soalito_fa( $str ) {
	return str_replace( array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' ), array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' ), (string) $str );
}

/**
 * Persian → English digits (for counters).
 */
function soalito_en( $str ) {
	return str_replace( array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' ), array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' ), (string) $str );
}

function soalito_buy_link() {
	return soalito_opt( 'rtl_buy_link', 'https://www.rtl-theme.com/soalito-wordpress-plugin/' );
}

/**
 * href + target attributes; external links open in a new tab.
 */
function soalito_href( $url ) {
	$url = (string) $url;
	if ( '' === $url ) {
		$url = '#';
	}
	if ( 0 === strpos( $url, '#' ) ) {
		return 'href="' . esc_attr( $url ) . '"';
	}
	$attrs = 'href="' . esc_url( $url ) . '"';
	if ( preg_match( '~^https?://~i', $url ) && false === strpos( $url, (string) home_url() ) ) {
		$attrs .= ' target="_blank" rel="noopener"';
	}
	return $attrs;
}

/**
 * Background band for a "plain" section: alternates paper/surface so that
 * neighbouring sections never share a background, whatever their order.
 */
function soalito_band() {
	$prev = isset( $GLOBALS['soalito_prev_tone'] ) ? $GLOBALS['soalito_prev_tone'] : 'paper';
	$tone = 'surface' === $prev ? 'paper' : 'surface';
	$GLOBALS['soalito_next_tone'] = $tone;
	return 'sec--' . $tone;
}

/**
 * Escape a title and turn *marked* parts into a gradient highlight.
 * Example: "یک‌بار بخرید، *همیشه* بروز بمانید".
 */
function soalito_rich( $text ) {
	$safe = esc_html( (string) $text );
	return preg_replace( '/\*([^*]+)\*/u', '<span class="hl">$1</span>', $safe );
}

/**
 * Hand-drawn doodles used around titles.
 */
function soalito_doodle( $type ) {
	$paths = array(
		'zigzag'  => '<svg aria-hidden="true" focusable="false" viewBox="0 0 64 22" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><path pathLength="100" d="M3 15 11 6l8 10 8-10 8 10 8-10 8 10 8-9"/></svg>',
		'sparkle' => '<svg aria-hidden="true" focusable="false" viewBox="0 0 24 24"><path fill="currentColor" d="M12 1.5c.7 5.4 3.6 8.3 9 9-5.4.7-8.3 3.6-9 9-.7-5.4-3.6-8.3-9-9 5.4-.7 8.3-3.6 9-9z"/></svg>',
		'loop'    => '<svg aria-hidden="true" focusable="false" viewBox="0 0 70 40" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M4 30c10-2 18-10 16-18S8 6 12 16s20 16 30 10 14-18 24-16"/></svg>',
	);
	return isset( $paths[ $type ] ) ? $paths[ $type ] : '';
}

/**
 * Section heading: small first line + large second line with an optional *highlight*.
 */
function soalito_heading( $kicker, $title, $desc = '', $align = 'center', $dark = false ) {
	?>
	<header class="sec-head sec-head--<?php echo esc_attr( $align ); ?><?php echo $dark ? ' sec-head--dark' : ''; ?>" data-reveal>
		<h2 class="sec-title">
			<?php if ( $kicker ) : ?>
				<span class="sec-title__pre"><?php echo soalito_doodle( 'sparkle' ); // phpcs:ignore ?><?php echo esc_html( $kicker ); ?></span>
			<?php endif; ?>
			<span class="sec-title__main"><?php echo soalito_rich( $title ); // phpcs:ignore -- escaped in soalito_rich(). ?></span>
			<span class="sec-title__doodle sec-title__doodle--a" aria-hidden="true"><?php echo soalito_doodle( 'zigzag' ); // phpcs:ignore ?></span>
			<span class="sec-title__doodle sec-title__doodle--b" aria-hidden="true"><?php echo soalito_doodle( 'sparkle' ); // phpcs:ignore ?></span>
		</h2>
		<?php if ( $desc ) : ?>
			<p class="sec-desc"><?php echo esc_html( $desc ); ?></p>
		<?php endif; ?>
	</header>
	<?php
}
