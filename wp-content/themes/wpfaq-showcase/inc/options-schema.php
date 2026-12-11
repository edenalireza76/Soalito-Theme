<?php
/**
 * Single source of truth for every theme setting.
 * The native panel (options-panel.php) and the Redux bridge (redux-bridge.php)
 * are both generated from this array, and defaults are read from it.
 *
 * Field types: text, textarea, html, code, color, media, switch, select,
 * number, icon, repeater, sections.
 *
 * @package Soalito
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Landing sections that can be toggled and re-ordered.
 */
function soalito_section_catalog() {
	return array(
		'hero'      => 'هیرو (معرفی اصلی)',
		'compat'    => 'سازگاری با ابزارها',
		'showcase'  => 'شوکیس زنده ۱۴ استایل',
		'features'  => 'ویژگی‌ها (بنتو)',
		'methods'   => 'روش‌های نمایش و کد',
		'steps'     => 'مراحل شروع',
		'matrix'    => 'جدول پشتیبانی محتوا',
		'pricing'   => 'باکس قیمت و خرید',
		'reviews'   => 'نظرات مشتریان',
		'presale'   => 'سوالات پیش از خرید',
		'cta'       => 'دعوت به خرید پایانی',
	);
}

function soalito_schema() {
	static $schema = null;
	if ( null !== $schema ) {
		return $schema;
	}

	$sections_default = array();
	foreach ( array_keys( soalito_section_catalog() ) as $k ) {
		$sections_default[] = array( 'key' => $k, 'on' => '1' );
	}

	$schema = array(

		/* ------------------------------------------------------------------ */
		array(
			'id'     => 'general',
			'title'  => 'عمومی و برند',
			'icon'   => 'dashicons-admin-home',
			'fields' => array(
				array( 'id' => 'brand_name', 'type' => 'text', 'title' => 'نام برند', 'default' => 'سوالیتو' ),
				array( 'id' => 'brand_tagline', 'type' => 'text', 'title' => 'زیرعنوان برند', 'default' => 'افزونه سوالات متداول وردپرس' ),
				array( 'id' => 'logo_img', 'type' => 'media', 'title' => 'تصویر لوگو', 'desc' => 'اگر خالی باشد، لوگوی متنی با آیکون سه‌بعدی نمایش داده می‌شود.', 'default' => '' ),
				array( 'id' => 'logo_icon', 'type' => 'icon', 'title' => 'آیکون لوگوی متنی', 'default' => 'tile:question:teal' ),
				array( 'id' => 'rtl_buy_link', 'type' => 'text', 'title' => 'لینک خرید در راست‌چین', 'default' => 'https://www.rtl-theme.com/soalito-wordpress-plugin/' ),
				array( 'id' => 'docs_link', 'type' => 'text', 'title' => 'لینک راهنمای کامل (PDF یا صفحه آموزش)', 'default' => '' ),
				array( 'id' => 'support_link', 'type' => 'text', 'title' => 'لینک پشتیبانی / ثبت تیکت', 'default' => 'https://www.rtl-theme.com/soalito-wordpress-plugin/' ),
				array( 'id' => 'enable_reveal', 'type' => 'switch', 'title' => 'انیمیشن ظاهر شدن هنگام اسکرول', 'desc' => 'تنظیم «کاهش حرکت» دستگاه کاربر همیشه رعایت می‌شود.', 'default' => '1' ),
			),
		),

		/* ------------------------------------------------------------------ */
		array(
			'id'     => 'colors',
			'title'  => 'رنگ‌بندی و تایپوگرافی',
			'icon'   => 'dashicons-art',
			'fields' => array(
				array(
					'id'      => 'palette',
					'type'    => 'select',
					'title'   => 'پالت آماده',
					'desc'    => 'همه پالت‌ها در طیف فیروزه‌ای هستند. برای استفاده از رنگ‌های دستی زیر، «سفارشی» را انتخاب کنید.',
					'options' => array(
						'teal'   => 'فیروزه‌ای عمیق (پیش‌فرض)',
						'lagoon' => 'مردابی (آبی‌تر)',
						'pine'   => 'کاج (سبزتر)',
						'custom' => 'سفارشی (از رنگ‌های زیر)',
					),
					'default' => 'teal',
				),
				array( 'id' => 'c_brand', 'type' => 'color', 'title' => 'رنگ اصلی (دکمه‌ها و لینک‌ها)', 'default' => '#0E7F72' ),
				array( 'id' => 'c_brand_bright', 'type' => 'color', 'title' => 'رنگ اصلی روشن (آیکون و هایلایت)', 'default' => '#17A08F' ),
				array( 'id' => 'c_mint', 'type' => 'color', 'title' => 'رنگ نعنایی (تاکید روی زمینه تیره)', 'default' => '#7FE3D2' ),
				array( 'id' => 'c_ink', 'type' => 'color', 'title' => 'رنگ تیتر', 'default' => '#0A2528' ),
				array( 'id' => 'c_text', 'type' => 'color', 'title' => 'رنگ متن', 'default' => '#22393C' ),
				array( 'id' => 'c_muted', 'type' => 'color', 'title' => 'رنگ متن توضیحی', 'default' => '#557074' ),
				array( 'id' => 'c_paper', 'type' => 'color', 'title' => 'پس‌زمینه صفحه', 'default' => '#F3F7F6' ),
				array( 'id' => 'c_night', 'type' => 'color', 'title' => 'پس‌زمینه بخش‌های تیره', 'default' => '#06201F' ),
				array( 'id' => 'c_night_2', 'type' => 'color', 'title' => 'کارت‌های تیره', 'default' => '#0C2F2D' ),
				array( 'id' => 'c_sun', 'type' => 'color', 'title' => 'رنگ گرم (ستاره و نشان تخفیف)', 'default' => '#F2A93B' ),
				array( 'id' => 'radius_base', 'type' => 'number', 'title' => 'گردی گوشه کارت‌ها (px)', 'default' => '22' ),
				array( 'id' => 'btn_radius', 'type' => 'text', 'title' => 'گردی گوشه دکمه‌ها', 'desc' => 'مثلاً 14px یا 999px برای کپسولی', 'default' => '14px' ),
				array( 'id' => 'font_name', 'type' => 'text', 'title' => 'نام خانواده فونت', 'default' => 'Peyda' ),
				array( 'id' => 'font_woff2', 'type' => 'media', 'title' => 'فایل فونت WOFF2 سفارشی', 'desc' => 'خالی = فونت پیدا (۹ وزن، محلی داخل قالب).', 'default' => '' ),
				array( 'id' => 'font_css_url', 'type' => 'text', 'title' => 'لینک CSS فونت خارجی', 'default' => '' ),
				array( 'id' => 'base_font_size', 'type' => 'number', 'title' => 'اندازه فونت پایه (px)', 'default' => '16' ),
			),
		),

		/* ------------------------------------------------------------------ */
		array(
			'id'     => 'header',
			'title'  => 'هدر و منو',
			'icon'   => 'dashicons-menu',
			'fields' => array(
				array( 'id' => 'announce_on', 'type' => 'switch', 'title' => 'نوار اعلان بالای سایت', 'default' => '1' ),
				array( 'id' => 'announce_text', 'type' => 'text', 'title' => 'متن نوار اعلان', 'default' => 'نسخه ۱.۱.۰ سوالیتو منتشر شد؛ ۶ ماه پشتیبانی و ضمانت بازگشت وجه راست‌چین' ),
				array( 'id' => 'announce_link_text', 'type' => 'text', 'title' => 'متن لینک نوار اعلان', 'default' => 'مشاهده در راست‌چین' ),
				array( 'id' => 'announce_link', 'type' => 'text', 'title' => 'لینک نوار اعلان', 'desc' => 'خالی = لینک خرید راست‌چین', 'default' => '' ),
				array( 'id' => 'header_sticky', 'type' => 'switch', 'title' => 'هدر چسبان', 'default' => '1' ),
				array(
					'id'      => 'nav_items',
					'type'    => 'repeater',
					'title'   => 'آیتم‌های منو',
					'desc'    => 'اگر در «نمایش ← فهرست‌ها» منوی اصلی تعریف شود، آن منو جایگزین این لیست می‌شود.',
					'fields'  => array(
						array( 'id' => 'label', 'type' => 'text', 'title' => 'عنوان' ),
						array( 'id' => 'url', 'type' => 'text', 'title' => 'لینک' ),
					),
					'default' => array(
						array( 'label' => 'استایل‌ها', 'url' => '#showcase' ),
						array( 'label' => 'ویژگی‌ها', 'url' => '#features' ),
						array( 'label' => 'روش نمایش', 'url' => '#methods' ),
						array( 'label' => 'قیمت', 'url' => '#pricing' ),
						array( 'label' => 'سوالات', 'url' => '#presale' ),
					),
				),
				array( 'id' => 'header_btn_text', 'type' => 'text', 'title' => 'متن دکمه هدر', 'default' => 'خرید از راست‌چین' ),
				array( 'id' => 'header_show_price', 'type' => 'switch', 'title' => 'نمایش قیمت کنار دکمه هدر (دسکتاپ)', 'default' => '0' ),
				array( 'id' => 'header_phone', 'type' => 'text', 'title' => 'شماره تماس (اختیاری)', 'default' => '' ),
			),
		),

		/* ------------------------------------------------------------------ */
		array(
			'id'     => 'hero',
			'title'  => 'هیرو',
			'icon'   => 'dashicons-star-filled',
			'fields' => array(
				array( 'id' => 'hero_badge', 'type' => 'text', 'title' => 'نشان بالای تیتر', 'default' => 'نسخه ۱.۱.۰ · محصول رسمی راست‌چین' ),
				array( 'id' => 'hero_title_a', 'type' => 'text', 'title' => 'تیتر – بخش اول', 'default' => 'سوالات متداول سایتت را' ),
				array( 'id' => 'hero_title_hl', 'type' => 'text', 'title' => 'تیتر – بخش برجسته', 'default' => 'یک‌بار بنویس،' ),
				array( 'id' => 'hero_title_b', 'type' => 'text', 'title' => 'تیتر – بخش پایانی', 'default' => 'هر جا خواستی نشان بده' ),
				array( 'id' => 'hero_desc', 'type' => 'html', 'title' => 'توضیح هیرو', 'default' => 'سوالیتو FAQ هر نوشته، برگه، دسته وبلاگ و دسته محصول ووکامرس را کنار همان محتوا ذخیره می‌کند و با <strong>۱۴ استایل آماده</strong>، شورت‌کد، بلوک گوتنبرگ، ویجت المنتور و اسکیمای خودکار گوگل نمایش می‌دهد.' ),
				array( 'id' => 'hero_btn1_text', 'type' => 'text', 'title' => 'دکمه اصلی', 'default' => 'خرید و دانلود از راست‌چین' ),
				array( 'id' => 'hero_btn1_url', 'type' => 'text', 'title' => 'لینک دکمه اصلی', 'desc' => 'خالی = لینک خرید راست‌چین', 'default' => '' ),
				array( 'id' => 'hero_btn2_text', 'type' => 'text', 'title' => 'دکمه دوم', 'default' => 'دیدن ۱۴ استایل زنده' ),
				array( 'id' => 'hero_btn2_url', 'type' => 'text', 'title' => 'لینک دکمه دوم', 'default' => '#showcase' ),
				array(
					'id'      => 'hero_points',
					'type'    => 'repeater',
					'title'   => 'نکات زیر دکمه‌ها',
					'fields'  => array( array( 'id' => 'text', 'type' => 'text', 'title' => 'متن' ) ),
					'default' => array(
						array( 'text' => '۶ ماه پشتیبانی رایگان' ),
						array( 'text' => 'ضمانت بازگشت وجه' ),
						array( 'text' => 'بروزرسانی مادام‌العمر' ),
					),
				),
				array(
					'id'      => 'hero_stats',
					'type'    => 'repeater',
					'title'   => 'آمار هیرو',
					'fields'  => array(
						array( 'id' => 'icon', 'type' => 'icon', 'title' => 'آیکون' ),
						array( 'id' => 'num', 'type' => 'text', 'title' => 'عدد' ),
						array( 'id' => 'label', 'type' => 'text', 'title' => 'برچسب' ),
					),
					'default' => array(
						array( 'icon' => 'palette-blue', 'num' => '14', 'label' => 'استایل آماده برای هر سلیقه' ),
						array( 'icon' => 'swatch-orange', 'num' => '10', 'label' => 'طیف رنگی هماهنگ با برند' ),
						array( 'icon' => 'layout-purple', 'num' => '5', 'label' => 'مسیر نمایش از یک داده' ),
						array( 'icon' => 'swatch-teal', 'num' => '4', 'label' => 'محل ثبت FAQ در سایت' ),
					),
				),
				array( 'id' => 'hero_demo_title', 'type' => 'text', 'title' => 'عنوان کارت پیش‌نمایش', 'default' => 'سوالات متداول ارسال' ),
				array(
					'id'      => 'hero_demo_items',
					'type'    => 'repeater',
					'title'   => 'سوالات کارت پیش‌نمایش هیرو',
					'fields'  => array(
						array( 'id' => 'q', 'type' => 'text', 'title' => 'سوال' ),
						array( 'id' => 'a', 'type' => 'textarea', 'title' => 'پاسخ' ),
					),
					'default' => array(
						array( 'q' => 'ارسال سفارش چقدر طول می‌کشد؟', 'a' => 'سفارش‌ها ظرف ۲۴ ساعت ارسال می‌شوند و معمولاً ۲ تا ۴ روز کاری می‌رسند.' ),
						array( 'q' => 'می‌توانم محصول را مرجوع کنم؟', 'a' => 'بله، تا ۷ روز پس از دریافت و در صورت سالم بودن بسته‌بندی.' ),
						array( 'q' => 'گارانتی ارائه می‌دهید؟', 'a' => 'همه محصولات ۱۸ ماه گارانتی رسمی دارند.' ),
					),
				),
				array( 'id' => 'hero_float_icons', 'type' => 'switch', 'title' => 'آیکون‌های سه‌بعدی شناور اطراف کارت', 'default' => '1' ),
			),
		),

		/* ------------------------------------------------------------------ */
		array(
			'id'     => 'compat',
			'title'  => 'سازگاری',
			'icon'   => 'dashicons-admin-plugins',
			'fields' => array(
				array( 'id' => 'compat_title', 'type' => 'text', 'title' => 'عنوان', 'default' => 'کنار ابزارهایی که هر روز با آن‌ها کار می‌کنید' ),
				array(
					'id'      => 'compat_items',
					'type'    => 'repeater',
					'title'   => 'لوگوها',
					'fields'  => array(
						array( 'id' => 'icon', 'type' => 'icon', 'title' => 'آیکون' ),
						array( 'id' => 'label', 'type' => 'text', 'title' => 'نام' ),
						array( 'id' => 'note', 'type' => 'text', 'title' => 'توضیح کوتاه' ),
					),
					'default' => array(
						array( 'icon' => 'woocommerce', 'label' => 'ووکامرس', 'note' => 'FAQ دسته محصول' ),
						array( 'icon' => 'elementor', 'label' => 'المنتور', 'note' => 'ویجت اختصاصی' ),
						array( 'icon' => 'tile:block:blue', 'label' => 'گوتنبرگ', 'note' => 'بلوک پویا' ),
						array( 'icon' => 'rankmath', 'label' => 'رنک‌مث', 'note' => 'بدون اسکیمای تکراری' ),
						array( 'icon' => 'yoast', 'label' => 'یوست', 'note' => 'بدون اسکیمای تکراری' ),
						array( 'icon' => 'aioseo', 'label' => 'AIOSEO', 'note' => 'بدون اسکیمای تکراری' ),
					),
				),
			),
		),

		/* ------------------------------------------------------------------ */
		array(
			'id'     => 'showcase',
			'title'  => 'شوکیس ۱۴ استایل',
			'icon'   => 'dashicons-layout',
			'fields' => array(
				array( 'id' => 'showcase_kicker', 'type' => 'text', 'title' => 'برچسب کوچک', 'default' => 'پیش‌نمایش زنده' ),
				array( 'id' => 'showcase_title', 'type' => 'text', 'title' => 'عنوان', 'desc' => 'برای رنگی کردن بخشی از عنوان، آن را بین دو ستاره بگذارید: *متن*', 'default' => '۱۴ استایل، *۱۰ طیف رنگ*' ),
				array( 'id' => 'showcase_desc', 'type' => 'textarea', 'title' => 'توضیح', 'default' => 'استایل، رنگ، اندازه و آیکون را عوض کنید؛ دقیقاً همان گزینه‌هایی که در تب «طراحی» افزونه دارید.' ),
				array( 'id' => 'showcase_canvas_title', 'type' => 'text', 'title' => 'عنوان ویجت نمونه', 'default' => 'سوالات متداول' ),
				array(
					'id'      => 'showcase_default_skin',
					'type'    => 'select',
					'title'   => 'استایل پیش‌فرض',
					'options' => soalito_pluck( soalito_faq_styles(), 'title' ),
					'default' => 'default',
				),
				array(
					'id'      => 'showcase_default_scheme',
					'type'    => 'select',
					'title'   => 'طرح رنگ پیش‌فرض',
					'options' => soalito_pluck( soalito_faq_schemes(), 'title' ),
					'default' => 'teal',
				),
				array(
					'id'      => 'showcase_items',
					'type'    => 'repeater',
					'title'   => 'سوالات نمونه',
					'fields'  => array(
						array( 'id' => 'q', 'type' => 'text', 'title' => 'سوال' ),
						array( 'id' => 'a', 'type' => 'html', 'title' => 'پاسخ' ),
					),
					'default' => array(
						array( 'q' => 'سوالیتو برای چه نوع محتوایی مناسب است؟', 'a' => 'برای <strong>نوشته‌ها، برگه‌ها، دسته‌های وبلاگ و دسته‌های محصول ووکامرس</strong> می‌توانید FAQ ثبت کنید و همان داده را در مسیرهای مختلف نمایش دهید.' ),
						array( 'q' => 'آیا باید FAQ را برای هر صفحه دوباره بسازم؟', 'a' => 'خیر. FAQ یک‌بار روی نوشته یا دسته ذخیره می‌شود و با شورت‌کد، بلوک یا ویجت المنتور (با شناسه همان نوشته) در هر جای دیگر سایت قابل نمایش است.' ),
						array( 'q' => 'ظاهر سوالات چقدر قابل تنظیم است؟', 'a' => 'علاوه بر ۱۴ استایل و ۱۰ طرح رنگ، رنگ‌ها، فونت، اندازه، وزن، گردی گوشه، فاصله، آیکون و جلوه هاور جداگانه قابل تغییرند.' ),
						array( 'q' => 'برای سایت فارسی و راست‌چین آماده است؟', 'a' => 'بله. چیدمان با ویژگی‌های منطقی CSS برای RTL و LTR ساخته شده و فونت وزیرمتن به‌صورت محلی داخل افزونه قرار دارد.' ),
						array( 'q' => 'اسکیمای گوگل را هم می‌سازد؟', 'a' => 'بله، JSON-LD از نوع FAQPage تولید می‌شود. اگر افزونه سئوی دیگری همین کار را انجام می‌دهد، با یک کلید خاموشش کنید.' ),
					),
				),
			),
		),

		/* ------------------------------------------------------------------ */
		array(
			'id'     => 'features',
			'title'  => 'ویژگی‌ها',
			'icon'   => 'dashicons-screenoptions',
			'fields' => array(
				array( 'id' => 'features_kicker', 'type' => 'text', 'title' => 'برچسب کوچک', 'default' => 'چرا سوالیتو' ),
				array( 'id' => 'features_title', 'type' => 'text', 'title' => 'عنوان', 'desc' => 'برای رنگی کردن بخشی از عنوان، آن را بین دو ستاره بگذارید: *متن*', 'default' => 'هر چیزی که یک FAQ *حرفه‌ای* لازم دارد' ),
				array( 'id' => 'features_desc', 'type' => 'textarea', 'title' => 'توضیح', 'default' => 'از ثبت سؤال تا نمایش در نتایج گوگل؛ بدون کدنویسی و بدون وابستگی به CDN.' ),
				array(
					'id'      => 'features_items',
					'type'    => 'repeater',
					'title'   => 'کارت‌های ویژگی',
					'fields'  => array(
						array( 'id' => 'icon', 'type' => 'icon', 'title' => 'آیکون' ),
						array( 'id' => 'title', 'type' => 'text', 'title' => 'عنوان' ),
						array( 'id' => 'desc', 'type' => 'textarea', 'title' => 'توضیح' ),
						array( 'id' => 'size', 'type' => 'select', 'title' => 'اندازه', 'options' => array( 'normal' => 'معمولی', 'wide' => 'عریض (دو ستون)' ) ),
						array( 'id' => 'tone', 'type' => 'select', 'title' => 'رنگ کارت', 'options' => array( 'light' => 'روشن', 'dark' => 'تیره', 'brand' => 'رنگ اصلی' ) ),
						array( 'id' => 'extra', 'type' => 'code', 'title' => 'کد/متن نمونه (اختیاری)' ),
					),
					'default' => array(
						array( 'icon' => 'layout-purple', 'title' => 'یک‌بار بنویسید، همه‌جا نمایش دهید', 'desc' => 'برای هر نوشته، برگه، دسته وبلاگ یا دسته محصول چند سؤال و پاسخ ثبت کنید؛ با کشیدن ترتیب‌شان را عوض کنید. ترتیب ویرایشگر همان ترتیب نمایش در سایت است.', 'size' => 'wide', 'tone' => 'light', 'extra' => '' ),
						array( 'icon' => 'palette-blue', 'title' => '۱۴ استایل و ۱۰ طیف رنگ', 'desc' => 'پیش‌فرض، مینیمال، کارت، شیشه‌ای، خط زمانی، دو ستونی و… با پیش‌نمایش زنده پیش از ذخیره.', 'size' => 'normal', 'tone' => 'light', 'extra' => '' ),
						array( 'icon' => 'tile:schema:ink', 'title' => 'اسکیمای FAQPage خودکار', 'desc' => 'JSON-LD استاندارد گوگل ساخته می‌شود و پاسخ‌ها بدون HTML در داده ساختاریافته قرار می‌گیرند.', 'size' => 'normal', 'tone' => 'dark', 'extra' => "{\n  \"@type\": \"FAQPage\",\n  \"mainEntity\": [ … ]\n}" ),
						array( 'icon' => 'tile:search:teal', 'title' => 'جستجوی زنده با هایلایت', 'desc' => 'فیلتر آنی در متن سؤال و پاسخ، همراه با دکمه باز/بستن همه.', 'size' => 'normal', 'tone' => 'light', 'extra' => '' ),
						array( 'icon' => 'tile:keyboard:blue', 'title' => 'دسترس‌پذیری کامل', 'desc' => 'هر سؤال یک دکمه واقعی است؛ کلیدهای بالا، پایین، Home و End بین سؤال‌ها حرکت می‌کنند و تنظیم «کاهش حرکت» رعایت می‌شود.', 'size' => 'normal', 'tone' => 'light', 'extra' => '' ),
						array( 'icon' => 'tile:link:orange', 'title' => 'لینک مستقیم به هر سؤال', 'desc' => 'لینک دارای hash، سؤال مشخص را باز و به آن اسکرول می‌کند. در چاپ و بدون جاوااسکریپت پاسخ‌ها باز می‌مانند.', 'size' => 'normal', 'tone' => 'brand', 'extra' => '' ),
						array( 'icon' => 'swatch-teal', 'title' => 'فونت وزیرمتن محلی', 'desc' => 'فایل WOFF2 داخل افزونه است و به هیچ CDN خارجی وابسته نیست.', 'size' => 'wide', 'tone' => 'light', 'extra' => '' ),
					),
				),
			),
		),

		/* ------------------------------------------------------------------ */
		array(
			'id'     => 'methods',
			'title'  => 'روش‌های نمایش',
			'icon'   => 'dashicons-editor-code',
			'fields' => array(
				array( 'id' => 'methods_kicker', 'type' => 'text', 'title' => 'برچسب کوچک', 'default' => 'پنج مسیر، یک داده' ),
				array( 'id' => 'methods_title', 'type' => 'text', 'title' => 'عنوان', 'desc' => 'برای رنگی کردن بخشی از عنوان، آن را بین دو ستاره بگذارید: *متن*', 'default' => 'هر جا لازم است، *همان‌جا* نشانش بده' ),
				array( 'id' => 'methods_desc', 'type' => 'textarea', 'title' => 'توضیح', 'default' => 'همه روش‌ها از همان داده مشترک استفاده می‌کنند. برای هر محل فقط یک روش را فعال کنید تا محتوا و اسکیما تکرار نشود.' ),
				array(
					'id'      => 'methods_tabs',
					'type'    => 'repeater',
					'title'   => 'تب‌ها',
					'fields'  => array(
						array( 'id' => 'icon', 'type' => 'icon', 'title' => 'آیکون' ),
						array( 'id' => 'title', 'type' => 'text', 'title' => 'عنوان تب' ),
						array( 'id' => 'file', 'type' => 'text', 'title' => 'نام فایل روی کارت کد' ),
						array( 'id' => 'desc', 'type' => 'html', 'title' => 'توضیح' ),
						array( 'id' => 'code', 'type' => 'code', 'title' => 'کد نمونه' ),
					),
					'default' => array(
						array( 'icon' => 'tile:bolt:teal', 'title' => 'نمایش خودکار', 'file' => 'settings › display', 'desc' => 'بدون درج هیچ کدی، FAQ بعد از محتوای نوشته‌ها و برگه‌ها و بعد از توضیحات دسته در آرشیوها چاپ می‌شود. برای آرشیوهای ساخته‌شده با المنتور گزینه جداگانه دارد.', 'code' => "مدیریت سوالات متداول ← تب نمایش\n✓ انتهای نوشته‌ها و برگه‌ها\n✓ آرشیوهای معمولی دسته‌بندی\n○ آرشیوهای ساخته‌شده با Elementor" ),
						array( 'icon' => 'tile:shortcode:purple', 'title' => 'شورت‌کد', 'file' => 'shortcodes.txt', 'desc' => 'برای ویرایشگر کلاسیک، ابزارک متن یا قالب سفارشی. هر ویژگی‌ای که ننویسید از تنظیمات سراسری ارث می‌برد.', 'code' => "[wpfaq id=\"123\"]\n[wpfaq id=\"123\" style=\"card\" scheme=\"emerald\" size=\"lg\"]\n[wpfaq id=\"123\" search=\"1\" multiple=\"1\" first_open=\"0\"]\n[wpfaq_category category=\"shipping\" style=\"minimal\" schema=\"0\"]" ),
						array( 'icon' => 'tile:block:blue', 'title' => 'بلوک گوتنبرگ', 'file' => 'block-editor', 'desc' => 'بلوک «سوالیتو» را اضافه کنید؛ شناسه را خالی بگذارید تا FAQ همان نوشته نمایش داده شود. گزینه «ارث‌بری از تنظیمات» فقط چیزی را override می‌کند که لازم دارید.', 'code' => "/  سوالیتو\n→ منبع: نوشته فعلی یا شناسه دلخواه\n→ استایل، رنگ، اندازه، آیکون، هاور\n→ سؤال اول، چند پاسخ، جستجو، Schema" ),
						array( 'icon' => 'elementor', 'title' => 'ویجت المنتور', 'file' => 'elementor-widget', 'desc' => 'ویجت «مدیریت سوالات متداول» با چهار منبع داده و کنترل کامل رنگ، تایپوگرافی، کادر، سایه، فاصله و آیکون سفارشی.', 'code' => "منبع داده:\n• ورود دستی (فقط همین ویجت)\n• برگه / نوشته فعلی\n• دسته وبلاگ یا دسته محصول\n• شناسه سفارشی نوشته" ),
						array( 'icon' => 'tile:api:ink', 'title' => 'REST API', 'file' => 'requests.http', 'desc' => 'برای فرانت‌اند جدا (هدلس). API فقط‌خواندنی است و داده عمومی FAQ را برمی‌گرداند.', 'code' => "GET /wp-json/wpfaq/v1/faq/123?type=post\nGET /wp-json/wpfaq/v1/faq/45?type=term\nGET /wp-json/wpfaq/v1/categories?taxonomy=product_cat" ),
					),
				),
			),
		),

		/* ------------------------------------------------------------------ */
		array(
			'id'     => 'steps',
			'title'  => 'مراحل شروع',
			'icon'   => 'dashicons-editor-ol',
			'fields' => array(
				array( 'id' => 'steps_kicker', 'type' => 'text', 'title' => 'برچسب کوچک', 'default' => 'راه‌اندازی در چند دقیقه' ),
				array( 'id' => 'steps_title', 'type' => 'text', 'title' => 'عنوان', 'desc' => 'برای رنگی کردن بخشی از عنوان، آن را بین دو ستاره بگذارید: *متن*', 'default' => 'از نصب تا *اولین FAQ*' ),
				array(
					'id'      => 'steps_items',
					'type'    => 'repeater',
					'title'   => 'مراحل',
					'fields'  => array(
						array( 'id' => 'title', 'type' => 'text', 'title' => 'عنوان' ),
						array( 'id' => 'desc', 'type' => 'textarea', 'title' => 'توضیح' ),
					),
					'default' => array(
						array( 'title' => 'نصب افزونه', 'desc' => 'افزونه‌ها ← افزودن ← بارگذاری افزونه و انتخاب فایل.' ),
						array( 'title' => 'فعال‌سازی لایسنس', 'desc' => 'لایسنس راست‌چین را ثبت کنید. ionCube Loader سازگار با PHP هاست لازم است.' ),
						array( 'title' => 'ثبت سؤال و پاسخ', 'desc' => 'در ویرایش نوشته یا دسته، «افزودن سؤال» را بزنید و ترتیب را با کشیدن تنظیم کنید.' ),
						array( 'title' => 'انتخاب ظاهر', 'desc' => 'از «مدیریت سوالات متداول» استایل، رنگ و رفتار را با پیش‌نمایش زنده انتخاب کنید.' ),
					),
				),
			),
		),

		/* ------------------------------------------------------------------ */
		array(
			'id'     => 'matrix',
			'title'  => 'جدول پشتیبانی',
			'icon'   => 'dashicons-editor-table',
			'fields' => array(
				array( 'id' => 'matrix_kicker', 'type' => 'text', 'title' => 'برچسب کوچک', 'default' => 'شفاف و دقیق' ),
				array( 'id' => 'matrix_title', 'type' => 'text', 'title' => 'عنوان', 'desc' => 'برای رنگی کردن بخشی از عنوان، آن را بین دو ستاره بگذارید: *متن*', 'default' => 'FAQ را *کجا* ثبت کنید؟' ),
				array( 'id' => 'matrix_note', 'type' => 'textarea', 'title' => 'یادداشت زیر جدول', 'default' => 'برای سؤال اختصاصی یک محصول تکی، از ورود دستی در ویجت المنتور یا یک برگه راهنما با شورت‌کد استفاده کنید.' ),
				array(
					'id'      => 'matrix_rows',
					'type'    => 'repeater',
					'title'   => 'ردیف‌ها',
					'fields'  => array(
						array( 'id' => 'type', 'type' => 'text', 'title' => 'نوع محتوا' ),
						array( 'id' => 'where', 'type' => 'text', 'title' => 'محل ثبت' ),
						array( 'id' => 'state', 'type' => 'select', 'title' => 'وضعیت', 'options' => array( 'yes' => 'پشتیبانی می‌شود', 'cond' => 'مشروط', 'no' => 'پشتیبانی نمی‌شود' ) ),
						array( 'id' => 'label', 'type' => 'text', 'title' => 'متن وضعیت' ),
					),
					'default' => array(
						array( 'type' => 'نوشته', 'where' => 'باکس «سؤالات متداول برگه / نوشته»', 'state' => 'yes', 'label' => 'پشتیبانی می‌شود' ),
						array( 'type' => 'برگه', 'where' => 'باکس «سؤالات متداول برگه / نوشته»', 'state' => 'yes', 'label' => 'پشتیبانی می‌شود' ),
						array( 'type' => 'دسته وبلاگ', 'where' => 'بخش «سوالات متداول دسته‌بندی»', 'state' => 'yes', 'label' => 'پشتیبانی می‌شود' ),
						array( 'type' => 'دسته محصول ووکامرس', 'where' => 'ویرایش دسته محصول', 'state' => 'cond', 'label' => 'با فعال بودن ووکامرس' ),
						array( 'type' => 'محصول تکی ووکامرس', 'where' => 'متاباکس اختصاصی ندارد', 'state' => 'no', 'label' => 'از طریق ویجت المنتور' ),
						array( 'type' => 'Post Type سفارشی', 'where' => 'نیازمند توسعه', 'state' => 'no', 'label' => 'پیش‌فرض نیست' ),
					),
				),
			),
		),

		/* ------------------------------------------------------------------ */
		array(
			'id'     => 'pricing',
			'title'  => 'قیمت و خرید',
			'icon'   => 'dashicons-cart',
			'fields' => array(
				array( 'id' => 'pricing_kicker', 'type' => 'text', 'title' => 'برچسب کوچک', 'default' => 'خرید امن از راست‌چین' ),
				array( 'id' => 'pricing_title', 'type' => 'text', 'title' => 'عنوان', 'desc' => 'برای رنگی کردن بخشی از عنوان، آن را بین دو ستاره بگذارید: *متن*', 'default' => 'یک‌بار بخرید، *همیشه* بروز بمانید' ),
				array( 'id' => 'pricing_desc', 'type' => 'textarea', 'title' => 'توضیح', 'default' => 'خرید، دانلود، لایسنس و پشتیبانی از طریق مارکت رسمی راست‌چین انجام می‌شود.' ),
				array( 'id' => 'price', 'type' => 'text', 'title' => 'قیمت', 'default' => '695,000' ),
				array( 'id' => 'price_old', 'type' => 'text', 'title' => 'قیمت قبل از تخفیف (اختیاری)', 'default' => '' ),
				array( 'id' => 'price_unit', 'type' => 'text', 'title' => 'واحد', 'default' => 'تومان' ),
				array( 'id' => 'price_note', 'type' => 'text', 'title' => 'یادداشت زیر قیمت', 'default' => 'یا ۴ قسط ۱۷۳,۷۵۰ تومانی' ),
				array( 'id' => 'price_badge', 'type' => 'text', 'title' => 'نشان روی باکس', 'default' => 'اورجینال راست‌چین' ),
				array(
					'id'      => 'price_meta',
					'type'    => 'repeater',
					'title'   => 'مشخصات محصول (جدول کنار قیمت)',
					'fields'  => array(
						array( 'id' => 'label', 'type' => 'text', 'title' => 'عنوان' ),
						array( 'id' => 'value', 'type' => 'text', 'title' => 'مقدار' ),
					),
					'default' => array(
						array( 'label' => 'نسخه فعلی', 'value' => '1.1.0' ),
						array( 'label' => 'تاریخ انتشار', 'value' => '09 مهر 1405' ),
						array( 'label' => 'سازگاری PHP', 'value' => '7.4 تا 8.1' ),
						array( 'label' => 'پیش‌نیاز', 'value' => 'ionCube Loader' ),
						array( 'label' => 'سازنده', 'value' => 'تیم پیکسی' ),
					),
				),
				array(
					'id'      => 'price_includes',
					'type'    => 'repeater',
					'title'   => 'آنچه دریافت می‌کنید',
					'fields'  => array( array( 'id' => 'text', 'type' => 'text', 'title' => 'متن' ) ),
					'default' => array(
						array( 'text' => '۱۴ استایل و ۱۰ طرح رنگ آماده' ),
						array( 'text' => 'شورت‌کد، بلوک گوتنبرگ و ویجت المنتور' ),
						array( 'text' => 'اسکیمای FAQPage و REST API' ),
						array( 'text' => '۶ ماه پشتیبانی تخصصی رایگان' ),
						array( 'text' => '۶ ماه ضمانت بازگشت وجه' ),
						array( 'text' => 'دسترسی مادام‌العمر به بروزرسانی‌ها' ),
						array( 'text' => 'راهنمای کامل فارسی ۱۹ صفحه‌ای' ),
					),
				),
				array( 'id' => 'price_btn_text', 'type' => 'text', 'title' => 'متن دکمه خرید', 'default' => 'افزودن به سبد در راست‌چین' ),
				array( 'id' => 'price_btn2_text', 'type' => 'text', 'title' => 'متن دکمه راهنما', 'desc' => 'فقط وقتی «لینک راهنما» در تب عمومی پر باشد نمایش داده می‌شود.', 'default' => 'دانلود راهنمای PDF' ),
				array(
					'id'      => 'trust_items',
					'type'    => 'repeater',
					'title'   => 'نشان‌های اعتماد زیر باکس',
					'fields'  => array(
						array( 'id' => 'icon', 'type' => 'icon', 'title' => 'آیکون' ),
						array( 'id' => 'text', 'type' => 'text', 'title' => 'متن' ),
					),
					'default' => array(
						array( 'icon' => 'tile:shield:teal', 'text' => 'اصلی و اورجینال' ),
						array( 'icon' => 'tile:refresh:orange', 'text' => 'ضمانت بازگشت وجه' ),
						array( 'icon' => 'tile:headset:blue', 'text' => 'پشتیبانی کامل' ),
						array( 'icon' => 'tile:doc:purple', 'text' => 'فایل راهنما' ),
					),
				),
			),
		),

		/* ------------------------------------------------------------------ */
		array(
			'id'     => 'reviews',
			'title'  => 'نظرات مشتریان',
			'icon'   => 'dashicons-format-quote',
			'fields' => array(
				array( 'id' => 'reviews_kicker', 'type' => 'text', 'title' => 'برچسب کوچک', 'default' => 'تجربه خریداران' ),
				array( 'id' => 'reviews_title', 'type' => 'text', 'title' => 'عنوان', 'desc' => 'برای رنگی کردن بخشی از عنوان، آن را بین دو ستاره بگذارید: *متن*', 'default' => 'آن‌هایی که *سوالیتو* را نصب کرده‌اند' ),
				array(
					'id'      => 'reviews_items',
					'type'    => 'repeater',
					'title'   => 'نظرات',
					'desc'    => 'فقط نظرات واقعی خریداران را وارد کنید.',
					'fields'  => array(
						array( 'id' => 'name', 'type' => 'text', 'title' => 'نام' ),
						array( 'id' => 'role', 'type' => 'text', 'title' => 'سمت' ),
						array( 'id' => 'quote', 'type' => 'textarea', 'title' => 'متن نظر' ),
						array( 'id' => 'stars', 'type' => 'select', 'title' => 'امتیاز', 'options' => array( '5' => '۵', '4' => '۴', '3' => '۳' ) ),
						array( 'id' => 'avatar', 'type' => 'media', 'title' => 'تصویر (اختیاری)' ),
					),
					'default' => array(
						array( 'name' => 'مهدی رضایی', 'role' => 'مدیر فروشگاه اینترنتی', 'quote' => 'داشتن استایل‌های آماده باعث شد بدون طراح، برای هر برگه همان ظاهری را انتخاب کنیم که با سایت جور است.', 'stars' => '5', 'avatar' => '' ),
						array( 'name' => 'سارا کاظمی', 'role' => 'طراح سایت و متخصص سئو', 'quote' => 'تداخل نداشتن با المنتور و امکان خاموش کردن اسکیما وقتی رنک‌مث فعال است، دقیقاً چیزی بود که لازم داشتم.', 'stars' => '5', 'avatar' => '' ),
						array( 'name' => 'امیرحسین نوری', 'role' => 'خریدار راست‌چین', 'quote' => 'جستجوی زنده و دکمه باز کردن همه پاسخ‌ها، صفحه سوالات دسته‌های محصول ما را خیلی کاربردی‌تر کرد.', 'stars' => '5', 'avatar' => '' ),
					),
				),
			),
		),

		/* ------------------------------------------------------------------ */
		array(
			'id'     => 'presale',
			'title'  => 'سوالات پیش از خرید',
			'icon'   => 'dashicons-editor-help',
			'fields' => array(
				array( 'id' => 'presale_kicker', 'type' => 'text', 'title' => 'برچسب کوچک', 'default' => 'پیش از خرید بدانید' ),
				array( 'id' => 'presale_title', 'type' => 'text', 'title' => 'عنوان', 'desc' => 'برای رنگی کردن بخشی از عنوان، آن را بین دو ستاره بگذارید: *متن*', 'default' => 'سوالات متداول *خود سوالیتو*' ),
				array( 'id' => 'presale_schema', 'type' => 'switch', 'title' => 'تولید اسکیمای FAQPage برای همین بخش', 'default' => '1' ),
				array(
					'id'      => 'presale_items',
					'type'    => 'repeater',
					'title'   => 'سوالات',
					'fields'  => array(
						array( 'id' => 'q', 'type' => 'text', 'title' => 'سوال' ),
						array( 'id' => 'a', 'type' => 'html', 'title' => 'پاسخ' ),
					),
					'default' => array(
						array( 'q' => 'پیش‌نیاز نصب سوالیتو چیست؟', 'a' => 'وردپرس فعال، PHP نسخه ۷.۴ تا ۸.۱ و ionCube Loader سازگار با همان نسخه PHP روی هاست. پس از ثبت لایسنس راست‌چین، منوی «مدیریت سوالات متداول» ظاهر می‌شود.' ),
						array( 'q' => 'برای صفحه محصول تکی ووکامرس هم FAQ دارد؟', 'a' => 'سوالیتو برای <strong>دسته محصول</strong> پشتیبانی داخلی دارد، اما روی محصول تکی متاباکس اضافه نمی‌کند. برای سؤال اختصاصی یک محصول از ورود دستی در ویجت المنتور استفاده کنید.' ),
						array( 'q' => 'با رنک‌مث یا یوست تداخل اسکیما پیدا نمی‌کند؟', 'a' => 'اگر افزونه سئوی شما هم FAQ Schema می‌سازد، اسکیمای سوالیتو را برای همان خروجی خاموش کنید (سراسری، یا با <code>schema="0"</code> در شورت‌کد).' ),
						array( 'q' => 'اگر FAQ دو بار در صفحه نمایش داده شد چه کنم؟', 'a' => 'نمایش خودکار همراه شورت‌کد، بلوک یا ویجت روشن است. برای هر محل فقط یکی از روش‌ها را فعال نگه دارید.' ),
						array( 'q' => 'با غیرفعال کردن افزونه، سوال‌ها پاک می‌شوند؟', 'a' => 'خیر. غیرفعال‌سازی فقط کش موقت را پاک می‌کند و داده‌ها در post meta و term meta باقی می‌مانند.' ),
						array( 'q' => 'پشتیبانی و بروزرسانی چطور است؟', 'a' => '۶ ماه پشتیبانی تخصصی رایگان و دسترسی مادام‌العمر به بروزرسانی‌ها از طریق حساب راست‌چین شما.' ),
					),
				),
			),
		),

		/* ------------------------------------------------------------------ */
		array(
			'id'     => 'cta',
			'title'  => 'دعوت به خرید پایانی',
			'icon'   => 'dashicons-megaphone',
			'fields' => array(
				array( 'id' => 'cta_pre', 'type' => 'text', 'title' => 'خط کوچک بالای عنوان', 'default' => 'آماده‌اید؟' ),
				array( 'id' => 'cta_title', 'type' => 'text', 'title' => 'عنوان', 'desc' => 'برای رنگی کردن بخشی از عنوان، آن را بین دو ستاره بگذارید: *متن*', 'default' => 'صفحه سوالات بعدی را *همین امروز* بسازید' ),
				array( 'id' => 'cta_desc', 'type' => 'textarea', 'title' => 'توضیح', 'default' => 'سوالیتو را از راست‌چین بگیرید و ظرف چند دقیقه اولین FAQ را با اسکیمای گوگل منتشر کنید.' ),
				array( 'id' => 'cta_btn_text', 'type' => 'text', 'title' => 'متن دکمه', 'default' => 'خرید سوالیتو از راست‌چین' ),
				array( 'id' => 'cta_btn2_text', 'type' => 'text', 'title' => 'متن دکمه دوم', 'default' => 'دیدن ۱۴ استایل' ),
				array( 'id' => 'cta_btn2_url', 'type' => 'text', 'title' => 'لینک دکمه دوم', 'default' => '#showcase' ),
				array( 'id' => 'cta_icon', 'type' => 'icon', 'title' => 'آیکون سه‌بعدی اصلی', 'default' => 'palette-blue' ),
			),
		),

		/* ------------------------------------------------------------------ */
		array(
			'id'     => 'footer',
			'title'  => 'فوتر',
			'icon'   => 'dashicons-align-wide',
			'fields' => array(
				array( 'id' => 'footer_about', 'type' => 'html', 'title' => 'درباره تیم', 'default' => 'سوالیتو محصول <strong>تیم پیکسی (Pixi)</strong> است؛ تیمی با بیش از ۱۵ سال تجربه در توسعه قالب و افزونه وردپرس که روی سرعت، سئوی تکنیکال و تجربه کاربری فارسی تمرکز دارد.' ),
				array( 'id' => 'footer_col1_title', 'type' => 'text', 'title' => 'عنوان ستون ۱', 'default' => 'دسترسی سریع' ),
				array(
					'id'      => 'footer_col1',
					'type'    => 'repeater',
					'title'   => 'لینک‌های ستون ۱',
					'fields'  => array(
						array( 'id' => 'label', 'type' => 'text', 'title' => 'عنوان' ),
						array( 'id' => 'url', 'type' => 'text', 'title' => 'لینک' ),
					),
					'default' => array(
						array( 'label' => '۱۴ استایل زنده', 'url' => '#showcase' ),
						array( 'label' => 'ویژگی‌ها', 'url' => '#features' ),
						array( 'label' => 'روش‌های نمایش', 'url' => '#methods' ),
						array( 'label' => 'قیمت و خرید', 'url' => '#pricing' ),
					),
				),
				array( 'id' => 'footer_col2_title', 'type' => 'text', 'title' => 'عنوان ستون ۲', 'default' => 'پشتیبانی' ),
				array(
					'id'      => 'footer_col2',
					'type'    => 'repeater',
					'title'   => 'لینک‌های ستون ۲',
					'fields'  => array(
						array( 'id' => 'label', 'type' => 'text', 'title' => 'عنوان' ),
						array( 'id' => 'url', 'type' => 'text', 'title' => 'لینک' ),
					),
					'default' => array(
						array( 'label' => 'صفحه محصول در راست‌چین', 'url' => 'https://www.rtl-theme.com/soalito-wordpress-plugin/' ),
						array( 'label' => 'ثبت تیکت پشتیبانی', 'url' => 'https://www.rtl-theme.com/soalito-wordpress-plugin/' ),
						array( 'label' => 'سوالات پیش از خرید', 'url' => '#presale' ),
					),
				),
				array(
					'id'      => 'socials',
					'type'    => 'repeater',
					'title'   => 'شبکه‌های اجتماعی',
					'fields'  => array(
						array( 'id' => 'network', 'type' => 'select', 'title' => 'شبکه', 'options' => array( 'telegram' => 'تلگرام', 'instagram' => 'اینستاگرام', 'linkedin' => 'لینکدین', 'github' => 'گیت‌هاب', 'x' => 'ایکس', 'globe' => 'وب‌سایت', 'phone' => 'تلفن' ) ),
						array( 'id' => 'url', 'type' => 'text', 'title' => 'لینک' ),
					),
					'default' => array(),
				),
				array( 'id' => 'footer_badges', 'type' => 'code', 'title' => 'کد نماد اعتماد (اینماد و…)', 'default' => '' ),
				array( 'id' => 'footer_copyright', 'type' => 'text', 'title' => 'متن کپی‌رایت', 'default' => '© تمامی حقوق برای تیم برنامه‌نویسی پیکسی (سوالیتو) محفوظ است.' ),
			),
		),

		/* ------------------------------------------------------------------ */
		array(
			'id'     => 'layout',
			'title'  => 'چیدمان بخش‌ها',
			'icon'   => 'dashicons-sort',
			'fields' => array(
				array( 'id' => 'sections', 'type' => 'sections', 'title' => 'ترتیب و نمایش بخش‌ها', 'desc' => 'با کشیدن ترتیب را عوض کنید و با تیک، بخش را روشن/خاموش کنید.', 'default' => $sections_default ),
			),
		),

		/* ------------------------------------------------------------------ */
		array(
			'id'     => 'extras',
			'title'  => 'ابزارها و بازگشت به بالا',
			'icon'   => 'dashicons-admin-tools',
			'fields' => array(
				array( 'id' => 'btt_on', 'type' => 'switch', 'title' => 'دکمه بازگشت به بالا', 'default' => '1' ),
				array( 'id' => 'btt_style', 'type' => 'select', 'title' => 'سبک دکمه', 'options' => array( 'clay' => 'سه‌بعدی با حلقه پیشرفت', 'glass' => 'شیشه‌ای', 'minimal' => 'ساده' ), 'default' => 'clay' ),
				array( 'id' => 'btt_side', 'type' => 'select', 'title' => 'جایگاه', 'options' => array( 'left' => 'پایین چپ', 'right' => 'پایین راست' ), 'default' => 'left' ),
				array( 'id' => 'btt_offset', 'type' => 'number', 'title' => 'نمایش بعد از اسکرول (px)', 'default' => '600' ),
				array( 'id' => 'mobile_bar', 'type' => 'switch', 'title' => 'نوار خرید چسبان در موبایل', 'default' => '1' ),
				array( 'id' => 'scroll_progress', 'type' => 'switch', 'title' => 'نوار پیشرفت مطالعه بالای صفحه', 'default' => '1' ),
				array( 'id' => 'custom_css', 'type' => 'code', 'title' => 'CSS سفارشی', 'default' => '' ),
				array( 'id' => 'custom_js', 'type' => 'code', 'title' => 'JavaScript سفارشی (بدون تگ script)', 'desc' => 'فقط مدیرانی که مجوز unfiltered_html دارند می‌توانند ذخیره کنند.', 'default' => '' ),
				array( 'id' => 'head_code', 'type' => 'code', 'title' => 'کد داخل head (آنالیتیکس و…)', 'desc' => 'فقط مدیرانی که مجوز unfiltered_html دارند می‌توانند ذخیره کنند.', 'default' => '' ),
			),
		),
	);

	return $schema;
}

/**
 * Real styles of the Soalito plugin (from the user guide).
 */
function soalito_faq_styles() {
	return array(
		'default'  => array( 'title' => 'پیش‌فرض', 'desc' => 'ظاهر متعادل برای بیشتر سایت‌ها' ),
		'minimal'  => array( 'title' => 'مینیمال', 'desc' => 'خلوت و خوانا، بدون قاب اضافه' ),
		'boxed'    => array( 'title' => 'جعبه‌ای', 'desc' => 'قاب مستقل برای هر سؤال' ),
		'lined'    => array( 'title' => 'خطی', 'desc' => 'جداکننده‌های ظریف، کاملاً تخت' ),
		'card'     => array( 'title' => 'کارت', 'desc' => 'کارت‌های شناور با سایه نرم' ),
		'flat'     => array( 'title' => 'تخت', 'desc' => 'سطح رنگی ساده بدون سایه' ),
		'stripe'   => array( 'title' => 'نوار رنگی', 'desc' => 'نوار تاکیدی کنار سؤال' ),
		'pill'     => array( 'title' => 'قرصی', 'desc' => 'گوشه‌های کاملاً گرد' ),
		'gradient' => array( 'title' => 'گرادیانی', 'desc' => 'سؤال فعال با گرادیان رنگ' ),
		'glass'    => array( 'title' => 'شیشه‌ای', 'desc' => 'شیشه مات روی پس‌زمینه رنگی' ),
		'numbered' => array( 'title' => 'شماره‌دار', 'desc' => 'شماره‌گذاری خودکار سؤال‌ها' ),
		'timeline' => array( 'title' => 'خط زمانی', 'desc' => 'سؤال‌ها روی یک محور عمودی' ),
		'dark'     => array( 'title' => 'تیره', 'desc' => 'مخصوص زمینه‌های تاریک' ),
		'twocol'   => array( 'title' => 'دو ستونی', 'desc' => 'برای صفحه عریض و پاسخ کوتاه' ),
	);
}

/**
 * The 10 colour schemes of the plugin.
 */
function soalito_faq_schemes() {
	return array(
		'blue'    => array( 'title' => 'آبی', 'hex' => '#2563EB' ),
		'indigo'  => array( 'title' => 'نیلی', 'hex' => '#4F46E5' ),
		'purple'  => array( 'title' => 'بنفش', 'hex' => '#7C3AED' ),
		'emerald' => array( 'title' => 'زمردی', 'hex' => '#059669' ),
		'teal'    => array( 'title' => 'فیروزه‌ای', 'hex' => '#0D9488' ),
		'amber'   => array( 'title' => 'کهربایی', 'hex' => '#D97706' ),
		'rose'    => array( 'title' => 'سرخابی', 'hex' => '#E11D48' ),
		'pink'    => array( 'title' => 'صورتی', 'hex' => '#DB2777' ),
		'silver'  => array( 'title' => 'نقره‌ای', 'hex' => '#475569' ),
		'black'   => array( 'title' => 'مشکی', 'hex' => '#111827' ),
	);
}

/**
 * array( key => array( title => x ) )  →  array( key => x ).
 */
function soalito_pluck( $arr, $field ) {
	$out = array();
	foreach ( $arr as $k => $v ) {
		$out[ $k ] = isset( $v[ $field ] ) ? $v[ $field ] : $k;
	}
	return $out;
}
