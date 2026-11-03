<?php
/**
 * Site footer.
 *
 * @package MoghimWP_Sovalito
 */
?>
<footer class="site-footer" data-cursor-theme="dark">
	<div class="container site-footer__grid">
		<div>
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php echo moghimwp_sovalito_brand_mark( 'md' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="brand__text">
					<strong class="brand__name">سوالیتو</strong>
					<small class="brand__tag">افزونه سوالات متداول وردپرس</small>
				</span>
			</a>
			<p class="site-footer__about">
				<?php esc_html_e( 'سوالات متداول را نزدیک محتوای مرتبط نگه دارید، پاسخ‌ها را یک‌بار مدیریت کنید و آن‌ها را با ظاهر منسجم در سایت نمایش دهید.', 'moghimwp-sovalito' ); ?>
			</p>
		</div>

		<nav aria-label="<?php esc_attr_e( 'دسترسی سریع', 'moghimwp-sovalito' ); ?>">
			<h2><?php esc_html_e( 'دسترسی سریع', 'moghimwp-sovalito' ); ?></h2>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/#demos' ) ); ?>">استایل‌های FAQ</a></li>
				<li><a href="<?php echo esc_url( home_url( '/#features' ) ); ?>">امکانات</a></li>
				<li><a href="<?php echo esc_url( home_url( '/#install' ) ); ?>">شروع استفاده</a></li>
			</ul>
		</nav>

		<div>
			<h2><?php esc_html_e( 'امکانات سوالیتو', 'moghimwp-sovalito' ); ?></h2>
			<p class="site-footer__note">سوالیتو برای وردپرس طراحی شده و از نمایش واکنش‌گرا، RTL، گوتنبرگ، Elementor، WooCommerce و REST API پشتیبانی می‌کند.</p>
		</div>
	</div>

	<div class="site-footer__bar">
		<div class="container">
			<p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> سوالیتو. <?php esc_html_e( 'تمامی حقوق محفوظ است.', 'moghimwp-sovalito' ); ?></p>
			<p><?php esc_html_e( 'محصولی از', 'moghimwp-sovalito' ); ?> <strong>MoghimWP</strong></p>
			<a class="to-top" href="#top"><?php echo moghimwp_sovalito_glyph( 'arrow-up' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'بازگشت به بالا', 'moghimwp-sovalito' ); ?></a>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
