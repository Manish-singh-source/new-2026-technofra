<?php
$bodyClass = 'hero-video-page webdev-deferred-headings';
$disableSwiper = true;
$disableLightGallery = true;
$disableLegacyFontAwesome = true;
// adding above code for page speed



$pageTitle = 'Web Development Company in Mumbai | Technofra';
$metaDescription = 'Looking for a Web Development Company in Mumbai? Technofra builds fast, mobile-friendly websites and Shopify stores. Talk to our Kandivali team today.';
// Keywords hidden for this page (header.php skips the meta tag when $metaKeywords is not set)
// $metaKeywords = 'Website development company in Mumbai, Website development services in Mumbai, Website design & development company, Custom website development Mumbai, Affordable website development services Mumbai, Website development company in Mumbai for small business, Website development company in Kandivali, Internet Marketing Services, Website Development Company, Website Development Services, Website Design & Development, Website Development Agency, Building website for business';
include __DIR__ . '/header.php';

?>


<style>
    .hero-content10 .title {
        font-weight: 600;
    }

    .tech-stack-v2 {
        position: relative;
        overflow: hidden;
    }

    .tech-stack-v2 .tech-stack-decor {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background-image: radial-gradient(rgba(59, 91, 254, 0.12) 1px, transparent 1px), radial-gradient(rgba(59, 91, 254, 0.08) 1px, transparent 1px);
        background-position: top right, bottom left;
        background-size: 18px 18px, 22px 22px;
        background-repeat: no-repeat;
        opacity: 0.9;
    }

    .tech-stack-v2 .container {
        position: relative;
        z-index: 1;
    }

    .tech-stack-v2 .tech-stack-panel {
        position: relative;
        padding: 96px 0;
    }

    .tech-stack-v2 .tech-stack-kicker {
        display: inline-block;
        color: #39c7f4;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        margin-bottom: 14px;
    }

    .tech-stack-v2 .tech-stack-title {
        color: #1a1a1a;
        line-height: 1.08;
    }

    .tech-stack-v2 .tech-stack-title .highlight {
        color: #39c7f4;
    }

    .tech-stack-v2 .tech-stack-desc {
        max-width: 620px;
        color: #6b7280;
        margin-top: 18px;
        margin-bottom: 0;
    }

    .tech-stack-v2 .tech-stack-stat {
        display: flex;
        align-items: flex-end;
        justify-content: flex-start;
        gap: 16px;
        margin-top: 10px;
    }

    .tech-stack-v2 .tech-stack-counter {
        display: flex;
        align-items: flex-start;
        line-height: 0.9;
        white-space: nowrap;
    }

    .tech-stack-v2 .tech-stack-counter .counter-number {
        color: #12224f;
        font-weight: 800;
        font-size: clamp(4rem, 8vw, 7rem);
        line-height: 0.9;
        letter-spacing: -0.06em;
        -webkit-text-stroke: 0;
        text-shadow: none;
    }

    .tech-stack-v2 .tech-stack-counter .counter-text {
        color: #12224f;
        font-size: clamp(1.6rem, 3vw, 2.3rem);
        font-weight: 800;
        margin-left: 4px;
        margin-top: 12px;
    }

    .tech-stack-v2 .tech-stack-label {
        writing-mode: vertical-rl;
        transform: rotate(180deg);
        color: #6b7280;
        font-size: 0.82rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .tech-stack-v2 .tech-stack-grid {
        margin-top: 40px;
    }

    .tech-stack-v2 .tech-stack-card {
        display: flex;
        align-items: center;
        gap: 14px;
        width: 100%;
        min-height: 60px;
        padding: 7px 10px;
        border: 1px solid rgba(17, 24, 39, 0.08);
        border-radius: 12px;
        background: #ffffff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
        transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        text-decoration: none;
    }

    .tech-stack-v2 .tech-stack-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.08);
        border-color: rgba(59, 91, 254, 0.18);
    }

    .tech-stack-v2 .tech-stack-icon {
        flex: 0 0 48px;
        width: 48px;
        height: 46px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: rgba(59, 91, 254, 0.08);
        color: #39c7f4;
    }

    .tech-stack-v2 .tech-stack-icon i {
        font-size: 27px;
    }

    .tech-stack-v2 .tech-stack-icon.tech-html5 i {
        color: #e34f26 !important;
    }

    .tech-stack-v2 .tech-stack-icon.tech-css3 i {
        color: #264de4 !important;
    }

    .tech-stack-v2 .tech-stack-icon.tech-js i {
        color: #f7df1e !important;
    }

    .tech-stack-v2 .tech-stack-icon.tech-react i {
        color: #61dafb !important;
    }

    .tech-stack-v2 .tech-stack-icon.tech-bootstrap i {
        color: #7952b3 !important;
    }

    .tech-stack-v2 .tech-stack-icon.tech-php i {
        color: #777bb4 !important;
    }

    .tech-stack-v2 .tech-stack-icon.tech-laravel i {
        color: #ff2d20 !important;
    }

    .tech-stack-v2 .tech-stack-icon.tech-node i {
        color: #68a063 !important;
    }

    .tech-stack-v2 .tech-stack-icon.tech-python i {
        color: #3776ab !important;
    }

    .tech-stack-v2 .tech-stack-icon.tech-flutter i {
        color: #02569b !important;
    }

    .tech-stack-v2 .tech-stack-icon.tech-kotlin i {
        color: #7f52ff !important;
    }

    .tech-stack-v2 .tech-stack-icon.tech-swift i {
        color: #ff453a !important;
    }

    .tech-stack-v2 .tech-stack-icon.tech-mysql i {
        color: #00758f !important;
    }

    .tech-stack-v2 .tech-stack-icon.tech-mongo i {
        color: #47a248 !important;
    }

    .tech-stack-v2 .tech-stack-icon.tech-postgres i {
        color: #336791 !important;
    }

    .tech-stack-v2 .tech-stack-icon.tech-firebase i {
        color: #ffca28 !important;
    }

    .tech-stack-v2 .tech-stack-icon.tech-wordpress i {
        color: #21759b !important;
    }

    .tech-stack-v2 .tech-stack-icon.tech-shopify i {
        color: #95bf47 !important;
    }

    .tech-stack-v2 .tech-stack-icon.tech-woocommerce i {
        color: #7f54b3 !important;
    }

    .tech-stack-v2 .tech-stack-icon.tech-github i {
        color: #24292e !important;
    }

    .tech-stack-v2 .tech-stack-icon.tech-figma i {
        color: #a259ff !important;
    }

    .tech-stack-v2 .tech-stack-icon.tech-aws i {
        color: #ff9900 !important;
    }

    .tech-stack-v2 .tech-stack-icon.tech-google i {
        color: #4285f4 !important;
    }

    .tech-stack-v2 .tech-stack-icon.tech-docker i {
        color: #2496ed !important;
    }

    .tech-stack-v2 .tech-stack-icon.tech-cpanel i {
        color: #ff6c2c !important;
    }

    .tech-stack-v2 .tech-stack-card span:last-child {
        color: #111827;
        font-weight: 600;
        line-height: 1.2;
    }

    .tech-stack-v2 .tech-stack-cta {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-top: 28px;
        padding: 14px 22px;
        border-radius: 12px;
        background: #12224f;
        color: #ffffff;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 12px 24px rgba(18, 34, 79, 0.18);
        transition: transform 0.22s ease, box-shadow 0.22s ease, background-color 0.22s ease;
    }

    .tech-stack-v2 .tech-stack-cta:hover {
        background: #0d1a3d;
        transform: translateY(-1px);
        box-shadow: 0 16px 30px rgba(18, 34, 79, 0.24);
    }

    .tech-stack-v2 .tech-stack-cta i {
        font-size: 1rem;
        transform: translateY(-1px);
    }

    @media (max-width: 991.98px) {
        .services-cards-column {
            margin-top: 0;
        }

        .tech-stack-v2 .tech-stack-panel {
            padding: 72px 0;
        }

        .tech-stack-v2 .tech-stack-stat {
            margin-top: 24px;
        }
    }

    @media (max-width: 1201px) {

        .services-heading,
        .portfolio-heading {
            font-size: 45px;
            line-height: 50px;
        }
    }

    @media (max-width: 1025px) {

        .services-heading,
        .portfolio-heading {
            font-size: 50px;
            line-height: 55px;
        }
    }

    @media (max-width: 769px) {

        .services-heading,
        .portfolio-heading {
            font-size: 35px;
            line-height: 40px;
        }
    }

    @media (max-width: 575.98px) {
        .tech-stack-v2::before {
            width: 300px;
            height: 300px;
            top: -140px;
            right: -150px;
        }

        .tech-stack-v2::after {
            width: 220px;
            height: 220px;
            bottom: -110px;
            right: -110px;
        }
    }

    .hero-contact10.hero-experience-card {
        display: flex;
        align-items: center;
        gap: 22px;
        padding: 24px 26px;
        margin-top: 28px;
        border-radius: 18px;
        background: linear-gradient(180deg, #0f141e 0%, #0f141e 100%);
        border: 1px solid rgba(255, 255, 255, 0.06);
        box-shadow: 0 14px 40px rgba(0, 0, 0, 0.28);
        color: #e5e7eb;
    }

    .hero-contact10.hero-experience-card .hero-experience-icon {
        width: 92px;
        height: 92px;
        flex: 0 0 92px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        border: 1px solid rgba(59, 91, 254, 0.55);
        background: rgba(10, 16, 31, 0.9);
        box-shadow: inset 0 0 0 1px rgba(59, 91, 254, 0.12);
    }

    .hero-contact10.hero-experience-card .hero-experience-icon i {
        font-size: 2.4rem;
        color: #39c7f4;
    }

    .hero-contact10.hero-experience-card .hero-experience-content {
        flex: 1 1 auto;
        min-width: 0;
    }

    .hero-contact10.hero-experience-card .hero-experience-title {
        margin: 0 0 12px;
        color: #ffffff;
        font-size: clamp(1.2rem, 2vw, 1.7rem);
        font-weight: 700;
        line-height: 1.15;
    }

    .hero-contact10.hero-experience-card .hero-experience-line {
        width: 100%;
        height: 1px;
        margin-bottom: 12px;
        background: rgba(255, 255, 255, 0.12);
    }

    .hero-contact10.hero-experience-card .hero-experience-list {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px 14px;
        margin: 0;
        padding: 0;
        list-style: none;
        color: #cbd5e1;
        font-size: 1rem;
        line-height: 1.4;
    }

    .hero-contact10.hero-experience-card .hero-experience-list li {
        position: relative;
        white-space: nowrap;
    }

    .hero-contact10.hero-experience-card .hero-experience-list li+li::before {
        content: "•";
        position: absolute;
        left: -13px;
        color: #39c7f4;
    }

    @media (max-width: 1201px) {

        .services-heading,
        .portfolio-heading {
            font-size: 45px;
            line-height: 50px;
        }
    }

    @media (max-width: 1025px) {

        .services-heading,
        .portfolio-heading {
            font-size: 50px;
            line-height: 55px;
        }
    }

    @media (max-width: 769px) {

        .services-heading,
        .portfolio-heading {
            font-size: 35px;
            line-height: 40px;
        }
    }

    @media (max-width: 575.98px) {
        .hero-contact10.hero-experience-card {
            gap: 16px;
            padding: 18px;
        }

        .hero-contact10.hero-experience-card .hero-experience-icon {
            width: 72px;
            height: 72px;
            flex-basis: 72px;
        }

        .hero-contact10.hero-experience-card .hero-experience-icon i {
            font-size: 2rem;
        }

        .hero-contact10.hero-experience-card .hero-experience-list {
            gap: 8px 12px;
            font-size: 0.92rem;
        }
    }

    :root {
        --accent-green: #22c55e;
        --border-color: #e9ecf1;
        --card-bg: #fbfbfd;
        --text-dark: #12141a;
    }

    body {
        font-family: -apple-system, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }

    /* ============ SECTION WRAPPER ============ */
    .trusted-section {
        background-color: #fbfbfd;
        background-image: radial-gradient(rgba(0, 0, 0, 0.035) 1px, transparent 1px);
        background-size: 14px 14px;
        padding: 56px 0 64px;
        border-top: 1px solid var(--border-color);
        overflow: hidden;
    }

    .trusted-heading {
        text-align: center;
        font-size: clamp(1.25rem, 1.6vw + 1rem, 1.75rem);
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 40px;
    }

    .trusted-heading .count {
        color: var(--accent-green);
        font-weight: 800;
    }

    /* ============ CAROUSEL TRACK ============ */
    .logo-carousel {
        position: relative;
        width: 100%;
        -webkit-mask-image: linear-gradient(to right, transparent 0, #000 60px, #000 calc(100% - 60px), transparent 100%);
        mask-image: linear-gradient(to right, transparent 0, #000 60px, #000 calc(100% - 60px), transparent 100%);
    }

    .logo-track {
        display: flex;
        align-items: stretch;
        gap: 20px;
        width: max-content;
        animation: scroll-left 28s linear infinite;
    }

    .logo-carousel:hover .logo-track {
        animation-play-state: paused;
    }

    @keyframes scroll-left {
        from {
            transform: translateX(0);
        }

        to {
            transform: translateX(-50%);
        }
    }

    /* ============ LOGO CARD ============ */
    .logo-card {
        flex: 0 0 auto;
        width: 200px;
        height: 96px;
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 18px;
        transition: box-shadow .2s ease, transform .2s ease, border-color .2s ease;
    }

    .logo-card:hover {
        box-shadow: 0 8px 20px rgba(18, 20, 26, 0.08);
        border-color: rgba(18, 20, 26, 0.12);
        transform: translateY(-2px);
    }

    .logo-card img,
    .logo-card svg {
        max-height: 60px;
        max-width: 100%;
    }

    .logo-mark {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 800;
        font-size: 1.05rem;
        letter-spacing: .2px;
        white-space: nowrap;
    }

    .logo-mark small {
        display: block;
        font-size: .55rem;
        font-weight: 700;
        letter-spacing: .12em;
        margin-top: 2px;
    }

    .logo-icon {
        width: 26px;
        height: 26px;
        flex: 0 0 auto;
    }

    /* Brand color variants (approximating reference logos) */
    .c-moto {
        color: #16a34a;
    }

    .c-qprint {
        color: #7c3aed;
    }

    .c-rrota {
        color: #111827;
    }

    .c-student {
        color: #7c3aed;
    }

    .c-p {
        color: #0891b2;
    }

    .c-adv {
        color: #1e3a8a;
        font-family: Georgia, 'Times New Roman', serif;
    }

    .c-almasi {
        color: #0f172a;
    }

    .c-barkod {
        color: #ea580c;
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 768px) {
        .logo-card {
            width: 160px;
            height: 84px;
            padding: 0 14px;
        }

        .logo-track {
            gap: 14px;
            animation-duration: 20s;
        }

        .trusted-heading {
            margin-bottom: 28px;
            padding: 0 16px;
        }
    }

    @media (max-width: 480px) {
        .logo-card {
            width: 140px;
            height: 76px;
        }

        .logo-mark {
            font-size: .92rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .logo-track {
            animation: none;
        }

        .logo-carousel {
            overflow-x: auto;
        }
    }

    .feature-sec14 {
        padding: 80px 0;
    }

    .feature-sec14 .feature-content12 .sub-title,
    .feature-sec14 .feature-content12 .title,
    .feature-sec14 .feature-content12 p,
    .feature-content12 .nav-tabs .nav-link {
        color: #1a1a1a;
    }

    .feature-content12 .nav-tabs .nav-item .active {
        color: #39c7f4;
        border-color: #3b5bfe;
    }

    .feature-content12 .nav-tabs .nav-item .nav-link:hover {
        color: #39c7f4;
    }

    .feature-content12 .tab-content .ibt-btn {
        color: #3b5bfe;
    }

    .hero-section10 .hero-content10 .hero-info10 .highlight {
        background-image: linear-gradient(90deg, #3d53fd 0%, #0037c1 100%);
        -webkit-background-clip: text;
        color: transparent;
        -webkit-text-fill-color: transparent;
    }

    .hero-contact10.hero-experience-card {
        display: flex;
        align-items: center;
        gap: 22px;
        padding: 24px 26px;
        margin-top: 28px;
        border-radius: 18px;
        background: linear-gradient(180deg, #111826 0%, #0b1220 100%);
        border: 1px solid rgba(255, 255, 255, 0.06);
        box-shadow: 0 14px 40px rgba(0, 0, 0, 0.28);
        color: #e5e7eb;
    }

    .hero-contact10.hero-experience-card .hero-experience-icon {
        width: 92px;
        height: 92px;
        flex: 0 0 92px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        border: 1px solid rgba(59, 91, 254, 0.55);
        background: rgba(10, 16, 31, 0.9);
        box-shadow: inset 0 0 0 1px rgba(59, 91, 254, 0.12);
    }

    .hero-contact10.hero-experience-card .hero-experience-icon i {
        font-size: 2.4rem;
        color: #39c7f4;
    }

    .hero-contact10.hero-experience-card .hero-experience-content {
        flex: 1 1 auto;
        min-width: 0;
    }

    .hero-contact10.hero-experience-card .hero-experience-title {
        margin: 0 0 12px;
        color: #ffffff;
        font-size: clamp(1.2rem, 2vw, 1.7rem);
        font-weight: 700;
        line-height: 1.15;
    }

    .hero-contact10.hero-experience-card .hero-experience-line {
        width: 100%;
        height: 1px;
        margin-bottom: 12px;
        background: rgba(255, 255, 255, 0.12);
    }

    .hero-contact10.hero-experience-card .hero-experience-list {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px 14px;
        margin: 0;
        padding: 0;
        list-style: none;
        color: #ffffff;
        font-size: 1rem;
        line-height: 1.4;
    }

    .hero-contact10.hero-experience-card .hero-experience-list li {
        position: relative;
        white-space: nowrap;
    }

    .hero-contact10.hero-experience-card .hero-experience-list li+li::before {
        content: "•";
        position: absolute;
        left: -13px;
        color: #39c7f4;
    }

    @media (max-width: 1201px) {

        .services-heading,
        .portfolio-heading {
            font-size: 45px;
            line-height: 50px;
        }
    }

    @media (max-width: 1025px) {

        .services-heading,
        .portfolio-heading {
            font-size: 50px;
            line-height: 55px;
        }
    }

    @media (max-width: 769px) {

        .services-heading,
        .portfolio-heading {
            font-size: 35px;
            line-height: 40px;
        }
    }

    @media (max-width: 575.98px) {
        .hero-contact10.hero-experience-card {
            gap: 16px;
            padding: 18px;
        }

        .hero-contact10.hero-experience-card .hero-experience-icon {
            width: 72px;
            height: 72px;
            flex-basis: 72px;
        }

        .hero-contact10.hero-experience-card .hero-experience-icon i {
            font-size: 2rem;
        }

        .hero-contact10.hero-experience-card .hero-experience-list {
            gap: 8px 12px;
            font-size: 0.92rem;
        }
    }

    ul li {
        color: #fff;
    }

    :root {
        --brand-blue: #2f5bff;
        --text-dark: #0d1b3d;
        --text-gray: #5b6472;
        --border-color: #e8ebf2;
        --card-bg: #ffffff;
        --icon-bg: #eaf0ff;
    }

    /* ============ SECTION WRAPPER ============ */
    .services-section {
        background-color: #f7f8fb;
        background-image: radial-gradient(rgba(13, 27, 61, 0.045) 1px,
                transparent 1px);
        background-size: 16px 16px;
        padding: 72px 0;
    }

    /* ============ LEFT COLUMN ============ */
    .services-eyebrow {
        color: #39c7f4;
        font-weight: 700;
        font-size: 0.8rem;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        margin-bottom: 14px;
    }

    .services-rule {
        width: 46px;
        height: 3px;
        background: var(--brand-blue);
        border: none;
        border-radius: 2px;
        margin: 0 0 22px 0;
    }

    .services-heading {
        font-size: 55px;
        line-height: 60px;
        font-weight: 400;
        letter-spacing: -0.05em;
        color: var(--text-dark);
        margin-bottom: 22px;
    }

    .portfolio-heading {
        font-size: 55px;
        line-height: 60px;
        font-weight: 400;
        letter-spacing: -0.05em;
        color: var(--text-dark);
        margin-bottom: 0;
    }

    .services-desc {
        color: var(--text-gray);
        font-size: 1rem;
        line-height: 1.7;
        max-width: 460px;
        margin-bottom: 28px;
    }

    .services-divider {
        border: none;
        border-top: 1px solid var(--border-color);
        margin-bottom: 28px;
    }

    .feature-list {
        display: flex;
        gap: 32px;
        flex-wrap: wrap;
    }

    .feature-item {
        text-align: center;
        max-width: 90px;
    }

    .feature-icon-circle {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: var(--icon-bg);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        font-size: 1.25rem;
        color: #39c7f4;
    }

    .feature-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-dark);
    }

    /* ============ RIGHT COLUMN - SERVICE CARDS ============ */
    .services-cards-column {
        margin-top: 150px;
    }

    .service-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        padding: 28px 26px;
        height: 100%;
        display: flex;
        gap: 18px;
        align-items: flex-start;
        transition:
            box-shadow 0.2s ease,
            transform 0.2s ease,
            border-color 0.2s ease;
    }

    .service-card:hover {
        box-shadow: 0 10px 26px rgba(13, 27, 61, 0.08);
        border-color: rgba(47, 91, 255, 0.25);
        transform: translateY(-3px);
    }

    .service-number {
        flex: 0 0 auto;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: var(--icon-bg);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1.1rem;
        color: #39c7f4;
    }

    .service-title {
        font-size: 1.1rem;
        font-weight: 800;
        color: var(--text-dark);
        margin-bottom: 8px;
        letter-spacing: normal;
    }

    .service-text {
        font-size: 0.92rem;
        color: var(--text-gray);
        line-height: 1.6;
        margin-bottom: 0;
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 991.98px) {
        .services-cards-column {
            margin-top: 0;
        }

        .services-section {
            padding: 56px 0;
        }

        .services-desc {
            max-width: 100%;
        }

        .feature-list {
            justify-content: flex-start;
        }
    }

    @media (max-width: 767.98px) {
        .services-cards-column {
            margin-top: 150px;
        }

        .service-card {
            padding: 22px 20px;
            gap: 14px;
        }

        .service-number {
            width: 48px;
            height: 48px;
            font-size: 1rem;
        }

        .feature-list {
            gap: 10px;
            justify-content: space-between;
        }

        .feature-item {
            /* max-width: 72px; */
            background: #ffffff;
            outline: 1px solid #00000017;
            padding: 10px 15px;
            border-radius: 10px;
        }

        .feature-icon-circle {
            width: 48px;
            height: 48px;
            font-size: 1.05rem;
        }
    }

    @media (max-width: 1201px) {

        .services-heading,
        .portfolio-heading {
            font-size: 45px;
            line-height: 50px;
        }
    }

    @media (max-width: 1025px) {

        .services-heading,
        .portfolio-heading {
            font-size: 50px;
            line-height: 55px;
        }
    }

    @media (max-width: 769px) {

        .services-heading,
        .portfolio-heading {
            font-size: 35px;
            line-height: 40px;
        }
    }

    @media (max-width: 575.98px) {

        .services-heading,
        .portfolio-heading {
            font-size: 32px;
            line-height: 1.1em;
        }

        .services-cards-column {
            margin-top: 150px;
        }

        .service-card {
            flex-direction: column;
            align-items: flex-start;
        }
    }


    :root {
        --brand-blue: #2f6bff;
        --text-dark: #12141a;
        --text-gray: #5b6472;
        --border-color: #e9ecf2;
        --card-bg: #ffffff;
    }

    body {
        font-family: -apple-system, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }

    /* ============ SECTION WRAPPER ============ */
    .portfolio-section {
        background-color: #fafbfc;
        padding: 64px 0;
    }

    /* ============ HEADER ROW ============ */
    .portfolio-eyebrow {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #39c7f4;
        font-weight: 700;
        font-size: .8rem;
        letter-spacing: .08em;
        margin-bottom: 14px;
    }

    .portfolio-heading {
        font-size: 55px;
        line-height: 60px;
        font-weight: 400;
        letter-spacing: -0.05em;
        color: var(--text-dark);
        margin-bottom: 0;
    }


    .portfolio-desc {
        color: var(--text-gray);
        font-size: .98rem;
        line-height: 1.7;
        max-width: 460px;
        margin-bottom: 0;
    }

    .portfolio-header-row {
        margin-bottom: 32px;
    }

    @media (min-width: 992px) {

        .portfolio-desc {
            text-align: right;
            margin-left: auto;
        }
    }

    /* ============ PORTFOLIO CAROUSEL ROWS ============ */
    .portfolio-row {
        position: relative;
        width: 100%;
        margin-bottom: 18px;
        overflow: hidden;
        -webkit-mask-image: linear-gradient(to right, transparent 0, #000 48px, #000 calc(100% - 48px), transparent 100%);
        mask-image: linear-gradient(to right, transparent 0, #000 48px, #000 calc(100% - 48px), transparent 100%);
    }

    .portfolio-track {
        display: flex;
        gap: 18px;
        width: max-content;
    }

    /* Row 1 : appears to scroll left -> right */
    .portfolio-track.dir-ltr {
        animation: scroll-ltr 42s linear infinite;
    }

    /* Row 2 : appears to scroll right -> left */
    .portfolio-track.dir-rtl {
        animation: scroll-rtl 42s linear infinite;
    }

    .portfolio-row:hover .portfolio-track {
        animation-play-state: paused;
    }

    @keyframes scroll-ltr {
        from {
            transform: translateX(-50%);
        }

        to {
            transform: translateX(0);
        }
    }

    @keyframes scroll-rtl {
        from {
            transform: translateX(0);
        }

        to {
            transform: translateX(-50%);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .portfolio-track {
            animation: none !important;
        }

        .portfolio-row {
            overflow-x: auto;
        }
    }

    /* ============ PORTFOLIO CARD ============ */
    .portfolio-card {
        flex: 0 0 auto;
        width: 260px;
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        overflow: hidden;
        transition: box-shadow .2s ease, transform .2s ease, border-color .2s ease;
    }

    .portfolio-card:hover {
        box-shadow: 0 12px 26px rgba(18, 20, 26, 0.10);
        border-color: rgba(47, 107, 255, 0.25);
        transform: translateY(-3px);
    }

    .portfolio-thumb {
        width: 100%;
        aspect-ratio: 1 / 1;
        overflow: hidden;
        background: #eef1f5;
    }

    .portfolio-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .portfolio-info {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
    }

    .portfolio-icon {
        flex: 0 0 auto;
        width: 30px;
        height: 30px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #39c7f4;
        font-size: .95rem;
    }

    .portfolio-text {
        min-width: 0;
    }

    .portfolio-category {
        font-size: .68rem;
        color: var(--text-gray);
        line-height: 1.2;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .portfolio-title {
        font-size: .85rem;
        font-weight: 700;
        color: var(--text-dark);
        line-height: 1.25;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    @media (max-width: 767.98px) {
        .portfolio-card {
            width: 168px;
        }

        .portfolio-track {
            gap: 14px;
        }

        .portfolio-info {
            padding: 9px 10px;
        }

        .portfolio-title {
            font-size: .82rem;
        }

        .portfolio-row {
            -webkit-mask-image: linear-gradient(to right, transparent 0, #000 28px, #000 calc(100% - 28px), transparent 100%);
            mask-image: linear-gradient(to right, transparent 0, #000 28px, #000 calc(100% - 28px), transparent 100%);
        }
    }

    @media (max-width: 480px) {
        .portfolio-card {
            width: 148px;
        }
    }

    /* Extra Responsive */
    @media (max-width: 1024px) {
        .hero-section10 .row .col-md-12 {
            width: 100%;
        }
    }

    @media (max-width: 1024px) {
        .hero-info10 {
            text-align: center;
        }

        .services-section .row .col-md-12 {
            width: 100%;
        }

        .services-section .row .service-content-sec {
            text-align: center;
        }

        .services-section .row .service-content-sec .feature-list,
        .services-section .row .service-content-sec .services-heading,
        .services-section .row .service-content-sec .services-desc {
            max-width: 100%;
            justify-content: center;
        }


        .feature-sec14 .feature-img-sec {
            display: none;
        }

        .feature-sec14 .feature-content-sec {
            width: 100%;
        }
    }

    @media (max-width: 768px) {

        .faq-img-sec {
            display: none;
        }

        .faq-sec2::before {
            background: none;
        }
    }

    @media (max-width: 820px) {
        .about-counter6 {
            margin-bottom: 50px;
            display: flex;
            justify-content: center;
            align-items: start;
            gap: 1rem;
        }
    }

    @media (max-width: 1024px) {
        .hero-img10 {
            margin-left: 0px;
        }
    }

    @media (max-width: 768px) {
        .hero-img10 {
            display: none;
        }

        .about-us-sec6 .flex-column-reverse-custom {
            -webkit-box-orient: vertical !important;
            -webkit-box-direction: reverse !important;
            -webkit-flex-direction: column-reverse !important;
            -ms-flex-direction: column-reverse !important;
            flex-direction: column-reverse !important;
        }

        .about-counter6 {
            margin: 50px;
            display: flex;
            justify-content: space-between;
            align-items: start;
            /* gap: 1rem; */
        }

        .about-us-sec6.ibt-section-gap {
            padding-bottom: 0px;
        }
    }

    @media (max-width: 1201px) {

        .services-heading,
        .portfolio-heading {
            font-size: 45px;
            line-height: 50px;
        }
    }

    @media (max-width: 1025px) {

        .services-heading,
        .portfolio-heading {
            font-size: 50px;
            line-height: 55px;
        }
    }

    @media (max-width: 769px) {

        .services-heading,
        .portfolio-heading {
            font-size: 35px;
            line-height: 40px;
        }
    }

    @media (max-width: 575.98px) {
        .about-counter6 {
            margin: 40px;
            margin-left: 0px;
            margin-right: 0px;
        }

        .about-counter6 .counter-box15 .counter-number,
        .about-counter6 .counter-box15 .counter-text {
            font-size: 40px;
        }
    }


    .hero-section10 {
        border-radius: 0px !important;
    }




    @media (max-width: 1024px) {

        .banner-content .title2 {
            font-size: 40px;
        }

        .services-cards-column {
            margin-top: 100px;
        }

    }

    @media (max-width: 768px) {
        .video-banner::before {
            width: 275px;
        }

        .banner-content .title2 {
            font-size: 40px;
        }

        .services-cards-column {
            margin-top: 40px;
        }
    }


    @media (max-width: 425px) {
        .services-cards-column {
            margin-top: 60px;
        }

        .main-sec3 {
            border-radius: 0px;
        }
    }

    @media (max-width: 375px) {
        .services-cards-column {
            margin-top: 60px;
        }
    }

    @media (max-width: 320px) {
        .services-cards-column {
            margin-top: 45px;
        }

        .about-counter6 .counter-box15 .counter-number,
        .about-counter6 .counter-box15 .counter-text {
            font-size: 35px;
        }

        .banner-content .title2 {
            line-height: 43px;
        }

        .video-banner::before {
            width: 228px;
        }

        .video-popup {
            right: 17px;
        }
    }

    @media (min-width: 1200px) and (max-width: 1400px) {
        .gradient-title {
            font-size: 75px;
        }

        .banner-content .title2 {
            font-size: 75px;
        }
    }

    /* ===== Content from web-design-and-development.md ===== */
    .wdd-link {
        color: #39c7f4;
        text-decoration: underline;
        text-underline-offset: 2px;
    }

    .wdd-link:hover {
        color: #39c7f4;
    }

    .services-section .wdd-text-card {
        padding: 34px 32px;
    }

    .services-section .wdd-text-card .service-title {
        font-size: 1.45rem;
        line-height: 1.3;
        margin-bottom: 14px;
    }

    .services-section .wdd-text-card .service-text+.service-text {
        margin-top: 12px;
    }

    .wdd-pair-section {
        padding-top: 0;
    }

    /* What to Check: infographic columns (big cut-off numbers) */
    .wdd-check {
        padding: 90px 0 80px;
        background-color: #eef0f2;
    }

    .wdd-check-head {
        max-width: 960px;
        margin: 0 auto 64px;
        text-align: center;
    }

    .wdd-check-heading {
        color: #12141a;
        font-size: clamp(28px, 1.2rem + 1.9vw, 44px);
        line-height: 1.15;
        font-weight: 400;
        letter-spacing: -0.04em;
        margin-bottom: 18px;
    }

    .wdd-check-intro {
        color: #5b6472;
        font-size: 1.02rem;
        line-height: 1.7;
        max-width: 640px;
        margin: 0 auto;
    }

    .wdd-check-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 40px 28px;
    }

    .wdd-check-col {
        --num-color: #2f5bff;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    /* page palette: cyan -> brand blue -> navy (same family as the hero "in Mumbai" gradient) */
    .wdd-check-col:nth-child(1) {
        --num-color: #00c2f0;
    }

    .wdd-check-col:nth-child(2) {
        --num-color: #1e9be0;
    }

    .wdd-check-col:nth-child(3) {
        --num-color: #2f5bff;
    }

    .wdd-check-col:nth-child(4) {
        --num-color: #0037c1;
    }

    .wdd-check-col:nth-child(5) {
        --num-color: #12224f;
    }

    /* number sits in a slot: bottom part is cut off, with a soft shadow under the edge */
    .wdd-check-num-box {
        position: relative;
        width: 100%;
        margin-bottom: 34px;
    }

    .wdd-check-num-clip {
        height: 82px;
        overflow: hidden;
        display: flex;
        justify-content: center;
        align-items: flex-start;
    }

    .wdd-check-num {
        display: block;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 112px;
        font-weight: 800;
        line-height: 1;
        letter-spacing: -0.02em;
        color: var(--num-color);
        transform: translateY(6px);
        transition: transform 0.3s ease;
    }

    .wdd-check-col:hover .wdd-check-num {
        transform: translateY(-4px);
    }

    .wdd-check-num-box::after {
        content: "";
        position: absolute;
        left: 4%;
        right: 4%;
        top: 100%;
        height: 18px;
        background: radial-gradient(ellipse at top, rgba(0, 0, 0, 0.16) 0%, rgba(0, 0, 0, 0) 70%);
        pointer-events: none;
    }

    .wdd-check-num-box::before {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        top: 100%;
        height: 1px;
        background: linear-gradient(90deg, rgba(0, 0, 0, 0) 0%, rgba(0, 0, 0, 0.08) 50%, rgba(0, 0, 0, 0) 100%);
    }

    .wdd-check-title {
        color: #12141a;
        font-size: 1.05rem;
        font-weight: 800;
        line-height: 1.3;
        letter-spacing: normal;
        margin-bottom: 14px;
    }

    .wdd-check-text {
        color: #5b6472;
        font-size: 0.9rem;
        line-height: 1.75;
        margin: 0 0 24px;
    }

    .wdd-check-icon {
        margin-top: auto;
        color: #12141a;
        font-size: 26px;
        line-height: 1;
    }

    .wdd-check-foot {
        max-width: 760px;
        margin: 56px auto 0;
        text-align: center;
        color: #12141a;
        font-weight: 600;
        line-height: 1.7;
    }

    @media (max-width: 1199.98px) {
        .wdd-check-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .wdd-check {
            padding: 64px 0 56px;
        }

        .wdd-check-head {
            margin-bottom: 44px;
        }

        .wdd-check-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 40px 20px;
        }

        .wdd-check-num {
            font-size: 88px;
        }

        .wdd-check-num-clip {
            height: 66px;
        }
    }

    @media (max-width: 479.98px) {
        .wdd-check-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    /* Shopify + Agency + Mumbai + Maintenance: vertical tabs */
    .wdd-tabs {
        padding: 0 0 80px;
        background-color: #f7f8fb;
    }

    .wdd-tabs-wrap {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 22px;
        box-shadow: 0 14px 36px rgba(13, 27, 61, 0.06);
        overflow: hidden;
    }

    .wdd-tabs-nav {
        display: flex;
        flex-direction: column;
        gap: 6px;
        height: 100%;
        padding: 18px;
        background: #f3f6ff;
        border-right: 1px solid var(--border-color);
    }

    .wdd-tab-btn {
        display: flex;
        align-items: center;
        gap: 14px;
        width: 100%;
        padding: 16px 16px;
        border: 1px solid transparent;
        border-radius: 14px;
        background: transparent;
        color: #12141a;
        font-size: 0.98rem;
        font-weight: 700;
        line-height: 1.35;
        text-align: left;
        cursor: pointer;
        transition: background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease, color 0.2s ease;
    }

    .wdd-tab-btn:hover {
        background: rgba(255, 255, 255, 0.7);
    }

    .wdd-tab-btn.active {
        background: #ffffff;
        border-color: rgba(47, 91, 255, 0.25);
        box-shadow: 0 8px 22px rgba(13, 27, 61, 0.08);
        color: #1b3664;
    }

    .wdd-tab-icon {
        flex: 0 0 44px;
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        background: #ffffff;
        color: #39c7f4;
        border: 1px solid rgba(47, 91, 255, 0.15);
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .wdd-tab-btn.active .wdd-tab-icon {
        background: #1b3664;
        color: #ffffff;
        border-color: #1b3664;
    }

    .wdd-tabs-content {
        height: 100%;
        padding: 48px 52px;
    }

    .wdd-pane-title {
        color: #12141a;
        font-size: clamp(1.35rem, 1rem + 1vw, 1.8rem);
        font-weight: 800;
        line-height: 1.3;
        letter-spacing: normal;
        margin-bottom: 18px;
    }

    .wdd-pane-text {
        color: #5b6472;
        font-size: 1rem;
        line-height: 1.8;
        margin: 0 0 14px;
    }

    .wdd-pane-text:last-child {
        margin-bottom: 0;
    }

    .wdd-local-contact {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 24px;
    }

    .wdd-local-chip {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 10px 18px;
        border-radius: 999px;
        background: #f3f6ff;
        border: 1px solid rgba(47, 91, 255, 0.18);
        color: #12141a;
        font-weight: 600;
        font-size: 0.93rem;
        text-decoration: none;
        transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
    }

    .wdd-local-chip i {
        color: #39c7f4;
        transition: color 0.2s ease;
    }

    .wdd-local-chip:hover {
        background: #2f5bff;
        border-color: #2f5bff;
        color: #ffffff;
    }

    .wdd-local-chip:hover i {
        color: #ffffff;
    }

    @media (max-width: 991.98px) {
        .wdd-tabs-nav {
            border-right: 0;
            border-bottom: 1px solid var(--border-color);
        }

        .wdd-tabs-content {
            padding: 36px 32px;
        }
    }

    @media (max-width: 575.98px) {
        .wdd-tabs {
            padding-bottom: 56px;
        }

        .wdd-tabs-nav {
            padding: 12px;
        }

        .wdd-tab-btn {
            padding: 12px;
            font-size: 0.92rem;
        }

        .wdd-tab-icon {
            flex-basis: 38px;
            width: 38px;
            height: 38px;
            font-size: 16px;
        }

        .wdd-tabs-content {
            padding: 28px 22px;
        }
    }

    .services-section .services-heading.wdd-heading-sm {
        font-size: 40px;
        line-height: 46px;
    }

    @media (max-width: 769px) {
        .services-section .services-heading.wdd-heading-sm {
            font-size: 32px;
            line-height: 1.15;
        }
    }

    .feature-sec14 .feature-content12 .sec-title {
        margin-bottom: 20px;
    }

    .feature-sec14 .feature-content12 .ibt-btn {
        margin-top: 10px;
        color: #3b5bfe;
    }

    .wdd-builds .service-content-sec .services-desc {
        margin-top: 36px;
        margin-bottom: 40px;
    }

    .wdd-builds .wdd-builds-btn {
        color: #3b5bfe;
    }

    .wdd-builds .wdd-builds-btn:hover,
    .wdd-builds .wdd-builds-btn:hover span,
    .wdd-builds .wdd-builds-btn:hover i {
        color: #ffffff;
    }

    .feature-sec14 .feature-content12 .ibt-btn:hover,
    .feature-sec14 .feature-content12 .ibt-btn:hover span,
    .feature-sec14 .feature-content12 .ibt-btn:hover i {
        color: #ffffff;
    }

    .tech-stack-v2 .tech-stack-desc {
        max-width: 860px;
    }

    .tech-stack-v2 .tech-stack-desc+.tech-stack-desc {
        margin-top: 12px;
    }

    .tech-stack-v2 .sec-title .tech-stack-title {
        font-size: clamp(30px, 1.4rem + 1.8vw, 44px);
        line-height: 1.15;
    }

    .tech-stack-v2 .sec-title .tech-stack-desc {
        max-width: 100%;
        margin-left: auto;
        margin-right: auto;
    }

    .portfolio-section .portfolio-desc {
        max-width: 560px;
    }

    /* Recent Work: centered heading + text */
    .wdd-portfolio-head {
        text-align: center;
        margin-bottom: 40px;
    }

    .wdd-portfolio-head .portfolio-heading {
        font-size: clamp(30px, 1.4rem + 1.8vw, 44px);
        line-height: 1.15;
        max-width: 820px;
        margin: 0 auto;
    }

    .portfolio-section .wdd-portfolio-head .portfolio-desc {
        max-width: 680px;
        margin: 18px auto 0;
        text-align: center;
    }

    /* ===== Hero: split layout (text left, image right) ===== */
    .wdd-hero {
        padding-bottom: 80px;
    }

    .wdd-hero .hero-info .container-fluid {
        position: relative;
        z-index: 1;
        max-width: 1400px;
        padding-left: clamp(20px, 6vw, 96px);
        padding-right: clamp(20px, 6vw, 96px);
    }

    .wdd-hero .gradient-title {
        font-size: clamp(2rem, 1.3rem + 2.4vw, 3.6rem);
        line-height: 1.1;
    }

    .wdd-hero .gradient-title {
        color: #12141a;
    }

    .wdd-hero .gradient-title span {
        display: block;
    }

    .wdd-hero .gradient-title span.wdd-outline {
        background: none;
        color: #12141a;
        -webkit-text-fill-color: #12141a;
    }

    .wdd-builds .services-desc+.services-desc {
        margin-top: -14px;
    }


    /* "What Our Web Development Company in Mumbai Builds": align heading with cards */
    @media (min-width: 992px) {
        .wdd-builds .services-cards-column {
            margin-top: 0;
        }

        .wdd-builds .service-content-sec {
            position: relative;
            top: -24px;
        }

        /* lift the blue rule above the row so the heading text starts level with the first cards */
        .wdd-builds .services-rule {
            margin-top: -25px;
        }

        .wdd-builds .services-heading {
            font-size: 52px;
            line-height: 1.15;
            /* pull up by the font's built-in top space so the letters sit level with the card tops */
            margin-top: -0.14em;
        }
    }

    /* "How Our Web Development Process Works": align heading with cards */
    @media (min-width: 992px) {
        .wdd-process .services-cards-column {
            margin-top: 0;
        }

        .wdd-process .services-rule {
            margin-top: -25px;
        }

        .wdd-process .services-heading {
            /* pull up by the font's built-in top space so the letters sit level with the card tops */
            margin-top: -0.14em;
        }
    }

    .wdd-hero .wdd-hero-text {
        margin-top: 28px;
        max-width: 620px;
    }

    .wdd-hero .wdd-hero-text p {
        font-size: 1.05rem;
        line-height: 1.75;
        margin-bottom: 16px;
    }

    .wdd-hero .wdd-hero-text .ibt-btn {
        margin-top: 12px;
    }

    .wdd-hero .wdd-hero-img {
        border-radius: 25px;
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(13, 27, 61, 0.18);
    }

    .wdd-hero .wdd-hero-img img {
        display: block;
        width: 100%;
        aspect-ratio: 4 / 3;
        object-fit: cover;
        object-position: 72% center;
    }

    @media (max-width: 1024px) {
        .wdd-hero {
            padding-bottom: 56px;
        }

        .wdd-hero .hero-info {
            text-align: left;
        }

        .wdd-hero .wdd-hero-text {
            max-width: 100%;
        }
    }

    @media (max-width: 575.98px) {
        .wdd-hero .wdd-hero-img img {
            aspect-ratio: 16 / 11;
        }
    }

    .faq-sec2 .faq-content .sec-title,
    .faq-sec2 .faq-content .sec-title .title {
        max-width: none;
    }

    .faq-sec2 .faq-content .sec-title .title {
        font-size: clamp(28px, 1.3rem + 1.6vw, 42px);
        line-height: 1.15;
    }

    .services-section .services-desc.wdd-after-cards {
        max-width: none;
        margin: 28px 0 0;
    }

    /* ===== Consistent vertical spacing between sections ===== */
    :root {
        --wdd-gap: 80px;
    }

    @media (max-width: 991.98px) {
        :root {
            --wdd-gap: 64px;
        }
    }

    @media (max-width: 575.98px) {
        :root {
            --wdd-gap: 56px;
        }
    }

    section.hero-style1.wdd-hero {
        padding-bottom: var(--wdd-gap);
    }

    section.main-sec3.wdd-why,
    section.main-sec3.wdd-cta-sec {
        padding-bottom: 0;
    }

    section.main-sec3.wdd-why .about-us-sec6.ibt-section-gap,
    section.main-sec3.wdd-cta-sec .about-us-sec6.ibt-section-gap,
    section.faq-sec2.ibt-section-gap,
    section.services-section.wdd-builds,
    section.services-section.wdd-process,
    section.feature-sec14,
    section.wdd-tabs,
    section.wdd-check,
    section.portfolio-section,
    section.tech-stack-v2 .tech-stack-panel {
        padding-top: var(--wdd-gap);
        padding-bottom: var(--wdd-gap);
    }

    /* Even spacing between sections: "What We Build" and "Process" content sat 48px too high on desktop */
    @media (min-width: 992px) {

        section.services-section.wdd-builds .services-cards-column,
        section.services-section.wdd-process .services-cards-column {
            margin-top: var(--bs-gutter-y);
        }

        section.services-section.wdd-builds .service-content-sec {
            top: 0;
        }
    }

    /* FAQ: drop the extra 42px under the last question */
    section.faq-sec2 .faq-content .accordion {
        margin-bottom: 0;
    }

    /* Bullet lists from web-design-and-development.md */
    .wdd-list {
        margin: 0 0 16px;
        padding-left: 20px;
        list-style: disc;
    }

    .wdd-list li {
        color: #5b6472;
        line-height: 1.75;
        margin-bottom: 6px;
    }

    .wdd-list li::marker {
        color: #39c7f4;
    }

    .feature-sec14 .feature-content12 .wdd-list li {
        color: #1a1a1a;
    }

    .feature-sec14 .feature-content12 p:has(+ .wdd-list) {
        margin-bottom: 6px;
    }

    /* How to Choose: 6 checks in rows of 3 */
    @media (min-width: 1200px) {
        .wdd-check-grid {
            grid-template-columns: repeat(6, minmax(0, 1fr));
        }
    }

    .wdd-check-col:nth-child(6) {
        --num-color: #0d1b3d;
    }
</style>

<link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />


<section class="hero-style1 wdd-hero">
    <div class="hero-info">
        <div class="container-fluid">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="hero-title">
                        <h1 class="gradient-title">Web Development <span class="wdd-outline">Company</span> <span>in Mumbai</span></h1>
                    </div>
                    <div class="wdd-hero-text">
                        <p>Looking for a Web Development Company in Mumbai that understands both design and business goals? Technofra is a Website Development Company in Mumbai based in Kandivali West. We have been building sites for businesses for more than 14 years.</p>
                        <p>We take on Custom Website Development in Mumbai, Shopify stores, and redesigns of old sites that have stopped bringing in visitors. Every project has one goal: turning visitors into enquiries and paying customers.</p>
                        <!-- <a class='ibt-btn ibt-btn-outline' href='contact.php' target='_blank' title>
                            <span>Contact Us</span>
                            <i class="icon-arrow-top"></i>
                        </a> -->
                    </div>
                </div>
                <!-- <div class="col-lg-6">
                    <div class="wdd-hero-img">
                        <img src="assets/images/new/web&amp;development.png" alt="Web Development Company in Mumbai">
                    </div>
                </div> -->

                <div class="col-lg-6">
                    <div class="wdd-hero-img">
                        <picture>
                            <source
                                media="(max-width: 767px)"
                                srcset="assets/images/new/web-development-640.webp"
                                type="image/webp">

                            <img
                                src="assets/images/new/web&amp;development.png"
                                alt="Web Development Company in Mumbai"
                                loading="eager"
                                fetchpriority="high"
                                decoding="async">
                        </picture>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="main-sec3 wdd-why">
    <div class="about-us-sec6 ibt-section-gap">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-5">
                    <div class="wdd-why-head">
                        <div class="sec-title mb-0">
                            <h2 class="title animated-heading">Why Businesses Pick a Website Development Company in Mumbai Like Ours
                            </h2>
                        </div>
                        <!-- <a class='ibt-btn ibt-btn-outline' href='contact.php' title>
                            <span>Contact Us</span>
                            <i class="icon-arrow-top"></i>
                        </a> -->
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="about-content6 wdd-why-text">
                        <p>Plenty of business owners have been burned once already. The site looked great in the demo, then it crawled on a phone, the contact form quietly stopped sending enquiries, or the developer disappeared the week after launch.
                        </p>
                        <p class="paragraph">Before you sign with any partner, ask them to walk you through how the work gets done. A good team should still pick up the phone after the site goes live. That's how we work. Design, development, testing, and support sit with one team, so nobody has to point at someone else when something breaks.
                        </p>
                        <!-- <p class="paragraph">That's how we work. Design, development, testing, and support sit with one team, so nobody has to point at someone else when something breaks. Our office is in Kandivali West, which makes meetings easy to set up, whether you'd rather come by or prefer a video call. -->
                        </p>
                        <p class="paragraph">That mix is why companies keep coming back to us as their Web Development Company in Mumbai, often for their second and third projects.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="services-section wdd-builds">
    <div class="container">
        <div class="row g-5 align-items-start">

            <div class="col-lg-5 col-md-12 service-content-sec">
                <!-- <hr class="services-rule"> -->
                <h2 class="services-heading">What Our Web Development Company in Mumbai Builds</h2>
                <p class="services-desc">
                    We would rather do a handful of things well than promise everything. Most clients come to us for one of these:
                </p>
                <a href="contact.php" class="ibt-btn ibt-btn-outline wdd-builds-btn">
                    <span>Contact Us</span>
                    <i class="icon-arrow-top"></i>
                </a>
            </div>

            <!-- RIGHT COLUMN -->
            <div class="col-lg-7 col-md-12 services-cards-column">
                <div class="row g-4">

                    <div class="col-md-6">
                        <div class="service-card">
                            <div class="service-number">01</div>
                            <div>
                                <h3 class="service-title">Custom website design</h3>
                                <p class="service-text">layouts that fit your brand, not a theme everyone else is already using.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="service-card">
                            <div class="service-number">02</div>
                            <div>
                                <h3 class="service-title">Front-end development</h3>
                                <p class="service-text">interactive pages that load fast and work on phones, tablets, and laptops.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="service-card">
                            <div class="service-number">03</div>
                            <div>
                                <h3 class="service-title">Back-end development</h3>
                                <p class="service-text">secure logic, admin panels, and the features that run behind the scenes.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="service-card">
                            <div class="service-number">04</div>
                            <div>
                                <h3 class="service-title">E-commerce development</h3>
                                <p class="service-text">product pages, carts, and checkouts that don't confuse buyers.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="service-card">
                            <div class="service-number">05</div>
                            <div>
                                <h3 class="service-title">Responsive website design</h3>
                                <p class="service-text">one site that looks right on every screen size.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="service-card">
                            <div class="service-number">06</div>
                            <div>
                                <h3 class="service-title">Website maintenance and optimization</h3>
                                <p class="service-text">updates, speed fixes, and basic SEO upkeep after launch.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="service-card">
                            <div class="service-number">07</div>
                            <div>
                                <h3 class="service-title">Mobile Apps</h3>
                                <p class="service-text">Android and iOS apps that connect to your website or store. See our <a class="wdd-link" href="app-development">app development services</a>.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="service-card">
                            <div class="service-number">08</div>
                            <div>
                                <h3 class="service-title">Website redesign</h3>
                                <p class="service-text">a fresh look and faster pages for old sites that have stopped bringing in visitors, without losing your Google rankings.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- Custom Website Development -->
<section class="feature-sec14">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 feature-img-sec">
                <div class="feature-img14">
                    <img src="assets/images/about/about2.png" alt="Web design and development illustration" loading="lazy"
                        decoding="async">
                </div>
            </div>
            <div class="col-lg-6 feature-content-sec">
                <div class="feature-content12">
                    <div class="sec-title white">
                        <h2 class="title animated-heading">Custom Website Development in Mumbai, Planned Around Your Business</h2>
                    </div>
                    <p>Templates are fine for a quick start. But when your business has its own way of quoting, booking or selling, a template starts getting in the way. That's where custom website development in Mumbai makes sense. With Custom Website Development in Mumbai at Technofra, we start with a conversation, not a theme. We look at who your customers are, what they need to find in the first ten seconds, and what you want them to do next. Then we design and code the site around that.</p>
                    <!-- <p>With Custom Website Development in Mumbai at Technofra, we start with a conversation, not a theme. We look at who your customers are, what they need to find in the first ten seconds, and what you want them to do next. Then we design and code the site around that.</p> -->
                    <p>Typical custom features we build:</p>
                    <ul class="wdd-list">
                        <li>Quote calculators and enquiry forms that feed straight into your CRM</li>
                        <li>Multi-location or multi-language pages</li>
                        <li>Client logins, dealer portals and document downloads</li>
                        <li>Integrations with Tally, Zoho, HubSpot, WhatsApp Business API or your ERP</li>
                        <li>Booking and appointment systems</li>
                    </ul>
                    <p>If you're unsure whether you need custom work or a well-built <a class="wdd-link" href="wordpress.php">WordPress site</a>, ask us. We'll tell you honestly, even if the cheaper option is the right one.</p>
                    <!-- <a href="contact.php" class="ibt-btn ibt-btn-outline">
                        <span>Contact Us</span>
                        <i class="icon-arrow-top"></i>
                    </a> -->
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Shopify + Agency + Mumbai + Maintenance (tabs) -->
<section class="wdd-tabs">
    <div class="container">
        <div class="wdd-tabs-wrap">
            <div class="row g-0">
                <div class="col-lg-4">
                    <div class="nav wdd-tabs-nav" id="wddTabs" role="tablist" aria-orientation="vertical">
                        <button class="wdd-tab-btn active" id="wdd-tab-ecommerce" data-bs-toggle="pill" data-bs-target="#wdd-pane-ecommerce" type="button" role="tab" aria-controls="wdd-pane-ecommerce" aria-selected="true">
                            <span class="wdd-tab-icon" aria-hidden="true"><i class="fa-solid fa-cart-shopping"></i></span>
                            <span class="wdd-tab-label">E-commerce Website Development Mumbai: Stores That Turn Visitors Into Orders</span>
                        </button>
                        <button class="wdd-tab-btn" id="wdd-tab-shopify" data-bs-toggle="pill" data-bs-target="#wdd-pane-shopify" type="button" role="tab" aria-controls="wdd-pane-shopify" aria-selected="false">
                            <span class="wdd-tab-icon" aria-hidden="true"><i class="fa-brands fa-shopify"></i></span>
                            <span class="wdd-tab-label">Shopify Website Development Company for Growing D2C Brands</span>
                        </button>
                        <button class="wdd-tab-btn" id="wdd-tab-agency" data-bs-toggle="pill" data-bs-target="#wdd-pane-agency" type="button" role="tab" aria-controls="wdd-pane-agency" aria-selected="false">
                            <span class="wdd-tab-icon" aria-hidden="true"><i class="fa-solid fa-bullhorn"></i></span>
                            <span class="wdd-tab-label">A Website Development Agency in Mumbai That Also Handles Marketing</span>
                        </button>
                        <button class="wdd-tab-btn" id="wdd-tab-mumbai" data-bs-toggle="pill" data-bs-target="#wdd-pane-mumbai" type="button" role="tab" aria-controls="wdd-pane-mumbai" aria-selected="false">
                            <span class="wdd-tab-icon" aria-hidden="true"><i class="fa-solid fa-location-dot"></i></span>
                            <span class="wdd-tab-label">Web Development Services Across Mumbai</span>
                        </button>
                        <button class="wdd-tab-btn" id="wdd-tab-support" data-bs-toggle="pill" data-bs-target="#wdd-pane-support" type="button" role="tab" aria-controls="wdd-pane-support" aria-selected="false">
                            <span class="wdd-tab-icon" aria-hidden="true"><i class="fa-solid fa-screwdriver-wrench"></i></span>
                            <span class="wdd-tab-label">Website Maintenance and Support After Launch</span>
                        </button>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="tab-content wdd-tabs-content">
                        <div class="tab-pane fade show active" id="wdd-pane-ecommerce" role="tabpanel" aria-labelledby="wdd-tab-ecommerce" tabindex="0">
                            <h2 class="wdd-pane-title">E-commerce Website Development Mumbai: Stores That Turn Visitors Into Orders</h2>
                            <p class="wdd-pane-text">Selling online in India comes with its own quirks. Cash on delivery, pin code checks, GST invoices, return requests over WhatsApp. Our E-commerce Website Development Mumbai team builds stores that handle all of this without making the checkout painful.</p>
                            <p class="wdd-pane-text">What goes into every store we build:</p>
                            <ul class="wdd-list">
                                <li>Fast product and category pages, optimised for Core Web Vitals</li>
                                <li>Indian payment gateways, UPI and COD options</li>
                                <li>Shipping partner integration (Shiprocket, Delhivery and others)</li>
                                <li>GST-ready invoices and order emails</li>
                                <li>Product schema and clean URLs so your products can rank on Google</li>
                                <li>Abandoned cart emails and WhatsApp notifications</li>
                            </ul>
                            <p class="wdd-pane-text">Once the store is live, our <a class="wdd-link" href="ppc-company-mumbai/">PPC team</a> can run Google Shopping and Meta ads to bring in the first wave of buyers.</p>
                        </div>
                        <div class="tab-pane fade" id="wdd-pane-shopify" role="tabpanel" aria-labelledby="wdd-tab-shopify" tabindex="0">
                            <h2 class="wdd-pane-title">Shopify Website Development Company for Growing D2C Brands</h2>
                            <p class="wdd-pane-text">Shopify is often the quickest way for a brand to start selling, and it scales well once orders pick up. As a Shopify Website Development Company, we handle theme setup and customisation, custom sections, app selection, Indian payment and shipping setup, and migrations from WooCommerce or Magento without losing your SEO rankings.</p>
                            <p class="wdd-pane-text">We also clean up slow Shopify stores. Too many apps, heavy images and bloated themes are the usual culprits, and fixing them often lifts both speed and sales. See our full <a class="wdd-link" href="shopify-development.php">Shopify development services</a>.</p>
                        </div>
                        <div class="tab-pane fade" id="wdd-pane-agency" role="tabpanel" aria-labelledby="wdd-tab-agency" tabindex="0">
                            <h2 class="wdd-pane-title">A Website Development Agency in Mumbai That Also Handles Marketing</h2>
                            <p class="wdd-pane-text">A new website with no traffic is a brochure sitting in a drawer. That's why, as a Website Development Agency in Mumbai, we connect the build to what happens after launch:</p>
                            <ul class="wdd-list">
                                <li><a class="wdd-link" href="seo-agency-mumbai/">Search engine optimisation</a> to rank for the terms your customers type</li>
                                <li><a class="wdd-link" href="ppc-company-mumbai/">Google Ads and paid marketing</a> for quick leads while SEO builds up</li>
                                <li><a class="wdd-link" href="social-media-marketing-agency-mumbai/">Social media marketing</a> on Instagram, Facebook and LinkedIn</li>
                                <li><a class="wdd-link" href="content-marketing-company-mumbai/">Content marketing</a> such as blogs, landing pages and guides</li>
                                <li>A complete <a class="wdd-link" href="digital-marketing-agency-mumbai/">digital marketing plan</a> when you want one team to run it all</li>
                            </ul>
                            <p class="wdd-pane-text">Because the same team built the site, there's no back-and-forth about tracking codes, landing pages or page speed. It's all already set up.</p>
                        </div>
                        <div class="tab-pane fade" id="wdd-pane-mumbai" role="tabpanel" aria-labelledby="wdd-tab-mumbai" tabindex="0">
                            <h2 class="wdd-pane-title">Web Development Services Across Mumbai</h2>
                            <p class="wdd-pane-text">We work with businesses all over Mumbai and nearby: Kandivali, Borivali, Malad, Goregaon, Andheri, Bandra, Lower Parel, BKC, Powai, Dadar, Thane, Navi Mumbai and Mira-Bhayandar. We also build sites for clients across India and abroad, with meetings over Zoom or Google Meet.</p>
                        </div>
                        <div class="tab-pane fade" id="wdd-pane-support" role="tabpanel" aria-labelledby="wdd-tab-support" tabindex="0">
                            <h2 class="wdd-pane-title">Website Maintenance and Support After Launch</h2>
                            <p class="wdd-pane-text">Websites need care. Plugins go out of date, content needs changing, and Google keeps moving the goalposts. Our <a class="wdd-link" href="web-app-maintenance">web and app maintenance plans</a> cover updates, backups, security checks, speed fixes and small content edits, so your site keeps working while you run your business.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How to Choose -->
<section class="wdd-check">
    <div class="container">
        <div class="wdd-check-head">
            <h2 class="wdd-check-heading">How to Choose the Best Website Development Company in Mumbai</h2>
            <p class="wdd-check-intro">Mumbai has hundreds of agencies, so picking one can feel like a gamble. Whether you hire us or someone else, these checks will help you find the Best Website Development Company in Mumbai for your needs:</p>
        </div>
        <div class="wdd-check-grid">
            <div class="wdd-check-col">
                <div class="wdd-check-num-box">
                    <div class="wdd-check-num-clip"><span class="wdd-check-num">01</span></div>
                </div>
                <h3 class="wdd-check-title">Look at live work, not just screenshots.</h3>
                <p class="wdd-check-text">Are they fast? Do they work? Browse our <a class="wdd-link" href="portfolios.php">portfolio</a>.</p>
            </div>
            <div class="wdd-check-col">
                <div class="wdd-check-num-box">
                    <div class="wdd-check-num-clip"><span class="wdd-check-num">02</span></div>
                </div>
                <h3 class="wdd-check-title">Ask who owns the code and hosting.</h3>
                <p class="wdd-check-text">It should be you.</p>
            </div>
            <div class="wdd-check-col">
                <div class="wdd-check-num-box">
                    <div class="wdd-check-num-clip"><span class="wdd-check-num">03</span></div>
                </div>
                <h3 class="wdd-check-title">Ask about SEO.</h3>
                <p class="wdd-check-text">If they can't explain how the site will rank, it probably won't.</p>
            </div>
            <div class="wdd-check-col">
                <div class="wdd-check-num-box">
                    <div class="wdd-check-num-clip"><span class="wdd-check-num">04</span></div>
                </div>
                <h3 class="wdd-check-title">Check what happens after launch.</h3>
                <p class="wdd-check-text">Is there a support plan, and what does it cost?</p>
            </div>
            <div class="wdd-check-col">
                <div class="wdd-check-num-box">
                    <div class="wdd-check-num-clip"><span class="wdd-check-num">05</span></div>
                </div>
                <h3 class="wdd-check-title">Get a written scope.</h3>
                <p class="wdd-check-text">Vague quotes lead to surprise bills.</p>
            </div>
            <div class="wdd-check-col">
                <div class="wdd-check-num-box">
                    <div class="wdd-check-num-clip"><span class="wdd-check-num">06</span></div>
                </div>
                <h3 class="wdd-check-title">Meet the team.</h3>
                <p class="wdd-check-text">A short call or office visit tells you a lot. You can meet ours <a class="wdd-link" href="our-team.php">here</a>.</p>
            </div>
        </div>
    </div>
</section>

<!-- Process -->
<section class="services-section wdd-process">
    <div class="container">
        <div class="row g-5 align-items-start">

            <div class="col-lg-4 col-md-12 service-content-sec">
                <hr class="services-rule">
                <h2 class="services-heading">How Our Web Development Process Works</h2>
                <p class="services-desc">
                    Every project with our Web Development Company in Mumbai follows six clear steps, so you always know what's happening and what comes next.
                </p>
            </div>

            <div class="col-lg-8 col-md-12 services-cards-column">
                <div class="row g-4">

                    <div class="col-md-6">
                        <div class="service-card">
                            <div class="service-number">01</div>
                            <div>
                                <h3 class="service-title">Discovery.</h3>
                                <p class="service-text">We talk about your business, customers, competitors and goals. You get a written scope and a fixed quote.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="service-card">
                            <div class="service-number">02</div>
                            <div>
                                <h3 class="service-title">Planning.</h3>
                                <p class="service-text">Sitemap, page structure, keyword plan and content list.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="service-card">
                            <div class="service-number">03</div>
                            <div>
                                <h3 class="service-title">Design.</h3>
                                <p class="service-text">Homepage and key page designs for your review. We revise until you're happy.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="service-card">
                            <div class="service-number">04</div>
                            <div>
                                <h3 class="service-title">Development.</h3>
                                <p class="service-text">We code the site, connect forms, payments and integrations, and add SEO basics.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="service-card">
                            <div class="service-number">05</div>
                            <div>
                                <h3 class="service-title">Testing.</h3>
                                <p class="service-text">Checks on mobile, tablet and desktop, across browsers, plus speed and security tests.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="service-card">
                            <div class="service-number">06</div>
                            <div>
                                <h3 class="service-title">Launch and support.</h3>
                                <p class="service-text">We go live, submit the site to Google Search Console and stay on for fixes and updates.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-sec2 ibt-section-gap">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 faq-img-sec">
                <div class="faq-img2">
                    <img src="assets/images/new/elemets.png" alt="Frequently asked questions illustration" loading="lazy"
                        decoding="async">
                </div>
            </div>
            <div class="col-lg-8">
                <div class="faq-content">
                    <div class="sec-title">
                        <h2 class="title animated-heading">Frequently Asked Questions About Our Web Development Company in Mumbai</h2>
                    </div>
                    <div class="accordion" id="accordionExample">
                        <?php
                        $wddFaqs = [
                            ['How much does it cost to hire a web development company in Mumbai?', 'It depends on the size and features of the site. A simple business website costs far less than a custom e-commerce store or web app. At Technofra, we share a fixed written quote after a short discovery call, so you know the full cost before any work starts.'],
                            ['How long does it take to build a website?', 'A simple business website usually takes a few days to a couple of weeks. Larger custom builds, e-commerce stores and web apps take several weeks or more, depending on features and how quickly content is ready.'],
                            ['Why should I choose Technofra as my Web Development Company in Mumbai?', 'Because you get design, development, hosting, SEO and marketing from one Mumbai-based team with more than 14 years of experience. You own your domain, code and content, and you can meet us at our Kandivali (West) office.'],
                            ['Do you offer custom website development in Mumbai or only templates?', "We do both. For businesses with specific workflows, our Custom Website Development in Mumbai service builds the site from scratch. For simpler needs, a well-built WordPress or Shopify site is often faster and more affordable, and we'll tell you which fits."],
                            ['Are you a Shopify Website Development Company?', 'Yes. We set up new Shopify stores, customise themes, add Indian payment and shipping options, speed up slow stores and migrate stores from WooCommerce or Magento.'],
                            ['Do you build e-commerce websites with Indian payment gateways?', 'Yes. Our E-commerce Website Development Mumbai projects include Razorpay, PayU, UPI and cash on delivery, plus GST-ready invoices and shipping integrations like Shiprocket.'],
                            ['Will my new website be mobile-friendly and SEO-ready?', 'Yes. Every site we build is responsive, tested on real phones and built with clean code, fast load times, proper headings and schema markup. Our SEO team checks it before launch.'],
                            ['Can you redesign my existing website without losing rankings?', "Yes. We map your old URLs, set up 301 redirects, keep your ranking content and check Search Console after launch so you don't lose traffic during the move."],
                            ['What is the difference between a website development company and a web design agency?', 'A design agency mostly handles how the site looks. A Website Development Company in Mumbai like Technofra also builds the working site: code, forms, payments, integrations, hosting and security. We do both, along with SEO and marketing.'],
                            ['How do I find the best website development company in Mumbai?', 'Check their live work on your phone, ask who owns the code and hosting, ask how they handle SEO, and get a written scope and support plan. The Best Website Development Company in Mumbai for you is the one that answers all of these clearly.'],
                            ['Do you work with clients outside Mumbai?', 'Yes. Most of our clients are in Mumbai, Thane and Navi Mumbai, but we also work with businesses across India and overseas through video calls and shared project updates.'],
                            ['Do you provide website maintenance after launch?', 'Yes. Our maintenance plans cover updates, backups, security checks, speed fixes and small content changes, so your site stays healthy without you having to think about it.'],
                        ];
                        foreach ($wddFaqs as $wddI => $wddFaq):
                            $wddN = $wddI + 1;
                            $wddOpen = $wddI === 0;
                            $wddLast = $wddI === count($wddFaqs) - 1; ?>
                            <div class="accordion-item<?php echo $wddLast ? ' mb-0' : ''; ?>">
                                <h3 class="accordion-header" id="wddFaqHead<?php echo $wddN; ?>">
                                    <button class="accordion-button<?php echo $wddOpen ? '' : ' collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#wddFaq<?php echo $wddN; ?>" aria-expanded="<?php echo $wddOpen ? 'true' : 'false'; ?>" aria-controls="wddFaq<?php echo $wddN; ?>">
                                        <?php echo htmlspecialchars($wddFaq[0], ENT_QUOTES, 'UTF-8'); ?>
                                    </button>
                                </h3>
                                <div id="wddFaq<?php echo $wddN; ?>" class="accordion-collapse collapse<?php echo $wddOpen ? ' show' : ''; ?>" aria-labelledby="wddFaqHead<?php echo $wddN; ?>" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <?php echo htmlspecialchars($wddFaq[1], ENT_QUOTES, 'UTF-8'); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$wddFaqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => []];
foreach ($wddFaqs as $wddFaq) {
    $wddFaqSchema['mainEntity'][] = ['@type' => 'Question', 'name' => $wddFaq[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $wddFaq[1]]];
}
?>
<script type="application/ld+json">
    <?php echo json_encode($wddFaqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?>
</script>

<!-- Final CTA -->
<!-- <section class="main-sec3 wdd-cta-sec">
    <div class="about-us-sec6 ibt-section-gap">
        <div class="container">
            <div class="row g-3">
                <div class="col-xl-10 col-lg-12">
                    <div class="about-content6">
                        <div class="sec-title mb-0">
                            <h2 class="title animated-heading">Talk to a Web Development Company in Mumbai Today</h2>
                            <p>Tell us what your business needs, even if you're only at the idea stage. We'll reply with honest next steps and a rough sense of scope. Call <a class="wdd-link" href="tel:+918080803374">+91 8080 80 3374</a>, email <a class="wdd-link" href="mailto:info@technofra.com">info@technofra.com</a>, or send a message through our <a class="wdd-link" href="contact.php">contact page</a>. Prefer WhatsApp? Message the same number.
                            </p>
                            <a class='ibt-btn ibt-btn-outline' href='contact.php' title>
                                <span>Contact Us</span>
                                <i class="icon-arrow-top"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> -->


<!-- adding this for page speed test -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const headings = document.querySelectorAll(
            ".webdev-deferred-headings .title.animated-heading"
        );

        if (!headings.length || !window.gsap || !window.ScrollTrigger) {
            console.warn("Deferred headings: requirements missing");
            return;
        }

        const initialized = new WeakSet();

        function animateHeading(title) {
            if (initialized.has(title)) return;
            initialized.add(title);

            const words = title.textContent.trim().split(/\s+/);

            title.innerHTML = words.map(function(word) {
                const letters = word.split("").map(function(letter) {
                    return '<span class="letter">' + letter + '</span>';
                }).join("");

                return '<span class="word">' + letters + '</span>';
            }).join('<span class="space"> </span>');

            const letters = title.querySelectorAll(".letter");

            gsap.from(letters, {
                y: 40,
                opacity: 0,
                stagger: 0.04,
                duration: 0.9,
                ease: "power3.out",
                delay: 0.3,
                scrollTrigger: {
                    trigger: title,
                    start: "top 85%",
                    once: true
                }
            });

            console.log("Deferred heading initialized:", letters.length);
        }

        if ("IntersectionObserver" in window) {
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (!entry.isIntersecting) return;

                    animateHeading(entry.target);
                    observer.unobserve(entry.target);
                });
            }, {
                rootMargin: "80px 0px",
                threshold: 0
            });

            headings.forEach(function(heading) {
                observer.observe(heading);
            });
        } else {
            headings.forEach(animateHeading);
        }
    });
</script>
<?php include __DIR__ . '/footer.php'; ?>