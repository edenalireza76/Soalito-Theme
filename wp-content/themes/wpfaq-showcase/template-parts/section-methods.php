<?php
/**
 * Display methods — tabs with code samples.
 *
 * @package Soalito
 */

$tabs = soalito_rows( 'methods_tabs' );
if ( ! $tabs ) {
	return;
}
?>
<section class="sec sec--dark methods" id="methods">
	<div class="wrap">
		<?php soalito_heading( soalito_opt( 'methods_kicker' ), soalito_opt( 'methods_title' ), soalito_opt( 'methods_desc' ), 'center', true ); ?>

		<div class="tabs" data-tabs data-reveal>
			<div class="tabs__list" role="tablist" aria-label="روش‌های نمایش">
				<?php foreach ( $tabs as $i => $t ) : ?>
					<button type="button" role="tab" class="tabs__tab<?php echo 0 === $i ? ' is-active' : ''; ?>" id="mtab-<?php echo (int) $i; ?>" aria-controls="mpanel-<?php echo (int) $i; ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" tabindex="<?php echo 0 === $i ? '0' : '-1'; ?>">
						<?php echo soalito_icon3d( $t['icon'], 'sm' ); // phpcs:ignore ?>
						<span><?php echo esc_html( $t['title'] ); ?></span>
					</button>
				<?php endforeach; ?>
			</div>
			<?php foreach ( $tabs as $i => $t ) : ?>
				<div class="tabs__panel" role="tabpanel" id="mpanel-<?php echo (int) $i; ?>" aria-labelledby="mtab-<?php echo (int) $i; ?>"<?php echo 0 === $i ? '' : ' hidden'; ?>>
					<div class="tabs__text">
						<h3><?php echo esc_html( $t['title'] ); ?></h3>
						<div><?php echo wp_kses_post( soalito_autop( $t['desc'] ) ); ?></div>
					</div>
					<?php if ( $t['code'] ) : ?>
						<div class="code-card">
							<div class="code-card__bar">
								<span class="device__dots" aria-hidden="true"><i></i><i></i><i></i></span>
								<button type="button" class="copy-btn copy-btn--dark" data-copy-from="#mcode-<?php echo (int) $i; ?>"><?php echo soalito_glyph( 'copy' ); // phpcs:ignore ?><span>کپی</span></button>
							</div>
							<pre dir="auto"><code id="mcode-<?php echo (int) $i; ?>"><?php echo esc_html( $t['code'] ); ?></code></pre>
						</div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
