<?php
/**
 * Pre-purchase FAQ (rendered with the same widget the plugin ships).
 *
 * @package Soalito
 */

$items = soalito_rows( 'presale_items' );
if ( ! $items ) {
	return;
}
?>
<section class="sec presale" id="presale">
	<div class="wrap presale__layout">
		<div class="presale__aside">
			<?php soalito_heading( soalito_opt( 'presale_kicker' ), soalito_opt( 'presale_title' ), '', 'start' ); ?>
			<div class="help-card" data-reveal>
				<?php echo soalito_icon3d( 'tile:headset:teal', 'md' ); // phpcs:ignore ?>
				<div>
					<strong>جواب‌تان را پیدا نکردید؟</strong>
					<p>از بخش پرسش و پاسخ محصول در راست‌چین بپرسید؛ تیم پیکسی پاسخ می‌دهد.</p>
					<a class="link-arrow" <?php echo soalito_href( soalito_opt( 'support_link', soalito_buy_link() ) ); // phpcs:ignore ?>>پرسیدن در راست‌چین <?php echo soalito_glyph( 'arrow-l' ); // phpcs:ignore ?></a>
				</div>
			</div>
		</div>
		<div class="presale__list" data-reveal>
			<?php
			soalito_faq_widget(
				$items,
				array(
					'style'  => 'default',
					'scheme' => 'brand',
					'size'   => 'lg',
					'icon'   => 'plus',
					'id'     => 'presale-faq',
				)
			);
			?>
		</div>
	</div>
</section>
