
<!-- =========================================================
     PREMIUM 3D ANIMATED PERFUME FOOTER
     Unique namespace: pfWaveX92
========================================================== -->

<style>
    .pfWaveX92-footer {
        --pfWaveX92-accent: #5147a5;
        --pfWaveX92-text: #212529;
        --pfWaveX92-muted: #454552;
        --pfWaveX92-bg: #ffffff;

        position: relative;
        width: 100%;
        isolation: isolate;
        overflow: hidden;
        background: var(--pfWaveX92-bg);
        color: var(--pfWaveX92-text);
        font-family: "Poppins", sans-serif;
    }

    .pfWaveX92-footer,
    .pfWaveX92-footer * {
        box-sizing: border-box;
    }

    /* ===============================
       THREE.JS BACKGROUND
    =============================== */

    .pfWaveX92-canvas {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        display: block;
        z-index: 0;
        pointer-events: none;
    }

    .pfWaveX92-overlay {
        position: absolute;
        inset: 0;
        z-index: 1;
        pointer-events: none;
        background: linear-gradient(180deg, #ffffff 0%, rgba(255,255,255,.97) 38%, rgba(255,255,255,.72) 65%, rgba(255,255,255,0) 90%);
    }

    .pfWaveX92-container {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 1440px;
        margin: 0 auto;
        padding: 0 65px;
    }

    /* ===============================
       NEWSLETTER
    =============================== */

    .pfWaveX92-newsletter {
        display: grid;
        grid-template-columns: 1fr 1fr;
        align-items: center;
        gap: 50px;
        padding: 75px 0 55px;
        border-bottom: 1px solid rgba(30, 30, 45, 0.13);
    }

    .pfWaveX92-eyebrow {
        display: inline-block;
        margin-bottom: 15px;
        color: var(--pfWaveX92-accent);
        font-size: 11px;
        font-weight: 500;
        letter-spacing: 4px;
        text-transform: uppercase;
    }

    .pfWaveX92-newsTitle {
        margin: 0 0 15px;
        font-family: Georgia, serif;
        font-size: clamp(32px, 4vw, 52px);
        font-weight: 400;
        line-height: 1.15;
        color: var(--pfWaveX92-text);
    }

    .pfWaveX92-newsTitle em {
        color: var(--pfWaveX92-accent);
        font-weight: 400;
    }

    .pfWaveX92-newsDesc {
        margin: 0;
        max-width: 500px;
        font-size: 13px;
        line-height: 1.9;
        color: var(--pfWaveX92-muted);
    }

    .pfWaveX92-form {
        display: flex;
        width: 100%;
        border-bottom: 1px solid var(--pfWaveX92-accent);
        padding-bottom: 12px;
        gap: 15px;
    }

    .pfWaveX92-input {
        flex: 1;
        width: 100%;
        min-width: 0;
        padding: 12px 0;
        border: 0;
        outline: none;
        background: transparent;
        color: #212529;
        font-family: inherit;
        font-size: 14px;
    }

    .pfWaveX92-input::placeholder {
        color: #656575;
    }

    .pfWaveX92-input:focus-visible {
        outline: 1px solid var(--pfWaveX92-accent);
        outline-offset: 3px;
    }

    .pfWaveX92-subscribe {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        border: 0;
        padding: 13px 23px;
        background: var(--pfWaveX92-accent);
        color: #ffffff;
        font-family: inherit;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    .pfWaveX92-subscribe:hover {
        background: #353080;
    }

    .pfWaveX92-formNote {
        margin: 12px 0 0;
        font-size: 11px;
        line-height: 1.6;
        color: var(--pfWaveX92-muted);
    }

    /* ===============================
       FOOTER COLUMNS
    =============================== */

    .pfWaveX92-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr 1fr 1.2fr;
        gap: 45px;
        padding: 60px 0;
    }

    .pfWaveX92-brand {
        display: inline-block;
        margin-bottom: 25px;
        text-decoration: none;
        color: #212529;
    }

    .pfWaveX92-brandName {
        display: block;
        font-family: Georgia, serif;
        font-size: 32px;
        font-weight: 400;
        letter-spacing: 7px;
        line-height: 1.2;
    }

    .pfWaveX92-brandTag {
        display: block;
        margin-top: 9px;
        font-size: 9px;
        letter-spacing: 5px;
        color: var(--pfWaveX92-accent);
    }

    .pfWaveX92-about {
        max-width: 310px;
        margin: 0 0 25px;
        color: var(--pfWaveX92-muted);
        font-size: 13px;
        line-height: 1.9;
    }

    .pfWaveX92-colTitle {
        margin: 0 0 25px;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: var(--pfWaveX92-accent);
    }

    .pfWaveX92-links {
        display: flex;
        flex-direction: column;
        gap: 15px;
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .pfWaveX92-link {
        display: inline-block;
        width: fit-content;
        color: var(--pfWaveX92-muted);
        font-size: 13px;
        line-height: 1.5;
        text-decoration: none;
        transition: color 0.3s ease,
                    transform 0.3s ease;
    }

    .pfWaveX92-link:hover {
        color: var(--pfWaveX92-accent);
        transform: translateX(5px);
    }

    /* ===============================
       SOCIAL MEDIA
    =============================== */

    .pfWaveX92-socials {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .pfWaveX92-social {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border: 1px solid rgba(30, 30, 45, 0.2);
        border-radius: 50%;
        color: #212529;
        text-decoration: none;
        transition: background 0.3s ease,
                    color 0.3s ease,
                    border-color 0.3s ease,
                    transform 0.3s ease;
    }

    .pfWaveX92-social:hover {
        background: var(--pfWaveX92-accent);
        border-color: var(--pfWaveX92-accent);
        color: #ffffff;
        transform: translateY(-4px);
    }

    .pfWaveX92-social svg {
        width: 16px;
        height: 16px;
        fill: currentColor;
    }

    /* ===============================
       CONTACT DETAILS
    =============================== */

    .pfWaveX92-contactItem {
        margin-bottom: 20px;
    }

    .pfWaveX92-contactLabel {
        display: block;
        margin-bottom: 7px;
        color: var(--pfWaveX92-accent);
        font-size: 10px;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .pfWaveX92-contactText {
        display: block;
        color: var(--pfWaveX92-muted);
        text-decoration: none;
        font-size: 13px;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .pfWaveX92-contactText:hover {
        color: #212529;
    }

    /* ===============================
       LARGE BRAND WATERMARK
    =============================== */

    .pfWaveX92-watermark {
        position: relative;
        text-align: center;
        overflow: hidden;
        padding: 10px 0 30px;
        pointer-events: none;
    }

    .pfWaveX92-watermarkText {
        display: block;
        margin: 0;
        font-family: Georgia, serif;
        font-size: clamp(50px, 13vw, 190px);
        font-weight: 400;
        line-height: 1;
        letter-spacing: 0.06em;
        color: rgba(255,255,255,.25);
        -webkit-text-stroke: 1px rgba(81, 71, 165, 0.45);
        user-select: none;
    }

    /* ===============================
       BOTTOM COPYRIGHT BAR
    =============================== */

    .pfWaveX92-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        padding: 25px 0;
        background: #1e1e22;
        box-shadow: 0 0 0 100vmax #1e1e22;
        clip-path: inset(0 -100vmax);
        border-top: 1px solid rgba(30, 30, 45, 0.15);
    }

    .pfWaveX92-copyright {
        margin: 0;
        font-size: 12px;
        color: #e4e4ef;
    }

    .pfWaveX92-legal {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 25px;
    }

    .pfWaveX92-legalLink {
        font-size: 11px;
        color: #e4e4ef;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .pfWaveX92-legalLink:hover {
        color: #8bd9ff;
    }

    /* ===============================
       TABLET RESPONSIVE
    =============================== */

    @media (max-width: 1024px) {
        .pfWaveX92-container {
            padding: 0 35px;
        }

        .pfWaveX92-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 40px;
        }

        .pfWaveX92-newsletter {
            gap: 30px;
        }
    }

    /* ===============================
       MOBILE RESPONSIVE
    =============================== */

    @media (max-width: 767px) {
        .pfWaveX92-container {
            padding: 0 22px;
        }

        .pfWaveX92-newsletter {
            grid-template-columns: 1fr;
            padding: 45px 0 35px;
            gap: 25px;
        }

        .pfWaveX92-newsTitle {
            font-size: 35px;
        }

        .pfWaveX92-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 35px 20px;
            padding: 40px 0;
        }

        .pfWaveX92-brandCol {
            grid-column: 1 / -1;
        }

        .pfWaveX92-contactCol {
            grid-column: 1 / -1;
        }

        .pfWaveX92-brandName {
            font-size: 28px;
        }

        .pfWaveX92-colTitle {
            font-size: 11px;
            letter-spacing: 1px;
            margin-bottom: 20px;
        }

        .pfWaveX92-subscribe {
            padding: 12px 15px;
            font-size: 10px;
            letter-spacing: 0.5px;
        }

        .pfWaveX92-bottom {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .pfWaveX92-legal {
            justify-content: center;
            gap: 15px;
        }

        .pfWaveX92-watermarkText {
            font-size: 13vw;
        }

        .pfWaveX92-watermark {
            padding-bottom: 20px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .pfWaveX92-footer * {
            transition: none !important;
        }
    }
</style>


<!-- =========================================================
     FOOTER HTML
========================================================== -->

<footer class="pfWaveX92-footer" id="pfWaveX92Footer">

    <!-- Interactive Three.js Background -->

    <canvas
        class="pfWaveX92-canvas"
        id="pfWaveX92Canvas"
        aria-hidden="true">
    </canvas>

    <div class="pfWaveX92-overlay"></div>

    <div class="pfWaveX92-container">

        <!-- NEWSLETTER -->

        <div class="pfWaveX92-newsletter">

            <div>

                <span class="pfWaveX92-eyebrow">
                    The Inner Circle
                </span>

                <h2 class="pfWaveX92-newsTitle">
                    A scent worth <em>remembering.</em>
                </h2>

                <p class="pfWaveX92-newsDesc">
                    Discover exclusive fragrances, private
                    collections and stories from our world
                    of perfumery.
                </p>

            </div>

            <div>

                <form
                    class="pfWaveX92-form"
                    id="pfWaveX92Newsletter">

                    <input
                        class="pfWaveX92-input"
                        type="email"
                        name="email"
                        placeholder="Your email address"
                        aria-label="Your email address"
                        required>

                    <button
                        class="pfWaveX92-subscribe"
                        type="submit">

                        Subscribe
                        <span aria-hidden="true">&#8599;</span>

                    </button>

                </form>

                <p
                    class="pfWaveX92-formNote"
                    id="pfWaveX92FormNote"
                    aria-live="polite">

                    Private invitations. Exclusive releases.
                    No unnecessary emails.

                </p>

            </div>

        </div>


        <!-- FOOTER MAIN GRID -->

        <div class="pfWaveX92-grid">

            <!-- COLUMN 01 : BRAND -->

            <div class="pfWaveX92-brandCol">

                <a href="/" class="pfWaveX92-brand">

                    <span class="pfWaveX92-brandName">
                        BASALTE
                    </span>

                    <span class="pfWaveX92-brandTag">
                        MAISON DE PARFUM
                    </span>

                </a>

                <p class="pfWaveX92-about">
                    Fragrances crafted beyond the ordinary.
                    An expression of individuality, emotion
                    and timeless elegance.
                </p>

                <div class="pfWaveX92-socials">

                    <!-- Instagram -->

                    <a
                        href="https://www.instagram.com/"
                        class="pfWaveX92-social"
                        aria-label="Instagram"
                        target="_blank"
                        rel="noopener noreferrer">

                        <svg viewBox="0 0 24 24">
                            <path d="M7 2h10a5 5 0 015 5v10a5 5 0 01-5 5H7a5 5 0 01-5-5V7a5 5 0 015-5zm0 2a3 3 0 00-3 3v10a3 3 0 003 3h10a3 3 0 003-3V7a3 3 0 00-3-3H7zm5 3a5 5 0 110 10 5 5 0 010-10zm0 2a3 3 0 100 6 3 3 0 000-6zm5.5-3a1 1 0 110 2 1 1 0 010-2z"/>
                        </svg>

                    </a>

                    <!-- Facebook -->

                    <a
                        href="https://www.facebook.com/"
                        class="pfWaveX92-social"
                        aria-label="Facebook"
                        target="_blank"
                        rel="noopener noreferrer">

                        <svg viewBox="0 0 24 24">
                            <path d="M14 21v-8h3l.5-4H14V7c0-1 .3-2 2-2h2V2.2C17.5 2 16.3 2 15 2c-3 0-5 1.8-5 5v2H7v4h3v8z"/>
                        </svg>

                    </a>

                    <!-- Pinterest -->

                    <a
                        href="https://www.pinterest.com/"
                        class="pfWaveX92-social"
                        aria-label="Pinterest"
                        target="_blank"
                        rel="noopener noreferrer">

                        <svg viewBox="0 0 24 24">
                            <path d="M12 2a10 10 0 00-3.6 19.3c-.1-.8-.1-1.9.2-2.8l1.3-5.5s-.3-.7-.3-1.6c0-1.5.9-2.6 2-2.6.9 0 1.3.7 1.3 1.5 0 .9-.6 2.3-.9 3.6-.3 1.1.5 2 1.6 2 1.9 0 3.3-2 3.3-4.9 0-2.6-1.8-4.4-4.5-4.4-3.1 0-4.9 2.3-4.9 4.7 0 .9.4 1.9.8 2.4.1.1.1.3.1.5l-.3 1c-.1.2-.2.3-.4.2-1.4-.7-2.2-2.7-2.2-4.3 0-3.5 2.5-6.7 7.2-6.7 3.8 0 6.7 2.7 6.7 6.3 0 3.8-2.4 6.8-5.7 6.8-1.1 0-2.2-.6-2.6-1.3l-.7 2.5c-.2.9-.8 1.9-1.2 2.6.9.3 1.8.4 2.8.4A10 10 0 0012 2z"/>
                        </svg>

                    </a>

                </div>

            </div>


            <!-- COLUMN 02 : QUICK LINKS -->

            <div>

                <h3 class="pfWaveX92-colTitle">
                    Explore
                </h3>

                <ul class="pfWaveX92-links">

                    <li>
                        <a href="/" class="pfWaveX92-link">
                            Home
                        </a>
                    </li>

                    <li>
                        <a href="/about" class="pfWaveX92-link">
                            Our Story
                        </a>
                    </li>

                    <li>
                        <a href="/shop" class="pfWaveX92-link">
                            Shop All
                        </a>
                    </li>

                    <li>
                        <a href="/collection" class="pfWaveX92-link">
                            Collections
                        </a>
                    </li>

                    <li>
                        <a href="/contact" class="pfWaveX92-link">
                            Contact Us
                        </a>
                    </li>

                </ul>

            </div>


            <!-- COLUMN 03 : COLLECTION -->

            <div>

                <h3 class="pfWaveX92-colTitle">
                    Collections
                </h3>

                <ul class="pfWaveX92-links">

                    <li>
                        <a href="/shop/ambre-nuit" class="pfWaveX92-link">
                            Ambre Nuit
                        </a>
                    </li>

                    <li>
                        <a href="/shop/rose-lune" class="pfWaveX92-link">
                            Rose Lune
                        </a>
                    </li>

                    <li>
                        <a href="/shop/galet" class="pfWaveX92-link">
                            Galet
                        </a>
                    </li>

                    <li>
                        <a href="/shop/saphir-nocturne" class="pfWaveX92-link">
                            Saphir Nocturne
                        </a>
                    </li>

                    <li>
                        <a href="/shop/le-souverain" class="pfWaveX92-link">
                            Le Souverain
                        </a>
                    </li>

                </ul>

            </div>


            <!-- COLUMN 04 : CONTACT -->

            <div class="pfWaveX92-contactCol">

                <h3 class="pfWaveX92-colTitle">
                    Get In Touch
                </h3>

                <div class="pfWaveX92-contactItem">

                    <span class="pfWaveX92-contactLabel">
                        Email
                    </span>

                    <span class="pfWaveX92-contactText">
                        Your business email
                    </span>

                </div>

                <div class="pfWaveX92-contactItem">

                    <span class="pfWaveX92-contactLabel">
                        Customer Care
                    </span>

                    <span class="pfWaveX92-contactText">
                        Your business phone number
                    </span>

                </div>

                <div class="pfWaveX92-contactItem">

                    <span class="pfWaveX92-contactLabel">
                        Working Hours
                    </span>

                    <span class="pfWaveX92-contactText">
                        Monday – Saturday<br>
                        10:00 AM – 7:00 PM
                    </span>

                </div>

            </div>

        </div>


        <!-- LARGE BRAND WATERMARK -->

        <div
            class="pfWaveX92-watermark"
            aria-hidden="true">

            <span class="pfWaveX92-watermarkText">
                BASALTE
            </span>

        </div>


        <!-- COPYRIGHT -->

        <div class="pfWaveX92-bottom">

            <p class="pfWaveX92-copyright">

                &copy;
                <span id="pfWaveX92Year">2026</span>
                Basalte. All Rights Reserved.

            </p>

            <div class="pfWaveX92-legal">

                <a
                    href="/privacy-policy"
                    class="pfWaveX92-legalLink">
                    Privacy Policy
                </a>

                <a
                    href="/terms-and-conditions"
                    class="pfWaveX92-legalLink">
                    Terms & Conditions
                </a>

                <a
                    href="/shipping-policy"
                    class="pfWaveX92-legalLink">
                    Shipping Policy
                </a>

            </div>

        </div>

    </div>

</footer>


<!-- =========================================================
     FOOTER JAVASCRIPT
     No global custom variables or functions
========================================================== -->

<script type="module">

(function () {

    "use strict";

    const pfWaveX92Footer =
        document.getElementById("pfWaveX92Footer");

    if (!pfWaveX92Footer) return;

    if (pfWaveX92Footer.dataset.initialized === "true") {
        return;
    }

    pfWaveX92Footer.dataset.initialized = "true";

    const pfWaveX92Canvas =
        pfWaveX92Footer.querySelector(".pfWaveX92-canvas");

    /* =========================================
       COPYRIGHT YEAR
    ========================================= */

    const pfWaveX92Year =
        pfWaveX92Footer.querySelector("#pfWaveX92Year");

    if (pfWaveX92Year) {
        pfWaveX92Year.textContent = new Date().getFullYear();
    }

    /* =========================================
       NEWSLETTER DEMO

       Connect your PHP / Laravel backend here.
    ========================================= */

    const pfWaveX92Form =
        pfWaveX92Footer.querySelector("#pfWaveX92Newsletter");

    const pfWaveX92FormNote =
        pfWaveX92Footer.querySelector("#pfWaveX92FormNote");

    if (pfWaveX92Form) {

        pfWaveX92Form.addEventListener("submit", function (event) {

            event.preventDefault();

            if (!pfWaveX92Form.checkValidity()) return;

            pfWaveX92FormNote.textContent =
                "Newsletter service is not connected yet.";

        });

    }

    /* =========================================
       LOAD LIBRARIES AS LOCAL MODULES

       No window.THREE
       No window.SimplexNoise
       No window.App
    ========================================= */

    async function pfWaveX92Initialize() {

        try {

            const [
                THREE,
                pfWaveX92NoiseModule
            ] = await Promise.all([

                import(
                    "https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js"
                ),

                import(
                    "https://cdn.jsdelivr.net/npm/simplex-noise@4.0.1/dist/esm/simplex-noise.js"
                )

            ]);

            pfWaveX92CreateScene(
                THREE,
                pfWaveX92NoiseModule.createNoise4D()
            );

        } catch (error) {

            // Footer remains visible if WebGL
            // or external libraries fail.

            console.warn(
                "pfWaveX92 background unavailable:",
                error
            );

        }

    }

    /* =========================================
       THREE.JS ANIMATION
    ========================================= */

    function pfWaveX92CreateScene(THREE, noise4D) {

        /* -------------------------------------
           ANIMATION CONFIGURATION
        ------------------------------------- */

        const config = {

            fov: 75,

            cameraZ: 60,

            noiseScale: 35,

            waveHeight: 12,

            waveSpeed: 0.0002,

            lightIntensity: 2.2,

            light1Color: 0x0E09DC,

            light2Color: 0x1CD1E1,

            light3Color: 0x586CE0,

            light4Color: 0xA36BEE,

            mouseStrength: 0.8,

            pixelRatio: Math.min(
                window.devicePixelRatio || 1,
                1.5
            )

        };

        const reducedMotion = window.matchMedia(
            "(prefers-reduced-motion: reduce)"
        ).matches;

        let renderer;

        try {

            renderer = new THREE.WebGLRenderer({

                canvas: pfWaveX92Canvas,

                antialias: true,

                alpha: true,

                powerPreference: "low-power"

            });

        } catch (error) {

            return;

        }

        renderer.setPixelRatio(config.pixelRatio);

        renderer.setClearColor(0x000000, 0);

        renderer.outputColorSpace = THREE.SRGBColorSpace;

        renderer.toneMapping = THREE.ACESFilmicToneMapping;

        renderer.toneMappingExposure = 1.15;

        /* -------------------------------------
           SCENE & CAMERA
        ------------------------------------- */

        const scene = new THREE.Scene();

        const camera = new THREE.PerspectiveCamera(

            config.fov,

            1,

            0.1,

            1000

        );

        camera.position.set(0, 0, config.cameraZ);

        /* -------------------------------------
           MOUSE INTERACTION
        ------------------------------------- */

        const mouse = new THREE.Vector2(0, 0);

        const targetMouse = new THREE.Vector2(0, 0);

        pfWaveX92Footer.addEventListener(
            "pointermove",
            function (event) {

                const rect =
                    pfWaveX92Footer.getBoundingClientRect();

                targetMouse.x =
                    ((event.clientX - rect.left) / rect.width)
                    * 2 - 1;

                targetMouse.y =
                    -((event.clientY - rect.top) / rect.height)
                    * 2 + 1;

            },
            { passive: true }
        );

        pfWaveX92Footer.addEventListener(
            "pointerleave",
            function () {

                targetMouse.set(0, 0);

            }
        );

        /* -------------------------------------
           LIGHTING
        ------------------------------------- */

        const ambientLight = new THREE.AmbientLight(

            0x34344e,

            0.35

        );

        scene.add(ambientLight);

        const lights = [

            new THREE.PointLight(
                config.light1Color,
                config.lightIntensity,
                500,
                0
            ),

            new THREE.PointLight(
                config.light2Color,
                config.lightIntensity,
                500,
                0
            ),

            new THREE.PointLight(
                config.light3Color,
                config.lightIntensity,
                500,
                0
            ),

            new THREE.PointLight(
                config.light4Color,
                config.lightIntensity,
                500,
                0
            )

        ];

        lights[0].position.set(0, 10, 30);

        lights[1].position.set(0, 5, -30);

        lights[2].position.set(30, 10, 0);

        lights[3].position.set(-30, 10, 0);

        lights.forEach(function (light) {

            scene.add(light);

        });

        /* -------------------------------------
           CREATE 3D WAVE PLANE
        ------------------------------------- */

        const material = new THREE.MeshLambertMaterial({

            color: 0xffffff,

            side: THREE.DoubleSide

        });

        let plane = null;

        let width = 0;

        let height = 0;

        let animationFrame = null;

        let visible = false;

        let elapsed = 0;

        let previousTime = null;

        function createPlane() {

            if (plane) {

                scene.remove(plane);

                plane.geometry.dispose();

            }

            const mobile = width <= 767;

            const worldHeight =
                2 *
                Math.tan(camera.fov * Math.PI / 360) *
                config.cameraZ;

            const worldWidth =
                worldHeight * camera.aspect;

            const planeWidth = Math.max(
                worldWidth * 2.8,
                180
            );

            const planeHeight = Math.max(
                worldHeight * 3,
                220
            );

            const segmentsX = mobile ? 55 : 110;

            const segmentsY = mobile ? 55 : 90;

            const geometry = new THREE.PlaneGeometry(

                planeWidth,

                planeHeight,

                segmentsX,

                segmentsY

            );

            geometry.attributes.position.setUsage(
                THREE.DynamicDrawUsage
            );

            plane = new THREE.Mesh(

                geometry,

                material

            );

            plane.rotation.x = -Math.PI / 2 - 0.2;

            plane.position.y = mobile ? -28 : -23;

            plane.position.z = -15;

            plane.frustumCulled = false;

            scene.add(plane);

        }

        /* -------------------------------------
           ANIMATE WAVE GEOMETRY
        ------------------------------------- */

        function animatePlane(time) {

            if (!plane) return;

            const positions =
                plane.geometry.attributes.position;

            const array = positions.array;

            const waveTime = time * config.waveSpeed;

            mouse.lerp(targetMouse, 0.04);

            const mouseEffect =

                (mouse.x + mouse.y) *
                config.mouseStrength;

            for (let i = 0; i < array.length; i += 3) {

                array[i + 2] = noise4D(

                    array[i] / config.noiseScale,

                    array[i + 1] / config.noiseScale,

                    waveTime,

                    mouseEffect

                ) * config.waveHeight;

            }

            positions.needsUpdate = true;

            // Update lighting normals for
            // realistic moving 3D surfaces.

            plane.geometry.computeVertexNormals();

        }

        /* -------------------------------------
           ANIMATE LIGHTS
        ------------------------------------- */

        function animateLights(time) {

            const t = time * 0.001;

            const distance = 50;

            lights[0].position.x =
                Math.sin(t * 0.1) * distance;

            lights[0].position.z =
                Math.cos(t * 0.2) * distance;

            lights[1].position.x =
                Math.cos(t * 0.3) * distance;

            lights[1].position.z =
                Math.sin(t * 0.4) * distance;

            lights[2].position.x =
                Math.sin(t * 0.5) * distance;

            lights[2].position.z =
                Math.sin(t * 0.6) * distance;

            lights[3].position.x =
                Math.sin(t * 0.7) * distance;

            lights[3].position.z =
                Math.cos(t * 0.8) * distance;

        }

        /* -------------------------------------
           RESPONSIVE SECTION SIZE

           Uses footer size instead of
           window.innerWidth / innerHeight.
        ------------------------------------- */

        function updateSize() {

            const newWidth = pfWaveX92Footer.clientWidth;

            const newHeight = pfWaveX92Footer.clientHeight;

            if (!newWidth || !newHeight) return;

            if (
                newWidth === width &&
                newHeight === height
            ) return;

            width = newWidth;

            height = newHeight;

            camera.aspect = width / height;

            camera.updateProjectionMatrix();

            renderer.setSize(width, height, false);

            createPlane();

            animatePlane(elapsed);

            animateLights(elapsed);

            renderer.render(scene, camera);

        }

        /* -------------------------------------
           ANIMATION LOOP
        ------------------------------------- */

        function animate(now) {

            animationFrame = null;

            if (!visible || document.hidden) {

                previousTime = null;

                return;

            }

            if (previousTime !== null) {

                elapsed += Math.min(
                    now - previousTime,
                    50
                );

            }

            previousTime = now;

            animatePlane(elapsed);

            animateLights(elapsed);

            renderer.render(scene, camera);

            animationFrame =
                requestAnimationFrame(animate);

        }

        function startAnimation() {

            if (reducedMotion) return;

            if (animationFrame !== null) return;

            if (!visible || document.hidden) return;

            previousTime = null;

            animationFrame =
                requestAnimationFrame(animate);

        }

        function stopAnimation() {

            if (animationFrame !== null) {

                cancelAnimationFrame(animationFrame);

                animationFrame = null;

            }

            previousTime = null;

        }

        /* -------------------------------------
           SCROLL VISIBILITY OBSERVER

           Animation runs only when footer
           is visible on screen.
        ------------------------------------- */

        if ("IntersectionObserver" in window) {

            const observer = new IntersectionObserver(

                function (entries) {

                    entries.forEach(function (entry) {

                        visible = entry.isIntersecting;

                        if (visible) {

                            startAnimation();

                        } else {

                            stopAnimation();

                        }

                    });

                },

                {
                    threshold: 0
                }

            );

            observer.observe(pfWaveX92Footer);

        } else {

            visible = true;

            startAnimation();

        }

        /* -------------------------------------
           RESPONSIVE RESIZE OBSERVER
        ------------------------------------- */

        if ("ResizeObserver" in window) {

            const resizeObserver =
                new ResizeObserver(updateSize);

            resizeObserver.observe(pfWaveX92Footer);

        } else {

            window.addEventListener(
                "resize",
                updateSize,
                { passive: true }
            );

        }

        /* -------------------------------------
           PAUSE WHEN BROWSER TAB IS HIDDEN
        ------------------------------------- */

        document.addEventListener(
            "visibilitychange",
            function () {

                if (document.hidden) {

                    stopAnimation();

                } else {

                    startAnimation();

                }

            }
        );

        /* -------------------------------------
           WEBGL CONTEXT LOSS FALLBACK
        ------------------------------------- */

        pfWaveX92Canvas.addEventListener(
            "webglcontextlost",
            function () {

                stopAnimation();

                pfWaveX92Canvas.style.display = "none";

            }
        );

        // Initialize footer background

        updateSize();

    }

    pfWaveX92Initialize();

})();

</script>



</body>
</html>