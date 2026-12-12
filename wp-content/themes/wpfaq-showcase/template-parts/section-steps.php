<?php
/**
 * Getting-started steps (a real sequence, so numbered).
 *
 * @package Soalito
 */

$steps = soalito_rows( 'steps_items' );
if ( ! $steps ) {
	return;
}
?>
<section class="sec <?php echo esc_attr( soalito_band() ); ?> steps" id="steps">
	<div class="wrap">
		<?php soalito_heading( soalito_opt( 'steps_kicker' ), soalito_opt( 'steps_title' ) ); ?>
		<ol class="steps__list" data-inview>
			<?php foreach ( $steps as $i => $s ) : ?>
				<li class="steps__item" data-reveal style="--d:<?php echo (int) $i; ?>">
					<span class="steps__num" aria-hidden="true"><?php echo esc_html( soalito_fa( $i + 1 ) ); ?></span>
					<h3><?php echo esc_html( $s['title'] ); ?></h3>
					<p><?php echo esc_html( $s['desc'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
