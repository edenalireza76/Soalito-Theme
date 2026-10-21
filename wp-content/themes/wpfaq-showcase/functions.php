<?php
/**
 * Theme setup and public assets.
 *
 * @package MoghimWP_Sovalito
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MOGHIMWP_SOVALITO_VERSION', '1.7.0' );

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

function moghimwp_sovalito_enqueue_assets() {
	wp_enqueue_style(
		'moghimwp-vazirmatn',
		'https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800;900&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'moghimwp-sovalito-font',
		get_theme_file_uri( '/assets/css/font.css' ),
		array(),
		moghimwp_sovalito_asset_version( '/assets/css/font.css' )
	);

	wp_enqueue_style(
		'moghimwp-sovalito-showcase',
		get_theme_file_uri( '/assets/css/showcase.css' ),
		array( 'moghimwp-sovalito-font' ),
		moghimwp_sovalito_asset_version( '/assets/css/showcase.css' )
	);

	wp_enqueue_style(
		'moghimwp-sovalito-faq',
		get_theme_file_uri( '/assets/css/faq.css' ),
		array( 'moghimwp-sovalito-font' ),
		moghimwp_sovalito_asset_version( '/assets/css/faq.css' )
	);

	/*
	 * Tailwind's Play CDN is used for the standalone showcase so the ZIP can
	 * be installed without a Node build step. The component-specific FAQ
	 * renderer remains local and does not depend on a remote stylesheet.
	 */
	wp_enqueue_script(
		'tailwindcss',
		'https://cdn.tailwindcss.com',
		array(),
		null,
		false
	);

	wp_add_inline_script(
		'tailwindcss',
		'window.tailwind = window.tailwind || {}; tailwind.config = ' . wp_json_encode(
			array(
				'rtl'       => true,
				'theme'     => array(
					'extend' => array(
						'fontFamily' => array(
							'sans' => array( 'Vazirmatn', 'Tahoma', 'Arial', 'sans-serif' ),
						),
						'colors'     => array(
							'brand' => array(
								'50'  => '#edf5f5',
								'100' => '#d9e8e9',
								'400' => '#6ea4a7',
								'500' => '#478589',
								'600' => '#326f73',
								'700' => '#285c60',
							),
						),
						'boxShadow'  => array(
							'soft' => '0 20px 60px rgba(15, 118, 110, .10)',
							'glow' => '0 18px 50px rgba(20, 184, 166, .20)',
						),
					),
				),
			)
		) . ';',
		'before'
	);

	wp_enqueue_script(
		'moghimwp-sovalito-faq',
		get_theme_file_uri( '/assets/js/faq.js' ),
		array(),
		moghimwp_sovalito_asset_version( '/assets/js/faq.js' ),
		true
	);

	wp_enqueue_script(
		'moghimwp-sovalito-showcase',
		get_theme_file_uri( '/assets/js/showcase.js' ),
		array(),
		moghimwp_sovalito_asset_version( '/assets/js/showcase.js' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'moghimwp_sovalito_enqueue_assets' );

function moghimwp_sovalito_fallback_menu() {
	$links = array(
		'styles'   => __( 'استایل‌ها', 'moghimwp-sovalito' ),
		'features' => __( 'امکانات', 'moghimwp-sovalito' ),
	);

	echo '<ul class="flex items-center gap-7 text-sm font-semibold">';
	foreach ( $links as $anchor => $label ) {
		printf(
			'<li><a class="transition hover:text-brand-500" href="%1$s">%2$s</a></li>',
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
