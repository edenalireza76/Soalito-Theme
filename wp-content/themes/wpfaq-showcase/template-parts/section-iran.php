<?php
/**
 * Made in Iran: emblem with a rotating stamp + key points.
 *
 * @package Soalito
 */

$points = soalito_rows( 'iran_points' );
$stamp  = soalito_opt( 'iran_stamp' );
?>
<section class="sec <?php echo esc_attr( soalito_band() ); ?> iran" id="iran">
	<div class="wrap iran__layout">
		<div class="iran__emblem" data-reveal>
			<div class="emblem">
				<span class="emblem__ribbon" aria-hidden="true"><i></i><i></i><i></i></span>
				<div class="emblem__seal" data-parallax="-0.06">
					<?php if ( $stamp ) : ?>
						<svg class="emblem__stamp" viewBox="0 0 240 240" aria-hidden="true">
							<defs><path id="iran-stamp-path" d="M120 120m-96 0a96 96 0 1 1 192 0a96 96 0 1 1-192 0"/></defs>
							<text><textPath href="#iran-stamp-path"><?php echo esc_html( $stamp . $stamp ); ?></textPath></text>
						</svg>
					<?php endif; ?>
					<?php echo soalito_icon3d( soalito_opt( 'logo_icon', 'soalito-mark' ), 'xl' ); // phpcs:ignore ?>
				</div>
				<strong class="emblem__title"><?php echo esc_html( soalito_opt( 'iran_badge_title' ) ); ?></strong>
				<span class="emblem__text"><?php echo esc_html( soalito_opt( 'iran_badge_text' ) ); ?></span>
			</div>
		</div>

		<div class="iran__copy">
			<?php soalito_heading( soalito_opt( 'iran_kicker' ), soalito_opt( 'iran_title' ), soalito_opt( 'iran_desc' ), 'start' ); ?>
			<?php if ( $points ) : ?>
				<ul class="iran__points">
					<?php foreach ( $points as $i => $p ) : ?>
						<li class="iran__point" data-reveal style="--d:<?php echo (int) $i; ?>">
							<?php echo soalito_icon3d( $p['icon'], 'sm' ); // phpcs:ignore ?>
							<div>
								<h3><?php echo esc_html( $p['title'] ); ?></h3>
								<p><?php echo esc_html( $p['desc'] ); ?></p>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
</section>
