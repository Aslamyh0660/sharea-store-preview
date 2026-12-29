/* Al-Sharea souvenir shop — shared shell, data and behaviour (design preview) */
window.SHAREA_OK=true;document.documentElement.classList.add('js');
/* Language: Arabic default; Persian loads its fonts only when chosen (saved in localStorage 'sharea-lang') */
function setLang(l,save){
 l=l==='fa'?'fa':'ar';document.documentElement.lang=l;
 let k=document.getElementById('faCss');
 if(l==='fa'&&!k){k=document.createElement('link');k.id='faCss';k.rel='stylesheet';k.href='fonts/fonts-fa.css';document.head.appendChild(k)}
 if(k)k.disabled=l!=='fa';
 document.querySelectorAll('#langMenu [data-l]').forEach(b=>{const on=b.dataset.l===l;b.classList.toggle('on',on);b.setAttribute('aria-checked',on)});
 if(save)try{localStorage.setItem('sharea-lang',l)}catch(e){}
}
try{if(localStorage.getItem('sharea-lang')==='fa')setLang('fa')}catch(e){}
/* any script error: never leave content invisible */
addEventListener('error',()=>document.querySelectorAll('.rv').forEach(e=>e.classList.add('in')));

const BOT='https://t.me/sharea_qombot';
const CHANNEL='https://t.me/sharea_org';
const PHONE='09112197022',TEL='tel:+989112197022';
const WHATSAPP='https://wa.me/989112197022';
const INSTAGRAM='https://instagram.com/sharea_org';
const ADDRESS='قم، بلوار أمين، زقاق ١٠، فرعي ٧، رقم ٦'; /* store address (confirmed by the client) */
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
 {id:'abaya-gold',sku:'SH-013',c:'clothing',n:'عباءة سوداء بتطريز ذهبي',m:'L · XL · XXL',p:2800000,img:'p_abaya',t:'جديد',best:1,
  short:'عباءة سوداء أنيقة بتطريز ذهبي ناعم على الأكمام.',
  desc:'عباءة سوداء أنيقة بتطريز ذهبي ناعم على الأكمام، قماش خفيف مريح.',
  attrs:{'المقاس':['L','XL','XXL'],'اللون':['أسود مع ذهبي','أسود مع فضي'],'بلد المنشأ':['إيران']}},
 {id:'termeh-scarf',sku:'SH-014',c:'clothing',n:'وشاح حرير بنقش ترمه',m:'٩٠×٩٠ سم',p:950000,img:'p_scarf',
  short:'وشاح حريري بنقوش الترمه الإيرانية بالكحلي والفيروزي والذهبي.',
  desc:'وشاح حريري بنقوش الترمه الإيرانية بالكحلي والفيروزي والذهبي.',
  attrs:{'المقاس':['٩٠×٩٠ سم'],'بلد المنشأ':['إيران']}},
];
/* WooCommerce variable products — SAMPLE DATA ONLY.
   options    = the product's attributes "used for variations" (row order + values). Any number of rows: 0, 1, 2, 3…
   variations = every combination with its own price (p), sku and stock (0 = out of stock); def = default.
   In WordPress both come automatically from the product's Attributes + Variations; the page code never looks at
   product, category or attribute names. Products without options are simple products (one price, no chip rows).
   Compact form here: [values in option order], price, stock, default? */
const OPT={
 'saffron-sargol':{o:[['الوزن / الحجم',['٢٫٣ غرام','٤٫٦ غرام','١٠ غرام']]],v:[[['٢٫٣ غرام'],760000,8],[['٤٫٦ غرام'],1450000,12,1],[['١٠ غرام'],3050000,0]]},
 'sohan-pistachio':{o:[['الوزن / الحجم',['٢٥٠ غرام','٥٠٠ غرام','١ كيلو']]],v:[[['٢٥٠ غرام'],350000,9],[['٥٠٠ غرام'],650000,14,1],[['١ كيلو'],1250000,6]]},
 'dates-mazafati':{o:[['الوزن / الحجم',['٥٠٠ غرام','١ كيلو']]],v:[[['٥٠٠ غرام'],230000,0],[['١ كيلو'],420000,11,1]]},
 'rosewater-qamsar':{o:[['الوزن / الحجم',['١ لتر','٢ لتر']]],v:[[['١ لتر'],180000,20,1],[['٢ لتر'],340000,7]]},
 'sharea-box':{o:[['الوزن / الحجم',['٤ أصناف','٦ أصناف']]],v:[[['٤ أصناف'],2350000,5,1],[['٦ أصناف'],3400000,3]]},
 'saffron-negin':{o:[['الوزن / الحجم',['٢٫٣ غرام','٤٫٦ غرام']]],v:[[['٢٫٣ غرام'],780000,10,1],[['٤٫٦ غرام'],1500000,4]]},
 'gaz-esfahan':{o:[['الوزن / الحجم',['٤٠٠ غرام','٨٠٠ غرام']]],v:[[['٤٠٠ غرام'],540000,12,1],[['٨٠٠ غرام'],1040000,5]]},
 'mina-plate':{o:[['الوزن / الحجم',['٢٠ سم','٣٠ سم']]],v:[[['٢٠ سم'],1250000,4,1],[['٣٠ سم'],2100000,2]]},
 'abaya-gold':{o:[['المقاس',['L','XL','XXL']],['اللون',['أسود مع ذهبي','أسود مع فضي']]],
  v:[[['L','أسود مع ذهبي'],2800000,5,1],[['L','أسود مع فضي'],2800000,3],[['XL','أسود مع ذهبي'],2800000,4],[['XL','أسود مع فضي'],2800000,2],[['XXL','أسود مع ذهبي'],2950000,2],[['XXL','أسود مع فضي'],2950000,0]]}};
PRODUCTS.forEach(x=>{const d=OPT[x.id];
 x.options=d?d.o.map(([name,values])=>({name,values})):[];
 x.variations=d?d.v.map((v,i)=>({attrs:Object.fromEntries(x.options.map((o,k)=>[o.name,v[0][k]])),p:v[1],sku:x.sku+'-'+(i+1),stock:v[2],def:!!v[3]}))
  :[{attrs:{},p:x.p,sku:x.sku,stock:10,def:true}];
 x.variations.forEach(v=>v.label=x.options.map(o=>v.attrs[o.name]).join(' · '));
 const dv=x.variations.find(v=>v.def&&v.stock>0)||x.variations.find(v=>v.stock>0)||x.variations[0];x.variations.forEach(v=>v.def=v===dv);x.p=dv.p});
/* Homepage slots: isNew -> «وصل حديثاً» ([recent_products]); feature -> «عرض خاص» ([featured_product]) */
['abaya-gold','tasbih-set','gaz-esfahan','attar-rose'].forEach(id=>{const x=PRODUCTS.find(p=>p.id===id);if(x)x.isNew=true});
/* Featured ★ (preview: 3 products so the slider can be tested; with 1 featured product the slider hides itself) */
['termeh-scarf','silk-rug-mina','saffron-negin'].forEach(id=>{const x=PRODUCTS.find(p=>p.id===id);if(x)x.feature=true});
/* Sample WooCommerce fields for the homepage slots (preview data only):
   sales = total_sales, date = post_date (published), oldPrice = regular_price when the product is on sale (p = sale_price) */
{const S={'saffron-sargol':48,'sohan-pistachio':41,'dates-mazafati':36,'rosewater-qamsar':30,'sharea-box':27,'tasbih-set':22,'saffron-negin':18,'gaz-esfahan':15,'attar-rose':11,'dates-box':9,'silk-rug-mina':6,'mina-plate':4,'abaya-gold':3,'termeh-scarf':2};
 const D=['abaya-gold','tasbih-set','gaz-esfahan','attar-rose','termeh-scarf','mina-plate','dates-box','saffron-negin','silk-rug-mina','sharea-box','rosewater-qamsar','dates-mazafati','sohan-pistachio','saffron-sargol'];
 const O={'rosewater-qamsar':225000,'mina-plate':1650000,'dates-box':760000};
 PRODUCTS.forEach(x=>{x.sales=S[x.id]||0;const di=D.indexOf(x.id);x.date=new Date(Date.UTC(2026,11,26-(di<0?20:di))).toISOString().slice(0,10);if(O[x.id]&&O[x.id]>x.p){x.oldPrice=O[x.id];const r=O[x.id]/x.p;x.variations.forEach(v=>v.reg=Math.round(v.p*r/1000)*1000)}})}
/* storage note only for food; gifts/clothing get a packing note */
PRODUCTS.forEach(x=>{if(x.c!=='food')x.desc=x.desc.replace('يُحفظ في مكان بارد وجاف بعيداً عن الضوء والرطوبة.','يُغلف بعناية ويُشحن في علبة هدية.')});
const defVar=x=>x.variations.find(v=>v.def)||x.variations[0];
/* generic variation helpers: a selection is {attribute name: value} */
const matchVar=(x,sel)=>x.variations.find(v=>x.options.every(o=>v.attrs[o.name]===sel[o.name]));
const varOf=(x,s)=>{if(s&&typeof s==='object')return matchVar(x,s)||defVar(x);if(typeof s==='string'){const m=x.variations.find(v=>v.label===s);if(m)return m}return defVar(x)};
const selLabel=(x,v)=>x.options.length?x.options.map(o=>o.name+': '+v.attrs[o.name]).join(' · '):x.m;
const inStock=v=>!!v&&v.stock>0;
/* the most a customer can hold of one variation: stock when known, never above 99 */
const maxQty=v=>Math.max(0,Math.min(99,v&&typeof v.stock==='number'?v.stock:99));
/* HTML escaping for every text that comes from product data (WooCommerce content must never break the markup) */
const esc=s=>String(s==null?'':s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
/* sale helpers: v.reg = regular price, v.p = sale price */
const wasOf=v=>v&&v.reg>v.p?v.reg:0;
const pctOf=v=>wasOf(v)?Math.round((1-v.p/v.reg)*100):0;
/* card / sort price = lowest in-stock variation (all variations when everything is out) */
const priceVar=x=>{const s=x.variations.filter(v=>v.stock>0),L=s.length?s:x.variations;return L.reduce((a,b)=>b.p<a.p?b:a)};
const minP=x=>priceVar(x).p;
const multiPrice=x=>{const s=x.variations.filter(v=>v.stock>0),L=s.length?s:x.variations;return new Set(L.map(v=>v.p)).size>1};
/* packaging text kept apart from the variation label (e.g. «علبة كريستال») */
const packOf=x=>{const vals=new Set(x.options.flatMap(o=>o.values));return String(x.m||'').split(' · ').filter(s=>s&&!vals.has(s)&&x.options.length).join(' · ')};
/* coupons (sample codes; WooCommerce coupons in the theme phase) */
const COUPONS={
 SHAREA10:{type:'percent',value:10,min:0,label:'خصم ١٠٪'},
 WELCOME50:{type:'fixed',value:50000,min:300000,label:'خصم ٥٠٬٠٠٠ تومان'}
};
const Coupon={
 code(){try{const c=localStorage.getItem('sharea-coupon');return c&&COUPONS[c]?c:''}catch(e){return''}},
 set(c){try{c?localStorage.setItem('sharea-coupon',c):localStorage.removeItem('sharea-coupon');return true}catch(e){return false}},
 disc(sub,c=Coupon.code()){const k=COUPONS[c];if(!k||sub<k.min)return 0;return Math.min(sub,k.type==='percent'?Math.round(sub*k.value/100):k.value)},
 /* drop the coupon when the cart falls under its minimum */
 check(sub){const c=Coupon.code();if(c&&sub<COUPONS[c].min){Coupon.set('');toast('أُزيل رمز الخصم '+c+' لأن المجموع أقل من الحد الأدنى');return false}return true}
};
/* coupon field inside a summary box (cart + checkout): apply, error, active chip with remove */
function couponUI(host,sub,redraw){if(!host)return;const c=Coupon.code();
 host.innerHTML=c?`<div class="cp-on"><span class="ms" aria-hidden="true">sell</span><span class="cp-t"><b dir="ltr" lang="en">${esc(c)}</b> · ${esc(COUPONS[c].label)}</span><button type="button" class="cp-x" aria-label="إزالة رمز الخصم ${esc(c)}">×</button></div>`
  :`<div class="cp-form"><label class="cp-l" for="cpIn">رمز الخصم</label><div class="cp-row"><input id="cpIn" dir="ltr" lang="en" autocomplete="off" autocapitalize="characters" spellcheck="false" placeholder="SHAREA10" aria-describedby="cpErr"><button type="button" class="btn btn-line btn-sm" id="cpGo">تطبيق</button></div><small class="err" id="cpErr" role="alert" hidden></small></div>`;
 if(c){host.querySelector('.cp-x').onclick=()=>{Coupon.set('');redraw();toast('أُزيل رمز الخصم')};return}
 const inp=host.querySelector('#cpIn'),er=host.querySelector('#cpErr');
 const show=t=>{er.textContent=t;er.hidden=false;inp.setAttribute('aria-invalid','true');inp.focus()};
 const go=()=>{const v=normDigits(inp.value).replace(/\s+/g,'').toUpperCase();
  if(!v)return show('أدخل رمز الخصم.');const k=COUPONS[v];if(!k)return show('رمز الخصم غير صحيح.');
  if(sub<k.min)return show('هذا الرمز يتطلب مشتريات بقيمة '+ar(k.min)+' تومان على الأقل.');
  if(!Coupon.set(v))return show('تعذّر حفظ الرمز (تحقق من إعدادات المتصفح).');redraw();toast('تم تطبيق '+k.label)};
 host.querySelector('#cpGo').onclick=go;inp.onkeydown=e=>{if(e.key==='Enter'){e.preventDefault();go()}};inp.oninput=()=>{er.hidden=true;inp.removeAttribute('aria-invalid')}}
const SHIP_FEE=90000; /* sample shipping fee for the preview */
const ar=n=>Number(n).toLocaleString('ar-EG');
const byId=id=>PRODUCTS.find(p=>p.id===id);
/* Persian/Arabic digits -> Latin, and a clean Iranian mobile value */
function normDigits(s){return String(s).replace(/[۰-۹]/g,d=>'۰۱۲۳۴۵۶۷۸۹'.indexOf(d)).replace(/[٠-٩]/g,d=>'٠١٢٣٤٥٦٧٨٩'.indexOf(d))}
function cleanPhone(s){let d=normDigits(s).replace(/\D/g,'');if(d.startsWith('0098'))d='0'+d.slice(4);else if(d.startsWith('98')&&d.length>=12)d='0'+d.slice(2);else if(d.startsWith('9')&&d.length===10)d='0'+d;return d.slice(0,11)}
function cleanPostal(s){return normDigits(s).replace(/\D/g,'').slice(0,10)}
/* search normalisation: Arabic/Persian letter variants, digits, diacritics, ZWNJ */
function norm(s){return normDigits(String(s||'')).toLowerCase().replace(/[٫,]/g,'.').replace(/[\u064B-\u065F\u0670\u0640]/g,'').replace(/[\u200c\u200d]/g,'').replace(/[يىی]/g,'ي').replace(/[كک]/g,'ك').replace(/[أإآٱ]/g,'ا').replace(/ة/g,'ه').replace(/\s+/g,' ').trim()
 .split(' ').map(w=>w.length>3&&w.startsWith('ال')?w.slice(2):w).join(' ')}
/* every word of the query must appear somewhere in the text */
const matchQ=(text,q)=>{const t=norm(text),Q=norm(q);return !Q||Q.split(' ').every(w=>t.includes(w))};
/* relevance: 100 title starts with the query, 75 all words in the title, 45 category/SKU/variation, 15 subtitle or description only, 0 no match */
function searchScore(p,q){const Q=norm(q);if(!Q||!matchQ(searchText(p),q))return 0;const W=Q.split(' '),t=norm(p.n);
 if(t.startsWith(Q))return 100;if(W.every(w=>t.includes(w)))return 75;
 const mid=norm([(CATS.find(c=>c.id===p.c)||{}).n,p.sku].concat(p.variations.flatMap(v=>[v.sku,v.label])).join(' '));
 if(W.some(w=>mid.includes(w)))return 45;return 15}
/* searchable text of a product: name, subtitle, descriptions, category, SKU and every variation value/SKU */
const searchText=p=>[p.n,p.m,p.short,p.sku,p.desc,(CATS.find(c=>c.id===p.c)||{}).n].concat(p.variations.flatMap(v=>[v.sku,v.label])).join(' ');
/* Arabic plural for product counts */
function countLabel(n){if(n===0)return 'لا توجد منتجات';if(n===1)return 'منتج واحد';if(n>=100&&n%100===0)return ar(n)+' منتج';if(n===2)return 'منتجان';const m=n%100;if(m>=3&&m<=10)return ar(n)+' منتجات';return ar(n)+' منتجاً'}

/* ---- cart (localStorage) ---- */
const Cart={
 get(){let c;try{c=JSON.parse(localStorage.getItem('sharea-cart'))}catch(e){c=null}
  if(!Array.isArray(c))return[];let dropped=0;
  const out=c.filter(x=>x&&byId(x.id)&&Number.isFinite(+x.q)&&+x.q>0).map(x=>{const p=byId(x.id);let v;
   /* a stored choice that no longer matches any variation is removed, never silently switched to the default */
   if(!p.options.length)v=p.variations[0];
   else if(x.a&&typeof x.a==='object'&&Object.keys(x.a).length)v=matchVar(p,x.a);
   else if(typeof x.o==='string'&&x.o)v=p.variations.find(w=>w.label===x.o||selLabel(p,w)===x.o);
   else v=defVar(p);
   if(!v){dropped++;return null}
   const mx=maxQty(v),q=Math.min(99,Math.max(1,Math.floor(+x.q)));
   return{k:[x.id].concat(p.options.map(o=>v.attrs[o.name])).join('|'),id:x.id,a:{...v.attrs},o:selLabel(p,v),q:mx>0?Math.min(mx,q):q,out:!inStock(v)}}).filter(Boolean);
  if(dropped){try{localStorage.setItem('sharea-cart',JSON.stringify(out.map(({out:_,...r})=>r)))}catch(e){}setTimeout(()=>{if(typeof toast==='function'&&document.getElementById('toast'))toast('أُزيل من السلة منتج لم يعد خياره متوفراً')},0)}
  return out},
 set(c){let ok=true;try{localStorage.setItem('sharea-cart',JSON.stringify(c))}catch(e){ok=false}Cart.badge();return ok},
 /* key = id + every selected value in option order, so two combinations never merge */
 add(id,q=1,sel){const p=byId(id);if(!p)return false;const v=varOf(p,sel);if(!inStock(v))return false;const mx=maxQty(v);
  const c=Cart.get().map(({out:_,...r})=>r),k=[id].concat(p.options.map(o=>v.attrs[o.name])).join('|'),f=c.find(x=>x.k===k),have=f?f.q:0,want=have+q,put=Math.min(mx,want);
  if(put<=have){toast('وصلت إلى الحد الأقصى المتوفر ('+ar(mx)+') في السلة');return false}
  f?f.q=put:c.push({k,id,a:{...v.attrs},o:selLabel(p,v),q:put});if(!Cart.set(c)){toast('السلة غير متاحة حالياً (تحقق من إعدادات المتصفح)');return false}
  if(put<want)setTimeout(()=>toast('أُضيف الحد الأقصى المتوفر فقط ('+ar(mx)+')'),2300);return true},
 price(x){const p=byId(x.id);return p?varOf(p,x.a||x.o).p:0},
 count(){return Cart.get().reduce((a,b)=>a+b.q,0)},
 total(){return Cart.get().reduce((a,b)=>a+Cart.price(b)*b.q,0)},
 badge(bump){document.querySelectorAll('.cartCount').forEach(e=>{const n=Cart.count();e.textContent=ar(n);e.style.display=n?'':'none';if(bump){e.classList.remove('bump');void e.offsetWidth;e.classList.add('bump')}})}
};

/* ---- product card ---- */
/* cards never add to the cart: every available product opens its page first (simple or variable); add to cart happens only on product.html */
const isAllOut=x=>!x.variations.some(v=>v.stock>0);
function card(x){const pv=priceVar(x),was=wasOf(pv),pc=pctOf(pv),id=encodeURIComponent(x.id);
 return `<article class="card${was?' sale':''} rv">
 <a href="product.html?id=${id}" class="ph" tabindex="-1" aria-hidden="true"><img src="${esc(x.img)}.webp" alt="" loading="lazy" width="800" height="800" sizes="(max-width:600px) 50vw, (max-width:899px) 33vw, 25vw">${was?`<span class="off" dir="ltr" aria-label="خصم ${ar(pc)}٪">-${ar(pc)}٪</span>`:x.t?`<span class="tag">${esc(x.t)}</span>`:''}</a>
 <div class="info"><a href="product.html?id=${id}"><h3>${esc(x.n)}</h3></a><span class="meta">${esc(x.m)}</span>
 <div class="row"><span class="price">${was?`<s class="was">${ar(was)}</s>`:''}<span class="${was?'now':'p-amt'}"><span class="amt">${multiPrice(x)?'<small class="from">من </small>':''}<span class="n">${ar(pv.p)}</span></span><small>تومان</small></span></span>
 ${isAllOut(x)?'<button type="button" class="add" disabled aria-disabled="true" aria-label="غير متوفر حالياً"><span class="ms" aria-hidden="true">block</span></button>'
   :`<a class="add is-opt" href="product.html?id=${id}" aria-label="عرض التفاصيل والطلب: ${esc(x.n)}" title="عرض التفاصيل والطلب"><span class="ms" aria-hidden="true">arrow_back</span></a>`}</div></div></article>`}

/* ---- shell ---- */
const NAV=[['home','index.html','home','الرئيسية'],['shop','shop.html','storefront','المتجر'],['services','services.html','support_agent','الخدمات'],['cart','cart.html','shopping_bag','السلة']];
/* desktop header: 4 first-level links only. the حسابي button in the header is a visual placeholder until WooCommerce /my-account/ */
const DESK=[['home','index.html','الرئيسية'],['shop','shop.html','المتجر'],['services','services.html','الخدمات'],['support','support.html','الدعم']];
const LEGAL=[['rules.html','القوانين والشروط'],['privacy.html','سياسة الخصوصية'],['shipping.html','سياسة الشحن'],['returns.html','الإلغاء والإرجاع'],['contact.html','اتصل بنا'],['guide.html','دليل الشراء']];
const SVG_IG='<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="4.2" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17.3" cy="6.7" r="1.2" fill="currentColor"/></svg>';
const SVG_TG='<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M21.5 4.2 2.9 11.4c-1 .4-1 1.6.1 1.9l4.6 1.4 1.8 5.5c.3.8 1.3 1 1.9.4l2.6-2.5 4.8 3.5c.7.5 1.7.1 1.9-.8l3-14.8c.2-1-.8-1.8-1.9-1.4Zm-3.6 3.6-8.4 7.6-.4 3.3-1.3-4.1 10-6.8Z" fill="currentColor"/></svg>';
const SVG_WA='<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M12 2.5a9.4 9.4 0 0 0-8.1 14.2L2.6 21.5l4.9-1.3A9.4 9.4 0 1 0 12 2.5Zm0 17.1c-1.5 0-2.9-.4-4.1-1.1l-.3-.2-2.9.8.8-2.8-.2-.3A7.7 7.7 0 1 1 12 19.6Zm4.3-5.8c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.5.1l-.7.9c-.1.2-.3.2-.5.1a6.3 6.3 0 0 1-3.1-2.7c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.7-1.7c-.2-.4-.4-.4-.5-.4h-.5c-.2 0-.4.1-.6.3-.2.2-.8.8-.8 2s.8 2.3 1 2.5c.1.2 1.6 2.5 4 3.5 1.5.6 2 .7 2.8.6.4-.1 1.4-.6 1.6-1.1.2-.6.2-1 .1-1.1l-.7-.5Z" fill="currentColor"/></svg>';
function goBack(){let same=false;try{same=!!document.referrer&&new URL(document.referrer).origin===location.origin}catch(e){}if(same&&history.length>1)history.back();else location.href='shop.html'}
function lockup(){return `<span class="lockup"><span class="av"><img src="logo.webp" alt="" width="38" height="38"></span><span class="names"><span class="lat">SHAREA</span><span class="ar">الشارع</span></span></span>`}
function shell(){
 const page0=document.body.dataset.page||'home',page=page0==='checkout'?'cart':page0;
 const i=NAV.findIndex(n=>n[0]===page);
 const here=location.pathname.split('/').pop()||'index.html';
 document.body.insertAdjacentHTML('afterbegin',`
<a class="skip" href="#main">تخطَّ إلى المحتوى</a>
<header class="topbar" id="topbar"><div class="wrap in">
 <div class="tb-start">
  <button type="button" class="icon-btn back-btn" aria-label="رجوع" onclick="goBack()"><span class="ms" aria-hidden="true">arrow_forward</span></button>
  <a href="index.html" aria-label="الشارع، الصفحة الرئيسية">${lockup()}</a>
 </div>
 <nav class="desk-links" aria-label="الروابط الرئيسية">
  ${DESK.map(d=>`<a href="${d[1]}" class="${d[0]===page?'active':''}" ${d[0]===page?'aria-current="page"':''}>${d[2]}</a>`).join('')}
 </nav>
 <div class="tb-end">
  <a class="icon-btn" id="searchBtn" href="shop.html?focus=1" aria-label="بحث"><span class="ms" aria-hidden="true">search</span></a>
  <div class="lang-dd">
   <button type="button" class="icon-btn" id="langBtn" aria-label="اللغة" aria-haspopup="menu" aria-expanded="false" aria-controls="langMenu"><span class="ms" aria-hidden="true">language</span></button>
   <div class="lang-menu" id="langMenu" role="menu" aria-label="اللغة" hidden>
    <button type="button" role="menuitemradio" aria-checked="true" lang="ar" data-l="ar"><span>العربية</span><span class="ms ck" aria-hidden="true">check</span></button>
    <button type="button" role="menuitemradio" aria-checked="false" lang="fa" data-l="fa"><span>فارسی</span><span class="ms ck" aria-hidden="true">check</span></button>
   </div>
  </div>
  <!-- WooCommerce slot: replace with /my-account/ link in WP theme conversion -->
  <button type="button" class="icon-btn" id="accountBtn" aria-label="حسابي (قريباً)" title="حسابي" data-woo-slot="my-account"><span class="ms" aria-hidden="true">person</span></button>
  <a class="icon-btn desk-only" href="cart.html" aria-label="السلة"><span class="ms" aria-hidden="true">shopping_bag</span><span class="badge cartCount"></span></a>
 </div>
</div></header>
`);
 document.body.insertAdjacentHTML('beforeend',`
<footer><div class="wrap">
 <div class="f-top">${lockup()}<span class="slog">كل احتياجاتك في مكان واحد</span></div>
 <nav class="f-links" aria-label="الصفحات القانونية">${LEGAL.map(l=>`<a href="${l[0]}" ${l[0]===here?'aria-current="page"':''}>${l[1]}</a>`).join('')}</nav>
 <div class="f-social">
  <a class="soc" href="${INSTAGRAM}" target="_blank" rel="noopener" aria-label="إنستغرام الشارع">${SVG_IG}</a>
  <a class="soc" href="${CHANNEL}" target="_blank" rel="noopener" aria-label="قناة الشارع على تلغرام">${SVG_TG}</a>
  <a class="soc" href="${WHATSAPP}" target="_blank" rel="noopener" aria-label="واتساب الشارع">${SVG_WA}</a>
 </div>
 <div class="f-contact">
  <a href="${TEL}"><span class="ms" aria-hidden="true">call</span><span dir="ltr" lang="en">${PHONE}</span></a>
  <span><span class="ms" aria-hidden="true">location_on</span>${ADDRESS}</span>
  <a href="${BOT}" target="_blank" rel="noopener"><span class="ms" aria-hidden="true">send</span><span dir="ltr">@Sharea_qombot</span></a>
 </div>
 <div class="f-bottom">
  <div class="badges"><span class="ph-box" aria-hidden="true"></span><span class="ph-box" aria-hidden="true"></span></div>
  <span class="copy">© الشارع ٢٠٢٦</span>
 </div>
</div></footer>
<div class="fab" id="fab">
 <div class="fab-menu" id="fabMenu" role="menu" aria-label="تواصل معنا" hidden>
  <a role="menuitem" href="support.html"><span class="ms" aria-hidden="true">support_agent</span>الدعم</a>
  <a role="menuitem" href="${BOT}" target="_blank" rel="noopener"><span class="ms" aria-hidden="true">smart_toy</span>بوت تلغرام</a>
  <a role="menuitem" href="${WHATSAPP}" target="_blank" rel="noopener">${SVG_WA}واتساب</a>
  <a role="menuitem" href="${TEL}"><span class="ms" aria-hidden="true">call</span>اتصال</a>
 </div>
 <button type="button" class="fab-btn" id="fabBtn" aria-label="تواصل معنا" aria-expanded="false" aria-controls="fabMenu"><span class="ms fill ic-open" aria-hidden="true">chat</span><span class="ms ic-close" aria-hidden="true">close</span></button>
</div>
<nav class="navpill" id="nav" aria-label="التنقل"><span class="ind" id="ind" style="--i:${Math.max(i,0)};${i<0?'opacity:0':''}"></span>
 ${NAV.map((n,k)=>`<a href="${n[1]}" class="${k===i?'on':''}" data-i="${k}" ${k===i?'aria-current="page"':''}><span class="ms ${k===i?'fill':''}" aria-hidden="true">${n[2]}</span><span class="lbl">${n[3]}</span>${n[0]==='cart'?'<span class="badge cartCount"></span>':''}</a>`).join('')}
</nav>
<div class="toast" id="toast" role="status" aria-live="polite"></div>`);
 const m=document.querySelector('main');if(m)m.id='main';
 /* v20: <base> on 404 makes #main point to the home page; move focus in place instead */
 const sk=document.querySelector('.skip');
 if(sk)sk.addEventListener('click',e=>{const m=document.getElementById('main');if(m){e.preventDefault();if(!m.hasAttribute('tabindex'))m.tabIndex=-1;m.focus();m.scrollIntoView({behavior:'auto'})}});
 if(page!=='home')document.body.classList.add('sub');else document.body.classList.add('home');
}
/* ---- popups: scroll lock, Escape, outside click, focus return ---- */
function lockScroll(on){const b=document.body;
 if(on){if(b.classList.contains('locked'))return;b.dataset.sy=scrollY;b.classList.add('locked');b.style.top=-scrollY+'px'}
 else{if(!b.classList.contains('locked'))return;const y=+b.dataset.sy||0;b.classList.remove('locked');b.style.top='';scrollTo({top:y,behavior:'instant'})}}
function popup(panel,btn,onOpen,trap,noLock){
 let last=null,tm=0;
 const setInert=v=>{if(!trap)return;[...document.body.children].forEach(el=>{if(el!==panel&&el.tagName!=='SCRIPT'){if(v)el.setAttribute('inert','');else el.removeAttribute('inert')}})};
 const open=()=>{clearTimeout(tm);last=document.activeElement;panel.hidden=false;requestAnimationFrame(()=>panel.classList.add('open'));btn.setAttribute('aria-expanded','true');if(!noLock)lockScroll(true);setInert(true);onOpen&&onOpen()};
 const close=()=>{if(panel.hidden)return;panel.classList.remove('open');btn.setAttribute('aria-expanded','false');setInert(false);if(!noLock)lockScroll(false);clearTimeout(tm);tm=setTimeout(()=>{panel.hidden=true},260);(last||btn).focus()};
 btn.addEventListener('click',e=>{e.stopPropagation();panel.hidden||!panel.classList.contains('open')?open():close()});
 document.addEventListener('keydown',e=>{if(e.key==='Escape'&&!panel.hidden)close()});
 document.addEventListener('click',e=>{if(!panel.hidden&&!panel.contains(e.target)&&!btn.contains(e.target))close()});
 return {open,close};
}
/* ---- behaviours ---- */
/* ---- motion helpers (v12): one wavy loader everywhere, number pop ---- */
function wavyLoader(){return '<svg class="wavy" viewBox="0 0 40 40" aria-hidden="true" focusable="false"><path d="M34.50,20.00 L35.53,21.02 L35.86,22.09 L35.26,23.04 L34.01,23.75 L32.73,24.32 L32.01,24.97 L32.05,25.94 L32.56,27.25 L32.94,28.65 L32.69,29.74 L31.70,30.26 L30.25,30.25 L28.86,30.10 L27.91,30.31 L27.47,31.17 L27.25,32.56 L26.88,33.96 L26.12,34.78 L25.00,34.73 L23.75,34.01 L22.62,33.18 L21.70,32.89 L20.88,33.41 L20.00,34.50 L18.98,35.53 L17.91,35.86 L16.96,35.26 L16.25,34.01 L15.68,32.73 L15.03,32.01 L14.06,32.05 L12.75,32.56 L11.35,32.94 L10.26,32.69 L9.74,31.70 L9.75,30.25 L9.90,28.86 L9.69,27.91 L8.83,27.47 L7.44,27.25 L6.04,26.88 L5.22,26.12 L5.27,25.00 L5.99,23.75 L6.82,22.62 L7.11,21.70 L6.59,20.88 L5.50,20.00 L4.47,18.98 L4.14,17.91 L4.74,16.96 L5.99,16.25 L7.27,15.68 L7.99,15.03 L7.95,14.06 L7.44,12.75 L7.06,11.35 L7.31,10.26 L8.30,9.74 L9.75,9.75 L11.14,9.90 L12.09,9.69 L12.53,8.83 L12.75,7.44 L13.12,6.04 L13.88,5.22 L15.00,5.27 L16.25,5.99 L17.38,6.82 L18.30,7.11 L19.12,6.59 L20.00,5.50 L21.02,4.47 L22.09,4.14 L23.04,4.74 L23.75,5.99 L24.32,7.27 L24.97,7.99 L25.94,7.95 L27.25,7.44 L28.65,7.06 L29.74,7.31 L30.26,8.30 L30.25,9.75 L30.10,11.14 L30.31,12.09 L31.17,12.53 L32.56,12.75 L33.96,13.12 L34.78,13.88 L34.73,15.00 L34.01,16.25 L33.18,17.38 L32.89,18.30 L33.41,19.12 L34.50,20.00Z"/></svg>'}
function popEl(el){if(!el)return;el.classList.remove('pop');void el.offsetWidth;el.classList.add('pop')}
/* accordions: smooth height + fade (services rows, FAQ, product info) */
function accordions(){const rm=()=>matchMedia('(prefers-reduced-motion: reduce)').matches;
 const T=v=>parseFloat(getComputedStyle(document.documentElement).getPropertyValue(v))||260,STD='cubic-bezier(.2,0,0,1)';
 const tog=(d,open)=>{if(d._a){d._a.cancel();d._a=null}const s=d.querySelector('summary'),body=[...d.children].filter(c=>c!==s),h0=d.offsetHeight,o={duration:T('--t-med'),easing:STD};
  d.style.overflow='hidden';
  if(open){if(d.classList.contains('svc-row'))document.querySelectorAll('details.svc-row[open]').forEach(x=>{if(x!==d&&!x.classList.contains('closing'))tog(x,false)});
   d.classList.remove('closing');d.open=true;const h1=d.offsetHeight;d._a=d.animate({height:[h0+'px',h1+'px']},o);body.forEach(c=>c.animate([{opacity:0},{opacity:1}],o));
   d._a.onfinish=()=>{d.style.overflow='';d._a=null}}
  else{d.classList.add('closing');const h1=s.offsetHeight+(d.offsetHeight-d.clientHeight);d._a=d.animate({height:[h0+'px',h1+'px']},o);body.forEach(c=>c.animate([{opacity:1},{opacity:0}],o));
   d._a.onfinish=()=>{d.open=false;d.classList.remove('closing');d.style.overflow='';d._a=null}}};
 document.querySelectorAll('details.svc-row, .acc details').forEach(d=>d.querySelector('summary').addEventListener('click',e=>{if(rm())return;e.preventDefault();tog(d,!(d.open&&!d.classList.contains('closing')))}))}
function toast(t,html){const e=document.getElementById('toast');if(html)e.innerHTML=t;else e.textContent=t;e.classList.add('show');clearTimeout(e._t);e._t=setTimeout(()=>e.classList.remove('show'),2200)}
function flyToCart(img){
 const cand=[document.querySelector('.navpill a[href="cart.html"]'),document.querySelector('.tb-end a[href="cart.html"]')],target=cand.find(el=>el&&el.offsetParent!==null&&getComputedStyle(el).display!=='none');
 if(!img||!target||getComputedStyle(target).display==='none'){Cart.badge(true);return}
 const r=img.getBoundingClientRect(),t=target.getBoundingClientRect(),f=img.cloneNode();
 f.className='fly';f.style.left=r.left+r.width/2-28+'px';f.style.top=r.top+r.height/2-28+'px';document.body.appendChild(f);
 requestAnimationFrame(()=>{f.style.left=t.left+t.width/2-14+'px';f.style.top=t.top+4+'px';f.style.width=f.style.height='28px';f.style.opacity='.4'});
 setTimeout(()=>{f.remove();Cart.badge(true)},440);
}
/* scroll reveal: 24px + scale, soft stagger (55ms per item in the same batch, max 220ms) */
function observeReveal(root=document){if(root._io)root._io.disconnect();const io=root._io=new IntersectionObserver(es=>{let n=0;es.forEach(en=>{if(en.isIntersecting){const d=Math.min(n++*55,220);setTimeout(()=>en.target.classList.add('in'),d);io.unobserve(en.target)}})},{threshold:.08,rootMargin:'0px 0px -30px 0px'});root.querySelectorAll('.rv:not(.in)').forEach(el=>io.observe(el))}
/* M3 ripple: one light handler for every pressable control, spreading from the exact touch point */
document.addEventListener('pointerdown',e=>{const el=e.target.closest('.btn,.chip,.add,.fab-btn,.search-go,.f-btn,.stepper button,.icon-btn,.soc,.rm,.svc-tile,.channel,.navpill a,.desk-links a,.fab-menu a,.lang-menu [data-l]');
 if(!el||el.disabled||el.classList.contains('out')||matchMedia('(prefers-reduced-motion: reduce)').matches)return;
 if(getComputedStyle(el).position==='static')el.style.position='relative';
 let h=el.querySelector(':scope>.rpl-host');if(!h){h=document.createElement('span');h.className='rpl-host';h.setAttribute('aria-hidden','true');el.append(h)}
 const r=el.getBoundingClientRect(),d=Math.max(r.width,r.height),s=document.createElement('span');s.className='rpl';
 s.style.width=s.style.height=d+'px';s.style.left=(e.clientX-r.left-d/2)+'px';s.style.top=(e.clientY-r.top-d/2)+'px';h.appendChild(s);
 s.addEventListener('animationend',()=>s.remove())},{passive:true});
function skeleton(n){return Array.from({length:n},()=>'<div class="card sk" aria-hidden="true"><div class="ph"></div><div class="info"><i></i><i></i><i></i></div></div>').join('')}

document.addEventListener('DOMContentLoaded',()=>{
 shell();Cart.badge();
 document.getElementById('searchBtn').addEventListener('click',e=>{const q=document.getElementById('q');if(document.body.dataset.page==='shop'&&q){e.preventDefault();q.scrollIntoView({block:'center',behavior:'smooth'});q.focus({preventScroll:true})}});
 // language switch
 const lm=popup(document.getElementById('langMenu'),document.getElementById('langBtn'),null,false,true);
 document.querySelectorAll('#langMenu [data-l]').forEach(b=>b.addEventListener('click',e=>{e.stopPropagation();setLang(b.dataset.l,true);lm.close()}));
 setLang(document.documentElement.lang,false);
 popup(document.getElementById('fabMenu'),document.getElementById('fabBtn'),null,false,true);
 (()=>{const f=document.getElementById('fab'),b=document.getElementById('fabBtn');if(!f)return;let ly=Math.max(0,scrollY);
  /* scroll down → hide; any slight scroll up or near the top → show at once (no wait); menu open → always visible */
  addEventListener('scroll',()=>{const y=Math.max(0,scrollY),dy=y-ly;
   if(b.getAttribute('aria-expanded')==='true'){f.classList.add('menu-open');f.classList.remove('is-scrolling');ly=y;return}
   f.classList.remove('menu-open');
   if(y<=80||dy<-6){f.classList.remove('is-scrolling');ly=y}
   else if(dy>8&&y>80){f.classList.add('is-scrolling');ly=y}
  },{passive:true});
  new MutationObserver(()=>{const o=b.getAttribute('aria-expanded')==='true';f.classList.toggle('menu-open',o);if(o)f.classList.remove('is-scrolling')}).observe(b,{attributes:true,attributeFilter:['aria-expanded']});})();
 // nav indicator morph before leaving
 const nav=document.getElementById('nav'),ind=document.getElementById('ind');
 const curI=[...nav.querySelectorAll('a[data-i]')].findIndex(a=>a.classList.contains('on'));
 {let from=null;try{from=sessionStorage.getItem('sharea-nav-from');sessionStorage.removeItem('sharea-nav-from')}catch(e){}
  const fi=from===null?-1:parseInt(from,10);
  if(fi>=0&&fi<=3&&curI>=0&&fi!==curI&&!matchMedia('(prefers-reduced-motion: reduce)').matches){ind.style.transition='none';ind.style.setProperty('--i',fi);void ind.offsetWidth;
   requestAnimationFrame(()=>{ind.style.transition='';ind.style.setProperty('--i',curI)})}}
 nav.querySelectorAll('a').forEach(a=>a.addEventListener('click',ev=>{if(a.classList.contains('on')){ev.preventDefault();scrollTo({top:0,behavior:'smooth'});return}
  if(curI>=0)try{sessionStorage.setItem('sharea-nav-from',String(curI))}catch(e){}
  nav.querySelectorAll('a').forEach(x=>x.classList.remove('on'));a.classList.add('on');ind.style.opacity=1;ind.style.setProperty('--i',a.dataset.i)}));
 // scroll behaviour
 const tb=document.getElementById('topbar');let ly=0;
 const onS=()=>{const y=scrollY;tb.classList.toggle('scrolled',y>40||document.body.classList.contains('sub'));const down=y>ly&&y>200;tb.classList.toggle('hide',down&&!document.querySelector('.toolbar'));nav.classList.toggle('mini',down);ly=y};
 addEventListener('scroll',onS,{passive:true});onS();
 document.getElementById('accountBtn').addEventListener('click',()=>toast('قريباً عند إطلاق المتجر'));
 /* other tabs and back/forward cache: refresh the badge and redraw cart/checkout from storage */
 const resync=()=>{Cart.badge();if(typeof window.REDRAW==='function')window.REDRAW()};
 addEventListener('storage',e=>{if(!e.key||e.key==='sharea-cart'||e.key==='sharea-coupon')resync()});
 addEventListener('pageshow',e=>{if(e.persisted)resync()});
 // page script
 try{if(window.PAGE)window.PAGE()}finally{observeReveal();accordions()}
});
