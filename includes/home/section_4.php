<?php
require_once dirname(__DIR__, 2).'/admin/config.php';
$pfRunX95Rows = $abhPdo->query("SELECT p.id,p.name,p.sale_price,p.original_price,p.discount_visibility,(SELECT i.path FROM products_images i WHERE i.product_id=p.id AND i.slot=0 LIMIT 1) AS image FROM products p WHERE p.status='Active' ORDER BY RAND() LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
$pfRunX95E = static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
?>
<style>
.pfRunX95{position:relative;background:#0d0d0d;color:#eee;font-family:Poppins,Arial,sans-serif;--pfRunX95-top:0px;--pfRunX95-height:calc(100svh - var(--pfRunX95-top));}
.pfRunX95 *{box-sizing:border-box}.pfRunX95-sticky{position:sticky;top:var(--pfRunX95-top);height:var(--pfRunX95-height);overflow:hidden;isolation:isolate;background:linear-gradient(90deg,#151515 0 87.5%,#0c0c0c 87.5%);}
.pfRunX95-heading{position:absolute;left:4.7%;top:4.8%;width:36%;z-index:200;pointer-events:none}.pfRunX95-heading h2{font-size:clamp(16px,2.15vw,32px);font-weight:500;letter-spacing:.18em;line-height:1.3;margin:0 0 16px;color:#eee;text-transform:uppercase}.pfRunX95-heading p{font-size:clamp(10px,1.05vw,14px);line-height:1.8;color:#aaa;margin:0;max-width:340px}
.pfRunX95-stage{position:absolute;inset:0 34% 0 0;overflow:hidden;background:radial-gradient(ellipse at 72% 85%,#ffffff09,transparent 55%)}.pfRunX95-figure{position:absolute;left:0;top:0;margin:0;transform-origin:50% 88%;will-change:transform,opacity,filter;pointer-events:none;display:flex;align-items:flex-end;justify-content:center;padding:8% 0 8%}.pfRunX95-figure img{width:100%;height:100%;object-fit:contain;object-position:center bottom;filter:drop-shadow(0 15px 8px #0009)}.pfRunX95-figure:after{content:'';position:absolute;bottom:7%;left:12%;width:76%;height:3%;background:#aaa2;filter:blur(7px);border-radius:50%;z-index:-1}
.pfRunX95-rail{position:absolute;top:0;bottom:0;left:66%;width:21.5%;z-index:210;overflow:hidden;display:flex;flex-direction:column;gap:8px}.pfRunX95-card{position:relative;background:#111;flex:1;min-height:0;padding:16px;display:flex;flex-direction:column;justify-content:flex-end}.pfRunX95-card img{width:100%;height:0;flex:1;min-height:0;object-fit:contain;margin:4px 0 12px}.pfRunX95-card h3{font-size:clamp(10px,1.1vw,15px);line-height:1.35;letter-spacing:.13em;text-transform:uppercase;margin:0 20px 5px 0;color:#eee}.pfRunX95-price{font-size:12px;color:#aaa}.pfRunX95-heart{position:absolute;top:8px;left:16px;color:#eee;font-size:20px}.pfRunX95-plus{position:absolute;right:16px;bottom:12px;color:#aaa;font-size:20px}.pfRunX95-bottom{position:absolute;left:4.7%;bottom:3.5%;z-index:220;display:flex;flex-direction:column;align-items:flex-start;gap:8px}.pfRunX95-number{font-size:clamp(20px,2.8vw,40px);letter-spacing:.18em;font-weight:500}.pfRunX95-btn{border:0;border-bottom:1px solid #aaa;background:none;color:#eee;padding:0 0 3px;font-size:11px;letter-spacing:.13em;font-weight:600;cursor:pointer}.pfRunX95-btn:disabled{opacity:.4}.pfRunX95-prev{display:none}.pfRunX95-track{display:none}.pfRunX95-empty{padding:60px;text-align:center}
@media(max-width:767px){.pfRunX95-sticky{background:#151515}.pfRunX95-heading{width:85%;top:4%;left:5%}.pfRunX95-stage{inset:15% 0 29% 0}.pfRunX95-rail{left:5%;right:5%;width:auto;top:72%;bottom:8%;flex-direction:row}.pfRunX95-card{padding:8px}.pfRunX95-card img{margin:0 0 4px}.pfRunX95-heart{top:2px;left:8px;font-size:15px}.pfRunX95-plus{right:8px;bottom:6px}.pfRunX95-bottom{bottom:1%;flex-direction:row;align-items:center;gap:15px}.pfRunX95-heading p{max-width:290px}}
@media(prefers-reduced-motion:reduce){.pfRunX95-figure{will-change:auto}}

/* Refined full-width runway; overrides scoped to this section. */
.pfRunX95-sticky{background:radial-gradient(ellipse at 48% 72%,#272334 0%,#17171d 38%,#101014 75%);}
.pfRunX95-stage{inset:0 28% 0 0;background:radial-gradient(ellipse at 72% 85%,#a59cda12,transparent 58%)}
.pfRunX95-heading{width:54%;top:5%}.pfRunX95-heading h2{font-weight:400;letter-spacing:.13em;font-size:clamp(17px,2vw,30px)}
.pfRunX95-heading p{color:#b7b5c0;font-weight:400}.pfRunX95-figure{padding:13% 0 9%}
.pfRunX95-rail{left:auto;right:0;width:28%;top:0;bottom:0;display:block;background:#101014;border-left:1px solid #ffffff12;padding:0 12px;}
.pfRunX95-list{display:flex;flex-direction:column;gap:8px;will-change:transform;}
.pfRunX95-card{flex:none;height:calc(var(--pfRunX95-height) / 2 - 4px);padding:14px 20px;background:linear-gradient(145deg,#1d1c24,#131318);border-bottom:1px solid #ffffff0c;overflow:hidden;}
.pfRunX95-card img{margin:0 0 10px;filter:drop-shadow(0 8px 14px #0006)}
.pfRunX95-card h3{font-size:clamp(11px,1vw,15px);font-weight:400;letter-spacing:.035em;text-transform:none;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;margin:0 0 6px;}
.pfRunX95-price{color:#c7bde5;font-size:13px;font-weight:400}.pfRunX95-index{position:absolute;top:12px;left:16px;color:#a7a0b9;font-size:10px;letter-spacing:.12em}
.pfRunX95-number{font-weight:400;font-size:clamp(16px,2vw,28px);letter-spacing:.12em}.pfRunX95-prev{display:inline-block}.pfRunX95-bottom{gap:6px}.pfRunX95-btn{font-weight:400;letter-spacing:.09em}
@media(max-width:1024px){.pfRunX95-stage{right:32%}.pfRunX95-rail{width:32%;padding:0 6px}.pfRunX95-card{padding:12px}.pfRunX95-heading{width:62%}}
@media(max-width:767px){.pfRunX95-heading{width:90%;top:3%;left:5%}.pfRunX95-heading h2{margin-bottom:5px}.pfRunX95-heading p{font-size:11px;line-height:1.45}.pfRunX95-stage{inset:17% 0 37% 0}.pfRunX95-figure{padding:0 0 6%}.pfRunX95-rail{left:0;right:0;width:100%;top:64%;bottom:9%;padding:0 12px;border-left:0;border-top:1px solid #ffffff12}.pfRunX95-card{height:calc(var(--pfRunX95-height) * .27);display:grid;grid-template-columns:38% 1fr;grid-template-rows:1fr auto;column-gap:12px;align-items:center;padding:8px 14px}.pfRunX95-card img{grid-row:1/3;width:100%;height:100%;min-height:0;margin:0}.pfRunX95-card h3{align-self:end;font-size:12px}.pfRunX95-price{align-self:start}.pfRunX95-index{top:5px;left:8px}.pfRunX95-bottom{bottom:2%;left:5%;flex-direction:row;align-items:center;gap:12px}.pfRunX95-number{font-size:14px}}

.pfRunX95 .pfRunX95-figure{padding:2% 0 3%;transform-origin:50% 88%}
@media(max-width:767px){.pfRunX95 .pfRunX95-figure{padding:0 0 3%}}
</style>
<section class="pfRunX95" aria-label="Fragrance runway">
<?php if($pfRunX95Rows): ?>
<div class="pfRunX95-sticky">
<header class="pfRunX95-heading"><h2>Fragrance Collection</h2><p>Discover our signature fragrances. Each scent is crafted to leave a lasting impression.</p></header>
<div class="pfRunX95-stage" aria-hidden="true">
<?php foreach($pfRunX95Rows as $pfRunX95P):
$pfRunX95Path=(string)($pfRunX95P['image']??'');
$pfRunX95Img=preg_match('~^assets/[a-zA-Z0-9_./-]+$~D',$pfRunX95Path)&&!str_contains($pfRunX95Path,'..')?'admin/'.$pfRunX95Path:'';
?>
<figure class="pfRunX95-figure" data-name="<?= $pfRunX95E($pfRunX95P['name']) ?>" data-price="<?= $pfRunX95E('₹'.number_format((float)(($pfRunX95P['discount_visibility']==='Show' && (float)$pfRunX95P['sale_price']>0)?$pfRunX95P['sale_price']:$pfRunX95P['original_price']),2)) ?>" data-image="<?= $pfRunX95E($pfRunX95Img) ?>"><?php if($pfRunX95Img): ?><img src="<?= $pfRunX95E($pfRunX95Img) ?>" alt="" decoding="async"><?php else: ?><span><?= $pfRunX95E($pfRunX95P['name']) ?></span><?php endif; ?></figure>
<?php endforeach; ?>
</div>
<aside class="pfRunX95-rail" aria-label="Collection products"><div class="pfRunX95-list"></div></aside>
<div class="pfRunX95-bottom"><span class="pfRunX95-number">01</span><div class="pfRunX95-track" aria-hidden="true"><span class="pfRunX95-fill"></span></div><button class="pfRunX95-btn pfRunX95-prev" type="button" aria-label="Previous fragrance">&#8249;</button><button class="pfRunX95-btn pfRunX95-next" type="button" aria-label="Next fragrance">EXPLORE NEXT</button></div>
</div>
<?php else: ?><p class="pfRunX95-empty">New fragrances coming soon.</p><?php endif; ?>
</section>
<script>
(()=>{'use strict';const root=document.currentScript.previousElementSibling;if(!root?.classList.contains('pfRunX95'))return;const sticky=root.querySelector('.pfRunX95-sticky');if(!sticky)return;
const stage=root.querySelector('.pfRunX95-stage'),figs=[...root.querySelectorAll('.pfRunX95-figure')],rail=root.querySelector('.pfRunX95-rail'),list=rail.querySelector('.pfRunX95-list'),num=root.querySelector('.pfRunX95-number'),next=root.querySelector('.pfRunX95-next'),prev=root.querySelector('.pfRunX95-prev'),reduce=matchMedia('(prefers-reduced-motion: reduce)');
const clamp=(x,a,b)=>Math.max(a,Math.min(b,x));let step=1,top=0,raf=0,active=0;
figs.forEach((f,i)=>{const card=document.createElement('article');card.className='pfRunX95-card';const im=document.createElement('img');im.alt='';if(f.dataset.image)im.src=f.dataset.image;const h=document.createElement('h3');h.textContent=f.dataset.name;h.title=f.dataset.name;const price=document.createElement('span');price.className='pfRunX95-price';price.textContent=f.dataset.price;const index=document.createElement('span');index.className='pfRunX95-index';index.textContent=String(i+1).padStart(2,'0');card.append(index,im,h,price);list.append(card);});
const slots=[{x:1.25,s:1.1,b:0,o:0},{x:.77,s:1,b:0,o:1},{x:.40,s:.61,b:3.5,o:.78},{x:.21,s:.40,b:5.5,o:.55},{x:.105,s:.26,b:7,o:.35},{x:.035,s:.16,b:9,o:.16},{x:0,s:.12,b:5,o:0}];
function draw(){raf=0;const p=clamp((top-root.getBoundingClientRect().top)/step,0,figs.length-1),v=reduce.matches?Math.round(p):p,w=stage.clientWidth,h=stage.clientHeight;figs.forEach((el,i)=>{const d=i-v;if(d<=-1||d>=5){el.style.opacity='0';return;}const k=d+1,j=Math.floor(k),t=k-j,a=slots[j],b=slots[j+1],mix=key=>a[key]+(b[key]-a[key])*t;const size=Math.min(w*.66,h*1.02);el.style.width=size+'px';el.style.height=h+'px';el.style.transform=`translate3d(${mix('x')*w-size/2}px,0,0) scale(${mix('s')})`;el.style.filter=`blur(${reduce.matches?0:mix('b')}px)`;el.style.opacity=mix('o');el.style.zIndex=100-Math.round(d*10);});const card=list.firstElementChild;const stride=card.offsetHeight+8;list.style.transform=`translate3d(0,${-Math.min(v*stride,Math.max(0,list.scrollHeight-rail.clientHeight))}px,0)`;active=Math.round(p);num.textContent='LOOK '+String(active+1).padStart(2,'0')+' / '+String(figs.length).padStart(2,'0');next.disabled=active===figs.length-1;prev.disabled=active===0;}
function queue(){if(!raf)raf=requestAnimationFrame(draw)}
function resize(){let bottom=0;for(const el of document.querySelectorAll('header,nav,body > div, [class*="header"], [id*="header"]')){if(root.contains(el)||el.contains(root))continue;const c=getComputedStyle(el),r=el.getBoundingClientRect();if((c.position==='fixed'||c.position==='sticky')&&r.top<=bottom+4&&r.bottom>bottom&&r.height<innerHeight*.4&&r.width>innerWidth*.65)bottom=r.bottom;}top=Math.max(0,Math.round(bottom));root.style.setProperty('--pfRunX95-top',top+'px');step=Math.max(180,sticky.clientHeight*.72);root.style.height=(sticky.clientHeight+step*(figs.length-1))+'px';queue();}
function go(n){window.scrollTo({top:window.scrollY+root.getBoundingClientRect().top-top+clamp(n,0,figs.length-1)*step,behavior:reduce.matches?'instant':'smooth'});}prev.addEventListener('click',()=>go(active-1));next.addEventListener('click',()=>go(active+1));window.addEventListener('scroll',queue,{passive:true});window.addEventListener('resize',resize,{passive:true});reduce.addEventListener?.('change',queue);resize();window.addEventListener('load',resize,{once:true});})();
</script>