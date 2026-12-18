<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<!-- <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;1,9..144,300;1,9..144,400&family=Inter:wght@400;500;600;800&display=swap" rel="stylesheet"> -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    * {
        padding: 0;
        margin: 0;
        box-sizing: border-box;


    }
</style>


</head>

<body>


    <style>
        .pfHeadX93 {
            position: sticky;
            top: 0;
            z-index: 80;
            background: #fff;
            color: #24243a;
            font-family: Poppins, Arial, sans-serif;
            isolation: isolate;
            box-shadow: 0 4px 20px #25243e12
        }

        .pfHeadX93,
        .pfHeadX93 * {
            box-sizing: border-box
        }

        .pfHeadX93 a {
            color: inherit;
            text-decoration: none
        }

        .pfHeadX93 button {
            font: inherit;
            color: inherit;
            cursor: pointer;
            background: none;
            border: 0
        }

        .pfHeadX93-top {
            text-align: center;
            /* background: #20202b; */
            color: white;
            padding: 9px 15px;
            font-size: 11px;
            letter-spacing: 1.5px
        }

        .pfHeadX93-main {
            max-width: 1440px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
            padding: 18px 35px
        }

        .pfHeadX93-brand {
            font: 28px Georgia, serif;
            letter-spacing: 5px;
            white-space: nowrap
        }

        .pfHeadX93-brand small {
            display: block;
            font: 9px Poppins, Arial, sans-serif;
            letter-spacing: 3px;
            margin-top: 5px
        }

        .pfHeadX93-search {
            display: flex;
            align-items: center;
            flex: 1;
            max-width: 480px;
            background: #f5f5fa;
            border: 1px solid #e4e3ed;
            border-radius: 40px;
            padding: 4px 12px
        }

        .pfHeadX93-search input {
            min-width: 0;
            width: 100%;
            border: 0;
            background: transparent;
            padding: 10px;
            font: inherit;
            font-size: 13px;
            color: #24243a;
            outline: none
        }

        .pfHeadX93-search:focus-within {
            outline: 2px solid #6855ae
        }

        .pfHeadX93-actions {
            display: flex;
            align-items: center;
            gap: 20px
        }

        .pfHeadX93-action {
            position: relative;
            display: grid;
            place-items: center;
            gap: 4px;
            font-size: 10px
        }

        .pfHeadX93 svg {
            width: 23px;
            height: 23px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.6;
            stroke-linecap: round;
            stroke-linejoin: round
        }

        .pfHeadX93-count {
            position: absolute;
            top: -6px;
            right: -8px;
            background: #6254b6;
            color: white;
            border-radius: 20px;
            padding: 2px 5px;
            font-size: 10px
        }

        .pfHeadX93-nav {
            display: flex;
            justify-content: center;
            gap: 35px;
            border-top: 1px solid #ededf2;
            padding: 13px 20px;
            font-size: 13px
        }

        .pfHeadX93-nav a:hover,
        .pfHeadX93-action:hover {
            color: #6254b6
        }

        .pfHeadX93-drop {
            position: relative
        }

        .pfHeadX93-drop summary {
            cursor: pointer
        }

        .pfHeadX93-dropList {
            position: absolute;
            top: calc(100% + 12px);
            left: 0;
            background: white;
            box-shadow: 0 8px 25px #20202b22;
            border-radius: 8px;
            padding: 12px;
            min-width: 170px;
            display: grid;
            gap: 12px;
            z-index: 5
        }

        .pfHeadX93-wave {
            position: absolute;
            top: 0;
            width: 100%;
            transform: rotate(180deg);
            /* position: relative; */
            height: 30px;
            overflow: hidden;
            background: white;
            pointer-events: none;
        }

        .pfHeadX93-wave canvas {
            display: block;
            width: 100%;
            height: 100%
        }

        .pfHeadX93 .pfHeadX93-toggle {
            display: none
        }

        .pfHeadX93 a:focus-visible,
        .pfHeadX93 button:focus-visible,
        .pfHeadX93 summary:focus-visible {
            outline: 2px solid #6855ae;
            outline-offset: 4px
        }

        @media(max-width:800px) {
            .pfHeadX93-main {
                padding: 14px 18px;
                gap: 14px;
                flex-wrap: wrap
            }

            .pfHeadX93-brand {
                font-size: 22px;
                letter-spacing: 3px
            }

            .pfHeadX93-brand small {
                font-size: 7px;
                letter-spacing: 2px
            }

            .pfHeadX93-actions {
                gap: 13px
            }

            .pfHeadX93-action span:not(.pfHeadX93-count) {
                display: none
            }

            .pfHeadX93 .pfHeadX93-toggle {
                display: grid;
                place-items: center;
                padding: 0
            }

            .pfHeadX93-search {
                order: 3;
                flex: 1 0 100%;
                max-width: none
            }

            .pfHeadX93-nav {
                display: none;
                flex-direction: column;
                gap: 18px;
                max-height: 55vh;
                overflow: auto;
                padding: 20px
            }

            .pfHeadX93-nav.pfHeadX93-open {
                display: flex
            }

            .pfHeadX93-dropList {
                position: static;
                box-shadow: none;
                padding: 15px 0 0 15px
            }

            .pfHeadX93-wave {
                height: 20px
            }
        }
    </style>
    <header class="pfHeadX93" id="pfHeadX93">
        <div class="pfHeadX93-top">DISCOVER YOUR SIGNATURE SCENT — EXPLORE THE COLLECTION</div>
        <div class="pfHeadX93-main">
            <a class="pfHeadX93-brand" href="index.php">BASALTE<small>MAISON DE PARFUM</small></a>
            <form class="pfHeadX93-search" action="shop.php" method="get" role="search"><button type="submit" aria-label="Search"><svg viewBox="0 0 24 24">
                        <circle cx="10" cy="10" r="6" />
                        <path d="m15 15 5 5" />
                    </svg></button><input name="q" type="search" placeholder="Search your favourite fragrance..." aria-label="Search products" required></form>
            <div class="pfHeadX93-actions">
                <a class="pfHeadX93-action" href="/admin/admin/login.php" aria-label="Account"><svg viewBox="0 0 24 24">
                        <circle cx="12" cy="7" r="4" />
                        <path d="M4 21v-3a8 8 0 0 1 16 0v3" />
                    </svg><span>Account</span></a>
                <a class="pfHeadX93-action" href="wishlist.php" aria-label="Wishlist"><svg viewBox="0 0 24 24">
                        <path d="M12 21 3 12C-2 5 7 0 12 7c5-7 14-2 9 5Z" />
                    </svg><span>Wishlist</span></a>
                <a class="pfHeadX93-action" href="cart.php" aria-label="Shopping bag"><svg viewBox="0 0 24 24">
                        <rect x="3" y="7" width="18" height="15" rx="2" />
                        <path d="M8 8V5a4 4 0 0 1 8 0v3" />
                    </svg><span>Bag</span><span class="pfHeadX93-count">0</span></a>
                <button class="pfHeadX93-toggle" type="button" aria-label="Toggle menu" aria-expanded="false" aria-controls="pfHeadX93Nav"><svg viewBox="0 0 24 24">
                        <path d="M3 6h18M3 12h18M3 18h18" />
                    </svg></button>
            </div>
        </div>
        <nav class="pfHeadX93-nav" id="pfHeadX93Nav" aria-label="Shop navigation"><a href="index.php">Home</a><a href="shop.php">Shop All</a>
            <details class="pfHeadX93-drop">
                <summary>Collections</summary>
                <div class="pfHeadX93-dropList"><a href="shop.php?category=men">Men</a><a href="shop.php?category=women">Women</a><a href="shop.php?category=unisex">Unisex</a></div>
            </details><a href="shop.php?category=men">Men</a><a href="shop.php?category=women">Women</a><a href="shop.php?category=unisex">Unisex</a><a href="shop.php?category=gifts">Gift Sets</a><a href="about.php">About Us</a>
        </nav>
        <div class="pfHeadX93-wave" aria-hidden="true"><canvas></canvas></div>
    </header>
    <script>
        (() => {
            'use strict';
            const root = document.getElementById('pfHeadX93');
            if (!root || root.dataset.pfHeadX93Ready) return;
            root.dataset.pfHeadX93Ready = '1';
            const toggle = root.querySelector('.pfHeadX93-toggle'),
                nav = root.querySelector('.pfHeadX93-nav'),
                drop = root.querySelector('.pfHeadX93-drop');

            function close() {
                nav.classList.remove('pfHeadX93-open');
                toggle.setAttribute('aria-expanded', 'false');
                drop.open = false
            }
            toggle.addEventListener('click', () => {
                const open = nav.classList.toggle('pfHeadX93-open');
                toggle.setAttribute('aria-expanded', String(open))
            });
            root.addEventListener('keydown', e => {
                if (e.key === 'Escape') {
                    close();
                    if (toggle.getClientRects().length) toggle.focus()
                }
            });
            nav.addEventListener('click', e => {
                if (e.target.closest('a')) close()
            });
            document.addEventListener('pointerdown', e => {
                if (!root.contains(e.target)) close()
            }, {
                passive: true
            });
            const canvas = root.querySelector('canvas'),
                ctx = canvas.getContext('2d');
            if (!ctx) return;
            let w = 0,
                h = 0,
                raf = 0,
                visible = true,
                target = 0,
                mouse = 0;
            const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;

            function draw(t) {
                mouse += (target - mouse) * .05;
                ctx.clearRect(0, 0, w, h);
                for (let j = 0; j < 3; j++) {
                    const g = ctx.createLinearGradient(0, 0, w, h);
                    g.addColorStop(0, j === 0 ? '#22223c' : '#51477e');
                    g.addColorStop(.35, '#6855ae');
                    g.addColorStop(.65, '#83caff');
                    g.addColorStop(1, '#434c98');
                    ctx.fillStyle = g;
                    ctx.globalAlpha = j === 0 ? 1 : .65;
                    ctx.beginPath();
                    ctx.moveTo(0, h);
                    for (let x = 0; x <= w + 4; x += 4) {
                        const y = h * (.25 + j * .18) + Math.sin(x * .012 + t * .0008 + j + mouse) * h * .16 + Math.sin(x * .005 - t * .0005 + j) * h * .13;
                        ctx.lineTo(x, y)
                    }
                    ctx.lineTo(w, h);
                    ctx.closePath();
                    ctx.fill()
                }
                ctx.globalAlpha = 1
            }

            function size() {
                const r = canvas.getBoundingClientRect(),
                    d = Math.min(devicePixelRatio || 1, 2);
                w = r.width;
                h = r.height;
                canvas.width = Math.round(w * d);
                canvas.height = Math.round(h * d);
                ctx.setTransform(d, 0, 0, d, 0, 0);
                draw(0)
            }

            function frame(t) {
                raf = 0;
                if (!visible || document.hidden || reduced) return;
                draw(t);
                raf = requestAnimationFrame(frame)
            }

            function sync() {
                if (visible && !document.hidden && !reduced) {
                    if (!raf) raf = requestAnimationFrame(frame)
                } else if (raf) {
                    cancelAnimationFrame(raf);
                    raf = 0
                }
            }
            root.addEventListener('pointermove', e => {
                const r = root.getBoundingClientRect();
                target = (e.clientX - r.left) / Math.max(r.width, 1) * 3
            }, {
                passive: true
            });
            root.addEventListener('pointerleave', () => target = 0);
            if ('ResizeObserver' in window) new ResizeObserver(size).observe(canvas);
            else window.addEventListener('resize', size);
            if ('IntersectionObserver' in window) new IntersectionObserver(e => {
                visible = e[0].isIntersecting;
                sync()
            }).observe(root);
            document.addEventListener('visibilitychange', sync);
            size();
            sync()
        })();
    </script>