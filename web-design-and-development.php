<?php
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
            font-size: 40px;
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
                        <p class="paragraph">Before you sign with any partner, ask them to walk you through how the work gets done. A good team should still pick up the phone after the site goes live.
                        </p>
                        <p class="paragraph">That's how we work. Design, development, testing, and support sit with one team, so nobody has to point at someone else when something breaks. Our office is in Kandivali West, which makes meetings easy to set up, whether you'd rather come by or prefer a video call.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="services-section wdd-builds">
    <div class="container">
        <div class="row g-5 align-items-start">

            <div class="col-lg-4 col-md-12 service-content-sec">
                <!-- <hr class="services-rule"> -->
                <h2 class="services-heading">What Our Web Development Company in Mumbai Builds</h2>
                <p class="services-desc">
                    If you run a store, our <a class="wdd-link" href="shopify-development.php">Shopify development page</a> covers that side in more detail. Planning to manage customers from one place later? Our <a class="wdd-link" href="crm-development-company-mumbai/">CRM development team</a> builds that. We also take on <a class="wdd-link" href="app-development">iOS and Android app development</a> when a website needs a companion app.
                </p>
                <p class="services-desc">
                    We would rather do a handful of things well than promise everything. Most clients come to us for one of these:
                </p>
            </div>

            <!-- RIGHT COLUMN -->
            <div class="col-lg-8 col-md-12 services-cards-column">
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
                    <p>A template is fine for a small brochure site. But if you need booking rules, wholesale pricing, or a catalog with thousands of products, a generic theme will start working against you within months. Custom Website Development in Mumbai starts with how your business earns money and how customers actually find you. Only after that do we design the layouts.</p>
                    <p>Before any code gets written, we map the sitemap, page structure, and user journey, and we review it with you. Timelines depend on the project. A simple business website usually takes a few days to a couple of weeks. Custom builds with advanced features often take several weeks or longer, depending on how quickly feedback comes back. If your site needs a fresh look from scratch, our <a class="wdd-link" href="ui-ux-design-services-mumbai/">UI/UX design team</a> usually starts there.</p>
                    <a href="contact.php" class="ibt-btn ibt-btn-outline">
                        <span>Contact Us</span>
                        <i class="icon-arrow-top"></i>
                    </a>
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
                        <button class="wdd-tab-btn active" id="wdd-tab-shopify" data-bs-toggle="pill" data-bs-target="#wdd-pane-shopify" type="button" role="tab" aria-controls="wdd-pane-shopify" aria-selected="true">
                            <span class="wdd-tab-icon" aria-hidden="true"><i class="fa-brands fa-shopify"></i></span>
                            <span class="wdd-tab-label">Shopify Website Development Company for Growing Online Stores</span>
                        </button>
                        <button class="wdd-tab-btn" id="wdd-tab-agency" data-bs-toggle="pill" data-bs-target="#wdd-pane-agency" type="button" role="tab" aria-controls="wdd-pane-agency" aria-selected="false">
                            <span class="wdd-tab-icon" aria-hidden="true"><i class="fa-solid fa-bullhorn"></i></span>
                            <span class="wdd-tab-label">Website Development Agency in Mumbai That Also Handles Marketing</span>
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
                        <div class="tab-pane fade show active" id="wdd-pane-shopify" role="tabpanel" aria-labelledby="wdd-tab-shopify" tabindex="0">
                            <h2 class="wdd-pane-title">Shopify Website Development Company for Growing Online Stores</h2>
                            <p class="wdd-pane-text">If you sell products online, you need a store that's easy to manage, quick on mobile, and simple to check out from. As a Shopify Website Development Company, we set up product pages, collections, and shipping rules. We also connect payments such as Razorpay and build checkout flows that feel natural to a buyer. When a store needs more than Shopify offers, we also build on WooCommerce and WordPress.</p>
                            <p class="wdd-pane-text">Not sure which platform fits? Read our <a class="wdd-link" href="shopify-development.php">Shopify development page</a>, or look at our <a class="wdd-link" href="wordpress.php">WordPress website development service</a> if you want a content-heavy site with a store attached. We'll tell you honestly which one makes sense before you commit.</p>
                        </div>
                        <div class="tab-pane fade" id="wdd-pane-agency" role="tabpanel" aria-labelledby="wdd-tab-agency" tabindex="0">
                            <h2 class="wdd-pane-title">Website Development Agency in Mumbai That Also Handles Marketing</h2>
                            <p class="wdd-pane-text">Some clients come to us as a Website Development Agency in Mumbai for a brand-new build. Others already have a site and need help getting people to it. Either way works.</p>
                            <p class="wdd-pane-text">Our <a class="wdd-link" href="digital-marketing-agency-mumbai/">digital marketing team</a> covers <a class="wdd-link" href="seo-agency-mumbai/">SEO</a>, <a class="wdd-link" href="ppc-company-mumbai/">PPC campaigns</a>, <a class="wdd-link" href="social-media-marketing-agency-mumbai/">social media marketing</a>, and <a class="wdd-link" href="content-marketing-company-mumbai/">content marketing</a>. That way, the traffic you earn after launch has a useful place to land.</p>
                        </div>
                        <div class="tab-pane fade" id="wdd-pane-mumbai" role="tabpanel" aria-labelledby="wdd-tab-mumbai" tabindex="0">
                            <h2 class="wdd-pane-title">Web Development Services Across Mumbai</h2>
                            <p class="wdd-pane-text">Our office is at Office No. 501, 5th Floor, Ghanshyam Enclave, New Link Road, Kandivali (West), Mumbai 400067. If you're in Kandivali, Borivali, Malad, Goregaon, Andheri, or Powai, you're welcome to visit or book an in-person meeting. We also work with clients in other parts of Mumbai and beyond, using calls, video meetings, and shared project updates.</p>
                            <div class="wdd-local-contact">
                                <a class="wdd-local-chip" href="tel:+918080803374"><i class="fa-solid fa-phone" aria-hidden="true"></i><span>Phone: +91 8080 80 3374</span></a>
                                <a class="wdd-local-chip" href="mailto:info@technofra.com"><i class="fa-solid fa-envelope" aria-hidden="true"></i><span>Email: info@technofra.com</span></a>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="wdd-pane-support" role="tabpanel" aria-labelledby="wdd-tab-support" tabindex="0">
                            <h2 class="wdd-pane-title">Website Maintenance and Support After Launch</h2>
                            <p class="wdd-pane-text">A website is never really finished. Plugins need updating, pages slow down over time, and search engines keep changing what they reward. Our <a class="wdd-link" href="web-app-maintenance">web and app maintenance service</a> handles updates, speed improvements, and basic SEO upkeep, so the site you launched keeps working the way you planned. Think of it as having a developer on call without hiring one full time.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- What to Check -->
<section class="wdd-check">
    <div class="container">
        <div class="wdd-check-head">
            <h2 class="wdd-check-heading">What to Check Before You Hire the Best Website Development Company in Mumbai</h2>
            <p class="wdd-check-intro">Plenty of firms claim to be the Best Website Development Company in Mumbai, so the label alone tells you little. Check these five things instead:</p>
        </div>
        <div class="wdd-check-grid">
            <div class="wdd-check-col">
                <div class="wdd-check-num-box">
                    <div class="wdd-check-num-clip"><span class="wdd-check-num">01</span></div>
                </div>
                <h3 class="wdd-check-title">Live work you can test.</h3>
                <p class="wdd-check-text">Ask for links to live sites and open them on your phone. Mockups are easy to polish, but working sites tell you more.</p>
                <span class="wdd-check-icon" aria-hidden="true"><i class="fa-solid fa-display"></i></span>
            </div>
            <div class="wdd-check-col">
                <div class="wdd-check-num-box">
                    <div class="wdd-check-num-clip"><span class="wdd-check-num">02</span></div>
                </div>
                <h3 class="wdd-check-title">A clear process.</h3>
                <p class="wdd-check-text">Ask who designs, who codes, and who tests. If nobody can give you names, that is worth noticing.</p>
                <span class="wdd-check-icon" aria-hidden="true"><i class="fa-solid fa-diagram-project"></i></span>
            </div>
            <div class="wdd-check-col">
                <div class="wdd-check-num-box">
                    <div class="wdd-check-num-clip"><span class="wdd-check-num">03</span></div>
                </div>
                <h3 class="wdd-check-title">Honest timelines.</h3>
                <p class="wdd-check-text">Be wary of anyone who promises a full custom site in a week.</p>
                <span class="wdd-check-icon" aria-hidden="true"><i class="fa-regular fa-clock"></i></span>
            </div>
            <div class="wdd-check-col">
                <div class="wdd-check-num-box">
                    <div class="wdd-check-num-clip"><span class="wdd-check-num">04</span></div>
                </div>
                <h3 class="wdd-check-title">Support after launch.</h3>
                <p class="wdd-check-text">Ask who fixes things when the contact form breaks at 11 pm, and how quickly they respond.</p>
                <span class="wdd-check-icon" aria-hidden="true"><i class="fa-solid fa-headset"></i></span>
            </div>
            <div class="wdd-check-col">
                <div class="wdd-check-num-box">
                    <div class="wdd-check-num-clip"><span class="wdd-check-num">05</span></div>
                </div>
                <h3 class="wdd-check-title">Access to your own accounts.</h3>
                <p class="wdd-check-text">You should hold the logins for your domain, hosting, and admin panel. A developer who won't share them is a warning sign.</p>
                <span class="wdd-check-icon" aria-hidden="true"><i class="fa-solid fa-key"></i></span>
            </div>
        </div>
        <p class="wdd-check-foot">Those are the points we'd like clients to judge us on. Ask for our portfolio and process, and check them against this list.</p>
    </div>
</section>

<!-- Our Technologies -->
<section class="lanuguage-sec tech-stack-v2">
    <div class="tech-stack-decor" aria-hidden="true"></div>
    <div class="container">
        <div class="tech-stack-panel">
            <div class="row align-items-end">
                <div class="col-xl-10 col-lg-12 mx-auto text-center">
                    <div class="sec-title mb-0">
                        <h2 class="title animated-heading tech-stack-title">Our Technology Stack for <span class="highlight">Websites, Stores, and Apps</span></h2>
                        <p class="tech-stack-desc">We choose tools to fit each project rather than forcing one stack onto everything. On the front end we use HTML5, CSS3, JavaScript, React, and Bootstrap. The back end runs on PHP and Laravel, Node.js, and Python. For stores and content sites we work with WordPress, Shopify, and WooCommerce. Data lives in MySQL, MongoDB, PostgreSQL, or Firebase. Designs start in Figma, code is tracked in GitHub, and deployment runs on AWS, Google Cloud, Docker, and cPanel. For mobile apps we use Flutter, Kotlin, and Swift.</p>
                        <!-- <p class="tech-stack-desc">Data lives in MySQL, MongoDB, PostgreSQL, or Firebase. Designs start in Figma, code is tracked in GitHub, and deployment runs on AWS, Google Cloud, Docker, and cPanel. For mobile apps we use Flutter, Kotlin, and Swift.</p> -->
                    </div>
                </div>
            </div>
            <div class="row g-3 tech-stack-grid">
                <div class="col-lg-3 col-md-4 col-sm-6"><a href="javascript:void(0)" title="" class="tech-stack-card"><span class="tech-stack-icon tech-html5"><i class="fab fa-html5"></i></span><span>HTML5</span></a></div>
                <div class="col-lg-3 col-md-4 col-sm-6"><a href="javascript:void(0)" title="" class="tech-stack-card"><span class="tech-stack-icon tech-css3"><i class="fab fa-css3-alt"></i></span><span>CSS3</span></a></div>
                <div class="col-lg-3 col-md-4 col-sm-6"><a href="javascript:void(0)" title="" class="tech-stack-card"><span class="tech-stack-icon tech-js"><i class="fab fa-js-square"></i></span><span>JavaScript</span></a></div>
                <div class="col-lg-3 col-md-4 col-sm-6"><a href="javascript:void(0)" title="" class="tech-stack-card"><span class="tech-stack-icon tech-react"><i class="fab fa-react"></i></span><span>React</span></a></div>
                <div class="col-lg-3 col-md-4 col-sm-6"><a href="javascript:void(0)" title="" class="tech-stack-card"><span class="tech-stack-icon tech-bootstrap"><i class="fab fa-bootstrap"></i></span><span>Bootstrap</span></a></div>
                <div class="col-lg-3 col-md-4 col-sm-6"><a href="javascript:void(0)" title="" class="tech-stack-card"><span class="tech-stack-icon tech-php"><i class="fab fa-php"></i></span><span>PHP</span></a></div>
                <div class="col-lg-3 col-md-4 col-sm-6"><a href="javascript:void(0)" title="" class="tech-stack-card"><span class="tech-stack-icon tech-laravel"><i class="fab fa-laravel"></i></span><span>Laravel</span></a></div>
                <div class="col-lg-3 col-md-4 col-sm-6"><a href="javascript:void(0)" title="" class="tech-stack-card"><span class="tech-stack-icon tech-node"><i class="fab fa-node-js"></i></span><span>Node.js</span></a></div>
                <div class="col-lg-3 col-md-4 col-sm-6"><a href="javascript:void(0)" title="" class="tech-stack-card"><span class="tech-stack-icon tech-python"><i class="fab fa-python"></i></span><span>Python</span></a></div>
                <div class="col-lg-3 col-md-4 col-sm-6"><a href="javascript:void(0)" title="" class="tech-stack-card"><span class="tech-stack-icon tech-flutter"><i class="fas fa-mobile-alt"></i></span><span>Flutter</span></a></div>
                <div class="col-lg-3 col-md-4 col-sm-6"><a href="javascript:void(0)" title="" class="tech-stack-card"><span class="tech-stack-icon tech-kotlin"><i class="fab fa-android"></i></span><span>Kotlin</span></a></div>
                <div class="col-lg-3 col-md-4 col-sm-6"><a href="javascript:void(0)" title="" class="tech-stack-card"><span class="tech-stack-icon tech-swift"><i class="fab fa-apple"></i></span><span>Swift</span></a></div>
                <div class="col-lg-3 col-md-4 col-sm-6"><a href="javascript:void(0)" title="" class="tech-stack-card"><span class="tech-stack-icon tech-mysql"><i class="fas fa-database"></i></span><span>MySQL</span></a></div>
                <div class="col-lg-3 col-md-4 col-sm-6"><a href="javascript:void(0)" title="" class="tech-stack-card"><span class="tech-stack-icon tech-mongo"><i class="fas fa-leaf"></i></span><span>MongoDB</span></a></div>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <a href="javascript:void(0)" title="" class="tech-stack-card">
                        <span class="tech-stack-icon tech-postgres">
                            <img src="./assets/svg/postgresql.svg" alt="PostgreSQL" width="32" height="32">
                        </span>
                        <span>PostgreSQL</span>
                    </a>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6"><a href="javascript:void(0)" title="" class="tech-stack-card"><span class="tech-stack-icon tech-firebase"><i class="fas fa-fire"></i></span><span>Firebase</span></a></div>
                <div class="col-lg-3 col-md-4 col-sm-6"><a href="javascript:void(0)" title="" class="tech-stack-card"><span class="tech-stack-icon tech-wordpress"><i class="fab fa-wordpress"></i></span><span>WordPress</span></a></div>
                <div class="col-lg-3 col-md-4 col-sm-6"><a href="javascript:void(0)" title="" class="tech-stack-card"><span class="tech-stack-icon tech-shopify"><i class="fab fa-shopify"></i></span><span>Shopify</span></a></div>
                <div class="col-lg-3 col-md-4 col-sm-6"><a href="javascript:void(0)" title="" class="tech-stack-card"><span class="tech-stack-icon tech-woocommerce"><i class="fas fa-shopping-bag"></i></span><span>WooCommerce</span></a></div>
                <div class="col-lg-3 col-md-4 col-sm-6"><a href="javascript:void(0)" title="" class="tech-stack-card"><span class="tech-stack-icon tech-github"><i class="fab fa-github"></i></span><span>GitHub</span></a></div>
                <div class="col-lg-3 col-md-4 col-sm-6"><a href="javascript:void(0)" title="" class="tech-stack-card"><span class="tech-stack-icon tech-figma"><i class="fab fa-figma"></i></span><span>Figma</span></a></div>
                <div class="col-lg-3 col-md-4 col-sm-6"><a href="javascript:void(0)" title="" class="tech-stack-card"><span class="tech-stack-icon tech-aws"><i class="fab fa-aws"></i></span><span>AWS</span></a></div>
                <div class="col-lg-3 col-md-4 col-sm-6"><a href="javascript:void(0)" title="" class="tech-stack-card"><span class="tech-stack-icon tech-google"><i class="fab fa-google"></i></span><span>Google Cloud</span></a></div>
                <div class="col-lg-3 col-md-4 col-sm-6"><a href="javascript:void(0)" title="" class="tech-stack-card"><span class="tech-stack-icon tech-docker"><i class="fa-brands fa-docker"></i></span><span>Docker</span></a></div>
                <div class="col-lg-3 col-md-4 col-sm-6"><a href="javascript:void(0)" title="" class="tech-stack-card"><span class="tech-stack-icon tech-cpanel"><i class="fas fa-server"></i></span><span>cPanel</span></a></div>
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
                    Every project follows the same basic path, though the details change with scope:
                </p>
            </div>

            <div class="col-lg-8 col-md-12 services-cards-column">
                <div class="row g-4">

                    <div class="col-md-6">
                        <div class="service-card">
                            <div class="service-number">01</div>
                            <div>
                                <h3 class="service-title">Discovery.</h3>
                                <p class="service-text">We talk through your goals, your customers, and the sites your competitors run.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="service-card">
                            <div class="service-number">02</div>
                            <div>
                                <h3 class="service-title">Planning.</h3>
                                <p class="service-text">We agree on the page list, sitemap, and content needs.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="service-card">
                            <div class="service-number">03</div>
                            <div>
                                <h3 class="service-title">Design.</h3>
                                <p class="service-text">We build layouts and review them with you before development starts.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="service-card">
                            <div class="service-number">04</div>
                            <div>
                                <h3 class="service-title">Development.</h3>
                                <p class="service-text">Front-end and back-end work happen together, with content added as it arrives.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="service-card">
                            <div class="service-number">05</div>
                            <div>
                                <h3 class="service-title">Testing.</h3>
                                <p class="service-text">We check speed, mobile layouts, forms, and checkout before anything goes live.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="service-card">
                            <div class="service-number">06</div>
                            <div>
                                <h3 class="service-title">Launch and support.</h3>
                                <p class="service-text">We go live, then keep the site updated through our <a class="wdd-link" href="web-app-maintenance">web and app maintenance service</a>.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- Portfolio Section -->
<section class="portfolio-section">
    <div class="container-fluid px-4 px-lg-5">

        <!-- HEADER -->
        <div class="row portfolio-header-row wdd-portfolio-head">
            <div class="col-12">
                <h2 class="portfolio-heading">Recent Work From Our Web Development Company in Mumbai</h2>
            </div>
            <div class="col-12">
                <p class="portfolio-desc">
                    Our portfolio currently lists 11 projects. They include e-commerce stores such as ISH International, Aeritx, WOTM, and Sukanya India, a web application called Headquarters, and business websites such as Karan Telecom and Urban Sports. You can browse the full list on our <a class="wdd-link" href="portfolios.php">portfolio page</a>.
                </p>
            </div>
        </div>
        <!-- ROW 1 : scrolls left -> right -->
        <div class="portfolio-row">
            <div class="portfolio-track dir-ltr" id="trackRow1">

                <div class="portfolio-card">
                    <div class="portfolio-thumb"><img src="./assets/images/about/files/ish.jpg" alt="ISH International"></div>
                </div>

                <div class="portfolio-card">
                    <div class="portfolio-thumb"><img src="./assets/images/about/files/aeritx.jpg" alt="Aeritx"></div>
                </div>

                <div class="portfolio-card">
                    <div class="portfolio-thumb"><img src="./assets/images/about/files/karantelecom.jpg" alt="Karan Telecom"></div>
                </div>

                <div class="portfolio-card">
                    <div class="portfolio-thumb"><img src="./assets/images/about/files/urbon.jpg" alt="Urban Sports"></div>
                </div>

                <div class="portfolio-card">
                    <div class="portfolio-thumb"><img src="./assets/images/about/files/vp-son.jpg" alt="VP Son"></div>
                </div>

            </div>
        </div>

        <!-- ROW 2 : scrolls right -> left -->
        <div class="portfolio-row">
            <div class="portfolio-track dir-rtl" id="trackRow2">

                <div class="portfolio-card">
                    <div class="portfolio-thumb"><img src="./assets/images/about/files/link-promotion.jpg" alt="Link Promotion"></div>
                </div>

                <div class="portfolio-card">
                    <div class="portfolio-thumb"><img src="./assets/images/about/files/transhubtech.jpg" alt="Transhubtech"></div>
                </div>

                <div class="portfolio-card">
                    <div class="portfolio-thumb"><img src="./assets/images/about/files/wotm.jpg" alt="WOTM"></div>
                </div>

                <div class="portfolio-card">
                    <div class="portfolio-thumb"><img
                            src="assets/images/about/files/sukanya-320.webp"
                            alt="Sukanya India"
                            loading="lazy"
                            decoding="async"
                            width="320"
                            height="294"></div>
                </div>

                <div class="portfolio-card">
                    <div class="portfolio-thumb"><img src="./assets/images/about/files/headquarter.png" alt="Headquarters"></div>
                </div>

                <div class="portfolio-card">
                    <div class="portfolio-thumb"><img src="./assets/images/about/files/frizcool.png" alt="Frizcool India"></div>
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
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    How much does a website cost in Mumbai?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    Cost depends on the number of pages, the design work, and features such as payments, bookings, or user logins. We don't publish fixed package prices because two businesses rarely need the same thing. Send us your requirements and we'll come back with a clear quote.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    How long does it take to build a website?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    A simple business website usually takes a few days to a couple of weeks. Custom websites with advanced features often take several weeks or longer, depending on how quickly content and feedback come in.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    Will my website be mobile-friendly?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    Yes. Every site we build is responsive, so it adapts to desktop, tablet, and phone screens. Google indexes the mobile version of pages first, so mobile design affects search rankings as well as visitors.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingfour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefour" aria-expanded="false" aria-controls="collapsefour">
                                    Can you redesign my existing website?
                                </button>
                            </h2>
                            <div id="collapsefour" class="accordion-collapse collapse" aria-labelledby="headingfour" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    Yes. We can improve how your site looks, how easy it is to navigate, how fast it loads, how it works on phones, and how many visitors turn into enquiries. Your existing content and core features can stay in place.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFive">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                    What's the difference between a web development company and a web design agency?
                                </button>
                            </h2>
                            <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    A web design agency usually focuses on how a site looks and how it's laid out. A web development company builds the working side too, including code, databases, admin panels, and integrations. Technofra does both, and we also offer SEO and digital marketing, so you don't have to coordinate several vendors.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingSix">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                    Do you build Shopify stores?
                                </button>
                            </h2>
                            <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    Yes. We build Shopify stores with product management, cart, checkout, and payment setup. You can read more on our <a class="wdd-link" href="shopify-development.php">Shopify development page</a>.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingSeven">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                                    Do you offer SEO after the website is built?
                                </button>
                            </h2>
                            <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    Yes. We build sites with clean page structure and fast loading, which gives search engines a solid starting point. For ongoing ranking work, you can add our <a class="wdd-link" href="seo-agency-mumbai/">SEO service</a>.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item mb-0">
                            <h2 class="accordion-header" id="headingEight">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
                                    Do you work with businesses outside Mumbai?
                                </button>
                            </h2>
                            <div id="collapseEight" class="accordion-collapse collapse" aria-labelledby="headingEight" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    Yes. Our office is in Kandivali West, Mumbai, and we also work with clients in other cities through calls, video meetings, and shared updates.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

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

<script>
    // Duplicate each track's cards once so the 50% translateX loop is seamless
    ['trackRow1', 'trackRow2'].forEach(function(id) {
        var track = document.getElementById(id);
        track.innerHTML += track.innerHTML;
    });
</script>

<?php include __DIR__ . '/footer.php'; ?>