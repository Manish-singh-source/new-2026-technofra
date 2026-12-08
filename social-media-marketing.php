<?php
$pageTitle = 'Social Media Marketing Agency in Mumbai | Technofra';
$metaDescription = 'Looking for a social media marketing agency in Mumbai? Technofra offers social media marketing services, strategy, content and reporting. Talk to us today.';
// Target keywords: kept here for reference only, never output to the page (stays private on the server)
$targetKeywords = 'Social media marketing company in Mumbai,Social media marketing services, Social media advertising, Social media marketing company in Mumbai for small business, Instagram marketing services Mumbai, Social media marketing company in Kandivali, Instagram marketing services Kandivali, Shopify development companies, Shopify development services, Shopify website development, shopify web development company, Shopify agency, shopify web development agency, shopify website developer, Shopify ecommerce development';
$bodyClass = 'hero-video-page';
include __DIR__ . '/header.php';
?>

<style>
    :root {
        --smm-primary: #1b3664;
        --smm-primary-dark: #1b3664;
        --smm-text: #25324b;
        --smm-muted: #5f6983;
        --smm-soft: #eef3ff;
        --smm-white: #ffffff;
        --smm-border: rgba(57, 199, 244, 0.14);
        --smm-shadow: 0 30px 60px rgba(27, 54, 100, 0.16);
    }

    .smm-page {
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(circle at 14% 12%, rgba(57, 199, 244, 0.2), transparent 24%),
            radial-gradient(circle at 84% 24%, rgba(196, 213, 255, 0.35), transparent 26%),
            linear-gradient(135deg, #fbfcff 0%, #ffffff 46%, #f6f9ff 100%);
    }

    .smm-page::before,
    .smm-page::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
        z-index: 0;
    }

    .smm-page::before {
        top: 90px;
        right: -120px;
        width: 460px;
        height: 460px;
        background: radial-gradient(circle, rgba(205, 220, 255, 0.6) 0%, rgba(205, 220, 255, 0) 72%);
    }

    .smm-page::after {
        bottom: -120px;
        left: -80px;
        width: 320px;
        height: 320px;
        background: radial-gradient(circle, rgba(57, 199, 244, 0.16) 0%, rgba(57, 199, 244, 0) 74%);
    }

    .smm-hero {
        position: relative;
        z-index: 1;
        padding: 160px 0 0px;
    }

    .smm-hero__row {
        align-items: center;
    }

    @media (min-width: 992px) {
        .smm-hero .container {
            position: relative;
            left: -2rem;
        }
    }

    .smm-hero__content {
        max-width: 620px;
    }

    .smm-hero__badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 10px 18px;
        margin-bottom: 26px;
        border-radius: 999px;
        background: rgba(57, 199, 244, 0.1);
        color: #39c7f4;
        font-size: 14px;
        font-weight: 600;
        box-shadow: 0 14px 34px rgba(57, 199, 244, 0.08);
    }

    .smm-hero__badge::before {
        content: "";
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: var(--smm-primary);
    }

    .smm-hero__title {
        margin: 0 0 22px;
        color: var(--smm-primary-dark);
        font-size: clamp(1.85rem, 3.2vw, 2.65rem);
        line-height: 1.06;
        font-weight: 700;
        letter-spacing: -0.04em;
    }

    .smm-hero__lead {
        margin: 0 0 34px;
        max-width: 540px;
        color: var(--smm-muted);
        font-size: 1.08rem;
        line-height: 1.9;
    }

    .smm-hero__actions {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
    }

    .smm-hero__btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        min-height: 58px;
        padding: 0 26px;
        border-radius: 999px;
        font-size: 1rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.28s ease;
    }

    .smm-hero__btn i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        font-size: 14px;
    }

    .smm-hero__btn--primary {
        background: linear-gradient(135deg, #1b3664 0%, #39c7f4 100%);
        color: var(--smm-white);
        box-shadow: 0 20px 34px rgba(57, 199, 244, 0.22);
    }

    .smm-hero__btn--primary i {
        background: rgba(255, 255, 255, 0.18);
        color: var(--smm-white);
    }

    .smm-hero__btn--secondary {
        background: rgba(255, 255, 255, 0.78);
        border: 1px solid rgba(57, 199, 244, 0.28);
        color: var(--smm-primary);
        box-shadow: 0 16px 30px rgba(27, 54, 100, 0.08);
    }

    .smm-hero__btn--secondary i {
        background: var(--smm-primary);
        color: var(--smm-white);
    }

    .smm-hero__btn:hover {
        color: inherit;
        transform: translateY(-2px);
    }

    .smm-hero__visual {
        position: relative;
        padding-left: 24px;
    }

    .smm-hero__visual-wrap {
        position: relative;
        max-width: 620px;
        margin-left: auto;
    }

    .smm-hero__visual-wrap::before {
        content: "";
        position: absolute;
        inset: 8% 6% 2% 10%;
        border-radius: 42px;
        background:
            radial-gradient(circle at center, rgba(205, 220, 255, 0.58) 0%, rgba(225, 234, 255, 0.38) 45%, rgba(255, 255, 255, 0) 72%);
        z-index: 0;
    }

    .smm-hero__image {
        position: relative;
        z-index: 1;
        width: 100%;
        height: auto;
        display: block;
        object-fit: contain;
        filter: drop-shadow(0 30px 50px rgba(27, 54, 100, 0.16));
    }

    .smm-trusted {
        position: relative;
        z-index: 1;
        padding: 30px 0 34px;
    }

    .smm-trusted__box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 32px;
        padding: 22px 34px;
        border-radius: 22px;
        background: rgba(221, 230, 253, 0.78);
    }

    .smm-trusted__title {
        min-width: 150px;
        margin: 0;
        color: var(--smm-primary-dark);
        font-size: 1rem;
        line-height: 1.45;
        font-weight: 700;
    }

    .smm-trusted__logos {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 28px;
        align-items: center;
        flex: 1;
    }

    .smm-trusted__logo {
        color: #61718f;
        font-size: clamp(1.5rem, 2.4vw, 2.2rem);
        line-height: 1;
        font-weight: 700;
        text-align: center;
        letter-spacing: -0.03em;
        opacity: 0.9;
    }

    .smm-trusted__logo--google {
        font-weight: 500;
    }

    .smm-trusted__logo--microsoft,
    .smm-trusted__logo--airbnb {
        font-size: clamp(1.25rem, 2vw, 1.8rem);
        font-weight: 600;
    }

    .smm-why {
        position: relative;
        z-index: 1;
        padding: 48px 0 96px;
    }

    .smm-why__row {
        align-items: center;
        gap: 0;
    }

    .smm-why__visual {
        position: relative;
        padding-right: 28px;
    }

    .smm-why__visual::before {
        content: "";
        position: absolute;
        top: -28px;
        left: -30px;
        width: 86%;
        height: 112%;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(57, 199, 244, 0.12) 0%, rgba(57, 199, 244, 0) 70%);
        z-index: 0;
    }

    .smm-why__image-wrap {
        position: relative;
        z-index: 1;
        border-radius: 34px;
        overflow: hidden;
        box-shadow: 0 28px 58px rgba(27, 54, 100, 0.14);
        background: linear-gradient(135deg, rgba(57, 199, 244, 0.08), rgba(255, 255, 255, 0.82));
    }

    .smm-why__image {
        width: 100%;
        height: auto;
        display: block;
        object-fit: cover;
    }

    .smm-why__content {
        padding-left: 24px;
    }

    .smm-why__badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 10px 18px;
        margin-bottom: 24px;
        border-radius: 999px;
        background: rgba(57, 199, 244, 0.1);
        color: #39c7f4;
        font-size: 14px;
        font-weight: 600;
    }

    .smm-why__badge::before {
        content: "";
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: var(--smm-primary);
    }

    .smm-why__title {
        margin: 0 0 18px;
        color: var(--smm-primary-dark);
        font-size: clamp(1.8rem, 3.5vw, 3.1rem);
        line-height: 1.14;
        font-weight: 700;
        letter-spacing: -0.04em;
    }

    .smm-why__text {
        margin: 0 0 28px;
        color: var(--smm-muted);
        font-size: 1.06rem;
        line-height: 1.9;
        max-width: 560px;
    }

    .smm-why__list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px 16px;
        margin: 0 0 32px;
        padding: 0;
        list-style: none;
    }

    .smm-why__list li {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 18px;
        border-radius: 999px;
        background: rgba(238, 243, 255, 0.92);
        color: var(--smm-primary-dark);
        font-size: 0.98rem;
        font-weight: 600;
        box-shadow: 0 10px 22px rgba(27, 54, 100, 0.05);
    }

    .smm-why__list li i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: var(--smm-primary-dark);
        color: var(--smm-white);
        font-size: 11px;
        flex-shrink: 0;
    }

    .smm-why__btn {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        min-height: 58px;
        padding: 0 26px;
        border-radius: 999px;
        background: linear-gradient(135deg, #1b3664 0%, #39c7f4 100%);
        color: var(--smm-white);
        font-size: 1rem;
        font-weight: 600;
        text-decoration: none;
        box-shadow: 0 18px 34px rgba(57, 199, 244, 0.2);
        transition: transform 0.28s ease;
    }

    .smm-why__btn i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.18);
        color: var(--smm-white);
        font-size: 14px;
    }

    .smm-why__btn:hover {
        color: var(--smm-white);
        transform: translateY(-2px);
    }

    .smm-services {
        position: relative;
        z-index: 1;
        padding: 50px 0 80px;
    }

    .smm-services::before,
    .smm-services::after {
        content: "";
        position: absolute;
        width: 14px;
        height: 14px;
        border-radius: 4px;
        transform: rotate(45deg);
        opacity: 0.7;
    }

    .smm-services::before {
        top: 42px;
        left: 8%;
        background: linear-gradient(135deg, #ff93c1, #ffb4d4);
    }

    .smm-services::after {
        top: 64px;
        right: 10%;
        background: linear-gradient(135deg, #a8bfff, #d0dcff);
    }

    .smm-services__intro {
        max-width: 780px;
        margin: 0 auto 42px;
        text-align: center;
    }

    .smm-services__title {
        margin: 0 0 14px;
        color: var(--smm-primary-dark);
        font-size: clamp(1.8rem, 3.8vw, 3rem);
        line-height: 1.1;
        font-weight: 700;
        letter-spacing: -0.04em;
    }

    .smm-services__text {
        margin: 0 auto;
        max-width: 720px;
        color: var(--smm-muted);
        font-size: 1.06rem;
        line-height: 1.75;
    }

    .smm-services__grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .smm-services__card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 22px;
        min-height: 202px;
        padding: 28px 24px;
        border-radius: 26px;
        border: 1px solid rgba(57, 199, 244, 0.08);
        box-shadow: 0 18px 40px rgba(27, 54, 100, 0.08);
        overflow: hidden;
    }

    .smm-services__card::before {
        content: "";
        position: absolute;
        width: 140px;
        height: 140px;
        left: -24px;
        bottom: -32px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.34);
        filter: blur(4px);
    }

    .smm-services__card--pink {
        background: linear-gradient(135deg, #ffe8f0 0%, #fff5f8 100%);
    }

    .smm-services__card--violet {
        background: linear-gradient(135deg, #e6edff 0%, #f3f6ff 100%);
    }

    .smm-services__card--yellow {
        background: linear-gradient(135deg, #fff3c9 0%, #fff8e3 100%);
    }

    .smm-services__card--mint {
        background: linear-gradient(135deg, #e4faee 0%, #f2fff7 100%);
    }

    .smm-services__card--peach {
        background: linear-gradient(135deg, #ffe7d9 0%, #fff4ee 100%);
    }

    .smm-services__card--blue {
        background: linear-gradient(135deg, #e5efff 0%, #f2f7ff 100%);
    }

    .smm-services__icon {
        position: relative;
        z-index: 1;
        flex: 0 0 126px;
        width: 126px;
        height: 126px;
        border-radius: 32px;
        background: rgba(255, 255, 255, 0.76);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.7), 0 14px 28px rgba(27, 54, 100, 0.08);
    }

    .smm-services__icon i {
        font-size: 3.1rem;
    }

    .smm-services__card--pink .smm-services__icon i {
        color: #ff5f99;
    }

    .smm-services__card--violet .smm-services__icon i {
        color: #39c7f4;
    }

    .smm-services__card--yellow .smm-services__icon i {
        color: #ffb300;
    }

    .smm-services__card--mint .smm-services__icon i {
        color: #25a76f;
    }

    .smm-services__card--peach .smm-services__icon i {
        color: #ff7c55;
    }

    .smm-services__card--blue .smm-services__icon i {
        color: #39c7f4;
    }

    .smm-services__content {
        position: relative;
        z-index: 1;
    }

    .smm-services__content h3 {
        margin: 0 0 12px;
        color: var(--smm-primary-dark);
        font-size: 1.08rem;
        line-height: 1.35;
        font-weight: 700;
    }

    .smm-services__content p {
        margin: 0;
        color: var(--smm-text);
        font-size: 0.98rem;
        line-height: 1.7;
    }

    .smm-growth {
        position: relative;
        z-index: 1;
        padding: 80px 0 80px;
    }

    .smm-growth__top {
        display: grid;
        grid-template-columns: 0.92fr 1.08fr;
        gap: 44px;
        align-items: start;
        margin-bottom: 34px;
    }

    .smm-growth__content {
        padding-top: 18px;
    }

    .smm-growth__badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 10px 18px;
        margin-bottom: 24px;
        border-radius: 999px;
        background: rgba(57, 199, 244, 0.1);
        color: #39c7f4;
        font-size: 14px;
        font-weight: 600;
    }

    .smm-growth__badge::before {
        content: "";
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: var(--smm-primary);
    }

    .smm-growth__title {
        margin: 0 0 18px;
        color: var(--smm-primary-dark);
        font-size: clamp(1.8rem, 3.7vw, 3rem);
        line-height: 1.08;
        font-weight: 700;
        letter-spacing: -0.04em;
        max-width: 430px;
    }

    .smm-growth__text {
        margin: 0 0 28px;
        max-width: 470px;
        color: var(--smm-muted);
        font-size: 0.97rem;
        line-height: 1.75;
    }

    .smm-growth__btn {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        min-height: 58px;
        padding: 0 24px;
        border-radius: 999px;
        background: linear-gradient(135deg, #1b3664 0%, #39c7f4 100%);
        color: var(--smm-white);
        font-size: 1rem;
        font-weight: 600;
        text-decoration: none;
        box-shadow: 0 18px 34px rgba(57, 199, 244, 0.2);
        transition: transform 0.28s ease;
    }

    .smm-growth__btn i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.18);
        color: var(--smm-white);
        font-size: 14px;
    }

    .smm-growth__btn:hover {
        color: var(--smm-white);
        transform: translateY(-2px);
    }

    .smm-growth__stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        padding-top: 100px;
    }

    .smm-growth__stat {
        display: flex;
        align-items: center;
        gap: 18px;
        min-height: 124px;
        padding: 22px 22px;
        border-radius: 24px;
        background: rgba(245, 248, 255, 0.95);
        border: 1px solid rgba(57, 199, 244, 0.08);
        box-shadow: 0 16px 32px rgba(27, 54, 100, 0.06);
    }

    .smm-growth__stat-icon {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: rgba(57, 199, 244, 0.1);
        color: #39c7f4;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
        text-align: center;
    }

    .smm-growth__stat-icon i {
        display: block;
        line-height: 1;
        width: 1em;
        height: 1em;
        left: 20px;
        position: relative;
        top: 20px;
    }

    .smm-growth__stat strong {
        display: block;
        color: var(--smm-primary-dark);
        font-size: clamp(2rem, 4vw, 2.8rem);
        line-height: 1;
        font-weight: 700;
        letter-spacing: -0.04em;
        margin-bottom: 8px;
    }

    .smm-growth__stat span {
        display: block;
        color: var(--smm-muted);
        font-size: 1rem;
        line-height: 1.5;
    }

    .smm-growth__gallery {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .smm-growth__gallery-card {
        border-radius: 28px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(27, 54, 100, 0.1);
        background: rgba(255, 255, 255, 0.8);
    }

    .smm-growth__gallery-card img {
        width: 100%;
        height: 302px;
        object-fit: cover;
        display: block;
    }

    .smm-faq {
        position: relative;
        z-index: 1;
        padding: 0 0 110px;
    }

    .smm-faq__row {
        align-items: center;
    }

    .smm-faq__visual {
        padding-right: 28px;
    }

    .smm-faq__image-wrap {
        border-radius: 34px;
        overflow: hidden;
        box-shadow: 0 22px 44px rgba(27, 54, 100, 0.1);
        background: rgba(255, 255, 255, 0.85);
    }

    .smm-faq__image {
        width: 100%;
        height: auto;
        display: block;
        object-fit: cover;
    }

    .smm-faq__content {
        padding-left: 18px;
    }

    .smm-faq__badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 9px 18px;
        margin-bottom: 22px;
        border-radius: 999px;
        background: rgba(57, 199, 244, 0.12);
        color: #39c7f4;
        font-size: 14px;
        font-weight: 600;
    }

    .smm-faq__title {
        margin: 0 0 14px;
        color: var(--smm-primary-dark);
        font-size: clamp(2rem, 4vw, 3.15rem);
        line-height: 1.12;
        font-weight: 700;
        letter-spacing: -0.04em;
    }

    .smm-faq__text {
        margin: 0 0 30px;
        color: var(--smm-muted);
        font-size: 1rem;
        line-height: 1.8;
    }

    .smm-faq__text span {
        color: #39c7f4;
        font-weight: 600;
    }

    .smm-faq__list {
        display: grid;
        gap: 14px;
    }

    .smm-faq__item {
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid rgba(57, 199, 244, 0.08);
        border-radius: 20px;
        box-shadow: 0 14px 28px rgba(27, 54, 100, 0.06);
        overflow: hidden;
    }

    .smm-faq__question {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 18px 20px;
    }

    .smm-faq__icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: linear-gradient(135deg, #1b3664 0%, #39c7f4 100%);
        color: var(--smm-white);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .smm-faq__question h3 {
        margin: 0;
        color: var(--smm-primary-dark);
        font-size: 1.02rem;
        line-height: 1.45;
        font-weight: 600;
        flex: 1;
    }

    .smm-faq__toggle {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: rgba(57, 199, 244, 0.12);
        color: #39c7f4;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        flex-shrink: 0;
    }

    .smm-faq__answer {
        padding: 0 20px 18px 70px;
        color: var(--smm-muted);
        font-size: 0.95rem;
        line-height: 1.75;
    }

    .smm-faq__item:not(.is-open) .smm-faq__answer {
        display: none;
    }

    @media (max-width: 1199px) {
        .smm-hero {
            padding: 145px 0 90px;
        }

        .smm-hero__visual {
            padding-left: 0;
        }

        .smm-trusted__box {
            gap: 24px;
            padding: 22px 24px;
        }

        .smm-why__visual {
            padding-right: 0;
        }

        .smm-why__content {
            padding-left: 0;
        }

        .smm-services__grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .smm-services__card {
            min-height: 188px;
            padding: 24px 20px;
        }

        .smm-services__icon {
            flex-basis: 108px;
            width: 108px;
            height: 108px;
        }

        .smm-growth__top {
            grid-template-columns: 1fr;
            gap: 26px;
        }

        .smm-faq__visual {
            padding-right: 0;
        }

        .smm-faq__content {
            padding-left: 0;
        }
    }

    @media (max-width: 991px) {
        .smm-hero {
            padding: 135px 0 80px;
            text-align: center;
        }

        .smm-hero__content {
            margin: 0 auto 42px;
        }

        .smm-hero__lead {
            margin-left: auto;
            margin-right: auto;
        }

        .smm-hero__actions {
            justify-content: center;
        }

        .smm-hero__visual-wrap {
            margin: 0 auto;
            max-width: 540px;
        }

        .smm-trusted {
            padding-top: 10px;
        }

        .smm-trusted__box {
            flex-direction: column;
            text-align: center;
        }

        .smm-trusted__title {
            min-width: 0;
        }

        .smm-trusted__logos {
            width: 100%;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px 16px;
        }

        .smm-why {
            padding: 30px 0 80px;
        }

        .smm-why__row {
            row-gap: 40px;
        }

        .smm-why__visual,
        .smm-why__content {
            text-align: center;
        }

        .smm-why__text {
            margin-left: auto;
            margin-right: auto;
        }

        .smm-why__list {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .smm-services {
            padding: 0 0 90px;
        }

        .smm-services__intro {
            margin-bottom: 34px;
        }

        .smm-services__grid {
            grid-template-columns: 1fr;
        }

        .smm-services__card {
            flex-direction: column;
            align-items: flex-start;
            min-height: auto;
        }

        .smm-services__title,
        .smm-services__content h3,
        .smm-services__content p {
            text-align: center;
        }

        .smm-services__card {
            align-items: center;
            text-align: center;
        }

        .smm-growth {
            padding: 0 0 90px;
        }

        .smm-growth__content {
            text-align: center;
        }

        .smm-growth__text {
            margin-left: auto;
            margin-right: auto;
        }

        .smm-growth__stats {
            grid-template-columns: 1fr;
        }

        .smm-growth__gallery {
            grid-template-columns: 1fr;
        }

        .smm-faq {
            padding: 0 0 90px;
        }

        .smm-faq__row {
            row-gap: 38px;
        }

        .smm-faq__visual,
        .smm-faq__content {
            text-align: center;
        }

        .smm-faq__question {
            text-align: left;
        }

        .smm-faq__answer {
            padding: 0 18px 18px 18px;
            text-align: left;
        }
    }

    @media (max-width: 767px) {
        .smm-hero {
            padding: 120px 0 0px;
        }

        .smm-hero__badge {
            font-size: 12px;
            margin-bottom: 20px;
        }

        .smm-hero__title {
            font-size: clamp(1.65rem, 7vw, 2.25rem);
        }

        .smm-hero__lead {
            font-size: 1rem;
            line-height: 1.8;
        }

        .smm-hero__btn {
            width: 100%;
        }

        .smm-trusted__logos {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .smm-trusted__logo {
            font-size: 1.3rem;
        }

        .smm-why__title {
            font-size: clamp(1.9rem, 7vw, 2.7rem);
        }

        .smm-why__list {
            grid-template-columns: 1fr;
        }

        .smm-why__btn {
            width: 100%;
            justify-content: center;
        }

        .smm-services__title {
            font-size: clamp(1.85rem, 8vw, 2.7rem);
        }

        .smm-services__icon {
            width: 96px;
            height: 96px;
            flex-basis: 96px;
        }

        .smm-services__icon i {
            font-size: 2.4rem;
        }

        .smm-growth__title {
            font-size: clamp(1.9rem, 8vw, 2.8rem);
        }

        .smm-growth__stat {
            min-height: auto;
            padding: 20px 18px;
        }

        .smm-growth__gallery-card img {
            height: 260px;
        }

        .smm-growth__btn {
            width: 100%;
            justify-content: center;
        }

        .smm-faq__title {
            font-size: clamp(1.8rem, 8vw, 2.5rem);
        }

        .smm-faq__question {
            padding: 16px 16px;
            gap: 12px;
        }

        .smm-faq__question h3 {
            font-size: 0.95rem;
        }

        .smm-hero__visual-wrap::before {
            inset: 10% 2% 3% 2%;
        }
    }

    /* Single-column list for longer list items */
    .smm-why__list--stacked {
        grid-template-columns: 1fr;
    }

    .smm-why__list--stacked li {
        align-items: flex-start;
        border-radius: 18px;
    }

    .smm-why__list--stacked li i {
        margin-top: 2px;
    }

    .smm-why__title.smm-why__title--sm {
        font-size: clamp(1.6rem, 2.6vw, 2.4rem);
    }

    .smm-why__head {
        max-width: 900px;
        margin: 0 auto 40px;
        text-align: center;
    }

    .smm-why__head .smm-why__text {
        max-width: 760px;
        margin: 0 auto;
    }

    .smm-services__title.smm-services__title--oneline {
        font-size: clamp(1.7rem, 3vw, 2.4rem);
    }

    @media (min-width: 992px) {
        .smm-services__title.smm-services__title--oneline {
            white-space: nowrap;
        }
    }

    .smm-services__title.smm-services__title--sm {
        font-size: clamp(1.7rem, 3vw, 2.4rem);
    }

    /* "Why Brands Choose Technofra": six items in three columns */
    .smm-choose {
        position: relative;
        z-index: 1;
        padding: 20px 0 96px;
    }

    .smm-choose__strip {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        background: var(--smm-white);
        border: 1px solid rgba(57, 199, 244, 0.08);
        border-radius: 28px;
        box-shadow: 0 18px 40px rgba(27, 54, 100, 0.08);
        overflow: hidden;
    }

    .smm-choose__item:nth-child(3n + 1) {
        border-left: 0;
    }

    .smm-choose__item {
        padding: 34px 22px;
        text-align: center;
    }

    .smm-choose__item+.smm-choose__item {
        border-left: 1px solid rgba(57, 199, 244, 0.12);
    }

    .smm-choose__icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        margin-bottom: 16px;
        border-radius: 18px;
        background: rgba(57, 199, 244, 0.1);
        color: #39c7f4;
        font-size: 1.4rem;
    }

    .smm-choose__item p {
        margin: 0;
        color: var(--smm-primary-dark);
        font-size: 0.98rem;
        font-weight: 600;
        line-height: 1.55;
    }

    .smm-choose__cta {
        margin-top: 36px;
        text-align: center;
    }

    @media (max-width: 991px) {
        .smm-choose {
            padding: 0 0 80px;
        }

        .smm-choose__strip {
            grid-template-columns: 1fr;
        }

        .smm-choose__item {
            padding: 24px 22px;
        }

        .smm-choose__item+.smm-choose__item {
            border-left: 0;
            border-top: 1px solid rgba(57, 199, 244, 0.12);
        }
    }

    @media (max-width: 767px) {
        .smm-choose__cta .smm-why__btn {
            width: 100%;
            justify-content: center;
        }
    }

    /* Two side-by-side cards with the icon on top */
    .smm-services__grid--two {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .smm-services__card--stack {
        flex-direction: column;
        align-items: flex-start;
        min-height: 0;
    }

    .smm-services__card--stack .smm-services__icon {
        flex: 0 0 auto;
        width: 84px;
        height: 84px;
        border-radius: 24px;
    }

    .smm-services__card--stack .smm-services__icon i {
        font-size: 2.2rem;
    }

    @media (max-width: 991px) {
        .smm-services__grid--two {
            grid-template-columns: 1fr;
        }

        .smm-services__card--stack {
            align-items: center;
        }
    }

    /* "Our Social Media Marketing Services" cards: small icon beside the title, centred description */
    .smm-services__grid--inline {
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }

    .smm-services__grid--inline .smm-services__card {
        align-items: flex-start;
        min-height: 0;
    }

    .smm-services__grid--inline .smm-services__content {
        width: 100%;
    }

    .smm-services__grid--inline .smm-services__head {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 12px;
    }

    .smm-services__grid--inline .smm-services__icon {
        flex: 0 0 52px;
        width: 52px;
        height: 52px;
        border-radius: 16px;
    }

    .smm-services__grid--inline .smm-services__icon i {
        font-size: 1.35rem;
    }

    .smm-services__grid--inline .smm-services__content h3 {
        margin: 0;
        text-align: left;
    }

    .smm-services__grid--inline .smm-services__content p {
        text-align: center;
    }

    @media (max-width: 1199px) {
        .smm-services__grid--inline {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 767px) {
        .smm-services__grid--inline {
            grid-template-columns: 1fr;
        }
    }

    /* "How Our ... Works": centre the cards on the last row */
    @media (min-width: 1200px) {
        .smm-services__grid--center-last {
            grid-template-columns: repeat(6, minmax(0, 1fr));
        }

        .smm-services__grid--center-last>.smm-services__card {
            grid-column: span 2;
        }

        .smm-services__grid--center-last>.smm-services__card:nth-child(4) {
            grid-column: 2 / span 2;
        }
    }

    @media (min-width: 992px) and (max-width: 1199px) {
        .smm-services__grid--center-last>.smm-services__card:last-child {
            grid-column: 1 / -1;
            justify-self: center;
            width: calc(50% - 9px);
        }
    }

    /* FAQ: centred heading, image in the middle, questions on both sides */
    .smm-faq__title--center {
        margin-bottom: 40px;
        text-align: center;
    }

    .smm-faq__title.smm-faq__title--center {
        font-size: clamp(1.7rem, 3vw, 2.4rem);
    }

    .smm-faq__row--split {
        align-items: flex-start;
        row-gap: 18px;
    }

    .smm-faq__row--split .smm-faq__image-wrap {
        max-width: 560px;
        margin: 0 auto;
    }

    .smm-faq__row--split .smm-faq__answer {
        padding-left: 20px;
    }

    .smm-faq__actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 16px;
        margin-top: 10px;
    }

    .smm-faq__actions a {
        color: #39c7f4;
        font-weight: 600;
        text-decoration: none;
    }

    .smm-faq__actions a:hover {
        text-decoration: underline;
    }

    @media (max-width: 991px) {
        .smm-faq__row--split .smm-faq__image-wrap {
            margin-bottom: 16px;
        }
    }

    .smm-hero__actions--center {
        justify-content: center;
        margin-top: 28px;
    }

    h3 {
        letter-spacing: normal;
    }

    @media (max-width: 425px) {
        .smm-growth__stats {
            padding-top: 0px;
        }
    }

    .smm-added-content {
        position: relative;
        z-index: 1;
        padding: 0 0 80px;
    }

    .smm-added-content__stack {
        display: grid;
        gap: 24px;
    }

    .smm-added-content__panel {
        position: relative;
        padding: clamp(24px, 3.2vw, 40px);
        overflow: hidden;
        border: 1px solid rgba(57, 199, 244, 0.1);
        border-radius: 28px;
        box-shadow: 0 18px 40px rgba(27, 54, 100, 0.07);
    }

    .smm-added-content__panel::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #1b3664, #39c7f4);
    }

    .smm-added-content__panel--pink {
        border-color: rgba(235, 82, 143, 0.16);
        background: linear-gradient(135deg, #fff0f6 0%, #fffafd 55%, #fff4f8 100%);
        box-shadow: 0 22px 50px rgba(173, 67, 117, 0.1);
    }

    .smm-added-content__panel--pink::before {
        height: 5px;
        background: linear-gradient(90deg, #f14f91, #ff8a63, #39c7f4);
    }

    .smm-added-content__panel--pink::after {
        content: "";
        position: absolute;
        top: -150px;
        right: -100px;
        width: 340px;
        height: 340px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 112, 167, 0.13), rgba(255, 112, 167, 0));
        pointer-events: none;
    }

    .smm-added-content__panel--pink > * {
        position: relative;
        z-index: 1;
    }

    .smm-added-content__panel--pink h2::after {
        content: "";
        display: block;
        width: 76px;
        height: 4px;
        margin-top: 15px;
        border-radius: 999px;
        background: linear-gradient(90deg, #f14f91, #ff9b72);
    }

    .smm-added-content__panel--pink .smm-added-content__list li {
        border-color: rgba(235, 82, 143, 0.12);
        background: rgba(255, 255, 255, 0.88);
        box-shadow: 0 8px 20px rgba(173, 67, 117, 0.045);
        transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
    }

    .smm-added-content__panel--pink .smm-added-content__list li:hover {
        transform: translateY(-3px);
        border-color: rgba(235, 82, 143, 0.3);
        box-shadow: 0 14px 26px rgba(173, 67, 117, 0.1);
    }

    .smm-added-content__panel--pink .smm-added-content__list li::before {
        background: linear-gradient(135deg, #f14f91, #ff9b72);
        box-shadow: 0 0 0 5px rgba(241, 79, 145, 0.1);
    }

    .smm-added-content__panel--pink > p:last-child {
        padding: 16px 18px;
        border-left: 3px solid #f14f91;
        border-radius: 0 14px 14px 0;
        background: rgba(255, 255, 255, 0.68);
    }

    .smm-added-content__panel--blue {
        background: linear-gradient(135deg, #e5efff 0%, #f2f7ff 100%);
    }

    .smm-added-content__panel h2 {
        margin: 0 0 18px;
        color: var(--smm-primary-dark);
        font-size: clamp(1.55rem, 3vw, 2.25rem);
        line-height: 1.2;
        font-weight: 700;
        letter-spacing: -0.035em;
    }

    .smm-added-content__panel p {
        margin: 0 0 18px;
        color: var(--smm-muted);
        font-size: 1rem;
        line-height: 1.8;
    }

    .smm-added-content__panel p:last-child {
        margin-bottom: 0;
    }

    .smm-added-content__panel a {
        color: #168ac6;
        font-weight: 600;
        text-decoration: underline;
        text-underline-offset: 3px;
    }

    .smm-added-content__panel a:hover {
        color: var(--smm-primary-dark);
    }

    .smm-added-content__list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin: 18px 0 22px;
        padding: 0;
        list-style: none;
    }

    .smm-added-content__list li {
        position: relative;
        padding: 14px 16px 14px 38px;
        border: 1px solid rgba(57, 199, 244, 0.1);
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.78);
        color: var(--smm-text);
        font-size: 0.96rem;
        line-height: 1.65;
    }

    .smm-added-content__list li::before {
        content: "";
        position: absolute;
        top: 23px;
        left: 18px;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #39c7f4;
    }

    @media (max-width: 767px) {
        .smm-added-content__list {
            grid-template-columns: 1fr;
        }
    }

    /* =========================================
       SMM FEATURE PANELS - PREMIUM DESIGN
       Only Instagram and Paid Social Media
    ========================================= */

    .smm-added-content {
        padding: 0 0 80px;
    }

    .smm-added-content .smm-added-content__stack {
        max-width: 1200px;
        display: grid;
        gap: 32px;
    }

    /* Main panels */

    .smm-added-content .smm-added-content__panel {
        padding: clamp(24px, 3.5vw, 40px);
        border-radius: 28px;
        overflow: hidden;
        box-shadow: 0 18px 45px rgba(27, 54, 100, 0.07);
    }

    /* Instagram panel colours */

    .smm-added-content .smm-added-content__panel--pink {
        --feature-accent: #f14f91;
        --feature-soft: #ffe3ed;
        --feature-border: rgba(241, 79, 145, 0.14);

        background: linear-gradient(
            135deg,
            #fff0f6 0%,
            #fffafd 55%,
            #fff4f8 100%
        );
    }

    /* Paid advertising panel colours */

    .smm-added-content .smm-added-content__panel--blue {
        --feature-accent: #168ac6;
        --feature-soft: #dff4ff;
        --feature-border: rgba(57, 199, 244, 0.18);

        background: linear-gradient(
            135deg,
            #e5efff 0%,
            #f7fbff 60%,
            #edf6ff 100%
        );
    }

    /* Top section: content and image */

    .smm-added-content .smm-feature__top {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        grid-template-areas: "intro visual";
        align-items: center;
        gap: 36px;
        margin-bottom: 28px;
        position: relative;
        z-index: 1;
    }

    /* Reverse layout for paid advertising */

    .smm-added-content .smm-feature__top--reverse {
        grid-template-columns: 1fr 1.2fr;
        grid-template-areas: "visual intro";
    }

    .smm-added-content .smm-feature__intro {
        grid-area: intro;
        min-width: 0;
    }

    .smm-added-content .smm-feature__visual {
        grid-area: visual;
        min-width: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Heading styling */

    .smm-added-content .smm-feature__intro h2 {
        color: #1b3664;
        font-size: clamp(1.6rem, 2.6vw, 2.2rem);
        line-height: 1.25;
        letter-spacing: -0.035em;
        font-weight: 700;
        margin: 0 0 18px;
    }

    /* Accent line below both headings */

    .smm-added-content .smm-feature__intro h2::after {
        content: "";
        display: block;
        width: 70px;
        height: 4px;
        margin-top: 16px;
        border-radius: 10px;
        background: var(--feature-accent);
    }

    /* Introduction paragraph */

    .smm-added-content .smm-feature__intro p {
        font-size: 1rem;
        line-height: 1.85;
        color: #5f6983;
        margin: 0;
    }

    /* Feature images */

    .smm-added-content .smm-feature__visual img {
        display: block;
        width: 100%;
        max-width: 537px;
        height: auto;
        object-fit: contain;
        border-radius: 20px;
    }

    /* Text above service cards */

    .smm-added-content .smm-feature__label {
        font-size: 1rem;
        line-height: 1.6;
        font-weight: 600;
        color: #1b3664;
        margin: 0 0 18px;
    }

    /* Two-column service grid */

    .smm-added-content .smm-added-content__list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        list-style: none;
        padding: 0;
        margin: 0 0 28px;
        position: relative;
        z-index: 1;
    }

    /* Individual service cards */

    .smm-added-content .smm-added-content__list li {
        display: flex;
        align-items: center;
        gap: 14px;

        min-height: 88px;
        padding: 16px 18px;

        background: rgba(255, 255, 255, 0.92);
        border: 1px solid var(--feature-border);
        border-radius: 16px;

        color: #25324b;
        font-size: 0.96rem;
        line-height: 1.65;

        box-shadow: 0 6px 18px rgba(27, 54, 100, 0.035);

        transition:
            transform 0.25s ease,
            box-shadow 0.25s ease,
            border-color 0.25s ease;
    }

    /* Remove existing bullet dots */

    .smm-added-content .smm-added-content__list li::before {
        display: none;
    }

    /* Font Awesome icons */

    .smm-added-content .smm-added-content__list li i {
        display: inline-flex;
        align-items: center;
        justify-content: center;

        flex: 0 0 44px;
        width: 44px;
        height: 44px;

        border-radius: 12px;
        background: var(--feature-soft);
        color: var(--feature-accent);
        font-size: 18px;
    }

    /* List text */

    .smm-added-content .smm-added-content__list li span {
        flex: 1;
        min-width: 0;
    }

    /* Card hover effect */

    .smm-added-content .smm-added-content__list li:hover {
        transform: translateY(-4px);
        border-color: var(--feature-accent);
        box-shadow: 0 12px 26px rgba(27, 54, 100, 0.09);
    }

    /* Closing paragraph */

    .smm-added-content .smm-added-content__panel > p.smm-feature__note {
        padding: 18px 22px;
        margin: 0;
        border-left: 3px solid var(--feature-accent);
        border-radius: 0 14px 14px 0;
        background: rgba(255, 255, 255, 0.75);
        color: #5f6983;
        font-size: 0.96rem;
        line-height: 1.8;
    }

    /* Existing internal link */

    .smm-added-content .smm-feature__note a {
        color: #168ac6;
        font-weight: 600;
        text-decoration: underline;
        text-underline-offset: 3px;
    }

    /* =========================================
       TABLET RESPONSIVE
    ========================================= */

    @media (max-width: 991px) {

        .smm-added-content .smm-feature__top,
        .smm-added-content .smm-feature__top--reverse {
            grid-template-columns: 1fr;
            grid-template-areas:
                "intro"
                "visual";
            gap: 24px;
        }

        .smm-added-content .smm-feature__visual img {
            max-width: 440px;
        }

        .smm-added-content .smm-added-content__panel {
            padding: 28px;
        }

    }

    /* =========================================
       MOBILE RESPONSIVE
    ========================================= */

    @media (max-width: 767px) {

        .smm-added-content {
            padding-bottom: 60px;
        }

        .smm-added-content .smm-added-content__stack {
            gap: 24px;
        }

        .smm-added-content .smm-added-content__panel {
            padding: 22px 18px;
            border-radius: 20px;
        }

        .smm-added-content .smm-feature__intro h2 {
            font-size: 1.55rem;
        }

        .smm-added-content .smm-feature__intro p {
            font-size: 0.95rem;
        }

        .smm-added-content .smm-feature__top {
            gap: 20px;
            margin-bottom: 24px;
        }

        .smm-added-content .smm-added-content__list {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .smm-added-content .smm-added-content__list li {
            min-height: auto;
            padding: 14px;
            gap: 12px;
            font-size: 0.92rem;
        }

        .smm-added-content .smm-added-content__list li i {
            flex-basis: 40px;
            width: 40px;
            height: 40px;
            font-size: 16px;
        }

        .smm-added-content .smm-feature__note {
            font-size: 0.92rem;
        }
    }

    /* Respect reduced-motion preferences */

    @media (prefers-reduced-motion: reduce) {

        .smm-added-content .smm-added-content__list li {
            transition: none;
        }

        .smm-added-content .smm-added-content__list li:hover {
            transform: none;
        }
    }

    /* =========================================
       SOCIAL MEDIA SERVICES - EQUAL HEIGHT
       READ MORE / READ LESS
    ========================================= */

    .smm-services__grid--inline {
        grid-auto-rows: 1fr;
        align-items: stretch;
    }

    /* Equal height for all eight cards */

    .smm-services__grid--inline .smm-services__card {
        height: 100%;
        min-height: 310px;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
    }

    /* Card content */

    .smm-services__grid--inline .smm-services__content {
        display: flex;
        flex-direction: column;
        width: 100%;
        height: 100%;
        min-height: 0;
    }

    /* Equal heading space */

    .smm-services__grid--inline .smm-services__head {
        min-height: 52px;
        margin-bottom: 14px;
    }

    /* Limit all card copy together to six lines */

    .smm-services__grid--inline .smm-service-description {
        max-height: 10.2em;
        overflow: hidden;
        line-height: 1.7;
    }

    .smm-services__grid--inline .smm-service-description p {
        display: block;
        overflow: visible;
        line-height: inherit;
        margin: 0;
        max-height: none;
    }

    /* Expanded content - keep same card height */

    .smm-services__grid--inline
    .smm-service-description.is-expanded {
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: #39c7f4 transparent;
    }

    /* Read More button */

    .smm-services__grid--inline .smm-read-more {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        width: fit-content;
        margin: 12px auto 0;
        padding: 4px 0;

        -webkit-appearance: none;
        appearance: none;
        border: none;
        background: transparent;
        box-shadow: none;
        color: #168ac6;

        font-family: inherit;
        font-size: 0.9rem;
        font-weight: 600;
        line-height: 1.5;
        cursor: pointer;
        text-decoration: none;

        transition: color 0.25s ease, transform 0.25s ease;
    }

    .smm-services__grid--inline .smm-read-more::after {
        content: "";
        width: 7px;
        height: 7px;
        border-right: 2px solid currentColor;
        border-bottom: 2px solid currentColor;
        transform: rotate(45deg) translateY(-2px);
        transition: transform 0.25s ease;
    }

    .smm-services__grid--inline .smm-read-more:hover {
        color: #1b3664;
        text-decoration: underline;
        text-underline-offset: 4px;
    }

    .smm-services__grid--inline .smm-read-more[aria-expanded="true"]::after {
        transform: rotate(225deg) translateY(-2px);
    }

    .smm-services__grid--inline .smm-read-more:focus {
        outline: none;
    }

    .smm-services__grid--inline .smm-read-more:focus-visible {
        text-decoration: underline;
        text-decoration-color: #1b3664;
        text-decoration-thickness: 2px;
        text-underline-offset: 4px;
    }

    /* Hide button when content is short */

    .smm-services__grid--inline .smm-read-more[hidden] {
        display: none;
    }

    /* Tablet */

    @media (max-width: 1199px) {

        .smm-services__grid--inline .smm-services__card {
            min-height: 290px;
        }

    }

    /* Mobile */

    @media (max-width: 767px) {

        .smm-services__grid--inline .smm-services__card {
            min-height: 280px;
        }

        .smm-services__grid--inline .smm-services__head {
            min-height: 52px;
        }

    }

</style>

<main class="smm-page">
    <section class="smm-hero">
        <div class="container">
            <div class="row smm-hero__row">
                <div class="col-lg-6">
                    <div class="smm-hero__content">
                        <h1 class="smm-hero__title">Social Media Marketing Agency in Mumbai</h1>
                        <p class="smm-hero__lead">
                            If you run a business in Mumbai, you already know that having an Instagram or LinkedIn page is not the same as getting customers from it. Posting without a plan usually earns a few likes and very few enquiries. Technofra is a social media marketing agency in Mumbai that helps brands plan, create and manage content people actually stop to read.  Our social media marketing services cover strategy, design, reels, Instagram growth, paid social media advertising and honest monthly reporting, so your social pages start working like a real part of your business.

                        </p>
                        <div class="smm-hero__actions">
                            <a class="smm-hero__btn smm-hero__btn--primary" href="enquirynow.php">
                                Get a free consultation
                                <i class="fas fa-arrow-right"></i>
                            </a>
                            <a class="smm-hero__btn smm-hero__btn--secondary" href="contact.php">
                                Contact Now
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="smm-hero__visual">
                        <div class="smm-hero__visual-wrap">
                            <img
                                src="assets/images/new/smmbanner.webp"
                                srcset="assets/images/new/smmbanner-640.webp 640w,
                                        assets/images/new/smmbanner-768.webp 768w,
                                        assets/images/new/smmbanner.webp 1024w"
                                sizes="(max-width: 767px) 100vw, 620px"
                                alt="Social media marketing hero placeholder"
                                class="smm-hero__image"
                                loading="eager"
                                fetchpriority="high">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="smm-why">
        <div class="container">
            <div class="row smm-why__row">
                <div class="col-lg-6">
                    <div class="smm-why__visual">
                        <div class="smm-why__image-wrap">
                            <img src="assets/images/new/smmabout.webp" alt="Social media strategy placeholder" class="smm-why__image" loading="lazy" decoding="async">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="smm-why__content">
                        <h2 class="smm-why__title smm-why__title--sm">Why Mumbai Brands Need a Social Media Marketing Agency</h2>
                        <p class="smm-why__text">Mumbai is one of the busiest and most competitive markets in India. Your customers scroll past hundreds of posts every day, and they decide in a second or two whether your brand deserves another look. A good social media marketing agency helps you get that second look. Instead of guessing what to post, you get a clear brand voice, a content calendar and creatives that match how you want to be seen. Instead of hoping for reach, you get a plan tied to goals you care about, like more enquiries, more walk-ins or more online orders.

                        <p class="smm-why__text">We work with startups, local businesses and growing companies that want steady results, not one lucky viral post followed by months of silence.</p>
                        <a class="smm-why__btn" href="enquirynow.php">
                            Enquire Now
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="smm-services">
        <div class="container">
            <div class="smm-services__intro">
                <h2 class="smm-services__title smm-services__title--oneline">Our Social Media Marketing Services</h2>
            </div>
            <div class="smm-services__grid smm-services__grid--inline">
                <article class="smm-services__card smm-services__card--pink">
                    <div class="smm-services__content">
                        <div class="smm-services__head">
                            <div class="smm-services__icon"><i class="fas fa-calendar-check"></i></div>
                            <h3>Social Media Strategy and Planning</h3>
                        </div>
                        <p>Our social media marketingOur social media marketing services are built around what small and mid-sized businesses really need: a plan, good content, the right platforms and reporting you can understand without a dictionary.</p>
                        <p>Everything starts here. We learn about your business, your audience and your competitors, then build a plan with content themes, posting schedules and clear goals.</p>
                    </div>
                </article>
                <article class="smm-services__card smm-services__card--violet">
                    <div class="smm-services__content">
                        <div class="smm-services__head">
                            <div class="smm-services__icon"><i class="fas fa-images"></i></div>
                            <h3>Creative Post Design</h3>
                        </div>
                        <p>People notice design before they read a single word. Our team creates clean, on-brand posts, carousels and stories that look consistent across every platform. If you are still building your brand look, our branding team at Mark Identitiez and our UI/UX design service can help you get the visuals right first.</p>
                    </div>
                </article>
                <article class="smm-services__card smm-services__card--yellow">
                    <div class="smm-services__content">
                        <div class="smm-services__head">
                            <div class="smm-services__icon"><i class="fas fa-mobile-alt"></i></div>
                            <h3>Instagram Marketing</h3>
                        </div>
                        <p>Reels, stories, carousels, highlights and DMs, all planned to grow a following that actually buys from you. More on this below.
                         </p>
                    </div>
                </article>

                 <article class="smm-services__card smm-services__card--yellow">
                    <div class="smm-services__content">
                        <div class="smm-services__head">
                            <div class="smm-services__icon"><i class="fas fa-mobile-alt"></i></div>
                            <h3>Facebook Marketing</h3>
                        </div>
                        <p>Facebook still works well for local reach, community groups and an older audience. We manage your page, run campaigns and reply to comments and messages on time.

                         </p>
                    </div>
                </article>

                <article class="smm-services__card smm-services__card--mint">
                    <div class="smm-services__content">
                        <div class="smm-services__head">
                            <div class="smm-services__icon"><i class="fab fa-linkedin-in"></i></div>
                            <h3>LinkedIn Brand Marketing</h3>
                        </div>
                        <p> For service companies, consultants and B2B brands, LinkedIn is where serious buyers spend their time. We help you build a professional presence for both your company page and your leadership team, share useful posts and connect with decision makers.</p>
                    </div>
                </article>
                <article class="smm-services__card smm-services__card--peach">
                    <div class="smm-services__content">
                        <div class="smm-services__head">
                            <div class="smm-services__icon"><i class="fas fa-photo-video"></i></div>
                            <h3>Reels and Short Video Ideas</h3>
                        </div>
                        <p>Short videos get noticed. We plan reel ideas, opening hooks, scripts and formats that suit your brand, so you are never stuck wondering what to shoot next.</p>
                    </div>
                </article>

                <article class="smm-services__card smm-services__card--peach">
                    <div class="smm-services__content">
                        <div class="smm-services__head">
                            <div class="smm-services__icon"><i class="fas fa-photo-video"></i></div>
                            <h3>Paid Social Media Advertising</h3>
                        </div>
                        <p>Targeted ad campaigns on Instagram, Facebook and LinkedIn that put your best content in front of people who are ready to buy.</p>
                    </div>
                </article>

                <article class="smm-services__card smm-services__card--blue">
                    <div class="smm-services__content">
                        <div class="smm-services__head">
                            <div class="smm-services__icon"><i class="fas fa-chart-pie"></i></div>
                            <h3>Analytics and Reporting</h3>
                        </div>
                        <p>You should always know what your money is doing. Every month we share a simple report on reach, engagement, enquiries and what worked, along with what we plan to improve next.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="smm-services">
        <div class="container">
            <div class="smm-services__intro">
                <h2 class="smm-services__title smm-services__title--sm">How Our Social Media Marketing Agency Works</h2>
                <p class="smm-services__text">We keep the process simple and transparent.</p>
            </div>
            <div class="smm-services__grid smm-services__grid--center-last">
                <article class="smm-services__card smm-services__card--pink">
                    <div class="smm-services__icon"><i class="fas fa-search"></i></div>
                    <div class="smm-services__content">
                        <h3>Discovery</h3>
                        <p>We understand your business, your customers and your goals.</p>
                    </div>
                </article>
                <article class="smm-services__card smm-services__card--violet">
                    <div class="smm-services__icon"><i class="fas fa-lightbulb"></i></div>
                    <div class="smm-services__content">
                        <h3>Strategy</h3>
                        <p>We build your social media strategy and planning document, including platforms, themes and a monthly calendar.</p>
                    </div>
                </article>
                <article class="smm-services__card smm-services__card--yellow">
                    <div class="smm-services__icon"><i class="fas fa-pen-nib"></i></div>
                    <div class="smm-services__content">
                        <h3>Content creation</h3>
                        <p>Our designers and writers create posts, captions, reels ideas and campaign creatives.</p>
                    </div>
                </article>
                <article class="smm-services__card smm-services__card--mint">
                    <div class="smm-services__icon"><i class="fas fa-paper-plane"></i></div>
                    <div class="smm-services__content">
                        <h3>Publishing and engagement</h3>
                        <p>We post consistently and respond to your community.</p>
                    </div>
                </article>
                <article class="smm-services__card smm-services__card--peach">
                    <div class="smm-services__icon"><i class="fas fa-chart-line"></i></div>
                    <div class="smm-services__content">
                        <h3>Reporting and improvement</h3>
                        <p>We review the numbers every month and adjust the plan.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="smm-added-content">
        <div class="container smm-added-content__stack">

            <!-- Instagram Marketing Section -->
            <article class="smm-added-content__panel smm-added-content__panel--pink">
                <div class="smm-feature__top">

                    <div class="smm-feature__intro">
                        <h2>Instagram Marketing Agency for Mumbai Brands</h2>

                        <p>For cafés, salons, clinics, fashion labels, real estate projects and D2C brands, Instagram is often the first place a customer checks before they call. As an Instagram marketing agency, we treat your profile like a shop window. It should explain what you do in seconds and make it easy to get in touch.</p>
                    </div>

                    <div class="smm-feature__visual">
                        <img
                            src="assets/images/new/instagram-marketing.webp"
                            alt="Instagram marketing services for Mumbai businesses"
                            width="537"
                            height="335"
                            loading="lazy"
                            decoding="async">
                    </div>

                </div>

                <p class="smm-feature__label">
                    Here is what our Instagram marketing includes:
                </p>

                <ul class="smm-added-content__list">

                    <li>
                        <i class="fas fa-user" aria-hidden="true"></i>
                        <span>Profile and bio setup with a clear call to action and highlight covers</span>
                    </li>

                    <li>
                        <i class="fas fa-video" aria-hidden="true"></i>
                        <span>A posting mix of reels, carousels and stories planned around your goals</span>
                    </li>

                    <li>
                        <i class="fas fa-file-alt" aria-hidden="true"></i>
                        <span>Reel scripts and hooks written for Mumbai audiences, in English, Hindi or Hinglish as your brand needs</span>
                    </li>

                    <li>
                        <i class="fas fa-hashtag" aria-hidden="true"></i>
                        <span>Hashtag and location tagging so local customers can find you</span>
                    </li>

                    <li>
                        <i class="fas fa-comments" aria-hidden="true"></i>
                        <span>Replies to DMs and comments, because that is where many sales actually happen</span>
                    </li>

                    <li>
                        <i class="fas fa-users" aria-hidden="true"></i>
                        <span>Influencer and creator collaborations when they make sense for your budget</span>
                    </li>

                </ul>

                <p class="smm-feature__note">An Instagram marketing agency in Mumbai should also understand the city's calendar. Ganeshotsav, Navratri, Diwali, monsoon season and year-end sales all change what people want to see, and we plan around them.</p>

            </article>


            <!-- Paid Social Media Advertising Section -->
            <article class="smm-added-content__panel smm-added-content__panel--blue">

                <div class="smm-feature__top smm-feature__top--reverse">

                    <div class="smm-feature__intro">

                        <h2>Paid Social Media Advertising That Brings Enquiries, Not Just Views</h2>

                        <p>Organic posting builds trust over time. Paid social media advertising speeds things up. With the right targeting, you can reach people by area, age, interests and behaviour, and show them your offer at the moment they are most likely to act.</p>

                    </div>

                    <div class="smm-feature__visual">
                        <img
                            src="assets/images/new/paid-social-media.webp"
                            alt="Paid social media advertising and campaign analytics"
                            width="537"
                            height="335"
                            loading="lazy"
                            decoding="async">
                    </div>

                </div>

                <p class="smm-feature__label">
                    Our paid social media advertising service covers:
                </p>

                <ul class="smm-added-content__list">

                    <li>
                        <i class="fas fa-bullhorn" aria-hidden="true"></i>
                        <span>Meta ads (Instagram and Facebook): lead forms, WhatsApp click ads, website traffic and catalogue sales</span>
                    </li>

                    <li>
                        <i class="fas fa-briefcase" aria-hidden="true"></i>
                        <span>LinkedIn ads: for B2B brands that need to reach decision makers by job title or industry</span>
                    </li>

                    <li>
                        <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                        <span>Local targeting: ads shown only to people in the Mumbai areas you serve</span>
                    </li>

                    <li>
                        <i class="fas fa-bullseye" aria-hidden="true"></i>
                        <span>Retargeting: reaching people who already visited your site or engaged with your page</span>
                    </li>

                    <li>
                        <i class="fas fa-palette" aria-hidden="true"></i>
                        <span>Ad creative and copy: designed to stop the scroll and lead to one clear action</span>
                    </li>

                    <li>
                        <i class="fas fa-chart-line" aria-hidden="true"></i>
                        <span>Weekly checks: we pause what is not working and move budget to what is</span>
                    </li>

                </ul>

                <p class="smm-feature__note">If you also want to show up when people search on Google, our <a href="https://technofra.com/ppc-company-mumbai/">paid marketing (PPC) team</a> can run search ads alongside your social campaigns.</p>

            </article>

        </div>
    </section>

    <section class="smm-services">
        <div class="container">
            <div class="smm-services__intro">
                <h2 class="smm-services__title smm-services__title--sm">Social Media Works Best With the Rest of Your Digital Presence</h2>
            </div>
            <div class="smm-services__grid smm-services__grid--two">
                <article class="smm-services__card smm-services__card--blue smm-services__card--stack">
                    <div class="smm-services__icon"><i class="fas fa-globe"></i></div>
                    <div class="smm-services__content">
                        <p>Social media is powerful, but it works far better when your website and search presence are solid too. When someone taps a link from Instagram, they should land on a fast, clear website. That is where our web design and development service comes in. If you sell online, our Shopify development team can build a store that turns social traffic into orders, and our WordPress services suit content-heavy business websites. Need an app for loyal customers? Take a look at our app development service.</p>
                    </div>
                </article>
                <article class="smm-services__card smm-services__card--mint smm-services__card--stack">
                    <div class="smm-services__icon"><i class="fas fa-search"></i></div>
                    <div class="smm-services__content">
                        <p>People also search before they buy. Combining social media with search engine optimization (SEO) and content marketing helps your brand show up on Google as well as in the feed. If you want everything handled under one roof, our digital marketing agency service brings these pieces together. You can also see examples of our work in our portfolio.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="smm-why">
        <div class="container">
            <div class="smm-why__head">
                <h2 class="smm-why__title smm-why__title--sm">How to Choose From the Best Social Media Marketing Companies in Mumbai</h2>
                <p class="smm-why__text">Searching for the best social media marketing companies in Mumbai can feel overwhelming because every agency promises growth. Here are a few simple things to check before you decide:</p>
            </div>
            <div class="row smm-why__row">
                <div class="col-lg-6 order-lg-2">
                    <div class="smm-why__visual">
                        <div class="smm-why__image-wrap">
                            <img src="assets/images/new/smm1.webp" alt="Social media analytics placeholder" class="smm-why__image" loading="lazy" decoding="async">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <div class="smm-why__content">
                        <ul class="smm-why__list smm-why__list--stacked">
                            <li><i class="fas fa-check"></i>Do they ask about your business first? A good agency starts with your goals, not a ready-made package.</li>
                            <li><i class="fas fa-check"></i>Can they show real work?  Ask for examples and what those campaigns achieved.</li>
                            <li><i class="fas fa-check"></i>Is reporting clear? You should get regular updates in plain language.</li>
                            <li><i class="fas fa-check"></i>Do they understand your platforms? Instagram, LinkedIn and Facebook each need a different approach.</li>
                            <li><i class="fas fa-check"></i>Is communication easy? You should know who to call when you have a question.</li>
                            <li><i class="fas fa-check"></i>Are the promises realistic? Be careful with anyone who guarantees followers or viral posts.</li>

                        </ul>
                        <p class="smm-why__text">We are based in Kandivali West, so meeting in person is easy for businesses in the western suburbs, and we work with brands across Mumbai over calls and video meetings. We are happy to answer all of these questions before you commit to anything. You can read more about our team too.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="smm-choose">
        <div class="container">
            <div class="smm-services__intro">
                <h2 class="smm-services__title smm-services__title--sm">Why Brands Choose Technofra as Their Social Media Marketing Agency</h2>
            </div>
            <div class="smm-choose__strip">
                <div class="smm-choose__item">
                    <span class="smm-choose__icon"><i class="fas fa-users"></i></span>
                    <p>A team that handles strategy, design, content and reporting together</p>
                </div>
                <div class="smm-choose__item">
                    <span class="smm-choose__icon"><i class="fas fa-globe"></i></span>
                    <p>Support beyond social, from websites and apps to SEO and branding</p>
                </div>
                <div class="smm-choose__item">
                    <span class="smm-choose__icon"><i class="fas fa-bullseye"></i></span>
                    <p>Plans built around your business goals, not a one-size-fits-all package</p>
                </div> 

                <div class="smm-choose__item">
                    <span class="smm-choose__icon"><i class="fas fa-bullseye"></i></span>
                    <p>Organic content and paid social media advertising managed side by side</p>
                </div>
                <div class="smm-choose__item">
                    <span class="smm-choose__icon"><i class="fas fa-file-alt"></i></span>
                    <p>Simple monthly reports you can actually understand</p>
                </div>
                <div class="smm-choose__item">
                    <span class="smm-choose__icon"><i class="fas fa-map-marker-alt"></i></span>
                    <p>A local team that is easy to reach</p>
                </div>
            </div>
            <!-- <div class="smm-choose__cta">
                <a class="smm-why__btn" href="enquirynow.php">
                    Enquire Now
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div> -->
        </div>
    </section>

    <section class="smm-faq">
        <div class="container">
            <h2 class="smm-faq__title smm-faq__title--center">Social Media Marketing Agency FAQs</h2>
            <div class="row smm-faq__row smm-faq__row--split">
                <div class="col-lg-4 order-lg-1 order-2">
                    <div class="smm-faq__list">
                        <div class="smm-faq__item">
                            <div class="smm-faq__question">
                                <span class="smm-faq__icon"><i class="fas fa-comments"></i></span>
                                <h3>What does a social media marketing agency do?</h3>
                                <span class="smm-faq__toggle"><i class="fas fa-plus"></i></span>
                            </div>
                            <div class="smm-faq__answer">A social media marketing agency plans, creates and manages your brand's content on platforms like Instagram, Facebook and LinkedIn. It also handles audience engagement, runs paid campaigns and reports results, so your social media supports real business goals like leads and sales.</div>
                        </div>
                        <div class="smm-faq__item">
                            <div class="smm-faq__question">
                                <span class="smm-faq__icon"><i class="fas fa-list-check"></i></span>
                                <h3>What are social media marketing services?</h3>
                                <span class="smm-faq__toggle"><i class="fas fa-plus"></i></span>
                            </div>
                            <div class="smm-faq__answer">Social media marketing services include strategy and planning, post and reel creation, platform management, community engagement, paid social media advertising and monthly analytics. At Technofra, we combine these based on your goals and budget.</div>
                        </div>
                        <div class="smm-faq__item">
                            <div class="smm-faq__question">
                                <span class="smm-faq__icon"><i class="fas fa-map-marker-alt"></i></span>
                                <h3>Why should I hire a social media marketing agency in Mumbai?</h3>
                                <span class="smm-faq__toggle"><i class="fas fa-plus"></i></span>
                            </div>
                            <div class="smm-faq__answer">A local agency understands the Mumbai market, its festivals, its audience habits and its competition. You also get easier meetings, faster communication and content that feels relevant to the people you want to reach.</div>
                        </div>
                        <div class="smm-faq__item">
                            <div class="smm-faq__question">
                                <span class="smm-faq__icon"><i class="fas fa-share-alt"></i></span>
                                <h3>Which social media platforms do you manage?</h3>
                                <span class="smm-faq__toggle"><i class="fas fa-plus"></i></span>
                            </div>
                            <div class="smm-faq__answer">We manage Instagram, Facebook, LinkedIn, X and YouTube, plus other platforms when they suit your audience and industry.</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 order-lg-2 order-1">
                    <div class="smm-faq__image-wrap">
                        <img src="assets/images/new/smmfq.webp" alt="FAQ placeholder" class="smm-faq__image" loading="lazy" decoding="async">
                    </div>
                </div>

                <div class="col-lg-4 order-lg-3 order-3">
                    <div class="smm-faq__list">
                        <div class="smm-faq__item">
                            <div class="smm-faq__question">
                                <span class="smm-faq__icon"><i class="fas fa-rocket"></i></span>
                                <h3>What is included in social media strategy and planning?</h3>
                                <span class="smm-faq__toggle"><i class="fas fa-plus"></i></span>
                            </div>
                            <div class="smm-faq__answer">Social media strategy and planning includes audience and competitor research, choosing the right platforms, setting content themes, building a monthly calendar and agreeing on goals you can measure, such as enquiries or website visits.

                            </div>
                        </div>

                        <div class="smm-faq__item">
                            <div class="smm-faq__question">
                                <span class="smm-faq__icon"><i class="fas fa-rocket"></i></span>
                                <h3>Do you work as an Instagram marketing agency?</h3>
                                <span class="smm-faq__toggle"><i class="fas fa-plus"></i></span>
                            </div>
                            <div class="smm-faq__answer">Yes. We plan and manage Instagram profiles end to end, including reels, carousels, stories, captions, hashtags, DM replies and Instagram ads. Our aim is to turn followers into customers, not just grow numbers.
                            </div>
                        </div>

                        <div class="smm-faq__item">
                            <div class="smm-faq__question">
                                <span class="smm-faq__icon"><i class="fas fa-rocket"></i></span>
                                <h3>What is paid social media advertising, and do I need it?</h3>
                                <span class="smm-faq__toggle"><i class="fas fa-plus"></i></span>
                            </div>
                            <div class="smm-faq__answer">Paid social media advertising means running targeted ads on platforms like Instagram, Facebook and LinkedIn. You do not always need it, but it helps when you want faster results, a launch, an offer push or more leads than organic posting alone can bring.

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var faqItems = document.querySelectorAll(".smm-faq__item");

        faqItems.forEach(function(item) {
            var question = item.querySelector(".smm-faq__question");
            var toggleIcon = item.querySelector(".smm-faq__toggle i");

            if (!question || !toggleIcon) {
                return;
            }

            question.addEventListener("click", function() {
                var isOpen = item.classList.contains("is-open");

                faqItems.forEach(function(faqItem) {
                    faqItem.classList.remove("is-open");
                    var icon = faqItem.querySelector(".smm-faq__toggle i");
                    if (icon) {
                        icon.className = "fas fa-plus";
                    }
                });

                if (!isOpen) {
                    item.classList.add("is-open");
                    toggleIcon.className = "fas fa-minus";
                }
            });
        });
    });
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const cards = document.querySelectorAll(
        ".smm-services__grid--inline .smm-services__card"
    );
    const entries = [];
    let paragraphIndex = 0;

    cards.forEach(function (card) {
        const content = card.querySelector(".smm-services__content");
        if (!content) return;

        const paragraphs = Array.from(content.querySelectorAll("p"));
        if (paragraphs.length === 0) return;

        const description = document.createElement("div");
        description.className = "smm-service-description";
        description.id = "smm-service-description-" + paragraphIndex;
        paragraphIndex += 1;
        paragraphs[0].before(description);
        paragraphs.forEach(function (paragraph) {
            description.appendChild(paragraph);
        });

        const button = document.createElement("button");
        button.type = "button";
        button.className = "smm-read-more";
        button.textContent = "Read more";
        button.hidden = true;
        button.setAttribute("aria-expanded", "false");
        button.setAttribute("aria-controls", description.id);
        description.insertAdjacentElement("afterend", button);

        button.addEventListener("click", function () {
            const expanded = description.classList.toggle("is-expanded");
            button.textContent = expanded ? "Read less" : "Read more";
            button.setAttribute("aria-expanded", String(expanded));

            if (!expanded) {
                description.scrollTop = 0;
            }
        });

        entries.push({ description: description, button: button });
    });

    function checkContentLength() {
        entries.forEach(function (entry) {
            const description = entry.description;
            const button = entry.button;
            const wasExpanded = description.classList.contains("is-expanded");

            description.classList.remove("is-expanded");
            const isOverflowing = description.scrollHeight > description.clientHeight + 2;
            const staysExpanded = wasExpanded && isOverflowing;

            if (staysExpanded) {
                description.classList.add("is-expanded");
            } else {
                description.scrollTop = 0;
                button.textContent = "Read more";
            }

            button.hidden = !isOverflowing;
            button.setAttribute("aria-expanded", String(staysExpanded));
        });
    }

    checkContentLength();
    window.addEventListener("resize", checkContentLength);
    window.addEventListener("load", checkContentLength);

    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(checkContentLength);
    }
});
</script>
<?php include __DIR__ . '/footer.php'; ?>