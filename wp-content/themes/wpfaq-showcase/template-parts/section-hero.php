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
				<p class="pill pill--iran" data-reveal><span class="flag-mini" aria-hidden="true"><i></i><i></i><i></i></span><?php echo esc_html( soalito_opt( 'hero_badge' ) ); ?></p>
			<?php endif; ?>

			<h1 class="hero__title" id="hero-title" data-reveal>
				<?php echo esc_html( soalito_opt( 'hero_title_a' ) ); ?>
				<span class="hero__hl"><span class="sel"><span class="sel__text"><?php echo esc_html( soalito_opt( 'hero_title_hl' ) ); ?></span><i class="sel__h sel__h--1" aria-hidden="true"></i><i class="sel__h sel__h--2" aria-hidden="true"></i><i class="sel__h sel__h--3" aria-hidden="true"></i><i class="sel__h sel__h--4" aria-hidden="true"></i><span class="sel__cursor" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 3l16 7-7 2.5L10.5 20z" fill="currentColor" stroke="#fff" stroke-width="1.6" stroke-linejoin="round"/></svg><span>پیکسی</span></span></span></span>
				<?php echo esc_html( soalito_opt( 'hero_title_b' ) ); ?>
			</h1>

			<div class="hero__desc" data-reveal><?php echo wp_kses_post( soalito_opt( 'hero_desc' ) ); ?></div>

			<div class="hero__ctas" data-reveal>
				<a class="btn btn--primary btn--lg btn--shine btn--chip" <?php echo soalito_href( $btn1_url ); // phpcs:ignore ?>>
					<span><?php echo esc_html( soalito_opt( 'hero_btn1_text' ) ); ?></span>
					<span class="btn__chip" aria-hidden="true"><?php echo soalito_glyph( 'arrow-l' ); // phpcs:ignore ?></span>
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
					<span class="float float--1" data-parallax="0.14"><?php echo soalito_icon3d( 'palette-blue', 'lg' ); // phpcs:ignore ?></span>
					<span class="float float--2" data-parallax="-0.1"><?php echo soalito_icon3d( 'woocommerce', 'md' ); // phpcs:ignore ?></span>
					<span class="float float--3" data-parallax="0.2"><?php echo soalito_icon3d( 'elementor', 'md' ); // phpcs:ignore ?></span>
					<span class="float float--4" data-parallax="-0.16"><?php echo soalito_icon3d( 'swatch-orange', 'sm' ); // phpcs:ignore ?></span>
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
			<ul class="stats">
				<?php foreach ( $stats as $i => $s ) :
					$num = soalito_en( $s['num'] );
					?>
					<li class="stat" data-reveal style="--d:<?php echo (int) $i; ?>">
						<?php echo soalito_icon3d( ! empty( $s['icon'] ) ? $s['icon'] : 'tile:sparkle:teal', 'md' ); // phpcs:ignore ?>
						<span class="stat__num"><span data-count="<?php echo esc_attr( preg_replace( '/[^0-9.]/', '', $num ) ); ?>"><?php echo esc_html( soalito_fa( $s['num'] ) ); ?></span></span>
						<span class="stat__label"><?php echo esc_html( $s['label'] ); ?></span>
						<?php if ( 0 === $i ) : ?><span class="stat__badge" aria-hidden="true"><?php echo soalito_doodle( 'sparkle' ); // phpcs:ignore ?></span><?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>
</section>
