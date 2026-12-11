<?php
/**
 * Features bento grid.
 *
 * @package Soalito
 */

$items = soalito_rows( 'features_items' );
?>
<section class="sec features" id="features">
	<div class="wrap">
		<?php soalito_heading( soalito_opt( 'features_kicker' ), soalito_opt( 'features_title' ), soalito_opt( 'features_desc' ) ); ?>
		<div class="bento">
			<?php foreach ( $items as $i => $it ) :
				$size = 'wide' === $it['size'] ? 'wide' : 'normal';
				$tone = in_array( $it['tone'], array( 'dark', 'brand' ), true ) ? $it['tone'] : 'light';
				?>
				<article class="bento__card bento__card--<?php echo esc_attr( $size ); ?> bento__card--<?php echo esc_attr( $tone ); ?>" data-reveal style="--d:<?php echo (int) ( $i % 3 ); ?>">
					<?php echo soalito_icon3d( $it['icon'], 'lg' ); // phpcs:ignore ?>
					<div class="bento__body">
						<h3 class="bento__title"><?php echo esc_html( $it['title'] ); ?></h3>
						<p class="bento__desc"><?php echo esc_html( $it['desc'] ); ?></p>
						<?php if ( ! empty( $it['extra'] ) ) : ?>
							<pre class="bento__code" dir="auto"><code><?php echo esc_html( $it['extra'] ); ?></code></pre>
						<?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
