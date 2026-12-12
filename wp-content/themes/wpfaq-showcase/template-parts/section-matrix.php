<?php
/**
 * Content-type support matrix.
 *
 * @package Soalito
 */

$rows = soalito_rows( 'matrix_rows' );
if ( ! $rows ) {
	return;
}
?>
<section class="sec <?php echo esc_attr( soalito_band() ); ?> matrix" id="matrix">
	<div class="wrap wrap--mid">
		<?php soalito_heading( soalito_opt( 'matrix_kicker' ), soalito_opt( 'matrix_title' ) ); ?>
		<div class="table-card" data-reveal>
			<table class="matrix__table">
				<thead>
					<tr><th scope="col">نوع محتوا</th><th scope="col">محل ثبت FAQ</th><th scope="col">وضعیت</th></tr>
				</thead>
				<tbody>
					<?php foreach ( $rows as $r ) :
						$state = in_array( $r['state'], array( 'yes', 'cond', 'no' ), true ) ? $r['state'] : 'yes';
						?>
						<tr>
							<th scope="row"><?php echo esc_html( $r['type'] ); ?></th>
							<td><?php echo esc_html( $r['where'] ); ?></td>
							<td><span class="status status--<?php echo esc_attr( $state ); ?>"><?php echo esc_html( $r['label'] ); ?></span></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<?php if ( soalito_opt( 'matrix_note' ) ) : ?>
			<p class="note" data-reveal><?php echo soalito_glyph( 'sparkle' ); // phpcs:ignore ?><span><?php echo esc_html( soalito_opt( 'matrix_note' ) ); ?></span></p>
		<?php endif; ?>
	</div>
</section>
