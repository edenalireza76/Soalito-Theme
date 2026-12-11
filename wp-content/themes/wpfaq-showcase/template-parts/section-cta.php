<?php
/**
 * Closing call to action.
 *
 * @package Soalito
 */

?>
<section class="cta" id="cta">
	<div class="wrap">
		<div class="cta__card" data-reveal>
			<div class="cta__art" aria-hidden="true">
				<?php echo soalito_icon3d( soalito_opt( 'cta_icon', 'swatch-orange' ), 'xl' ); // phpcs:ignore ?>
			</div>
			<div class="cta__copy">
				<h2><?php echo esc_html( soalito_opt( 'cta_title' ) ); ?></h2>
				<p><?php echo esc_html( soalito_opt( 'cta_desc' ) ); ?></p>
			</div>
			<div class="cta__actions">
				<a class="btn btn--mint btn--lg btn--shine" <?php echo soalito_href( soalito_buy_link() ); // phpcs:ignore ?>><?php echo soalito_glyph( 'cart' ); // phpcs:ignore ?><span><?php echo esc_html( soalito_opt( 'cta_btn_text' ) ); ?></span></a>
				<?php if ( soalito_opt( 'price' ) ) : ?>
					<span class="cta__price"><?php echo esc_html( soalito_fa( soalito_opt( 'price' ) ) ); ?> <?php echo esc_html( soalito_opt( 'price_unit', 'تومان' ) ); ?></span>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
