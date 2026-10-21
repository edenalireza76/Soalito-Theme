<?php
/**
 * Site footer.
 *
 * @package MoghimWP_Sovalito
 */
?>
<footer class="border-t border-slate-200 bg-slate-950 text-white">
	<div class="mx-auto grid w-[min(1180px,calc(100%-32px))] gap-10 py-12 md:grid-cols-[1.5fr_1fr_1fr]">
		<div>
			<a class="inline-flex items-center gap-3" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<span class="grid h-11 w-11 place-items-center rounded-2xl bg-gradient-to-br from-teal-400 to-emerald-700 text-2xl font-black shadow-lg shadow-teal-500/20">؟</span>
				<span>
					<strong class="block text-base font-extrabold">سوالیتو</strong>
					<small class="block text-xs text-slate-400">افزونه سوالات متداول وردپرس</small>
				</span>
			</a>
			<p class="mt-5 max-w-md text-sm leading-7 text-slate-400">
				<?php esc_html_e( 'سوالات متداول را نزدیک محتوای مرتبط نگه دارید، پاسخ‌ها را یک‌بار مدیریت کنید و آن‌ها را با ظاهر منسجم در سایت نمایش دهید.', 'moghimwp-sovalito' ); ?>
			</p>
		</div>

		<div>
			<h2 class="text-sm font-bold text-white"><?php esc_html_e( 'دسترسی سریع', 'moghimwp-sovalito' ); ?></h2>
			<ul class="mt-4 space-y-3 text-sm text-slate-400">
				<li><a class="transition hover:text-white" href="#demos">استایل‌های FAQ</a></li>
				<li><a class="transition hover:text-white" href="#features">امکانات</a></li>
				<li><a class="transition hover:text-white" href="#install">شروع استفاده</a></li>
			</ul>
		</div>

		<div>
			<h2 class="text-sm font-bold text-white"><?php esc_html_e( 'امکانات سوالیتو', 'moghimwp-sovalito' ); ?></h2>
			<p class="mt-4 text-sm leading-7 text-slate-400">سوالیتو برای وردپرس طراحی شده و از نمایش واکنش‌گرا، RTL، گوتنبرگ، Elementor، WooCommerce و REST API پشتیبانی می‌کند.</p>
		</div>
	</div>

	<div class="border-t border-white/10">
		<div class="mx-auto flex w-[min(1180px,calc(100%-32px))] flex-col gap-3 py-5 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
			<p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> سوالیتو. <?php esc_html_e( 'تمامی حقوق محفوظ است.', 'moghimwp-sovalito' ); ?></p>
			<p><?php esc_html_e( 'محصولی از', 'moghimwp-sovalito' ); ?> <strong class="text-slate-300">MoghimWP</strong></p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
