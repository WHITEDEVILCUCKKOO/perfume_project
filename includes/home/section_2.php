<?php
// Existing PDO connection; load before HTML in root index.php when possible.
require_once dirname(__DIR__, 2) . '/admin/config.php';

$rv3dX91Products = $abhPdo->query("SELECT p.id,p.name,p.description,p.sale_price,p.original_price,p.discount_visibility,p.stock,i.path FROM products p LEFT JOIN products_images i ON i.product_id=p.id AND i.slot=0 WHERE p.status='Active' ORDER BY RAND() LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

// ================================================================
// 1) APNI BACKGROUND IMAGE KA URL (apne hi domain par rakho)
//    e.g. 'assets/lavender-podium.webp' ya 'https://yourdomain.com/assets/lavender-podium.webp'
// ================================================================
$rv3dX91HeroBg = 'assets/imges/Gemini_Generated_Image_fc28d1b542096de3.png';

// Website ka naam (typing effect ke saath upar aayega)
$rv3dX91SiteName = 'BASALTE';

// Shatter ke BAAD jo products dikhte hain unka background (water splash wali image ka URL)
$rv3dX91RevealBg = 'assets/imges/Gemini_Generated_Image_e5ea4e2d4cbec915.png';

// (Optional) "View details" button ka link. %d ki jagah product id aayegi. Khali = button nahi dikhega.
// e.g. 'product.php?id=%d'
$rv3dX91ProductUrl = '';

// ================================================================
// 2) PODIUM PAR REAL PRODUCT
//    Khali chhodo = database ke products me se image wala product apne aap aayega.
//    Chaho to yahan apna URL de do (transparent PNG best). Kuch na mile to demo bottle dikhegi.
// ================================================================
$rv3dX91HeroProduct = '';
$rv3dX91HeroProductName = 'Featured product';
$rv3dX91ProductWhiteBg = true; // true = product photo ka white background apne aap hat jayega (naam product ke peeche dikhe). Transparent PNG ho to false karo
if ($rv3dX91HeroProduct === '') {
    foreach ($rv3dX91Products as $rv3dX91Item) {
        $rv3dX91ItemPath = (string)($rv3dX91Item['path'] ?? '');
        if (preg_match('~^assets/[a-zA-Z0-9_./-]+$~D', $rv3dX91ItemPath) && !str_contains($rv3dX91ItemPath, '..')) {
            $rv3dX91HeroProduct = 'admin/' . $rv3dX91ItemPath;
            $rv3dX91HeroProductName = (string)$rv3dX91Item['name'];
        }
    }
}

$rv3dX91Escape = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

// Peeche wale asli product slides (shatter ke baad dikhte hain)
$rv3dX91Render = static function ($p) use ($rv3dX91Escape, $rv3dX91ProductUrl) {
    $price = $p['sale_price'] ?? $p['original_price'];
    $path = (string)($p['path'] ?? '');
    $image = preg_match('~^assets/[a-zA-Z0-9_./-]+$~D', $path) && !str_contains($path, '..') ? 'admin/' . $path : '';
    $hasDiscount = $p['discount_visibility'] === 'Show' && $price !== null && $p['original_price'] !== null && (float)$p['original_price'] > (float)$price;
    $percent = $hasDiscount ? (int)round((1 - (float)$price / (float)$p['original_price']) * 100) : 0;
    if ($p['stock'] === null) {
        $stockClass = 'na';
        $stockText = 'Availability on request';
    } elseif ((int)$p['stock'] > 0) {
        $stockClass = 'in';
        $stockText = 'In stock';
    } else {
        $stockClass = 'out';
        $stockText = 'Out of stock';
    }
    $url = $rv3dX91ProductUrl !== '' ? sprintf($rv3dX91ProductUrl, (int)$p['id']) : '';
?>
    <div class="rv3dX91-productGrid<?= $image ? '' : ' rv3dX91-noImg' ?>">
        <?php if ($image): ?>
            <div class="rv3dX91-productVisual">
                <?php if ($percent > 0): ?><span class="rv3dX91-badge">-<?= $percent ?>%</span><?php endif; ?>
                <img src="<?= $rv3dX91Escape($image) ?>" alt="<?= $rv3dX91Escape($p['name']) ?>">
            </div>
        <?php endif; ?>
        <div class="rv3dX91-productCopy">
            <span class="rv3dX91-tag">Maison de parfum · Featured collection</span>
            <h2 class="rv3dX91-productName"><?= $rv3dX91Escape($p['name']) ?></h2>
            <p class="rv3dX91-productDesc"><?= $rv3dX91Escape(strip_tags($p['description'] ?? '')) ?></p>
            <div class="rv3dX91-price"><?php if ($price !== null): ?>₹<?= number_format((float)$price, 2) ?><?php endif; ?>
                <?php if ($hasDiscount): ?><del>₹<?= number_format((float)$p['original_price'], 2) ?></del><?php endif; ?></div>
            <p class="rv3dX91-stock rv3dX91-stock--<?= $stockClass ?>"><i></i><?= $stockText ?></p>
            <?php if ($url !== ''): ?><a class="rv3dX91-btn" href="<?= $rv3dX91Escape($url) ?>">View details &rarr;</a><?php endif; ?>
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

    .rv3dX91-content {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 1200px;
        padding: 0;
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

    .rv3dX91-glow {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background:
            radial-gradient(ellipse at 15% 20%, rgba(31, 160, 130, 0.20), transparent 45%),
            radial-gradient(ellipse at 85% 80%, rgba(62, 100, 180, 0.18), transparent 45%);
    }

    @media (max-width: 991px) {
        .rv3dX91-section { min-height: 550px; }
    }

    @media (max-width: 576px) {
        .rv3dX91-section { min-height: 480px; }
        .rv3dX91-tag { font-size: 10px; letter-spacing: 2px; }
    }

    /* Scroll runway: sticky stage, page scroll lock nahi hota */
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

    /* ---------- Product slides (peeche wale) ---------- */
    .rv3dX91-productGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        align-items: center;
        gap: clamp(20px, 5vw, 75px);
        text-align: left;
        width: 100%;
        max-width: 1200px;
        margin: auto;
        padding: clamp(20px, 5vw, 65px);
        box-sizing: border-box;
    }

    .rv3dX91-productVisual {
        display: grid;
        place-items: center;
        min-width: 0;
    }

    .rv3dX91-productVisual img {
        display: block;
        width: 100%;
        height: clamp(169px, 57svh, 428px);
        object-fit: contain;
        filter: drop-shadow(0 18px 24px #0003);
    }

    .rv3dX91-productCopy {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .rv3dX91-productName {
        font-size: clamp(19px, 2.5vw, 36px);
        line-height: 1.25;
        margin: 0 0 15px;
        font-weight: 600;
        display: -webkit-box;
        -webkit-line-clamp: 4;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .rv3dX91-productDesc {
        font-size: 14px;
        line-height: 1.6;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin: 0 0 15px;
    }

    .rv3dX91-price {
        font-size: clamp(20px, 3vw, 32px);
        font-weight: 600;
    }

    .rv3dX91-price del {
        font-size: 14px;
        opacity: .6;
        margin-left: 12px;
    }

    .rv3dX91-stock {
        font-size: 12px;
        margin: 8px 0;
    }

    .rv3dX91-slide[hidden] { display: none !important; }

    .rv3dX91-slide:not([hidden]) {
        animation: rv3dX91-slideIn .55s ease both;
    }

    @keyframes rv3dX91-slideIn {
        from { opacity: 0; transform: translateY(12px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 767px) {
        .rv3dX91-productGrid {
            grid-template-columns: 1fr;
            gap: 10px;
            text-align: center;
            padding: 18px;
        }
        .rv3dX91-productVisual img { height: clamp(90px, 27svh, 240px); }
        .rv3dX91-productName { font-size: clamp(16px, 4vw, 24px); -webkit-line-clamp: 3; margin-bottom: 8px; }
        .rv3dX91-productDesc { -webkit-line-clamp: 2; font-size: 12px; margin-bottom: 8px; }
        .rv3dX91-productGrid .rv3dX91-tag { margin-bottom: 10px; font-size: 9px; letter-spacing: 1px; }
    }

    @media (max-height: 550px) {
        .rv3dX91-productGrid { grid-template-columns: 1fr 1fr; padding: 12px; gap: 12px; }
        .rv3dX91-productVisual img { height: 35svh; }
        .rv3dX91-productDesc { display: none; }
        .rv3dX91-productName { font-size: 16px; -webkit-line-clamp: 3; }
        .rv3dX91-productGrid .rv3dX91-tag { margin-bottom: 5px; font-size: 9px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .rv3dX91-slide:not([hidden]) { animation: none; }
    }

    /* ---------- FRONT LAYER: image + product (pehle sirf ye dikhta hai) ---------- */
    .rv3dX91-front {
        position: absolute;
        inset: 0;
        z-index: 2;
        display: none;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        pointer-events: none;
        background: #e8e2ee;
    }

    .rv3dX91-ready .rv3dX91-front { display: flex; }

    /* Scroll shuru hote hi front chhup jata hai aur canvas (cracks) dikhta hai */
    .rv3dX91-playing .rv3dX91-front,
    .rv3dX91-revealed .rv3dX91-front { visibility: hidden; }

    /* "cover" jaisa behaviour. Image ratio = 1822 / 1004 */
    .rv3dX91-stage {
        position: relative;
        flex: none;
        width: max(100vw, 181.5svh);
        height: max(55.1vw, 100svh);
    }

    .rv3dX91-stageBg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        display: block;
        object-fit: fill;
    }

    /* Product podium par (podium ka centre = image ka 50%) */
    .rv3dX91-stageProduct {
        position: absolute;
        left: 50%;
        bottom: 28.5%;
        transform: translateX(-50%) perspective(900px) rotateX(var(--rx, 0deg)) rotateY(var(--ry, 0deg));
        transform-origin: 50% 90%; /* neeche ka hissa podium par tika rahe */
        will-change: transform;
        display: block;
        z-index: 3;
    }

    svg.rv3dX91-stageProduct {
        width: min(17%, 60vw);
        aspect-ratio: 260 / 360;
        height: auto;
    }

    img.rv3dX91-stageProduct {
        height: 55%;
        width: auto;
        max-width: min(55%, 75vw);
        object-fit: contain;
    }

    img.rv3dX91-stageProduct[data-blend="1"] { mix-blend-mode: multiply; }

    /* ---------- Website name (typing effect) ---------- */
    .rv3dX91-siteName {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%); /* section ke bilkul beech me */
        z-index: 1; /* product (z-index 3) ke PEECHE */
        box-sizing: border-box;
        text-align: center;
        font-family: "Poppins", sans-serif;
        font-size: clamp(36px, 5.2vw, 92px);
        font-weight: 800;
        line-height: 1;
        /* chhoti screen par gap apne aap kam ho jata hai, taaki naam screen se bahar na jaye */
        letter-spacing: min(1.32em, 7vw);
        padding-left: min(1.32em, 7vw); /* letter-spacing ke barabar = naam bilkul beech me */
        white-space: nowrap;
        color: #4f38d3;
        -webkit-text-fill-color: #4f38d3;
        -webkit-text-stroke: 0.8px #ffffff;
        text-shadow:
            0 2px 4px rgba(235, 234, 236, 0.8),
            0 5px 15px rgb(255, 255, 255);
    }

    /* Poora naam pehle se jagah gher leta hai (hidden), isliye typing me text hilta nahi */
    .rv3dX91-siteName .rv3dX91-rest { visibility: hidden; }

    .rv3dX91-caret {
        position: relative;
        display: inline-block;
        width: 0;
        height: 1em;
    }

    .rv3dX91-caret::before {
        content: "";
        position: absolute;
        left: -.08em;
        top: -.05em;
        height: 1em;
        border-left: 2px solid currentColor;
        animation: rv3dX91-blink 1s steps(1) infinite;
    }

    @keyframes rv3dX91-blink {
        50% { opacity: 0; }
    }

    /* ---------- REVEAL LAYER: splash image + product details ---------- */
    .rv3dX91-revealBg {
        position: absolute;
        inset: 0;
        z-index: 0;
        background-color: #06161a;
        background-size: cover;
        background-position: center 62%;
        background-repeat: no-repeat;
    }

    .rv3dX91-revealBg::after {
        content: "";
        position: absolute;
        inset: 0;
        background:
            linear-gradient(270deg, rgba(3, 14, 18, .78) 0%, rgba(3, 14, 18, .35) 55%, rgba(3, 14, 18, .08) 100%),
            linear-gradient(180deg, rgba(3, 14, 18, .35) 0%, rgba(3, 14, 18, 0) 35%);
    }

    .rv3dX91-productVisual {
        border-radius: 28px;
        padding: clamp(12px, 2.2vw, 26px);
    }

    .rv3dX91-productVisual img {
        filter: none;
        border-radius: 16px;
    }

    .rv3dX91-badge {
        position: absolute;
        top: 14px;
        left: 14px;
        z-index: 1;
        background: #79d8bb;
        color: #06201a;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .5px;
        padding: 6px 12px;
        border-radius: 50px;
    }

    .rv3dX91-noImg {
        grid-template-columns: 1fr;
        text-align: center;
    }

    .rv3dX91-productCopy .rv3dX91-tag {
        color: #cfeee5;
        border-color: rgba(121, 216, 187, .45);
        background: rgba(121, 216, 187, .1);
    }

    .rv3dX91-productName {
        color: #ffffff;
        text-shadow: 0 2px 24px rgba(0, 0, 0, .55);
    }

    .rv3dX91-productDesc {
        color: rgba(255, 255, 255, .82);
    }

    .rv3dX91-price {
        color: #79d8bb;
    }

    .rv3dX91-price del {
        color: rgba(255, 255, 255, .7);
    }

    .rv3dX91-stock {
        display: flex;
        align-items: center;
        gap: 8px;
        color: rgba(255, 255, 255, .85);
    }

    .rv3dX91-stock i {
        flex: none;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #9aa7a9;
    }

    .rv3dX91-stock--in i {
        background: #4ade80;
        box-shadow: 0 0 10px #4ade80;
    }

    .rv3dX91-stock--out i {
        background: #f87171;
    }

    .rv3dX91-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-top: 14px;
        padding: 14px 28px;
        background: #ffffff;
        color: #06201a;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: background .3s ease, transform .3s ease;
    }

    .rv3dX91-btn:hover {
        background: #79d8bb;
        transform: translateY(-3px);
    }

    @media (max-width: 767px) {
        .rv3dX91-revealBg::after {
            background: linear-gradient(180deg, rgba(3, 14, 18, .55), rgba(3, 14, 18, .78));
        }

        .rv3dX91-stock {
            justify-content: center;
        }

        .rv3dX91-badge {
            top: 10px;
            left: 10px;
        }
    }

    /* ---------- REVEAL INTRO: image neeche se upar, product gravity se girta hai, phir text nikalta hai ---------- */
    .rv3dX91-productVisual {
        position: relative;
        z-index: 2; /* text ke upar (text product ke peeche se nikalta hai) */
        transform-origin: 50% 100%;
    }

    .rv3dX91-productCopy {
        position: relative;
        z-index: 1;
    }

    .rv3dX91-productCopy > :nth-child(1) { --i: 0; }
    .rv3dX91-productCopy > :nth-child(2) { --i: 1; }
    .rv3dX91-productCopy > :nth-child(3) { --i: 2; }
    .rv3dX91-productCopy > :nth-child(4) { --i: 3; }
    .rv3dX91-productCopy > :nth-child(5) { --i: 4; }
    .rv3dX91-productCopy > :nth-child(6) { --i: 5; }

    .rv3dX91-splash {
        display: none;
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        z-index: 4;
        pointer-events: none;
    }

    .rv3dX91-anim .rv3dX91-splash {
        display: block;
    }

    /* Shuru ki halat (shards tootne se pehle): sab chhupa hua */
    .rv3dX91-anim:not(.rv3dX91-intro) .rv3dX91-revealBg {
        transform: translateY(100%);
    }

    .rv3dX91-anim:not(.rv3dX91-intro) .rv3dX91-introSlide .rv3dX91-productVisual,
    .rv3dX91-anim:not(.rv3dX91-intro) .rv3dX91-introSlide .rv3dX91-productCopy > * {
        opacity: 0;
    }

    /* 1) Splash image neeche se upar */
    .rv3dX91-anim.rv3dX91-intro .rv3dX91-revealBg {
        animation: rv3dX91-bgRise 1.3s cubic-bezier(.16, .84, .24, 1) both;
    }

    /* 2) Product upar se girta hai (gravity), center me tikta hai, phir apni jagah (left) jata hai */
    .rv3dX91-anim.rv3dX91-intro .rv3dX91-introSlide .rv3dX91-productVisual {
        animation: rv3dX91-drop 2.9s linear .2s both;
    }

    /* 3) Product apni jagah pahunchne ke baad text uske peeche se nikal kar right me jata hai */
    .rv3dX91-anim.rv3dX91-intro .rv3dX91-introSlide .rv3dX91-productCopy > * {
        animation: rv3dX91-emerge .95s cubic-bezier(.2, .8, .2, 1) both;
        animation-delay: calc(3s + var(--i, 0) * .12s);
    }

    @keyframes rv3dX91-bgRise {
        from { transform: translateY(100%); }
        to   { transform: translateY(0); }
    }

    @keyframes rv3dX91-drop {
        0% {
            transform: translate(var(--dx, 0px), var(--fromY, -120vh)) rotate(-9deg);
            animation-timing-function: cubic-bezier(.55, 0, .95, .6); /* gravity: dheere shuru, tez hota hua */
        }
        28% {
            transform: translate(var(--dx, 0px), var(--landY, 0px)) rotate(0deg) scale(1.05, .92); /* impact: halka pichak */
            animation-timing-function: cubic-bezier(.2, .7, .3, 1);
        }
        34% {
            transform: translate(var(--dx, 0px), calc(var(--landY, 0px) - 26px)) rotate(1.5deg) scale(.99, 1.02); /* chhota uchhal */
            animation-timing-function: cubic-bezier(.6, 0, .9, .5);
        }
        40% {
            transform: translate(var(--dx, 0px), var(--landY, 0px)) rotate(0deg) scale(1.02, .97);
            animation-timing-function: ease-out;
        }
        44% {
            transform: translate(var(--dx, 0px), var(--landY, 0px)) rotate(0deg) scale(1, 1);
        }
        58% {
            transform: translate(var(--dx, 0px), var(--landY, 0px)) rotate(0deg) scale(1, 1);
            animation-timing-function: cubic-bezier(.65, 0, .25, 1);
        }
        100% {
            transform: translate(0, 0) rotate(0deg) scale(1, 1);
        }
    }

    @keyframes rv3dX91-emerge {
        0% {
            opacity: 0;
            transform: translate(var(--cx0, -120px), var(--cy0, 0px)) scale(.85);
        }
        20% {
            opacity: 1;
        }
        100% {
            opacity: 1;
            transform: translate(0, 0) scale(1);
        }
    }

    /* ---------- Canvas (sirf scroll ke dauran dikhta hai) ---------- */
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

    .rv3dX91-playing .rv3dX91-canvas { visibility: visible; }

    @media (prefers-reduced-motion: reduce) {
        .rv3dX91-canvas { display: none !important; }
    }
</style>


<!-- =====================================================
     SECTION HTML
====================================================== -->

<div class="rv3dX91-scrollTrack">
    <section class="rv3dX91-section" id="rv3dX91Section">

        <?php if ($rv3dX91RevealBg !== ''): ?>
            <div class="rv3dX91-revealBg" style="background-image:url(&quot;<?= $rv3dX91Escape($rv3dX91RevealBg) ?>&quot;)"></div>
        <?php endif; ?>
        <div class="rv3dX91-glow"></div>

        <!-- Asli content (shards ke peeche) -->
        <div class="rv3dX91-content">
            <?php if (!$rv3dX91Products): ?><h2>No products available</h2><?php endif; ?>
            <?php foreach ($rv3dX91Products as $rv3dX91Index => $rv3dX91Product): ?>
                <div class="rv3dX91-slide" <?= $rv3dX91Index !== 0 ? 'hidden' : '' ?>><?php $rv3dX91Render($rv3dX91Product); ?></div>
            <?php endforeach; ?>
        </div>

        <!-- Water splash (product girne par) -->
        <canvas class="rv3dX91-splash" aria-hidden="true"></canvas>

        <?php if ($rv3dX91Products): ?>
            <!-- Front layer: lavender podium image + product -->
            <div class="rv3dX91-front" aria-hidden="true">
                <div class="rv3dX91-stage">
                    <img class="rv3dX91-stageBg" src="<?= $rv3dX91Escape($rv3dX91HeroBg) ?>" alt="" crossorigin="anonymous">

                    <?php if ($rv3dX91HeroProduct !== ''): ?>
                        <img class="rv3dX91-stageProduct" src="<?= $rv3dX91Escape($rv3dX91HeroProduct) ?>" alt="<?= $rv3dX91Escape($rv3dX91HeroProductName) ?>" crossorigin="anonymous"<?= $rv3dX91ProductWhiteBg ? ' data-cutout="1"' : '' ?>>
                    <?php else: ?>
                        <svg class="rv3dX91-stageProduct" viewBox="0 0 260 360" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="rv3dX91StageBottleGrad">
                                    <stop offset="0" stop-color="#121321" />
                                    <stop offset=".35" stop-color="#51447e" />
                                    <stop offset=".7" stop-color="#25213f" />
                                    <stop offset="1" stop-color="#10111b" />
                                </linearGradient>
                                <linearGradient id="rv3dX91StageCapGrad">
                                    <stop offset="0" stop-color="#15151a" />
                                    <stop offset=".5" stop-color="#55555e" />
                                    <stop offset="1" stop-color="#111116" />
                                </linearGradient>
                            </defs>
                            <ellipse cx="130" cy="337" rx="105" ry="13" fill="#2b1f4a" opacity=".35" />
                            <rect x="91" y="24" width="78" height="65" rx="5" fill="url(#rv3dX91StageCapGrad)" />
                            <rect x="105" y="85" width="50" height="19" fill="#aaa5b9" />
                            <rect x="35" y="100" width="190" height="225" rx="23" fill="url(#rv3dX91StageBottleGrad)" stroke="#81749e" stroke-width="2" />
                            <rect x="49" y="115" width="5" height="190" rx="2" fill="#ffffff" opacity=".22" />
                            <rect x="63" y="161" width="134" height="104" rx="2" fill="#151520" stroke="#a9a1bd" />
                            <text x="130" y="190" text-anchor="middle" fill="#ffffff" font-family="Georgia,serif" font-size="19" letter-spacing="3">BASALTE</text>
                            <text x="130" y="217" text-anchor="middle" fill="#d4cce7" font-family="Georgia,serif" font-size="10" letter-spacing="1">MIDNIGHT ESSENCE</text>
                            <text x="130" y="245" text-anchor="middle" fill="#ffffff" font-family="Georgia,serif" font-size="9">EAU DE PARFUM · 100 ML</text>
                        </svg>
                    <?php endif; ?>
                </div>

                <!-- Website name: typing effect -->
                <div class="rv3dX91-siteName" data-text="<?= $rv3dX91Escape($rv3dX91SiteName) ?>">
                    <span class="rv3dX91-typed"></span><i class="rv3dX91-caret"></i><span class="rv3dX91-rest"><?= $rv3dX91Escape($rv3dX91SiteName) ?></span>
                </div>
            </div>
        <?php endif; ?>

        <!-- 3D animation canvas -->
        <canvas class="rv3dX91-canvas" id="rv3dX91Canvas" aria-hidden="true"></canvas>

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
        let revealed = false,
            inView = false,
            timer = null,
            introDone = false; // reveal animation khatam hone ke baad hi slider chalta hai
        const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;

        function syncSlider() {
            const run = revealed && introDone && inView && !document.hidden && !reduced && slides.length > 1;
            if (!run && timer !== null) {
                clearInterval(timer);
                timer = null;
            }
            if (run && timer === null) timer = setInterval(() => {
                slides[slideIndex].hidden = true;
                slideIndex = (slideIndex + 1) % slides.length;
                slides[slideIndex].hidden = false;
            }, 5000);
        }
        if ('IntersectionObserver' in window) new IntersectionObserver(entries => {
            inView = entries[0].isIntersecting;
            syncSlider();
        }, {
            threshold: .15
        }).observe(section);
        else inView = true;
        document.addEventListener('visibilitychange', syncSlider);
        if (reduced || !slides.length || !front) {
            revealed = true;
            introDone = true;
            syncSlider();
            return;
        }

        const bgImg = front.querySelector('.rv3dX91-stageBg');
        const productEl = front.querySelector('.rv3dX91-stageProduct');

        // ---- Product apni jagah par mouse ke hisaab se ghumta hai (real 3D feel) ----
        let ptrX = 0, ptrY = 0, ptrOn = false, curX = 0, curY = 0;
        const MAX_Y = 22, // left-right ghumna (degree)
            MAX_X = 12; // upar-neeche jhukna (degree)
        if (productEl) {
            section.addEventListener("pointermove", e => {
                if (e.pointerType === "touch") return;
                const r = section.getBoundingClientRect();
                ptrX = Math.max(-1, Math.min(1, ((e.clientX - r.left) / r.width - .5) * 2));
                ptrY = Math.max(-1, Math.min(1, ((e.clientY - r.top) / r.height - .5) * 2));
                ptrOn = true;
            });
            section.addEventListener("pointerleave", () => {
                ptrOn = false;
            });
        }

        function tiltLoop(t) {
            if (failed || !productEl) return;
            requestAnimationFrame(tiltLoop);
            if (!inView || document.hidden) return;
            const atRest = !section.classList.contains("rv3dX91-playing") && !revealed;
            // mouse nahi (mobile/touch) to halka sa apne aap jhoolta hai
            const tY = !atRest ? 0 : ptrOn ? ptrX * MAX_Y : Math.sin(t / 1700) * 7;
            const tX = !atRest ? 0 : ptrOn ? -ptrY * MAX_X : Math.cos(t / 2100) * 2.5;
            curY += (tY - curY) * .09;
            curX += (tX - curX) * .09;
            productEl.style.setProperty("--ry", curY.toFixed(2) + "deg");
            productEl.style.setProperty("--rx", curX.toFixed(2) + "deg");
        }

        // ---- Product photo ka white background hatana (taaki naam product ke peeche dikhe) ----
        async function cutoutWhite(img) {
            const maxD = 900;
            const sc = Math.min(1, maxD / Math.max(img.naturalWidth, img.naturalHeight));
            const w = Math.round(img.naturalWidth * sc),
                h = Math.round(img.naturalHeight * sc);
            const c = document.createElement("canvas");
            c.width = w;
            c.height = h;
            const x = c.getContext("2d", {
                willReadFrequently: true
            });
            x.drawImage(img, 0, 0, w, h);
            const id = x.getImageData(0, 0, w, h),
                d = id.data;
            if (d[3] < 250) return; // pehle se transparent hai
            const near = k => d[k * 4 + 3] > 0 && Math.min(d[k * 4], d[k * 4 + 1], d[k * 4 + 2]) >= 236;
            const seen = new Uint8Array(w * h),
                stack = [];
            const push = (px, py) => {
                if (px < 0 || py < 0 || px >= w || py >= h) return;
                const k = py * w + px;
                if (seen[k] || !near(k)) return;
                seen[k] = 1;
                stack.push(k);
            };
            for (let i = 0; i < w; i++) {
                push(i, 0);
                push(i, h - 1);
            }
            for (let j = 0; j < h; j++) {
                push(0, j);
                push(w - 1, j);
            }
            while (stack.length) {
                const k = stack.pop(),
                    px = k % w,
                    py = (k / w) | 0;
                push(px + 1, py);
                push(px - 1, py);
                push(px, py + 1);
                push(px, py - 1);
            }
            for (let k = 0; k < w * h; k++)
                if (seen[k]) d[k * 4 + 3] = 0;
            // kinaare halke naram (safed rim na dikhe)
            for (let py = 0; py < h; py++)
                for (let px = 0; px < w; px++) {
                    const k = py * w + px;
                    if (seen[k]) continue;
                    const edge = (px > 0 && seen[k - 1]) || (px < w - 1 && seen[k + 1]) || (py > 0 && seen[k - w]) || (py < h - 1 && seen[k + w]);
                    if (edge) {
                        const m = Math.min(d[k * 4], d[k * 4 + 1], d[k * 4 + 2]);
                        if (m > 200) d[k * 4 + 3] = Math.round(255 * (255 - m) / 55);
                    }
                }
            x.putImageData(id, 0, 0);
            img.src = c.toDataURL("image/png");
            await img.decode();
        }

        // ---- Website name typing effect ----
        function typeName() {
            const nameEl = front.querySelector(".rv3dX91-siteName");
            if (!nameEl) return;
            const text = nameEl.dataset.text || "";
            const typed = nameEl.querySelector(".rv3dX91-typed");
            const rest = nameEl.querySelector(".rv3dX91-rest");
            let i = 0;
            const step = () => {
                if (failed) return;
                if (!inView || document.hidden) { // section dikh nahi raha to ruk jao
                    setTimeout(step, 200);
                    return;
                }
                i++;
                typed.textContent = text.slice(0, i);
                rest.textContent = text.slice(i);
                if (i < text.length) setTimeout(step, 120 + Math.random() * 90);
            };
            setTimeout(step, 700);
        }

        // ================= REVEAL INTRO =================
        // image neeche se upar -> product gravity se girta hai -> pani uchalta hai -> product left me jata hai -> text right me nikalta hai
        const splash = section.querySelector(".rv3dX91-splash");
        const sctx = splash ? splash.getContext("2d") : null;
        let introOn = false,
            introTimer = 0,
            splashTimers = [],
            splashRaf = 0,
            drops = [],
            rings = [],
            flash = 0,
            lastT = 0,
            sW = 0,
            sH = 0;
        const impact = {
            x: 0,
            y: 0
        };

        function sizeSplash() {
            const dpr = Math.min(devicePixelRatio || 1, 1.5);
            sW = section.clientWidth;
            sH = section.clientHeight;
            splash.width = Math.round(sW * dpr);
            splash.height = Math.round(sH * dpr);
            sctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        }

        // pani ke chheente: upar ki taraf uchalte hain, gravity se wapas girte hain
        function burst(count, power) {
            const sc = Math.max(.6, Math.min(1.4, Math.min(sW, sH) / 800));
            for (let i = 0; i < count; i++) {
                const a = -Math.PI / 2 + (Math.random() - .5) * (1.1 + power * .7);
                const sp = (.3 + Math.random() * .8) * power * sH * 1.25;
                drops.push({
                    x: impact.x + (Math.random() - .5) * sW * .07 * power,
                    y: impact.y,
                    vx: Math.cos(a) * sp,
                    vy: Math.sin(a) * sp,
                    r: (1 + Math.random() * 3.4) * sc,
                    life: 0,
                    max: 1.5 + Math.random() * .9
                });
            }
            rings.push({
                t: 0,
                pow: power
            });
            flash = Math.max(flash, power);
            if (!splashRaf) {
                lastT = performance.now();
                splashRaf = requestAnimationFrame(splashFrame);
            }
        }

        function splashFrame(t) {
            const dt = Math.min(.033, Math.max(0, (t - lastT) / 1000));
            lastT = t;
            const g = sH * 1.8; // gravity (screen height ke hisaab se, har device par same feel)
            sctx.clearRect(0, 0, sW, sH);
            if (flash > 0) {
                const gr = sctx.createRadialGradient(impact.x, impact.y, 0, impact.x, impact.y, sW * .35);
                gr.addColorStop(0, `rgba(190,255,240,${(.4 * flash).toFixed(3)})`);
                gr.addColorStop(1, "rgba(190,255,240,0)");
                sctx.fillStyle = gr;
                sctx.fillRect(0, 0, sW, sH);
                flash = Math.max(0, flash - dt * 2.4);
            }
            sctx.strokeStyle = "rgb(200,255,245)";
            sctx.lineWidth = 2;
            for (let i = rings.length - 1; i >= 0; i--) {
                const r = rings[i];
                r.t += dt;
                const k = r.t / 1.1;
                if (k >= 1) {
                    rings.splice(i, 1);
                    continue;
                }
                const rx = sW * .3 * r.pow * Math.sqrt(k);
                sctx.globalAlpha = (1 - k) * .55;
                sctx.beginPath();
                sctx.ellipse(impact.x, impact.y, rx, rx * .16, 0, 0, Math.PI * 2);
                sctx.stroke();
            }
            sctx.globalAlpha = 1;
            sctx.lineCap = "round";
            for (let i = drops.length - 1; i >= 0; i--) {
                const d = drops[i];
                d.vy += g * dt;
                d.x += d.vx * dt;
                d.y += d.vy * dt;
                d.life += dt;
                if (d.life > d.max || d.y > sH + 20) {
                    drops.splice(i, 1);
                    continue;
                }
                const a = Math.min(1, (d.max - d.life) / .5);
                sctx.strokeStyle = `rgba(205,255,246,${(.45 * a).toFixed(3)})`;
                sctx.lineWidth = d.r * 1.3;
                sctx.beginPath();
                sctx.moveTo(d.x - d.vx * .035, d.y - d.vy * .035);
                sctx.lineTo(d.x, d.y);
                sctx.stroke();
                sctx.fillStyle = `rgba(238,255,252,${(.92 * a).toFixed(3)})`;
                sctx.beginPath();
                sctx.arc(d.x, d.y, d.r, 0, Math.PI * 2);
                sctx.fill();
            }
            if (drops.length || rings.length || flash > 0) splashRaf = requestAnimationFrame(splashFrame);
            else {
                splashRaf = 0;
                sctx.clearRect(0, 0, sW, sH);
            }
        }

        function stopSplash() {
            splashTimers.forEach(clearTimeout);
            splashTimers = [];
            cancelAnimationFrame(splashRaf);
            splashRaf = 0;
            drops = [];
            rings = [];
            flash = 0;
            if (sctx) sctx.clearRect(0, 0, sW || 1, sH || 1);
        }

        function startIntro() {
            const slide = slides[slideIndex];
            if (!slide) return;
            const sr = section.getBoundingClientRect();
            const W = sr.width,
                H = sr.height;
            const vis = slide.querySelector(".rv3dX91-productVisual");
            const copy = slide.querySelector(".rv3dX91-productCopy");
            const set = (k, v) => slide.style.setProperty(k, v);
            let hasProduct = false;

            // layout abhi neutral hai (sirf opacity 0), isliye asli jagah naap sakte hain
            if (vis) {
                const vr = vis.getBoundingClientRect();
                if (vr.width && vr.height) {
                    hasProduct = true;
                    const vcx = vr.left + vr.width / 2 - sr.left,
                        vcy = vr.top + vr.height / 2 - sr.top;
                    const bottom = vr.bottom - sr.top;
                    // center me girna: product ka neeche wala hissa section ke ~82% par tikta hai
                    let landY = H * .82 - bottom;
                    landY = Math.max(-vr.height * .15, Math.min(landY, H * .5));
                    set("--dx", (W / 2 - vcx).toFixed(1) + "px");
                    set("--fromY", (-bottom - vr.height * .3 - 40).toFixed(1) + "px");
                    set("--landY", landY.toFixed(1) + "px");
                    if (copy) {
                        const cr = copy.getBoundingClientRect();
                        set("--cx0", (vcx - (cr.left + cr.width / 2 - sr.left)).toFixed(1) + "px");
                        set("--cy0", (vcy - (cr.top + cr.height / 2 - sr.top)).toFixed(1) + "px");
                    }
                    impact.x = W / 2;
                    impact.y = Math.min(H * .95, bottom + landY);
                }
            }
            if (!hasProduct && copy) {
                set("--cx0", "0px");
                set("--cy0", "60px");
            }

            section.classList.add("rv3dX91-intro");

            if (hasProduct && sctx) {
                sizeSplash();
                drops = [];
                rings = [];
                // pehla impact (0.2s delay + 28% of 2.9s) aur chhota doosra impact (40%)
                splashTimers.push(setTimeout(() => burst(Math.max(70, Math.min(170, Math.round(sW / 7))), 1), 1010));
                splashTimers.push(setTimeout(() => burst(36, .45), 1380));
            }
            introTimer = setTimeout(() => {
                introDone = true;
                slide.classList.remove("rv3dX91-introSlide"); // ab ye slide normal slider ka hissa hai
                syncSlider();
            }, 4800);
        }

        function resetIntro() {
            clearTimeout(introTimer);
            stopSplash();
            section.classList.remove("rv3dX91-intro");
            introDone = false;
            syncSlider();
            slides.forEach(sl => sl.classList.remove("rv3dX91-introSlide"));
            slides[slideIndex]?.classList.add("rv3dX91-introSlide");
        }

        function setIntro(on) {
            if (on === introOn) return;
            introOn = on;
            on ? startIntro() : resetIntro();
        }

        let renderer, scene, camera, texture, sideMaterial, faceMaterial, edgeMaterial, resizeObserver, generation = 0;
        let blocks = [],
            frame = 0,
            failed = false;
        const config = {
            scrollScreens: 1.5,
            holdScreens: 0.9, // shatter ke baad itni scroll tak section ruka rehta hai, taaki reveal animation poori dikhe
            introAt: 0.5, // shatter ka itna hissa hone par reveal animation shuru
            crackPhase: 0.14, // scroll ka shuruaati hissa: sirf cracks dikhte hain, tukde hilte nahi
            thickness: 7,
            cameraZ: 75,
            flyDistance: 90,
            spread: 1.25
        };
        const clamp = n => Math.max(0, Math.min(1, n));
        const smooth = n => n * n * (3 - 2 * n);

        function fallback() {
            failed = true;
            generation++;
            revealed = true;
            introDone = true;
            clearTimeout(introTimer);
            stopSplash();
            syncSlider();
            cancelAnimationFrame(frame);
            window.removeEventListener("scroll", schedule);
            window.removeEventListener("resize", rebuild);
            resizeObserver?.disconnect();
            track.classList.remove("rv3dX91-active");
            section.classList.remove("rv3dX91-ready", "rv3dX91-playing", "rv3dX91-anim", "rv3dX91-intro");
            slides.forEach(sl => sl.classList.remove("rv3dX91-introSlide"));
            clear();
            renderer?.dispose();
        }

        function clear() {
            for (const b of blocks) {
                scene.remove(b.mesh);
                b.edge.geometry.dispose();
                b.mesh.geometry.dispose();
            }
            blocks = [];
            texture?.dispose();
            sideMaterial?.dispose();
            faceMaterial?.dispose();
            edgeMaterial?.dispose();
        }

        function draw() {
            if (frame) cancelAnimationFrame(frame);
            frame = 0;
            if (failed || !blocks.length) return;

            const distance = section.offsetHeight * config.scrollScreens; // sirf shatter ki doori
            const progress = clamp(-track.getBoundingClientRect().top / Math.max(1, distance));
            const done = progress >= 1;
            setIntro(progress >= config.introAt);
            const started = progress > 0.003;

            revealed = done;
            syncSlider();
            section.classList.toggle("rv3dX91-revealed", done);
            section.classList.toggle("rv3dX91-playing", started && !done);
            if (!started || done) return; // started nahi = sirf clean image dikhti hai

            // Phase 1: cracks fade in (tukde jagah par). Phase 2: tukde toot kar udte hain.
            const crack = smooth(clamp(progress / config.crackPhase));
            const mp = clamp((progress - config.crackPhase) / (1 - config.crackPhase));

            edgeMaterial.opacity = .8 * crack;
            sideMaterial.opacity = .85 * crack;
            faceMaterial.specular.setRGB(.5 * mp, .65 * mp, .85 * mp); // chamak sirf tootte waqt

            for (const b of blocks) {
                const p = clamp((mp - b.delay) / (1 - b.delay));
                const eased = smooth(p);
                b.mesh.rotation.set(b.tx * crack + b.rx * eased, b.ty * crack + b.ry * eased, b.rz * eased);
                const flight = p * p;
                b.mesh.position.set(
                    b.x + b.dx * flight * config.spread,
                    b.y + b.dy * flight * config.spread,
                    config.flyDistance * flight
                );
                b.mesh.visible = p < 1 && b.mesh.position.z < config.cameraZ + 14;
            }
            renderer.render(scene, camera);
        }

        function schedule() {
            if (!failed && !frame) frame = requestAnimationFrame(draw);
        }

        // SVG product ko image me badalna (canvas par draw karne ke liye)
        function svgToImage(svg) {
            return new Promise((resolve, reject) => {
                const clone = svg.cloneNode(true);
                clone.setAttribute("xmlns", "http://www.w3.org/2000/svg");
                clone.setAttribute("width", "260");
                clone.setAttribute("height", "360");
                const xml = new XMLSerializer().serializeToString(clone);
                const img = new Image();
                img.onload = () => resolve(img);
                img.onerror = reject;
                img.src = "data:image/svg+xml;charset=utf-8," + encodeURIComponent(xml);
            });
        }

        // Front layer (image + product) ko seedha canvas par banana (html2canvas ki zaroorat nahi)
        async function composeTexture(w, h) {
            const s = Math.min(Math.min(devicePixelRatio || 1, 1.5), 2048 / Math.max(w, h));
            const c = document.createElement("canvas");
            c.width = Math.round(w * s);
            c.height = Math.round(h * s);
            const ctx = c.getContext("2d");
            ctx.scale(s, s);
            ctx.fillStyle = "#e8e2ee";
            ctx.fillRect(0, 0, w, h);

            const fr = front.getBoundingClientRect();
            const rel = el => {
                const r = el.getBoundingClientRect();
                return {
                    x: r.left - fr.left,
                    y: r.top - fr.top,
                    w: r.width,
                    h: r.height
                };
            };

            if (bgImg && bgImg.naturalWidth) {
                const r = rel(bgImg);
                ctx.drawImage(bgImg, r.x, r.y, r.w, r.h);
            }
            // Website name: pehle draw hota hai (product ke PEECHE), hamesha poora naam
            const nameEl = front.querySelector(".rv3dX91-siteName");
            if (nameEl && nameEl.dataset.text) {
                const cs = getComputedStyle(nameEl);
                const r = rel(nameEl);
                const ls = parseFloat(cs.letterSpacing) || 0;
                const chars = [...nameEl.dataset.text];
                ctx.save();
                ctx.font = `${cs.fontWeight} ${cs.fontSize} ${cs.fontFamily}`;
                ctx.textBaseline = "middle";
                ctx.textAlign = "left";
                const adv = chars.map(ch => ctx.measureText(ch).width);
                const startX = r.x + (parseFloat(cs.paddingLeft) || 0);
                const y = r.y + r.h / 2;
                const strokeW = parseFloat(cs.webkitTextStrokeWidth) || 0;
                const fill = cs.webkitTextFillColor && cs.webkitTextFillColor !== "rgba(0, 0, 0, 0)" ? cs.webkitTextFillColor : cs.color;
                const shadows = [...(cs.textShadow || "").matchAll(/(rgba?\([^)]*\))\s+(-?[\d.]+)px\s+(-?[\d.]+)px\s+([\d.]+)px/g)];
                const paint = withStroke => {
                    let x = startX;
                    chars.forEach((ch, i) => {
                        ctx.fillText(ch, x, y);
                        if (withStroke && strokeW) ctx.strokeText(ch, x, y);
                        x += adv[i] + ls;
                    });
                };
                ctx.fillStyle = fill;
                ctx.strokeStyle = cs.webkitTextStrokeColor || "#ffffff";
                ctx.lineWidth = strokeW;
                // canvas shadow transform ko ignore karta hai, isliye scale (s) se multiply
                for (const m of shadows.reverse()) {
                    ctx.shadowColor = m[1];
                    ctx.shadowOffsetX = parseFloat(m[2]) * s;
                    ctx.shadowOffsetY = parseFloat(m[3]) * s;
                    ctx.shadowBlur = parseFloat(m[4]) * s;
                    paint(false);
                }
                ctx.shadowColor = "transparent";
                paint(true);
                ctx.restore();
            }
            if (productEl) {
                // tilt ko 0 karke measure karo, taaki texture me product seedha aaye
                const prevRx = productEl.style.getPropertyValue("--rx"),
                    prevRy = productEl.style.getPropertyValue("--ry");
                productEl.style.setProperty("--rx", "0deg");
                productEl.style.setProperty("--ry", "0deg");
                const r = rel(productEl);
                productEl.style.setProperty("--rx", prevRx || "0deg");
                productEl.style.setProperty("--ry", prevRy || "0deg");
                if (productEl.tagName.toLowerCase() === "svg") {
                    ctx.drawImage(await svgToImage(productEl), r.x, r.y, r.w, r.h);
                } else if (productEl.naturalWidth) {
                    // object-fit: contain jaisa
                    const ratio = productEl.naturalWidth / productEl.naturalHeight;
                    let dw = r.w,
                        dh = r.w / ratio;
                    if (dh > r.h) {
                        dh = r.h;
                        dw = r.h * ratio;
                    }
                    if (productEl.dataset.blend === "1") ctx.globalCompositeOperation = "multiply";
                    ctx.drawImage(productEl, r.x + (r.w - dw) / 2, r.y + (r.h - dh) / 2, dw, dh);
                    ctx.globalCompositeOperation = "source-over";
                }
            }
            return c;
        }

        async function rebuild() {
            if (failed) return;
            const token = ++generation;
            const w = section.clientWidth,
                h = section.clientHeight;
            if (!w || !h) return;
            try {
                track.style.setProperty("--rv3dX91-scrollDistance", `${h * (config.scrollScreens + config.holdScreens)}px`);

                const snapshot = await composeTexture(w, h);
                if (failed || token !== generation) return;

                camera.aspect = w / h;
                camera.updateProjectionMatrix();
                renderer.setSize(w, h, false);
                clear();

                texture = new THREE.CanvasTexture(snapshot);
                texture.colorSpace = THREE.SRGBColorSpace;
                texture.minFilter = THREE.LinearFilter;

                // Face: image bilkul asli (emissive). Chamak (specular) shuru me 0, tootte waqt badhti hai.
                faceMaterial = new THREE.MeshPhongMaterial({
                    color: 0x000000,
                    emissive: 0xffffff,
                    emissiveMap: texture,
                    specular: 0x000000,
                    shininess: 90
                });
                // Side: ice-blue translucent (shuru me invisible)
                sideMaterial = new THREE.MeshPhongMaterial({
                    color: 0xaee6ff,
                    emissive: 0x2a5f80,
                    specular: 0xffffff,
                    shininess: 120,
                    transparent: true,
                    opacity: 0
                });
                // Crack lines (shuru me invisible)
                edgeMaterial = new THREE.LineBasicMaterial({
                    color: 0xdff6ff,
                    transparent: true,
                    opacity: 0
                });

                const worldH = 2 * Math.tan(camera.fov * Math.PI / 360) * (config.cameraZ - config.thickness / 2);
                const worldW = worldH * camera.aspect;
                const size = w <= 576 ? 13 : 11;
                const cols = Math.ceil(worldW / size),
                    rows = Math.ceil(worldH / size);
                const bw = worldW / cols,
                    bh = worldH / rows;
                const rnd = n => {
                    const s = Math.sin(n * 127.1) * 43758.5453;
                    return s - Math.floor(s);
                };

                // Jittered grid points (shared, taaki shards ke beech gap na rahe)
                const pts = [];
                for (let i = 0; i <= cols; i++) {
                    pts[i] = [];
                    for (let j = 0; j <= rows; j++) {
                        const onSideEdge = i === 0 || i === cols;
                        const onTopEdge = j === 0 || j === rows;
                        const jx = onSideEdge ? 0 : (rnd(i * 31 + j * 17) - .5) * bw * .7;
                        const jy = onTopEdge ? 0 : (rnd(i * 53 + j * 11) - .5) * bh * .7;
                        pts[i][j] = [-worldW / 2 + i * bw + jx, -worldH / 2 + j * bh + jy];
                    }
                }

                function addShard(a, b, c, id) {
                    const shape = new THREE.Shape();
                    shape.moveTo(a[0], a[1]);
                    shape.lineTo(b[0], b[1]);
                    shape.lineTo(c[0], c[1]);
                    shape.closePath();
                    const geo = new THREE.ExtrudeGeometry(shape, {
                        depth: config.thickness,
                        bevelEnabled: false
                    });
                    geo.translate(0, 0, -config.thickness / 2);

                    // UV: poore screen texture ka sahi hissa
                    const pos = geo.attributes.position,
                        uv = geo.attributes.uv;
                    for (let k = 0; k < pos.count; k++) {
                        uv.setXY(k, (pos.getX(k) + worldW / 2) / worldW, (pos.getY(k) + worldH / 2) / worldH);
                    }
                    uv.needsUpdate = true;

                    const cx = (a[0] + b[0] + c[0]) / 3,
                        cy = (a[1] + b[1] + c[1]) / 3;
                    geo.translate(-cx, -cy, 0);

                    const mesh = new THREE.Mesh(geo, [faceMaterial, sideMaterial]);
                    const edge = new THREE.LineSegments(new THREE.EdgesGeometry(geo), edgeMaterial);
                    mesh.add(edge);
                    mesh.position.set(cx, cy, 0);
                    scene.add(mesh);

                    const seed = rnd(id);
                    blocks.push({
                        mesh,
                        edge,
                        x: cx,
                        y: cy,
                        dx: cx * .8 + (seed - .5) * 28,
                        dy: cy * .8 + (.5 - seed) * 22,
                        delay: seed * .42,
                        rx: (seed - .5) * 3.8,
                        ry: (.5 - seed) * 4.5,
                        rz: (seed - .5) * 2.4,
                        tx: (rnd(id + 7) - .5) * .09,
                        ty: (rnd(id + 13) - .5) * .09
                    });
                }

                for (let x = 0; x < cols; x++)
                    for (let y = 0; y < rows; y++) {
                        const p00 = pts[x][y],
                            p10 = pts[x + 1][y],
                            p01 = pts[x][y + 1],
                            p11 = pts[x + 1][y + 1];
                        const id = x * 97 + y * 31;
                        if (rnd(id + 3) > .5) {
                            addShard(p00, p10, p11, id);
                            addShard(p00, p11, p01, id + 1);
                        } else {
                            addShard(p00, p10, p01, id);
                            addShard(p10, p11, p01, id + 1);
                        }
                    }

                draw();
            } catch (error) {
                fallback();
                console.warn('rv3dX91 build failed', error);
            }
        }

        let THREE;
        try {
            THREE = await import("https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js");
            await document.fonts?.ready;
            await Promise.all([...front.querySelectorAll("img")].map(img => img.decode().catch(() => {})));
            if (productEl && productEl.tagName.toLowerCase() === "img" && productEl.dataset.cutout === "1" && productEl.naturalWidth) {
                try {
                    await cutoutWhite(productEl);
                } catch (e) {
                    productEl.dataset.blend = "1"; // cutout na ho paye to multiply fallback
                    console.warn("rv3dX91 cutout skipped", e);
                }
            }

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

            // Lights sirf tootte waqt ki chamak aur sides ke liye
            scene.add(new THREE.AmbientLight(0xffffff, 0.6));
            const light = new THREE.DirectionalLight(0xffffff, 1.2);
            light.position.set(30, 40, 100);
            scene.add(light);
            const light2 = new THREE.DirectionalLight(0x9fd8ff, 0.9);
            light2.position.set(-60, -30, 70);
            scene.add(light2);

            track.classList.add("rv3dX91-active");
            section.classList.add("rv3dX91-ready", "rv3dX91-anim");
            slides[slideIndex]?.classList.add("rv3dX91-introSlide");
            typeName();
            await rebuild();
            if (failed) return;
            requestAnimationFrame(tiltLoop);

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