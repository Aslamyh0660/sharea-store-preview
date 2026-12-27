/* Al-Sharea souvenir shop — shared shell, data and behaviour (design preview) */
/* Persian fonts load only when the page language is Persian */
if(document.documentElement.lang==='fa')document.write('<link rel="stylesheet" href="fonts/fonts-fa.css">');

const BOT='https://t.me/sharea_qombot';
const CHANNEL='https://t.me/sharea_org';
const PHONE='09112197022',TEL='tel:+989112197022';
const WHATSAPP='https://wa.me/989112197022'; /* placeholder: WhatsApp number not confirmed yet */
const CATS=[
 {id:'food',n:'مأكولات',ic:'restaurant'},
 {id:'souvenir',n:'تذكارات',ic:'redeem'},
 {id:'clothing',n:'ملابس',ic:'apparel'}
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
 {id:'saffron-sargol',sku:'SH-001',c:'food',n:'زعفران سرغول ممتاز',m:'٤٫٦ غرام · علبة كريستال',p:1450000,img:'p_saffron',t:'الأكثر طلباً',best:1,
  short:'زعفران إيراني أصيل من خراسان، خيوط حمراء خالصة برائحة قوية ولون عميق. هدية مثالية للأهل.',
  desc:'زعفران إيراني أصيل من خراسان، خيوط حمراء خالصة برائحة قوية ولون عميق. هدية مثالية للأهل. منتج أصلي يختاره فريق الشارع بنفسه من أفضل المصادر. يُحفظ في مكان بارد وجاف بعيداً عن الضوء والرطوبة.',
  attrs:{'الوزن / الحجم':['٢٫٣ غرام','٤٫٦ غرام','١٠ غرام'],'بلد المنشأ':['خراسان، إيران']}},
 {id:'sohan-pistachio',sku:'SH-002',c:'food',n:'سوهان قم بالفستق',m:'٥٠٠ غرام · علبة معدنية',p:650000,img:'p_sohan',t:'مختار',best:1,
  short:'حلوى السوهان الإيرانية الشهيرة، مقرمشة بالزعفران والفستق واللوز، في علبة معدنية مزخرفة تصلح هدية.',
  desc:'حلوى السوهان الإيرانية الشهيرة، مقرمشة بالزعفران والفستق واللوز، في علبة معدنية مزخرفة تصلح هدية. منتج أصلي يختاره فريق الشارع بنفسه من أفضل المصادر. يُحفظ في مكان بارد وجاف بعيداً عن الضوء والرطوبة.',
  attrs:{'الوزن / الحجم':['٢٥٠ غرام','٥٠٠ غرام','١ كيلو'],'بلد المنشأ':['قم، إيران']}},
 {id:'dates-mazafati',sku:'SH-003',c:'food',n:'تمر مضافتي محشو بالفستق',m:'١ كيلو',p:420000,img:'p_dates',best:1,
  short:'تمر مضافتي طري من بم، محشو بالفستق الإيراني، يقدَّم مع الشاي.',
  desc:'تمر مضافتي طري من بم، محشو بالفستق الإيراني، يقدَّم مع الشاي. منتج أصلي يختاره فريق الشارع بنفسه من أفضل المصادر. يُحفظ في مكان بارد وجاف بعيداً عن الضوء والرطوبة.',
  attrs:{'الوزن / الحجم':['٥٠٠ غرام','١ كيلو'],'بلد المنشأ':['بم، إيران']}},
 {id:'rosewater-qamsar',sku:'SH-004',c:'food',n:'ماء الورد القمصري',m:'١ لتر + عطر صغير',p:180000,img:'p_rosewater',best:1,
  short:'ماء ورد أصيل من قمصر كاشان، مع قارورة عطر ورد صغيرة هدية.',
  desc:'ماء ورد أصيل من قمصر كاشان، مع قارورة عطر ورد صغيرة هدية. منتج أصلي يختاره فريق الشارع بنفسه من أفضل المصادر. يُحفظ في مكان بارد وجاف بعيداً عن الضوء والرطوبة.',
  attrs:{'الوزن / الحجم':['١ لتر','٢ لتر'],'بلد المنشأ':['قمصر كاشان، إيران']}},
 {id:'tasbih-set',sku:'SH-005',c:'souvenir',n:'مسبحة فيروز وسجادة صلاة',m:'طقم هدية',p:890000,img:'p_religious',t:'جديد',best:1,
  short:'مسبحة من حجر الفيروز مع سجادة صلاة مخملية مطرزة، في علبة هدية.',
  desc:'مسبحة من حجر الفيروز مع سجادة صلاة مخملية مطرزة، في علبة هدية. منتج أصلي يختاره فريق الشارع بنفسه من أفضل المصادر. يُحفظ في مكان بارد وجاف بعيداً عن الضوء والرطوبة.',
  attrs:{'الوزن / الحجم':['طقم كامل'],'بلد المنشأ':['إيران']}},
 {id:'sharea-box',sku:'SH-006',c:'food',n:'علبة الشارع الفاخرة',m:'٤ أصناف مختارة',p:2350000,img:'p_giftbox',best:1,
  short:'علبة فاخرة بأربعة أصناف: زعفران، تمر، سوهان، وماء ورد. نغلّفها ونشحنها إلى أي مدينة في إيران.',
  desc:'علبة فاخرة بأربعة أصناف: زعفران، تمر، سوهان، وماء ورد. نغلّفها ونشحنها إلى أي مدينة في إيران. منتج أصلي يختاره فريق الشارع بنفسه من أفضل المصادر. يُحفظ في مكان بارد وجاف بعيداً عن الضوء والرطوبة.',
  attrs:{'الوزن / الحجم':['٤ أصناف','٦ أصناف'],'بلد المنشأ':['إيران']}},
 {id:'silk-rug-mina',sku:'SH-007',c:'souvenir',n:'سجادة حرير صغيرة وطبق مينا',m:'صناعة يدوية',p:3900000,img:'p_crafts',best:1,
  short:'سجادة حرير صغيرة منسوجة يدوياً مع طبق مينا أصفهاني مزخرف.',
  desc:'سجادة حرير صغيرة منسوجة يدوياً مع طبق مينا أصفهاني مزخرف. منتج أصلي يختاره فريق الشارع بنفسه من أفضل المصادر. يُحفظ في مكان بارد وجاف بعيداً عن الضوء والرطوبة.',
  attrs:{'الوزن / الحجم':['قطعة واحدة'],'بلد المنشأ':['أصفهان، إيران']}},
 {id:'saffron-negin',sku:'SH-008',c:'food',n:'زعفران نگين',m:'٢٫٣ غرام',p:780000,img:'p_saffron',best:1,
  short:'زعفران نگين بخيوط طويلة متناسقة، علبة صغيرة أنيقة.',
  desc:'زعفران نگين بخيوط طويلة متناسقة، علبة صغيرة أنيقة. منتج أصلي يختاره فريق الشارع بنفسه من أفضل المصادر. يُحفظ في مكان بارد وجاف بعيداً عن الضوء والرطوبة.',
  attrs:{'الوزن / الحجم':['٢٫٣ غرام','٤٫٦ غرام'],'بلد المنشأ':['خراسان، إيران']}},
 {id:'gaz-esfahan',sku:'SH-009',c:'food',n:'گز أصفهان بالفستق',m:'٤٠٠ غرام',p:540000,img:'p_sohan',
  short:'گز طري بالفستق والسكر، من أشهر حلويات إيران.',
  desc:'گز طري بالفستق والسكر، من أشهر حلويات إيران. منتج أصلي يختاره فريق الشارع بنفسه من أفضل المصادر. يُحفظ في مكان بارد وجاف بعيداً عن الضوء والرطوبة.',
  attrs:{'الوزن / الحجم':['٤٠٠ غرام','٨٠٠ غرام'],'بلد المنشأ':['أصفهان، إيران']}},
 {id:'attar-rose',sku:'SH-010',c:'souvenir',n:'عطر ورد محمدي',m:'١٢ مل',p:320000,img:'p_rosewater',
  short:'عطر زيتي مركّز من الورد المحمدي.',
  desc:'عطر زيتي مركّز من الورد المحمدي. منتج أصلي يختاره فريق الشارع بنفسه من أفضل المصادر. يُحفظ في مكان بارد وجاف بعيداً عن الضوء والرطوبة.',
  attrs:{'الوزن / الحجم':['١٢ مل'],'بلد المنشأ':['قمصر كاشان، إيران']}},
 {id:'mina-plate',sku:'SH-011',c:'souvenir',n:'طبق مينا كاري',m:'٢٠ سم',p:1250000,img:'p_crafts',
  short:'طبق نحاسي مطلي بالمينا الفيروزية، صناعة أصفهان.',
  desc:'طبق نحاسي مطلي بالمينا الفيروزية، صناعة أصفهان. منتج أصلي يختاره فريق الشارع بنفسه من أفضل المصادر. يُحفظ في مكان بارد وجاف بعيداً عن الضوء والرطوبة.',
  attrs:{'الوزن / الحجم':['٢٠ سم','٣٠ سم'],'بلد المنشأ':['أصفهان، إيران']}},
 {id:'dates-box',sku:'SH-012',c:'food',n:'علبة تمور فاخرة',m:'٢٤ حبة',p:610000,img:'p_dates',
  short:'تمور مختارة في علبة فاخرة مقسمة.',
  desc:'تمور مختارة في علبة فاخرة مقسمة. منتج أصلي يختاره فريق الشارع بنفسه من أفضل المصادر. يُحفظ في مكان بارد وجاف بعيداً عن الضوء والرطوبة.',
  attrs:{'الوزن / الحجم':['٢٤ حبة'],'بلد المنشأ':['بم، إيران']}},
 {id:'abaya-gold',sku:'SH-013',c:'clothing',n:'عباءة سوداء بتطريز ذهبي',m:'مقاس حر',p:2800000,img:'p_abaya',t:'جديد',best:1,
  short:'عباءة سوداء أنيقة بتطريز ذهبي ناعم على الأكمام.',
  desc:'عباءة سوداء أنيقة بتطريز ذهبي ناعم على الأكمام، قماش خفيف مريح. منتج نموذجي للمعاينة.',
  attrs:{'المقاس':['مقاس حر'],'بلد المنشأ':['إيران']}},
 {id:'termeh-scarf',sku:'SH-014',c:'clothing',n:'وشاح حرير بنقش ترمه',m:'٩٠×٩٠ سم',p:950000,img:'p_scarf',
  short:'وشاح حريري بنقوش الترمه الإيرانية بالكحلي والفيروزي والذهبي.',
  desc:'وشاح حريري بنقوش الترمه الإيرانية بالكحلي والفيروزي والذهبي. منتج نموذجي للمعاينة.',
  attrs:{'المقاس':['٩٠×٩٠ سم'],'بلد المنشأ':['إيران']}},
];
const SHIP_NOTE='الشحن حالياً إلى جميع المدن الإيرانية فقط، ولا يوجد شحن إلى خارج إيران.';
const SHIP_FEE=90000; /* sample shipping fee for the preview */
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
const DESK=[['home','index.html','الرئيسية'],['shop','shop.html','المتجر'],['services','services.html','الخدمات'],['support','support.html','الدعم'],['faq','support.html#faq','الأسئلة الشائعة']];
const LEGAL=[['rules.html','القوانين والشروط'],['privacy.html','سياسة الخصوصية'],['shipping.html','سياسة الشحن'],['returns.html','الإلغاء والإرجاع'],['contact.html','اتصل بنا'],['guide.html','دليل الشراء']];
const SVG_IG='<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="4.2" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17.3" cy="6.7" r="1.2" fill="currentColor"/></svg>';
const SVG_TG='<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M21.5 4.2 2.9 11.4c-1 .4-1 1.6.1 1.9l4.6 1.4 1.8 5.5c.3.8 1.3 1 1.9.4l2.6-2.5 4.8 3.5c.7.5 1.7.1 1.9-.8l3-14.8c.2-1-.8-1.8-1.9-1.4Zm-3.6 3.6-8.4 7.6-.4 3.3-1.3-4.1 10-6.8Z" fill="currentColor"/></svg>';
const SVG_WA='<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M12 2.5a9.4 9.4 0 0 0-8.1 14.2L2.6 21.5l4.9-1.3A9.4 9.4 0 1 0 12 2.5Zm0 17.1c-1.5 0-2.9-.4-4.1-1.1l-.3-.2-2.9.8.8-2.8-.2-.3A7.7 7.7 0 1 1 12 19.6Zm4.3-5.8c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.5.1l-.7.9c-.1.2-.3.2-.5.1a6.3 6.3 0 0 1-3.1-2.7c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.7-1.7c-.2-.4-.4-.4-.5-.4h-.5c-.2 0-.4.1-.6.3-.2.2-.8.8-.8 2s.8 2.3 1 2.5c.1.2 1.6 2.5 4 3.5 1.5.6 2 .7 2.8.6.4-.1 1.4-.6 1.6-1.1.2-.6.2-1 .1-1.1l-.7-.5Z" fill="currentColor"/></svg>';
function lockup(){return `<span class="lockup"><span class="av"><img src="logo.png" alt="" width="38" height="38"></span><span class="names"><span class="lat">SHAREA</span><span class="ar">الشارع</span></span></span>`}
function shell(){
 const page=document.body.dataset.page||'home';
 const i=NAV.findIndex(n=>n[0]===page);
 const here=location.pathname.split('/').pop()||'index.html';
 document.body.insertAdjacentHTML('afterbegin',`
<a class="skip" href="#main">تخطَّ إلى المحتوى</a>
<header class="topbar" id="topbar"><div class="wrap in">
 <div class="tb-start">
  <button type="button" class="icon-btn back-btn" aria-label="رجوع" onclick="history.length>1?history.back():location.href='index.html'"><span class="ms">arrow_forward</span></button>
  <a href="index.html" aria-label="الشارع، الصفحة الرئيسية">${lockup()}</a>
 </div>
 <nav class="desk-links" aria-label="الروابط الرئيسية">
  ${DESK.map(d=>`<a href="${d[1]}" class="${(d[0]===page&&!(page==='support'&&location.hash==='#faq'))||(d[0]==='faq'&&page==='support'&&location.hash==='#faq')?'active':''}" ${d[0]===page?'aria-current="page"':''}>${d[2]}</a>`).join('')}
 </nav>
 <div class="tb-end">
  <button type="button" class="icon-btn" id="searchBtn" aria-label="بحث" aria-expanded="false" aria-controls="searchPanel"><span class="ms">search</span></button>
  <a class="icon-btn desk-only" href="account.html" aria-label="حسابي"><span class="ms">person</span></a>
  <a class="icon-btn desk-only" href="cart.html" aria-label="السلة"><span class="ms">shopping_bag</span><span class="badge cartCount"></span></a>
 </div>
</div></header>
<div class="search-panel" id="searchPanel" role="dialog" aria-modal="true" aria-label="بحث" hidden>
 <div class="sp-in wrap">
  <form class="sp-form" action="shop.html" role="search"><span class="ms">search</span><input name="q" id="spInput" type="search" placeholder="ابحث في المتجر…" autocomplete="off" aria-label="ابحث في المتجر"><button type="button" class="icon-btn" id="spClose" aria-label="إغلاق البحث"><span class="ms">close</span></button></form>
  <div class="sp-chips">${CATS.map(c=>`<a class="chip" href="shop.html?c=${c.id}"><span class="ms">${c.ic}</span>${c.n}</a>`).join('')}</div>
 </div>
</div>`);
 document.body.insertAdjacentHTML('beforeend',`
<footer><div class="wrap">
 <div class="f-top">${lockup()}<span class="slog">كل احتياجاتك في مكان واحد</span></div>
 <nav class="f-links" aria-label="روابط المتجر">${LEGAL.map(l=>`<a href="${l[0]}" ${l[0]===here?'aria-current="page"':''}>${l[1]}</a>`).join('')}</nav>
 <div class="f-social">
  <span class="soc soc-ph" role="img" aria-label="إنستغرام (يُضاف الحساب لاحقاً)" title="يُضاف الحساب لاحقاً">${SVG_IG}</span>
  <a class="soc" href="${CHANNEL}" target="_blank" rel="noopener" aria-label="قناة الشارع على تلغرام">${SVG_TG}</a>
  <a class="soc" href="${WHATSAPP}" target="_blank" rel="noopener" aria-label="واتساب">${SVG_WA}</a>
  <a class="soc" href="${BOT}" target="_blank" rel="noopener" aria-label="بوت الشارع على تلغرام"><span class="ms">smart_toy</span></a>
 </div>
 <div class="f-contact">
  <a href="${TEL}"><span class="ms">call</span><span dir="ltr">${PHONE}</span></a>
  <span><span class="ms">location_on</span>[العنوان]</span>
  <a href="${BOT}" target="_blank" rel="noopener"><span class="ms">send</span><span dir="ltr">@Sharea_qombot</span></a>
 </div>
 <div class="f-bottom">
  <div class="badges"><span class="ph-box">نماد إلكتروني · مكان محجوز</span><span class="ph-box">زرين‌پال · مكان محجوز</span></div>
  <div class="f-meta">
   <div class="seg lang" role="group" aria-label="اللغة"><button type="button" class="on" aria-pressed="true">العربية</button><button type="button" aria-pressed="false" lang="fa">فارسی</button></div>
   <span class="copy">© الشارع ${new Date().getFullYear().toLocaleString('ar-EG',{useGrouping:false})}</span>
  </div>
 </div>
</div></footer>
<div class="fab" id="fab">
 <div class="fab-menu" id="fabMenu" role="menu" aria-label="تواصل معنا" hidden>
  <a role="menuitem" href="support.html"><span class="ms">support_agent</span>الدعم</a>
  <a role="menuitem" href="${BOT}" target="_blank" rel="noopener"><span class="ms">smart_toy</span>بوت تلغرام</a>
  <a role="menuitem" href="${WHATSAPP}" target="_blank" rel="noopener">${SVG_WA}واتساب</a>
  <a role="menuitem" href="${TEL}"><span class="ms">call</span>اتصال</a>
 </div>
 <button type="button" class="fab-btn" id="fabBtn" aria-label="تواصل معنا" aria-expanded="false" aria-controls="fabMenu"><span class="ms fill ic-open" aria-hidden="true">chat</span><span class="ms ic-close" aria-hidden="true">close</span></button>
</div>
<nav class="navpill" id="nav" aria-label="التنقل"><span class="ind" id="ind" style="--i:${Math.max(i,0)};${i<0?'opacity:0':''}"></span>
 ${NAV.map((n,k)=>`<a href="${n[1]}" class="${k===i?'on':''}" data-i="${k}" ${k===i?'aria-current="page"':''}><span class="ms ${k===i?'fill':''}">${n[2]}</span><span class="lbl">${n[3]}</span>${n[0]==='cart'?'<span class="badge cartCount"></span>':''}</a>`).join('')}
</nav>
<div class="toast" id="toast" role="status" aria-live="polite"></div>`);
 const m=document.querySelector('main');if(m)m.id='main';
 if(page!=='home')document.body.classList.add('sub');else document.body.classList.add('home');
}
/* ---- popups: scroll lock, Escape, outside click, focus return ---- */
function popup(panel,btn,onOpen){
 let last=null;
 const open=()=>{last=document.activeElement;panel.hidden=false;requestAnimationFrame(()=>panel.classList.add('open'));btn.setAttribute('aria-expanded','true');document.body.classList.add('locked');onOpen&&onOpen()};
 const close=()=>{if(panel.hidden)return;panel.classList.remove('open');btn.setAttribute('aria-expanded','false');document.body.classList.remove('locked');setTimeout(()=>{panel.hidden=true},200);(last||btn).focus()};
 btn.addEventListener('click',e=>{e.stopPropagation();panel.hidden?open():close()});
 document.addEventListener('keydown',e=>{if(e.key==='Escape'&&!panel.hidden)close()});
 document.addEventListener('click',e=>{if(!panel.hidden&&!panel.contains(e.target)&&!btn.contains(e.target))close()});
 return {open,close};
}
/* ---- behaviours ---- */
function toast(t,html){const e=document.getElementById('toast');if(html)e.innerHTML=t;else e.textContent=t;e.classList.add('show');clearTimeout(e._t);e._t=setTimeout(()=>e.classList.remove('show'),2200)}
function flyToCart(img){
 const cand=[document.querySelector('.navpill a[data-i="3"]'),document.querySelector('.tb-end a[href="cart.html"]')],target=cand.find(el=>el&&el.offsetParent!==null&&getComputedStyle(el).display!=='none');
 if(!img||!target||getComputedStyle(target).display==='none'){Cart.badge(true);return}
 const r=img.getBoundingClientRect(),t=target.getBoundingClientRect(),f=img.cloneNode();
 f.className='fly';f.style.left=r.left+r.width/2-28+'px';f.style.top=r.top+r.height/2-28+'px';document.body.appendChild(f);
 requestAnimationFrame(()=>{f.style.left=t.left+t.width/2-14+'px';f.style.top=t.top+4+'px';f.style.width=f.style.height='28px';f.style.opacity='.4'});
 setTimeout(()=>{f.remove();Cart.badge(true)},760);
}
function observeReveal(root=document){const io=new IntersectionObserver(es=>es.forEach((en,k)=>{if(en.isIntersecting){setTimeout(()=>en.target.classList.add('in'),(k%4)*50);io.unobserve(en.target)}}),{threshold:.1,rootMargin:'0px 0px -30px 0px'});root.querySelectorAll('.rv:not(.in)').forEach(el=>io.observe(el))}
function skeleton(n){return Array.from({length:n},()=>'<div class="card sk" aria-hidden="true"><div class="ph"></div><div class="info"><i></i><i></i><i></i></div></div>').join('')}

document.addEventListener('DOMContentLoaded',()=>{
 shell();Cart.badge();
 popup(document.getElementById('searchPanel'),document.getElementById('searchBtn'),()=>setTimeout(()=>document.getElementById('spInput').focus(),50));
 document.getElementById('spClose').addEventListener('click',()=>document.getElementById('searchBtn').click());
 popup(document.getElementById('fabMenu'),document.getElementById('fabBtn'));
 (()=>{const f=document.getElementById('fab'),b=document.getElementById('fabBtn');if(!f)return;let tm;
  addEventListener('scroll',()=>{if(b.getAttribute('aria-expanded')==='true'){f.classList.add('menu-open');return}f.classList.remove('menu-open');f.classList.add('is-scrolling');clearTimeout(tm);tm=setTimeout(()=>f.classList.remove('is-scrolling'),700)},{passive:true});})();
 // add-to-cart buttons on cards
 document.addEventListener('click',e=>{const b=e.target.closest('.add[data-id]');if(!b)return;e.preventDefault();
  Cart.add(b.dataset.id,1);flyToCart(b.closest('.card')?.querySelector('img'));
  b.classList.add('done');b.innerHTML='<span class="ms">check</span>';if(navigator.vibrate)navigator.vibrate(12);
  setTimeout(()=>{b.classList.remove('done');b.innerHTML='<span class="ms">add_shopping_cart</span>'},1400)});
 // nav indicator morph before leaving
 const nav=document.getElementById('nav'),ind=document.getElementById('ind');
 nav.querySelectorAll('a').forEach(a=>a.addEventListener('click',ev=>{if(a.classList.contains('on')){ev.preventDefault();scrollTo({top:0,behavior:'smooth'});return}
  ev.preventDefault();nav.querySelectorAll('a').forEach(x=>x.classList.remove('on'));a.classList.add('on');ind.style.opacity=1;ind.style.setProperty('--i',a.dataset.i);setTimeout(()=>location.href=a.href,300)}));
 // scroll behaviour
 const tb=document.getElementById('topbar');let ly=0;
 const onS=()=>{const y=scrollY;tb.classList.toggle('scrolled',y>40||document.body.classList.contains('sub'));const down=y>ly&&y>200;tb.classList.toggle('hide',down&&!document.querySelector('.toolbar'));nav.classList.toggle('mini',down);ly=y};
 addEventListener('scroll',onS,{passive:true});onS();
 // page script
 if(window.PAGE)window.PAGE();
 observeReveal();
});
