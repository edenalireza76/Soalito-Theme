=== سوالیتو Showcase ===
Contributors: moghimwp
Requires at least: 6.0
Requires PHP: 7.4
Stable tag: 1.7.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

قالب نمایشی فارسی و راست‌چین برای معرفی سوالیتو، افزونه حرفه‌ای سوالات متداول وردپرس.

== نام محصول ==

سوالیتو — افزونه سوالات متداول حرفه‌ای وردپرس

== سازنده ==

MoghimWP — Alireza Moghimian

== امکانات ==

* گالری تعاملی هر ۱۴ استایل FAQ
* جستجوی زنده در میان استایل‌ها
* نمایش RTL/LTR برای بررسی سریع سازگاری
* طراحی واکنش‌گرا برای موبایل، تبلت و دسکتاپ
* فونت Vazirmatn از Google Fonts
* پشتیبانی از منوی قابل مدیریت وردپرس
* ساختار استاندارد قالب وردپرس با header، footer، front-page و fallback
* رابط اصلی با Tailwind CSS

== توجه فنی ==

برای اینکه ZIP بدون مرحله build قابل نصب باشد، Tailwind CSS از Play CDN در صفحه عمومی بارگذاری می‌شود. برای انتشار نهایی با ترافیک بالا، بهتر است همین کلاس‌ها با Tailwind CLI به CSS محلی build و سپس در functions.php enqueue شوند.

محتوای FAQ نمونه در assets/js/showcase.js قرار دارد و فقط برای نمایش دمو است.


Font note:
The showcase uses Vazirmatn from Google Fonts. The theme loads the family through wp_enqueue_style and applies it consistently across the UI.


UI icons: Heroicons (MIT License). The showcase uses Heroicons SVG paths for interface icons.
