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
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#primary"><?php esc_html_e( 'رفتن به محتوای اصلی', 'moghimwp-sovalito' ); ?></a>

<header class="site-header" data-header>
	<div class="site-header__bar container">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'سوالیتو — صفحه اصلی', 'moghimwp-sovalito' ); ?>">
			<?php echo moghimwp_sovalito_brand_mark( 'md' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span class="brand__text">
				<strong class="brand__name">سوالیتو</strong>
				<small class="brand__tag">افزونه سوالات متداول وردپرس</small>
			</span>
		</a>

		<nav class="site-nav" id="site-nav" aria-label="<?php esc_attr_e( 'ناوبری اصلی', 'moghimwp-sovalito' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => '',
					'items_wrap'     => '<ul>%3$s</ul>',
					'fallback_cb'    => 'moghimwp_sovalito_fallback_menu',
					'depth'          => 1,
				)
			);
			?>
		</nav>

		<div class="site-header__actions">
			<a class="btn btn--primary btn--sm" data-magnetic href="<?php echo esc_url( home_url( '/#demos' ) ); ?>">
				<?php esc_html_e( 'مشاهده دمو', 'moghimwp-sovalito' ); ?>
			</a>
			<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="<?php esc_attr_e( 'باز کردن منو', 'moghimwp-sovalito' ); ?>" data-nav-toggle>
				<span class="nav-toggle__bars"></span>
			</button>
		</div>
	</div>
</header>
