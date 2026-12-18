<?php
require_once dirname(__DIR__, 2) . '/admin/config.php';
$lyP96 = $abhPdo->query("SELECT p.name, p.description, p.original_price, p.sale_price, p.discount_visibility, p.stock, i.path FROM products p JOIN products_images i ON i.product_id=p.id AND i.slot=0 WHERE p.status='Active' AND i.path<>'' ORDER BY RAND() LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$lyPath96 = (string)($lyP96['path'] ?? '');
$lyImg96 = preg_match('~^assets/[a-zA-Z0-9_./-]+$~D', $lyPath96) && !str_contains($lyPath96, '..') ? 'admin/' . $lyPath96 : '';
$lyEsc96 = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$lyName96 = $lyP96['name'] ?? 'Discover our fragrances';
$lyDesc96 = trim(preg_replace('/\s+/u', ' ', strip_tags($lyP96['description'] ?? 'Explore the BASALTE fragrance collection.')));
$lyDesc96 = mb_strimwidth($lyDesc96, 0, 290, '…', 'UTF-8');
$lyPrice96 = $lyP96['sale_price'] ?? $lyP96['original_price'] ?? null;
$lyStock96 = isset($lyP96['stock']) ? ((int)$lyP96['stock'] > 0 ? 'In stock' : 'Out of stock') : 'Check availability';
?>
<style>
    /* Scroll track: 7 screens tall (6 frames). The stage inside is sticky. */
    #ly {
        position: relative;
        width: 100%;
        height: 700vh;
        height: calc(100svh*7);
        background: linear-gradient(115deg, #494589 0%, #657fc0 23%, #82c4ef 38%, #7769b9 58%, #60438e 76%, #27243f 100%);
        color: #ffffff;
        --red: #d1efff;
        font-family: "Federant", "Uncial Antiqua", "Iowan Old Style", "Palatino Linotype", Georgia, serif;
        font-weight: 400;
        text-shadow: 0 2px 12px #25213e80
    }

    #ly .stage {
        position: sticky;
        top: 0;
        width: 100%;
        height: 100vh;
        height: 100svh;
        overflow: hidden;
        container-type: size;
        user-select: none;
        background: linear-gradient(115deg, #494589 0%, #657fc0 23%, #82c4ef 38%, #7769b9 58%, #60438e 76%, #27243f 100%)
    }

    #ly .stage canvas,
    #ly .layer {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        display: block
    }

    #ly .layer { pointer-events: none }
    #ly .a { position: absolute }
    #ly [data-sc] { opacity: 0 }
    #ly .sans { font-family: "Helvetica Neue", Helvetica, Arial, sans-serif }

    #ly .glow {
        position: absolute;
        left: 0;
        top: 0;
        border-radius: 50%;
        pointer-events: none;
        will-change: transform;
        background: radial-gradient(closest-side, #c4eaff45, #9c8fe52b 45%, transparent 100%)
    }

    #ly .bleed {
        position: absolute;
        inset: 0;
        pointer-events: none;
        background: radial-gradient(120% 90% at 50% 45%, transparent 55%, #25213e30 100%)
    }

    #ly .ch {
        display: inline-block;
        animation: lyProduct96In 1.3s cubic-bezier(.2, .8, .2, 1) both
    }

    @keyframes lyProduct96In {
        from {
            opacity: 0;
            transform: translateY(.35em) rotate(4deg);
            filter: blur(10px)
        }
        to {
            opacity: 1;
            transform: none;
            filter: blur(0)
        }
    }

    #ly .g {
        display: inline-block;
        transition: color .25s, transform .25s cubic-bezier(.2, .8, .2, 1);
        cursor: default
    }

    #ly .g:hover {
        color: var(--red);
        transform: translateY(-.08em) scale(1.35)
    }

    #ly .gl { white-space: nowrap }
    #ly .pe { pointer-events: auto }

    #ly .ed {
        outline: none;
        cursor: text;
        border-bottom: 1px dashed transparent;
        transition: border-color .3s
    }

    #ly .ed:hover,
    #ly .ed:focus { border-bottom-color: var(--red) }

    #ly .nav {
        position: absolute;
        right: 2cqw;
        top: 50%;
        transform: translateY(-50%);
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        font: 9px/1 "Helvetica Neue", Helvetica, Arial, sans-serif;
        letter-spacing: .2em;
        text-transform: uppercase
    }

    #ly .nav button {
        display: flex;
        align-items: center;
        gap: 10px;
        justify-content: flex-end;
        background: none;
        border: 0;
        padding: 5px 0;
        cursor: pointer;
        color: inherit;
        font: inherit
    }

    #ly .tick {
        display: block;
        height: 1px;
        width: 14px;
        background: currentColor;
        opacity: .45;
        transition: width .4s, opacity .3s, background-color .3s
    }

    #ly .lab {
        opacity: 0;
        transform: translateX(6px);
        transition: opacity .3s, transform .3s
    }

    #ly .nav button:hover .lab,
    #ly .nav button:focus-visible .lab {
        opacity: 1;
        transform: none
    }

    #ly .nav button[aria-current=step] .tick {
        width: 34px;
        opacity: 1;
        background: var(--red)
    }

    #ly .grain {
        position: absolute;
        inset: 0;
        pointer-events: none;
        opacity: .09;
        mix-blend-mode: screen
    }

    #ly .spec {
        left: 6cqw;
        right: 6cqw;
        top: 12cqh;
        bottom: 20cqh;
        display: grid;
        align-items: center;
        grid-template-columns: 1fr min(30cqw, 34cqh) 1fr;
        column-gap: 2cqw
    }

    #ly .col {
        display: flex;
        flex-direction: column;
        gap: 2.4cqh
    }

    #ly .side {
        position: absolute;
        top: 50%;
        font: 8px/1 "Helvetica Neue", Helvetica, Arial, sans-serif;
        letter-spacing: .25em;
        opacity: .55;
        white-space: nowrap
    }

    #ly .bloom {
        left: 9cqw;
        top: 34cqh;
        font-size: min(9.5cqw, 13cqh);
        line-height: .82
    }

    #ly .fin {
        left: 4cqw;
        right: 4cqw;
        top: 50cqh;
        display: flex;
        align-items: center;
        justify-content: space-around
    }

    @container (orientation:portrait) {
        #ly .bloom {
            left: 7cqw;
            top: auto;
            bottom: 13cqh
        }

        #ly .fin {
            flex-direction: column;
            gap: 4cqh;
            top: 44cqh
        }

        #ly .spec { grid-template-columns: 1fr 1fr }
        #ly .spec-mid { display: none }
    }

    @container (max-width:720px) {
        #ly .hs { display: none !important }
    }

    @container (max-width:1020px) {
        #ly .hm { display: none !important }
    }

    @media (prefers-reduced-motion:reduce) {
        #ly .ch { animation: none }
        #ly .g { transition: none }
    }

    #ly .stage {
        top: var(--lyHeader96, 0px);
        height: calc(100vh - var(--lyHeader96, 0px));
        height: calc(100svh - var(--lyHeader96, 0px))
    }

    #ly .lyTop96,
    #ly .lyBottom96 {
        position: absolute;
        left: 8%;
        right: 8%;
        text-align: center;
        font-size: clamp(11px, 1.3cqw, 20px);
        letter-spacing: .15em
    }

    #ly .lyTop96 { top: 5% }
    #ly .lyBottom96 { bottom: 5% }

    #ly .lyWord96 {
        position: absolute;
        left: 50%;
        top: 82%;
        transform: translate(-50%, -50%);
        white-space: nowrap;
        font-size: min(15cqw, 16cqh);
        line-height: 1
    }

    #ly .lyWord96 h2 {
        font: inherit;
        margin: 0
    }

    #ly .lyName96 {
        font-size: clamp(14px, 2cqw, 28px);
        letter-spacing: .02em;
        max-width: 75%;
        margin: auto
    }

    #ly .lySide96 {
        position: absolute;
        top: 30%;
        width: 25%;
        overflow-wrap: anywhere
    }

    #ly .lyLeft96 { left: 7% }

    #ly .lyRight96 {
        right: 7%;
        text-align: right
    }

    #ly .lySide96 h3,
    #ly .lyFinal96 h3 {
        font-weight: 400;
        font-size: clamp(20px, 4cqw, 60px);
        line-height: 1.04;
        margin: 12px 0
    }

    #ly .lySide96 p,
    #ly .lyFinal96 p {
        font: clamp(12px, 1.1cqw, 17px)/1.5 Arial, sans-serif;
        margin: 8px 0
    }

    #ly small {
        font: 10px/1.4 Arial, sans-serif;
        letter-spacing: .16em
    }

    #ly .lyHeadline96 {
        font-size: min(9cqw, 11cqh);
        line-height: .95;
        letter-spacing: 0
    }

    #ly .lyFinal96 h3 {
        font-size: clamp(16px, 2.7cqw, 36px);
        max-width: 75%;
        margin: 10px auto;
        letter-spacing: 0
    }

    #ly .nav { z-index: 5 }

    @container (orientation:portrait) {
        #ly .lySide96 {
            top: auto;
            bottom: 9%;
            width: 42%
        }

        #ly .lySide96 h3 { font-size: clamp(18px, 5cqw, 32px) }

        #ly .lySide96 p {
            font-size: clamp(10px, 2.8cqw, 14px);
            line-height: 1.35
        }

        #ly .lyBloom96 {
            width: 82%;
            text-align: center;
            left: 9%
        }

        #ly .lyBloom96 h3 br { display: none }

        #ly .lyWord96 {
            font-size: 16cqw;
            top: 78%
        }

        #ly .lyHeadline96 { font-size: 12cqw }

        #ly .lyFinal96 h3 {
            max-width: 100%;
            font-size: clamp(16px, 5cqw, 25px)
        }

        #ly .nav { right: 2%; }
        #ly .nav .lab { display: none }
    }

    /* ---- golden corners ---- */
    #ly .lyCorner96 {
        position: absolute;
        width: clamp(80px, 9cqw, 140px);
        z-index: 6;
        pointer-events: none;
    }

    #ly .lyCorner96 img {
        display: block;
        width: 100%;
    }

    #ly .lyTL96 {
        top: 10px;
        left: 10px;
        transform: rotate(270deg);
    }

    #ly .lyBR96 {
        right: 10px;
        bottom: 10px;
        transform: rotate(90deg);
    }

    /* ---- product highlight + mirror reflection ---- */
    /* stronger spotlight behind the bottle */
    #ly .glow {
        background: radial-gradient(closest-side, #ffffff80, #c4eaff55 30%, #9c8fe53a 58%, transparent 100%);
    }

    /* soft rim light on the bottle */
    #ly #lyProduct96 {
        filter: drop-shadow(0 18px 24px #0008) drop-shadow(0 0 26px #d1efff77) brightness(1.07) contrast(1.04) !important;
    }

    /* light pool under the bottle */
    #ly .lyPool96 {
        position: absolute;
        left: 0;
        top: 0;
        border-radius: 50%;
        pointer-events: none;
        will-change: transform;
        opacity: 0;
        background: radial-gradient(closest-side, #d1efffa0, #d1efff28 60%, transparent 100%);
    }

    /* mirror reflection that fades out downwards */
    #ly #lyReflect96 {
        -webkit-mask-image: linear-gradient(to top, rgba(0, 0, 0, .7), transparent 60%);
        mask-image: linear-gradient(to top, rgba(0, 0, 0, .7), transparent 60%);
        filter: blur(1.2px) brightness(.9);
    }

    /* contact shadow: bottle ko floor se jodta hai (depth) */
    #ly .lyShadow96 {
        position: absolute;
        left: 0;
        top: 0;
        border-radius: 50%;
        pointer-events: none;
        will-change: transform;
        opacity: 0;
        background: radial-gradient(closest-side, rgba(15, 10, 35, .75), rgba(15, 10, 35, .35) 55%, transparent 100%);
        filter: blur(4px);
    }
</style>

<section class="ly" id="ly" aria-label="BASALTE featured fragrance">

    <div class="stage" id="lyStage96">

        <div class="bleed"></div>
        <div class="glow" id="lyGlow96"></div>
        <div class="lyPool96" id="lyPool96"></div>
        <img id="lyReflect96" src="<?= htmlspecialchars($lyImg96, ENT_QUOTES, 'UTF-8') ?>" alt="" aria-hidden="true" style="position:absolute;left:0;top:0;object-fit:contain;pointer-events:none;will-change:transform;opacity:0" <?= $lyImg96 ? '' : 'hidden' ?>>
        <div class="lyShadow96" id="lyShadow96"></div>
        <img id="lyProduct96" src="<?= htmlspecialchars($lyImg96, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($lyP96['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" style="position:absolute;left:0;top:0;object-fit:contain;pointer-events:none;will-change:transform;filter:drop-shadow(0 18px 24px #0008);opacity:0" <?= $lyImg96 ? '' : 'hidden' ?>>

        <!-- Six editorial fragrance scenes -->
        <div class="layer">
            <div class="lyTop96" data-sc="0" data-fx="rise">BASALTE · MAISON DE PARFUM</div>
            <div id="lyWord96" class="lyWord96">
                <h2 id="lyHeading96" aria-label="BASALTE"></h2>
            </div>
            <div class="lyBottom96" data-sc="0" data-fx="rise">Discover your signature scent</div>
        </div>
        <div class="layer">
            <div class="lyTop96" data-sc="1" data-fx="clip">THE FEATURED FRAGRANCE</div>
            <div class="lyBottom96 lyName96" data-sc="1" data-fx="rise"><?= $lyEsc96($lyName96) ?></div>
        </div>
        <div class="layer">
            <div class="lySide96 lyLeft96" data-sc="2" data-fx="clip"><small>02 / THE FRAGRANCE</small>
                <h3>Discover<br>the scent.</h3>
                <p><?= $lyEsc96($lyDesc96) ?></p>
            </div>
            <div class="lySide96 lyRight96" data-sc="2" data-fx="rise"><small>AVAILABILITY</small>
                <h3><?= $lyEsc96($lyStock96) ?></h3><?php if ($lyPrice96 !== null): ?><p>₹<?= number_format((float)$lyPrice96, 2) ?></p><?php endif; ?>
            </div>
        </div>
        <div class="layer">
            <div class="lyTop96 lyHeadline96" data-sc="3" data-fx="clip">A scent.<br>A statement.</div>
            <div class="lyBottom96" data-sc="3" data-fx="rise">BASALTE — THE FRAGRANCE COLLECTION</div>
        </div>
        <div class="layer">
            <div class="lySide96 lyLeft96 lyBloom96" data-sc="4" data-fx="clip"><small>YOUR SIGNATURE</small>
                <h3>Make every<br>moment<br>memorable.</h3>
                <p>Find a fragrance that feels like you.</p>
            </div>
        </div>
        <div class="layer">
            <div class="lyBottom96 lyFinal96" data-sc="5" data-fx="rise"><small>FEATURED PRODUCT</small>
                <h3><?= $lyEsc96($lyName96) ?></h3><?php if ($lyPrice96 !== null): ?><p>₹<?= number_format((float)$lyPrice96, 2) ?> · <?= $lyEsc96($lyStock96) ?></p><?php endif; ?>
            </div>
        </div>
        <nav class="nav" id="lyNav96" aria-label="Fragrance scenes"></nav>
        <div class="lyCorner96 lyTL96" aria-hidden="true">
            <img src="assets/imges/border_fram.webp" alt="">
        </div>
        <div class="lyCorner96 lyBR96" aria-hidden="true">
            <img src="assets/imges/border_fram.webp" alt="">
        </div>

        <svg class="grain" width="100%" height="100%" aria-hidden="true">
            <filter id="lyGrain96">
                <feTurbulence type="fractalNoise" baseFrequency=".9" numOctaves="2" stitchTiles="stitch" />
                <feColorMatrix values="0 0 0 0 1  0 0 0 0 1  0 0 0 0 1  0 0 0 .55 0" />
            </filter>
            <rect width="100%" height="100%" filter="url(#lyGrain96)" />
        </svg>
    </div>
</section>

<script>
    (function() {
        "use strict";

        /* ═════════ SETTINGS ═════════ */
        var CFG = {
            name: "BASALTE",
            crimson: "#d1efff",
            florets: 6,
            seed: 7,
            sceneScroll: 1.2,
            alive: true
        };

        /* ═════════ scroll → scene math ═════════ */
        function c01(x) {
            return x <= 0 ? 0 : x > 1 ? 1 : x
        }

        function sstep(a, b, x) {
            var t = c01((x - a) / (b - a));
            return t * t * (3 - 2 * t)
        }

        function ease(t) {
            return t < .5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2
        }
        var SCENES = 6,
            HOLD = .34;

        function sceneCoord(p) {
            var t = c01(p) * (SCENES - 1),
                i = Math.min(Math.floor(t), SCENES - 2),
                h = HOLD / 2;
            return i + ease(c01((t - i - h) / (1 - 2 * h)))
        }

        function reveal(coord, scene, delay) {
            var d = coord - scene,
                lag = d < 0 ? delay : 1 - delay;
            return c01((.6 - Math.abs(d) - lag * .2) / .25)
        }

        var KEYS = [
            { spin: .2, el: 0, size: .63, ox: 0, oy: .16, stem: 0 },   // Cover (bada)
            { spin: 1.1, el: 0, size: .53, ox: 0, oy: .05, stem: 0 },
            { spin: 2.1, el: 0, size: .52, ox: 0, oy: 0, stem: 0 },    // Details (bada)
            { spin: 3.1, el: 0, size: .56, ox: 0, oy: -.24, stem: 0 }, // Statement (bada)
            { spin: 4.1, el: 0, size: .58, ox: .48, oy: 0, stem: 0 },
            { spin: 5.0, el: 0, size: .56, ox: 0, oy: .32, stem: 0 }   // Featured (bada)
        ];
        var TALL = [
            { size: .78, oy: .12 },
            { size: .70, oy: .12 },
            { size: .56, oy: .42 },
            { size: .72, oy: -.20 },
            { size: .65, ox: 0, oy: .32 },
            { size: .72, oy: .28 }
        ];

        function keyAt(coord, tall) {
            var i = Math.max(0, Math.min(SCENES - 1, Math.floor(coord))),
                j = Math.min(SCENES - 1, i + 1),
                f = coord - i;
            var a = Object.assign({}, KEYS[i], tall ? TALL[i] : {}),
                b = Object.assign({}, KEYS[j], tall ? TALL[j] : {});

            function l(x, y) {
                return x + (y - x) * f
            }
            return {
                spin: l(a.spin, b.spin),
                el: l(a.el, b.el),
                size: l(a.size, b.size),
                ox: l(a.ox, b.ox),
                oy: l(a.oy, b.oy),
                stem: l(a.stem, b.stem)
            };
        }

        /* ═════════ DOM wiring ═════════ */
        var root = document.getElementById("ly"),
            stage = document.getElementById("lyStage96"),
            product = document.getElementById("lyProduct96"),
            reflect = document.getElementById("lyReflect96"),
            pool = document.getElementById("lyPool96"),
            shadowEl = document.getElementById("lyShadow96"),
            glowEl = document.getElementById("lyGlow96"),
            wordEl = document.getElementById("lyWord96"),
            h2 = document.getElementById("lyHeading96"),
            navEl = document.getElementById("lyNav96");
        var reduced = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

        // cover word, one span per letter
        var letters = Array.from(CFG.name);
        letters.forEach(function(c, i) {
            var o = document.createElement("span");
            o.setAttribute("data-ch", "");
            o.style.display = "inline-block";
            o.style.willChange = "transform";
            var n = document.createElement("span");
            n.className = "ch";
            n.style.animationDelay = (.15 + i * .07) + "s";
            n.textContent = c;
            o.appendChild(n);
            h2.appendChild(o);
        });
        var firstIdx = letters.findIndex(function(c) {
            return c.trim() !== ""
        });
        var lastIdx = letters.length - 1 - letters.slice().reverse().findIndex(function(c) {
            return c.trim() !== ""
        });

        // nav
        var NAV = ["Cover", "Fragrance", "Details", "Statement", "Signature", "Featured"],
            navBtns = [];
        NAV.forEach(function(n, i) {
            var b = document.createElement("button");
            b.type = "button";
            b.innerHTML = '<span class="lab">' + ("0" + (i + 1)).slice(-2) + " " + n + '</span><span class="tick"></span>';
            b.addEventListener("click", function() {
                var r = root.getBoundingClientRect(),
                    travel = r.height - stage.clientHeight;
                window.scrollBy({
                    top: i / (SCENES - 1) * travel + r.top - headerOffset,
                    behavior: reduced ? "auto" : "smooth"
                });
            });
            navEl.appendChild(b);
            navBtns.push(b);
        });

        /* ═════════ measuring ═════════ */
        var W = 1,
            H = 1,
            dpr = 1,
            chars = Array.prototype.slice.call(h2.querySelectorAll("[data-ch]")),
            nat = [];

        var headerOffset = 0;

        function measure() {
            var header = document.getElementById('pfHeadX93');
            headerOffset = header ? Math.min(header.getBoundingClientRect().height, window.innerHeight * .4) : 0;
            root.style.setProperty('--lyHeader96', headerOffset + 'px');
            var sr = stage.getBoundingClientRect();
            W = Math.max(1, sr.width);
            H = Math.max(1, sr.height);
            dpr = Math.min(window.devicePixelRatio || 1, 2);
            var saved = chars.map(function(c) {
                return c.style.transform
            });
            chars.forEach(function(c) {
                c.style.transform = "none"
            });
            nat = chars.map(function(c) {
                var r = c.getBoundingClientRect();
                return {
                    x: r.left + r.width / 2 - sr.left,
                    y: r.top + r.height / 2 - sr.top,
                    w: r.width
                }
            });
            chars.forEach(function(c, i) {
                c.style.transform = saved[i]
            });
        }
        new ResizeObserver(measure).observe(stage);
        measure();
        if (document.fonts) {
            document.fonts.addEventListener && document.fonts.addEventListener("loadingdone", measure);
            document.fonts.ready.then(measure)
        }

        var items = Array.prototype.slice.call(stage.querySelectorAll("[data-sc]")).map(function(el) {
            return {
                el: el,
                scene: +el.getAttribute("data-sc"),
                fx: el.getAttribute("data-fx"),
                delay: +el.getAttribute("data-d") || 0,
                last: -1
            }
        });

        /* ═════════ loop ═════════ */
        var pointer = {
                x: 0,
                y: 0,
                tx: 0,
                ty: 0
            },
            spin = 0,
            time = 0,
            last = performance.now(),
            born = last,
            prog01 = -1,
            shown = -1;
        stage.addEventListener("pointermove", function(e) {
            var r = stage.getBoundingClientRect();
            pointer.tx = (e.clientX - r.left) / r.width * 2 - 1;
            pointer.ty = (e.clientY - r.top) / r.height * 2 - 1
        });

        function frame(now) {
            requestAnimationFrame(frame);
            var dt = Math.min(.05, (now - last) / 1000);
            last = now;
            var rr = root.getBoundingClientRect();
            if (rr.bottom < 0 || rr.top > window.innerHeight) return; // off-screen: skip work
            var moving = CFG.alive && !reduced;
            if (moving) time += dt;
            var travel = rr.height - H,
                p = travel > 0 ? c01((headerOffset - rr.top) / travel) : 0;
            prog01 = (prog01 < 0 || reduced) ? p : prog01 + (p - prog01) * (1 - Math.exp(-dt * 9));
            var coord = sceneCoord(prog01),
                scene = Math.round(coord);
            if (scene !== shown) {
                shown = scene;
                navBtns.forEach(function(b, i) {
                    if (i === scene) b.setAttribute("aria-current", "step");
                    else b.removeAttribute("aria-current")
                })
            }

            var tall = H > W * 1.05,
                k = keyAt(coord, tall),
                minDim = Math.min(W, H);
            pointer.x += (pointer.tx - pointer.x) * (1 - Math.exp(-dt * 4));
            pointer.y += (pointer.ty - pointer.y) * (1 - Math.exp(-dt * 4));
            if (moving) spin += dt * .1;
            var px = moving ? pointer.x : 0,
                py = moving ? pointer.y : 0;
            var gx = (.5 + k.ox / 2) * W,
                gy = (.5 - k.oy / 2) * H,
                gr = k.size * minDim * 1.25;
            // glow ko pointer ke saath parallax (depth)
            glowEl.style.transform = "translate(" + (gx - gr - px * 20).toFixed(1) + "px," + (gy - gr - py * 12).toFixed(1) + "px)";
            glowEl.style.width = glowEl.style.height = (gr * 2).toFixed(1) + "px";

            // Same scroll keyframes, now applied to one product photograph.
            var size = Math.min(k.size * minDim, H * .70, W * .80);
            var margin = size * .57;
            gx = Math.max(margin, Math.min(W - margin, gx));
            gy = Math.max(margin, Math.min(H - margin, gy));
            var tilt = reduced ? 0 : Math.sin(k.spin + spin) * 5 + px * 2;
            var yaw = reduced ? 0 : Math.sin(k.spin + spin) * 12 + px * 4;
            product.style.width = size + "px";
            product.style.height = size + "px";
            product.style.transform = "translate3d(" + (gx - size / 2) + "px," + (gy - size / 2) + "px,0) perspective(900px) rotateY(" + yaw + "deg) rotateZ(" + tilt + "deg)";
            product.style.opacity = reduced ? "1" : String(c01((now - born) / 900));

            // mirror reflection + light pool + contact shadow under the bottle
            var po = parseFloat(product.style.opacity) || 0,
                gap = -size * .085, // gap kam (pehle -.03 tha)
                baseY = gy + size / 2 + gap;
            reflect.style.width = reflect.style.height = size + "px";
            reflect.style.transform = "translate3d(" + (gx - size / 2) + "px," + baseY + "px,0) perspective(900px) rotateY(" + yaw + "deg) rotateZ(" + (-tilt) + "deg) scaleY(-1)";
            reflect.style.opacity = String(po * .65);

            var pw = size * .85,
                ph = size * .12;
            pool.style.width = pw + "px";
            pool.style.height = ph + "px";
            pool.style.transform = "translate3d(" + (gx - pw / 2 + px * 6) + "px," + (baseY - ph / 2) + "px,0)";
            pool.style.opacity = String(po);

            // contact shadow: bottle ke base ke thik neeche
            var sw = size * .62,
                sh = size * .07,
                sy = gy + size / 2 - size * .045;
            shadowEl.style.width = sw + "px";
            shadowEl.style.height = sh + "px";
            shadowEl.style.transform = "translate3d(" + (gx - sw / 2 + px * 8 - yaw * .6) + "px," + (sy - sh / 2) + "px,0)";
            shadowEl.style.opacity = String(po * .9);

            // type: each element rises / clips / draws in on its own stagger
            items.forEach(function(it) {
                var q = Math.round(reveal(coord, it.scene, it.delay) * 500) / 500;
                if (q === it.last) return;
                it.last = q;
                var s = it.el.style,
                    dir = coord < it.scene ? 1 : -1;
                s.visibility = q <= 0 ? "hidden" : "";
                if (it.fx === "draw") {
                    s.setProperty("--v", String(q));
                    s.opacity = String(Math.min(1, q * 3));
                    return
                }
                if (it.fx === "line") {
                    s.transform = "scaleX(" + q + ")";
                    s.opacity = String(Math.min(1, q * 2));
                    return
                }
                s.opacity = String(q);
                if (reduced || it.fx === "fade") return;
                if (it.fx === "clip") {
                    var hid = ((1 - q) * 100).toFixed(1);
                    s.clipPath = dir > 0 ? "inset(0 0 " + hid + "% 0)" : "inset(" + hid + "% 0 0 0)";
                    s.transform = "translateY(" + ((1 - q) * .4 * dir).toFixed(3) + "em)"
                } else {
                    s.transform = "translateY(" + ((1 - q) * 34 * dir).toFixed(1) + "px)";
                    s.filter = q > .995 ? "" : "blur(" + ((1 - q) * 8).toFixed(1) + "px)"
                }
            });

            // cover word → crown: first & last letters flank the flower, the rest fall into it
            var m = ease(c01(coord)),
                out = c01(coord - 1),
                k1 = keyAt(1, tall),
                r1 = k1.size * minDim * .5,
                cy1 = (.5 - k1.oy / 2) * H;
            chars.forEach(function(c, i) {
                var n0 = nat[i];
                if (!n0) return;
                var flank = (i === firstIdx || i === lastIdx) && firstIdx !== lastIdx;
                if (flank) {
                    var side = i === firstIdx ? -1 : 1,
                        tx = W / 2 + side * (r1 + n0.w * .55 + minDim * .02);
                    c.style.transform = "translate(" + ((tx - n0.x) * m).toFixed(1) + "px," + ((cy1 - n0.y) * m - out * 60).toFixed(1) + "px)";
                    c.style.opacity = String(coord < 1 ? 1 : 1 - sstep(.1, .45, out));
                    c.style.filter = reduced || out < .05 ? "" : "blur(" + (out * 14).toFixed(1) + "px)";
                } else {
                    c.style.transform = reduced ? "" : "translate(" + ((W / 2 - n0.x) * m * .75).toFixed(1) + "px," + ((cy1 - n0.y) * m).toFixed(1) + "px) scale(" + (1 - m * .7).toFixed(3) + ")";
                    c.style.opacity = String(1 - sstep(0, .4, m));
                    c.style.filter = reduced || m < .02 ? "" : "blur(" + (m * 12).toFixed(1) + "px)";
                }
                c.style.visibility = coord > 1.6 ? "hidden" : "";
            });
        }
        requestAnimationFrame(frame);
    })();
</script>   