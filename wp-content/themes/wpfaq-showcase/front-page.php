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
	foreach ( soalito_sections() as $section ) {
		get_template_part( 'template-parts/section', $section );
	}
	?>
</main>
<?php
get_footer();
