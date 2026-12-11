<?php
/**
 * Optional Redux Framework panel, generated from the same schema.
 * Only loads when the Redux plugin is active. It writes to the same option
 * ("soalito_opt") using the same shapes as the native panel.
 *
 * @package Soalito
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function soalito_redux_field( $f ) {
	$out = array(
		'id'    => $f['id'],
		'title' => $f['title'],
	);
	if ( ! empty( $f['desc'] ) ) {
		$out['subtitle'] = $f['desc'];
	}
	$default = isset( $f['default'] ) ? $f['default'] : '';

	switch ( $f['type'] ) {
		case 'textarea':
		case 'html':
		case 'code':
			$out['type']    = 'textarea';
			$out['default'] = $default;
			break;
		case 'color':
			$out['type']        = 'color';
			$out['transparent'] = false;
			$out['default']     = $default;
			break;
		case 'media':
			$out['type'] = 'media';
			$out['url']  = true;
			break;
		case 'switch':
			$out['type']    = 'switch';
			$out['default'] = '1' === (string) $default;
			break;
		case 'select':
			$out['type']    = 'select';
			$out['options'] = $f['options'];
			$out['default'] = $default;
			break;
		case 'number':
			$out['type']     = 'text';
			$out['validate'] = 'numeric';
			$out['default']  = $default;
			break;
		case 'icon':
			$out['type']     = 'text';
			$out['default']  = $default;
			$out['subtitle'] = 'کلید آماده (مثل woocommerce یا tile:search:teal) یا آدرس تصویر';
			break;
		case 'repeater':
			$out['type']         = 'repeater';
			$out['group_values'] = true;
			$out['sortable']     = true;
			$out['fields']       = array();
			foreach ( $f['fields'] as $sub ) {
				$s = soalito_redux_field( $sub );
				unset( $s['default'] );
				$out['fields'][] = $s;
			}
			break;
		case 'sections':
			$out['type']    = 'sortable';
			$out['mode']    = 'toggle';
			$out['label']   = true;
			$out['options'] = soalito_section_catalog();
			break;
		default:
			$out['type']    = 'text';
			$out['default'] = $default;
	}
	return $out;
}

function soalito_redux_register() {
	if ( ! class_exists( 'Redux' ) ) {
		return;
	}
	$opt_name = 'soalito_opt';
	Redux::set_args(
		$opt_name,
		array(
			'opt_name'         => $opt_name,
			'display_name'     => 'تنظیمات سوالیتو (Redux)',
			'display_version'  => SOALITO_VERSION,
			'menu_type'        => 'submenu',
			'page_parent'      => 'themes.php',
			'menu_title'       => 'تنظیمات سوالیتو (Redux)',
			'page_title'       => 'تنظیمات سوالیتو',
			'page_slug'        => 'soalito-redux',
			'page_permissions' => 'manage_options',
			'admin_bar'        => false,
			'customizer'       => false,
			'dev_mode'         => false,
			'update_notice'    => false,
			'save_defaults'    => false,
			'default_show'     => false,
			'show_import_export' => true,
			'global_variable'  => 'soalito_opt',
			'footer_credit'    => 'تیم پیکسی',
		)
	);
	foreach ( soalito_schema() as $section ) {
		$fields = array();
		foreach ( $section['fields'] as $f ) {
			$fields[] = soalito_redux_field( $f );
		}
		Redux::set_section(
			$opt_name,
			array(
				'title'  => $section['title'],
				'id'     => 'so_' . $section['id'],
				'icon'   => 'dashicons ' . $section['icon'],
				'fields' => $fields,
			)
		);
	}
}
add_action( 'after_setup_theme', 'soalito_redux_register', 20 );
