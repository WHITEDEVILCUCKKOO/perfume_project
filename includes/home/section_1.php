<?php
// includes/home/section_2.php — load admin/config.php before any HTML in index.php.
require_once dirname(__DIR__, 2) . '/admin/config.php';
$basalteX91Products = [];
// Relative to the storefront index.php, not this included file.
$basalteX91ImageBase = 'admin/';
try {
    $basalteX91Stmt = $abhPdo->query("SELECT p.id, p.name, p.slug, p.description,
        p.original_price, p.sale_price, p.stock, p.discount_visibility,
        pi.path AS product_image FROM products p
        LEFT JOIN products_images pi ON pi.product_id = p.id AND pi.slot = 0
        WHERE p.status = 'Active' ORDER BY RAND() LIMIT 4");
    foreach ($basalteX91Stmt->fetchAll(PDO::FETCH_ASSOC) as $basalteX91Row) {
        $basalteX91Path = (string)($basalteX91Row['product_image'] ?? '');
        $basalteX91Price = $basalteX91Row['sale_price'] ?? $basalteX91Row['original_price'];
        $basalteX91Products[] = [
            'id' => (int)$basalteX91Row['id'],
            'n' => $basalteX91Row['name'],
            'src' => $basalteX91Path !== '' ? $basalteX91ImageBase . ltrim($basalteX91Path, '/') : '',
            'c' => ['#eaa35c','#e97b91','#8ea477','#758aff'][count($basalteX91Products)],
            'p' => $basalteX91Price === null ? null : (float)$basalteX91Price,
            'original' => $basalteX91Row['discount_visibility'] === 'Show' && $basalteX91Price !== null && (float)$basalteX91Row['original_price'] > (float)$basalteX91Price ? (float)$basalteX91Row['original_price'] : null,
            'd' => trim(strip_tags((string)$basalteX91Row['description'])),
            'stock' => $basalteX91Row['stock'] === null ? null : (int)$basalteX91Row['stock'],
            'eb' => 'PERFUME COLLECTION'
        ];
    }
} catch (PDOException $basalteX91Error) {
    error_log('BASALTE collection: ' . $basalteX91Error->getMessage());
}
if ($basalteX91Products):
?>
<style>
    @property --basalteX91-acc {
        syntax: "<color>";
        inherits: true;
        initial-value: #eaa35c;
    }

    #basalteX91 {
        --basalteX91-acc: #eaa35c;
        transition: --basalteX91-acc .9s ease;
        --basalteX91-serif: "Fraunces", Georgia, serif;
        --basalteX91-sans: "Inter", system-ui, -apple-system, "Segoe UI", sans-serif
    }

    #basalteX91 * {
        box-sizing: border-box
    }

    #basalteX91 {
        margin: 0;
        position: relative;
        height: 100svh;
        min-height: 480px;
        isolation: isolate;
        width: 100%;
        overflow: hidden;
        background: #000;
        color: #fff;
        font-family: var(--basalteX91-sans);
        -webkit-font-smoothing: antialiased
    }

    #basalteX91 .basalteX91-button {
        font: inherit;
        color: inherit;
        cursor: pointer;
        background: none;
        border: 0;
        padding: 0
    }

    #basalteX91 .basalteX91-button:focus-visible {
        outline: 2px solid var(--basalteX91-acc);
        outline-offset: 3px
    }

    #basalteX91 #basalteX91-stage {
        position: absolute;
        inset: 0;
        overflow: hidden;
        background: #000;
        touch-action: pan-y
    }

    #basalteX91 #basalteX91-cam {
        position: absolute;
        left: 0;
        top: 0;
        width: 100cqw;
        height: 100cqh;
        transform-origin: 0 0;
        will-change: transform
    }

    #basalteX91 #basalteX91-wallw {
        position: absolute;
        inset: 0
    }

    #basalteX91 .basalteX91-wall,
    #basalteX91 .basalteX91-wallfx {
        position: absolute;
        left: -150cqw;
        right: -150cqw;
        top: -20cqh;
        height: 99cqh
    }

    #basalteX91 .basalteX91-wall {
        background: #1b1b1d url(img/wall.jpg) repeat;
        background-size: 52cqw auto;
        filter: brightness(1.22) contrast(1.15) saturate(.5)
    }

    #basalteX91 .basalteX91-wallfx {
        background: radial-gradient(ellipse 55% 38% at 50% 30%, rgba(255, 255, 255, .11), transparent 70%), linear-gradient(to bottom, rgba(0, 0, 0, .4) 0, transparent 22%, transparent 55%, rgba(0, 0, 0, .93) 100%)
    }

    #basalteX91 .basalteX91-floor {
        position: absolute;
        left: -150cqw;
        right: -150cqw;
        top: 79cqh;
        height: 80cqh;
        background: linear-gradient(#0b0b0d, #010101 70%);
        border-top: 1px solid rgba(255, 255, 255, .09)
    }

    #basalteX91 #basalteX91-glows,
    #basalteX91 #basalteX91-refls,
    #basalteX91 #basalteX91-niches,
    #basalteX91 #basalteX91-labels {
        position: absolute;
        inset: 0
    }

    #basalteX91 .basalteX91-glow {
        position: absolute;
        pointer-events: none;
        mix-blend-mode: screen;
        opacity: .1;
        transition: opacity .6s, filter .7s;
        background: radial-gradient(ellipse at 50% 46%, color-mix(in srgb, var(--basalteX91-a) 60%, transparent), transparent 68%)
    }

    #basalteX91 .basalteX91-glow.basalteX91-hot {
        opacity: .8
    }

    #basalteX91 .basalteX91-refl {
        position: absolute;
        overflow: hidden;
        pointer-events: none;
        opacity: .8;
        -webkit-mask-image: linear-gradient(#000, transparent 88%);
        mask-image: linear-gradient(#000, transparent 88%);
        transition: filter .7s
    }

    #basalteX91 .basalteX91-refl img {
        display: block;
        width: 100%;
        height: auto;
        aspect-ratio: .4807;
        object-fit: cover;
        transform: scaleY(-1);
        filter: blur(2.5px) saturate(1.25) brightness(.6);
        transition: filter .5s
    }

    #basalteX91 .basalteX91-refl.basalteX91-hot img {
        filter: blur(2.5px) saturate(1.25) brightness(1)
    }

    #basalteX91 .basalteX91-niche {
        position: absolute;
        overflow: hidden;
        background: radial-gradient(ellipse at 50% 0, color-mix(in srgb, var(--basalteX91-a) 32%, #000), #050505 72%);
        box-shadow: 0 0 0 1px #000, 0 1.5px 0 rgba(255, 255, 255, .16);
        transition: filter .7s
    }

    #basalteX91 .basalteX91-niche img {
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

    #basalteX91 .basalteX91-niche.basalteX91-hot img {
        filter: brightness(1.14)
    }

    #basalteX91 .basalteX91-niche i {
        position: absolute;
        inset: 0;
        pointer-events: none
    }

    #basalteX91 .basalteX91-shade {
        box-shadow: inset 0 26px 28px -8px rgba(0, 0, 0, .88), inset 0 0 20px rgba(0, 0, 0, .55), inset 8px 0 14px -8px rgba(0, 0, 0, .6), inset -8px 0 14px -8px rgba(0, 0, 0, .6)
    }

    #basalteX91 .basalteX91-lamp {
        background: radial-gradient(ellipse 70% 20% at 50% 1%, color-mix(in srgb, var(--basalteX91-a) 55%, #fff), transparent 72%);
        mix-blend-mode: screen;
        opacity: 0;
        transition: opacity .5s
    }

    #basalteX91 .basalteX91-wash {
        background: linear-gradient(to bottom, color-mix(in srgb, var(--basalteX91-a) 50%, transparent), transparent 62%);
        mix-blend-mode: screen;
        opacity: 0;
        transition: opacity .6s
    }

    #basalteX91 .basalteX91-niche.basalteX91-hot .basalteX91-lamp,
    #basalteX91 .basalteX91-niche.basalteX91-hot .basalteX91-wash {
        opacity: 1
    }

    #basalteX91 .basalteX91-smoke {
        position: absolute;
        left: -12cqw;
        width: 124cqw;
        height: 21cqw;
        top: calc(77cqh - 21cqw);
        mix-blend-mode: screen;
        pointer-events: none;
        transition: opacity 1s;
        -webkit-mask-image: linear-gradient(to right, transparent, #000 12%, #000 88%, transparent), linear-gradient(to bottom, transparent, #000 30%, #000 75%, transparent);
        -webkit-mask-composite: source-in;
        mask-image: linear-gradient(to right, transparent, #000 12%, #000 88%, transparent), linear-gradient(to bottom, transparent, #000 30%, #000 75%, transparent);
        mask-composite: intersect
    }

    #basalteX91 .basalteX91-smoke video {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: bottom
    }

    #basalteX91 .basalteX91-smoke video:first-child {
        opacity: .52
    }

    #basalteX91 .basalteX91-smoke video:last-child {
        opacity: .34;
        transform: scaleX(-1)
    }

    #basalteX91 .basalteX91-lbl {
        position: absolute;
        text-align: center;
        opacity: 0;
        transition: opacity .5s;
        pointer-events: none
    }

    #basalteX91 .basalteX91-lbl.basalteX91-hot {
        opacity: 1
    }

    #basalteX91 .basalteX91-lbl b {
        display: block;
        font: italic 300 clamp(15px, 1.55cqw, 24px)/1.2 var(--basalteX91-serif);
        color: #fff
    }

    #basalteX91 .basalteX91-lbl small {
        display: block;
        margin-top: 5px;
        font: 500 clamp(8px, .7cqw, 10px)/1 var(--basalteX91-sans);
        letter-spacing: .24em;
        color: var(--basalteX91-acc)
    }

    #basalteX91.basalteX91-zoom .basalteX91-niche:not(.basalteX91-sel),
    #basalteX91.basalteX91-zoom .basalteX91-refl:not(.basalteX91-sel),
    #basalteX91.basalteX91-zoom .basalteX91-glow:not(.basalteX91-sel) {
        filter: blur(7px) brightness(.22)
    }

    #basalteX91.basalteX91-zoom .basalteX91-lbl {
        opacity: 0
    }

    #basalteX91.basalteX91-zoom .basalteX91-smoke {
        opacity: .5
    }

    #basalteX91 .basalteX91-vig {
        position: absolute;
        inset: 0;
        pointer-events: none;
        background: radial-gradient(ellipse at 50% 45%, transparent 45%, rgba(0, 0, 0, .78) 100%)
    }

    #basalteX91 .basalteX91-grain {
        position: absolute;
        inset: -50%;
        pointer-events: none;
        opacity: .075;
        mix-blend-mode: overlay;
        animation: basalteX91Gr 1s steps(6) infinite;
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='220'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='2' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E")
    }

    @keyframes basalteX91Gr {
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

    #basalteX91 #basalteX91-shade {
        position: absolute;
        inset: 0;
        pointer-events: none;
        opacity: 0;
        transition: opacity 1s;
        background: linear-gradient(90deg, #000 0, #000 10%, rgba(0, 0, 0, .6) 24%, transparent 35%), linear-gradient(270deg, rgba(0, 0, 0, .5), transparent 24%)
    }

    #basalteX91.basalteX91-zoom #basalteX91-shade {
        opacity: 1
    }

    #basalteX91 #basalteX91-curtain {
        position: absolute;
        inset: 0;
        background: #000;
        z-index: 99;
        transition: opacity 1.4s ease .1s
    }

    #basalteX91 #basalteX91-curtain.basalteX91-gone {
        opacity: 0;
        pointer-events: none
    }

    #basalteX91 #basalteX91-logo {
        position: absolute;
        z-index: 20;
        left: clamp(20px, 3.4cqw, 52px);
        top: calc(env(safe-area-inset-top, 0px) + 26px);
        text-align: left;
        text-shadow: 0 2px 16px rgba(0, 0, 0, .9)
    }

    #basalteX91 #basalteX91-logo b {
        display: block;
        font: 800 15px/1 var(--basalteX91-sans);
        letter-spacing: .3em
    }

    #basalteX91 #basalteX91-logo small {
        display: block;
        margin-top: 7px;
        font: 500 7.5px/1 var(--basalteX91-sans);
        letter-spacing: .42em;
        color: rgba(255, 255, 255, .55)
    }

    #basalteX91 #basalteX91-pill {
        position: absolute;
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
        font: 500 10px/1 var(--basalteX91-sans);
        letter-spacing: .22em;
        text-transform: uppercase;
        white-space: nowrap
    }

    #basalteX91 #basalteX91-pill .basalteX91-dot {
        opacity: .4
    }

    #basalteX91 #basalteX91-pill button:hover {
        color: var(--basalteX91-acc)
    }

    #basalteX91 #basalteX91-badge {
        display: inline-grid;
        place-items: center;
        min-width: 18px;
        height: 18px;
        padding: 0 5px;
        margin-left: 6px;
        border-radius: 99px;
        background: var(--basalteX91-acc);
        color: #000;
        font-weight: 600;
        letter-spacing: 0;
        transition: background .9s
    }

    #basalteX91 #basalteX91-badge.basalteX91-pop {
        animation: basalteX91Pop .45s cubic-bezier(.3, 1.8, .5, 1)
    }

    @keyframes basalteX91Pop {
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

    #basalteX91 .basalteX91-hero {
        position: absolute;
        z-index: 10;
        left: clamp(20px, 3.4cqw, 52px);
        bottom: calc(env(safe-area-inset-bottom, 0px) + 4.5cqh);
        max-width: min(560px, 60cqw);
        transition: opacity .8s;
        pointer-events: none
    }

    #basalteX91 .basalteX91-hero p {
        margin: 0;
        font: 500 9px/1.4 var(--basalteX91-sans);
        letter-spacing: .3em;
        color: rgba(255, 255, 255, .6)
    }

    #basalteX91 .basalteX91-hero h1 {
        margin: 10px 0 10px;
        font: 300 clamp(34px, 4.6cqw, 68px)/1 var(--basalteX91-serif);
        letter-spacing: -.015em
    }

    #basalteX91 .basalteX91-hero h1 em {
        color: var(--basalteX91-acc)
    }

    #basalteX91 .basalteX91-hero span {
        font: 400 12px/1.5 var(--basalteX91-sans);
        color: rgba(255, 255, 255, .6)
    }

    #basalteX91 .basalteX91-hint {
        position: absolute;
        z-index: 10;
        right: clamp(20px, 3.4cqw, 52px);
        bottom: calc(env(safe-area-inset-bottom, 0px) + 4.5cqh);
        display: flex;
        align-items: center;
        gap: 12px;
        font: 500 9px/1 var(--basalteX91-sans);
        letter-spacing: .26em;
        color: rgba(255, 255, 255, .7);
        transition: opacity .8s;
        pointer-events: none
    }

    #basalteX91 .basalteX91-hint i {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--basalteX91-acc);
        box-shadow: 0 0 12px 2px var(--basalteX91-acc)
    }

    #basalteX91.basalteX91-zoom .basalteX91-hero,
    #basalteX91.basalteX91-zoom .basalteX91-hint {
        opacity: 0
    }

    #basalteX91 .basalteX91-panel {
        position: absolute;
        z-index: 30;
        left: clamp(24px, 5cqw, 72px);
        top: 50%;
        width: 290px;
        transform: translateY(-50%);
        visibility: hidden;
        transition: visibility 0s .6s
    }

    #basalteX91 .basalteX91-panel.basalteX91-in {
        visibility: visible;
        transition: none
    }

    #basalteX91 .basalteX91-st {
        opacity: 0;
        filter: blur(8px);
        transform: translateY(14px);
        transition: opacity .35s, filter .35s, transform .35s
    }

    #basalteX91 .basalteX91-panel.basalteX91-in .basalteX91-st {
        opacity: 1;
        filter: none;
        transform: none;
        transition: opacity .8s var(--basalteX91-d, 0s), filter .8s var(--basalteX91-d, 0s), transform .8s var(--basalteX91-d, 0s) cubic-bezier(.2, .8, .2, 1)
    }

    #basalteX91 .basalteX91-back {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 10px 17px;
        border-radius: 99px;
        border: 1px solid rgba(255, 255, 255, .38);
        background: rgba(255, 255, 255, .09);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        font: 600 10px/1 var(--basalteX91-sans);
        letter-spacing: .2em;
        text-transform: uppercase;
        margin-bottom: 34px
    }

    #basalteX91 .basalteX91-back:hover {
        color: var(--basalteX91-acc);
        border-color: var(--basalteX91-acc)
    }

    #basalteX91 .basalteX91-back span {
        display: inline-block;
        transition: transform .3s
    }

    #basalteX91 .basalteX91-back:hover span {
        transform: translateX(-4px)
    }

    #basalteX91 .basalteX91-eb {
        font: 500 9px/1.4 var(--basalteX91-sans);
        letter-spacing: .3em;
        color: var(--basalteX91-acc);
        text-transform: uppercase;
        margin-bottom: 14px
    }

    #basalteX91 #basalteX91-nm {
        margin: 0 0 16px;
        font: 300 clamp(36px, 3.6cqw, 50px)/1.02 var(--basalteX91-serif);
        letter-spacing: -.015em
    }

    #basalteX91 #basalteX91-nm .basalteX91-L {
        display: inline-block;
        opacity: 0;
        filter: blur(6px);
        transform: translateY(.4em);
        transition: opacity .3s, filter .3s, transform .3s;
        white-space: pre
    }

    #basalteX91 .basalteX91-panel.basalteX91-in #basalteX91-nm .basalteX91-L {
        opacity: 1;
        filter: none;
        transform: none;
        transition: opacity .7s calc(.2s + var(--basalteX91-i)*.04s), filter .7s calc(.2s + var(--basalteX91-i)*.04s), transform .7s calc(.2s + var(--basalteX91-i)*.04s) cubic-bezier(.2, .8, .2, 1)
    }

    #basalteX91 #basalteX91-nm .basalteX91-it {
        font-style: italic;
        color: var(--basalteX91-acc)
    }

    #basalteX91 .basalteX91-ds {
        margin: 0 0 22px;
        font: 400 13px/1.6 var(--basalteX91-sans);
        color: rgba(255, 255, 255, .66)
    }

    #basalteX91 .basalteX91-nr {
        display: flex;
        gap: 14px;
        padding: 11px 0;
        border-top: 1px solid rgba(255, 255, 255, .13);
        font-size: 12px;
        line-height: 1.4
    }

    #basalteX91 .basalteX91-nr:last-child {
        border-bottom: 1px solid rgba(255, 255, 255, .13)
    }

    #basalteX91 .basalteX91-nr span {
        flex: none;
        width: 44px;
        font: 600 8.5px/1.7 var(--basalteX91-sans);
        letter-spacing: .24em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, .5)
    }

    #basalteX91 .basalteX91-nr em {
        font: italic 300 14px/1.3 var(--basalteX91-serif);
        color: #fff
    }

    #basalteX91 .basalteX91-pr {
        display: flex;
        align-items: baseline;
        gap: 14px;
        margin: 22px 0 18px
    }

    #basalteX91 .basalteX91-pr b {
        font: 300 30px/1 var(--basalteX91-serif)
    }

    #basalteX91 .basalteX91-pr small {
        font: 500 8.5px/1.4 var(--basalteX91-sans);
        letter-spacing: .24em;
        color: rgba(255, 255, 255, .55)
    }

    #basalteX91 .basalteX91-add {
        font: 600 10.5px/1 var(--basalteX91-sans);
        letter-spacing: .24em;
        text-transform: uppercase;
        padding-bottom: 7px;
        border-bottom: 1px solid var(--basalteX91-acc);
        transition: color .3s, letter-spacing .3s
    }

    #basalteX91 .basalteX91-add:hover {
        color: var(--basalteX91-acc);
        letter-spacing: .28em
    }

    #basalteX91 .basalteX91-ft {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 34px;
        font: 500 8.5px/1 var(--basalteX91-sans);
        letter-spacing: .26em;
        color: rgba(255, 255, 255, .45)
    }

    #basalteX91 .basalteX91-pg {
        display: flex;
        align-items: center;
        gap: 12px;
        color: rgba(255, 255, 255, .8)
    }

    #basalteX91 .basalteX91-pg button {
        font-size: 20px;
        line-height: 1;
        padding: 4px 6px;
        color: #fff
    }

    #basalteX91 .basalteX91-pg button:hover {
        color: var(--basalteX91-acc)
    }

    @media (max-width:760px) {
        #basalteX91 .basalteX91-panel {
            left: 0;
            right: 0;
            top: auto;
            bottom: 0;
            width: auto;
            transform: none;
            padding: 70px 24px calc(env(safe-area-inset-bottom, 0px) + 22px);
            background: linear-gradient(to top, #000 60%, transparent)
        }

        #basalteX91 .basalteX91-back {
            margin-bottom: 18px
        }

        #basalteX91 #basalteX91-nm {
            font-size: 34px;
            margin-bottom: 10px
        }

        #basalteX91 .basalteX91-ds {
            font-size: 12px;
            margin-bottom: 12px
        }

        #basalteX91 .basalteX91-nr {
            padding: 7px 0
        }

        #basalteX91 .basalteX91-pr {
            margin: 12px 0 12px
        }

        #basalteX91 .basalteX91-ft {
            margin-top: 16px
        }

        #basalteX91 #basalteX91-shade {
            background: linear-gradient(to top, #000 0, transparent 55%)
        }

        #basalteX91 .basalteX91-hero {
            max-width: 86cqw
        }

        #basalteX91 .basalteX91-hero h1 {
            font-size: 34px
        }

        #basalteX91 .basalteX91-hint {
            display: none
        }

        #basalteX91 #basalteX91-pill {
            font-size: 9px;
            gap: 9px;
            padding: 8px 14px
        }
    }

    @media (max-width:760px) and (max-height:720px) {
        #basalteX91 .basalteX91-ds {
            display: none
        }
    }

    @media (prefers-reduced-motion:reduce) {
        #basalteX91 .basalteX91-grain {
            animation: none
        }

        #basalteX91 .basalteX91-st,
        #basalteX91 #basalteX91-nm .basalteX91-L {
            transition: none !important
        }

        #basalteX91 #basalteX91-badge.basalteX91-pop {
            animation: none
        }
    }

    #basalteX91 {
        container-type: size;
    }

    #basalteX91 #basalteX91-stage {
        touch-action: pan-y;
    }

    #basalteX91 .basalteX91-panel {
        max-height: 100%;
        overflow-y: auto;
    }

    #basalteX91 .basalteX91-niche img {object-fit:contain; padding:8%; filter:brightness(.95);}
    #basalteX91 .basalteX91-refl img {object-fit:contain; aspect-ratio: .4807;}
    #basalteX91 .basalteX91-lbl b {overflow:hidden; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; font-size:12px;}
    #basalteX91 #basalteX91-nm {font-size:clamp(20px,2.1cqw,32px); overflow-wrap:anywhere;}
    #basalteX91 .basalteX91-panel {width:min(35%,420px); max-height:80%;}
    #basalteX91 .basalteX91-ds {display:-webkit-box; -webkit-line-clamp:5; -webkit-box-orient:vertical; overflow:hidden;}
    #basalteX91 .basalteX91-niche {cursor:pointer;}
    #basalteX91 [hidden] {display:none!important;}
    @media(max-width:760px){
        #basalteX91 {height: max(680px, 100svh);}
        #basalteX91 .basalteX91-panel {width:100%; max-height:51%; padding:18px 24px 24px; background:#08080c;}
        #basalteX91 #basalteX91-pill {left:auto;right:15px;transform:none;}
        #basalteX91 .basalteX91-lbl {opacity:1;}
        #basalteX91 .basalteX91-hero {bottom:4%;}
    }
    #basalteX91 #basalteX91-pt {text-decoration:line-through;}
    #basalteX91 .basalteX91-lbl {opacity:1;}
    #basalteX91.basalteX91-zoom .basalteX91-lbl {opacity:0;}
    #basalteX91 .basalteX91-hint {max-width:35%;}
    #basalteX91 #basalteX91-hn {overflow:hidden;white-space:nowrap;text-overflow:ellipsis;}
    #basalteX91 .basalteX91-ds {white-space:pre-line;display:block;max-height:140px;overflow:auto;}
    #basalteX91 .basalteX91-niche.basalteX91-sel img {filter:brightness(1.1);}
    @media(max-width:760px){
      #basalteX91 .basalteX91-panel {max-height:50%;}
      #basalteX91 .basalteX91-ds {display:block;max-height:85px;}
      #basalteX91 .basalteX91-hero h1 {font-size:clamp(25px,7vw,34px);}
    }
    /* Keep the tall niche stationary; animate only the bottle inside it. */
    #basalteX91 .basalteX91-niche img {
        object-fit: contain; padding: 7%; object-position: center bottom;
        transform: translate3d(0,110%,0); opacity: 0;
        transition: transform 1.15s cubic-bezier(.16,1,.3,1), opacity .65s ease, filter .5s;
        transition-delay: var(--basalteX91-rise-delay,0ms);
    }
    #basalteX91.basalteX91-entered .basalteX91-niche img {transform: translate3d(0,0,0); opacity:1;}
    #basalteX91 .basalteX91-refl {opacity:0;}
    #basalteX91.basalteX91-entered .basalteX91-refl {opacity:.8; transition:opacity 1s .8s;}
    @media(prefers-reduced-motion:reduce){
        #basalteX91 .basalteX91-niche img {transform:none;opacity:1;transition:none;}
    }
</style>
<section id="basalteX91" aria-label="Perfume collection">

    <div id="basalteX91-stage">
        <div id="basalteX91-cam">
            <div id="basalteX91-wallw">
                <div class="basalteX91-wall"></div>
                <div class="basalteX91-wallfx"></div>
            </div>
            <div class="basalteX91-floor"></div>
            <div id="basalteX91-glows"></div>
            <div id="basalteX91-refls"></div>
            <div id="basalteX91-niches"></div>
            <div class="basalteX91-smoke" aria-hidden="true">
                <video muted autoplay loop playsinline preload="auto">
                    <source src="img/smoke.mp4" type="video/mp4">
                    <source src="img/smoke.webm" type="video/webm">
                </video>
                <video muted autoplay loop playsinline preload="auto">
                    <source src="img/smoke.mp4" type="video/mp4">
                    <source src="img/smoke.webm" type="video/webm">
                </video>
            </div>
            <div id="basalteX91-labels"></div>
        </div>
    </div>
    <div class="basalteX91-vig"></div>
    <div class="basalteX91-grain" aria-hidden="true"></div>
    <div id="basalteX91-shade"></div>

    <button class="basalteX91-button" id="basalteX91-logo" type="button" aria-label="Back to the wall"><b>BASALTE</b><small>MAISON DE PARFUM</small></button>
    <div id="basalteX91-pill"><button class="basalteX91-button" type="button" id="basalteX91-col">Collection</button></div>

    <div class="basalteX91-hero">
        <p>MAISON DE PARFUM · COLLECTION Nº1</p>
        <h1>The <em>night</em> collection</h1><span>Discover our featured fragrances.</span>
    </div>
    <div class="basalteX91-hint"><i></i><span id="basalteX91-hn"></span></div>

    <aside class="basalteX91-panel" id="basalteX91-panel" aria-live="polite">
        <button class="basalteX91-button basalteX91-back basalteX91-st" type="button" id="basalteX91-back" style="--basalteX91-d:0s"><span>←</span> Back to the wall</button>
        <div class="basalteX91-eb basalteX91-st" id="basalteX91-eb" style="--basalteX91-d:.1s"></div>
        <h2 id="basalteX91-nm"></h2>
        <p class="basalteX91-ds basalteX91-st" id="basalteX91-ds" style="--basalteX91-d:.5s"></p>
        <div class="basalteX91-st" id="basalteX91-nt" style="--basalteX91-d:.6s"></div>
        <div class="basalteX91-pr basalteX91-st" style="--basalteX91-d:.7s"><b id="basalteX91-pp"></b><small id="basalteX91-pt"></small></div>
        
        <div class="basalteX91-ft basalteX91-st" style="--basalteX91-d:.9s"><span>ESC TO RETURN</span><span class="basalteX91-pg"><button class="basalteX91-button" type="button" id="basalteX91-prev" aria-label="Previous perfume">‹</button><span id="basalteX91-cnt"></span><button class="basalteX91-button" type="button" id="basalteX91-next" aria-label="Next perfume">›</button></span></div>
    </aside>
    <div id="basalteX91-curtain"></div>


</section>
<script>
    (function() {
        var D = <?= json_encode($basalteX91Products, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE) ?>;
        var section = document.getElementById("basalteX91");
        var $ = function(s) {
            return section.querySelector(s);
        };
        var reduce = matchMedia("(prefers-reduced-motion: reduce)").matches;
        var cam = $("#basalteX91-cam"),
            wallw = $("#basalteX91-wallw"),
            body = section,
            root = section;
        var vw, vh, mob, W, H, cx = [],
            cy = [],
            E = [];
        var idx = 0,
            mode = "wall",
            v = {},
            anim = null,
            bag = 0,
            swiped = 0;
        var plain = function(n) {
            return n;
        };
        var fmt = function(p) {
            return p === null ? "Price on request" : "₹" + p.toLocaleString("en-IN", {maximumFractionDigits: 2});
        };
        var pad = function(n) {
            return (n < 10 ? "0" : "") + n;
        };

        /* ---- build ---- */
        var gl = $("#basalteX91-glows"),
            rf = $("#basalteX91-refls"),
            nc = $("#basalteX91-niches"),
            lb = $("#basalteX91-labels");
        D.forEach(function(d, i) {
            var src = d.src;
            var g = document.createElement("div");
            g.className = "basalteX91-glow";
            g.style.setProperty("--basalteX91-a", d.c);
            var r = document.createElement("div");
            r.className = "basalteX91-refl";
            var ri = document.createElement("img"); ri.alt = ""; if (src) ri.src = src; else ri.hidden = true; ri.onerror = function(){ri.hidden = true;}; r.appendChild(ri);
            var n = document.createElement("button");
            n.type = "button";
            n.className = "basalteX91-button basalteX91-niche";
            n.style.setProperty("--basalteX91-a", d.c);
            n.setAttribute("aria-label", plain(d.n) + ", Nº" + pad(i + 1) + ", " + fmt(d.p));
            n.innerHTML = '<i class="basalteX91-shade"></i><i class="basalteX91-lamp"></i><i class="basalteX91-wash"></i>'; var ni = document.createElement("img"); ni.alt = d.n; ni.draggable = false; if(src) ni.src = src; else ni.hidden = true; ni.onerror = function(){ni.hidden = true;}; n.prepend(ni); n.style.setProperty("--basalteX91-rise-delay", (i * 160) + "ms");
            var l = document.createElement("div");
            l.className = "basalteX91-lbl";
            var title = document.createElement("b"), sub = document.createElement("small"); title.textContent = d.n; sub.textContent = fmt(d.p); l.append(title, sub);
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
                if (mode === "wall") { section.classList.add("basalteX91-entered"); open(i); }
                else if (i !== idx) go(i);
            });
        });

        /* ---- geometry ---- */
        function layout() {
            vw = section.clientWidth;
            vh = section.clientHeight;
            mob = vw <= 760;
            var cols = mob ? Math.min(2,D.length) : D.length;
            var rows = Math.ceil(D.length / cols);
            W = mob ? Math.min(vw * .36, vh * .135) : Math.min(vw * .15, vh * .29);
            H = W / .4807;
            var gap = W * (mob ? .35 : .52), total = cols * W + (cols-1)*gap;
            var x0 = (vw-total)/2;
            D.forEach(function(d,i){
                var x = x0 + (i % cols)*(W+gap);
                var top = mob ? vh*.12 + Math.floor(i/cols)*(H+vh*.065) : vh*.78-H;
                var bot = top + H;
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
                s(e.r, x, bot, W, H * .25);
                s(e.l, x - 20, bot + .02 * vh, W + 40);
            });
        }

        function restView() {
            return {
                wx: vw / 2,
                wy: vh / 2,
                sx: vw / 2,
                sy: vh / 2,
                s: 1
            };
        }

        function detailView(i) {
            return {wx:cx[i], wy:cy[i], sx:mob?vw/2:vw*.70, sy:vh*(mob?.24:.30), s:Math.min(mob?vh*.32/H:vh*.55/H, mob?vw*.68/W:vw*.38/W)};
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
            root.style.setProperty("--basalteX91-acc", D[i].c);
            $("#basalteX91-hn").textContent = "SELECT A FRAGRANCE TO COME CLOSER";
        }

        function hot(i) {
            if (mode !== "wall") i = -1;
            E.forEach(function(e, j) {
                [e.g, e.r, e.n, e.l].forEach(function(x) {
                    x.classList.toggle("basalteX91-hot", j === i);
                });
            });
            if (i >= 0 && !mob) idx = i;
            accent(i >= 0 ? i : idx);
        }

        function mark(i) {
            E.forEach(function(e, j) {
                [e.g, e.r, e.n].forEach(function(x) {
                    x.classList.toggle("basalteX91-sel", j === i);
                });
            });
        }

        var nm = $("#basalteX91-nm"),
            panel = $("#basalteX91-panel");

        function fill(i) {
            var d = D[i];
            nm.textContent = d.n;
            nm.setAttribute("aria-label", d.n);
            $("#basalteX91-eb").textContent = "Nº" + pad(i+1) + " — " + d.eb;
            $("#basalteX91-ds").textContent = d.d;
            $("#basalteX91-nt").textContent = d.stock === null ? "" : "Stock: " + d.stock;
            $("#basalteX91-pp").textContent = fmt(d.p);
            $("#basalteX91-pt").textContent = d.original === null ? "" : fmt(d.original);
            $("#basalteX91-cnt").textContent = pad(i + 1) + " / " + pad(D.length);
        }

        function open(i) {
            idx = i;
            mode = "detail";
            hot(-1);
            body.classList.add("basalteX91-zoom");
            mark(i);
            accent(i);
            fill(i);
            tween(detailView(i), 1400);
            setTimeout(function() {
                if (mode === "detail") {
                    panel.classList.add("basalteX91-in");
                    $("#basalteX91-back").focus({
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
            panel.classList.remove("basalteX91-in");
            setTimeout(function() {
                if (mode === "detail" && idx === i) {
                    fill(i);
                    void panel.offsetWidth;
                    panel.classList.add("basalteX91-in");
                }
            }, reduce ? 0 : 260);
        }

        function close() {
            if (mode !== "detail") return;
            mode = "wall";
            panel.classList.remove("basalteX91-in");
            body.classList.remove("basalteX91-zoom");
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
        $("#basalteX91-back").onclick = close;
        $("#basalteX91-logo").onclick = close;
        $("#basalteX91-col").onclick = close;
        $("#basalteX91-prev").onclick = function() {
            go(idx - 1);
        };
        $("#basalteX91-next").onclick = function() {
            go(idx + 1);
        };
        section.addEventListener("keydown", function(e) {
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
                    E[j].n.focus({
                        preventScroll: true
                    });
                    if (mob) tween(restView(), 800);
                }
            }
        });
        var mx = 0,
            my = 0,
            dx = 0,
            dy = 0,
            tx0 = 0,
            ty0 = 0;
        section.addEventListener("pointermove", function(e) {
            var rect = section.getBoundingClientRect();
            mx = ((e.clientX - rect.left) / vw - .5) * 2;
            my = ((e.clientY - rect.top) / vh - .5) * 2;
        });
        $("#basalteX91-stage").addEventListener("touchstart", function(e) {
            tx0 = e.touches[0].clientX;
            ty0 = e.touches[0].clientY;
        }, {
            passive: true
        });
        $("#basalteX91-stage").addEventListener("touchend", function(e) {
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

        function resizeSection() {
            layout();
            anim = null;
            v = mode === "wall" ? restView() : detailView(idx);
        }
        if (typeof ResizeObserver !== "undefined") new ResizeObserver(resizeSection).observe(section);
        else window.addEventListener("resize", resizeSection);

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
                k = 1 + .025 * Math.pow(1 - ip, 3);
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
        function revealBottles(){section.classList.add("basalteX91-entered");}
        if (reduce || !("IntersectionObserver" in window)) revealBottles();
        else {
            var riseObserver = new IntersectionObserver(function(entries){
                if(entries.some(function(entry){return entry.isIntersecting;})){
                    revealBottles(); riseObserver.disconnect();
                }
            }, {threshold: .18});
            riseObserver.observe(section);
        }
        var vids = section.querySelectorAll(".basalteX91-smoke video");
        vids[1].addEventListener("loadedmetadata", function() {
            try {
                vids[1].currentTime = vids[1].duration / 2;
            } catch (e) {}
        });
        var waits = Array.prototype.map.call(section.querySelectorAll(".basalteX91-niche img"), function(im) {
            return new Promise(function(res) {
                if (im.complete) res();
                else {
                    im.addEventListener("load", res, {once:true});
                    im.addEventListener("error", res, {once:true});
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
            $("#basalteX91-curtain").classList.add("basalteX91-gone");
            intro = performance.now();
        });
        requestAnimationFrame(frame);
    })();
</script>
<?php endif; ?>
