<?php
/**
 * Where the FAQ appears — plain, code-free list on the patterned dark band.
 *
 * @package Soalito
 */

$ways = soalito_rows( 'methods_tabs' );
if ( ! $ways ) {
	return;
}
?>
<section class="sec sec--dark methods" id="methods">
	<div class="methods__pattern" aria-hidden="true"></div>
	<div class="wrap">
		<?php soalito_heading( soalito_opt( 'methods_kicker' ), soalito_opt( 'methods_title' ), soalito_opt( 'methods_desc' ), 'center', true ); ?>
		<ul class="ways" data-inview style="--n:<?php echo (int) count( $ways ); ?>">
			<?php foreach ( $ways as $i => $w ) : ?>
				<li class="way" data-reveal style="--d:<?php echo (int) $i; ?>">
					<?php echo soalito_icon3d( $w['icon'], 'md' ); // phpcs:ignore ?>
					<h3 class="way__title"><?php echo esc_html( $w['title'] ); ?></h3>
					<p class="way__desc"><?php echo esc_html( wp_strip_all_tags( $w['desc'] ) ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
