<?php
/**
 * Footer.
 *
 * @package Soalito
 */

$buy     = soalito_buy_link();
$socials = soalito_rows( 'socials' );
?>
<footer class="site-footer" id="footer">
	<div class="wrap site-footer__grid">
		<div class="site-footer__about">
			<?php soalito_logo(); ?>
			<div class="site-footer__bio"><?php echo wp_kses_post( soalito_opt( 'footer_about' ) ); ?></div>
			<?php if ( $socials ) : ?>
				<ul class="socials">
					<?php foreach ( $socials as $s ) :
						if ( empty( $s['url'] ) ) {
							continue;
						}
						$net = $s['network'] ? $s['network'] : 'globe';
						?>
						<li><a class="icon-btn icon-btn--dark" <?php echo soalito_href( $s['url'] ); // phpcs:ignore ?> aria-label="<?php echo esc_attr( $net ); ?>"><?php echo soalito_glyph( $net ); // phpcs:ignore ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<?php foreach ( array( 1, 2 ) as $col ) :
			$links = soalito_rows( 'footer_col' . $col );
			if ( ! $links ) {
				continue;
			}
			?>
			<nav class="site-footer__col" aria-label="<?php echo esc_attr( soalito_opt( 'footer_col' . $col . '_title' ) ); ?>">
				<h2 class="site-footer__title"><?php echo esc_html( soalito_opt( 'footer_col' . $col . '_title' ) ); ?></h2>
				<ul>
					<?php foreach ( $links as $l ) : ?>
						<li><a <?php echo soalito_href( $l['url'] ); // phpcs:ignore ?>><?php echo esc_html( $l['label'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endforeach; ?>

		<div class="site-footer__buy">
			<h2 class="site-footer__title">خرید امن</h2>
			<p>خرید، لایسنس و پشتیبانی از طریق مارکت رسمی راست‌چین.</p>
			<a class="btn btn--mint btn--block" <?php echo soalito_href( $buy ); // phpcs:ignore ?>><?php echo soalito_glyph( 'cart' ); // phpcs:ignore ?><span><?php echo esc_html( soalito_opt( 'header_btn_text', 'خرید از راست‌چین' ) ); ?></span></a>
			<?php if ( soalito_opt( 'footer_badges' ) ) : ?>
				<div class="site-footer__badges"><?php echo soalito_opt( 'footer_badges' ); // phpcs:ignore -- admin-provided trust-seal code. ?></div>
			<?php endif; ?>
		</div>
	</div>
	<div class="wrap site-footer__bottom">
		<p><?php echo esc_html( soalito_opt( 'footer_copyright' ) ); ?></p>
		<p class="site-footer__made">ساخته‌شده با وردپرس · طراحی تیم پیکسی</p>
	</div>
</footer>

<?php if ( soalito_opt( 'mobile_bar' ) ) : ?>
	<div class="mobile-bar" data-mobile-bar>
		<div class="mobile-bar__price">
			<small>قیمت</small>
			<strong><?php echo esc_html( soalito_fa( soalito_opt( 'price' ) ) ); ?> <span><?php echo esc_html( soalito_opt( 'price_unit', 'تومان' ) ); ?></span></strong>
		</div>
		<a class="btn btn--primary" <?php echo soalito_href( $buy ); // phpcs:ignore ?>><?php echo soalito_glyph( 'cart' ); // phpcs:ignore ?><span>خرید از راست‌چین</span></a>
	</div>
<?php endif; ?>

<?php if ( soalito_opt( 'btt_on' ) ) : ?>
	<button type="button" class="to-top to-top--<?php echo esc_attr( soalito_opt( 'btt_style', 'clay' ) ); ?> to-top--<?php echo esc_attr( soalito_opt( 'btt_side', 'left' ) ); ?>" data-to-top data-offset="<?php echo absint( soalito_opt( 'btt_offset', 600 ) ); ?>" aria-label="بازگشت به بالای صفحه">
		<svg class="to-top__ring" viewBox="0 0 60 60" aria-hidden="true"><circle class="to-top__track" cx="30" cy="30" r="27"/><circle class="to-top__bar" cx="30" cy="30" r="27" pathLength="100" data-to-top-bar/></svg>
		<span class="to-top__cap"><?php echo soalito_glyph( 'arrow-up' ); // phpcs:ignore ?></span>
	</button>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
