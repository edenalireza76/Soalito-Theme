<?php
/**
 * Display methods — tabs with code samples on a patterned dark band.
 *
 * @package Soalito
 */

$tabs = soalito_rows( 'methods_tabs' );
if ( ! $tabs ) {
	return;
}
?>
<section class="sec sec--dark methods" id="methods">
	<div class="methods__pattern" aria-hidden="true"></div>
	<div class="wrap">
		<?php soalito_heading( soalito_opt( 'methods_kicker' ), soalito_opt( 'methods_title' ), soalito_opt( 'methods_desc' ), 'center', true ); ?>

		<div class="tabs" data-tabs data-reveal>
			<div class="tabs__rail">
				<div class="tabs__list" role="tablist" aria-label="روش‌های نمایش">
					<?php foreach ( $tabs as $i => $t ) : ?>
						<button type="button" role="tab" class="tabs__tab<?php echo 0 === $i ? ' is-active' : ''; ?>" id="mtab-<?php echo (int) $i; ?>" aria-controls="mpanel-<?php echo (int) $i; ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" tabindex="<?php echo 0 === $i ? '0' : '-1'; ?>">
							<?php echo soalito_icon3d( $t['icon'], 'sm' ); // phpcs:ignore ?>
							<span><?php echo esc_html( $t['title'] ); ?></span>
						</button>
					<?php endforeach; ?>
				</div>
			</div>
			<?php foreach ( $tabs as $i => $t ) :
				$lines = preg_split( '/\r\n|\r|\n/', (string) $t['code'] );
				?>
				<div class="tabs__panel" role="tabpanel" id="mpanel-<?php echo (int) $i; ?>" aria-labelledby="mtab-<?php echo (int) $i; ?>"<?php echo 0 === $i ? '' : ' hidden'; ?>>
					<div class="tabs__text">
						<span class="tabs__step" aria-hidden="true"><?php echo esc_html( soalito_fa( $i + 1 ) ); ?> / <?php echo esc_html( soalito_fa( count( $tabs ) ) ); ?></span>
						<h3><?php echo esc_html( $t['title'] ); ?></h3>
						<div><?php echo wp_kses_post( soalito_autop( $t['desc'] ) ); ?></div>
					</div>
					<?php if ( $t['code'] ) : ?>
						<div class="code-card">
							<div class="code-card__bar">
								<span class="code-card__file"><?php echo soalito_glyph( 'doc' ); // phpcs:ignore ?><?php echo esc_html( ! empty( $t['file'] ) ? $t['file'] : 'snippet' ); ?></span>
								<button type="button" class="copy-btn copy-btn--dark" data-copy-from="#mcode-<?php echo (int) $i; ?>"><?php echo soalito_glyph( 'copy' ); // phpcs:ignore ?><span>کپی</span></button>
							</div>
							<pre dir="auto"><code id="mcode-<?php echo (int) $i; ?>"><?php
							foreach ( $lines as $n => $line ) {
								$fa = preg_match( '/[\x{0600}-\x{06FF}]/u', $line ) ? ' cl--fa' : '';
								echo '<span class="cl' . $fa . '">' . esc_html( $line ) . '</span>'; // phpcs:ignore
							}
							?></code></pre>
						</div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
