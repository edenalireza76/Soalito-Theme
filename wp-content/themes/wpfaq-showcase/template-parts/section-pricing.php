<?php
/**
 * Pricing / buy box, modelled on the RTL-Theme product price box.
 *
 * @package Soalito
 */

$buy   = soalito_buy_link();
$docs  = soalito_opt( 'docs_link' );
$meta  = soalito_rows( 'price_meta' );
$inc   = soalito_rows( 'price_includes' );
$trust = soalito_rows( 'trust_items' );
?>
<section class="sec <?php echo esc_attr( soalito_band() ); ?> pricing" id="pricing">
	<div class="wrap">
		<?php soalito_heading( soalito_opt( 'pricing_kicker' ), soalito_opt( 'pricing_title' ), soalito_opt( 'pricing_desc' ) ); ?>

		<div class="price-card" data-reveal="scale">
			<div class="price-card__info">
				<div class="price-card__product">
					<?php echo soalito_icon3d( soalito_opt( 'logo_icon', 'soalito-mark' ), 'lg' ); // phpcs:ignore ?>
					<div>
						<h3><?php echo esc_html( soalito_opt( 'brand_name' ) ); ?></h3>
						<p><?php echo esc_html( soalito_opt( 'brand_tagline' ) ); ?></p>
					</div>
				</div>
				<?php if ( $inc ) : ?>
					<ul class="checklist">
						<?php foreach ( $inc as $row ) : ?>
							<li><span class="checklist__ic"><?php echo soalito_glyph( 'check' ); // phpcs:ignore ?></span><?php echo esc_html( $row['text'] ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

			<div class="price-card__box">
				<?php if ( soalito_opt( 'price_badge' ) ) : ?>
					<span class="price-card__badge"><?php echo soalito_glyph( 'shield' ); // phpcs:ignore ?><?php echo esc_html( soalito_opt( 'price_badge' ) ); ?></span>
				<?php endif; ?>
				<div class="price">
					<?php if ( soalito_opt( 'price_old' ) ) : ?>
						<del class="price__old"><?php echo esc_html( soalito_fa( soalito_opt( 'price_old' ) ) ); ?></del>
					<?php endif; ?>
					<span class="price__now"><?php echo esc_html( soalito_fa( soalito_opt( 'price' ) ) ); ?></span>
					<span class="price__unit"><?php echo esc_html( soalito_opt( 'price_unit', 'تومان' ) ); ?></span>
				</div>
				<?php if ( soalito_opt( 'price_note' ) ) : ?>
					<p class="price__note"><?php echo esc_html( soalito_opt( 'price_note' ) ); ?></p>
				<?php endif; ?>

				<a class="btn btn--primary btn--lg btn--block btn--shine" <?php echo soalito_href( $buy ); // phpcs:ignore ?>><?php echo soalito_glyph( 'cart' ); // phpcs:ignore ?><span><?php echo esc_html( soalito_opt( 'price_btn_text' ) ); ?></span></a>
				<?php if ( $docs ) : ?>
					<a class="btn btn--ghost btn--block" <?php echo soalito_href( $docs ); // phpcs:ignore ?>><?php echo soalito_glyph( 'doc' ); // phpcs:ignore ?><span><?php echo esc_html( soalito_opt( 'price_btn2_text' ) ); ?></span></a>
				<?php endif; ?>

				<?php if ( $meta ) : ?>
					<dl class="spec">
						<?php foreach ( $meta as $m ) : ?>
							<div class="spec__row"><dt><?php echo esc_html( $m['label'] ); ?></dt><dd><?php echo esc_html( soalito_fa( $m['value'] ) ); ?></dd></div>
						<?php endforeach; ?>
					</dl>
				<?php endif; ?>
			</div>
		</div>

		<?php if ( $trust ) : ?>
			<ul class="trust" data-reveal>
				<?php foreach ( $trust as $t ) : ?>
					<li><?php echo soalito_icon3d( $t['icon'], 'sm' ); // phpcs:ignore ?><span><?php echo esc_html( $t['text'] ); ?></span></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
