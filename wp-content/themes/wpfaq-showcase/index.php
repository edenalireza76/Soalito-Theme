<?php
/**
 * Fallback template for posts and pages.
 *
 * @package Soalito
 */

get_header();
?>
<main id="main" class="site-main page-plain">
	<div class="wrap wrap--narrow">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class( 'entry' ); ?>>
					<h1 class="entry__title"><?php the_title(); ?></h1>
					<div class="entry__content"><?php the_content(); ?></div>
				</article>
			<?php endwhile; ?>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p>محتوایی یافت نشد.</p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
