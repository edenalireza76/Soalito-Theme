<?php
/**
 * Closing call to action: vivid patterned card with a cluster of 3D icons.
 *
 * @package Soalito
 */

$points = soalito_rows( 'hero_points' );
?>
<section class="cta" id="cta">
	<div class="wrap">
		<div class="cta__card" data-reveal>
			<div class="cta__pattern" aria-hidden="true"></div>

			<div class="cta__copy">
				<h2 class="cta__title">
					<?php if ( soalito_opt( 'cta_pre' ) ) : ?>
						<span class="cta__pre"><?php echo soalito_doodle( 'sparkle' ); // phpcs:ignore ?><?php echo esc_html( soalito_opt( 'cta_pre' ) ); ?></span>
					<?php endif; ?>
					<span class="cta__main"><?php echo soalito_rich( soalito_opt( 'cta_title' ) ); // phpcs:ignore -- escaped in soalito_rich(). ?></span>
				</h2>
				<p class="cta__desc"><?php echo esc_html( soalito_opt( 'cta_desc' ) ); ?></p>
				<div class="cta__actions">
					<a class="btn btn--light btn--lg btn--chip" <?php echo soalito_href( soalito_buy_link() ); // phpcs:ignore ?>>
						<span><?php echo esc_html( soalito_opt( 'cta_btn_text' ) ); ?></span>
						<span class="btn__chip" aria-hidden="true"><?php echo soalito_glyph( 'arrow-l' ); // phpcs:ignore ?></span>
					</a>
					<?php if ( soalito_opt( 'cta_btn2_text' ) ) : ?>
						<a class="btn btn--outline-light btn--lg" <?php echo soalito_href( soalito_opt( 'cta_btn2_url', '#showcase' ) ); // phpcs:ignore ?>><?php echo soalito_glyph( 'eye' ); // phpcs:ignore ?><span><?php echo esc_html( soalito_opt( 'cta_btn2_text' ) ); ?></span></a>
					<?php endif; ?>
				</div>
				<ul class="cta__points">
					<?php if ( soalito_opt( 'price' ) ) : ?>
						<li class="cta__price"><strong><?php echo esc_html( soalito_fa( soalito_opt( 'price' ) ) ); ?></strong> <?php echo esc_html( soalito_opt( 'price_unit', 'تومان' ) ); ?></li>
					<?php endif; ?>
					<?php foreach ( $points as $p ) : ?>
						<li><?php echo soalito_glyph( 'check' ); // phpcs:ignore ?><?php echo esc_html( $p['text'] ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="cta__art" aria-hidden="true">
				<span class="cta__ring"></span>
				<span class="cta__icon cta__icon--main"><?php echo soalito_icon3d( soalito_opt( 'cta_icon', 'palette-blue' ), 'xl' ); // phpcs:ignore ?></span>
				<span class="cta__icon cta__icon--a" data-parallax="0.12"><?php echo soalito_icon3d( 'woocommerce', 'lg' ); // phpcs:ignore ?></span>
				<span class="cta__icon cta__icon--b" data-parallax="-0.1"><?php echo soalito_icon3d( 'elementor', 'md' ); // phpcs:ignore ?></span>
				<span class="cta__icon cta__icon--c" data-parallax="0.18"><?php echo soalito_icon3d( 'swatch-orange', 'md' ); // phpcs:ignore ?></span>
				<span class="cta__icon cta__icon--d" data-parallax="-0.14"><?php echo soalito_icon3d( 'rankmath', 'sm' ); // phpcs:ignore ?></span>
				<span class="cta__note"><span class="cta__note-ic"><?php echo soalito_glyph( 'check' ); // phpcs:ignore ?></span>پاسخ با یک کلیک</span>
				<span class="cta__doodle"><?php echo soalito_doodle( 'loop' ); // phpcs:ignore ?></span>
			</div>
		</div>
	</div>
</section>
