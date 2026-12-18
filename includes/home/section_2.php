<?php
// Existing PDO connection; load before HTML in root index.php when possible.
require_once dirname(__DIR__, 2) . '/admin/config.php';
$rv3dX91Products = $abhPdo->query("SELECT p.id,p.name,p.description,p.sale_price,p.original_price,p.discount_visibility,p.stock,i.path FROM products p LEFT JOIN products_images i ON i.product_id=p.id AND i.slot=0 WHERE p.status='Active' ORDER BY RAND() LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
// Fixed promotional product for the white shatter layer only.
$rv3dX91Featured = [
    'name' => 'BASALTE — Midnight Essence',
    'description' => 'A signature blend of warm amber, smoky woods and refined spices. Crafted for moments that deserve to be remembered.',
    'sale_price' => 2499,
    'original_price' => 3499,
    'discount_visibility' => 'Show',
    'stock' => null,
    'path' => '',
    'featured' => true,
];
$rv3dX91Escape = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$rv3dX91Render = static function($p) use ($rv3dX91Escape) {
    $price = $p['sale_price'] ?? $p['original_price'];
    $path = (string)($p['path'] ?? '');
    $image = preg_match('~^assets/[a-zA-Z0-9_./-]+$~D', $path) && !str_contains($path, '..') ? 'admin/'.$path : '';
    ?>
    <div class="rv3dX91-productGrid">
        <div class="rv3dX91-productVisual"><?php if (!empty($p['featured'])): ?>
        <svg class="rv3dX91-demoBottle" viewBox="0 0 260 360" role="img" aria-label="Basalte Midnight Essence concept perfume bottle" xmlns="http://www.w3.org/2000/svg">
          <defs><linearGradient id="rv3dX91BottleGrad"><stop stop-color="#121321"/><stop offset=".35" stop-color="#51447e"/><stop offset=".7" stop-color="#25213f"/><stop offset="1" stop-color="#10111b"/></linearGradient><linearGradient id="rv3dX91CapGrad"><stop stop-color="#15151a"/><stop offset=".5" stop-color="#55555e"/><stop offset="1" stop-color="#111116"/></linearGradient></defs>
          <ellipse cx="130" cy="337" rx="95" ry="12" fill="#000" opacity=".12"/><rect x="91" y="24" width="78" height="65" rx="5" fill="url(#rv3dX91CapGrad)"/><rect x="105" y="85" width="50" height="19" fill="#aaa5b9"/><rect x="35" y="100" width="190" height="225" rx="23" fill="url(#rv3dX91BottleGrad)" stroke="#81749e" stroke-width="2"/><rect x="49" y="115" width="5" height="190" rx="2" fill="#fff" opacity=".22"/><rect x="63" y="161" width="134" height="104" rx="2" fill="#151520" stroke="#a9a1bd"/><text x="130" y="190" text-anchor="middle" fill="#fff" font-family="Georgia,serif" font-size="19" letter-spacing="3">BASALTE</text><text x="130" y="217" text-anchor="middle" fill="#d4cce7" font-size="10" letter-spacing="1">MIDNIGHT ESSENCE</text><text x="130" y="245" text-anchor="middle" fill="#fff" font-size="9">EAU DE PARFUM · 100 ML</text>
        </svg>
        <?php elseif ($image): ?><img src="<?= $rv3dX91Escape($image) ?>" alt="<?= $rv3dX91Escape($p['name']) ?>"><?php endif; ?></div>
        <div class="rv3dX91-productCopy">
            <span class="rv3dX91-tag">Maison de parfum · Featured collection</span>
            <h2 class="rv3dX91-productName"><?= $rv3dX91Escape($p['name']) ?></h2>
            <p class="rv3dX91-productDesc"><?= $rv3dX91Escape(strip_tags($p['description'] ?? '')) ?></p>
            <div class="rv3dX91-price"><?php if ($price !== null): ?>₹<?= number_format((float)$price,2) ?><?php endif; ?>
            <?php if ($p['discount_visibility']==='Show' && $p['original_price'] > $price && $price !== null): ?><del>₹<?= number_format((float)$p['original_price'],2) ?></del><?php endif; ?></div>
            <p class="rv3dX91-stock"><?= !empty($p['featured']) ? 'Signature fragrance · 100 ml' : ($p['stock'] === null ? 'Availability on request' : ((int)$p['stock'] > 0 ? 'In stock' : 'Out of stock')) ?></p>
        </div>
    </div>
    <?php
};
?>
<!-- =====================================================
     3D SCROLL REVEAL SECTION
====================================================== -->

<style>
    .rv3dX91-section {
        position: relative;
        width: 100%;
        min-height: 650px;
        overflow: hidden;
        isolation: isolate;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #101820;
        font-family: "Poppins", sans-serif;
    }

    /* Actual section content */

    .rv3dX91-content {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 1200px;
        padding: 100px 25px;
        box-sizing: border-box;
        text-align: center;
        color: #ffffff;
    }

    .rv3dX91-tag {
        display: inline-block;
        padding: 9px 20px;
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 50px;
        font-size: 12px;
        font-weight: 500;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 25px;
        background: rgba(255, 255, 255, 0.05);
    }

    .rv3dX91-heading {
        font-size: clamp(38px, 6vw, 85px);
        font-weight: 700;
        line-height: 1.1;
        letter-spacing: -2px;
        color: #ffffff;
        margin: 0 0 25px;
    }

    .rv3dX91-heading span {
        color: #79d8bb;
    }

    .rv3dX91-description {
        max-width: 650px;
        margin: 0 auto 35px;
        font-size: 17px;
        line-height: 1.8;
        color: rgba(255, 255, 255, 0.7);
    }

    .rv3dX91-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        padding: 16px 32px;
        background: #ffffff;
        color: #101820;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: background 0.3s ease, transform 0.3s ease;
    }

    .rv3dX91-btn:hover {
        background: #79d8bb;
        color: #101820;
        transform: translateY(-4px);
    }

    /* Background glow */

    .rv3dX91-glow {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background:
            radial-gradient(ellipse at 15% 20%,
                rgba(31, 160, 130, 0.20),
                transparent 45%),
            radial-gradient(ellipse at 85% 80%,
                rgba(62, 100, 180, 0.18),
                transparent 45%);
    }

    /* Three.js canvas */

    .rv3dX91-canvas {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        display: block;
        z-index: 10;
        pointer-events: none;
        visibility: hidden;
    }

    .rv3dX91-section.rv3dX91-ready .rv3dX91-canvas {
        visibility: visible;
        background: #ffffff;
    }

    .rv3dX91-section.rv3dX91-playing .rv3dX91-canvas {
        background: transparent;
    }

    .rv3dX91-section.rv3dX91-revealed .rv3dX91-canvas {
        display: none;
    }

    /* Tablet */

    @media (max-width: 991px) {
        .rv3dX91-section {
            min-height: 550px;
        }

        .rv3dX91-content {
            padding: 80px 25px;
        }
    }

    /* Mobile */

    @media (max-width: 576px) {
        .rv3dX91-section {
            min-height: 480px;
        }

        .rv3dX91-content {
            padding: 65px 20px;
        }

        .rv3dX91-heading {
            font-size: 38px;
            letter-spacing: -1px;
        }

        .rv3dX91-description {
            font-size: 14px;
            line-height: 1.7;
        }

        .rv3dX91-tag {
            font-size: 10px;
            letter-spacing: 2px;
        }

        .rv3dX91-btn {
            padding: 13px 25px;
        }
    }

    /* Accessibility */

    @media (prefers-reduced-motion: reduce) {
        .rv3dX91-canvas {
            display: none !important;
        }

        .rv3dX91-btn {
            transition: none;
        }
    }

    /* Scroll runway: sticky stage, without locking page scrolling. */
    .rv3dX91-scrollTrack {
        position: relative;
        width: 100%;
    }

    .rv3dX91-scrollTrack.rv3dX91-active {
        height: calc(100svh + var(--rv3dX91-scrollDistance, 100svh));
    }

    .rv3dX91-scrollTrack.rv3dX91-active .rv3dX91-section {
        position: sticky;
        top: 0;
        height: 100svh;
        min-height: 0;
    }

    .rv3dX91-section.rv3dX91-ready .rv3dX91-canvas {
        background: transparent;
    }

    @media (max-height: 550px) {
        .rv3dX91-scrollTrack.rv3dX91-active .rv3dX91-content {
            padding: 20px;
        }
    }

.rv3dX91-productGrid{display:grid;grid-template-columns:1fr 1fr;align-items:center;gap:clamp(20px,5vw,75px);text-align:left;width:100%;max-width:1200px;margin:auto;padding:clamp(20px,5vw,65px);box-sizing:border-box}
.rv3dX91-demoBottle{display:block;width:100%;height:clamp(150px,42svh,420px)}
@media(max-width:767px){.rv3dX91-demoBottle{height:clamp(90px,27svh,240px)}}
@media(max-height:550px){.rv3dX91-demoBottle{height:35svh}}
.rv3dX91-productVisual{display:grid;place-items:center;min-width:0}
.rv3dX91-productVisual img{display:block;width:100%;height:clamp(150px,42svh,420px);object-fit:contain;filter:drop-shadow(0 18px 24px #0003)}
.rv3dX91-productCopy{min-width:0;overflow-wrap:anywhere}
.rv3dX91-productName{font-size:clamp(19px,2.5vw,36px);line-height:1.25;margin:0 0 15px;font-weight:600;display:-webkit-box;-webkit-line-clamp:4;-webkit-box-orient:vertical;overflow:hidden}
.rv3dX91-productDesc{font-size:14px;line-height:1.6;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;margin:0 0 15px}
.rv3dX91-price{font-size:clamp(20px,3vw,32px);font-weight:600}.rv3dX91-price del{font-size:14px;opacity:.6;margin-left:12px}.rv3dX91-stock{font-size:12px;margin:8px 0}
.rv3dX91-front{position:absolute;inset:0;z-index:2;display:none;align-items:center;justify-content:center;color:#20232b;pointer-events:none;background:#fff}
.rv3dX91-ready .rv3dX91-front{display:flex}.rv3dX91-ready.rv3dX91-textured .rv3dX91-front{visibility:hidden}.rv3dX91-ready:not(.rv3dX91-textured) .rv3dX91-canvas{visibility:hidden}.rv3dX91-front .rv3dX91-tag{border-color:#2223}.rv3dX91-front .rv3dX91-productVisual img{mix-blend-mode:multiply}
.rv3dX91-content{padding:0}.rv3dX91-slide[hidden]{display:none!important}.rv3dX91-slide:not([hidden]){animation:rv3dX91-slideIn .55s ease both}@keyframes rv3dX91-slideIn{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:translateY(0)}}
@media(max-width:767px){.rv3dX91-productGrid{grid-template-columns:1fr;gap:10px;text-align:center;padding:18px}.rv3dX91-productVisual img{height:clamp(90px,27svh,240px)}.rv3dX91-productName{font-size:clamp(16px,4vw,24px);-webkit-line-clamp:3;margin-bottom:8px}.rv3dX91-productDesc{-webkit-line-clamp:2;font-size:12px;margin-bottom:8px}.rv3dX91-productGrid .rv3dX91-tag{margin-bottom:10px;font-size:9px;letter-spacing:1px}.rv3dX91-content{padding:0}}
@media(max-height:550px){.rv3dX91-productGrid{grid-template-columns:1fr 1fr;padding:12px;gap:12px}.rv3dX91-productVisual img{height:35svh}.rv3dX91-productDesc{display:none}.rv3dX91-productName{font-size:16px;-webkit-line-clamp:3}.rv3dX91-productGrid .rv3dX91-tag{margin-bottom:5px;font-size:9px}.rv3dX91-scrollTrack.rv3dX91-active .rv3dX91-content{padding:0}}
@media(prefers-reduced-motion:reduce){.rv3dX91-slide:not([hidden]){animation:none}}
</style>


<!-- =====================================================
     SECTION HTML
====================================================== -->

<div class="rv3dX91-scrollTrack">
    <section class="rv3dX91-section" id="rv3dX91Section">

        <div class="rv3dX91-glow"></div>

        <!-- Actual content behind the 3D blocks -->

        <div class="rv3dX91-content">
            <?php if (!$rv3dX91Products): ?><h2>No products available</h2><?php endif; ?>
            <?php foreach ($rv3dX91Products as $rv3dX91Index => $rv3dX91Product): ?>
                <div class="rv3dX91-slide" <?= $rv3dX91Index !== 0 ? 'hidden' : '' ?>><?php $rv3dX91Render($rv3dX91Product); ?></div>
            <?php endforeach; ?>
        </div>
        <?php if ($rv3dX91Products): ?>
        <div class="rv3dX91-front" aria-hidden="true"><?php $rv3dX91Render($rv3dX91Featured); ?></div>
        <?php endif; ?>

        <!-- 3D animation canvas -->

        <canvas
            class="rv3dX91-canvas"
            id="rv3dX91Canvas"
            aria-hidden="true">
        </canvas>

    </section>
</div>



<script type="module">
    (async function() {
        "use strict";
        const section = document.getElementById("rv3dX91Section");
        if (!section || section.dataset.initialized === "true") return;
        section.dataset.initialized = "true";
        const track = section.parentElement;
        const canvas = section.querySelector(".rv3dX91-canvas");
        const front = section.querySelector('.rv3dX91-front');
        const slides = [...section.querySelectorAll('.rv3dX91-slide')];
        let slideIndex = Math.max(0, slides.findIndex(s => !s.hidden));
        let revealed = false, inView = false, timer = null;
        const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
        function syncSlider(){
            const run = revealed && inView && !document.hidden && !reduced && slides.length > 1;
            if (!run && timer !== null){clearInterval(timer);timer=null;}
            if (run && timer === null) timer=setInterval(()=>{
                slides[slideIndex].hidden=true;
                slideIndex=(slideIndex+1)%slides.length;
                slides[slideIndex].hidden=false;
            },5000);
        }
        if ('IntersectionObserver' in window) new IntersectionObserver(entries=>{inView=entries[0].isIntersecting;syncSlider();},{threshold:.15}).observe(section);
        else inView=true;
        document.addEventListener('visibilitychange',syncSlider);
        if (reduced || !slides.length){revealed=true;syncSlider();return;}
        let renderer, scene, camera, texture, sideMaterial, faceMaterial, resizeObserver, capture, generation = 0;
        let blocks = [],
            frame = 0,
            failed = false;
        const config = {
            scrollScreens: 1.5,
            blockSize: 12,
            thickness: 7,
            cameraZ: 75,
            flyDistance: 90,
            spread: 1.25
        };
        const clamp = n => Math.max(0, Math.min(1, n));
        const smooth = n => n * n * (3 - 2 * n);

        function fallback() {
            failed = true; generation++;
            revealed = true; syncSlider();
            cancelAnimationFrame(frame);
            window.removeEventListener("scroll", schedule);
            window.removeEventListener("resize", rebuild);
            resizeObserver?.disconnect();
            track.classList.remove("rv3dX91-active");
            section.classList.remove("rv3dX91-ready");
            canvas.style.visibility = "hidden";
            clear();
            renderer?.dispose();
        }

        function clear() {
            for (const b of blocks) {
                scene.remove(b.mesh);
                b.mesh.geometry.dispose();
            }
            blocks = [];
            texture?.dispose(); sideMaterial?.dispose(); faceMaterial?.dispose();
        }

        function draw() {
            if(frame) cancelAnimationFrame(frame);
            frame = 0;
            if (failed || !blocks.length) return;
            const distance = track.offsetHeight - section.offsetHeight;
            const progress = clamp(-track.getBoundingClientRect().top / Math.max(1, distance));
            
            revealed = progress >= 1;
            syncSlider();
            canvas.style.visibility = progress >= 1 ? "hidden" : "visible";
            if (progress >= 1) return;
            for (const b of blocks) {
                const p = clamp((progress - b.delay) / (1 - b.delay));
                const eased = smooth(p);
                b.mesh.rotation.set(b.rx * eased, b.ry * eased, b.rz * eased);
                // Real perspective flight: opaque cubes approach and pass the camera.
                const flight = p * p;
                b.mesh.position.set(
                    b.x + b.dx * flight * config.spread,
                    b.y + b.dy * flight * config.spread,
                    config.flyDistance * flight
                );
                // Keep cubes solid until they are very close to the lens.
                
                b.mesh.visible = p < 1 && b.mesh.position.z < config.cameraZ + 14;
            }
            renderer.render(scene, camera);
        }

        function schedule() {
            if (!failed && !frame) frame = requestAnimationFrame(draw);
        }

        async function rebuild() {
            if (failed) return;
            const token = ++generation;
            const w = section.clientWidth, h = section.clientHeight;
            if (!w || !h) return;
            try {
                track.style.setProperty("--rv3dX91-scrollDistance", `${h * config.scrollScreens}px`);
                // Capture the actual PHP-rendered product, including text and price.
                const snapshot = await capture(front, {
                    backgroundColor: '#ffffff', scale: Math.min(1.5, 2048 / Math.max(w,h)),
                    logging: false, useCORS: true,
                    onclone(doc) {
                        const copy = doc.querySelector('#rv3dX91Section .rv3dX91-front');
                        copy.style.visibility = 'visible';
                        copy.style.display = 'flex';
                    }
                });
                if (failed || token !== generation) return;
                camera.aspect = w / h;
                camera.updateProjectionMatrix();
                renderer.setSize(w, h, false);
                clear();
                texture = new THREE.CanvasTexture(snapshot);
                texture.colorSpace = THREE.SRGBColorSpace;
                texture.minFilter = THREE.LinearFilter;
                faceMaterial = new THREE.MeshBasicMaterial({map:texture});
                sideMaterial = new THREE.MeshLambertMaterial({color:0xe1e3e9});
                const worldH = 2 * Math.tan(camera.fov * Math.PI / 360) * (config.cameraZ - config.thickness / 2);
                const worldW = worldH * camera.aspect;
                const size = w <= 576 ? 12 : 10;
                const cols = Math.ceil(worldW / size), rows = Math.ceil(worldH / size);
                const bw = worldW / cols, bh = worldH / rows;
                for (let x=0; x<cols; x++) for(let y=0; y<rows; y++) {
                    const geo = new THREE.BoxGeometry(bw, bh, config.thickness);
                    // BoxGeometry material group 4 is the +Z face, facing the camera.
                    const uv = geo.attributes.uv;
                    const group = geo.groups.find(g=>g.materialIndex===4);
                    const vertices = new Set();
                    for(let j=group.start;j<group.start+group.count;j++) vertices.add(geo.index.getX(j));
                    for(const j of vertices) uv.setXY(j,(x+uv.getX(j))/cols,(y+uv.getY(j))/rows);
                    uv.needsUpdate=true;
                    const mesh = new THREE.Mesh(geo,[sideMaterial,sideMaterial,sideMaterial,sideMaterial,faceMaterial,sideMaterial]);
                    mesh.position.set((x+.5)*bw-worldW/2,(y+.5)*bh-worldH/2,0);
                    scene.add(mesh);
                    const seed = (x*73+y*137)%101/101;
                    blocks.push({mesh,x:mesh.position.x,y:mesh.position.y,
                        dx:mesh.position.x*.8+(seed-.5)*28,
                        dy:mesh.position.y*.8+(.5-seed)*22,
                        delay:seed*.42,rx:(seed-.5)*3.8,ry:(.5-seed)*4.5,rz:(seed-.5)*2.4});
                }
                draw();
                section.classList.add('rv3dX91-textured');
            } catch(error) { fallback(); console.warn('rv3dX91 capture unavailable',error); }
        }
        let THREE;
        try {
            THREE = await import("https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js");
            capture = (await import("https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/+esm")).default;
            await document.fonts?.ready;
            await Promise.all([...front.querySelectorAll("img")].map(img=>img.decode().catch(()=>{})));
            renderer = new THREE.WebGLRenderer({
                canvas,
                antialias: true,
                alpha: true
            });
            renderer.setPixelRatio(Math.min(devicePixelRatio || 1, 1.5));
            renderer.setClearColor(0x000000, 0);
            scene = new THREE.Scene();
            camera = new THREE.PerspectiveCamera(75, 1, .1, 1000);
            camera.position.z = config.cameraZ;
            scene.add(new THREE.AmbientLight(0xffffff, 0.65));
            const light = new THREE.DirectionalLight(0xffffff, 1.8);
            light.position.set(30, 40, 100);
            scene.add(light);
            track.classList.add("rv3dX91-active");
            section.classList.add("rv3dX91-ready");
            await rebuild();
            if (failed) return;
            window.addEventListener("scroll", schedule, {
                passive: true
            });
            window.addEventListener("resize", rebuild, {
                passive: true
            });
            if (typeof ResizeObserver !== "undefined") {
                resizeObserver = new ResizeObserver(rebuild);
                resizeObserver.observe(section);
            }
            canvas.addEventListener("webglcontextlost", fallback, {
                once: true
            });
        } catch (error) {
            fallback();
            console.warn("rv3dX91 reveal unavailable", error);
        }
    })();
</script>