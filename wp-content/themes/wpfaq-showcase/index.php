<?php
/**
 * Generic fallback template.
 *
 * @package MoghimWP_Sovalito
 */

get_header();
?>
<main id="primary" class="py-32">
	<div class="mx-auto w-[min(980px,calc(100%-32px))]">
		<?php if ( have_posts() ) : ?>
			<div class="space-y-6">
				<?php while ( have_posts() ) : the_post(); ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'overflow-hidden rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10' ); ?>>
						<?php if ( is_singular() ) : ?>
							<h1 class="text-3xl font-black tracking-tight text-slate-950"><?php the_title(); ?></h1>
							<div class="prose prose-slate mt-8 max-w-none"><?php the_content(); ?></div>
						<?php else : ?>
							<h2 class="text-2xl font-black tracking-tight text-slate-950"><a class="hover:text-brand-600" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<div class="mt-5 text-sm leading-8 text-slate-600"><?php the_excerpt(); ?></div>
						<?php endif; ?>
					</article>
				<?php endwhile; ?>
			</div>
			<div class="mt-8"><?php the_posts_pagination(); ?></div>
		<?php else : ?>
			<section class="rounded-3xl border border-dashed border-slate-300 p-12 text-center">
				<h1 class="text-2xl font-black text-slate-950"><?php esc_html_e( 'محتوایی پیدا نشد', 'moghimwp-sovalito' ); ?></h1>
				<p class="mt-3 text-sm text-slate-500"><?php esc_html_e( 'در حال حاضر محتوایی برای نمایش وجود ندارد.', 'moghimwp-sovalito' ); ?></p>
			</section>
		<?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
