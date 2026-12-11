<?php
/**
 * Compatibility strip.
 *
 * @package Soalito
 */

$items = soalito_rows( 'compat_items' );
if ( ! $items ) {
	return;
}
?>
<section class="compat" aria-labelledby="compat-title">
	<div class="wrap">
		<h2 class="compat__title" id="compat-title" data-reveal><?php echo esc_html( soalito_opt( 'compat_title' ) ); ?></h2>
		<ul class="compat__list">
			<?php foreach ( $items as $i => $it ) : ?>
				<li class="compat__item" data-reveal style="--d:<?php echo (int) $i; ?>">
					<?php echo soalito_icon3d( $it['icon'], 'md' ); // phpcs:ignore ?>
					<span class="compat__text">
						<strong><?php echo esc_html( $it['label'] ); ?></strong>
						<?php if ( $it['note'] ) : ?><small><?php echo esc_html( $it['note'] ); ?></small><?php endif; ?>
					</span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
