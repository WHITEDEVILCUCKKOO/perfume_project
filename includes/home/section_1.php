
    <style>
        @property --acc {
            syntax: "<color>";
            inherits: true;
            initial-value: #eaa35c
        }

        :root {
            --acc: #eaa35c;
            transition: --acc .9s ease;
            --serif: "Fraunces", Georgia, serif;
            --sans: "Inter", system-ui, -apple-system, "Segoe UI", sans-serif
        }

        * {
            box-sizing: border-box
        }

        html,
        body {
            margin: 0;
            height: 100%;
            overflow: hidden;
            background: #000;
            color: #fff;
            font-family: var(--sans);
            -webkit-font-smoothing: antialiased
        }

        button {
            font: inherit;
            color: inherit;
            cursor: pointer;
            background: none;
            border: 0;
            padding: 0
        }

        button:focus-visible {
            outline: 2px solid var(--acc);
            outline-offset: 3px
        }

        #stage {
            position: fixed;
            inset: 0;
            overflow: hidden;
            background: #000;
            touch-action: pan-y
        }

        #cam {
            position: absolute;
            left: 0;
            top: 0;
            width: 100vw;
            height: 100vh;
            transform-origin: 0 0;
            will-change: transform
        }

        #wallw {
            position: absolute;
            inset: 0
        }

        .wall,
        .wallfx {
            position: absolute;
            left: -150vw;
            right: -150vw;
            top: -20vh;
            height: 99vh
        }

        .wall {
            background: #1b1b1d url(img/wall.jpg) repeat;
            background-size: 52vw auto;
            filter: brightness(1.22) contrast(1.15) saturate(.5)
        }

        .wallfx {
            background: radial-gradient(ellipse 55% 38% at 50% 30%, rgba(255, 255, 255, .11), transparent 70%), linear-gradient(to bottom, rgba(0, 0, 0, .4) 0, transparent 22%, transparent 55%, rgba(0, 0, 0, .93) 100%)
        }

        .floor {
            position: absolute;
            left: -150vw;
            right: -150vw;
            top: 79vh;
            height: 80vh;
            background: linear-gradient(#0b0b0d, #010101 70%);
            border-top: 1px solid rgba(255, 255, 255, .09)
        }

        #glows,
        #refls,
        #niches,
        #labels {
            position: absolute;
            inset: 0
        }

        .glow {
            position: absolute;
            pointer-events: none;
            mix-blend-mode: screen;
            opacity: .1;
            transition: opacity .6s, filter .7s;
            background: radial-gradient(ellipse at 50% 46%, color-mix(in srgb, var(--a) 60%, transparent), transparent 68%)
        }

        .glow.hot {
            opacity: .8
        }

        .refl {
            position: absolute;
            overflow: hidden;
            pointer-events: none;
            opacity: .8;
            -webkit-mask-image: linear-gradient(#000, transparent 88%);
            mask-image: linear-gradient(#000, transparent 88%);
            transition: filter .7s
        }

        .refl img {
            display: block;
            width: 100%;
            height: auto;
            aspect-ratio: .4807;
            object-fit: cover;
            transform: scaleY(-1);
            filter: blur(2.5px) saturate(1.25) brightness(.6);
            transition: filter .5s
        }

        .refl.hot img {
            filter: blur(2.5px) saturate(1.25) brightness(1)
        }

        .niche {
            position: absolute;
            overflow: hidden;
            background: radial-gradient(ellipse at 50% 0, color-mix(in srgb, var(--a) 32%, #000), #050505 72%);
            box-shadow: 0 0 0 1px #000, 0 1.5px 0 rgba(255, 255, 255, .16);
            transition: filter .7s
        }

        .niche img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            filter: brightness(.74);
            transition: filter .5s;
            user-select: none;
            -webkit-user-drag: none
        }

        .niche.hot img {
            filter: brightness(1.14)
        }

        .niche i {
            position: absolute;
            inset: 0;
            pointer-events: none
        }

        .shade {
            box-shadow: inset 0 26px 28px -8px rgba(0, 0, 0, .88), inset 0 0 20px rgba(0, 0, 0, .55), inset 8px 0 14px -8px rgba(0, 0, 0, .6), inset -8px 0 14px -8px rgba(0, 0, 0, .6)
        }

        .lamp {
            background: radial-gradient(ellipse 70% 20% at 50% 1%, color-mix(in srgb, var(--a) 55%, #fff), transparent 72%);
            mix-blend-mode: screen;
            opacity: 0;
            transition: opacity .5s
        }

        .wash {
            background: linear-gradient(to bottom, color-mix(in srgb, var(--a) 50%, transparent), transparent 62%);
            mix-blend-mode: screen;
            opacity: 0;
            transition: opacity .6s
        }

        .niche.hot .lamp,
        .niche.hot .wash {
            opacity: 1
        }

        .smoke {
            position: absolute;
            left: -12vw;
            width: 124vw;
            height: 21vw;
            top: calc(77vh - 21vw);
            mix-blend-mode: screen;
            pointer-events: none;
            transition: opacity 1s;
            -webkit-mask-image: linear-gradient(to right, transparent, #000 12%, #000 88%, transparent), linear-gradient(to bottom, transparent, #000 30%, #000 75%, transparent);
            -webkit-mask-composite: source-in;
            mask-image: linear-gradient(to right, transparent, #000 12%, #000 88%, transparent), linear-gradient(to bottom, transparent, #000 30%, #000 75%, transparent);
            mask-composite: intersect
        }

        .smoke video {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: bottom
        }

        .smoke video:first-child {
            opacity: .52
        }

        .smoke video:last-child {
            opacity: .34;
            transform: scaleX(-1)
        }

        .lbl {
            position: absolute;
            text-align: center;
            opacity: 0;
            transition: opacity .5s;
            pointer-events: none
        }

        .lbl.hot {
            opacity: 1
        }

        .lbl b {
            display: block;
            font: italic 300 clamp(15px, 1.55vw, 24px)/1.2 var(--serif);
            color: #fff
        }

        .lbl small {
            display: block;
            margin-top: 5px;
            font: 500 clamp(8px, .7vw, 10px)/1 var(--sans);
            letter-spacing: .24em;
            color: var(--acc)
        }

        body.zoom .niche:not(.sel),
        body.zoom .refl:not(.sel),
        body.zoom .glow:not(.sel) {
            filter: blur(7px) brightness(.22)
        }

        body.zoom .lbl {
            opacity: 0
        }

        body.zoom .smoke {
            opacity: .5
        }

        /* overlays */
        .vig {
            position: fixed;
            inset: 0;
            pointer-events: none;
            background: radial-gradient(ellipse at 50% 45%, transparent 45%, rgba(0, 0, 0, .78) 100%)
        }

        .grain {
            position: fixed;
            inset: -50%;
            pointer-events: none;
            opacity: .075;
            mix-blend-mode: overlay;
            animation: gr 1s steps(6) infinite;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='220'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='2' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E")
        }

        @keyframes gr {
            0% {
                transform: translate(0, 0)
            }

            20% {
                transform: translate(-3%, 2%)
            }

            40% {
                transform: translate(2%, -3%)
            }

            60% {
                transform: translate(-2%, -1%)
            }

            80% {
                transform: translate(3%, 3%)
            }

            100% {
                transform: translate(0, 0)
            }
        }

        #shade {
            position: fixed;
            inset: 0;
            pointer-events: none;
            opacity: 0;
            transition: opacity 1s;
            background: linear-gradient(90deg, #000 0, #000 10%, rgba(0, 0, 0, .6) 24%, transparent 35%), linear-gradient(270deg, rgba(0, 0, 0, .5), transparent 24%)
        }

        body.zoom #shade {
            opacity: 1
        }

        #curtain {
            position: fixed;
            inset: 0;
            background: #000;
            z-index: 99;
            transition: opacity 1.4s ease .1s
        }

        #curtain.gone {
            opacity: 0;
            pointer-events: none
        }

        /* UI */
        #logo {
            position: fixed;
            z-index: 20;
            left: clamp(20px, 3.4vw, 52px);
            top: calc(env(safe-area-inset-top, 0px) + 26px);
            text-align: left;
            text-shadow: 0 2px 16px rgba(0, 0, 0, .9)
        }

        #logo b {
            display: block;
            font: 800 15px/1 var(--sans);
            letter-spacing: .3em
        }

        #logo small {
            display: block;
            margin-top: 7px;
            font: 500 7.5px/1 var(--sans);
            letter-spacing: .42em;
            color: rgba(255, 255, 255, .55)
        }

        #pill {
            position: fixed;
            z-index: 20;
            left: 50%;
            transform: translateX(-50%);
            top: calc(env(safe-area-inset-top, 0px) + 24px);
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 9px 18px;
            border-radius: 99px;
            background: rgba(255, 255, 255, .07);
            border: 1px solid rgba(255, 255, 255, .16);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            font: 500 10px/1 var(--sans);
            letter-spacing: .22em;
            text-transform: uppercase;
            white-space: nowrap
        }

        #pill .dot {
            opacity: .4
        }

        #pill button:hover {
            color: var(--acc)
        }

        #badge {
            display: inline-grid;
            place-items: center;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            margin-left: 6px;
            border-radius: 99px;
            background: var(--acc);
            color: #000;
            font-weight: 600;
            letter-spacing: 0;
            transition: background .9s
        }

        #badge.pop {
            animation: pop .45s cubic-bezier(.3, 1.8, .5, 1)
        }

        @keyframes pop {
            0% {
                transform: scale(1)
            }

            40% {
                transform: scale(1.5)
            }

            100% {
                transform: scale(1)
            }
        }

        .hero {
            position: fixed;
            z-index: 10;
            left: clamp(20px, 3.4vw, 52px);
            bottom: calc(env(safe-area-inset-bottom, 0px) + 4.5vh);
            max-width: min(560px, 60vw);
            transition: opacity .8s;
            pointer-events: none
        }

        .hero p {
            margin: 0;
            font: 500 9px/1.4 var(--sans);
            letter-spacing: .3em;
            color: rgba(255, 255, 255, .6)
        }

        .hero h1 {
            margin: 10px 0 10px;
            font: 300 clamp(34px, 4.6vw, 68px)/1 var(--serif);
            letter-spacing: -.015em
        }

        .hero h1 em {
            color: var(--acc)
        }

        .hero span {
            font: 400 12px/1.5 var(--sans);
            color: rgba(255, 255, 255, .6)
        }

        .hint {
            position: fixed;
            z-index: 10;
            right: clamp(20px, 3.4vw, 52px);
            bottom: calc(env(safe-area-inset-bottom, 0px) + 4.5vh);
            display: flex;
            align-items: center;
            gap: 12px;
            font: 500 9px/1 var(--sans);
            letter-spacing: .26em;
            color: rgba(255, 255, 255, .7);
            transition: opacity .8s;
            pointer-events: none
        }

        .hint i {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--acc);
            box-shadow: 0 0 12px 2px var(--acc)
        }

        body.zoom .hero,
        body.zoom .hint {
            opacity: 0
        }

        /* panel */
        .panel {
            position: fixed;
            z-index: 30;
            left: clamp(24px, 5vw, 72px);
            top: 50%;
            width: 290px;
            transform: translateY(-50%);
            visibility: hidden;
            transition: visibility 0s .6s
        }

        .panel.in {
            visibility: visible;
            transition: none
        }

        .st {
            opacity: 0;
            filter: blur(8px);
            transform: translateY(14px);
            transition: opacity .35s, filter .35s, transform .35s
        }

        .panel.in .st {
            opacity: 1;
            filter: none;
            transform: none;
            transition: opacity .8s var(--d, 0s), filter .8s var(--d, 0s), transform .8s var(--d, 0s) cubic-bezier(.2, .8, .2, 1)
        }

        .back {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 10px 17px;
            border-radius: 99px;
            border: 1px solid rgba(255, 255, 255, .38);
            background: rgba(255, 255, 255, .09);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            font: 600 10px/1 var(--sans);
            letter-spacing: .2em;
            text-transform: uppercase;
            margin-bottom: 34px
        }

        .back:hover {
            color: var(--acc);
            border-color: var(--acc)
        }

        .back span {
            display: inline-block;
            transition: transform .3s
        }

        .back:hover span {
            transform: translateX(-4px)
        }

        .eb {
            font: 500 9px/1.4 var(--sans);
            letter-spacing: .3em;
            color: var(--acc);
            text-transform: uppercase;
            margin-bottom: 14px
        }

        #nm {
            margin: 0 0 16px;
            font: 300 clamp(36px, 3.6vw, 50px)/1.02 var(--serif);
            letter-spacing: -.015em
        }

        #nm .L {
            display: inline-block;
            opacity: 0;
            filter: blur(6px);
            transform: translateY(.4em);
            transition: opacity .3s, filter .3s, transform .3s;
            white-space: pre
        }

        .panel.in #nm .L {
            opacity: 1;
            filter: none;
            transform: none;
            transition: opacity .7s calc(.2s + var(--i)*.04s), filter .7s calc(.2s + var(--i)*.04s), transform .7s calc(.2s + var(--i)*.04s) cubic-bezier(.2, .8, .2, 1)
        }

        #nm .it {
            font-style: italic;
            color: var(--acc)
        }

        .ds {
            margin: 0 0 22px;
            font: 400 13px/1.6 var(--sans);
            color: rgba(255, 255, 255, .66)
        }

        .nr {
            display: flex;
            gap: 14px;
            padding: 11px 0;
            border-top: 1px solid rgba(255, 255, 255, .13);
            font-size: 12px;
            line-height: 1.4
        }

        .nr:last-child {
            border-bottom: 1px solid rgba(255, 255, 255, .13)
        }

        .nr span {
            flex: none;
            width: 44px;
            font: 600 8.5px/1.7 var(--sans);
            letter-spacing: .24em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .5)
        }

        .nr em {
            font: italic 300 14px/1.3 var(--serif);
            color: #fff
        }

        .pr {
            display: flex;
            align-items: baseline;
            gap: 14px;
            margin: 22px 0 18px
        }

        .pr b {
            font: 300 30px/1 var(--serif)
        }

        .pr small {
            font: 500 8.5px/1.4 var(--sans);
            letter-spacing: .24em;
            color: rgba(255, 255, 255, .55)
        }

        .add {
            font: 600 10.5px/1 var(--sans);
            letter-spacing: .24em;
            text-transform: uppercase;
            padding-bottom: 7px;
            border-bottom: 1px solid var(--acc);
            transition: color .3s, letter-spacing .3s
        }

        .add:hover {
            color: var(--acc);
            letter-spacing: .28em
        }

        .ft {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 34px;
            font: 500 8.5px/1 var(--sans);
            letter-spacing: .26em;
            color: rgba(255, 255, 255, .45)
        }

        .pg {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255, 255, 255, .8)
        }

        .pg button {
            font-size: 20px;
            line-height: 1;
            padding: 4px 6px;
            color: #fff
        }

        .pg button:hover {
            color: var(--acc)
        }

        @media (max-width:760px) {
            .panel {
                left: 0;
                right: 0;
                top: auto;
                bottom: 0;
                width: auto;
                transform: none;
                padding: 70px 24px calc(env(safe-area-inset-bottom, 0px) + 22px);
                background: linear-gradient(to top, #000 60%, transparent)
            }

            .back {
                margin-bottom: 18px
            }

            #nm {
                font-size: 34px;
                margin-bottom: 10px
            }

            .ds {
                font-size: 12px;
                margin-bottom: 12px
            }

            .nr {
                padding: 7px 0
            }

            .pr {
                margin: 12px 0 12px
            }

            .ft {
                margin-top: 16px
            }

            #shade {
                background: linear-gradient(to top, #000 0, transparent 55%)
            }

            .hero {
                max-width: 86vw
            }

            .hero h1 {
                font-size: 34px
            }

            .hint {
                display: none
            }

            #pill {
                font-size: 9px;
                gap: 9px;
                padding: 8px 14px
            }
        }

        @media (max-width:760px) and (max-height:720px) {
            .ds {
                display: none
            }
        }

        @media (prefers-reduced-motion:reduce) {
            .grain {
                animation: none
            }

            .st,
            #nm .L {
                transition: none !important
            }

            #badge.pop {
                animation: none
            }
        }
    </style>
    <div id="stage">
        <div id="cam">
            <div id="wallw">
                <div class="wall"></div>
                <div class="wallfx"></div>
            </div>
            <div class="floor"></div>
            <div id="glows"></div>
            <div id="refls"></div>
            <div id="niches"></div>
            <div class="smoke" aria-hidden="true">
                <video muted autoplay loop playsinline preload="auto">
                    <source src="img/smoke.mp4" type="video/mp4">
                    <source src="img/smoke.webm" type="video/webm">
                </video>
                <video muted autoplay loop playsinline preload="auto">
                    <source src="img/smoke.mp4" type="video/mp4">
                    <source src="img/smoke.webm" type="video/webm">
                </video>
            </div>
            <div id="labels"></div>
        </div>
    </div>
    <div class="vig"></div>
    <div class="grain" aria-hidden="true"></div>
    <div id="shade"></div>

    <button id="logo" type="button" aria-label="Back to the wall"><b>BASALTE</b><small>MAISON DE PARFUM</small></button>
    <div id="pill"><button type="button" id="col">Collection</button><span class="dot">·</span><span>Bag<b id="badge">0</b></span></div>

    <div class="hero">
        <p>MAISON DE PARFUM · COLLECTION Nº1</p>
        <h1>The <em>night</em> collection</h1><span>Four extraits and one pièce unique, made in small batches.</span>
    </div>
    <div class="hint"><i></i><span id="hn"></span></div>

    <aside class="panel" id="panel" aria-live="polite">
        <button type="button" class="back st" id="back" style="--d:0s"><span>←</span> Back to the wall</button>
        <div class="eb st" id="eb" style="--d:.1s"></div>
        <h2 id="nm"></h2>
        <p class="ds st" id="ds" style="--d:.5s"></p>
        <div class="st" id="nt" style="--d:.6s"></div>
        <div class="pr st" style="--d:.7s"><b id="pp"></b><small id="pt"></small></div>
        <button type="button" class="add st" id="add" style="--d:.8s"></button>
        <div class="ft st" style="--d:.9s"><span>ESC TO RETURN</span><span class="pg"><button type="button" id="prev" aria-label="Previous perfume">‹</button><span id="cnt"></span><button type="button" id="next" aria-label="Next perfume">›</button></span></div>
    </aside>
    <div id="curtain"></div>

    <script>
        (function() {
            var D = [{
                    n: "Ambre |Nuit",
                    k: "ambre",
                    c: "#eaa35c",
                    p: 165,
                    eb: "EXTRAIT DE PARFUM",
                    d: "Smoked vanilla warmed by embers, a candle left burning in an empty chapel.",
                    t: "Bergamot, pink pepper",
                    h: "Labdanum, tonka",
                    b: "Smoked vanilla, oud"
                },
                {
                    n: "Rose |Lune",
                    k: "rose",
                    c: "#f4a9c8",
                    p: 170,
                    eb: "EXTRAIT DE PARFUM",
                    d: "A rose opening under moonlight, pale, cool and faintly electric.",
                    t: "Lychee, pink pepper",
                    h: "Turkish rose, peony",
                    b: "White musk, ambrette"
                },
                {
                    n: "Ga|let",
                    k: "galet",
                    c: "#c8dcb4",
                    p: 160,
                    eb: "EXTRAIT DE PARFUM",
                    d: "A cool river stone held in the palm, mineral, quiet and endlessly smooth.",
                    t: "Fig leaf, bergamot",
                    h: "Mineral accord, iris",
                    b: "Vetiver, cashmeran"
                },
                {
                    n: "Saphir |Nocturne",
                    k: "saphir",
                    c: "#7d93ff",
                    p: 480,
                    eb: "EXTRAIT DE PARFUM",
                    d: "Midnight cut like a gemstone, blue iris and wood glittering in the dark.",
                    t: "Bergamot, juniper",
                    h: "Blue iris, violet leaf",
                    b: "Guaiac wood, ambergris"
                },
                {
                    n: "Le |Souverain",
                    k: "souverain",
                    c: "#ecc97f",
                    p: 5000,
                    one: true,
                    eb: "PIÈCE UNIQUE",
                    d: "One flacon, one owner: saffron and aged oud wrapped in gold and diamonds.",
                    t: "Saffron, Calabrian bergamot",
                    h: "Rose de Mai, orris butter",
                    b: "Aged oud, Mysore sandalwood"
                }
            ];
            var $ = function(s) {
                return document.querySelector(s);
            };
            var reduce = matchMedia("(prefers-reduced-motion: reduce)").matches;
            var cam = $("#cam"),
                wallw = $("#wallw"),
                body = document.body,
                root = document.documentElement;
            var vw, vh, mob, W, H, cx = [],
                cy = [],
                E = [];
            var idx = 2,
                mode = "wall",
                v = {},
                anim = null,
                bag = 0,
                swiped = 0;
            var plain = function(n) {
                return n.replace("|", "");
            };
            var fmt = function(p) {
                return "€" + p.toLocaleString("en-US");
            };
            var pad = function(n) {
                return (n < 10 ? "0" : "") + n;
            };

            /* ---- build ---- */
            var gl = $("#glows"),
                rf = $("#refls"),
                nc = $("#niches"),
                lb = $("#labels");
            D.forEach(function(d, i) {
                var src = "img/" + d.k + ".jpg",
                    er = "this.style.display='none'";
                var g = document.createElement("div");
                g.className = "glow";
                g.style.setProperty("--a", d.c);
                var r = document.createElement("div");
                r.className = "refl";
                r.innerHTML = '<img src="' + src + '" alt="" onerror="' + er + '">';
                var n = document.createElement("button");
                n.type = "button";
                n.className = "niche";
                n.style.setProperty("--a", d.c);
                n.setAttribute("aria-label", plain(d.n) + ", Nº" + pad(i + 1) + ", " + fmt(d.p));
                n.innerHTML = '<img src="' + src + '" alt="" draggable="false" onerror="' + er + '"><i class="shade"></i><i class="lamp"></i><i class="wash"></i>';
                var l = document.createElement("div");
                l.className = "lbl";
                l.innerHTML = "<b>" + plain(d.n) + "</b><small>Nº" + pad(i + 1) + " · " + fmt(d.p) + "</small>";
                gl.appendChild(g);
                rf.appendChild(r);
                nc.appendChild(n);
                lb.appendChild(l);
                E.push({
                    g: g,
                    r: r,
                    n: n,
                    l: l
                });
                n.addEventListener("mouseenter", function() {
                    hot(i);
                });
                n.addEventListener("mouseleave", function() {
                    hot(-1);
                });
                n.addEventListener("focus", function() {
                    if (mode === "wall") hot(i);
                });
                n.addEventListener("blur", function() {
                    hot(-1);
                });
                n.addEventListener("click", function() {
                    if (swiped > performance.now()) return;
                    if (mode === "wall") open(i);
                    else if (i !== idx) go(i);
                });
            });

            /* ---- geometry ---- */
            function layout() {
                vw = innerWidth;
                vh = innerHeight;
                mob = vw <= 760;
                W = mob ? .42 * vw : Math.min(.124 * vw, .25 * vh);
                H = W / .4807;
                var gap = .52 * W,
                    total = 5 * W + 4 * gap,
                    x0 = (vw - total) / 2,
                    bot = .72 * vh,
                    top = bot - H;
                D.forEach(function(d, i) {
                    var x = x0 + i * (W + gap);
                    cx[i] = x + W / 2;
                    cy[i] = top + H / 2;
                    var e = E[i],
                        s = function(el, l, t, w, h) {
                            el.style.left = l + "px";
                            el.style.top = t + "px";
                            el.style.width = w + "px";
                            if (h) el.style.height = h + "px";
                        };
                    s(e.n, x, top, W, H);
                    s(e.g, cx[i] - W * 1.15, top - H * .12, W * 2.3, H * 1.3);
                    s(e.r, x, .79 * vh, W, H * .55);
                    s(e.l, x - 20, bot + .02 * vh, W + 40);
                });
            }

            function restView() {
                return {
                    wx: mob ? cx[idx] : vw / 2,
                    wy: vh / 2,
                    sx: vw / 2,
                    sy: vh / 2,
                    s: 1
                };
            }

            function detailView(i) {
                return mob ? {
                        wx: cx[i],
                        wy: cy[i],
                        sx: vw / 2,
                        sy: .32 * vh,
                        s: .5 * vh / H
                    } :
                    {
                        wx: cx[i],
                        wy: cy[i],
                        sx: .5 * vw,
                        sy: .44 * vh,
                        s: 1.12 * vh / H
                    };
            }

            function tween(t, dur) {
                anim = {
                    f: {
                        wx: v.wx,
                        wy: v.wy,
                        sx: v.sx,
                        sy: v.sy,
                        s: v.s
                    },
                    t: t,
                    dur: reduce ? 0 : dur,
                    t0: performance.now()
                };
            }

            /* ---- state ---- */
            function accent(i) {
                root.style.setProperty("--acc", D[i].c);
                $("#hn").textContent = plain(D[i].n).toUpperCase() + " · SELECT TO COME CLOSER";
            }

            function hot(i) {
                if (mode !== "wall") i = -1;
                E.forEach(function(e, j) {
                    [e.g, e.r, e.n, e.l].forEach(function(x) {
                        x.classList.toggle("hot", j === i);
                    });
                });
                if (i >= 0 && !mob) idx = i;
                accent(i >= 0 ? i : idx);
            }

            function mark(i) {
                E.forEach(function(e, j) {
                    [e.g, e.r, e.n].forEach(function(x) {
                        x.classList.toggle("sel", j === i);
                    });
                });
            }

            var nm = $("#nm"),
                panel = $("#panel");

            function fill(i) {
                var d = D[i],
                    parts = d.n.split("|"),
                    k = 0,
                    h = "";
                parts.forEach(function(p, pi) {
                    h += '<span class="' + (pi ? "it" : "") + '">';
                    p.split("").forEach(function(ch) {
                        h += '<span class="L" style="--i:' + (k++) + '">' + (ch === " " ? "&nbsp;" : ch) + "</span>";
                    });
                    h += "</span>";
                });
                nm.innerHTML = h;
                nm.setAttribute("aria-label", plain(d.n));
                $("#eb").textContent = "Nº" + pad(i + 1) + " — " + d.eb;
                $("#ds").textContent = d.d;
                $("#nt").innerHTML = [
                    ["Top", d.t],
                    ["Heart", d.h],
                    ["Base", d.b]
                ].map(function(r) {
                    return '<div class="nr"><span>' + r[0] + "</span><em>" + r[1] + "</em></div>";
                }).join("");
                $("#pp").textContent = fmt(d.p);
                $("#pt").textContent = d.one ? "PIÈCE UNIQUE · 1 OF 1" : "EXTRAIT · 100 ML";
                $("#add").textContent = d.one ? "REQUEST A PRIVATE VIEWING →" : "ADD TO BAG →";
                $("#cnt").textContent = pad(i + 1) + " / " + pad(D.length);
            }

            function open(i) {
                idx = i;
                mode = "detail";
                hot(-1);
                body.classList.add("zoom");
                mark(i);
                accent(i);
                fill(i);
                tween(detailView(i), 1400);
                setTimeout(function() {
                    if (mode === "detail") {
                        panel.classList.add("in");
                        $("#back").focus({
                            preventScroll: true
                        });
                    }
                }, reduce ? 0 : 650);
            }

            function go(i) {
                i = (i + D.length) % D.length;
                idx = i;
                mark(i);
                accent(i);
                tween(detailView(i), 1200);
                panel.classList.remove("in");
                setTimeout(function() {
                    if (mode === "detail") {
                        fill(i);
                        void panel.offsetWidth;
                        panel.classList.add("in");
                    }
                }, reduce ? 0 : 260);
            }

            function close() {
                if (mode !== "detail") return;
                mode = "wall";
                panel.classList.remove("in");
                body.classList.remove("zoom");
                mark(-1);
                tween(restView(), 1400);
                accent(idx);
                E[idx].n.focus({
                    preventScroll: true
                });
            }

            function swipe(dir) {
                if (mode === "detail") return go(idx + dir);
                idx = Math.max(0, Math.min(D.length - 1, idx + dir));
                accent(idx);
                tween(restView(), 800);
            }

            /* ---- UI wiring ---- */
            $("#back").onclick = close;
            $("#logo").onclick = close;
            $("#col").onclick = close;
            $("#prev").onclick = function() {
                go(idx - 1);
            };
            $("#next").onclick = function() {
                go(idx + 1);
            };
            $("#add").onclick = function() {
                var b = $("#add");
                if (D[idx].one) {
                    b.textContent = "REQUEST RECEIVED ✓";
                    return;
                }
                bag++;
                var bd = $("#badge");
                bd.textContent = bag;
                bd.classList.remove("pop");
                void bd.offsetWidth;
                bd.classList.add("pop");
                b.textContent = "ADDED ✓";
                setTimeout(function() {
                    if (mode === "detail") b.textContent = "ADD TO BAG →";
                }, 1400);
            };
            addEventListener("keydown", function(e) {
                if (e.key === "Escape") close();
                else if (e.key === "ArrowRight" || e.key === "ArrowLeft") {
                    var d = e.key === "ArrowRight" ? 1 : -1;
                    if (mode === "detail") {
                        e.preventDefault();
                        go(idx + d);
                    } else {
                        var j = Math.max(0, Math.min(D.length - 1, (document.activeElement === E[idx].n || E.some(function(x) {
                            return x.n === document.activeElement;
                        }) ? idx : idx) + d));
                        idx = j;
                        E[j].n.focus();
                    }
                }
            });
            var mx = 0,
                my = 0,
                dx = 0,
                dy = 0,
                tx0 = 0,
                ty0 = 0;
            addEventListener("pointermove", function(e) {
                mx = (e.clientX / vw - .5) * 2;
                my = (e.clientY / vh - .5) * 2;
            });
            $("#stage").addEventListener("touchstart", function(e) {
                tx0 = e.touches[0].clientX;
                ty0 = e.touches[0].clientY;
            }, {
                passive: true
            });
            $("#stage").addEventListener("touchend", function(e) {
                var t = e.changedTouches[0],
                    ddx = t.clientX - tx0,
                    ddy = t.clientY - ty0;
                if (Math.abs(ddx) > 50 && Math.abs(ddx) > Math.abs(ddy)) {
                    swiped = performance.now() + 350;
                    swipe(ddx < 0 ? 1 : -1);
                }
            }, {
                passive: true
            });
            addEventListener("resize", function() {
                layout();
                if (!anim) v = mode === "wall" ? restView() : detailView(idx);
            });

            /* ---- frame loop ---- */
            var intro = 0;

            function frame(now) {
                if (anim) {
                    var p = anim.dur ? Math.min(1, (now - anim.t0) / anim.dur) : 1;
                    var e = p < .5 ? 4 * p * p * p : 1 - Math.pow(-2 * p + 2, 3) / 2,
                        f = anim.f,
                        t = anim.t;
                    ["wx", "wy", "sx", "sy"].forEach(function(k) {
                        v[k] = f[k] + (t[k] - f[k]) * e;
                    });
                    v.s = f.s * Math.pow(t.s / f.s, e);
                    if (p >= 1) anim = null;
                }
                var k = 1;
                if (!reduce) {
                    var ip = intro ? Math.min(1, (now - intro) / 2600) : 0;
                    k = 1 + .07 * Math.pow(1 - ip, 3);
                    var s = now / 1000;
                    dx += (-mx * 16 - dx) * .06;
                    dy += (-my * 16 - dy) * .06;
                    var sx = dx + Math.sin(s * .6) * 2,
                        sy = dy + Math.cos(s * .45) * 1.6;
                } else {
                    sx = 0;
                    sy = 0;
                }
                var se = v.s * k;
                cam.style.transform = "translate3d(" + (v.sx - v.wx * se + sx) + "px," + (v.sy - v.wy * se + sy) + "px,0) scale(" + se + ")";
                wallw.style.transform = "translate(" + (-sx * .45) + "px," + (-sy * .45) + "px)";
                requestAnimationFrame(frame);
            }

            /* ---- boot ---- */
            layout();
            v = restView();
            accent(idx);
            var vids = document.querySelectorAll(".smoke video");
            vids[1].addEventListener("loadedmetadata", function() {
                try {
                    vids[1].currentTime = vids[1].duration / 2;
                } catch (e) {}
            });
            var waits = Array.prototype.map.call(document.querySelectorAll(".niche img"), function(im) {
                return new Promise(function(res) {
                    if (im.complete) res();
                    else {
                        im.onload = res;
                        im.onerror = res;
                    }
                });
            });
            waits.push(new Promise(function(res) {
                var w = new Image();
                w.onload = w.onerror = res;
                w.src = "img/wall.jpg";
            }));
            Promise.race([Promise.all(waits), new Promise(function(r) {
                setTimeout(r, 4500);
            })]).then(function() {
                $("#curtain").classList.add("gone");
                intro = performance.now();
            });
            requestAnimationFrame(frame);
        })();
    </script>