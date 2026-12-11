<?php
/**
 * Live showcase of the 14 plugin styles with the plugin's real design controls.
 *
 * @package Soalito
 */

$styles  = soalito_faq_styles();
$schemes = soalito_faq_schemes();
$skin    = soalito_opt( 'showcase_default_skin', 'default' );
$scheme  = soalito_opt( 'showcase_default_scheme', 'teal' );
if ( ! isset( $styles[ $skin ] ) ) {
	$skin = 'default';
}
if ( ! isset( $schemes[ $scheme ] ) ) {
	$scheme = 'teal';
}
$sizes = array( 'sm' => 'فشرده', 'md' => 'عادی', 'lg' => 'بزرگ' );
$icons = array( 'chevron' => 'شورون', 'plus' => 'بعلاوه', 'arrow' => 'فلش', 'caret' => 'فلش توپر', 'none' => 'بدون' );
?>
<section class="sec showcase" id="showcase">
	<div class="wrap">
		<?php soalito_heading( soalito_opt( 'showcase_kicker' ), soalito_opt( 'showcase_title' ), soalito_opt( 'showcase_desc' ) ); ?>

		<div class="lab" data-lab data-skin="<?php echo esc_attr( $skin ); ?>" data-scheme="<?php echo esc_attr( $scheme ); ?>" data-size="md" data-icon="chevron" data-reveal>
			<div class="lab__styles">
				<div class="lab__styles-head">
					<strong>استایل</strong>
					<span><span data-lab-count><?php echo esc_html( soalito_fa( array_search( $skin, array_keys( $styles ), true ) + 1 ) ); ?></span> از <?php echo esc_html( soalito_fa( count( $styles ) ) ); ?></span>
				</div>
				<div class="lab__style-list" role="radiogroup" aria-label="انتخاب استایل">
					<?php $n = 0; foreach ( $styles as $key => $st ) : $n++; ?>
						<button type="button" role="radio" class="style-opt<?php echo $key === $skin ? ' is-active' : ''; ?>" aria-checked="<?php echo $key === $skin ? 'true' : 'false'; ?>" data-style="<?php echo esc_attr( $key ); ?>" data-index="<?php echo esc_attr( soalito_fa( $n ) ); ?>">
							<span class="style-opt__thumb style-thumb--<?php echo esc_attr( $key ); ?>" aria-hidden="true"><i></i><i></i></span>
							<span class="style-opt__text">
								<strong><?php echo esc_html( $st['title'] ); ?></strong>
								<small><?php echo esc_html( $st['desc'] ); ?></small>
							</span>
						</button>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="lab__main">
				<div class="lab__controls">
					<div class="ctrl ctrl--schemes">
						<span class="ctrl__label">طرح رنگ <b data-lab-scheme-name><?php echo esc_html( $schemes[ $scheme ]['title'] ); ?></b></span>
						<div class="ctrl__swatches" role="radiogroup" aria-label="طرح رنگ">
							<?php foreach ( $schemes as $key => $sc ) : ?>
								<button type="button" role="radio" class="swatch<?php echo $key === $scheme ? ' is-active' : ''; ?>" aria-checked="<?php echo $key === $scheme ? 'true' : 'false'; ?>" style="--sw:<?php echo esc_attr( $sc['hex'] ); ?>" data-scheme="<?php echo esc_attr( $key ); ?>" data-name="<?php echo esc_attr( $sc['title'] ); ?>" title="<?php echo esc_attr( $sc['title'] ); ?>"><span class="screen-reader-text"><?php echo esc_html( $sc['title'] ); ?></span></button>
							<?php endforeach; ?>
						</div>
					</div>
					<div class="ctrl">
						<span class="ctrl__label">اندازه</span>
						<div class="seg" role="radiogroup" aria-label="اندازه">
							<?php foreach ( $sizes as $k => $label ) : ?>
								<button type="button" role="radio" class="seg__btn<?php echo 'md' === $k ? ' is-active' : ''; ?>" aria-checked="<?php echo 'md' === $k ? 'true' : 'false'; ?>" data-size="<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $label ); ?></button>
							<?php endforeach; ?>
						</div>
					</div>
					<div class="ctrl">
						<span class="ctrl__label">آیکون</span>
						<div class="seg" role="radiogroup" aria-label="آیکون">
							<?php foreach ( $icons as $k => $label ) : ?>
								<button type="button" role="radio" class="seg__btn<?php echo 'chevron' === $k ? ' is-active' : ''; ?>" aria-checked="<?php echo 'chevron' === $k ? 'true' : 'false'; ?>" data-icon="<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $label ); ?></button>
							<?php endforeach; ?>
						</div>
					</div>
					<div class="ctrl ctrl--toggles">
						<label class="tgl"><input type="checkbox" data-lab-toggle="search"><span class="tgl__ui" aria-hidden="true"></span>جستجو</label>
						<label class="tgl"><input type="checkbox" data-lab-toggle="multiple"><span class="tgl__ui" aria-hidden="true"></span>چند پاسخ همزمان</label>
						<label class="tgl"><input type="checkbox" data-lab-toggle="ltr"><span class="tgl__ui" aria-hidden="true"></span>LTR</label>
					</div>
				</div>

				<div class="lab__stage" data-bg="gray">
					<div class="lab__stage-bar">
						<span class="lab__stage-title"><b data-lab-style-name><?php echo esc_html( $styles[ $skin ]['title'] ); ?></b> · <span data-lab-style-desc><?php echo esc_html( $styles[ $skin ]['desc'] ); ?></span></span>
						<div class="seg seg--mini" role="radiogroup" aria-label="زمینه پیش‌نمایش">
							<button type="button" role="radio" class="seg__btn is-active" aria-checked="true" data-bg="gray">خاکستری</button>
							<button type="button" role="radio" class="seg__btn" aria-checked="false" data-bg="white">سفید</button>
							<button type="button" role="radio" class="seg__btn" aria-checked="false" data-bg="dark">تیره</button>
						</div>
					</div>
					<div class="lab__canvas" data-lab-canvas>
						<?php
						soalito_faq_widget(
							soalito_rows( 'showcase_items' ),
							array(
								'style'  => $skin,
								'scheme' => $scheme,
								'title'  => soalito_opt( 'showcase_canvas_title' ),
								'id'     => 'lab-faq',
								'search' => true,
							)
						);
						?>
					</div>
				</div>

				<div class="lab__code">
					<code data-lab-code>[wpfaq id="123" style="<?php echo esc_html( $skin ); ?>" scheme="<?php echo esc_html( $scheme ); ?>" size="md"]</code>
					<button type="button" class="copy-btn" data-copy-from="[data-lab-code]"><?php echo soalito_glyph( 'copy' ); // phpcs:ignore ?><span>کپی شورت‌کد</span></button>
				</div>
			</div>
		</div>
	</div>
</section>
