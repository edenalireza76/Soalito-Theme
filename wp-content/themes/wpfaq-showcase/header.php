<?php
/**
 * Header.
 *
 * @package Soalito
 */

$buy      = soalito_buy_link();
$phone    = soalito_opt( 'header_phone' );
$ann_link = soalito_opt( 'announce_link', $buy );
?><!DOCTYPE html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="<?php echo esc_attr( soalito_palette()['night'] ); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">پرش به محتوای اصلی</a>

<?php if ( soalito_opt( 'scroll_progress' ) ) : ?>
	<div class="read-progress" aria-hidden="true"><span data-progress></span></div>
<?php endif; ?>

<?php if ( soalito_opt( 'announce_on' ) && soalito_opt( 'announce_text' ) ) : ?>
	<div class="announce">
		<div class="wrap announce__inner">
			<span class="announce__dot" aria-hidden="true"></span>
			<span class="announce__text"><?php echo esc_html( soalito_opt( 'announce_text' ) ); ?></span>
			<?php if ( soalito_opt( 'announce_link_text' ) ) : ?>
				<a class="announce__link" <?php echo soalito_href( $ann_link ); // phpcs:ignore ?>><?php echo esc_html( soalito_opt( 'announce_link_text' ) ); ?> <?php echo soalito_glyph( 'arrow-l' ); // phpcs:ignore ?></a>
			<?php endif; ?>
		</div>
	</div>
<?php endif; ?>

<header class="site-header" data-header>
	<div class="wrap site-header__bar">
		<?php soalito_logo(); ?>

		<nav class="nav" aria-label="منوی اصلی">
			<?php soalito_nav_links(); ?>
		</nav>

		<div class="site-header__actions">
			<?php if ( $phone ) : ?>
				<a class="icon-btn" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', soalito_en( $phone ) ) ); ?>" aria-label="تماس <?php echo esc_attr( $phone ); ?>"><?php echo soalito_glyph( 'phone' ); // phpcs:ignore ?></a>
			<?php endif; ?>
			<?php if ( soalito_opt( 'header_show_price' ) && soalito_opt( 'price' ) ) : ?>
				<span class="header-price"><?php echo esc_html( soalito_fa( soalito_opt( 'price' ) ) ); ?> <small><?php echo esc_html( soalito_opt( 'price_unit', 'تومان' ) ); ?></small></span>
			<?php endif; ?>
			<a class="btn btn--primary btn--sm" <?php echo soalito_href( $buy ); // phpcs:ignore ?>>
				<?php echo soalito_glyph( 'cart' ); // phpcs:ignore ?>
				<span><?php echo esc_html( soalito_opt( 'header_btn_text', 'خرید از راست‌چین' ) ); ?></span>
			</a>
			<button type="button" class="icon-btn nav-toggle" aria-label="باز کردن منو" aria-expanded="false" aria-controls="drawer" data-nav-toggle>
				<?php echo soalito_glyph( 'menu' ); // phpcs:ignore ?>
			</button>
		</div>
	</div>
</header>

<div class="drawer" id="drawer" hidden data-drawer>
	<div class="drawer__panel" role="dialog" aria-modal="true" aria-label="منو">
		<div class="drawer__head">
			<?php soalito_logo(); ?>
			<button type="button" class="icon-btn" aria-label="بستن منو" data-nav-close><?php echo soalito_glyph( 'close' ); // phpcs:ignore ?></button>
		</div>
		<nav class="drawer__nav" aria-label="منوی موبایل">
			<?php soalito_nav_links( 'drawer__link' ); ?>
		</nav>
		<a class="btn btn--primary btn--block" <?php echo soalito_href( $buy ); // phpcs:ignore ?>><?php echo esc_html( soalito_opt( 'header_btn_text', 'خرید از راست‌چین' ) ); ?></a>
	</div>
</div>
