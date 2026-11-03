<?php
/**
 * Theme setup and public assets.
 *
 * @package MoghimWP_Sovalito
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MOGHIMWP_SOVALITO_VERSION', '2.0.0' );

require_once get_theme_file_path( '/inc/icons.php' );

function moghimwp_sovalito_setup() {
	load_theme_textdomain( 'moghimwp-sovalito', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'custom-logo', array(
		'height'      => 84,
		'width'       => 260,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );

	register_nav_menus(
		array(
			'primary' => __( 'منوی اصلی', 'moghimwp-sovalito' ),
		)
	);
}
add_action( 'after_setup_theme', 'moghimwp_sovalito_setup' );

function moghimwp_sovalito_asset_version( $relative_path ) {
	$file = get_theme_file_path( $relative_path );

	return file_exists( $file ) ? (string) filemtime( $file ) : MOGHIMWP_SOVALITO_VERSION;
}

/**
 * Styles are layered: tokens → base → components → sections.
 * Everything is local; the theme makes no third-party requests.
 */
function moghimwp_sovalito_enqueue_assets() {
	$styles = array(
		'moghimwp-sovalito-font'       => array( '/assets/css/font.css', array() ),
		'moghimwp-sovalito-tokens'     => array( '/assets/css/tokens.css', array( 'moghimwp-sovalito-font' ) ),
		'moghimwp-sovalito-base'       => array( '/assets/css/base.css', array( 'moghimwp-sovalito-tokens' ) ),
		'moghimwp-sovalito-components' => array( '/assets/css/components.css', array( 'moghimwp-sovalito-base' ) ),
		'moghimwp-sovalito-sections'   => array( '/assets/css/sections.css', array( 'moghimwp-sovalito-components' ) ),
		'moghimwp-sovalito-faq'        => array( '/assets/css/faq.css', array( 'moghimwp-sovalito-tokens' ) ),
	);

	foreach ( $styles as $handle => $style ) {
		wp_enqueue_style(
			$handle,
			get_theme_file_uri( $style[0] ),
			$style[1],
			moghimwp_sovalito_asset_version( $style[0] )
		);
	}

	$script_args = array(
		'in_footer' => true,
		'strategy'  => 'defer',
	);

	wp_enqueue_script(
		'moghimwp-sovalito-faq',
		get_theme_file_uri( '/assets/js/faq.js' ),
		array(),
		moghimwp_sovalito_asset_version( '/assets/js/faq.js' ),
		$script_args
	);

	wp_enqueue_script(
		'moghimwp-sovalito-ui',
		get_theme_file_uri( '/assets/js/ui.js' ),
		array(),
		moghimwp_sovalito_asset_version( '/assets/js/ui.js' ),
		$script_args
	);

	if ( is_front_page() ) {
		wp_enqueue_script(
			'moghimwp-sovalito-showcase',
			get_theme_file_uri( '/assets/js/showcase.js' ),
			array( 'moghimwp-sovalito-faq' ),
			moghimwp_sovalito_asset_version( '/assets/js/showcase.js' ),
			$script_args
		);
	}
}
add_action( 'wp_enqueue_scripts', 'moghimwp_sovalito_enqueue_assets' );

/** Preload the variable font: it is needed for the first paint of the hero heading (LCP). */
function moghimwp_sovalito_preload_font() {
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( get_theme_file_uri( '/assets/fonts/Vazirmatn-Variable.woff2' ) )
	);
}
add_action( 'wp_head', 'moghimwp_sovalito_preload_font', 1 );

/** Fallback menu: every link points to a real section of the front page. */
function moghimwp_sovalito_fallback_menu() {
	$links = array(
		'features' => __( 'امکانات', 'moghimwp-sovalito' ),
		'demos'    => __( 'استایل‌ها', 'moghimwp-sovalito' ),
		'compat'   => __( 'سازگاری', 'moghimwp-sovalito' ),
	);

	echo '<ul>';
	foreach ( $links as $anchor => $label ) {
		printf(
			'<li><a href="%1$s">%2$s</a></li>',
			esc_url( home_url( '/#' . $anchor ) ),
			esc_html( $label )
		);
	}
	echo '</ul>';
}

add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = 'moghimwp-sovalito-theme';
		return $classes;
	}
);
