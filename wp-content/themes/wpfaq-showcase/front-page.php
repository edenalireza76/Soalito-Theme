<?php
/**
 * Front page: hero → features → style gallery → ecosystem → CTA.
 *
 * @package MoghimWP_Sovalito
 */

get_header();

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- icon helpers return static trusted markup.
$icon  = 'moghimwp_sovalito_icon';
$glyph = 'moghimwp_sovalito_glyph';
?>
<main id="primary">

	<!-- ============================ Hero ============================ -->
	<section id="top" class="hero" aria-labelledby="hero-title">
		<div class="hero__bg" aria-hidden="true">
			<span class="hero__grid"></span>
			<span class="hero__glow hero__glow--a" data-parallax="0.12"></span>
			<span class="hero__glow hero__glow--b" data-parallax="-0.08"></span>
		</div>

		<div class="container hero__inner">
			<div class="hero__copy">
				<p class="badge enter" style="--i:0"><span class="badge__dot" aria-hidden="true"></span>افزونه سوالات متداول وردپرس</p>
				<h1 id="hero-title" class="hero__title enter" style="--i:1">سوالات متداول سایت را <span class="hl">یک‌جا مدیریت</span> کنید.</h1>
				<p class="hero__lead enter" style="--i:2">سوالیتو یک افزونه حرفه‌ای برای مدیریت و نمایش سوالات متداول در وردپرس است. FAQ را به نوشته‌ها، برگه‌ها و دسته‌بندی‌های سایت متصل کنید و بدون تکرار محتوا، آن را با ظاهر دلخواه در سایت نمایش دهید.</p>

				<div class="hero__actions enter" style="--i:3">
					<a href="#demos" class="btn btn--primary" data-magnetic>مشاهده دمو <?php echo $glyph( 'arrow-start', 'btn__arrow' ); ?></a>
					<a href="#features" class="btn btn--ghost" data-magnetic>امکانات افزونه</a>
				</div>

				<ul class="hero__points enter" style="--i:4">
					<li><?php echo $icon( 'globe', 'sm' ); ?><span>وردپرس</span></li>
					<li><?php echo $icon( 'cart', 'sm' ); ?><span>ووکامرس</span></li>
					<li><?php echo $icon( 'sliders', 'sm' ); ?><span>تنظیمات یکپارچه</span></li>
				</ul>
			</div>

			<div class="hero__visual enter" style="--i:2">
				<div class="float-chip float-chip--a" data-parallax="-0.06" aria-hidden="true"><?php echo $icon( 'palette', 'sm' ); ?><span>۱۴ طرح آماده</span></div>
				<div class="float-chip float-chip--b" data-parallax="0.07" aria-hidden="true"><?php echo $icon( 'search', 'sm' ); ?><span>جستجوی سریع</span></div>

				<div class="win" data-cursor-theme="dark">
					<div class="win__bar" aria-hidden="true"><i></i><i></i><i></i></div>

					<div class="slider" data-sov-slider role="group" aria-roledescription="carousel" aria-label="پیش‌نمایش سوالیتو" tabindex="0">
						<div class="slide is-active" data-slide="0" role="group" aria-roledescription="slide" aria-label="۱ از ۳">
							<div class="slide__top"><div><span class="slide__kicker">نمایش سوالات متداول</span><strong class="slide__title">سوالات متداول راهنمای خرید</strong></div><span class="slide__chip">سوالیتو</span></div>
							<div class="admin-card">
								<div class="admin-card__head"><div><small>ویرایش نوشته در وردپرس</small><strong>راهنمای خرید</strong></div><span class="status-pill">منتشر شده</span></div>
								<div class="mini-faq">
									<div class="is-open"><div class="mini-faq__q"><strong>چطور می‌توانم وضعیت سفارشم را پیگیری کنم؟</strong><span aria-hidden="true">−</span></div><p>شماره سفارش را از حساب کاربری یا ایمیل تأیید سفارش پیدا کنید و وضعیت ارسال را از بخش پیگیری سفارش ببینید.</p></div>
									<div><div class="mini-faq__q"><strong>سفارش معمولاً چه زمانی ارسال می‌شود؟</strong><span aria-hidden="true">+</span></div></div>
									<div><div class="mini-faq__q"><strong>شرایط بازگشت کالا چیست؟</strong><span aria-hidden="true">+</span></div></div>
								</div>
							</div>
						</div>

						<div class="slide" data-slide="1" role="group" aria-roledescription="slide" aria-label="۲ از ۳" aria-hidden="true">
							<div class="slide__top"><div><span class="slide__kicker">انتخاب طرح نمایش</span><strong class="slide__title">ظاهر سوالات متداول را با طراحی سایت هماهنگ کنید</strong></div><span class="slide__chip">۱۴ طرح</span></div>
							<div class="style-board">
								<div class="style-board__list" aria-hidden="true"><span class="active"></span><span></span><span></span><span></span><span></span></div>
								<div class="style-board__preview">
									<div class="style-board__bar" aria-hidden="true"></div>
									<div class="style-board__row"><strong>سؤال اول</strong><?php echo $glyph( 'chev-down' ); ?></div>
									<div class="style-board__row"><strong>سؤال دوم</strong><?php echo $glyph( 'chev-down' ); ?></div>
									<div class="style-board__row active"><strong>سؤال سوم</strong><?php echo $glyph( 'chev-up' ); ?></div>
									<p class="style-board__note">پاسخ بدون خروج کاربر از صفحه نمایش داده می‌شود و تنظیمات ظاهری سایت روی آن اعمال می‌شود.</p>
								</div>
							</div>
						</div>

						<div class="slide" data-slide="2" role="group" aria-roledescription="slide" aria-label="۳ از ۳" aria-hidden="true">
							<div class="slide__top"><div><span class="slide__kicker">Content Flow</span><strong class="slide__title">یک محتوای FAQ، چند روش نمایش</strong></div><span class="slide__chip">مدیریت ساده</span></div>
							<div class="flow">
								<div class="flow__source"><span>FAQ</span><strong>محتوای FAQ</strong></div>
								<div class="flow__lines" aria-hidden="true"><i></i><i></i><i></i></div>
								<div class="flow__targets"><span>نوشته</span><span>دسته‌بندی</span><span>المنتور</span></div>
							</div>
							<p class="flow-note">محتوای FAQ را یک‌بار مدیریت کنید و در بخش‌های موردنیاز سایت نمایش دهید.</p>
						</div>
					</div>

					<div class="slider-ctrl">
						<button class="slider-ctrl__btn" type="button" data-slide-prev aria-label="اسلاید قبلی"><?php echo $glyph( 'chev-end' ); ?></button>
						<div class="dots">
							<button class="dot is-active" type="button" data-slide-dot="0" aria-label="اسلاید اول" aria-current="true"><i></i></button>
							<button class="dot" type="button" data-slide-dot="1" aria-label="اسلاید دوم"><i></i></button>
							<button class="dot" type="button" data-slide-dot="2" aria-label="اسلاید سوم"><i></i></button>
						</div>
						<button class="slider-ctrl__btn" type="button" data-slide-next aria-label="اسلاید بعدی"><?php echo $glyph( 'chev-start' ); ?></button>
						<button class="slider-ctrl__btn slider-ctrl__pause" type="button" data-slide-toggle aria-label="توقف نمایش خودکار"><span class="i-pause"><?php echo $glyph( 'pause' ); ?></span><span class="i-play"><?php echo $glyph( 'play' ); ?></span></button>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- ========================== Features ========================== -->
	<section id="features" class="section" aria-labelledby="features-title">
		<div class="container">
			<header class="section-head" data-reveal>
				<p class="eyebrow">مدیریت سوالات متداول در وردپرس</p>
				<h2 id="features-title">سوالات متداول را در همان بخشی از سایت نمایش دهید که کاربر به پاسخ نیاز دارد؛ <em>با مدیریت ساده و ظاهری هماهنگ با قالب.</em></h2>
				<p>سوالات و پاسخ‌ها را کنار محتوای مرتبط ثبت کنید و از همان اطلاعات در نمایش خودکار، شورت‌کد، بلوک گوتنبرگ یا ویجت المنتور استفاده کنید.</p>
			</header>

			<div class="bento" data-stagger>
				<article class="bento__item bento__item--a bento__item--tint has-icon" data-reveal data-cursor="surface">
					<?php echo $icon( 'layout' ); ?>
					<div>
						<h3>نمایش سوالات متداول در محل مناسب</h3>
						<p>برای هر نوشته، برگه، دسته‌بندی وبلاگ یا دسته‌بندی محصولات ووکامرس FAQ اختصاص دهید و سوالات متداول را نزدیک همان محتوایی نمایش دهید که کاربر به آن نیاز دارد.</p>
					</div>
					<div class="bento__visual tags" aria-hidden="true"><span class="tag tag--on">نوشته</span><span class="tag">برگه</span><span class="tag">دسته‌بندی وبلاگ</span><span class="tag">دسته‌بندی محصولات</span></div>
				</article>

				<article class="bento__item bento__item--b has-icon" data-reveal data-cursor="surface">
					<?php echo $icon( 'search' ); ?>
					<div>
						<h3>جستجوی سریع در سوال و پاسخ</h3>
						<p>جستجوی زنده در متن سوال و پاسخ، پیدا کردن اطلاعات موردنیاز را برای کاربر سریع‌تر و ساده‌تر می‌کند.</p>
					</div>
					<div class="bento__visual" aria-hidden="true">
						<div class="mini-search"><?php echo $glyph( 'search' ); ?><span>جستجو در سوالات…</span><b></b></div>
						<div class="mini-rows"><i></i><i></i><i></i></div>
					</div>
				</article>

				<article class="bento__item bento__item--c has-icon" data-reveal data-cursor="surface">
					<?php echo $icon( 'palette' ); ?>
					<div>
						<h3>طراحی FAQ متناسب با سایت</h3>
						<p>از میان ۱۴ طرح آماده انتخاب کنید و رنگ، فاصله، تایپوگرافی، آیکون و رفتار آکاردئون را مطابق طراحی سایت تنظیم کنید.</p>
					</div>
					<div class="bento__visual swatches" aria-hidden="true">
						<span class="sw" style="--sw:#0d9488"></span><span class="sw" style="--sw:#2563eb"></span><span class="sw" style="--sw:#4f46e5"></span><span class="sw" style="--sw:#059669"></span><span class="sw" style="--sw:#475569"></span>
					</div>
				</article>

				<article class="bento__item bento__item--d bento__item--tint has-icon" data-reveal data-cursor="surface">
					<?php echo $icon( 'plug' ); ?>
					<div>
						<h3>سازگار با ابزارهای محبوب وردپرس</h3>
						<p>سوالیتو با گوتنبرگ، المنتور، ووکامرس و REST API کار می‌کند و برای نمایش سوالات متداول، شورت‌کد و خروجی خودکار هم در اختیار شماست.</p>
					</div>
					<div class="bento__visual tags" aria-hidden="true"><span class="tag tag--on">گوتنبرگ</span><span class="tag">المنتور</span><span class="tag">ووکامرس</span><span class="tag">REST API</span><span class="tag">شورت‌کد</span></div>
				</article>
			</div>
		</div>
	</section>

	<!-- ======================== Style gallery ======================== -->
	<section id="demos" class="section section--tint" aria-labelledby="demos-title">
		<div class="container">
			<div class="gallery-head" data-reveal>
				<div class="section-head">
					<p class="eyebrow">دموی استایل‌های سوالیتو</p>
					<h2 id="demos-title">۱۴ سبک نمایش سوالات متداول را بررسی کنید.</h2>
					<p>طرح‌های مختلف را روی یک نمونه واقعی ببینید و قبل از انتخاب، فاصله‌ها، رنگ‌ها و رفتار آکاردئون را مقایسه کنید.</p>
				</div>
				<div class="count-chip">
					<?php echo $icon( 'palette', 'sm', 'light' ); ?>
					<div><strong>۱۴ طرح آماده</strong><span>قابل تنظیم با طراحی سایت</span></div>
				</div>
			</div>

			<div class="gallery">
				<aside class="picker" data-reveal aria-label="انتخاب طرح نمایش FAQ">
					<div class="picker__head"><strong>انتخاب طرح نمایش</strong><span id="activeStyleLabel">پیش‌فرض</span></div>
					<label class="picker__search">
						<span class="sr-only">جستجو بین طرح‌ها</span>
						<?php echo $glyph( 'search' ); ?>
						<input id="styleSearch" type="search" placeholder="جستجو بین طرح‌ها…" autocomplete="off">
					</label>
					<div id="styleJumps" class="picker__list" role="group" aria-label="فهرست طرح‌ها"></div>
					<p id="styleEmpty" class="picker__empty" role="status" hidden>طرحی با این نام پیدا نشد.</p>
				</aside>

				<div class="stage" id="showcaseStage" data-reveal="fade">
					<div class="stage__bar">
						<div>
							<span id="activeStyleEnglish" class="stage__en">Default</span>
							<h3 class="stage__title"><span id="activeStyleTitle">پیش‌فرض</span><span id="stageStatus" class="stage__status"><?php echo $glyph( 'check' ); ?>فعال شد</span></h3>
						</div>
						<div class="stage__tools">
							<button id="directionToggle" type="button" class="chip-btn" aria-label="تغییر جهت نمونه به LTR">LTR</button>
							<button id="expandDemo" type="button" class="chip-btn">باز کردن همه</button>
						</div>
					</div>

					<div class="stage__canvas" id="showcaseCanvas" data-style="default">
						<div id="showcasePreview" class="stage__content"></div>
						<div class="skeleton" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
					</div>

					<dl class="facts">
						<div><dt>جستجو</dt><dd>جستجوی سریع</dd></div>
						<div><dt>رفتار</dt><dd>کنترل آکاردئون</dd></div>
						<div><dt>داده</dt><dd>داده ساختاریافته FAQ</dd></div>
					</dl>
					<p id="sovLive" class="sr-only" role="status" aria-live="polite"></p>
				</div>
			</div>
		</div>
	</section>

	<!-- ========================= Ecosystem ========================= -->
	<section id="compat" class="section" aria-labelledby="compat-title">
		<div class="container">
			<header class="section-head" data-reveal>
				<p class="eyebrow">سازگاری</p>
				<h2 id="compat-title">سازگار با ابزارهای محبوب وردپرس</h2>
			</header>

			<div class="eco" data-stagger>
				<?php
				$tools = array(
					array( 'blocks', 'گوتنبرگ', 'بلوک سوالیتو را در ویرایشگر وردپرس قرار دهید و سوالات متداول را مستقیماً داخل محتوای صفحه نمایش دهید.' ),
					array( 'elementor', 'المنتور', 'ویجت سوالیتو را در صفحات و آرشیوهای ساخته‌شده با Elementor قرار دهید و تنظیمات نمایش را از همان محیط کنترل کنید.' ),
					array( 'bag', 'ووکامرس', 'برای دسته‌بندی‌های محصولات ووکامرس سوالات متداول تعریف کنید و پاسخ‌های مرتبط را در آرشیو نمایش دهید.' ),
					array( 'api', 'REST API', 'داده‌های FAQ منتشرشده را از REST API دریافت کنید و در رابط‌ها یا پروژه‌های سفارشی خود استفاده کنید.' ),
				);
				foreach ( $tools as $tool ) :
					?>
					<article class="eco__item has-icon" data-reveal>
						<?php echo $icon( $tool[0], 'lg', 'deep' ); ?>
						<h3><?php echo esc_html( $tool[1] ); ?></h3>
						<p><?php echo esc_html( $tool[2] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- ============================ CTA ============================ -->
	<section id="install" class="section section--tint" aria-labelledby="cta-title">
		<div class="container">
			<div class="cta" data-reveal="scale" data-cursor-theme="dark">
				<div class="cta__bg" aria-hidden="true">
					<span class="cta__orb cta__orb--a" data-parallax="0.1"></span>
					<span class="cta__orb cta__orb--b" data-parallax="-0.1"></span>
				</div>
				<div class="cta__inner">
					<div>
						<p class="eyebrow">سوالیتو؛ افزونه سوالات متداول وردپرس</p>
						<h2 id="cta-title">پاسخ پرسش‌های پرتکرار را در کنار محتوای مرتبط قرار دهید تا کاربر سریع‌تر به اطلاعات موردنیازش برسد.</h2>
						<p>محتوای سوالات متداول را یک‌بار مدیریت کنید و آن را با ظاهر هماهنگ و خوانا در بخش‌های موردنیاز سایت نمایش دهید.</p>
					</div>
					<a href="#demos" class="btn btn--light" data-magnetic>مشاهده دمو <?php echo $glyph( 'arrow-start', 'btn__arrow' ); ?></a>
				</div>
			</div>
		</div>
	</section>

</main>
<?php get_footer(); ?>
