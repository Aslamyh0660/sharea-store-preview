/* Al-Sharea souvenir shop — shared shell, data and behaviour (design preview) */
(function(){var t=localStorage.getItem('sharea-theme');if(t==='light'||(!t&&matchMedia('(prefers-color-scheme: light)').matches))document.documentElement.classList.remove('dark')})();

const BOT='https://t.me/sharea_qombot';
const CATS=[
 {id:'saffron',n:'الزعفران',img:'p_saffron'},
 {id:'dates',n:'التمور والحلويات',img:'p_dates'},
 {id:'sohan',n:'السوهان والگز',img:'p_sohan'},
 {id:'rose',n:'ماء الورد والعطور',img:'p_rosewater'},
 {id:'crafts',n:'السجاد والمصنوعات اليدوية',img:'p_crafts'},
 {id:'religious',n:'هدايا دينية',img:'p_religious'},
 {id:'gift',n:'علب الهدايا',img:'p_giftbox'}
];
/* Placeholder catalogue, shaped like a WooCommerce product so it maps 1:1 when the theme moves to WordPress:
   id            -> product slug
   sku           -> SKU
   n             -> Product name
   c             -> Product category (slug)
   p             -> Regular price (toman)
   sale          -> Sale price (optional)
   img           -> Product image (+ gallery later)
   t             -> Product tag shown as badge (e.g. الأكثر طلباً / جديد)
   best          -> "Featured" product
   short         -> Short description (under the price)
   desc          -> Description (the الوصف tab)
   attrs         -> Attributes (Additional information tab); the 'الوزن' attribute is used for variations
   m             -> card subtitle = default variation label
   Shipping text is one global text in the theme (same for every product), not a product field. */
const PRODUCTS=[
 {id:'saffron-sargol',sku:'SH-001',c:'saffron',n:'زعفران سرغول ممتاز',m:'٤٫٦ غرام · علبة كريستال',p:1450000,img:'p_saffron',t:'الأكثر طلباً',best:1,
  short:'زعفران إيراني أصيل من خراسان، خيوط حمراء خالصة برائحة قوية ولون عميق. هدية مثالية للأهل.',
  desc:'زعفران إيراني أصيل من خراسان، خيوط حمراء خالصة برائحة قوية ولون عميق. هدية مثالية للأهل. منتج أصلي يختاره فريق الشارع بنفسه من أفضل المصادر. يُحفظ في مكان بارد وجاف بعيداً عن الضوء والرطوبة.',
  attrs:{'الوزن / الحجم':['٢٫٣ غرام','٤٫٦ غرام','١٠ غرام'],'بلد المنشأ':['خراسان، إيران']}},
 {id:'sohan-pistachio',sku:'SH-002',c:'sohan',n:'سوهان قم بالفستق',m:'٥٠٠ غرام · علبة معدنية',p:650000,img:'p_sohan',t:'من قم',best:1,
  short:'الحلوى الأشهر في قم، مقرمشة بالزعفران والفستق واللوز، في علبة معدنية مزخرفة تصلح هدية.',
  desc:'الحلوى الأشهر في قم، مقرمشة بالزعفران والفستق واللوز، في علبة معدنية مزخرفة تصلح هدية. منتج أصلي يختاره فريق الشارع بنفسه من أفضل المصادر. يُحفظ في مكان بارد وجاف بعيداً عن الضوء والرطوبة.',
  attrs:{'الوزن / الحجم':['٢٥٠ غرام','٥٠٠ غرام','١ كيلو'],'بلد المنشأ':['قم، إيران']}},
 {id:'dates-mazafati',sku:'SH-003',c:'dates',n:'تمر مضافتي محشو بالفستق',m:'١ كيلو',p:420000,img:'p_dates',best:1,
  short:'تمر مضافتي طري من بم، محشو بالفستق الإيراني، يقدَّم مع الشاي.',
  desc:'تمر مضافتي طري من بم، محشو بالفستق الإيراني، يقدَّم مع الشاي. منتج أصلي يختاره فريق الشارع بنفسه من أفضل المصادر. يُحفظ في مكان بارد وجاف بعيداً عن الضوء والرطوبة.',
  attrs:{'الوزن / الحجم':['٥٠٠ غرام','١ كيلو'],'بلد المنشأ':['بم، إيران']}},
 {id:'rosewater-qamsar',sku:'SH-004',c:'rose',n:'ماء الورد القمصري',m:'١ لتر + عطر صغير',p:180000,img:'p_rosewater',best:1,
  short:'ماء ورد أصيل من قمصر كاشان، مع قارورة عطر ورد صغيرة هدية.',
  desc:'ماء ورد أصيل من قمصر كاشان، مع قارورة عطر ورد صغيرة هدية. منتج أصلي يختاره فريق الشارع بنفسه من أفضل المصادر. يُحفظ في مكان بارد وجاف بعيداً عن الضوء والرطوبة.',
  attrs:{'الوزن / الحجم':['١ لتر','٢ لتر'],'بلد المنشأ':['قمصر كاشان، إيران']}},
 {id:'tasbih-set',sku:'SH-005',c:'religious',n:'مسبحة فيروز وسجادة صلاة',m:'طقم هدية',p:890000,img:'p_religious',t:'جديد',best:1,
  short:'مسبحة من حجر الفيروز مع سجادة صلاة مخملية مطرزة، في علبة هدية.',
  desc:'مسبحة من حجر الفيروز مع سجادة صلاة مخملية مطرزة، في علبة هدية. منتج أصلي يختاره فريق الشارع بنفسه من أفضل المصادر. يُحفظ في مكان بارد وجاف بعيداً عن الضوء والرطوبة.',
  attrs:{'الوزن / الحجم':['طقم كامل'],'بلد المنشأ':['إيران']}},
 {id:'sharea-box',sku:'SH-006',c:'gift',n:'علبة الشارع الفاخرة',m:'٤ أصناف مختارة',p:2350000,img:'p_giftbox',best:1,
  short:'علبة فاخرة بأربعة أصناف: زعفران، تمر، سوهان، وماء ورد. نغلفها ونوصلها إلى فندقك.',
  desc:'علبة فاخرة بأربعة أصناف: زعفران، تمر، سوهان، وماء ورد. نغلفها ونوصلها إلى فندقك. منتج أصلي يختاره فريق الشارع بنفسه من أفضل المصادر. يُحفظ في مكان بارد وجاف بعيداً عن الضوء والرطوبة.',
  attrs:{'الوزن / الحجم':['٤ أصناف','٦ أصناف'],'بلد المنشأ':['قم، إيران']}},
 {id:'silk-rug-mina',sku:'SH-007',c:'crafts',n:'سجادة حرير صغيرة وطبق مينا',m:'صناعة يدوية',p:3900000,img:'p_crafts',best:1,
  short:'سجادة حرير صغيرة منسوجة يدوياً مع طبق مينا أصفهاني مزخرف.',
  desc:'سجادة حرير صغيرة منسوجة يدوياً مع طبق مينا أصفهاني مزخرف. منتج أصلي يختاره فريق الشارع بنفسه من أفضل المصادر. يُحفظ في مكان بارد وجاف بعيداً عن الضوء والرطوبة.',
  attrs:{'الوزن / الحجم':['قطعة واحدة'],'بلد المنشأ':['أصفهان، إيران']}},
 {id:'saffron-negin',sku:'SH-008',c:'saffron',n:'زعفران نگين',m:'٢٫٣ غرام',p:780000,img:'p_saffron',best:1,
  short:'زعفران نگين بخيوط طويلة متناسقة، علبة صغيرة أنيقة.',
  desc:'زعفران نگين بخيوط طويلة متناسقة، علبة صغيرة أنيقة. منتج أصلي يختاره فريق الشارع بنفسه من أفضل المصادر. يُحفظ في مكان بارد وجاف بعيداً عن الضوء والرطوبة.',
  attrs:{'الوزن / الحجم':['٢٫٣ غرام','٤٫٦ غرام'],'بلد المنشأ':['خراسان، إيران']}},
 {id:'gaz-esfahan',sku:'SH-009',c:'sohan',n:'گز أصفهان بالفستق',m:'٤٠٠ غرام',p:540000,img:'p_sohan',
  short:'گز طري بالفستق والسكر، من أشهر حلويات إيران.',
  desc:'گز طري بالفستق والسكر، من أشهر حلويات إيران. منتج أصلي يختاره فريق الشارع بنفسه من أفضل المصادر. يُحفظ في مكان بارد وجاف بعيداً عن الضوء والرطوبة.',
  attrs:{'الوزن / الحجم':['٤٠٠ غرام','٨٠٠ غرام'],'بلد المنشأ':['أصفهان، إيران']}},
 {id:'attar-rose',sku:'SH-010',c:'rose',n:'عطر ورد محمدي',m:'١٢ مل',p:320000,img:'p_rosewater',
  short:'عطر زيتي مركّز من الورد المحمدي.',
  desc:'عطر زيتي مركّز من الورد المحمدي. منتج أصلي يختاره فريق الشارع بنفسه من أفضل المصادر. يُحفظ في مكان بارد وجاف بعيداً عن الضوء والرطوبة.',
  attrs:{'الوزن / الحجم':['١٢ مل'],'بلد المنشأ':['قمصر كاشان، إيران']}},
 {id:'mina-plate',sku:'SH-011',c:'crafts',n:'طبق مينا كاري',m:'٢٠ سم',p:1250000,img:'p_crafts',
  short:'طبق نحاسي مطلي بالمينا الفيروزية، صناعة أصفهان.',
  desc:'طبق نحاسي مطلي بالمينا الفيروزية، صناعة أصفهان. منتج أصلي يختاره فريق الشارع بنفسه من أفضل المصادر. يُحفظ في مكان بارد وجاف بعيداً عن الضوء والرطوبة.',
  attrs:{'الوزن / الحجم':['٢٠ سم','٣٠ سم'],'بلد المنشأ':['أصفهان، إيران']}},
 {id:'dates-box',sku:'SH-012',c:'dates',n:'علبة تمور فاخرة',m:'٢٤ حبة',p:610000,img:'p_dates',
  short:'تمور مختارة في علبة فاخرة مقسمة.',
  desc:'تمور مختارة في علبة فاخرة مقسمة. منتج أصلي يختاره فريق الشارع بنفسه من أفضل المصادر. يُحفظ في مكان بارد وجاف بعيداً عن الضوء والرطوبة.',
  attrs:{'الوزن / الحجم':['٢٤ حبة'],'بلد المنشأ':['بم، إيران']}},
];
const ar=n=>Number(n).toLocaleString('ar-EG');
const byId=id=>PRODUCTS.find(p=>p.id===id);

/* ---- cart (localStorage) ---- */
const Cart={
 get(){try{return JSON.parse(localStorage.getItem('sharea-cart'))||[]}catch(e){return[]}},
 set(c){localStorage.setItem('sharea-cart',JSON.stringify(c));Cart.badge()},
 add(id,q=1,o){const c=Cart.get(),k=id+'|'+(o||''),f=c.find(x=>x.k===k);f?f.q+=q:c.push({k,id,q,o});Cart.set(c)},
 count(){return Cart.get().reduce((a,b)=>a+b.q,0)},
 total(){return Cart.get().reduce((a,b)=>a+(byId(b.id)?.p||0)*b.q,0)},
 badge(bump){document.querySelectorAll('.cartCount').forEach(e=>{const n=Cart.count();e.textContent=ar(n);e.style.display=n?'':'none';if(bump){e.classList.remove('bump');void e.offsetWidth;e.classList.add('bump')}})}
};

/* ---- product card ---- */
function card(x){return `<article class="card rv">
 <a href="product.html?id=${x.id}" class="ph"><img src="${x.img}.webp" alt="${x.n}" loading="lazy" width="800" height="800">${x.t?`<span class="tag">${x.t}</span>`:''}</a>
 <div class="info"><a href="product.html?id=${x.id}"><h3>${x.n}</h3></a><span class="meta">${x.m}</span>
 <div class="row"><span class="price">${ar(x.p)}<small>تومان</small></span>
 <button type="button" class="add" aria-label="أضف إلى السلة" data-id="${x.id}"><span class="ms">add_shopping_cart</span></button></div></div></article>`}

/* ---- shell ---- */
const NAV=[['home','index.html','home','الرئيسية'],['shop','shop.html','storefront','المتجر'],['services','services.html','support_agent','الخدمات'],['cart','cart.html','shopping_bag','السلة'],['account','account.html','person','حسابي']];
function lockup(){return `<span class="lockup"><span class="av"><img src="logo.png" alt="الشارع" width="38" height="38"></span><span class="names"><span class="lat">SHAREA</span><span class="ar">الشارع</span></span></span>`}
function shell(){
 const page=document.body.dataset.page||'home';
 const i=NAV.findIndex(n=>n[0]===page);
 document.body.insertAdjacentHTML('afterbegin',`
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>
<clipPath id="cookie" clipPathUnits="objectBoundingBox"><path d="M0.5,0.02 C0.56,0.02 0.6,0.08 0.66,0.09 C0.72,0.1 0.78,0.06 0.83,0.1 C0.88,0.14 0.88,0.21 0.91,0.26 C0.94,0.31 1,0.35 0.99,0.42 C0.99,0.48 0.94,0.52 0.94,0.58 C0.94,0.64 0.98,0.7 0.95,0.76 C0.92,0.82 0.85,0.83 0.8,0.87 C0.75,0.91 0.72,0.98 0.65,0.98 C0.59,0.99 0.55,0.94 0.5,0.94 C0.44,0.94 0.39,0.99 0.33,0.98 C0.27,0.97 0.24,0.91 0.19,0.87 C0.14,0.83 0.07,0.81 0.05,0.75 C0.02,0.69 0.06,0.63 0.06,0.57 C0.06,0.51 0.01,0.47 0.01,0.41 C0.02,0.35 0.07,0.31 0.1,0.26 C0.13,0.21 0.13,0.14 0.18,0.1 C0.23,0.06 0.29,0.1 0.35,0.09 C0.41,0.08 0.44,0.02 0.5,0.02Z"/></clipPath>
</defs></svg>
<header class="topbar" id="topbar"><div class="wrap in">
 <div class="tb-start">
  <button type="button" class="icon-btn back-btn" aria-label="رجوع" onclick="history.length>1?history.back():location.href='index.html'"><span class="ms">arrow_forward</span></button>
  <button type="button" class="icon-btn menu-btn" aria-label="القائمة" onclick="document.body.classList.add('dr')"><span class="ms">menu</span></button>
  <a href="index.html" aria-label="الشارع">${lockup()}</a>
 </div>
 <nav class="desk-links" aria-label="الروابط الرئيسية">
  <a href="index.html">الرئيسية</a><a href="shop.html">المتجر</a><a href="services.html">الخدمات</a><a href="support.html">الدعم</a><a href="about.html">من نحن</a>
 </nav>
 <div class="tb-end">
  <a class="icon-btn" href="shop.html#search" aria-label="بحث"><span class="ms">search</span></a>
  <button type="button" class="icon-btn" aria-label="تبديل الوضع" onclick="toggleTheme()"><span class="ms" id="themeIc">light_mode</span></button>
  <a class="icon-btn" href="cart.html" aria-label="السلة"><span class="ms">shopping_bag</span><span class="badge cartCount"></span></a>
 </div>
</div></header>
<div class="scrim" onclick="document.body.classList.remove('dr')"></div>
<aside class="drawer" aria-label="القائمة">
 <div class="head">${lockup()}<p>هدايا قم الأصيلة</p></div>
 <a href="index.html"><span class="ms">home</span>الرئيسية</a>
 <a href="shop.html"><span class="ms">storefront</span>المتجر</a>
 <a href="services.html"><span class="ms">room_service</span>الخدمات</a>
 <a href="support.html"><span class="ms">support_agent</span>الدعم المباشر</a>
 <a href="account.html"><span class="ms">receipt_long</span>طلباتي</a>
 <a href="about.html"><span class="ms">info</span>من نحن</a>
 <a href="support.html#faq"><span class="ms">help</span>الأسئلة الشائعة</a>
 <div class="switches">
  <div class="seg"><button type="button" class="on">العربية</button><button type="button" onclick="toast('النسخة الفارسية قريباً')">فارسی</button></div>
  <div class="seg"><button type="button" onclick="setTheme('dark')" id="sgDark">ليلي</button><button type="button" onclick="setTheme('light')" id="sgLight">نهاري</button></div>
  <a class="btn btn-gold" href="${BOT}" target="_blank" rel="noopener" style="height:48px"><span class="ms">send</span>ادخل إلى بوت الشارع</a>
 </div>
</aside>`);
 document.body.insertAdjacentHTML('beforeend',`
<footer><div class="wrap">
 <div class="f-top">${lockup()}<span class="slog">هدايا قم الأصيلة</span></div>
 <nav class="f-links" aria-label="روابط">
  <a href="shop.html">المتجر</a><a href="shop.html?c=saffron">الزعفران</a><a href="shop.html?c=sohan">السوهان</a><a href="shop.html?c=gift">علب الهدايا</a><a href="services.html">الخدمات</a><a href="support.html">الدعم</a><a href="support.html#faq">الأسئلة الشائعة</a><a href="about.html">من نحن</a>
 </nav>
 <div class="f-contact">
  <a href="https://www.google.com/maps/search/?api=1&query=%D8%A8%D9%84%D9%88%D8%A7%D8%B1%20%D8%A7%D9%85%DB%8C%D9%86%20%DA%A9%D9%88%DA%86%D9%87%20%DB%B1%DB%B0%20%D9%82%D9%85" target="_blank" rel="noopener"><span class="ms">location_on</span>قم، بلوار أمين، زقاق ١٠، فرعي ٧، رقم ٦</a>
  <a href="tel:+989112197022"><span class="ms">call</span><span dir="ltr">0911 219 7022</span></a>
  <a href="${BOT}" target="_blank" rel="noopener"><span class="ms">send</span><span dir="ltr">@sharea_qombot</span></a>
 </div>
 <div class="f-bottom"><div class="badges" title="تُضاف الشارات الرسمية بعد التفعيل"><span class="ph-badge"><span class="ms">verified_user</span>نماد إلكتروني</span><span class="ph-badge"><span class="ms">credit_card</span>زرين‌پال</span></div><div class="copy"><span>© الشارع ${new Date().getFullYear().toLocaleString('ar-EG',{useGrouping:false})}</span><span>نسخة تجريبية للتصميم</span></div></div>
</div></footer>
<a class="chat" href="support.html" aria-label="الدعم المباشر"><span class="ms fill">chat</span><span class="dot"></span></a>
<div class="chat-pop" id="chatPop">مرحباً بك في الشارع 🌹 كيف نقدر نساعدك؟</div>
<nav class="navpill" id="nav" aria-label="التنقل"><span class="ind" id="ind" style="--i:${Math.max(i,0)};${i<0?'opacity:0':''}"></span>
 ${NAV.map((n,k)=>`<a href="${n[1]}" class="${k===i?'on':''}" data-i="${k}"><span class="ms ${k===i?'fill':''}">${n[2]}</span><span class="lbl">${n[3]}</span>${n[0]==='cart'?'<span class="badge cartCount"></span>':''}</a>`).join('')}
</nav>
<div class="toast" id="toast"></div>`);
 if(page!=='home')document.body.classList.add('sub');else document.body.classList.add('home');
}

/* ---- behaviours ---- */
function toast(t,html){const e=document.getElementById('toast');if(html)e.innerHTML=t;else e.textContent=t;e.classList.add('show');clearTimeout(e._t);e._t=setTimeout(()=>e.classList.remove('show'),2200)}
function setTheme(t){document.documentElement.classList.toggle('dark',t==='dark');localStorage.setItem('sharea-theme',t);syncTheme()}
function toggleTheme(){setTheme(document.documentElement.classList.contains('dark')?'light':'dark')}
function syncTheme(){const d=document.documentElement.classList.contains('dark'),ic=document.getElementById('themeIc');if(ic)ic.textContent=d?'light_mode':'dark_mode';document.getElementById('sgDark')?.classList.toggle('on',d);document.getElementById('sgLight')?.classList.toggle('on',!d)}
function flyToCart(img){
 const cand=[document.querySelector('.navpill a[data-i="3"]'),document.querySelector('.tb-end a[href="cart.html"]')],target=cand.find(el=>el&&el.offsetParent!==null&&getComputedStyle(el).display!=='none');
 if(!img||!target||getComputedStyle(target).display==='none'){Cart.badge(true);return}
 const r=img.getBoundingClientRect(),t=target.getBoundingClientRect(),f=img.cloneNode();
 f.className='fly';f.style.left=r.left+r.width/2-28+'px';f.style.top=r.top+r.height/2-28+'px';document.body.appendChild(f);
 requestAnimationFrame(()=>{f.style.left=t.left+t.width/2-14+'px';f.style.top=t.top+4+'px';f.style.width=f.style.height='28px';f.style.opacity='.4'});
 setTimeout(()=>{f.remove();Cart.badge(true)},760);
}
function observeReveal(root=document){const io=new IntersectionObserver(es=>es.forEach((en,k)=>{if(en.isIntersecting){setTimeout(()=>en.target.classList.add('in'),(k%4)*70);io.unobserve(en.target)}}),{threshold:.1,rootMargin:'0px 0px -30px 0px'});root.querySelectorAll('.rv:not(.in)').forEach(el=>io.observe(el))}

document.addEventListener('DOMContentLoaded',()=>{
 shell();syncTheme();Cart.badge();
 // add-to-cart buttons on cards
 document.addEventListener('click',e=>{const b=e.target.closest('.add[data-id]');if(!b)return;e.preventDefault();
  Cart.add(b.dataset.id,1);flyToCart(b.closest('.card')?.querySelector('img'));
  b.classList.add('done');b.innerHTML='<span class="ms">check</span>';if(navigator.vibrate)navigator.vibrate(12);
  setTimeout(()=>{b.classList.remove('done');b.innerHTML='<span class="ms">add_shopping_cart</span>'},1400)});
 // ripple
 document.addEventListener('pointerdown',e=>{const b=e.target.closest(e.pointerType==='mouse'?'.btn,.add,.tile,.q,.channel':'.btn,.add');if(!b)return;const r=b.getBoundingClientRect(),s=Math.max(r.width,r.height),d=document.createElement('span');d.className='ripple';d.style.cssText=`width:${s}px;height:${s}px;left:${e.clientX-r.left-s/2}px;top:${e.clientY-r.top-s/2}px`;b.appendChild(d);setTimeout(()=>d.remove(),650)});
 // nav indicator morph before leaving
 const nav=document.getElementById('nav'),ind=document.getElementById('ind');
 nav.querySelectorAll('a').forEach(a=>a.addEventListener('click',ev=>{if(a.classList.contains('on')){ev.preventDefault();scrollTo({top:0,behavior:'smooth'});return}
  ev.preventDefault();nav.querySelectorAll('a').forEach(x=>x.classList.remove('on'));a.classList.add('on');ind.style.opacity=1;ind.style.setProperty('--i',a.dataset.i);setTimeout(()=>location.href=a.href,300)}));
 // scroll behaviour
 const tb=document.getElementById('topbar'),bg=document.getElementById('heroBg');let ly=0;
 const onS=()=>{const y=scrollY;tb.classList.toggle('scrolled',y>40||document.body.classList.contains('sub'));const down=y>ly&&y>200;tb.classList.toggle('hide',down&&!document.querySelector('.toolbar'));nav.classList.toggle('mini',down);if(bg&&y<innerHeight)bg.style.transform=`translateY(${y*.35}px) scale(${1+y/4000})`;ly=y};
 addEventListener('scroll',onS,{passive:true});onS();
 // chat greeting (home only)
 const pop=document.getElementById('chatPop');if(document.body.dataset.page==='home'){setTimeout(()=>pop.classList.add('show'),3200);setTimeout(()=>pop.classList.remove('show'),9000)}
 // page script
 if(window.PAGE)window.PAGE();
 observeReveal();
 // stars
 const c=document.getElementById('stars');if(c&&!matchMedia('(prefers-reduced-motion: reduce)').matches){const x=c.getContext('2d');let w,h,s=[];const rs=()=>{w=c.width=c.offsetWidth*devicePixelRatio;h=c.height=c.offsetHeight*devicePixelRatio;s=Array.from({length:70},()=>({x:Math.random()*w,y:Math.random()*h*.55,r:(Math.random()*1.3+.3)*devicePixelRatio,p:Math.random()*6.28,v:.01+Math.random()*.02}))};rs();addEventListener('resize',rs);(function f(){x.clearRect(0,0,w,h);for(const a of s){a.p+=a.v;x.globalAlpha=.25+.6*Math.abs(Math.sin(a.p));x.fillStyle='#F3D98A';x.beginPath();x.arc(a.x,a.y,a.r,0,6.28);x.fill()}requestAnimationFrame(f)})()}
});
