<?php
/**
 * Hero.
 *
 * @package Soalito
 */

$btn1_url = soalito_opt( 'hero_btn1_url', soalito_buy_link() );
$schemes  = soalito_faq_schemes();
?>
<section class="hero" id="top" aria-labelledby="hero-title">
	<div class="hero__bg" aria-hidden="true">
		<span class="hero__glow hero__glow--a"></span>
		<span class="hero__glow hero__glow--b"></span>
		<span class="hero__grid"></span>
	</div>

	<div class="wrap hero__layout">
		<div class="hero__copy">
			<?php if ( soalito_opt( 'hero_badge' ) ) : ?>
				<p class="pill pill--live" data-reveal><span class="pill__dot" aria-hidden="true"></span><?php echo esc_html( soalito_opt( 'hero_badge' ) ); ?></p>
			<?php endif; ?>

			<h1 class="hero__title" id="hero-title" data-reveal>
				<?php echo esc_html( soalito_opt( 'hero_title_a' ) ); ?>
				<span class="hero__hl"><?php echo esc_html( soalito_opt( 'hero_title_hl' ) ); ?></span>
				<?php echo esc_html( soalito_opt( 'hero_title_b' ) ); ?>
			</h1>

			<div class="hero__desc" data-reveal><?php echo wp_kses_post( soalito_opt( 'hero_desc' ) ); ?></div>

			<div class="hero__ctas" data-reveal>
				<a class="btn btn--primary btn--lg btn--shine" <?php echo soalito_href( $btn1_url ); // phpcs:ignore ?>>
					<?php echo soalito_glyph( 'cart' ); // phpcs:ignore ?>
					<span><?php echo esc_html( soalito_opt( 'hero_btn1_text' ) ); ?></span>
				</a>
				<?php if ( soalito_opt( 'hero_btn2_text' ) ) : ?>
					<a class="btn btn--ghost btn--lg" <?php echo soalito_href( soalito_opt( 'hero_btn2_url', '#showcase' ) ); // phpcs:ignore ?>>
						<?php echo soalito_glyph( 'eye' ); // phpcs:ignore ?>
						<span><?php echo esc_html( soalito_opt( 'hero_btn2_text' ) ); ?></span>
					</a>
				<?php endif; ?>
			</div>

			<?php $points = soalito_rows( 'hero_points' ); if ( $points ) : ?>
				<ul class="hero__points" data-reveal>
					<?php foreach ( $points as $p ) : ?>
						<li><?php echo soalito_glyph( 'check' ); // phpcs:ignore ?><?php echo esc_html( $p['text'] ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<div class="hero__stage" data-reveal>
			<?php if ( soalito_opt( 'hero_float_icons' ) ) : ?>
				<div class="hero__floats" aria-hidden="true">
					<span class="float float--1"><?php echo soalito_icon3d( 'palette-blue', 'lg' ); // phpcs:ignore ?></span>
					<span class="float float--2"><?php echo soalito_icon3d( 'woocommerce', 'md' ); // phpcs:ignore ?></span>
					<span class="float float--3"><?php echo soalito_icon3d( 'elementor', 'md' ); // phpcs:ignore ?></span>
					<span class="float float--4"><?php echo soalito_icon3d( 'swatch-orange', 'sm' ); // phpcs:ignore ?></span>
				</div>
			<?php endif; ?>

			<div class="device" data-hero-demo>
				<div class="device__bar">
					<span class="device__dots" aria-hidden="true"><i></i><i></i><i></i></span>
					<span class="device__label">پیش‌نمایش زنده سوالیتو</span>
				</div>
				<div class="device__body">
					<div class="device__schemes" role="group" aria-label="طرح رنگ نمونه">
						<?php foreach ( array( 'teal', 'blue', 'purple', 'amber', 'rose' ) as $i => $key ) : ?>
							<button type="button" class="swatch<?php echo 0 === $i ? ' is-active' : ''; ?>" style="--sw:<?php echo esc_attr( $schemes[ $key ]['hex'] ); ?>" data-hero-scheme="<?php echo esc_attr( $key ); ?>" aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>" title="<?php echo esc_attr( $schemes[ $key ]['title'] ); ?>"><span class="screen-reader-text"><?php echo esc_html( $schemes[ $key ]['title'] ); ?></span></button>
						<?php endforeach; ?>
					</div>
					<?php
					soalito_faq_widget(
						soalito_rows( 'hero_demo_items' ),
						array(
							'style'  => 'card',
							'scheme' => 'teal',
							'title'  => soalito_opt( 'hero_demo_title' ),
							'id'     => 'hero-faq',
						)
					);
					?>
				</div>
			</div>

			<div class="hero__chip hero__chip--schema" aria-hidden="true">
				<span class="hero__chip-ic"><?php echo soalito_glyph( 'check' ); // phpcs:ignore ?></span>
				<span><strong>FAQPage</strong> اسکیما ساخته شد</span>
			</div>
		</div>
	</div>

	<?php $stats = soalito_rows( 'hero_stats' ); if ( $stats ) : ?>
		<div class="wrap">
			<dl class="stats" data-reveal>
				<?php foreach ( $stats as $s ) :
					$num = soalito_en( $s['num'] );
					?>
					<div class="stats__item">
						<dt><?php echo esc_html( $s['label'] ); ?></dt>
						<dd><span data-count="<?php echo esc_attr( preg_replace( '/[^0-9.]/', '', $num ) ); ?>"><?php echo esc_html( soalito_fa( $s['num'] ) ); ?></span></dd>
					</div>
				<?php endforeach; ?>
			</dl>
		</div>
	<?php endif; ?>
</section>
