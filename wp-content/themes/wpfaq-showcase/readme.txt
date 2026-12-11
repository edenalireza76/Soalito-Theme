=== Soalito Landing — Pixi Edition ===
Version: 4.0.0
Requires at least: 6.0
Requires PHP: 7.4
License: GPLv2 or later

لندینگ رسمی افزونه سوالیتو برای فروش در راست‌چین.

== نصب ==
1. نمایش ← پوسته‌ها ← افزودن ← بارگذاری پوسته، فایل soalito-theme.zip را انتخاب کنید.
2. تنظیمات ← خواندن: «یک برگه یکتا» را به‌عنوان صفحه اصلی انتخاب کنید (یا همان آخرین نوشته‌ها؛ front-page.php در هر دو حالت لندینگ را نشان می‌دهد).
3. از منوی «تنظیمات سوالیتو» در پیشخوان، متن‌ها، رنگ‌ها، آیکون‌ها و ترتیب بخش‌ها را تنظیم کنید.

== ساختار ==
inc/options-schema.php   همه فیلدهای تنظیمات و مقادیر پیش‌فرض (منبع واحد)
inc/options-panel.php    پنل تنظیمات داخلی (بدون نیاز به افزونه)
inc/redux-bridge.php     پنل Redux اختیاری؛ فقط وقتی افزونه Redux فعال باشد
inc/icons.php            آیکون‌های خطی + آیکون‌های سه‌بعدی (تصویری و کاشی CSS)
template-parts/          هر بخش لندینگ یک فایل جدا
assets/css/app.css       سیستم طراحی و چیدمان
assets/css/faq-skins.css ۱۴ استایل، ۱۰ طرح رنگ، ۳ اندازه و ۵ آیکون ویجت FAQ
assets/img/3d/           آیکون‌های سه‌بعدی WebP

== آیکون سه‌بعدی ==
در هر فیلد آیکون می‌توانید یکی از این‌ها را وارد کنید:
- کلید تصویر آماده: swatch-orange, swatch-teal, layout-purple, palette-blue, woocommerce, elementor, yoast, rankmath, aioseo
- کاشی سه‌بعدی: tile:نام-آیکون:رنگ  (مثل tile:search:teal)
  رنگ‌ها: teal, mint, blue, purple, orange, pink, amber, ink
- آدرس هر تصویر دلخواه از رسانه وردپرس

== نکته ==
نامک استایل‌ها در شورت‌کد تولیدشده‌ی شوکیس (مثل style="glass") را با نامک‌های واقعی افزونه تطبیق دهید.
