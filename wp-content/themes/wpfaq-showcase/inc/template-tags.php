<?php
/**
 * Template tags.
 *
 * @package Soalito
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Accessible FAQ accordion that mirrors the plugin's markup options.
 *
 * @param array $items Rows with q / a.
 * @param array $args  style, scheme, size, icon, title, search, multiple, first_open, id.
 */
function soalito_faq_widget( $items, $args = array() ) {
	$args = array_merge(
		array(
			'style'      => 'default',
			'scheme'     => 'teal',
			'size'       => 'md',
			'icon'       => 'chevron',
			'title'      => '',
			'search'     => false,
			'multiple'   => false,
			'first_open' => true,
			'id'         => 'faq',
			'class'      => '',
		),
		$args
	);
	$id    = sanitize_html_class( $args['id'] );
	$items = array_values( array_filter( $items, function ( $r ) {
		return ! empty( $r['q'] );
	} ) );
	if ( ! $items ) {
		return;
	}
	$classes = sprintf(
		'sq sq--%s sq-scheme--%s sq-size--%s sq-icon--%s %s',
		sanitize_html_class( $args['style'] ),
		sanitize_html_class( $args['scheme'] ),
		sanitize_html_class( $args['size'] ),
		sanitize_html_class( $args['icon'] ),
		esc_attr( $args['class'] )
	);
	?>
	<div class="<?php echo esc_attr( trim( $classes ) ); ?>" id="<?php echo esc_attr( $id ); ?>" data-sq<?php echo $args['multiple'] ? ' data-multiple' : ''; ?>>
		<?php if ( $args['title'] ) : ?>
			<p class="sq__title"><?php echo esc_html( $args['title'] ); ?></p>
		<?php endif; ?>
		<div class="sq__tools"<?php echo $args['search'] ? '' : ' hidden'; ?>>
			<label class="sq__search">
				<span class="screen-reader-text">جستجو در سوالات</span>
				<?php echo soalito_glyph( 'search' ); // phpcs:ignore ?>
				<input type="search" placeholder="جستجو در سوالات…" data-sq-search>
			</label>
			<button type="button" class="sq__toggle-all" data-sq-all aria-pressed="false">باز کردن همه</button>
		</div>
		<div class="sq__list">
			<?php foreach ( $items as $i => $row ) :
				$open  = $args['first_open'] && 0 === $i;
				$qid   = $id . '-q' . ( $i + 1 );
				?>
				<div class="sq__item<?php echo $open ? ' is-open' : ''; ?>" id="<?php echo esc_attr( $qid ); ?>">
					<h3 class="sq__h">
						<button type="button" class="sq__q" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $qid ); ?>-a" id="<?php echo esc_attr( $qid ); ?>-b">
							<span class="sq__num" aria-hidden="true"><?php echo esc_html( soalito_fa( $i + 1 ) ); ?></span>
							<span class="sq__qt"><?php echo esc_html( $row['q'] ); ?></span>
							<span class="sq__ic" aria-hidden="true"></span>
						</button>
					</h3>
					<div class="sq__a" id="<?php echo esc_attr( $qid ); ?>-a" role="region" aria-labelledby="<?php echo esc_attr( $qid ); ?>-b">
						<div class="sq__ai"><div class="sq__ap"><?php echo wp_kses_post( soalito_autop( $row['a'] ) ); ?></div></div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<p class="sq__empty" hidden>سوالی مطابق جستجوی شما پیدا نشد.</p>
	</div>
	<?php
}

/**
 * Minimal paragraph wrapper (keeps inline HTML, avoids double wrapping).
 */
function soalito_autop( $text ) {
	$text = trim( (string) $text );
	if ( '' === $text || preg_match( '~^<(p|ul|ol|div)[\s>]~i', $text ) ) {
		return $text;
	}
	return '<p>' . $text . '</p>';
}

/**
 * Primary navigation links (menu location or settings repeater).
 */
function soalito_nav_links( $class = 'nav__link' ) {
	if ( function_exists( 'has_nav_menu' ) && has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'items_wrap'     => '%3$s',
				'depth'          => 1,
				'fallback_cb'    => false,
			)
		);
		return;
	}
	foreach ( soalito_rows( 'nav_items' ) as $item ) {
		if ( empty( $item['label'] ) ) {
			continue;
		}
		printf( '<a class="%s" %s>%s</a>', esc_attr( $class ), soalito_href( $item['url'] ), esc_html( $item['label'] ) ); // phpcs:ignore
	}
}

/**
 * Logo (image or text + 3D tile).
 */
function soalito_logo() {
	$name = soalito_opt( 'brand_name', 'سوالیتو' );
	$img  = soalito_opt( 'logo_img' );
	echo '<a class="brand" href="' . esc_url( home_url( '/' ) ) . '" aria-label="' . esc_attr( $name ) . '">';
	if ( $img ) {
		echo '<img class="brand__img" src="' . esc_url( $img ) . '" alt="' . esc_attr( $name ) . '">';
	} else {
		echo soalito_icon3d( soalito_opt( 'logo_icon', 'tile:question:teal' ), 'xs' ); // phpcs:ignore
		echo '<span class="brand__text"><strong>' . esc_html( $name ) . '</strong>';
		$tag = soalito_opt( 'brand_tagline' );
		if ( $tag ) {
			echo '<small>' . esc_html( $tag ) . '</small>';
		}
		echo '</span>';
	}
	echo '</a>';
}
