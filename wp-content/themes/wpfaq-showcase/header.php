<?php
/**
 * Site header.
 *
 * @package MoghimWP_Sovalito
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#478589">
	<meta name="description" content="سوالیتو، افزونه سوالات متداول وردپرس برای مدیریت و نمایش FAQ در نوشته‌ها، برگه‌ها، دسته‌بندی‌ها و دسته محصولات ووکامرس با پشتیبانی از گوتنبرگ، المنتور و REST API است.">
	<meta name="robots" content="index,follow,max-image-preview:large">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-white text-slate-900 antialiased font-sans' ); ?> style="font-family:Vazirmatn,Tahoma,Arial,sans-serif">
<div class="sov-cursor-ring" aria-hidden="true"></div><div class="sov-cursor-dot" aria-hidden="true"></div>
<?php wp_body_open(); ?>

<a class="fixed start-4 top-4 z-[100] -translate-y-32 rounded-xl bg-slate-950 px-4 py-2 text-sm font-bold text-white shadow-lg transition focus:translate-y-0" href="#primary">
	<?php esc_html_e( 'رفتن به محتوای اصلی', 'moghimwp-sovalito' ); ?>
</a>

<header class="sov-header absolute inset-x-0 top-[18px] z-50 border-b border-white/60 bg-white/90 backdrop-blur-xl">
	<div class="mx-auto flex min-h-[78px] w-[min(1180px,calc(100%-32px))] items-center justify-between gap-6">
		<a class="group flex items-center gap-3" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<span class="grid h-11 w-11 place-items-center rounded-2xl bg-gradient-to-br from-teal-400 to-emerald-700 text-2xl font-black text-white shadow-lg shadow-[#478589]/20">؟</span>
			<span>
				<strong class="block text-[15px] font-extrabold tracking-tight text-slate-950">سوالیتو</strong>
				<small class="mt-0.5 block text-[11px] font-medium text-slate-500">افزونه سوالات متداول وردپرس</small>
			</span>
		</a>

		<nav class="hidden items-center gap-7 text-sm font-semibold text-slate-600 md:flex" aria-label="<?php esc_attr_e( 'ناوبری اصلی', 'moghimwp-sovalito' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'flex items-center gap-7',
					'fallback_cb'    => 'moghimwp_sovalito_fallback_menu',
					'depth'          => 1,
				)
			);
			?>
			<a class="rounded-xl bg-slate-950 px-4 py-2.5 text-white shadow-lg shadow-slate-950/10 transition hover:-translate-y-0.5 hover:bg-[#005A92]" href="<?php echo esc_url( home_url( '/#install' ) ); ?>">
				<?php esc_html_e( 'مشاهده دمو', 'moghimwp-sovalito' ); ?>
			</a>
		</nav>

		<a class="rounded-xl bg-slate-950 px-4 py-2.5 text-sm font-bold text-white md:hidden" href="#demos">دمو</a>
	</div>
</header>
