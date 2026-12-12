<?php
/**
 * Customer reviews.
 *
 * @package Soalito
 */

$items = soalito_rows( 'reviews_items' );
if ( ! $items ) {
	return;
}
?>
<section class="sec <?php echo esc_attr( soalito_band() ); ?> reviews" id="reviews">
	<div class="wrap">
		<?php soalito_heading( soalito_opt( 'reviews_kicker' ), soalito_opt( 'reviews_title' ) ); ?>
		<div class="reviews__grid">
			<?php foreach ( $items as $i => $r ) :
				$stars = max( 1, min( 5, (int) $r['stars'] ? (int) $r['stars'] : 5 ) );
				$name  = trim( $r['name'] );
				?>
				<figure class="review" data-reveal style="--d:<?php echo (int) $i; ?>">
					<div class="review__stars" role="img" aria-label="<?php echo esc_attr( soalito_fa( $stars ) ); ?> از ۵ ستاره">
						<?php for ( $s = 1; $s <= 5; $s++ ) : ?>
							<span class="<?php echo $s <= $stars ? 'on' : 'off'; ?>"><?php echo soalito_glyph( 'star' ); // phpcs:ignore ?></span>
						<?php endfor; ?>
					</div>
					<blockquote class="review__quote"><p><?php echo esc_html( $r['quote'] ); ?></p></blockquote>
					<figcaption class="review__who">
						<?php if ( $r['avatar'] ) : ?>
							<img class="review__avatar" src="<?php echo esc_url( $r['avatar'] ); ?>" alt="" width="44" height="44" loading="lazy">
						<?php else : ?>
							<span class="review__avatar review__avatar--text" aria-hidden="true"><?php echo esc_html( function_exists( 'mb_substr' ) ? mb_substr( $name, 0, 1, 'UTF-8' ) : substr( $name, 0, 2 ) ); ?></span>
						<?php endif; ?>
						<span><strong><?php echo esc_html( $name ); ?></strong><small><?php echo esc_html( $r['role'] ); ?></small></span>
					</figcaption>
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>
