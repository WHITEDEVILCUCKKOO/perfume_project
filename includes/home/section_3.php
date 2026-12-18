<?php
require_once dirname(__DIR__, 2) . '/admin/config.php';
$pfGalX94Rows = $abhPdo->query("SELECT p.id,p.name,p.slug,p.sale_price,p.original_price,p.discount_visibility,p.stock,(SELECT i.path FROM products_images i WHERE i.product_id=p.id AND i.slot=0 LIMIT 1) AS image FROM products p WHERE p.status='Active' ORDER BY RAND() LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);
$pfGalX94E = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<style>
.pfGalX94 {position:relative;isolation:isolate;overflow:hidden;width:100%;padding:80px 20px;background:radial-gradient(ellipse at 50% 70%,#e8e5fa,transparent 65%),#faf9fc;color:#222234;font-family:Poppins,sans-serif;text-align:center;box-sizing:border-box}
.pfGalX94 *{box-sizing:border-box}
.pfGalX94-kicker{font-size:11px;letter-spacing:4px;color:#65569c;text-transform:uppercase}
.pfGalX94-title{font-size:clamp(30px,4vw,58px);line-height:1.15;font-weight:600;margin:15px auto;max-width:850px;letter-spacing:-.035em;color:#222234}
.pfGalX94-desc{font-size:14px;color:#666579;margin:0 auto;max-width:550px}
.pfGalX94-stage{position:relative;margin:48px auto 0;max-width:1100px;height:clamp(310px,36vw,420px);perspective:1400px;transform-style:preserve-3d;touch-action:pan-y}
.pfGalX94-card{position:absolute;top:0;left:50%;width:min(280px,58vw);height:100%;margin-left:calc(min(280px,58vw) / -2);will-change:transform;transform-style:preserve-3d}
.pfGalX94-select{position:relative;display:flex;flex-direction:column;align-items:stretch;width:100%;height:100%;padding:0;overflow:hidden;border:1px solid #ffffff55;border-radius:24px;background:radial-gradient(ellipse at 25% 15%,hsl(var(--pfGalX94-hue) 65% 76%),transparent 65%),radial-gradient(ellipse at 85% 90%,hsl(calc(var(--pfGalX94-hue) + 40) 60% 43%),transparent 65%),hsl(var(--pfGalX94-hue) 30% 20%);box-shadow:0 22px 45px #17142c35;color:white;text-align:left;cursor:pointer;font-family:inherit}
.pfGalX94-select:before{content:"";position:absolute;inset:0;background:repeating-linear-gradient(115deg,transparent 0 14px,#ffffff20 14px 15px);pointer-events:none}
.pfGalX94-visual{position:relative;flex:1;min-height:0;display:grid;place-items:center;padding:22px 24px 8px}
.pfGalX94-image{display:block;width:100%;height:100%;min-height:0;max-height:250px;object-fit:contain;filter:drop-shadow(0 16px 16px #0004)}
.pfGalX94-missing{font-size:13px;color:white}
.pfGalX94-info{position:relative;padding:28px 18px 20px;background:linear-gradient(transparent,#101020c9);min-height:110px}
.pfGalX94-name{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;font-size:15px;font-weight:600;line-height:1.4;color:white}
.pfGalX94-price{display:block;margin-top:8px;font-size:19px;font-weight:600;color:white}
.pfGalX94-old{font-size:11px;color:#eee;margin-left:8px;font-weight:400}
.pfGalX94-stock{display:block;font-size:11px;color:#eee;margin-top:5px}
.pfGalX94-controls{display:flex;justify-content:center;align-items:center;gap:18px;margin-top:35px}
.pfGalX94-arrow{display:grid;place-items:center;width:44px;height:44px;border:1px solid #d6d1e4;border-radius:50%;background:white;color:#29243f;cursor:pointer;transition:background .2s;font:inherit}
.pfGalX94-arrow:hover{background:#e5e0fa}.pfGalX94-arrow:disabled{opacity:.35;cursor:default}
.pfGalX94-arrow svg{width:19px;height:19px}.pfGalX94-count{min-width:65px;font-size:13px;color:#625b76;font-variant-numeric:tabular-nums}
.pfGalX94 :focus-visible{outline:3px solid #7761cb;outline-offset:3px}
@media(max-width:767px){.pfGalX94{padding:55px 12px}.pfGalX94-stage{margin-top:30px;height:330px}.pfGalX94-visual{padding:18px 14px 4px}.pfGalX94-info{padding:22px 12px 14px}.pfGalX94-name{font-size:13px}.pfGalX94-price{font-size:16px}}
@media(prefers-reduced-motion:reduce){.pfGalX94-arrow{transition:none}}
</style>
<section class="pfGalX94" aria-label="Signature perfume collection" aria-roledescription="carousel" tabindex="0">
<span class="pfGalX94-kicker">The signature collection</span>
<h2 class="pfGalX94-title">Discover your signature scent.</h2>
<p class="pfGalX94-desc">Explore a world of extraordinary fragrances. Move across the gallery or swipe to discover more.</p>
<?php if ($pfGalX94Rows): ?>
<div class="pfGalX94-stage">
<?php foreach ($pfGalX94Rows as $pfGalX94I => $pfGalX94P):
$pfGalX94Path = (string)($pfGalX94P['image'] ?? '');
$pfGalX94Img = preg_match('~^assets/[a-zA-Z0-9_./-]+$~D',$pfGalX94Path) && !str_contains($pfGalX94Path,'..') ? 'admin/'.$pfGalX94Path : '';
$pfGalX94Price = $pfGalX94P['sale_price'] ?? $pfGalX94P['original_price'];
?>
<div class="pfGalX94-card" style="--pfGalX94-hue:<?= [265,200,345,35,165,240][$pfGalX94I] ?>">
<button class="pfGalX94-select" type="button" aria-label="<?= $pfGalX94E($pfGalX94P['name']) ?>">
<span class="pfGalX94-visual"><?php if ($pfGalX94Img): ?><img class="pfGalX94-image" src="<?= $pfGalX94E($pfGalX94Img) ?>" alt="<?= $pfGalX94E($pfGalX94P['name']) ?>" decoding="async"><?php else: ?><span class="pfGalX94-missing">Image unavailable</span><?php endif; ?></span>
<span class="pfGalX94-info"><span class="pfGalX94-name"><?= $pfGalX94E($pfGalX94P['name']) ?></span><span class="pfGalX94-price">₹<?= number_format((float)$pfGalX94Price,2) ?><?php if ($pfGalX94P['discount_visibility']==='Show' && $pfGalX94P['original_price']>$pfGalX94Price): ?><del class="pfGalX94-old">₹<?= number_format((float)$pfGalX94P['original_price'],2) ?></del><?php endif; ?></span><span class="pfGalX94-stock"><?= (int)$pfGalX94P['stock']>0?'In stock':'Out of stock' ?></span></span>
</button></div>
<?php endforeach; ?>
</div>
<div class="pfGalX94-controls"><button type="button" class="pfGalX94-arrow pfGalX94-prev" aria-label="Previous product"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 6-6 6 6 6"/></svg></button><span class="pfGalX94-count" aria-live="polite"></span><button type="button" class="pfGalX94-arrow pfGalX94-next" aria-label="Next product"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 6 6 6-6 6"/></svg></button></div>
<?php else: ?><p class="pfGalX94-desc">New fragrances coming soon.</p><?php endif; ?>
</section>
<script>
(function(){'use strict';
const root=document.currentScript.previousElementSibling;
if(!root||!root.classList.contains('pfGalX94'))return;
const stage=root.querySelector('.pfGalX94-stage');if(!stage)return;
const cards=[...stage.querySelectorAll('.pfGalX94-card')],prev=root.querySelector('.pfGalX94-prev'),next=root.querySelector('.pfGalX94-next'),count=root.querySelector('.pfGalX94-count');
let active=Math.floor(cards.length/2),pos=active,raf=0,start=null,suppressClick=false;
const reduce=matchMedia('(prefers-reduced-motion: reduce)');
function draw(){raf=0;pos+=(active-pos)*(reduce.matches?1:.12);if(Math.abs(active-pos)<.002)pos=active;
const w=Math.min(280,stage.clientWidth*.46);cards.forEach((el,i)=>{const d=i-pos,a=Math.min(Math.abs(d),3);el.style.transform=`translate3d(${d*w*.74}px,0,${-a*110}px) rotateY(${Math.max(-1,Math.min(1,-d))*Math.min(a,1.4)*38}deg) scale(${1-a*.04})`;el.style.opacity=String(1-Math.min(a/3.4,.85));el.style.zIndex=String(100-Math.round(a*10));});if(pos!==active)raf=requestAnimationFrame(draw);}
function schedule(){if(!raf)raf=requestAnimationFrame(draw);}
function select(n){active=Math.max(0,Math.min(cards.length-1,n));prev.disabled=active===0;next.disabled=active===cards.length-1;count.textContent=`${active+1} / ${cards.length}`;cards.forEach((el,i)=>el.firstElementChild.setAttribute('aria-current',String(i===active)));schedule();}
prev.addEventListener('click',()=>select(active-1));next.addEventListener('click',()=>select(active+1));cards.forEach((el,i)=>el.firstElementChild.addEventListener('click',()=>{if(!suppressClick)select(i);}));
root.addEventListener('keydown',e=>{if(e.key==='ArrowLeft'||e.key==='ArrowRight'){e.preventDefault();select(active+(e.key==='ArrowRight'?1:-1));}});
stage.addEventListener('pointermove',e=>{if(e.pointerType!=='mouse')return;const r=stage.getBoundingClientRect();if(r.width)select(Math.round((e.clientX-r.left)/r.width*(cards.length-1)));},{passive:true});
stage.addEventListener('pointerdown',e=>{suppressClick=false;if(e.pointerType!=='mouse')start={x:e.clientX,y:e.clientY,id:e.pointerId};},{passive:true});
stage.addEventListener('pointerup',e=>{if(!start||start.id!==e.pointerId)return;const dx=e.clientX-start.x,dy=e.clientY-start.y;start=null;if(Math.abs(dx)>35&&Math.abs(dx)>Math.abs(dy)){suppressClick=true;select(active+(dx<0?1:-1));}},{passive:true});
stage.addEventListener('pointercancel',()=>{start=null;});
if('ResizeObserver'in window)new ResizeObserver(schedule).observe(stage);else window.addEventListener('resize',schedule,{passive:true});
select(active);
})();
</script>
