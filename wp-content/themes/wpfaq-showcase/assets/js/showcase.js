(function(){'use strict';
var styles=[
['default','پیش‌فرض','Default','blue','ظاهر متعادل برای بیشتر سایت‌ها.'],['minimal','مینیمال','Minimal','slate','خلوت و خوانا، بدون قاب اضافه.'],['boxed','کادربندی‌شده','Boxed','indigo','تفکیک واضح هر سوال با قاب مستقل.'],['outline','حاشیه‌ای','Outline','violet','حاشیه رنگی و سطح روشن.'],['card','کارت شناور','Card','emerald','کارت‌های مستقل با عمق بیشتر.'],['flat','تخت','Flat','teal','ساده و مستقیم، بدون سایه.'],['accent','نوار تأکیدی','Accent Bar','amber','خط رنگی برای تأکید روی سوال.'],['pill','کپسولی','Pill','rose','گوشه‌های گرد با حس دوستانه.'],['gradient','گرادیانی','Gradient','pink','رنگ بیشتر برای صفحات پرانرژی.'],['glass','شیشه‌ای','Glass','violet','نیمه‌شفاف و مناسب طراحی مدرن.'],['numbered','شماره‌دار','Numbered','indigo','برای سوال‌های مرحله‌ای.'],['timeline','خط زمانی','Timeline','emerald','مناسب راهنماها و روندهای مرحله‌ای.'],['dark','تیره','Dark','dark','کنتراست بالا برای رابط‌های تیره.'],['split','دو ستونه','Split Columns','blue','سوال و پاسخ کنار هم در دسکتاپ.']
];
var faqs=[
['سوالیتو برای چه نوع محتوایی مناسب است؟','برای <strong>نوشته‌ها، برگه‌ها، دسته‌های وبلاگ و دسته‌های محصولات ووکامرس</strong> می‌توانید FAQ داشته باشید و همان داده را در مسیرهای مختلف نمایش دهید.'],
['آیا لازم است برای هر صفحه FAQ را دوباره بسازم؟','خیر. داده FAQ به محتوای مربوط به خودش متصل می‌شود و خروجی را با نمایش خودکار، شورت‌کد، بلوک Gutenberg یا ویجت Elementor ارائه می‌کنید.'],
['ظاهر سوالات متداول چقدر قابل تنظیم است؟','رنگ، اندازه، آیکون، فاصله، شعاع گوشه، تایپوگرافی، حالت باز شدن و جستجو از تنظیمات افزونه قابل کنترل هستند.'],
['برای سایت فارسی و راست‌چین آماده است؟','بله. خروجی با RTL، تایپوگرافی فارسی و چیدمان واکنش‌گرا طراحی شده و برای موبایل و دسکتاپ آماده است.']
];
var icons=[
'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m3.75 7.5 8.25-4 8.25 4-8.25 4-8.25-4Z"/><path stroke-linecap="round" stroke-linejoin="round" d="m3.75 12 8.25 4 8.25-4M3.75 16.5l8.25 4 8.25-4"/></svg>',
'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M4.5 6.75h15M4.5 12h15M4.5 17.25h15"/></svg>',
'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="4" width="16" height="16" rx="2.5"/><path stroke-linecap="round" d="M8 8h8M8 12h8M8 16h5"/></svg>',
'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m12 3 2.1 6.4L21 12l-6.9 2.6L12 21l-2.1-6.4L3 12l6.9-2.6L12 3Z"/></svg>',
'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75 14.2 9.8l6.05 2.2-6.05 2.2L12 20.25l-2.2-6.05-6.05-2.2 6.05-2.2L12 3.75Z"/></svg>',
'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M5 12h14M12 5v14"/></svg>',
'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7.5h16M4 12h16M4 16.5h16"/></svg>',
'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M7 5h10M7 12h10M7 19h10"/></svg>',
'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="8"/><path stroke-linecap="round" d="M12 8v8M8 12h8"/></svg>',
'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="4" width="16" height="16" rx="3"/><path stroke-linecap="round" d="m8 12 2.5 2.5L16 9"/></svg>',
'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 4.5v15M6 12h12M18 12l-3-3M18 12l-3 3"/></svg>',
'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M6 18V6M6 6l3 3M6 6l-3 3M18 6v12M18 18l-3-3M18 18l3-3"/></svg>',
'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3.5v17M5.5 7.5 12 3.5l6.5 4M5.5 16.5l6.5 4 6.5-4"/></svg>',
'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 4.5h9v15h-9zM10 7.5h4M10 11h4M10 14.5h2"/></svg>'
];
var chevron='<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.5 9 3.5 3.5L15.5 9"/></svg>';
function item(style,i){var id='demo-'+style+'-'+i,open=i===0;return '<div class="wpfaq-modern-item'+(open?' is-open':'')+'" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question"><button type="button" id="q-'+id+'" class="wpfaq-modern-question" aria-expanded="'+(open?'true':'false')+'" aria-controls="a-'+id+'"><span class="wpfaq-question-text" itemprop="name">'+faqs[i][0]+'</span><span class="wpfaq-modern-icon" aria-hidden="true">'+chevron+'</span></button><div id="a-'+id+'" class="wpfaq-modern-answer" role="region" aria-labelledby="q-'+id+'" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer"><div class="wpfaq-answer-inner"><div class="wpfaq-answer-content" itemprop="text"><p>'+faqs[i][1]+'</p></div></div></div></div>'}
function render(s){var p=document.getElementById('showcasePreview');if(!p)return;var key=s[0],stage=key==='dark'?'bg-slate-950':key==='glass'?'bg-gradient-to-br from-violet-50 via-white to-sky-50':'bg-[#fbfcfe]',container=['wpfaq-modern-container','wpfaq-style-'+key,'wpfaq-scheme-'+s[3],'wpfaq-size-md','wpfaq-icon-chevron'].join(' ');p.innerHTML='<div class="rounded-[25px] '+stage+' p-4 sm:p-7"><div class="mb-6 flex flex-col gap-3 border-b border-slate-200/70 pb-5 sm:flex-row sm:items-end sm:justify-between"><div><span class="text-[10px] font-black tracking-[.18em] text-slate-400">سوالیتو / FAQ</span><h4 class="mt-2 wpfaq-modern-title">سوالات متداول</h4><p class="mt-2 text-xs leading-6 text-slate-500">پاسخ‌های مهم، دقیقاً جایی که کاربر به آن‌ها نیاز دارد.</p></div><span class="rounded-xl bg-white px-3 py-2 text-[10px] font-bold text-slate-500 shadow-sm">'+s[2]+'</span></div><div class="'+container+'" data-multiple="yes" itemscope itemtype="https://schema.org/FAQPage"><div class="wpfaq-toolbar"><div class="wpfaq-search"><input type="search" placeholder="جستجو در سوالات…" aria-label="جستجو در سوالات"></div><button type="button" class="wpfaq-toggle-all" aria-pressed="false" data-expand="باز کردن همه پاسخ‌ها" data-collapse="بستن همه پاسخ‌ها">باز کردن همه پاسخ‌ها</button></div><div class="wpfaq-modern-list">'+faqs.map(function(_,i){return item(key,i)}).join('')+'</div><p class="wpfaq-no-results">سوالی مطابق جستجوی شما پیدا نشد.</p></div></div>';if(window.MoghimWPSovalitoFAQ)window.MoghimWPSovalitoFAQ.refresh();}
function list(){var n=document.getElementById('styleJumps');if(!n)return;n.innerHTML=styles.map(function(s,i){return '<button type="button" class="style-picker group flex w-full items-center gap-3 rounded-2xl border border-transparent bg-slate-50 px-3 py-3 text-right transition hover:border-slate-200 hover:bg-white" data-style="'+s[0]+'"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white text-xs font-black text-slate-500 shadow-sm group-hover:bg-brand-50 group-hover:text-brand-600">'+icons[i]+'</span><span class="min-w-0"><strong class="block truncate text-xs font-black text-slate-800">'+s[1]+'</strong><small class="mt-0.5 block truncate text-[10px] text-slate-400">'+s[4]+'</small></span></button>'}).join('')}
function activate(key){var s=styles.find(function(x){return x[0]===key})||styles[0];document.querySelectorAll('.style-picker').forEach(function(b){var a=b.dataset.style===s[0];b.classList.toggle('border-brand-200',a);b.classList.toggle('bg-brand-50',a)});document.getElementById('activeStyleLabel').textContent=s[1];document.getElementById('activeStyleEnglish').textContent=s[2];document.getElementById('activeStyleTitle').textContent=s[1];render(s)}
function initCursor(){var d=document.querySelector('.sov-cursor-dot'),r=document.querySelector('.sov-cursor-ring');if(!d||!r||window.matchMedia('(pointer:coarse)').matches)return;var x=0,y=0,rx=0,ry=0;document.addEventListener('mousemove',function(e){x=e.clientX;y=e.clientY;d.style.left=x+'px';d.style.top=y+'px';d.style.opacity='1';r.style.opacity='1';document.body.classList.toggle('sov-cursor-active',!!e.target.closest('a,button,input'));});(function tick(){rx+=(x-rx)*.18;ry+=(y-ry)*.18;r.style.left=rx+'px';r.style.top=ry+'px';requestAnimationFrame(tick)})();document.addEventListener('mouseleave',function(){d.style.opacity='0';r.style.opacity='0'});document.addEventListener('mouseenter',function(){d.style.opacity='1';r.style.opacity='1'});}
function initHeroSlider(){
 var root=document.querySelector('[data-sov-slider]');
 if(!root)return;
 var slides=Array.prototype.slice.call(root.querySelectorAll('.sov-slide'));
 var dots=Array.prototype.slice.call(root.querySelectorAll('[data-slide-dot]'));
 var prev=root.querySelector('[data-slide-prev]'), next=root.querySelector('[data-slide-next]');
 if(slides.length<2)return;
 var index=0,timer=0,delay=6000,paused=false;
 function setSlide(n){
   index=(n%slides.length+slides.length)%slides.length;
   for(var i=0;i<slides.length;i++){
     var active=i===index;
     slides[i].classList.toggle('is-active',active);
     slides[i].setAttribute('aria-hidden',active?'false':'true');
   }
   for(var j=0;j<dots.length;j++){
     var selected=j===index;
     dots[j].classList.toggle('is-active',selected);
     if(selected)dots[j].setAttribute('aria-current','true');else dots[j].removeAttribute('aria-current');
   }
 }
 function stop(){if(timer){window.clearTimeout(timer);timer=0;}}
 function start(){stop();if(paused)return;timer=window.setTimeout(function(){setSlide(index+1);start();},delay);}
 if(prev)prev.addEventListener('click',function(){setSlide(index-1);start();});
 if(next)next.addEventListener('click',function(){setSlide(index+1);start();});
 dots.forEach(function(dot){dot.addEventListener('click',function(){var n=parseInt(dot.getAttribute('data-slide-dot'),10);if(!isNaN(n)){setSlide(n);start();}});});
 root.addEventListener('mouseenter',function(){paused=true;stop();});
 root.addEventListener('mouseleave',function(){paused=false;start();});
 root.addEventListener('focusin',function(){paused=true;stop();});
 root.addEventListener('focusout',function(e){if(!root.contains(e.relatedTarget)){paused=false;start();}});
 root.setAttribute('tabindex','0');
 root.addEventListener('keydown',function(e){
   if(e.key==='ArrowLeft'){e.preventDefault();setSlide(index+1);start();}
   if(e.key==='ArrowRight'){e.preventDefault();setSlide(index-1);start();}
   if(e.key==='Home'){e.preventDefault();setSlide(0);start();}
   if(e.key==='End'){e.preventDefault();setSlide(slides.length-1);start();}
 });
 setSlide(0);start();
}
function boot(){initCursor();initHeroSlider();if(!document.getElementById('showcasePreview'))return;list();document.querySelectorAll('.style-picker').forEach(function(b){b.addEventListener('click',function(){activate(b.dataset.style)})});var search=document.getElementById('styleSearch');if(search)search.addEventListener('input',function(){var t=search.value.trim().toLowerCase();document.querySelectorAll('.style-picker').forEach(function(b){var s=styles.find(function(x){return x[0]===b.dataset.style});b.hidden=!!t&&(s.join(' ').toLowerCase().indexOf(t)<0)})});var dir=document.getElementById('directionToggle');if(dir)dir.addEventListener('click',function(){var rtl=document.documentElement.dir!=='ltr';document.documentElement.dir=rtl?'ltr':'rtl';dir.textContent=rtl?'RTL':'LTR'});var ex=document.getElementById('expandDemo');if(ex)ex.addEventListener('click',function(){var its=document.querySelectorAll('#showcasePreview .wpfaq-modern-item'),all=its.length&&Array.prototype.every.call(its,function(i){return i.classList.contains('is-open')});Array.prototype.forEach.call(its,function(i){i.classList.toggle('is-open',!all);var q=i.querySelector('.wpfaq-modern-question');if(q)q.setAttribute('aria-expanded',all?'false':'true')});ex.textContent=all?'باز کردن همه':'بستن همه'});activate('default')}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',boot);else boot();
}());
