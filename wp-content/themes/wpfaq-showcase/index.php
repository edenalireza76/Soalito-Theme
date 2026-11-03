<?php
/**
 * Generic fallback template.
 *
 * @package MoghimWP_Sovalito
 */

get_header();
?>
<main id="primary" class="page-main">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
					<?php if ( is_singular() ) : ?>
						<h1 class="entry__title"><?php the_title(); ?></h1>
						<div class="entry-content"><?php the_content(); ?></div>
					<?php else : ?>
						<h2 class="entry__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<div class="entry__excerpt"><?php the_excerpt(); ?></div>
					<?php endif; ?>
				</article>
			<?php endwhile; ?>
			<div class="pagination"><?php the_posts_pagination(); ?></div>
		<?php else : ?>
			<section class="empty-state">
				<h1><?php esc_html_e( 'محتوایی پیدا نشد', 'moghimwp-sovalito' ); ?></h1>
				<p><?php esc_html_e( 'در حال حاضر محتوایی برای نمایش وجود ندارد.', 'moghimwp-sovalito' ); ?></p>
			</section>
		<?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
