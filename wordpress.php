<?php
session_start();
$pageTitle = 'WordPress Development Company in Mumbai | Technofra';
$metaDescription = 'Technofra, a WordPress development company in Mumbai, builds custom, responsive, SEO-friendly websites, WooCommerce stores and plugins. Book a call today.';
$bookCallStatus = $_SESSION['book_call_status'] ?? null;
unset($_SESSION['book_call_status']);
$bodyClass = 'hero-video-page wordpress-deferred-headings';
$disableLightGallery = true;
include __DIR__ . '/header.php';
?>
<style>
    .eep-status-alert {
        max-width: 1180px;
        margin: 24px auto 0;
        padding: 14px 18px;
        border-radius: 14px;
        font-size: 15px;
        line-height: 1.5
    }

    .eep-status-alert.success {
        background: #eaf8ef;
        border: 1px solid #b8e2c3;
        color: #146c2e
    }

    .eep-status-alert.error {
        background: #fff1f1;
        border: 1px solid #f0b9b9;
        color: #9c1d1d
    }

    .eep-calendar-day[disabled],
    .eep-time-option[disabled] {
        opacity: .35;
        cursor: not-allowed;
        pointer-events: none
    }

    .eep-time-option[disabled] {
        text-decoration: line-through
    }

    .eep-book-modal {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(7, 15, 43, .72)
    }

    .eep-book-modal.show {
        display: flex
    }

    .eep-book-modal-dialog {
        width: 100%;
        max-width: 520px;
        max-height: calc(100vh - 40px);
        background: #fff;
        border-radius: 24px;
        box-shadow: 0 24px 80px rgba(15, 23, 42, .24);
        overflow: hidden;
        display: flex;
        flex-direction: column
    }

    .eep-book-modal-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        padding: 24px 24px 12px
    }

    .eep-book-modal-head h3 {
        margin: 0 0 6px;
        font-size: 28px;
        line-height: 1.2;
        color: #101828
    }

    .eep-book-modal-head p {
        margin: 0;
        color: #475467
    }

    .eep-book-close {
        border: 0;
        width: 40px;
        height: 40px;
        border-radius: 999px;
        background: #f3f4f6;
        color: #111827;
        font-size: 28px;
        line-height: 1
    }

    .eep-book-form {
        padding: 0 24px 24px;
        overflow-y: auto
    }

    .eep-book-summary {
        padding: 14px 16px;
        margin-bottom: 18px;
        border-radius: 16px;
        background: #f5f9ff;
        border: 1px solid #dbe7ff;
        color: #12315f;
        font-size: 14px
    }

    .eep-book-summary-line {
        margin-top: 6px
    }

    .eep-book-field {
        margin-bottom: 16px
    }

    .eep-book-field label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 600;
        color: #111827
    }

    .eep-book-field input,
    .eep-book-field select,
    .eep-book-field textarea {
        width: 100%;
        border: 1px solid #d0d5dd;
        border-radius: 14px;
        padding: 0 16px;
        font-size: 15px;
        color: #101828;
        outline: none;
        font-family: inherit
    }

    .eep-book-field input,
    .eep-book-field select {
        height: 50px
    }

    .eep-book-field textarea {
        min-height: 110px;
        padding: 14px 16px;
        resize: vertical
    }

    .eep-phone-group {
        display: grid;
        grid-template-columns: 170px minmax(0, 1fr);
        gap: 12px
    }

    .eep-book-submit {
        width: 100%;
        border: 0;
        border-radius: 14px;
        background: linear-gradient(135deg, #16a34a, #15803d);
        color: #fff;
        font-size: 16px;
        font-weight: 700;
        padding: 14px 18px
    }

    .eep-hero {
        padding: 56px 0 64px
    }

    .eep-container.container2 {
        max-width: 1680px;
        width: calc(100% - 40px);
        margin: 0 auto;
        padding: 34px 36px;
        border-radius: 32px;
        border: 1px solid #cfe0f5;
        background: linear-gradient(180deg, #f7fbff 0%, #eef5ff 100%);
        display: grid;
        grid-template-columns: 1.08fr .92fr;
        gap: 34px;
        align-items: stretch;
        box-sizing: border-box
    }

    .eep-contact-wrap,
    .eep-right {
        min-width: 0;
        width: 100%
    }

    .eep-contact-wrap {
        display: flex;
        width: 100%
    }

    .eep-calendar-card {
        width: 100%;
        padding: 10px 0 0;
        background: transparent;
        border: 0;
        box-shadow: none
    }

    .eep-calendar-title-row {
        display: inline-flex;
        align-items: center;
        gap: 16px
    }

    .eep-calendar-icon {
        font-size: 38px;
        color: #003366
    }

    .eep-calendar-title {
        margin: 0;
        font-size: 34px;
        line-height: 1.05;
        color: #111827
    }

    .eep-calendar-sub {
        font-size: 16px;
        line-height: 1.75;
        max-width: 760px;
        color: #4b5563
    }

    .eep-calendar-box {
        margin-top: 24px;
        padding: 18px;
        border-radius: 24px;
        background: #fff;
        border: 1px solid #d8e5f5;
        box-shadow: 0 10px 24px rgba(16, 24, 40, .04)
    }

    .eep-calendar-nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px
    }

    .eep-cal-btn {
        width: 42px;
        height: 42px;
        border: 0;
        border-radius: 50%;
        background: #0b3f78;
        color: #fff;
        font-size: 22px
    }

    .eep-month-label {
        font-size: 18px;
        font-weight: 700;
        color: #0f172a
    }

    .eep-calendar-week,
    .eep-calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 10px
    }

    .eep-calendar-week {
        margin-bottom: 12px
    }

    .eep-calendar-week span {
        font-size: 12px;
        font-weight: 700;
        color: #7083a3;
        text-align: center;
        text-transform: uppercase
    }

    .eep-calendar-empty,
    .eep-calendar-day {
        height: 44px
    }

    .eep-calendar-day {
        border: 1px solid #e3ebf6;
        border-radius: 13px;
        background: #fff;
        color: #102342;
        font-weight: 700
    }

    .eep-calendar-day.eep-is-selected {
        background: #1e5fa4;
        color: #fff;
        border-color: #1e5fa4
    }

    .eep-calendar-day.eep-is-today {
        border-color: #1e5fa4
    }

    .eep-calendar-info {
        display: flex;
        gap: 14px;
        align-items: center;
        margin-top: 18px
    }

    .eep-selected-date,
    .eep-time-picker-wrap {
        flex: 1;
        min-width: 0
    }

    .eep-selected-date,
    .eep-time-trigger {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 14px 16px;
        border-radius: 16px;
        border: 1px solid #d9e5f4;
        background: #fff;
        color: #0f172a
    }

    .eep-time-trigger.disabled {
        opacity: .55;
        cursor: not-allowed
    }

    .eep-pill-icon {
        color: #1e5fa4
    }

    .eep-time-picker-wrap {
        position: relative
    }

    .eep-time-dropdown {
        position: absolute;
        top: calc(100% + 10px);
        left: 0;
        right: 0;
        z-index: 15;
        padding: 14px;
        border-radius: 18px;
        background: #fff;
        border: 1px solid #d9e5f4;
        box-shadow: 0 20px 45px rgba(15, 23, 42, .14);
        display: none
    }

    .eep-time-dropdown.show {
        display: block
    }

    .eep-time-grid {
        display: grid;
        gap: 10px;
        max-height: 260px;
        overflow: auto
    }

    .eep-time-option {
        border: 1px solid #e3ebf6;
        border-radius: 14px;
        background: #fff;
        color: #0f172a;
        padding: 12px 14px;
        text-align: left;
        font-size: 14px
    }

    .eep-time-option.active {
        background: #1e5fa4;
        color: #fff;
        border-color: #1e5fa4
    }

    .eep-calendar-bottom-row {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 14px;
        margin-top: 12px
    }

    .eep-timezone-note {
        margin: 0;
        font-size: 12px;
        line-height: 1.55;
        color: #5d6b82
    }

    .eep-local-time-note {
        margin-top: 6px
    }

    .eep-calendar-actions-inline {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        width: 100%
    }

    .eep-btn-green {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 15px 28px;
        border-radius: 16px;
        background: linear-gradient(135deg, #0b3f78, #1e72c3);
        color: #fff;
        font-weight: 700;
        box-shadow: 0 12px 24px rgba(30, 95, 164, .18)
    }

    .eep-btn-green:hover {
        color: #fff
    }

    .eep-right {
        display: flex;
        width: 100%
    }

    .eep-right-inner {
        position: relative;
        width: 100%;
        max-width: none;
        min-height: 696px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
        border-radius: 28px;
        background: #fff;
        border: 1px solid #d8e5f5;
        overflow: hidden
    }

    .eep-center-circle {
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, #dbeafe 0%, rgba(219, 234, 254, .14) 58%, transparent 76%)
    }

    .eep-circle,
    .eep-dot,
    .eep-center-circle {
        position: absolute;
        border-radius: 50%
    }

    .eep-circle-1 {
        width: 560px;
        height: 560px;
        border: 1px dashed rgba(30, 95, 164, .35);
        top: 50%;
        right: 50%;
        transform: translate(50%, -50%)
    }

    .eep-circle-2 {
        width: 420px;
        height: 420px;
        border: 1px solid rgba(30, 95, 164, .18);
        top: 50%;
        right: 50%;
        transform: translate(50%, -50%)
    }

    .eep-circle-3 {
        width: 280px;
        height: 280px;
        border: 1px solid rgba(30, 95, 164, .14);
        top: 50%;
        right: 50%;
        transform: translate(50%, -50%)
    }

    .eep-dot-1 {
        width: 16px;
        height: 16px;
        background: #16a34a;
        top: 72px;
        left: 72px
    }

    .eep-dot-2 {
        width: 12px;
        height: 12px;
        background: #1e5fa4;
        bottom: 92px;
        left: 110px
    }

    .eep-dot-3 {
        width: 14px;
        height: 14px;
        background: #0ea5e9;
        top: 114px;
        right: 90px
    }

    .eep-person {
        position: relative;
        left: auto;
        bottom: auto;
        transform: none;
        width: min(100%, 570px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2
    }

    .eep-person img {
        display: block;
        width: 100%;
        max-height: 620px;
        height: auto;
        object-fit: contain
    }

    @media (max-width:1399px) {
        .eep-container.container2 {
            grid-template-columns: 1.02fr .84fr;
            padding: 30px
        }

        .eep-right-inner {
            min-height: 620px
        }

        .eep-person {
            width: min(100%, 510px)
        }

        .eep-person img {
            max-height: 560px
        }

        .eep-circle-1 {
            width: 500px;
            height: 500px
        }

        .eep-circle-2 {
            width: 380px;
            height: 380px
        }

        .eep-circle-3 {
            width: 250px;
            height: 250px
        }

        .eep-center-circle {
            width: 350px;
            height: 350px
        }
    }

    @media (max-width:1199px) {
        .eep-container.container2 {
            grid-template-columns: 1fr .78fr;
            gap: 24px;
            padding: 26px
        }

        .eep-calendar-title {
            font-size: 29px
        }

        .eep-right-inner {
            min-height: 560px
        }

        .eep-person {
            width: min(100%, 430px)
        }

        .eep-person img {
            max-height: 480px
        }
    }

    @media (max-width:991px) {
        .eep-hero {
            padding: 46px 0 54px
        }

        .eep-container.container2 {
            grid-template-columns: 1fr;
            width: calc(100% - 24px);
            padding: 22px 20px;
            gap: 18px
        }

        .eep-right-inner {
            min-height: 380px
        }

        .eep-person {
            width: min(100%, 330px)
        }

        .eep-person img {
            max-height: 320px
        }

        .eep-center-circle {
            width: 250px;
            height: 250px
        }

        .eep-circle-1 {
            width: 320px;
            height: 320px
        }

        .eep-circle-2 {
            width: 240px;
            height: 240px
        }

        .eep-circle-3 {
            width: 160px;
            height: 160px
        }
    }

    @media (max-width:767px) {
        .eep-hero {
            padding: 40px 0 48px
        }

        .eep-container.container2 {
            width: calc(100% - 16px);
            padding: 18px 16px
        }

        .eep-calendar-title {
            font-size: 22px
        }

        .eep-calendar-sub {
            font-size: 15px
        }

        .eep-calendar-box {
            padding: 14px
        }

        .eep-calendar-empty,
        .eep-calendar-day {
            height: 38px
        }

        .eep-calendar-info {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px
        }

        .eep-right-inner {
            min-height: 300px;
            padding: 18px
        }

        .eep-person {
            width: min(100%, 270px)
        }

        .eep-person img {
            max-height: 260px
        }

        .eep-book-modal {
            padding: 12px;
            align-items: flex-start
        }

        .eep-book-modal-dialog {
            border-radius: 18px;
            max-height: calc(100vh - 24px)
        }

        .eep-book-form {
            padding: 0 20px 20px
        }

        .eep-phone-group {
            grid-template-columns: 1fr
        }
    }

    .wp-hero-btns {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 16px
    }

    .wp-sec-intro {
        font-size: 16px;
        line-height: 30px;
        font-weight: 500;
        color: var(--color-content-black2);
        margin: 16px 0 0
    }

    .project-sec .wp-sec-intro {
        color: inherit;
        opacity: .85;
        max-width: 760px
    }

    .wp-why-layout {
        display: grid;
        grid-template-columns: minmax(0, .86fr) minmax(0, 1.14fr);
        gap: 48px;
        align-items: stretch;
    }

    .wp-why-sidebar {
        height: 100%;
        box-sizing: border-box;
        padding: 36px 32px;
        border-radius: 28px;
        background: linear-gradient(180deg, #f6faff 0%, #edf4ff 100%);
        border: 1px solid #d5e3f6;
    }

    .wp-why-sidebar .sec-title {
        margin-bottom: 0;
    }

    .wp-why-sidebar .sec-title .title {
        font-size: 34px;
        line-height: 43px;
        letter-spacing: -0.02em;
    }

    .wp-why-desc {
        margin: 18px 0 0;
        font-size: 16px;
        line-height: 28px;
        font-weight: 500;
        color: var(--color-content-black2);
    }

    .wp-why-action {
        margin-top: 26px;
    }

    .wp-why-action .ibt-btn {
        background: var(--color-primary, #003366);
        color: var(--color-content-white, #fff);
    }

    .wp-why-action .ibt-btn:hover {
        background: #1e5fa4;
        color: #fff;
    }

    .wp-why-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .wp-why-card {
        height: 100%;
        padding: 28px 26px;
        border-radius: 24px;
        background: #fff;
        border: 1px solid #d8e5f5;
        box-shadow: 0 12px 28px rgba(16, 24, 40, .04);
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }

    .wp-why-card:hover {
        transform: translateY(-4px);
        border-color: #9dc0ec;
        box-shadow: 0 18px 36px rgba(13, 50, 109, .08);
    }

    .wp-why-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .wp-why-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: linear-gradient(135deg, #f3f7ff 0%, #e7f0ff 100%);
        border: 1px solid #cfe0f5;
        color: #003366;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .wp-why-icon svg {
        width: 22px;
        height: 22px;
    }

    .wp-why-num {
        font-size: 13px;
        font-weight: 700;
        color: #2c84c8;
        background: #f4f8ff;
        border: 1px solid #dce8fa;
        padding: 4px 11px;
        border-radius: 999px;
    }

    .wp-why-card .title {
        font-size: 19px;
        font-weight: 600;
        line-height: 1.35;
        margin: 0 0 10px;
        color: var(--color-heading);
    }

    .wp-why-card p {
        font-size: 15.5px;
        line-height: 27px;
        font-weight: 500;
        margin: 0;
        color: var(--color-content-black2);
    }

    @media (max-width: 1199px) {
        .wp-why-layout {
            grid-template-columns: 1fr;
            gap: 28px;
        }

        .wp-why-sidebar .sec-title .title {
            font-size: 30px;
            line-height: 38px;
        }
    }

    @media (max-width: 640px) {
        .wp-why-sidebar {
            padding: 26px 20px;
            border-radius: 22px;
        }

        .wp-why-sidebar .sec-title .title {
            font-size: 26px;
            line-height: 34px;
        }

        .wp-why-grid {
            grid-template-columns: 1fr;
        }
    }

    .feature-sec8 .row {
        align-items: center;
    }

    .feature-img8 {
        height: auto;
        overflow: visible;
    }

    .feature-img8 .tab-content,
    .feature-img8 .tab-pane {
        height: auto;
    }

    .feature-img8 img {
        display: block;
        width: 100%;
        height: auto;
        object-fit: contain;
        border-radius: 25px;
    }

    .feature-tabs8 .sec-title {
        margin-bottom: 20px;
    }

    .feature-tabs8 .sec-title .title {
        font-size: 28px;
        line-height: 36px;
        letter-spacing: -0.02em;
    }

    .feature-tabs8 .sec-title .wp-sec-intro {
        margin-top: 10px;
    }

    .feature-tabs8 .feature-block8 .title {
        font-size: 18px;
        line-height: 30px;
    }

    .feature-tabs8 .feature-block8 p {
        font-size: 15px;
        line-height: 27px;
    }

    .feature-tabs8 .nav-tabs8 {
        margin: 0;
    }

    @media (max-width: 1200px) {
        .feature-tabs8 .sec-title .title {
            font-size: 26px;
            line-height: 34px;
        }
    }

    @media (max-width: 991px) {
        .feature-img8 {
            margin-bottom: 40px;
        }
    }

    @media (max-width: 767px) {
        .feature-tabs8 .sec-title .title {
            font-size: 22px;
            line-height: 30px;
        }
    }

    .wp-services-sec {
        position: relative;
        background: #ffffff;
    }

    .wp-services-sec .container {
        max-width: 1440px;
    }

    .wp-services-head {
        max-width: 820px;
        margin: 0 auto 48px;
        text-align: center;
    }

    .wp-services-head .sec-title {
        margin-bottom: 0;
        text-align: center;
    }

    .wp-services-head .sec-title .title {
        font-size: 34px;
        line-height: 44px;
        letter-spacing: -0.02em;
        text-align: center;
    }

    .wp-services-intro {
        max-width: 680px;
        margin: 14px auto 0;
        font-size: 16px;
        line-height: 28px;
        font-weight: 500;
        color: var(--color-content-black2);
        text-align: center;
    }

    .wp-flow-wrap {
        display: flex;
        align-items: stretch;
        justify-content: center;
        padding: 12px 8px 28px;
    }

    .wp-flow-step {
        position: relative;
        flex: 1 1 0;
        min-width: 0;
        display: flex;
    }

    .wp-flow-step+.wp-flow-step {
        margin-left: -10px;
    }

    .wp-flow-step.is-down {
        margin-top: 110px;
        margin-bottom: 0;
    }

    .wp-flow-step.is-up {
        margin-top: 0;
        margin-bottom: 110px;
    }

    .wp-flow-card {
        position: relative;
        z-index: 2;
        margin: 11px;
        width: 100%;
        border-radius: 18px;
        background: #fff;
        padding: 24px 18px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        box-shadow: 0 22px 42px -12px var(--glow);
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .wp-flow-step:hover .wp-flow-card {
        transform: translateY(-4px);
    }

    .wp-flow-frame {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 4;
    }

    .wp-flow-border {
        position: absolute;
        inset: 0;
        border-radius: 26px;
        border: 2px solid var(--accent);
    }

    .wp-flow-step.is-down:not(.is-last) .wp-flow-border {
        clip-path: polygon(0 0, 56% 0, 56% 36%, 100% 36%, 100% 100%, 0 100%);
    }

    .wp-flow-step.is-up .wp-flow-border {
        clip-path: polygon(0 0, 100% 0, 100% 64%, 56% 64%, 56% 100%, 0 100%);
    }

    .wp-flow-arrow {
        position: absolute;
        right: -6px;
        width: 14px;
        height: 14px;
        color: var(--accent);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .wp-flow-step.is-down .wp-flow-arrow {
        top: calc(36% - 7px);
    }

    .wp-flow-step.is-up .wp-flow-arrow {
        top: calc(64% - 7px);
    }

    .wp-flow-icon {
        width: 34px;
        height: 34px;
        color: #111827;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .wp-flow-icon svg {
        width: 28px;
        height: 28px;
    }

    .wp-flow-step.is-down .wp-flow-icon {
        margin-bottom: 14px;
    }

    .wp-flow-step.is-up .wp-flow-icon {
        margin-top: 16px;
    }

    .wp-flow-title {
        font-size: 15.5px;
        font-weight: 700;
        line-height: 1.35;
        color: var(--accent);
        margin: 0 0 10px;
    }

    .wp-flow-desc {
        font-size: 13px;
        line-height: 1.62;
        font-weight: 500;
        color: #525d6d;
        margin: 0;
    }

    @media (max-width: 1199px) {
        .wp-services-head {
            max-width: 720px;
            margin-bottom: 34px;
        }

        .wp-services-head .sec-title .title {
            font-size: 30px;
            line-height: 38px;
        }

        .wp-flow-wrap {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
            padding: 0;
        }

        .wp-flow-step+.wp-flow-step {
            margin-left: 0;
        }

        .wp-flow-step.is-down,
        .wp-flow-step.is-up {
            margin-top: 0;
            margin-bottom: 0;
        }

        .wp-flow-step.is-down:not(.is-last) .wp-flow-border,
        .wp-flow-step.is-up .wp-flow-border {
            clip-path: none;
        }

        .wp-flow-arrow {
            display: none;
        }

        .wp-flow-step.is-up .wp-flow-icon {
            order: -1;
            margin-top: 0;
            margin-bottom: 14px;
        }

        .wp-flow-card {
            padding: 26px 22px;
        }

        .wp-flow-title {
            font-size: 17px;
        }

        .wp-flow-desc {
            font-size: 14px;
        }
    }

    @media (max-width: 767px) {
        .wp-services-head .sec-title .title {
            font-size: 26px;
            line-height: 34px;
        }

        .wp-flow-wrap {
            grid-template-columns: 1fr;
        }
    }

    .faq-sec5 .faq-content5 .faq-content4 .sec-title {
        max-width: 100%;
    }

    .faq-sec5 .faq-content5 .title {
        font-size: 50px;
        line-height: 1.2;
    }

    @media (max-width: 1025px) {
        .faq-sec5 .faq-content5 .title {
            font-size: 38px;
        }
    }

    @media (max-width: 767px) {
        .faq-sec5 .faq-content5 .title {
            font-size: 28px;
        }
    }

    @media (max-width: 480px) {
        .faq-sec5 .faq-content5 .title {
            font-size: 22px;
        }
    }

    @media (min-width: 1200px) and (max-width: 1400px) {
        .ibt-section-gap {
            padding-top: 50px;
            padding-bottom: 50px;
        }

        .ibt-section-gapTop {
            padding-top: 50px;
        }
    }
</style>


<div class="hero-style13">
    <div class="container">
        <div class="hero-content13">
            <h1 class="title"> <img src="./assets/images/new/wordpress.webp" alt="WordPress" style="width: 100px;"><br>WordPress Development Company in Mumbai for Scalable Business Websites
            </h1>
            <!-- <p class="mb-3">Technofra is a WordPress development company in Mumbai that builds fast, secure and scalable websites for growing businesses. Whether you need a custom WordPress website, an online store or a new plugin, our team handles design, development, SEO and support under one roof.</p> -->
            <p>Every site we deliver is a responsive WordPress website that looks right on mobile, tablet and desktop. It is also an SEO-friendly WordPress website, built to rank on Google from launch day.</p>
            <div class="wp-hero-btns">
                <a href="index.php#book-call-widget" class="ibt-btn">
                    <span>Book a Call</span>
                    <i class="icon-arrow-top"></i>
                </a>
                <a href="contact.php" class="ibt-btn ibt-btn-outline">
                    <span>Enquiry Now</span>
                    <i class="icon-arrow-top"></i>
                </a>
            </div>
            <!-- 
            <div class="d-flex align-items-center justify-content-center mt-5">
                <div class=''>
                    <div class="icon-circle me-4">
                        <i class="bi bi-rocket-takeoff-fill"></i>
                    </div>
                    <span>1500+</span>
                    <p>Projects Successfully Delivered</p>
                </div>
                <div class="col-md-2 d-flex justify-content-center">
                    <div class="divider"></div>
                </div>
                <div class=''>
                    <div class="border-radius-50 bg-primary p-5 me-4">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <span>920+</span>
                    <p>Happy Clients</p>
                </div>
            </div> -->
        </div>
    </div>
</div>



<section class="feature-sec8 ibt-section-gapBottom">
    <div class="container5">
        <div class="row">
            <div class="col-lg-6">
                <div class="feature-img8">
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            <img src="assets/images/feature/multiple-device-accessibility.png" alt="Multiple device accessibility" loading="lazy" decoding="async">
                            <h4 class="title"></h4>
                        </div>
                        <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                            <img src="assets/images/feature/seo-friendly.png" alt="SEO Friendly" loading="lazy" decoding="async">
                            <h4 class="title"></h4>
                        </div>
                        <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                            <img src="assets/images/feature/low-investment.png" alt="Low Investment, High Return" loading="lazy" decoding="async">
                            <h4 class="title"></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="feature-tabs8">
                    <div class="sec-title">
                        <h2 class="title animated-heading">Benefits of Working with a WordPress Development Company</h2>
                        <p class="wp-sec-intro">A professional WordPress development company turns WordPress's flexibility into a site that loads fast, ranks well and is easy for your team to manage.</p>
                    </div>
                    <ul class="nav nav-tabs8" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a href="#" title="" class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" role="tab" aria-controls="home" aria-selected="true">
                                <div class="feature-block8">
                                    <img src="assets/images/feature/feature8-1.svg" alt="">
                                    <h3 class="title">Responsive WordPress Website on Every Device</h3>
                                    <p>We build every responsive WordPress website mobile-first. Layouts, menus and images adapt to any screen, so visitors get the same smooth experience on a phone, tablet or desktop. Google indexes the mobile version of your site first, so this matters for rankings too.</p>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a href="#" title="" class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" role="tab" aria-controls="profile" aria-selected="false">
                                <div class="feature-block8">
                                    <img src="assets/images/feature/feature8-2.svg" alt="">
                                    <h3 class="title">SEO-Friendly WordPress Website from Day One</h3>
                                    <p>An SEO-friendly WordPress website starts with clean code, fast load times and a clear heading structure. We configure Yoast or Rank Math, XML sitemaps, schema markup and keyword-rich URLs so your pages are ready to rank.</p>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a href="#" title="" class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" role="tab" aria-controls="contact" aria-selected="false">
                                <div class="feature-block8">
                                    <img src="assets/images/feature/feature8-3.svg" alt="">
                                    <h3 class="title">Low Investment, High Return</h3>
                                    <p>WordPress is open source, so there are no licence fees. Small businesses launch at a lower cost, and larger companies save time with reusable themes, plugins and an easy dashboard.</p>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>



<div class="service-sec19">
    <div class="container2">
        <div class="ser-box19">
            <div class="ser-info19">
                <div class="service-block19">
                    <img src="assets/images/service/service/service-s1.png" alt="WordPress Website Design & Development" loading="lazy" decoding="async">

                </div>
            </div>
            <div class="ser-info19">
                <div class="service-block19 v1">
                    <img src="assets/images/service/service/service-s2.png" alt="WordPress development" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="ser-info19">
                <div class="service-block19 v1">
                    <img src="assets/images/service/service/service-s3.png" alt="WordPress development" loading="lazy" decoding="async">
                </div>
                <div class="service-block19 m-0">
                    <img src="assets/images/service/ser19-4.png" alt="WordPress development team" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="ser-info19">
                <div class="service-block19 v1">
                    <img src="assets/images/service/service/service-s4.png" alt="WordPress development" loading="lazy" decoding="async">
                </div>
                <div class="service-block19 m-0">
                    <img src="assets/images/service/ser19-6.png" alt="WordPress development" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="ser-info19 m-0">
                <div class="service-block19 v2">
                    <img src="assets/images/service/service/service-s5.png" alt="WordPress development" loading="lazy" decoding="async">

                </div>
            </div>
        </div>
    </div>
</div>


<section class="wp-services-sec ibt-section-gap">
    <div class="container">
        <div class="wp-services-head">
            <div class="sec-title">
                <h2 class="title animated-heading">WordPress Development Services That Help Your Business Grow</h2>
            </div>
            <p class="wp-services-intro">As a full-service WordPress development company, Technofra covers every stage of your website, from first design to long-term care.</p>
        </div>
        <?php
        $wpServices = [
            [
                'pos' => 'is-down',
                'accent' => '#003366',
                'glow' => 'rgba(0, 51, 102, 0.24)',
                'title' => 'Custom WordPress Website Development',
                'desc' => 'No templates and no shortcuts. We design and code a custom WordPress website around your brand, content and conversion goals. Custom themes and Gutenberg blocks give your team full control without touching code.',
                'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>',
            ],
            [
                'pos' => 'is-up',
                'accent' => '#16a34a',
                'glow' => 'rgba(22, 163, 74, 0.26)',
                'title' => 'WordPress E-commerce Development',
                'desc' => 'Our WordPress e-commerce development service turns WooCommerce into a complete online store. We set up product catalogues, secure checkout, payment gateways, shipping rules and inventory management, as we did for e-commerce clients like WOTM and ISH.',
                'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="M12 15l-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/><path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"/><path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"/></svg>',
            ],
            [
                'pos' => 'is-down',
                'accent' => '#0284c7',
                'glow' => 'rgba(2, 132, 199, 0.26)',
                'title' => 'WordPress Plugin Development',
                'desc' => 'When an off-the-shelf plugin can\'t do the job, our WordPress plugin development team builds one that can. We create custom plugins for bookings, CRM and ERP integrations, APIs and custom dashboards, coded to WordPress standards and kept lightweight.',
                'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 20V10"/><path d="M12 20V4"/><path d="M6 20v-6"/></svg>',
            ],
            [
                'pos' => 'is-up',
                'accent' => '#8258c8',
                'glow' => 'rgba(130, 88, 200, 0.28)',
                'title' => 'Speed & SEO Optimization',
                'desc' => 'We improve Core Web Vitals, compress images, set up caching and clean up the database so your site loads fast and climbs search rankings.',
                'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>',
            ],
            [
                'pos' => 'is-down is-last',
                'accent' => '#d97706',
                'glow' => 'rgba(217, 119, 6, 0.26)',
                'title' => 'WordPress Maintenance Services',
                'desc' => 'Our WordPress maintenance services keep your site secure after launch, with regular core, theme and plugin updates, backups, malware protection and technical support. Hand the upkeep to us and focus on your business.',
                'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>',
            ],
        ];
        ?>
        <div class="wp-flow-wrap">
            <?php foreach ($wpServices as $i => $svc): ?>
                <?php $isUp = ($svc['pos'] === 'is-up'); ?>
                <?php $isLast = ($i === count($wpServices) - 1); ?>
                <article class="wp-flow-step <?php echo $svc['pos']; ?>" style="--accent: <?php echo $svc['accent']; ?>; --glow: <?php echo $svc['glow']; ?>;">
                    <div class="wp-flow-frame" aria-hidden="true">
                        <div class="wp-flow-border"></div>
                        <?php if (!$isLast): ?>
                            <span class="wp-flow-arrow">
                                <?php if ($isUp): ?>
                                    <svg viewBox="0 0 12 12" width="12" height="12" fill="currentColor">
                                        <polygon points="6,11 1,2 11,2" />
                                    </svg>
                                <?php else: ?>
                                    <svg viewBox="0 0 12 12" width="12" height="12" fill="currentColor">
                                        <polygon points="6,1 11,10 1,10" />
                                    </svg>
                                <?php endif; ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="wp-flow-card">
                        <?php if (!$isUp): ?>
                            <div class="wp-flow-icon"><?php echo $svc['icon']; ?></div>
                        <?php endif; ?>
                        <h3 class="wp-flow-title"><?php echo htmlspecialchars($svc['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                        <p class="wp-flow-desc"><?php echo htmlspecialchars($svc['desc'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <?php if ($isUp): ?>
                            <div class="wp-flow-icon"><?php echo $svc['icon']; ?></div>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<section class="wp-why ibt-section-gapBottom">
    <div class="container">
        <div class="wp-why-layout">
            <div class="wp-why-sidebar">
                <div class="sec-title">
                    <h2 class="title animated-heading">Why Choose Technofra as Your WordPress Development Company in Mumbai</h2>
                </div>
                <p class="wp-why-desc">Technofra is a WordPress development company in Mumbai that builds fast, secure and scalable websites for growing businesses. Whether you need a custom WordPress website, an online store or a new plugin, our team handles design, development, SEO and support under one roof.</p>
                <div class="wp-why-action">
                    <a href="enquirynow.php" class="ibt-btn">
                        <span>Discuss Your Project</span>
                        <i class="icon-arrow-top"></i>
                    </a>
                </div>
            </div>
            <?php
            $wpWhyPillars = [
                [
                    'Local Mumbai Team',
                    'Our office is in Kandivali (West), so you can meet us in person and work with a team in your time zone.',
                    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
                ],
                [
                    'Everything in One Place',
                    'Design, development, SEO, hosting and WordPress maintenance services from a single team.',
                    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>',
                ],
                [
                    'Built to Perform',
                    'Every project ships mobile-first, search-ready and tuned for speed.',
                    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
                ],
                [
                    'Proven Across Industries',
                    'E-commerce stores, business websites and booking platforms, as our portfolio below shows.',
                    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>',
                ],
            ];
            ?>
            <div class="wp-why-grid">
                <?php foreach ($wpWhyPillars as $i => $pillar): ?>
                    <article class="wp-why-card">
                        <div class="wp-why-card-top">
                            <span class="wp-why-icon"><?php echo $pillar[2]; ?></span>
                            <span class="wp-why-num"><?php echo sprintf('%02d', $i + 1); ?></span>
                        </div>
                        <h3 class="title"><?php echo htmlspecialchars($pillar[0], ENT_QUOTES, 'UTF-8'); ?></h3>
                        <p><?php echo htmlspecialchars($pillar[1], ENT_QUOTES, 'UTF-8'); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>



<section class="project-sec ibt-section-gap">
    <div class="title-area">
        <div class="container">
            <div class="row align-items-end">
                <div class="col-xl-8 col-lg-12">
                    <div class="sec-title mb-0 white">
                        <h2 class="title animated-heading">Showcasing Our Creative Excellence</h2>
                        <p class="wp-sec-intro">See the WordPress websites we've built, from WooCommerce stores like WOTM and ISH to the Urban Sports booking platform and corporate sites for growing brands.</p>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-12">
                    <div class="user-count">
                        <div class="counter-box5">
                            <span class="counter-number" data-target="200">0</span>
                            <span class="counter-text">+</span>
                        </div>
                        <span class="user">Projects</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container2">
        <div class="swiper project-slider">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="project-card">
                        <div class="empty">
                            <span>E-Commerce</span>
                            <div class="projec-content">
                                <h4 class="title">WOTM
                                </h4>
                                <!-- <p>E-Commerce</p> -->
                                <a class='ser-btn3' href='portfolios.php' title>View more</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="project-card v2">
                        <div class="empty">
                            <span>Business Website</span>
                            <div class="projec-content">
                                <h4 class="title">KARAN TELECOM
                                </h4>
                                <!-- <p>Business Website</p> -->
                                <a class='ser-btn3' href='portfolios.php' title>View more</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="project-card v3">
                        <div class="empty">
                            <span>Business Websites</span>
                            <div class="projec-content">
                                <h4 class="title">AERITX
                                </h4>
                                <!-- <p>The inputs are multiplied by their respective weights, summed up.</p> -->
                                <a class='ser-btn3' href='portfolios.php' title>View more</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="project-card v4">
                        <div class="empty">
                            <span>E-commerce</span>
                            <div class="projec-content">
                                <h4 class="title">ISH
                                </h4>
                                <!-- <p>The inputs are multiplied by their respective weights, summed up.</p> -->
                                <a class='ser-btn3' href='portfolios.php' title>View more</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="project-card v5">
                        <div class="empty">
                            <span>Booking Websites</span>
                            <div class="projec-content">
                                <h4 class="title">URBAN SPORTS
                                </h4>
                                <!-- <p>The inputs are multiplied by their respective weights, summed up.</p> -->
                                <a class='ser-btn3' href='portfolios.php' title>View more</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="project-card v6">
                        <div class="empty">
                            <span>Business Websites</span>
                            <div class="projec-content">
                                <h4 class="title">VP & SONS
                                </h4>
                                <!-- <p>The inputs are multiplied by their respective weights, summed up.</p> -->
                                <a class='ser-btn3' href='portfolios.php' title>View more</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="project-card v7">
                        <div class="empty">
                            <span>Business Websites</span>
                            <div class="projec-content">
                                <h4 class="title">LINK PROMOTIONS
                                </h4>
                                <!-- <p>The inputs are multiplied by their respective weights, summed up.</p> -->
                                <a class='ser-btn3' href='portfolios.php' title>View more</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="project-card v8">
                        <div class="empty">
                            <span>Business Websites</span>
                            <div class="projec-content">
                                <h4 class="title">TRANSHUB TECH
                                </h4>
                                <!-- <p>The inputs are multiplied by their respective weights, summed up.</p> -->
                                <a class='ser-btn3' href='portfolios.php' title>View more</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- 
        <div class="project-btn">
            <div class="custom-pagination"></div>
            <a class='ibt-btn ibt-btn-outline' href='service.html' title>
                <span>Explore More</span>
                <i class="icon-arrow-top"></i>
            </a>
        </div> -->
    </div>
</section>




<section class="faq-sec5 ibt-section-gap">
    <button class="sidebar-toggle"></button>
    <!-- Overlay -->
    <div class="sidebar-overlay"></div>
    <div class="container">
        <div class="row">
            <div class="col-xl-12 col-lg-12">
                <div class="faq-content5">
                    <div class="faq-content4">
                        <div class="sec-title">
                            <h2 class="title animated-heading mb-0">Frequently Asked Questions</h2>
                        </div>
                        <?php
                        $wpFaqs = [
                            ['Why should I hire a WordPress development company in Mumbai?', 'A local team knows your market, works in your time zone and can meet you in person. Technofra handles design, development, SEO and support from our Mumbai office.'],
                            ['How much does a custom WordPress website cost?', 'Cost depends on the number of pages, design complexity, features and integrations. After a short discovery call, we share a detailed quote and timeline before any work starts.'],
                            ['Do you offer WordPress e-commerce development?', 'Yes. We build WooCommerce stores with product catalogues, secure payment gateways, shipping, coupons and order management.'],
                            ['Can you build a custom plugin for my website?', 'Yes. Our WordPress plugin development team builds custom plugins for bookings, integrations, custom post types and business workflows when existing plugins fall short.'],
                            ['Will my website work on mobile and rank on Google?', 'Yes. Every site we build is mobile-first and fast-loading, with clean code, schema markup, an XML sitemap and on-page SEO set up before launch.'],
                            ['What do your WordPress maintenance services include?', 'Regular WordPress core, theme and plugin updates, backups, malware protection and technical support.'],
                            ['How can I secure my WordPress website?', 'Keep WordPress, themes and plugins updated, use strong passwords, install a security plugin, enable SSL and take regular backups. Our maintenance plans can handle all of this for you.'],
                            ['What is the difference between WordPress.com and WordPress.org?', 'WordPress.com hosts your site for you, with limited control. WordPress.org is self-hosted software that gives you full control over themes, plugins and code, and is the version used for custom business websites.'],
                        ];
                        $wpFaqLast = count($wpFaqs) - 1;
                        ?>
                        <div class="accordion4" id="accordionExample">
                            <?php foreach ($wpFaqs as $i => $faq): $n = $i + 1;
                                $open = $i === 0; ?>
                                <div class="accordion-item<?php echo $i === $wpFaqLast ? ' mb-0' : ''; ?>">
                                    <h3 class="accordion-header" id="wpFaqHeading<?php echo $n; ?>">
                                        <button class="accordion-button<?php echo $open ? '' : ' collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#wpFaq<?php echo $n; ?>" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-controls="wpFaq<?php echo $n; ?>">
                                            <span class="accordion-title">
                                                <span class="accordion-number"><?php echo sprintf('%02d', $n); ?></span>
                                                <?php echo htmlspecialchars($faq[0], ENT_QUOTES, 'UTF-8'); ?>
                                            </span>
                                            <i class="fontello icon-button-arrow-down"></i>
                                        </button>
                                    </h3>
                                    <div id="wpFaq<?php echo $n; ?>" class="accordion-collapse collapse<?php echo $open ? ' show' : ''; ?>" aria-labelledby="wpFaqHeading<?php echo $n; ?>" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <?php echo htmlspecialchars($faq[1], ENT_QUOTES, 'UTF-8'); ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<?php if ($bookCallStatus): ?>
    <div class="eep-status-alert <?php echo htmlspecialchars($bookCallStatus['type']); ?>">
        <?php echo htmlspecialchars($bookCallStatus['message']); ?>
    </div>
<?php endif; ?>
<!-- <section class="eep-hero ibt-section-gapTop" id="book-call-widget">
    <div class="eep-container container2">
        <div class="eep-contact-wrap">
            <div class="eep-calendar-card">
                <div class="eep-calendar-head">
                    <div>
                        <div class="eep-calendar-title-row">
                            <div class="eep-calendar-icon"><i class="fa fa-calendar"></i></div>
                            <h2 class="eep-calendar-title">Book A Call With Us</h2>
                        </div>
                        <p class="eep-calendar-sub pt-2">Pick a date and time to connect with one of our expert team members</p>
                    </div>
                </div>
                <div class="eep-calendar-box">
                    <div class="eep-calendar-nav">
                        <button id="prevMonth" class="eep-cal-btn" type="button">&#8249;</button>
                        <div id="monthLabel" class="eep-month-label">Month 2026</div>
                        <button id="nextMonth" class="eep-cal-btn" type="button">&#8250;</button>
                    </div>
                    <div class="eep-calendar-week">
                        <span>Sun</span><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
                    </div>
                    <div id="calendarGrid" class="eep-calendar-grid"></div>
                </div>
                <div class="eep-calendar-info">
                    <div id="selectedDatePill" class="eep-selected-date">
                        <span class="eep-pill-icon"><i class="fa fa-calendar-check-o"></i></span>
                        <span id="selectedDateText" class="eep-selected-date-text">Select Date</span>
                    </div>
                    <div class="eep-time-picker-wrap">
                        <button id="timeTrigger" class="eep-time-trigger disabled" type="button">
                            <span class="eep-pill-icon"><i class="fa fa-clock"></i></span>
                            <span id="selectedTimeText" class="eep-time-text">Select Time</span>
                            <i class="fa fa-chevron-down"></i>
                        </button>
                        <div id="timeDropdown" class="eep-time-dropdown">
                            <div id="timeGrid" class="eep-time-grid"></div>
                        </div>
                    </div>
                </div>
                <div class="eep-calendar-bottom-row">
                    <div class="eep-timezone-note">
                        <strong>Slots Time</strong>
                        <span id="viewerTimezoneNote"></span>
                        <div id="selectedLocalTimeNote" class="eep-local-time-note"></div>
                    </div>
                    <div class="mt-20 pt-3 eep-calendar-actions-inline">
                        <a href="#book-call" class="eep-btn-green" id="bookCallBtn"><i class="fa fa-phone"></i> Book A Call With Us</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="eep-right">
            <div class="eep-right-inner">
                <div class="eep-circle eep-circle-1"></div>
                <div class="eep-circle eep-circle-2"></div>
                <div class="eep-circle eep-circle-3"></div>
                <div class="eep-dot eep-dot-1"></div>
                <div class="eep-dot eep-dot-2"></div>
                <div class="eep-dot eep-dot-3"></div>
                <div class="eep-center-circle"></div>
                <div class="eep-person"><img loading="lazy" decoding="async" src="assets/images/new/book.png" alt="Book A Call"></div>
            </div>
        </div>
    </div>
</section> -->
<div class="eep-book-modal" id="bookCallModal" aria-hidden="true">
    <div class="eep-book-modal-dialog">
        <div class="eep-book-modal-head">
            <div>
                <h3>Schedule Your Call</h3>
                <p>Fill your details and we will confirm your booked slot.</p>
            </div>
            <button type="button" class="eep-book-close" id="bookCallClose" aria-label="Close">&times;</button>
        </div>
        <form class="eep-book-form" action="book-call-handler.php" method="post">
            <div class="eep-book-summary">
                <strong>Date:</strong> <span id="modalSelectedDate">Not selected</span><br>
                <div class="eep-book-summary-line"><strong>Time (IST):</strong> <span id="modalSelectedTime">Not selected</span></div>
                <div class="eep-book-summary-line"><strong>Your Local Time:</strong> <span id="modalSelectedLocalTime">Not selected</span></div>
            </div>
            <input type="hidden" name="booking_date" id="bookingDateInput">
            <input type="hidden" name="booking_time" id="bookingTimeInput">
            <input type="hidden" name="user_timezone" id="userTimezoneInput">
            <div class="eep-book-field">
                <label for="bookCallName">Name</label>
                <input type="text" id="bookCallName" name="name" placeholder="Enter your name" required>
            </div>
            <div class="eep-book-field">
                <label for="bookCallEmail">Email</label>
                <input type="email" id="bookCallEmail" name="email" placeholder="Enter your email" required>
            </div>
            <div class="eep-book-field">
                <label for="bookCallPhone">Number</label>
                <div class="eep-phone-group">
                    <select id="bookCallCountryCode" aria-label="Select country code"></select>
                    <input type="tel" id="bookCallPhone" name="phone" placeholder="Enter your phone number" pattern="[0-9\-\s()]{6,18}" title="Enter a valid phone number." required>
                </div>
            </div>
            <div class="eep-book-field">
                <label for="bookCallAgenda">Meeting Agenda</label>
                <textarea id="bookCallAgenda" name="meeting_agenda" placeholder="Enter your meeting agenda" rows="4" required></textarea>
            </div>
            <button type="submit" class="eep-book-submit">Submit Booking</button>
        </form>
    </div>
</div>


<script src='assets/js/book-call-widget.js' defer></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const headings = document.querySelectorAll(
        ".wordpress-deferred-headings .title.animated-heading"
    );

    if (!headings.length || !window.gsap || !window.ScrollTrigger) {
        return;
    }

    const initialized = new WeakSet();

    function animateHeading(title) {
        if (initialized.has(title)) return;
        initialized.add(title);

        const words = title.textContent.trim().split(/\s+/);

        title.innerHTML = words.map(function (word) {
            const letters = word.split("").map(function (letter) {
                return '<span class="letter">' + letter + '</span>';
            }).join("");

            return '<span class="word">' + letters + '</span>';
        }).join('<span class="space"> </span>');

        gsap.from(title.querySelectorAll(".letter"), {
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
    }

    if ("IntersectionObserver" in window) {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;

                animateHeading(entry.target);
                observer.unobserve(entry.target);
            });
        }, {
            rootMargin: "200px 0px",
            threshold: 0
        });

        headings.forEach(function (heading) {
            observer.observe(heading);
        });
    } else {
        headings.forEach(animateHeading);
    }
});
</script>
<?php include __DIR__ . '/footer.php'; ?>