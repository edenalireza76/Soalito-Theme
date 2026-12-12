<?php
/**
 * Landing page: renders enabled sections in the order chosen in the settings panel.
 *
 * @package Soalito
 */

get_header();
?>
<main id="main" class="site-main">
	<?php
	// Sections with their own background; the rest alternate paper/surface via soalito_band().
	$fixed_tones = array( 'hero' => 'paper', 'compat' => 'paper', 'methods' => 'dark', 'cta' => 'paper' );
	foreach ( soalito_sections() as $section ) {
		$GLOBALS['soalito_next_tone'] = isset( $fixed_tones[ $section ] ) ? $fixed_tones[ $section ] : null;
		get_template_part( 'template-parts/section', $section );
		if ( $GLOBALS['soalito_next_tone'] ) {
			$GLOBALS['soalito_prev_tone'] = $GLOBALS['soalito_next_tone'];
		}
	}
	?>
</main>
<?php
get_footer();
