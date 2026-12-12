<?php
/**
 * Soalito Landing — functions and definitions.
 *
 * @package Soalito
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SOALITO_VERSION', '4.4.0' );
define( 'SOALITO_DIR', get_template_directory() );
define( 'SOALITO_URI', get_template_directory_uri() );

require_once SOALITO_DIR . '/inc/options-schema.php';
require_once SOALITO_DIR . '/inc/helpers.php';
require_once SOALITO_DIR . '/inc/icons.php';
require_once SOALITO_DIR . '/inc/template-tags.php';
require_once SOALITO_DIR . '/inc/options-panel.php';
require_once SOALITO_DIR . '/inc/redux-bridge.php';

/**
 * Theme supports and menus.
 */
function soalito_setup() {
	load_theme_textdomain( 'soalito', SOALITO_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 240, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array( 'primary' => 'منوی اصلی هدر' ) );
}
add_action( 'after_setup_theme', 'soalito_setup' );

/**
 * Allow font + svg uploads for the settings panel media fields.
 */
function soalito_upload_mimes( $mimes ) {
	$mimes['woff2'] = 'font/woff2';
	$mimes['woff']  = 'font/woff';
	$mimes['svg']   = 'image/svg+xml';
	return $mimes;
}
add_filter( 'upload_mimes', 'soalito_upload_mimes' );

/**
 * Front-end assets.
 */
function soalito_asset_ver( $rel ) {
	$file = SOALITO_DIR . $rel;
	return SOALITO_VERSION . ( is_file( $file ) ? '.' . filemtime( $file ) : '' );
}

function soalito_assets() {
	wp_enqueue_style( 'soalito-app', SOALITO_URI . '/assets/css/app.css', array(), soalito_asset_ver( '/assets/css/app.css' ) );
	wp_enqueue_style( 'soalito-skins', SOALITO_URI . '/assets/css/faq-skins.css', array( 'soalito-app' ), soalito_asset_ver( '/assets/css/faq-skins.css' ) );
	wp_enqueue_script( 'soalito-app', SOALITO_URI . '/assets/js/app.js', array(), soalito_asset_ver( '/assets/js/app.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'soalito_assets' );

/**
 * Preload the two Peyda weights used above the fold (body + headings).
 */
function soalito_preload_font() {
	$custom = soalito_opt( 'font_woff2' );
	$urls   = $custom ? array( $custom ) : array(
		SOALITO_URI . '/assets/fonts/peyda/peyda-400.woff2',
		SOALITO_URI . '/assets/fonts/peyda/peyda-900.woff2',
	);
	foreach ( $urls as $url ) {
		echo '<link rel="preload" href="' . esc_url( $url ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	}
}
add_action( 'wp_head', 'soalito_preload_font', 1 );

/**
 * Favicon + touch icon from the theme's brand mark.
 * Skipped when a Site Icon is set in Appearance → Customize → Site Identity.
 */
function soalito_site_icons() {
	if ( function_exists( 'has_site_icon' ) && has_site_icon() ) {
		return;
	}
	$u = SOALITO_URI . '/assets/img/brand/';
	echo '<link rel="icon" href="' . esc_url( $u . 'favicon.ico' ) . '" sizes="48x48">' . "\n";
	echo '<link rel="icon" href="' . esc_url( $u . 'favicon.svg' ) . '" type="image/svg+xml">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( $u . 'apple-touch-icon.png' ) . '">' . "\n";
}
add_action( 'wp_head', 'soalito_site_icons', 2 );
add_action( 'admin_head', 'soalito_site_icons' );
add_action( 'login_head', 'soalito_site_icons' );

/**
 * Design tokens from the settings panel → CSS variables.
 * Peyda (9 weights) is declared in app.css; a custom WOFF2 from the panel overrides it.
 */
function soalito_head_tokens() {
	$p       = soalito_palette();
	$font    = soalito_opt( 'font_name', 'Peyda' );
	$woff2   = soalito_opt( 'font_woff2' );
	$css_url = soalito_opt( 'font_css_url' );

	if ( $css_url ) {
		echo '<link rel="stylesheet" href="' . esc_url( $css_url ) . '">' . "\n";
	}

	$vars = array(
		'--brand'        => $p['brand'],
		'--brand-strong' => $p['brand_strong'],
		'--brand-bright' => $p['brand_bright'],
		'--mint'         => $p['mint'],
		'--ink'          => $p['ink'],
		'--night'        => $p['night'],
		'--night-2'      => $p['night_2'],
		'--paper'        => $p['paper'],
		'--text'         => $p['text'],
		'--muted'        => $p['muted'],
		'--sun'          => $p['sun'],
		'--brand-rgb'    => soalito_hex_to_rgb( $p['brand'] ),
		'--mint-rgb'     => soalito_hex_to_rgb( $p['mint'] ),
		'--radius'       => absint( soalito_opt( 'radius_base', 20 ) ) . 'px',
		'--btn-radius'   => soalito_css_length( soalito_opt( 'btn_radius', '14px' ) ),
		'--fs-base'      => absint( soalito_opt( 'base_font_size', 16 ) ) . 'px',
		'--font'         => "'" . sanitize_text_field( $font ) . "', 'Peyda', Tahoma, system-ui, sans-serif",
	);
	echo "<style id=\"soalito-tokens\">\n";
	if ( $woff2 ) {
		printf(
			"@font-face{font-family:'%s';src:url('%s') format('woff2');font-weight:100 900;font-display:swap;}\n",
			esc_attr( $font ),
			esc_url( $woff2 )
		);
	}
	echo ':root{';
	foreach ( $vars as $k => $v ) {
		echo esc_attr( $k ) . ':' . wp_strip_all_tags( $v ) . ';'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo "}\n";
	$custom_css = soalito_opt( 'custom_css' );
	if ( $custom_css ) {
		echo wp_strip_all_tags( $custom_css ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo "</style>\n";

	$head_code = soalito_opt( 'head_code' );
	if ( $head_code ) {
		echo $head_code . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- admin-provided code.
	}
}
add_action( 'wp_head', 'soalito_head_tokens', 20 );

/**
 * Footer: custom JS + FAQPage JSON-LD for the pre-purchase FAQ.
 */
function soalito_footer_output() {
	if ( soalito_opt( 'presale_schema' ) && soalito_section_enabled( 'presale' ) && is_front_page() ) {
		$items  = soalito_rows( 'presale_items' );
		$entity = array();
		foreach ( $items as $it ) {
			if ( empty( $it['q'] ) ) {
				continue;
			}
			$entity[] = array(
				'@type'          => 'Question',
				'name'           => wp_strip_all_tags( $it['q'] ),
				'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $it['a'] ) ),
			);
		}
		if ( $entity ) {
			echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $entity ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . "</script>\n";
		}
	}
	$js = soalito_opt( 'custom_js' );
	if ( $js ) {
		echo '<script id="soalito-custom-js">' . $js . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- admin-provided code.
	}
}
add_action( 'wp_footer', 'soalito_footer_output', 99 );

/**
 * Body classes driven by settings.
 */
function soalito_body_class( $classes ) {
	$classes[] = 'soalito';
	if ( soalito_opt( 'enable_reveal' ) ) {
		$classes[] = 'has-reveal';
	}
	if ( soalito_opt( 'header_sticky' ) ) {
		$classes[] = 'has-sticky-header';
	}
	return $classes;
}
add_filter( 'body_class', 'soalito_body_class' );
