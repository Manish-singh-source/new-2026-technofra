<?php
$pageTitle = 'Mobile App Development Company in Mumbai | Technofra';
$metaDescription = 'Technofra is a mobile app development company in Mumbai offering Android, cross-platform and e-commerce apps, UI/UX design, backend development and app maintenance.';
$bodyClass = 'hero-video-page';
$disableSwiper = true;
$disableLightGallery = true;
$disableStyle2 = true;

$appServices = [
    ['icon' => 'fas fa-pencil-ruler', 'title' => 'Mobile App UI UX Design Services', 'text' => 'Wireframes, prototypes and clean screens that users find easy to move through. We base every design on research into how your audience actually uses apps.'],
    ['icon' => 'fas fa-server', 'title' => 'Mobile App Backend Development', 'text' => 'Secure APIs, databases, admin panels, payment gateways and third-party integrations. We build backends that stay fast as your user numbers grow.'],
    ['icon' => 'fas fa-shopping-cart', 'title' => 'E-commerce App Development', 'text' => 'Product catalogs, carts, payment options, order tracking and push notifications.'],
    ['icon' => 'fas fa-vial', 'title' => 'App Testing and QA', 'text' => 'Checks for usability, security and performance on real devices.'],
    ['icon' => 'fas fa-rocket', 'title' => 'Play Store and App Store Deployment', 'text' => 'Account setup, store listings, submission and approval.'],
    ['icon' => 'fas fa-tools', 'title' => 'Mobile App Maintenance Services', 'text' => 'Bug fixes, OS updates, performance monitoring and new features after launch.'],
];

$maintenanceItems = [
    ['icon' => 'fas fa-sync-alt', 'text' => 'Android and iOS version updates'],
    ['icon' => 'fas fa-heartbeat', 'text' => 'Crash monitoring'],
    ['icon' => 'fas fa-shield-alt', 'text' => 'Security patches'],
    ['icon' => 'fas fa-database', 'text' => 'Server upkeep'],
    ['icon' => 'fas fa-chart-line', 'text' => 'Steady feature improvements'],
];

$appFaqs = [
    ['Why choose Technofra as your mobile app development company in Mumbai?', 'One Mumbai team handles strategy, mobile app UI UX design services, development, mobile app backend development, testing and launch. That gives you one point of contact and clear timelines.'],
    ['Do you build cross-platform apps?', 'Yes. As a cross-platform app development company, we use Flutter to build a single app that runs on both Android and iOS.'],
    ['Do you offer mobile app maintenance services after launch?', 'Yes. We offer monthly and yearly maintenance plans that cover updates, bug fixes, monitoring and technical support.'],
];

include __DIR__ . '/header.php';
?>

<style>
    .app-dev h1,
    .app-dev h2,
    .app-dev h3 {
        letter-spacing: 0;
    }

    .app-dev img {
        max-width: 100%;
        height: auto;
    }

    /* ---------- Shared ---------- */
    .app-dev__title {
        margin: 0 0 20px;
        color: #102a63;
        font-size: clamp(2rem, 3.6vw, 3.2rem);
        line-height: 1.1;
        font-weight: 800;
        letter-spacing: -0.04em;
    }

    .app-dev__text {
        margin: 0;
        color: #5a6784;
        font-size: 1.08rem;
        line-height: 1.85;
    }

    .app-dev__btn {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        padding: 17px 30px;
        border-radius: 14px;
        background: linear-gradient(135deg, #2d67f6 0%, #0b49cb 100%);
        color: #fff;
        font-size: 1rem;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 18px 40px rgba(25, 89, 209, 0.25);
        transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease, color 0.25s ease;
    }

    .app-dev__btn:hover {
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 22px 42px rgba(25, 89, 209, 0.32);
    }

    .app-dev__btn--ghost {
        background: rgba(255, 255, 255, 0.85);
        color: #1959d1;
        border: 1px solid rgba(45, 103, 246, 0.3);
        box-shadow: 0 12px 28px rgba(25, 89, 209, 0.1);
    }

    .app-dev__btn--ghost:hover {
        background: #fff;
        color: #0b49cb;
    }

    @keyframes appDevFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-14px); }
    }

    @keyframes appDevSpin {
        to { transform: rotate(360deg); }
    }

    /* ---------- Hero ---------- */
    /* one spacing value for the whole page: each section carries half the gap
       above and below, so every pair of sections is the same distance apart */
    .app-dev {
        --section-gap: 120px;
    }

    .app-dev-hero {
        position: relative;
        overflow: hidden;
        padding: 165px 0 calc(var(--section-gap) / 2);
        background:
            radial-gradient(circle at 12% 14%, rgba(46, 113, 255, 0.12) 0, rgba(46, 113, 255, 0) 18%),
            radial-gradient(circle at 88% 16%, rgba(41, 121, 255, 0.28) 0, rgba(41, 121, 255, 0) 34%),
            linear-gradient(110deg, #ffffff 0%, #f7faff 38%, #dbe9ff 62%, #0f52cf 100%);
    }

    .app-dev-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        pointer-events: none;
        background: radial-gradient(circle at 55% 50%, rgba(255, 255, 255, 0.88) 0, rgba(255, 255, 255, 0.1) 36%, rgba(255, 255, 255, 0) 58%);
    }

    .app-dev-hero::after {
        content: "";
        position: absolute;
        left: 18px;
        top: 78px;
        width: 56px;
        height: 56px;
        opacity: 0.18;
        pointer-events: none;
        background-image: radial-gradient(#1959d1 1.5px, transparent 1.5px);
        background-size: 10px 10px;
    }

    .app-dev-hero .row {
        position: relative;
        z-index: 1;
        align-items: center;
    }

    .app-dev-hero__title {
        margin: 0 0 24px;
        color: #0a1f4e;
        font-size: clamp(2.2rem, 3.8vw, 3.4rem);
        line-height: 1.1;
        font-weight: 800;
        letter-spacing: -0.05em;
    }

    .app-dev-hero__text {
        margin: 0 0 34px;
        color: #4a5f89;
        font-size: 1.12rem;
        line-height: 1.8;
        max-width: 540px;
    }

    .app-dev-hero__actions {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
    }

    .app-dev-hero__visual {
        position: relative;
        text-align: center;
    }

    .app-dev-hero__orbit {
        position: absolute;
        left: 50%;
        top: 50%;
        width: 78%;
        aspect-ratio: 1;
        margin: -39% 0 0 -39%;
        border: 1px dashed rgba(255, 255, 255, 0.55);
        border-radius: 50%;
        animation: appDevSpin 40s linear infinite;
        pointer-events: none;
    }

    .app-dev-hero__orbit::before,
    .app-dev-hero__orbit::after {
        content: "";
        position: absolute;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: #fff;
        box-shadow: 0 0 18px rgba(255, 255, 255, 0.9);
    }

    .app-dev-hero__orbit::before { top: 8%; left: 14%; }
    .app-dev-hero__orbit::after { bottom: 10%; right: 12%; width: 10px; height: 10px; }

    .app-dev-hero__image {
        position: relative;
        width: min(100%, 640px);
        filter: drop-shadow(0 30px 50px rgba(8, 36, 110, 0.28));
        animation: appDevFloat 6s ease-in-out infinite;
    }

    .app-dev-hero__chip {
        position: absolute;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 62px;
        height: 62px;
        border-radius: 18px;
        background: rgba(255, 255, 255, 0.92);
        box-shadow: 0 16px 34px rgba(13, 42, 110, 0.18);
        font-size: 1.7rem;
        animation: appDevFloat 5s ease-in-out infinite;
    }

    .app-dev-hero__chip--android { left: 2%; top: 14%; color: #3ddc84; }
    .app-dev-hero__chip--apple { right: 3%; bottom: 12%; color: #0a1f4e; animation-delay: -2.5s; }

    /* ---------- Android ---------- */
    .app-dev-android {
        position: relative;
        padding: calc(var(--section-gap) / 2) 0;
        background:
            radial-gradient(circle at 12% 0%, rgba(45, 103, 246, 0.08), transparent 28%),
            radial-gradient(circle at 88% 18%, rgba(12, 73, 203, 0.1), transparent 24%),
            linear-gradient(180deg, #ffffff 0%, #f7faff 100%);
    }

    .app-dev-android__visual {
        position: relative;
        padding: 30px;
        border-radius: 34px;
        background: linear-gradient(160deg, #f3f7ff 0%, #e6efff 100%);
        box-shadow: 0 24px 54px rgba(13, 42, 110, 0.12);
        text-align: center;
    }

    .app-dev-android__visual::before {
        content: "";
        position: absolute;
        right: -18px;
        bottom: -18px;
        width: 110px;
        height: 110px;
        z-index: -1;
        opacity: 0.5;
        background-image: radial-gradient(rgba(45, 103, 246, 0.4) 1.4px, transparent 1.4px);
        background-size: 10px 10px;
    }

    .app-dev-android__content {
        padding-left: 30px;
    }

    .app-dev-android__content .app-dev__title {
        position: relative;
        padding-left: 22px;
    }

    .app-dev-android__content .app-dev__title::before {
        content: "";
        position: absolute;
        left: 0;
        top: 8px;
        bottom: 8px;
        width: 5px;
        border-radius: 999px;
        background: linear-gradient(180deg, #2d67f6, #0b49cb);
    }

    /* ---------- Android: exploded phone (flat isometric stack: layers always paint in order) ---------- */
    /* --p (0 = closed, 1 = fully open) is driven by scroll position from JS; defaults to open */
    .app-dev-explode {
        --p: 1;
        --gap-min: 5px;
        --gap-max: 72px;
        --hover: 0px;
        --gap: calc(var(--gap-min) + (var(--gap-max) - var(--gap-min)) * var(--p) + var(--hover));
        --scale: 1;
        position: relative;
        height: 540px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .app-dev-explode:hover { --hover: calc(10px * var(--p)); }

    .app-dev-explode__float {
        animation: appDevFloat 7s ease-in-out infinite;
    }

    .app-dev-explode__phone {
        position: relative;
        width: 190px;
        height: 380px;
        transform: scale(var(--scale));
    }

    /* every layer shares the phone's centre, is laid flat in isometric view,
       then lifted straight up the screen by its index */
    .app-dev-explode__layer,
    .app-dev-explode__shadow {
        position: absolute;
        inset: 0;
        border-radius: 30px;
        transform: translateY(calc((1.5 - var(--i)) * var(--gap))) rotateX(60deg) rotateZ(-45deg);
        /* short ease only smooths the scroll steps, so the stack follows the scrollbar */
        transition: transform 0.18s ease-out;
    }

    /* soft floor shadow under the stack */
    .app-dev-explode__shadow {
        --i: -0.9;
        background: rgba(13, 42, 110, 0.35);
        filter: blur(20px);
    }

    /* layer artwork: each image is a flat 1:2 panel; the code above tilts and lifts it */
    .app-dev-explode__layer {
        background: center / 100% 100% no-repeat;
    }

    .app-dev-explode__back {
        background-image: url("assets/images/app-development/explode/back-case.webp?v=2");
        border-radius: 28px;
        box-shadow: -8px 8px 0 #070f2c;
    }

    .app-dev-explode__code {
        background-image: url("assets/images/app-development/explode/code.webp?v=2");
        box-shadow: inset 0 0 0 1.5px rgba(127, 82, 255, 0.4), -6px 6px 0 #0b0b10;
    }

    .app-dev-explode__api {
        background-image: url("assets/images/app-development/explode/api-backend.webp?v=2");
        box-shadow: inset 0 0 0 1.5px rgba(0, 240, 255, 0.4), -6px 6px 0 #020818;
    }

    .app-dev-explode__screen {
        background-color: #ffffff;
        background-image: url("assets/images/app-development/explode/app-screen.webp?v=2");
        box-shadow: inset 0 0 0 6px #0f1f4d, -6px 6px 0 #0a1638;
    }

    @media (max-width: 1199px) {
        .app-dev-explode { --scale: 0.86; --gap-max: 70px; height: 470px; }
    }

    @media (max-width: 767px) {
        .app-dev-explode { --scale: 0.74; --gap-max: 66px; height: 400px; }
    }

    @media (max-width: 420px) {
        .app-dev-explode { --scale: 0.62; --gap-max: 62px; height: 340px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .app-dev-explode__float { animation: none; }
        .app-dev-explode__layer,
        .app-dev-explode__shadow { transition: none; }
    }

    /* ---------- Cross-platform ---------- */
    .app-dev-cross {
        padding: calc(var(--section-gap) / 2) 0;
        background: #f7faff;
    }

    .app-dev-cross__panel {
        position: relative;
        overflow: hidden;
        padding: 70px 64px;
        border-radius: 38px;
        background:
            radial-gradient(circle at 100% 0%, rgba(36, 77, 255, 0.44), rgba(36, 77, 255, 0) 30%),
            radial-gradient(circle at 0% 100%, rgba(18, 54, 182, 0.38), rgba(18, 54, 182, 0) 30%),
            linear-gradient(180deg, #081236 0%, #061130 58%, #09143a 100%);
        box-shadow: 0 30px 70px rgba(6, 18, 58, 0.22);
    }

    .app-dev-cross__panel .row {
        position: relative;
        z-index: 1;
        align-items: center;
    }

    .app-dev-cross .app-dev__title {
        color: #fff;
    }

    .app-dev-cross .app-dev__text {
        color: rgba(233, 241, 255, 0.84);
    }

    .app-dev-cross__phones {
        position: relative;
    }

    .app-dev-cross__image {
        position: relative;
        z-index: 1;
        width: 100%;
        height: auto;
        border-radius: 24px;
        border: 1px solid rgba(110, 162, 255, 0.3);
        box-shadow: 0 0 0 8px rgba(41, 116, 255, 0.08), 0 26px 60px rgba(0, 8, 20, 0.45);
    }

    /* ---------- Services grid ---------- */
    .app-dev-services {
        position: relative;
        padding: calc(var(--section-gap) / 2) 0;
        background: linear-gradient(180deg, #f7faff 0%, #ffffff 100%);
    }

    .app-dev-services__head {
        text-align: center;
        margin-bottom: 44px;
    }

    .app-dev-services__grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
    }

    .app-dev-services__card {
        position: relative;
        overflow: hidden;
        padding: 34px 30px;
        border: 1px solid rgba(16, 72, 192, 0.08);
        border-radius: 26px;
        background: #fff;
        box-shadow: 0 14px 32px rgba(9, 45, 122, 0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .app-dev-services__card::before {
        content: "";
        position: absolute;
        inset: 0;
        background:
            radial-gradient(circle at 100% 0%, rgba(8, 207, 255, 0.22), rgba(8, 207, 255, 0) 45%),
            linear-gradient(160deg, #1e5fa4 0%, #003366 100%);
        border-top: 4px solid #08cfff;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .app-dev-services__card > * {
        position: relative;
    }

    .app-dev-services__card:hover {
        transform: translateY(-6px);
        border-color: rgba(8, 207, 255, 0.45);
        box-shadow: 0 24px 48px rgba(0, 51, 102, 0.28);
    }

    .app-dev-services__card:hover::before {
        opacity: 1;
    }

    .app-dev-services__icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 64px;
        height: 64px;
        margin-bottom: 22px;
        border-radius: 18px;
        background: linear-gradient(180deg, #f4f8ff 0%, #e5eeff 100%);
        color: #2d67f6;
        font-size: 1.6rem;
        transition: background 0.3s ease, color 0.3s ease;
    }

    .app-dev-services__card h3 {
        margin: 0 0 12px;
        color: #16326e;
        font-size: 1.22rem;
        line-height: 1.35;
        font-weight: 700;
        transition: color 0.3s ease;
    }

    .app-dev-services__card p {
        margin: 0;
        color: #64728d;
        font-size: 0.99rem;
        line-height: 1.75;
        transition: color 0.3s ease;
    }

    .app-dev-services__card:hover .app-dev-services__icon {
        background: #08cfff;
        color: #041116;
    }

    .app-dev-services__card:hover h3 { color: #fff; }
    .app-dev-services__card:hover p { color: rgba(233, 241, 255, 0.88); }

    /* ---------- E-commerce ---------- */
    .app-dev-ecom {
        position: relative;
        padding: calc(var(--section-gap) / 2) 0;
        background:
            radial-gradient(circle at 50% 0%, rgba(45, 103, 246, 0.08), transparent 30%),
            linear-gradient(180deg, #ffffff 0%, #f7faff 100%);
    }

    .app-dev-ecom__row {
        align-items: center;
    }

    .app-dev-ecom__visual {
        position: relative;
    }

    /* Large screens: image card matches the text card's height, edges aligned.
       The crop keeps the phone, payment card and delivery card in view. */
    @media (min-width: 1200px) {
        .app-dev-ecom__row {
            align-items: stretch;
        }

        .app-dev-ecom__visual {
            height: 100%;
        }

        .app-dev-ecom__visual .app-dev-ecom__image {
            height: 100%;
            object-fit: cover;
            object-position: 70% center;
        }

        .app-dev-ecom__content {
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
    }

    /* Below 1200px the image and text stack */
    @media (max-width: 1199px) {
        .app-dev-ecom__content {
            margin-top: 50px;
        }
    }

    .app-dev-ecom__visual::before {
        content: "";
        position: absolute;
        right: -18px;
        bottom: -18px;
        width: 120px;
        height: 120px;
        opacity: 0.55;
        pointer-events: none;
        background-image: radial-gradient(rgba(45, 103, 246, 0.4) 1.4px, transparent 1.4px);
        background-size: 10px 10px;
    }

    .app-dev-ecom__image {
        position: relative;
        z-index: 1;
        display: block;
        width: 100%;
        height: auto;
        border-radius: 28px;
        box-shadow: 0 24px 54px rgba(13, 42, 110, 0.2);
    }

    .app-dev-ecom__content {
        padding: 44px;
        border-radius: 30px;
        background: #fff;
        border: 1px solid rgba(16, 72, 192, 0.08);
        box-shadow: 0 24px 54px rgba(13, 42, 110, 0.1);
    }

    /* ---------- Maintenance ---------- */
    .app-dev-maint {
        padding: calc(var(--section-gap) / 2) 0;
        background: #f7faff;
    }

    .app-dev-maint__panel {
        position: relative;
        overflow: hidden;
        padding: 64px;
        border-radius: 38px;
        background:
            radial-gradient(circle at 100% 0%, rgba(36, 77, 255, 0.44), rgba(36, 77, 255, 0) 30%),
            radial-gradient(circle at 0% 100%, rgba(18, 54, 182, 0.38), rgba(18, 54, 182, 0) 30%),
            linear-gradient(180deg, #081236 0%, #061130 58%, #09143a 100%);
        box-shadow: 0 30px 70px rgba(6, 18, 58, 0.22);
    }

    .app-dev-maint__head {
        margin: 0 auto 44px;
        text-align: center;
    }

    .app-dev-maint .app-dev__title { color: #fff; }

    /* Heading and intro line each stay on one line (tablet and up) */
    @media (min-width: 768px) {
        .app-dev-maint__head .app-dev__title {
            white-space: nowrap;
            font-size: clamp(1.9rem, 3.4vw, 3.2rem);
        }
    }

    @media (min-width: 992px) {
        .app-dev-maint__head .app-dev__text {
            white-space: nowrap;
        }
    }

    .app-dev-maint .app-dev__text { color: rgba(233, 241, 255, 0.84); }

    .app-dev-maint__list {
        --maint-gap: 18px;
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: var(--maint-gap);
        margin: 0 0 40px;
        padding: 0;
        list-style: none;
    }

    .app-dev-maint__item {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 30px 18px 28px;
        border: 1px solid rgba(110, 162, 255, 0.22);
        border-radius: 22px;
        background: linear-gradient(180deg, rgba(21, 55, 170, 0.28), rgba(8, 24, 92, 0.22));
        text-align: center;
        transition: transform 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease, opacity 0.6s ease;
    }

    /* hover background: same navy/cyan as the service cards */
    .app-dev-maint__item::after {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: inherit;
        border-top: 4px solid #08cfff;
        background:
            radial-gradient(circle at 100% 0%, rgba(8, 207, 255, 0.22), rgba(8, 207, 255, 0) 45%),
            linear-gradient(160deg, #1e5fa4 0%, #003366 100%);
        opacity: 0;
        transition: opacity 0.35s ease;
    }

    .app-dev-maint__item:hover {
        transform: translateY(-6px);
        border-color: rgba(8, 207, 255, 0.45);
        box-shadow: 0 24px 48px rgba(0, 8, 30, 0.45);
    }

    .app-dev-maint__item:hover::after {
        opacity: 1;
    }

    /* connecting track through the icons (one row of five only) */
    .app-dev-maint__item::before {
        content: "";
        position: absolute;
        z-index: 1;
        top: 62px;
        left: calc(var(--maint-gap) / -2 - 1px);
        right: calc(var(--maint-gap) / -2 - 1px);
        height: 2px;
        background: linear-gradient(90deg, rgba(8, 207, 255, 0.15), rgba(8, 207, 255, 0.75), rgba(8, 207, 255, 0.15));
        background-size: 200% 100%;
        animation: appDevTrack 3s linear infinite;
        pointer-events: none;
    }

    /* keep the track straight on the single row: no lift on hover there */
    @media (min-width: 1200px) {
        .app-dev-maint__item:hover {
            transform: none;
        }
    }

    .app-dev-maint__item:first-child::before { left: 50%; }
    .app-dev-maint__item:last-child::before { right: 50%; }

    @keyframes appDevTrack {
        to { background-position: -200% 0; }
    }

    .app-dev-maint__icon {
        position: relative;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 64px;
        width: 64px;
        height: 64px;
        margin-bottom: 20px;
        border-radius: 50%;
        border: 1px solid rgba(110, 162, 255, 0.4);
        background: #0b1f5c;
        box-shadow: 0 0 0 6px rgba(8, 207, 255, 0.06), inset 0 0 18px rgba(95, 180, 255, 0.18);
        color: #93d8ff;
        font-size: 1.45rem;
        transition: background 0.35s ease, color 0.35s ease, box-shadow 0.35s ease;
    }

    .app-dev-maint__item:hover .app-dev-maint__icon {
        background: #08cfff;
        color: #041116;
        border-color: #08cfff;
        box-shadow: 0 0 0 6px rgba(8, 207, 255, 0.18), 0 0 26px rgba(8, 207, 255, 0.45);
    }

    .app-dev-maint__label {
        position: relative;
        z-index: 2;
        display: block;
        color: #fff;
        font-size: 1.02rem;
        font-weight: 700;
        line-height: 1.45;
    }

    /* scroll-in: added by JS, so cards stay visible without it */
    .app-dev-maint__list.is-pending .app-dev-maint__item {
        opacity: 0;
        transform: translateY(26px);
    }

    .app-dev-maint__list.is-revealing .app-dev-maint__item {
        transition-delay: calc(var(--n, 0) * 90ms);
    }

    .app-dev-maint__note {
        margin: 0 auto;
        max-width: 640px;
        text-align: center;
        color: #fff;
        font-size: 1.12rem;
        font-weight: 600;
        line-height: 1.7;
    }

    /* ---------- FAQ ---------- */
    .app-dev-faq {
        position: relative;
        padding: calc(var(--section-gap) / 2) 0 var(--section-gap);
        background: linear-gradient(180deg, #f7faff 0%, #ffffff 100%);
    }

    .app-dev-faq__head {
        text-align: center;
        margin-bottom: 40px;
    }

    .app-dev-faq__list {
        max-width: 900px;
        margin: 0 auto;
        display: grid;
        gap: 16px;
    }

    .app-dev-faq__item {
        border: 1px solid rgba(16, 72, 192, 0.1);
        border-radius: 22px;
        background: #fff;
        box-shadow: 0 12px 28px rgba(9, 45, 122, 0.07);
        transition: box-shadow 0.3s ease, border-color 0.3s ease;
    }

    .app-dev-faq__item[open] {
        border-color: rgba(45, 103, 246, 0.35);
        box-shadow: 0 20px 40px rgba(9, 45, 122, 0.12);
    }

    .app-dev-faq__item summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 24px 28px;
        cursor: pointer;
        list-style: none;
    }

    .app-dev-faq__item summary::-webkit-details-marker {
        display: none;
    }

    .app-dev-faq__item h3 {
        margin: 0;
        color: #16326e;
        font-size: 1.15rem;
        line-height: 1.45;
        font-weight: 700;
    }

    .app-dev-faq__toggle {
        flex: 0 0 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(180deg, #f4f8ff 0%, #e5eeff 100%);
        color: #2d67f6;
        transition: transform 0.3s ease, background 0.3s ease, color 0.3s ease;
    }

    .app-dev-faq__item[open] .app-dev-faq__toggle {
        transform: rotate(45deg);
        background: linear-gradient(135deg, #2d67f6 0%, #0b49cb 100%);
        color: #fff;
    }

    .app-dev-faq__item p {
        margin: 0;
        padding: 0 28px 26px;
        color: #5a6784;
        font-size: 1.02rem;
        line-height: 1.8;
    }

    /* ---------- Responsive ---------- */
    @media (max-width: 1199px) {
        .app-dev-maint__list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }

        .app-dev-maint__item {
            flex: 0 0 calc((100% - 2 * var(--maint-gap)) / 3);
        }

        .app-dev-maint__item::before {
            display: none;
        }
    }

    @media (max-width: 991px) {
        .app-dev {
            --section-gap: 100px;
        }

        .app-dev-hero {
            padding: 135px 0 calc(var(--section-gap) / 2);
            text-align: center;
        }

        .app-dev-hero__text {
            max-width: 100%;
        }

        .app-dev-hero__actions {
            justify-content: center;
            margin-bottom: 42px;
        }

        .app-dev-android__content {
            padding-left: 0;
            margin-top: 40px;
        }

        .app-dev-cross__panel,
        .app-dev-maint__panel {
            padding: 46px 28px;
            border-radius: 30px;
        }

        .app-dev-cross__phones {
            margin-top: 36px;
        }

        .app-dev-services__grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .app-dev-ecom__content {
            margin-top: 50px;
            padding: 34px 28px;
        }
    }

    @media (max-width: 767px) {
        .app-dev {
            --section-gap: 80px;
        }

        .app-dev-hero {
            padding: 118px 0 calc(var(--section-gap) / 2);
        }

        .app-dev-hero__title {
            font-size: 2.1rem;
        }

        .app-dev-hero__text,
        .app-dev__text {
            font-size: 1rem;
            line-height: 1.75;
        }

        .app-dev__title {
            font-size: 2.05rem;
        }

        .app-dev__btn {
            padding: 15px 24px;
        }

        .app-dev-hero__chip {
            width: 48px;
            height: 48px;
            font-size: 1.3rem;
            border-radius: 14px;
        }

        .app-dev-android__visual {
            padding: 18px;
            border-radius: 24px;
        }

        .app-dev-cross__panel,
        .app-dev-maint__panel {
            padding: 34px 18px;
            border-radius: 24px;
        }

        .app-dev-cross__image {
            border-radius: 16px;
        }

        .app-dev-services__grid {
            grid-template-columns: 1fr;
        }

        .app-dev-services__card {
            padding: 28px 22px;
        }

        .app-dev-ecom__image {
            border-radius: 20px;
        }

        .app-dev-ecom__content {
            padding: 28px 20px;
            border-radius: 24px;
        }

        .app-dev-maint__list {
            --maint-gap: 12px;
        }

        .app-dev-maint__item {
            flex-basis: calc((100% - var(--maint-gap)) / 2);
            padding: 22px 12px 20px;
        }

        .app-dev-maint__icon {
            flex-basis: 54px;
            width: 54px;
            height: 54px;
            margin-bottom: 14px;
            font-size: 1.2rem;
        }

        .app-dev-maint__label {
            font-size: 0.95rem;
        }

        .app-dev-faq__item summary {
            padding: 20px 18px;
        }

        .app-dev-faq__item h3 {
            font-size: 1.05rem;
        }

        .app-dev-faq__item p {
            padding: 0 18px 22px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .app-dev *,
        .app-dev *::before,
        .app-dev *::after {
            animation: none !important;
            transition: none !important;
        }
    }
</style>

<main class="app-dev">

    <section class="app-dev-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <h1 class="app-dev-hero__title">Mobile App Development Company in Mumbai</h1>
                    <p class="app-dev-hero__text">Technofra builds fast, secure and easy-to-use apps for Android and iOS. Our Android app development services, mobile app UI UX design services and backend work are all done by one team in Mumbai. We take your app from the first idea to launch on Google Play and the App Store.</p>
                    <div class="app-dev-hero__actions">
                        <a href="contact.php" class="app-dev__btn">
                            <span>Start Your Project</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                        <a href="portfolios.php" class="app-dev__btn app-dev__btn--ghost">
                            <span>View Portfolio</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="app-dev-hero__visual">
                        <div class="app-dev-hero__orbit" aria-hidden="true"></div>
                        <span class="app-dev-hero__chip app-dev-hero__chip--android" aria-hidden="true"><i class="fab fa-android"></i></span>
                        <span class="app-dev-hero__chip app-dev-hero__chip--apple" aria-hidden="true"><i class="fab fa-apple"></i></span>
                        <img src="assets/images/new/app/ios-app-screens.webp" alt="Mobile app screens for Android and iOS" class="app-dev-hero__image" width="900" height="675" loading="eager" fetchpriority="high" decoding="async">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="app-dev-android">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="app-dev-android__visual">
                        <div class="app-dev-explode" role="img" aria-label="Exploded view of how an Android app is built: finished app screen, Kotlin code, APIs and backend architecture, and Google Play publishing">
                            <div class="app-dev-explode__float">
                                <div class="app-dev-explode__phone">
                                    <div class="app-dev-explode__shadow"></div>
                                    <div class="app-dev-explode__layer app-dev-explode__back" style="--i:0"></div>
                                    <div class="app-dev-explode__layer app-dev-explode__api" style="--i:1"></div>
                                    <div class="app-dev-explode__layer app-dev-explode__code" style="--i:2"></div>
                                    <div class="app-dev-explode__layer app-dev-explode__screen" style="--i:3"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="app-dev-android__content">
                        <h2 class="app-dev__title">Android App Development Services</h2>
                        <p class="app-dev__text">Our Android app development services help startups and enterprises launch apps that are secure and can grow with their users. We build with Kotlin, connect your app to the APIs it needs, and test it on many devices and screen sizes. Then we publish it on Google Play and keep it updated after launch.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="app-dev-cross">
        <div class="container">
            <div class="app-dev-cross__panel">
                <div class="row">
                    <div class="col-lg-6">
                        <h2 class="app-dev__title">Cross-Platform App Development Company</h2>
                        <p class="app-dev__text">Do you need your app on both Android and iOS without paying for two separate builds? As a cross-platform app development company, we use Flutter to build one codebase that runs well on both. This cuts development time and cost, and your users still get a fast app that looks and feels the same on every phone.</p>
                    </div>
                    <div class="col-lg-6">
                        <div class="app-dev-cross__phones">
                            <img src="assets/images/app-development/cross-platform-app-development.webp" srcset="assets/images/app-development/cross-platform-app-development-mobile.webp 800w, assets/images/app-development/cross-platform-app-development.webp 1586w" sizes="(max-width: 991px) calc(100vw - 72px), 560px" alt="One Flutter codebase running the same app on Android and iOS" class="app-dev-cross__image" width="1586" height="992" loading="lazy" decoding="async">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="app-dev-services">
        <div class="container">
            <div class="app-dev-services__head">
                <h2 class="app-dev__title">Our Mobile App Development Services</h2>
            </div>
            <div class="app-dev-services__grid">
                <?php foreach ($appServices as $service): ?>
                    <article class="app-dev-services__card">
                        <span class="app-dev-services__icon" aria-hidden="true"><i class="<?php echo htmlspecialchars($service['icon'], ENT_QUOTES, 'UTF-8'); ?>"></i></span>
                        <h3><?php echo htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                        <p><?php echo htmlspecialchars($service['text'], ENT_QUOTES, 'UTF-8'); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="app-dev-ecom">
        <div class="container">
            <div class="row app-dev-ecom__row">
                <div class="col-xl-6 order-xl-2">
                    <div class="app-dev-ecom__visual">
                        <img src="assets/images/app-development/ecommerce-app-development.webp" srcset="assets/images/app-development/ecommerce-app-development-mobile.webp 800w, assets/images/app-development/ecommerce-app-development.webp 1586w" sizes="(max-width: 1199px) calc(100vw - 30px), 640px" alt="E-commerce app with product search, UPI and card checkout, and order tracking" class="app-dev-ecom__image" width="1586" height="992" loading="lazy" decoding="async">
                    </div>
                </div>
                <div class="col-xl-6 order-xl-1">
                    <div class="app-dev-ecom__content">
                        <h2 class="app-dev__title">E-commerce App Development Company in Mumbai</h2>
                        <p class="app-dev__text">Technofra is an e-commerce app development company that builds shopping apps designed to turn visitors into buyers. Features include easy product search, quick checkout, UPI and card payments, wishlists and real-time order tracking. Retailers, D2C brands and marketplaces can use them to sell directly on their customers' phones.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="app-dev-maint">
        <div class="container">
            <div class="app-dev-maint__panel">
                <div class="app-dev-maint__head">
                    <h2 class="app-dev__title">Mobile App Maintenance Services</h2>
                    <p class="app-dev__text">Launch is only the start of an app's life. Our mobile app maintenance services cover:</p>
                </div>
                <ul class="app-dev-maint__list">
                    <?php foreach ($maintenanceItems as $n => $item): ?>
                        <li class="app-dev-maint__item" style="--n: <?php echo (int) $n; ?>">
                            <span class="app-dev-maint__icon" aria-hidden="true"><i class="<?php echo htmlspecialchars($item['icon'], ENT_QUOTES, 'UTF-8'); ?>"></i></span>
                            <span class="app-dev-maint__label"><?php echo htmlspecialchars($item['text'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p class="app-dev-maint__note">These keep your app stable, secure and rated well in the stores.</p>
            </div>
        </div>
    </section>

    <section class="app-dev-faq" aria-labelledby="app-dev-faq-heading">
        <div class="container">
            <div class="app-dev-faq__head">
                <h2 class="app-dev__title" id="app-dev-faq-heading">FAQs</h2>
            </div>
            <div class="app-dev-faq__list">
                <?php foreach ($appFaqs as $index => $faq): ?>
                    <details class="app-dev-faq__item"<?php echo $index === 0 ? ' open' : ''; ?>>
                        <summary>
                            <h3><?php echo htmlspecialchars($faq[0], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <span class="app-dev-faq__toggle" aria-hidden="true"><i class="fas fa-plus"></i></span>
                        </summary>
                        <p><?php echo htmlspecialchars($faq[1], ENT_QUOTES, 'UTF-8'); ?></p>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

</main>

<script>
    (function () {
        var phone = document.querySelector('.app-dev-explode');
        if (!phone) return;
        // reduced motion: leave it fully open (--p defaults to 1 in CSS)
        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        // closed as the phone enters the bottom of the screen,
        // fully open once its centre reaches the middle of the screen
        var ticking = false;
        function update() {
            ticking = false;
            var rect = phone.getBoundingClientRect();
            var vh = window.innerHeight || document.documentElement.clientHeight;
            var p = (vh - rect.top) / (vh / 2 + rect.height / 2);
            p = Math.max(0, Math.min(1, p));
            p = p * p * (3 - 2 * p); // smoothstep: eases in and out of the motion
            phone.style.setProperty('--p', p.toFixed(3));
        }
        function onScroll() {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(update);
            }
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        window.addEventListener('resize', onScroll);
        update();
    })();
</script>
<script>
    (function () {
        var list = document.querySelector('.app-dev-maint__list');
        if (!list || !('IntersectionObserver' in window)) return;
        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        if (list.getBoundingClientRect().top < window.innerHeight) return;
        list.classList.add('is-pending');
        var io = new IntersectionObserver(function (entries) {
            if (entries[0].isIntersecting) {
                list.classList.add('is-revealing');
                list.classList.remove('is-pending');
                io.disconnect();
                setTimeout(function () { list.classList.remove('is-revealing'); }, 1200);
            }
        }, { threshold: 0.25 });
        io.observe(list);
    })();
</script>

<script type="application/ld+json">
<?php
echo json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(static function ($faq) {
        return [
            '@type' => 'Question',
            'name' => $faq[0],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq[1]],
        ];
    }, $appFaqs),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
?>
</script>

<?php include __DIR__ . '/footer.php'; ?>
