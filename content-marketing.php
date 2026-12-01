<?php
$pageTitle = 'Content Marketing Company in Mumbai | Technofra';
$metaDescription = 'Technofra is a content marketing company in Mumbai offering content strategy, SEO blogs and website copy that bring traffic, leads and trust. Get a free quote.';
include __DIR__ . '/header.php';

?>
<style>
    /* ============================================================
   PPC LANDING PAGE — COMBINED STYLESHEET
   Covers: Hero, PPC Overview, PPC Benefits, Core Services, FAQ

   Requires: Bootstrap 5 CSS (+ JS bundle for the FAQ accordion),
   Font Awesome 6, and the "Inter" Google Font — same as in each
   individual section file.

   NOTE ON VARIABLES: a few sections used the same variable names
   (--ppc-bg, --ppc-border) with different color values. To combine
   safely without one section overwriting another, section-specific
   background/border colors are now scoped as local variables on
   each section's wrapper class instead of the global :root. Shared
   brand tokens (typography, blue, navy, muted text) stay global.
   ============================================================ */

    /* ============================================
   1. GLOBAL — RESPONSIVE TYPOGRAPHY SCALE
   Uses clamp(min, preferred, max) so text scales
   fluidly between mobile (~320px) and desktop (~1440px)
   with no media queries needed.

   clamp(MIN, PREFERRED, MAX)
   - MIN: smallest size (mobile floor)
   - PREFERRED: fluid value tied to viewport width (vw)
   - MAX: largest size (desktop ceiling)
   ============================================ */

    :root {
        /* Headings */
        --h1: clamp(2rem, 1.4rem + 3vw, 3.5rem);
        --h2: clamp(1.75rem, 1.3rem + 2.2vw, 2.75rem);
        --h3: clamp(1.5rem, 1.2rem + 1.5vw, 2.25rem);
        --h4: clamp(1.25rem, 1.1rem + 1vw, 1.75rem);
        --h5: clamp(1.125rem, 1rem + 0.6vw, 1.375rem);
        --h6: clamp(1rem, 0.95rem + 0.3vw, 1.125rem);

        /* Body text */
        --p-large: clamp(1.125rem, 1rem + 0.5vw, 1.25rem);
        --p: clamp(1rem, 0.95rem + 0.25vw, 1.0625rem);
        --p-small: clamp(0.875rem, 0.85rem + 0.15vw, 0.9375rem);
        --caption: clamp(0.75rem, 0.72rem + 0.15vw, 0.8125rem);

        /* Line heights */
        --lh-heading: 1.2;
        --lh-body: 1.6;
        --lh-tight: 1.3;

        /* Letter spacing */
        --ls-heading: -0.02em;

        /* Shared brand colors (used across every section) */
        --ppc-navy: #0d1b3e;
        --ppc-blue: #2f5cf6;
        --ppc-blue-light: #eaf0fe;
        --ppc-text-muted: #5b6270;
        --ppc-card-bg: #ffffff;

        /* Purple accent (PPC Overview section only) */
        --ppc-purple: #2f5cf6;
        --ppc-purple-light: #eaf0fe;
    }

    h1,
    .h1 {
        font-size: var(--h1);
        line-height: var(--lh-heading);
        letter-spacing: var(--ls-heading);
        font-weight: 700;
    }

    h2,
    .h2 {
        font-size: var(--h2);
        line-height: var(--lh-heading);
        letter-spacing: var(--ls-heading);
        font-weight: 700;
    }

    h3,
    .h3 {
        font-size: var(--h3);
        line-height: var(--lh-tight);
        font-weight: 600;
    }

    h4,
    .h4 {
        font-size: var(--h4);
        line-height: var(--lh-tight);
        font-weight: 600;
    }

    h5,
    .h5 {
        font-size: var(--h5);
        line-height: var(--lh-tight);
        font-weight: 600;
    }

    h6,
    .h6 {
        font-size: var(--h6);
        line-height: var(--lh-tight);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    p,
    .p {
        font-size: var(--p);
        line-height: var(--lh-body);
    }

    .p-large {
        font-size: var(--p-large);
        line-height: var(--lh-body);
    }

    .p-small {
        font-size: var(--p-small);
        line-height: var(--lh-body);
    }

    .caption,
    small {
        font-size: var(--caption);
        line-height: var(--lh-body);
    }

    body {
        font-family: 'Inter', sans-serif;
        color: var(--ppc-navy);
    }


    /* ============================================================
   2. HERO SECTION
   ("Run Smarter Ads. Get Quality Clicks. Drive Better Results.")
   ============================================================ */

    .hero-section {
        position: relative;
        /* scoped tokens — this section's own bg/border, doesn't affect others */
        --hero-bg: #eef1fb;
        --hero-border: #dfe4f5;
        background-color: var(--hero-bg);
        padding-top: 10.5rem;
        padding-bottom: clamp(3rem, 2rem + 4vw, 5.5rem);
        overflow: hidden;
    }

    .hero-container {
        max-width: 1320px;
        margin: 0 auto;
        padding-left: clamp(1rem, 0.5rem + 2vw, 2rem);
        padding-right: clamp(1rem, 0.5rem + 2vw, 2rem);
        width: 100%;
        position: relative;
        z-index: 2;
    }

    .hero-dots {
        position: absolute;
        width: 120px;
        height: 100px;
        background-image: radial-gradient(var(--ppc-blue) 1.5px, transparent 1.5px);
        background-size: 14px 14px;
        opacity: 0.2;
        z-index: 0;
    }

    .hero-dots.top-right {
        top: 2rem;
        right: 2rem;
    }

    .hero-dots.bottom-right {
        bottom: 2rem;
        right: 4rem;
    }

    /* ---- Left column ---- */

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background-color: #ffffff;
        color: var(--ppc-blue);
        font-size: var(--p-small);
        font-weight: 600;
        padding: 0.5rem 1rem;
        border: 1px solid var(--hero-border);
        border-radius: 2rem;
        margin-bottom: 1.25rem;
    }

    .hero-badge i {
        font-size: 0.8rem;
    }

    .hero-heading {
        font-size: var(--h1);
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 1.25rem;
        max-width: 16ch;
        word-wrap: break-word;
    }

    .hero-heading .text-accent {
        color: var(--ppc-blue);
    }

    .hero-heading .text-underline {
        text-decoration: underline;
        text-decoration-color: var(--ppc-blue);
        text-decoration-thickness: 3px;
        text-underline-offset: 6px;
    }

    .hero-desc {
        font-size: var(--p);
        color: var(--ppc-text-muted);
        line-height: var(--lh-body);
        max-width: 46ch;
        margin-bottom: 1.75rem;
    }

    .hero-cta-row {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1.75rem;
    }

    .hero-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        border-radius: 0.6rem;
        padding: 0.85rem 1.5rem;
        font-size: var(--p-small);
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
    }

    .hero-btn i {
        transition: transform 0.2s ease;
        font-size: 0.85rem;
    }

    .hero-btn-primary {
        background-color: var(--ppc-blue);
        color: #ffffff;
        border: 1.5px solid var(--ppc-blue);
    }

    .hero-btn-primary:hover {
        background-color: #1c46e0;
        color: #ffffff;
    }

    .hero-btn-secondary {
        background-color: transparent;
        color: var(--ppc-blue);
        border: 1.5px solid var(--ppc-blue);
    }

    .hero-btn-secondary:hover {
        background-color: var(--ppc-blue-light);
        color: var(--ppc-blue);
    }

    .hero-btn:hover i {
        transform: translateX(3px);
    }

    .hero-checklist {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.25rem 1.75rem;
    }

    .hero-check-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: var(--p-small);
        font-weight: 500;
        color: var(--ppc-navy);
        white-space: nowrap;
    }

    .hero-check-item i {
        color: var(--ppc-blue);
        font-size: 0.9rem;
    }

    /* ---- Right column: dashboard graphic ---- */

    .hero-graphic-wrap {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
    }

    .hero-graphic-wrap::before {
        content: "";
        position: absolute;
        width: 78%;
        height: 78%;
        background: radial-gradient(circle, rgba(47, 92, 246, 0.14) 0%, rgba(47, 92, 246, 0) 70%);
        border-radius: 50%;
        z-index: 0;
    }

    .hero-graphic {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 620px;
        height: auto;
        display: block;
    }

    /* ---- Hero media queries ---- */

    @media (max-width: 1919.98px) {
        .hero-container {
            max-width: 1200px;
        }
    }

    @media (max-width: 1599.98px) {
        .hero-container {
            max-width: 1100px;
        }
    }

    @media (max-width: 1399.98px) {
        .hero-heading {
            max-width: 15ch;
        }

        .hero-graphic {
            max-width: 540px;
        }
    }

    @media (max-width: 1199.98px) {
        .hero-section {
            padding-top: 5rem;
            padding-bottom: 3.5rem;
        }

        .hero-graphic {
            max-width: 460px;
        }
    }

    @media (max-width: 991.98px) {

        .hero-heading,
        .hero-desc {
            max-width: 100%;
        }

        .hero-graphic-wrap {
            margin-top: 3rem;
        }

        .hero-graphic {
            max-width: 480px;
        }

        .hero-dots {
            display: none;
        }
    }

    @media (max-width: 767.98px) {
        .hero-cta-row {
            flex-direction: column;
            align-items: stretch;
        }

        .hero-btn {
            justify-content: center;
            width: 100%;
        }

        .hero-checklist {
            gap: 0.85rem 1.25rem;
        }

        .hero-graphic {
            max-width: 400px;
        }
    }

    @media (max-width: 575.98px) {
        .hero-check-item {
            font-size: var(--caption);
        }

        .hero-graphic {
            max-width: 320px;
        }
    }

    @media (max-width: 479.98px) {
        .hero-badge {
            font-size: var(--caption);
            padding: 0.4rem 0.85rem;
        }

        .hero-checklist {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.6rem;
        }

        .hero-graphic {
            max-width: 280px;
        }
    }

    @media (max-width: 359.98px) {
        .hero-container {
            padding-left: 0.85rem;
            padding-right: 0.85rem;
        }

        .hero-graphic {
            max-width: 240px;
        }
    }

    /* Hero: shift section left + single-line, smaller heading on desktop */
    @media (min-width: 992px) {
        .hero-heading {
            font-size: clamp(1.75rem, 2.1vw, 2.375rem);
            max-width: 27ch;
        }
    }


    /* ============================================================
   3. PPC OVERVIEW SECTION
   ("We Build PPC That Drives Real Business Growth")
   ============================================================ */

    .overview-section {
        --overview-bg: #ffffff;
        --overview-border: #dfe4f5;
        background-color: var(--overview-bg);
        padding-top: clamp(3rem, 2rem + 4vw, 5.5rem);
        padding-bottom: clamp(3rem, 2rem + 4vw, 5.5rem);
    }

    .overview-container {
        max-width: 1320px;
        margin: 0 auto;
        padding-left: clamp(1rem, 0.5rem + 2vw, 2rem);
        padding-right: clamp(1rem, 0.5rem + 2vw, 2rem);
        width: 100%;
    }

    /* ---- Left: photo panel ---- */

    .overview-photo-wrap {
        position: relative;
        border-radius: 1.25rem;
        overflow: hidden;
        background: linear-gradient(160deg, #7b97f9 0%, #2f5cf6 100%);
        display: flex;
        align-items: flex-end;
        justify-content: center;
    }

    .overview-photo {
        width: 100%;
        height: auto;
        display: block;
    }

    /* ---- Right column ---- */

    .overview-right-col {
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    @media (min-width: 992px) {
        .overview-right-col {
            padding-left: clamp(2.25rem, 4vw, 5rem);
        }
    }

    .overview-top-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 0.5rem;
    }

    .overview-eyebrow {
        font-size: var(--p-small);
        font-weight: 700;
        color: var(--ppc-purple);
        letter-spacing: 0.06em;
    }

    .overview-location-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background-color: var(--ppc-purple-light);
        color: var(--ppc-purple);
        font-size: var(--p-small);
        font-weight: 600;
        padding: 0.5rem 1rem;
        border-radius: 2rem;
        white-space: nowrap;
    }

    .overview-heading {
        font-size: clamp(1.5rem, 0.95rem + 1vw, 2rem);
        text-wrap: balance;
        font-weight: 800;
        line-height: 1.2;
        margin: 0.5rem 0 1.25rem;
        max-width: none;
        word-wrap: break-word;
    }

    .overview-heading .text-accent {
        color: var(--ppc-purple);
    }

    .overview-desc {
        font-size: var(--p);
        color: var(--ppc-text-muted);
        line-height: var(--lh-body);
        margin-bottom: 1.25rem;
        max-width: none;
    }

    .overview-focus-label {
        font-size: var(--p-small);
        font-weight: 700;
        color: var(--ppc-purple);
        letter-spacing: 0.04em;
        margin-bottom: 0.35rem;
        margin-top: 0.5rem;
    }

    .overview-focus-sub {
        font-size: var(--p-small);
        color: var(--ppc-text-muted);
        margin-bottom: 1.25rem;
    }

    .overview-desc+.overview-focus-sub {
        margin-top: -0.85rem;
    }

    /* ---- Focus area chips ---- */

    .focus-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.85rem;
        margin-bottom: 1.75rem;
    }

    .focus-chip {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        border: 1px solid var(--overview-border);
        border-radius: 0.7rem;
        padding: 0.85rem 0.9rem;
        background-color: #ffffff;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .focus-chip:hover {
        border-color: var(--ppc-purple);
        box-shadow: 0 4px 14px rgba(47, 92, 246, 0.1);
    }

    .focus-chip i {
        flex-shrink: 0;
        color: var(--ppc-purple);
        font-size: 1.05rem;
        width: 1.3rem;
        text-align: center;
    }

    .focus-chip span {
        font-size: var(--p-small);
        font-weight: 600;
        color: var(--ppc-navy);
        min-width: 0;
        word-wrap: break-word;
        line-height: var(--lh-tight);
    }

    /* Last row has 3 items in the reference (7 total in a 4-col grid) */
    /* .focus-grid .focus-chip:nth-child(5) {
        grid-column: 1;
    }

    .focus-grid .focus-chip:nth-child(6) {
        grid-column: 2;
    }

    .focus-grid .focus-chip:nth-child(7) {
        grid-column: 3;
    } */

    /* ---- CTA button ---- */

    .overview-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.65rem;
        background-color: var(--ppc-purple);
        color: #ffffff;
        border: none;
        border-radius: 0.6rem;
        padding: 0.85rem 1.6rem;
        font-size: var(--p-small);
        font-weight: 600;
        text-decoration: none;
        align-self: flex-start;
        transition: background-color 0.2s ease, transform 0.2s ease;
    }

    .overview-btn i {
        transition: transform 0.2s ease;
    }

    .overview-btn:hover {
        background-color: #1c46e0;
        color: #ffffff;
    }

    .overview-btn:hover i {
        transform: translateX(3px);
    }

    /* ---- Overview media queries ---- */

    @media (max-width: 1919.98px) {
        .overview-container {
            max-width: 1200px;
        }
    }

    @media (max-width: 1599.98px) {
        .overview-container {
            max-width: 1100px;
        }
    }

    @media (max-width: 1399.98px) {
        .overview-heading {
            max-width: none;
        }

        .focus-grid {
            grid-template-columns: repeat(3, 1fr);
        }

        .focus-grid .focus-chip:nth-child(5) {
            grid-column: auto;
        }

        .focus-grid .focus-chip:nth-child(6) {
            grid-column: auto;
        }

        .focus-grid .focus-chip:nth-child(7) {
            grid-column: auto;
        }
    }

    @media (max-width: 1199.98px) {
        .overview-section {
            padding-top: 3.5rem;
            padding-bottom: 3.5rem;
        }

    }

    @media (max-width: 991.98px) {
        .overview-photo-wrap {
            max-width: 460px;
            margin: 0 auto 2.5rem;
        }

        .overview-heading,
        .overview-desc {
            max-width: 100%;
        }

        .focus-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 767.98px) {
        .overview-top-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.75rem;
        }

        .focus-chip {
            padding: 0.75rem;
        }
    }

    @media (max-width: 575.98px) {
        .focus-grid {
            grid-template-columns: 1fr;
            gap: 0.65rem;
        }

        .overview-btn {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 479.98px) {
        .overview-location-badge {
            font-size: var(--caption);
            padding: 0.4rem 0.8rem;
        }

        .overview-photo-wrap {
            border-radius: 1rem;
        }
    }

    @media (max-width: 359.98px) {
        .overview-container {
            padding-left: 0.85rem;
            padding-right: 0.85rem;
        }

        .focus-chip {
            gap: 0.5rem;
            padding: 0.65rem;
        }

        .focus-chip i {
            font-size: 0.9rem;
        }
    }


    /* ============================================================
   4. PPC BENEFITS SECTION
   ("Why businesses invest in PPC advertising")
   ============================================================ */

    .ppc-section {
        --benefits-bg: #f7f8fb;
        --benefits-border: #e4e6ee;
        background-color: var(--benefits-bg);
        padding-top: clamp(3rem, 2rem + 4vw, 6rem);
        padding-bottom: clamp(3rem, 2rem + 4vw, 6rem);
        overflow: hidden;
    }

    .ppc-container {
        max-width: 1320px;
        margin: 0 auto;
        padding-left: clamp(1rem, 0.5rem + 2vw, 2rem);
        padding-right: clamp(1rem, 0.5rem + 2vw, 2rem);
        width: 100%;
    }

    /* ---- Left column ---- */

    .ppc-eyebrow {
        display: inline-block;
        font-size: var(--p-small);
        font-weight: 600;
        color: var(--ppc-blue);
        margin-bottom: 1rem;
        letter-spacing: 0.01em;
    }

    .ppc-heading {
        font-size: var(--h1);
        font-weight: 800;
        color: var(--ppc-navy);
        line-height: 1.15;
        margin-bottom: 1.25rem;
        max-width: 22ch;
        word-wrap: break-word;
    }

    .ppc-desc {
        font-size: var(--p);
        color: var(--ppc-text-muted);
        line-height: var(--lh-body);
        max-width: 42ch;
        margin-bottom: 1.75rem;
    }

    .ppc-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        background-color: #ffffff;
        color: var(--ppc-blue);
        border: 1.5px solid var(--ppc-blue);
        border-radius: 0.5rem;
        padding: 0.7rem 1.4rem;
        font-size: var(--p-small);
        font-weight: 600;
        text-decoration: none;
        transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
        white-space: nowrap;
    }

    .ppc-btn i {
        transition: transform 0.2s ease;
    }

    .ppc-btn:hover {
        background-color: var(--ppc-blue);
        color: #ffffff;
    }

    .ppc-btn:hover i {
        transform: translateX(3px);
    }

    .ppc-stat-wrap {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        margin-top: clamp(2rem, 1.5rem + 2vw, 3.5rem);
        flex-wrap: wrap;
    }

    .ppc-stat-number {
        font-size: clamp(2.75rem, 2rem + 3vw, 4rem);
        font-weight: 800;
        color: var(--ppc-blue);
        line-height: 1;
        white-space: nowrap;
    }

    .ppc-stat-desc {
        font-size: var(--p-small);
        color: var(--ppc-text-muted);
        line-height: var(--lh-tight);
        max-width: 26ch;
        padding-top: 0.35rem;
    }

    /* ---- Right column: feature list ---- */

    .ppc-feature-list {
        display: flex;
        flex-direction: column;
    }

    .ppc-feature-item {
        display: flex;
        align-items: flex-start;
        gap: 1.25rem;
        padding: 1.5rem 0;
        border-bottom: 1px solid var(--benefits-border);
    }

    .ppc-feature-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .ppc-feature-item:first-child {
        padding-top: 0;
    }

    .ppc-icon-circle {
        flex-shrink: 0;
        width: clamp(48px, 3.2vw + 30px, 56px);
        height: clamp(48px, 3.2vw + 30px, 56px);
        border-radius: 50%;
        background-color: var(--ppc-blue-light);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .ppc-icon-circle i {
        font-size: clamp(1.1rem, 1vw + 0.8rem, 1.35rem);
        color: var(--ppc-blue);
    }

    .ppc-feature-content {
        min-width: 0;
        /* prevents text overflow in flex children */
        flex: 1 1 auto;
    }

    .ppc-feature-title {
        font-size: var(--p-large);
        font-weight: 700;
        color: var(--ppc-navy);
        margin-bottom: 0.4rem;
    }

    .ppc-feature-text {
        font-size: var(--p-small);
        color: var(--ppc-text-muted);
        line-height: var(--lh-body);
        margin-bottom: 0;
        word-wrap: break-word;
    }

    /* ---- Benefits media queries ---- */

    @media (max-width: 1919.98px) {
        .ppc-container {
            max-width: 1200px;
        }
    }

    @media (max-width: 1599.98px) {
        .ppc-container {
            max-width: 1100px;
        }
    }

    @media (max-width: 1399.98px) {
        .ppc-heading {
            max-width: 20ch;
        }
    }

    @media (max-width: 1199.98px) {
        .ppc-section {
            padding-top: 3.5rem;
            padding-bottom: 3.5rem;
        }

        .ppc-feature-item {
            gap: 1rem;
        }
    }

    @media (max-width: 991.98px) {

        .ppc-heading,
        .ppc-desc {
            max-width: 100%;
        }

        .ppc-left-col {
            margin-bottom: 2.5rem;
        }

        .ppc-stat-wrap {
            margin-top: 2rem;
        }
    }

    @media (max-width: 767.98px) {
        .ppc-feature-item {
            padding: 1.25rem 0;
            gap: 0.9rem;
        }

        .ppc-icon-circle {
            width: 44px;
            height: 44px;
        }

        .ppc-btn {
            width: 100%;
            justify-content: center;
        }

        .ppc-stat-wrap {
            gap: 0.75rem;
        }
    }

    @media (max-width: 575.98px) {
        .ppc-eyebrow {
            margin-bottom: 0.75rem;
        }

        .ppc-heading {
            margin-bottom: 1rem;
        }

        .ppc-desc {
            margin-bottom: 1.5rem;
        }

        .ppc-feature-title {
            margin-bottom: 0.25rem;
        }
    }

    @media (max-width: 479.98px) {
        .ppc-feature-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.75rem;
        }

        .ppc-stat-wrap {
            flex-direction: column;
            gap: 0.5rem;
        }

        .ppc-stat-desc {
            max-width: 100%;
            padding-top: 0;
        }
    }

    @media (max-width: 359.98px) {
        .ppc-container {
            padding-left: 0.85rem;
            padding-right: 0.85rem;
        }

        .ppc-btn {
            padding: 0.6rem 1rem;
        }
    }


    /* ============================================================
   5. CORE PPC SERVICES SECTION
   ("Core PPC Services We Offer" — 6-card grid)
   ============================================================ */

    .services-section {
        position: relative;
        --services-bg: #f7f8fb;
        --services-border: #eceef5;
        background-color: var(--services-bg);
        padding-top: clamp(3rem, 2rem + 4vw, 5.5rem);
        padding-bottom: clamp(3rem, 2rem + 4vw, 5.5rem);
        overflow: hidden;
        isolation: isolate;
    }

    .services-container {
        max-width: 1320px;
        margin: 0 auto;
        padding-left: clamp(1rem, 0.5rem + 2vw, 2rem);
        padding-right: clamp(1rem, 0.5rem + 2vw, 2rem);
        width: 100%;
        position: relative;
        z-index: 2;
    }

    /* ---- Decorative background elements ---- */

    .services-section::before,
    .services-section::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(47, 92, 246, 0.10) 0%, rgba(47, 92, 246, 0) 70%);
        z-index: 0;
    }

    .services-section::before {
        width: 340px;
        height: 340px;
        top: -120px;
        left: -140px;
    }

    .services-section::after {
        width: 380px;
        height: 380px;
        bottom: -160px;
        right: -140px;
    }

    .services-dots {
        position: absolute;
        width: 110px;
        height: 90px;
        background-image: radial-gradient(var(--ppc-blue) 1.5px, transparent 1.5px);
        background-size: 14px 14px;
        opacity: 0.25;
        z-index: 0;
    }

    .services-dots.top-right {
        top: 1.5rem;
        right: 1.5rem;
    }

    .services-dots.bottom-left {
        bottom: 1.5rem;
        left: 1.5rem;
    }

    /* ---- Header ---- */

    .services-header {
        text-align: center;
        max-width: 700px;
        margin: 0 auto clamp(2rem, 1.5rem + 2vw, 3.5rem);
    }

    .services-eyebrow {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.85rem;
        font-size: var(--p-small);
        font-weight: 700;
        color: var(--ppc-blue);
        letter-spacing: 0.08em;
        margin-bottom: 1rem;
    }

    .services-eyebrow .line {
        height: 1px;
        width: 32px;
        background-color: var(--ppc-blue);
        opacity: 0.5;
        flex-shrink: 0;
    }

    .services-heading {
        font-size: min(2rem, 4.4vw);
        white-space: nowrap;
        font-weight: 800;
        line-height: 1.2;
        color: var(--ppc-navy);
        margin-bottom: 0;
    }

    .services-heading .text-accent {
        color: var(--ppc-blue);
    }

    .services-heading--two-line {
        font-size: min(1.875rem, 4.4vw);
        white-space: normal;
        text-wrap: balance;
        text-align: center;
    }

    /* ---- Services: vertical tabs (desktop) / accordion (mobile) ---- */

    .svc-tabs {
        max-width: 1100px;
        margin: 0 auto;
    }

    .svc-item+.svc-item {
        margin-top: 0.75rem;
    }

    .svc-tab {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 0.9rem;
        padding: 0.85rem 1rem;
        background-color: var(--ppc-card-bg);
        border: 1px solid var(--services-border);
        border-radius: 0.85rem;
        color: var(--ppc-navy);
        font-size: var(--p);
        font-weight: 600;
        text-align: left;
        cursor: pointer;
        transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
    }

    .svc-tab:hover {
        border-color: var(--ppc-blue);
    }

    .svc-tab:focus-visible {
        outline: 2px solid var(--ppc-blue);
        outline-offset: 2px;
    }

    .svc-tab-icon {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background-color: var(--ppc-blue-light);
        color: var(--ppc-blue);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1rem;
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .svc-tab-title {
        flex: 1;
        line-height: 1.35;
    }

    .svc-tab-arrow {
        font-size: 0.8rem;
        color: var(--ppc-blue);
        transition: transform 0.2s ease, color 0.2s ease;
    }

    .svc-item.is-active .svc-tab {
        background-color: var(--ppc-blue);
        border-color: var(--ppc-blue);
        color: #ffffff;
        box-shadow: 0 8px 22px rgba(47, 92, 246, 0.25);
    }

    .svc-item.is-active .svc-tab-icon {
        background-color: rgba(255, 255, 255, 0.18);
        color: #ffffff;
    }

    .svc-item.is-active .svc-tab-arrow {
        color: #ffffff;
    }

    .svc-panel {
        display: none;
        background-color: var(--ppc-card-bg);
        border: 1px solid var(--services-border);
        border-radius: 1rem;
        padding: clamp(1.5rem, 1rem + 1.2vw, 2.25rem);
        box-shadow: 0 10px 28px rgba(13, 27, 62, 0.07);
    }

    .svc-item.is-active .svc-panel {
        display: block;
        animation: svcFade 0.3s ease;
    }

    @keyframes svcFade {
        from {
            opacity: 0;
            transform: translateY(6px);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }

    .svc-panel-icon {
        width: clamp(64px, 4vw + 44px, 80px);
        height: clamp(64px, 4vw + 44px, 80px);
        border-radius: 50%;
        background-color: var(--ppc-blue-light);
        color: var(--ppc-blue);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: clamp(1.4rem, 1rem + 1vw, 1.9rem);
        margin-bottom: 1.25rem;
    }

    .svc-panel-title {
        font-size: clamp(1.25rem, 1rem + 0.8vw, 1.6rem);
        font-weight: 800;
        line-height: 1.3;
        color: var(--ppc-navy);
        margin-bottom: 1rem;
    }

    .svc-panel-text {
        font-size: var(--p);
        color: var(--ppc-text-muted);
        line-height: var(--lh-body);
        margin-bottom: 0;
    }

    /* Desktop: list on the left, open panel on the right */
    @media (min-width: 992px) {
        .svc-tabs {
            display: grid;
            grid-template-columns: minmax(300px, 5fr) 7fr;
            grid-template-rows: repeat(7, auto);
            column-gap: clamp(3rem, 1rem + 4.5vw, 6rem);
            row-gap: 0.75rem;
            align-items: stretch;
        }

        .svc-item {
            display: contents;
        }

        .svc-tab {
            grid-column: 1;
        }

        /* All panels share one cell spanning the whole list, so the box is
           always exactly as tall as the list (top and bottom edges line up)
           and the same size for every service */
        .svc-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            visibility: hidden;
            grid-column: 2;
            grid-row: 1 / -1;
        }

        .svc-tab {
            padding: 0.75rem 1rem;
        }

        .svc-tab-icon {
            width: 38px;
            height: 38px;
        }

        .svc-item.is-active .svc-panel {
            display: flex;
            visibility: visible;
        }

        .svc-item.is-active .svc-tab-arrow {
            transform: translateX(3px);
        }
    }

    /* Mobile: accordion, panel opens under its tab */
    @media (max-width: 991.98px) {
        .svc-tab-arrow {
            transform: rotate(90deg);
        }

        .svc-item.is-active .svc-tab-arrow {
            transform: rotate(-90deg);
        }

        .svc-item.is-active .svc-panel {
            margin-top: 0.6rem;
            box-shadow: none;
        }

        .svc-panel-icon {
            display: none;
        }
    }

    /* ---- Services panel: context image fills the whole box, dark overlay, white text ---- */

    .svc-panel {
        position: relative;
        border: none;
        background-color: #0d1b3e;
        background-image:
            linear-gradient(100deg, rgba(8, 18, 52, 0.94) 0%, rgba(11, 26, 78, 0.86) 40%, rgba(16, 38, 120, 0.5) 72%, rgba(47, 92, 246, 0.12) 100%),
            var(--svc-bg, none);
        background-repeat: no-repeat;
        background-position: center, right center;
        background-size: cover, cover;
        box-shadow: 0 14px 34px rgba(13, 27, 62, 0.22);
    }

    .svc-panel-body {
        position: relative;
        z-index: 1;
    }

    .svc-panel .svc-panel-icon {
        background-color: rgba(255, 255, 255, 0.14);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.25);
    }

    .svc-panel .svc-panel-title {
        color: #ffffff;
    }

    .svc-panel .svc-panel-text {
        color: rgba(255, 255, 255, 0.86);
    }

    @media (min-width: 992px) {
        .svc-panel-body {
            max-width: 58%;
        }
    }

    @media (max-width: 991.98px) {
        /* narrower box: text spans the width, so darken the image evenly */
        .svc-panel {
            background-image:
                linear-gradient(180deg, rgba(8, 18, 52, 0.88) 0%, rgba(11, 26, 78, 0.82) 100%),
                var(--svc-bg, none);
        }
    }

    /* ---- "What Does..." Contact Us button under the image ---- */

    .overview-photo-cta {
        display: flex;
        justify-content: center;
        margin-top: 1.5rem;
    }

    .overview-photo-cta .overview-btn {
        align-self: auto;
    }

    @media (max-width: 991.98px) {
        .overview-photo-cta {
            margin-top: -1rem;
        }
    }

    /* ---- Cards grid ---- */

    .service-card {
        background-color: var(--ppc-card-bg);
        border: 1px solid var(--services-border);
        border-radius: 1rem;
        padding: clamp(1.75rem, 1.4rem + 1.2vw, 2.25rem) clamp(1.25rem, 1rem + 1vw, 1.75rem);
        height: 100%;
        text-align: center;
        box-shadow: 0 4px 18px rgba(13, 27, 62, 0.05);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .service-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 28px rgba(13, 27, 62, 0.09);
    }

    .service-icon-circle {
        width: clamp(64px, 4vw + 44px, 80px);
        height: clamp(64px, 4vw + 44px, 80px);
        border-radius: 50%;
        background-color: var(--ppc-blue-light);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.25rem;
        flex-shrink: 0;
    }

    .service-icon-circle i {
        font-size: clamp(1.5rem, 1vw + 1.2rem, 1.9rem);
        color: var(--ppc-blue);
    }

    /* Meta icon cluster: infinity glyph + brand icons stacked */
    .service-icon-circle.meta-icons {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.15rem;
    }

    .meta-icons .meta-infinity {
        font-size: clamp(1.3rem, 1vw + 1rem, 1.6rem);
        color: var(--ppc-blue);
        line-height: 1;
    }

    .meta-icons .meta-brand-row {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        line-height: 1;
    }

    .meta-icons .fa-facebook {
        color: #1877f2;
        font-size: clamp(0.95rem, 0.8vw + 0.7rem, 1.15rem);
    }

    .meta-icons .fa-instagram {
        font-size: clamp(0.95rem, 0.8vw + 0.7rem, 1.15rem);
        background: radial-gradient(circle at 30% 107%, #fdf497 0%, #fdf497 5%, #fd5949 45%, #d6249f 60%, #285AEB 90%);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .service-title {
        font-size: var(--p-large);
        font-weight: 700;
        color: var(--ppc-navy);
        margin-bottom: 0.75rem;
        word-wrap: break-word;
    }

    .service-text {
        font-size: var(--p-small);
        color: var(--ppc-text-muted);
        line-height: var(--lh-body);
        margin-bottom: 1.25rem;
        word-wrap: break-word;
    }

    .service-underline {
        width: 32px;
        height: 2px;
        background-color: var(--ppc-blue);
        margin: 0 auto;
        border-radius: 2px;
    }

    /* ---- Services media queries ---- */

    @media (max-width: 1919.98px) {
        .services-container {
            max-width: 1200px;
        }
    }

    @media (max-width: 1599.98px) {
        .services-container {
            max-width: 1100px;
        }
    }

    @media (max-width: 1399.98px) {
        .services-header {
            max-width: 620px;
        }
    }

    @media (max-width: 1199.98px) {
        .services-section {
            padding-top: 3.5rem;
            padding-bottom: 3.5rem;
        }

        .service-card {
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }
    }

    @media (max-width: 991.98px) {
        .services-header {
            max-width: 90%;
        }

        .service-card {
            margin-bottom: 1.5rem;
        }

        .services-dots {
            width: 80px;
            height: 70px;
        }
    }

    @media (max-width: 767.98px) {
        .services-eyebrow .line {
            width: 20px;
        }

        .service-card {
            margin-bottom: 1.25rem;
        }

        .services-section::before,
        .services-section::after {
            width: 220px;
            height: 220px;
        }
    }

    @media (max-width: 575.98px) {
        .services-header {
            margin-bottom: 2rem;
        }

        .service-card {
            padding: 1.75rem 1.25rem;
        }

        .services-dots {
            display: none;
        }
    }

    @media (max-width: 479.98px) {
        .services-eyebrow {
            gap: 0.5rem;
        }

        .services-eyebrow .line {
            width: 14px;
        }

        .service-icon-circle {
            margin-bottom: 1rem;
        }
    }

    @media (max-width: 359.98px) {
        .services-container {
            padding-left: 0.85rem;
            padding-right: 0.85rem;
        }

        .service-card {
            padding: 1.5rem 1rem;
        }
    }


    /* ============================================================
   6. FAQ SECTION
   ("Frequently Asked Questions" — accordion, needs Bootstrap JS)
   ============================================================ */

    .faq-section {
        --faq-bg: #eef1f8;
        --faq-item-bg: #f4f6fb;
        background-color: var(--faq-bg);
        padding-top: clamp(3rem, 2rem + 4vw, 5.5rem);
        padding-bottom: clamp(3rem, 2rem + 4vw, 5.5rem);
    }

    .faq-container {
        max-width: 1320px;
        margin: 0 auto;
        padding-left: clamp(1rem, 0.5rem + 2vw, 2rem);
        padding-right: clamp(1rem, 0.5rem + 2vw, 2rem);
        width: 100%;
    }

    /* ---- Left column ---- */

    .faq-left-col {
        display: flex;
        flex-direction: column;
    }

    .faq-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        align-self: flex-start;
        background-color: var(--ppc-card-bg);
        color: var(--ppc-blue);
        font-size: var(--p-small);
        font-weight: 600;
        padding: 0.5rem 1rem;
        border-radius: 2rem;
        box-shadow: 0 2px 8px rgba(13, 27, 62, 0.06);
        margin-bottom: 1.25rem;
    }

    .faq-badge i {
        font-size: var(--p-small);
    }

    .faq-heading {
        font-size: var(--h1);
        font-weight: 800;
        line-height: 1.15;
        margin-bottom: 1rem;
        max-width: 16ch;
        word-wrap: break-word;
    }

    .faq-heading .text-accent {
        color: var(--ppc-blue);
    }

    .faq-desc {
        font-size: var(--p);
        color: var(--ppc-text-muted);
        line-height: var(--lh-body);
        max-width: 40ch;
        margin-bottom: clamp(1.5rem, 1rem + 2vw, 2.5rem);
    }

    .faq-illustration-wrap {
        position: relative;
        display: flex;
        align-items: flex-end;
        margin-top: auto;
    }

    .faq-illustration-wrap::before {
        content: "";
        position: absolute;
        bottom: 0;
        left: 5%;
        width: 90%;
        height: 40%;
        background: var(--ppc-blue);
        opacity: 0.08;
        border-radius: 50%;
        filter: blur(20px);
        z-index: 0;
    }

    .faq-illustration {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 380px;
        height: auto;
        display: block;
    }

    .faq-underline {
        width: 48px;
        height: 3px;
        background-color: var(--ppc-blue);
        border-radius: 3px;
        margin-bottom: 1.5rem;
    }

    /* ---- Right column: accordion ---- */

    .faq-accordion .accordion-item {
        background-color: var(--faq-item-bg);
        border: none;
        border-radius: 0.85rem !important;
        margin-bottom: 0.85rem;
        overflow: hidden;
    }

    .faq-accordion .accordion-item:last-child {
        margin-bottom: 0;
    }

    .faq-accordion .accordion-item.active-item {
        background-color: var(--ppc-card-bg);
        box-shadow: 0 6px 20px rgba(13, 27, 62, 0.08);
    }

    .faq-accordion .accordion-button {
        display: flex;
        align-items: center;
        gap: 1rem;
        background-color: transparent;
        color: var(--ppc-navy);
        font-size: var(--p);
        font-weight: 600;
        padding: 1.1rem 1.25rem;
        box-shadow: none !important;
    }

    .faq-accordion .accordion-button:not(.collapsed) {
        background-color: transparent;
        color: var(--ppc-navy);
    }

    .faq-accordion .accordion-button::after {
        display: none;
        /* remove default bootstrap chevron, using custom +/- */
    }

    .faq-num {
        flex-shrink: 0;
        width: clamp(28px, 1.6vw + 22px, 32px);
        height: clamp(28px, 1.6vw + 22px, 32px);
        border-radius: 50%;
        background-color: var(--ppc-blue);
        color: #ffffff;
        font-size: var(--caption);
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .faq-q-text {
        flex: 1 1 auto;
        min-width: 0;
        word-wrap: break-word;
        text-align: left;
    }

    .faq-toggle-icon {
        flex-shrink: 0;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: 1.5px solid var(--ppc-blue);
        color: var(--ppc-blue);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .accordion-button:not(.collapsed) .faq-toggle-icon {
        background-color: var(--ppc-blue);
        color: #ffffff;
    }

    .faq-toggle-icon .icon-minus {
        display: none;
    }

    .accordion-button:not(.collapsed) .icon-plus {
        display: none;
    }

    .accordion-button:not(.collapsed) .icon-minus {
        display: inline-block;
    }

    .faq-accordion .accordion-body {
        padding: 0 1.25rem 1.25rem calc(1.25rem + clamp(28px, 1.6vw + 22px, 32px) + 1rem);
        font-size: var(--p-small);
        color: var(--ppc-text-muted);
        line-height: var(--lh-body);
    }

    /* ---- FAQ: centred heading + two-column accordion ---- */

    .faq-header {
        text-align: center;
        margin-bottom: clamp(2rem, 1.5rem + 2vw, 3rem);
    }

    .faq-header .faq-heading {
        max-width: none;
        margin: 0 auto;
    }

    .faq-accordion--two {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.85rem clamp(1rem, 0.5rem + 1.5vw, 1.75rem);
        align-items: start;
        max-width: 1200px;
        margin: 0 auto;
    }

    @media (max-width: 991.98px) {
        .faq-accordion--two {
            grid-template-columns: 1fr;
        }
    }

    /* ---- FAQ media queries ---- */

    @media (max-width: 1919.98px) {
        .faq-container {
            max-width: 1200px;
        }
    }

    @media (max-width: 1599.98px) {
        .faq-container {
            max-width: 1100px;
        }
    }

    @media (max-width: 1399.98px) {
        .faq-heading {
            max-width: 15ch;
        }

        .faq-illustration {
            max-width: 320px;
        }
    }

    @media (max-width: 1199.98px) {
        .faq-section {
            padding-top: 3.5rem;
            padding-bottom: 3.5rem;
        }

        .faq-illustration {
            max-width: 280px;
        }
    }

    @media (max-width: 991.98px) {

        .faq-heading,
        .faq-desc {
            max-width: 100%;
        }

        .faq-left-col {
            margin-bottom: 2.5rem;
        }

        .faq-illustration-wrap {
            justify-content: center;
            margin-top: 1.5rem;
        }

        .faq-illustration {
            max-width: 260px;
        }
    }

    @media (max-width: 767.98px) {
        .faq-accordion .accordion-button {
            padding: 1rem;
            gap: 0.75rem;
        }

        .faq-accordion .accordion-body {
            padding: 0 1rem 1rem calc(1rem + 28px + 0.75rem);
        }

        .faq-illustration {
            max-width: 220px;
        }
    }

    @media (max-width: 575.98px) {
        .faq-badge {
            font-size: var(--caption);
            padding: 0.4rem 0.85rem;
        }

        .faq-accordion .accordion-button {
            gap: 0.6rem;
        }

        .faq-q-text {
            font-size: var(--p-small);
        }
    }

    @media (max-width: 479.98px) {
        .faq-accordion .accordion-body {
            padding: 0 0.85rem 1rem 0.85rem;
            /* drop the number-aligned indent, full width text */
        }

        .faq-num {
            width: 26px;
            height: 26px;
        }

        .faq-toggle-icon {
            width: 24px;
            height: 24px;
        }

        .faq-illustration {
            max-width: 190px;
        }
    }

    @media (max-width: 359.98px) {
        .faq-container {
            padding-left: 0.85rem;
            padding-right: 0.85rem;
        }

        .faq-accordion .accordion-button {
            padding: 0.85rem;
        }

        .faq-illustration {
            max-width: 160px;
        }
    }

    /* ============================================================
   7. CONTENT MARKETING PAGE ADDITIONS
   (reuse the sections above for the content from content-marketing.md)
   ============================================================ */

    .ppc-section {
        --overview-border: #dfe4f5;
    }

    .overview-section {
        --benefits-border: #e4e6ee;
    }

    /* ---- "Why Choose Technofra": split layout ---- */

    .why-split-heading {
        font-size: min(1.875rem, 6.5vw);
        white-space: normal;
        text-wrap: balance;
        text-align: left;
    }

    /* Desktop: slightly larger heading, wrapped into four lines */
    @media (min-width: 992px) {
        .why-split-heading {
            font-size: min(2.125rem, 2.6vw);
            max-width: 12.5em;
        }
    }

    .why-split .services-desc {
        margin-left: 0;
        margin-right: 0;
        text-align: left;
    }

    .why-split-desc {
        margin-top: 1rem;
    }

    .why-split .why-split-closing {
        margin-top: 1.5rem;
        padding-left: 1.1rem;
        border-left: 3px solid var(--ppc-blue);
    }

    .why-split-cta {
        margin-top: 1.75rem;
    }

    .why-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: clamp(0.9rem, 0.6rem + 0.8vw, 1.25rem);
    }

    .why-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1.25rem;
        background-color: #f7f9fe;
        border: 1px solid var(--services-border);
        border-radius: 1rem;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
    }

    .why-item:hover {
        background-color: #ffffff;
        border-color: rgba(47, 92, 246, 0.35);
        box-shadow: 0 8px 22px rgba(13, 27, 62, 0.07);
    }

    .why-icon {
        width: 44px;
        height: 44px;
        border-radius: 0.75rem;
        background-color: var(--ppc-blue-light);
        color: var(--ppc-blue);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.05rem;
    }

    .why-title {
        font-size: var(--p);
        font-weight: 700;
        color: var(--ppc-navy);
        line-height: 1.35;
        margin-bottom: 0.35rem;
    }

    .why-text {
        font-size: var(--p-small);
        color: var(--ppc-text-muted);
        line-height: var(--lh-body);
        margin-bottom: 0;
    }

    @media (max-width: 575.98px) {
        .why-grid {
            grid-template-columns: 1fr;
        }

        .why-item {
            padding: 1.1rem;
        }
    }

    /* ---- "Industries We Create Content For": centred icon tile grid ---- */

    .ind-header {
        text-align: center;
        margin-bottom: clamp(2rem, 1.5rem + 2vw, 3.25rem);
    }

    .ind-heading {
        font-size: min(2.375rem, 7vw);
        max-width: none;
        margin: 0 auto;
        text-wrap: balance;
    }

    .ind-heading .text-accent {
        color: var(--ppc-blue);
    }

    .ind-section .ind-desc {
        max-width: 640px;
        margin: 0.5rem auto 0;
        text-align: center;
    }

    .ind-section .ind-desc--after {
        max-width: 760px;
        margin-top: clamp(2rem, 1.5rem + 2vw, 3rem);
        margin-bottom: 0;
    }

    /* when that paragraph sits directly under the heading, keep it close */
    .ind-header .ind-desc--after {
        margin-top: 1rem;
    }

    .ind-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: clamp(0.9rem, 0.6rem + 0.8vw, 1.5rem);
        max-width: 1100px;
        margin: 0 auto;
    }

    .ind-tile {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
        text-align: center;
        gap: 1rem;
        padding: clamp(1.4rem, 1rem + 1vw, 2rem) 1rem;
        background-color: #ffffff;
        border: 1px solid var(--benefits-border);
        border-radius: 1rem;
        box-shadow: 0 4px 16px rgba(13, 27, 62, 0.04);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }

    .ind-tile:hover {
        transform: translateY(-4px);
        border-color: rgba(47, 92, 246, 0.35);
        box-shadow: 0 12px 28px rgba(13, 27, 62, 0.08);
    }

    .ind-icon {
        width: clamp(56px, 3vw + 40px, 68px);
        height: clamp(56px, 3vw + 40px, 68px);
        border-radius: 50%;
        background-color: var(--ppc-blue-light);
        color: var(--ppc-blue);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: clamp(1.3rem, 1rem + 0.6vw, 1.6rem);
        flex-shrink: 0;
        transition: background-color 0.25s ease, color 0.25s ease;
    }

    .ind-tile:hover .ind-icon {
        background-color: var(--ppc-blue);
        color: #ffffff;
    }

    .ind-name {
        font-size: var(--p);
        font-weight: 600;
        color: var(--ppc-navy);
        line-height: 1.35;
    }

    @media (max-width: 991.98px) {
        .ind-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 767.98px) {
        .ind-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 359.98px) {
        .ind-tile {
            padding: 1.1rem 0.6rem;
        }
    }

    /* ---- "Content That Works With the Rest of Your Marketing": hub and spoke ---- */

    .hub-header {
        text-align: center;
        margin-bottom: clamp(2rem, 1.5rem + 2vw, 3rem);
    }

    .hub-section .hub-heading {
        max-width: none;
        margin: 0 auto;
        text-wrap: balance;
    }

    .hub-section .hub-desc {
        max-width: 640px;
        margin: 1rem auto 0;
        text-align: center;
    }

    .hub-core {
        width: 132px;
        height: 132px;
        border-radius: 50%;
        background: linear-gradient(135deg, #4a72f8 0%, var(--ppc-blue) 55%, #1c46e0 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.6rem;
        box-shadow: 0 0 0 12px rgba(47, 92, 246, 0.1), 0 0 0 24px rgba(47, 92, 246, 0.05), 0 16px 36px rgba(47, 92, 246, 0.3);
        z-index: 2;
    }

    .hub-card {
        background-color: #ffffff;
        border: 1px solid #e4e8f5;
        border-radius: 1rem;
        padding: 1.1rem 1.15rem;
        text-align: center;
        box-shadow: 0 6px 20px rgba(13, 27, 62, 0.06);
        z-index: 2;
        transition: border-color 0.25s ease, box-shadow 0.25s ease;
    }

    .hub-card:hover {
        border-color: rgba(47, 92, 246, 0.4);
        box-shadow: 0 12px 28px rgba(13, 27, 62, 0.1);
    }

    .hub-card-icon {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background-color: var(--ppc-blue-light);
        color: var(--ppc-blue);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
        margin: 0 auto 0.75rem;
        transition: background-color 0.25s ease, color 0.25s ease;
    }

    .hub-card:hover .hub-card-icon {
        background-color: var(--ppc-blue);
        color: #ffffff;
    }

    .hub-card-text {
        font-size: var(--p-small);
        font-weight: 500;
        color: var(--ppc-navy);
        line-height: 1.5;
        margin: 0;
    }

    /* Desktop: services arranged in a ring around the hub, joined by spokes */
    @media (min-width: 1200px) {
        .hub-wrap {
            --r: 250px;
            --cy: calc(var(--r) + 100px);
            position: relative;
            height: calc(var(--r) * 1.81 + 200px);
            max-width: 820px;
            margin: 0 auto;
        }

        .hub-core {
            position: absolute;
            left: 50%;
            top: var(--cy);
            transform: translate(-50%, -50%);
        }

        .hub-spoke {
            position: absolute;
            left: 50%;
            top: var(--cy);
            width: var(--r);
            height: 2px;
            background: linear-gradient(90deg, rgba(47, 92, 246, 0.45), rgba(47, 92, 246, 0.15));
            transform-origin: 0 50%;
            transform: rotate(var(--a));
            z-index: 1;
        }

        .hub-card {
            position: absolute;
            width: 250px;
            left: calc(50% + var(--x) * var(--r));
            top: calc(var(--cy) + var(--y) * var(--r));
            transform: translate(-50%, -50%);
        }
    }

    /* Below desktop: hub on top, services in a grid underneath */
    @media (max-width: 1199.98px) {
        .hub-wrap {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1rem;
            max-width: 900px;
            margin: 0 auto;
        }

        .hub-spoke {
            display: none;
        }

        .hub-core {
            grid-column: 1 / -1;
            justify-self: center;
            width: 96px;
            height: 96px;
            font-size: 1.9rem;
            margin-bottom: 1.25rem;
        }
    }

    @media (max-width: 575.98px) {
        .hub-wrap {
            grid-template-columns: 1fr;
        }
    }

    /* ---- "How We Work": horizontal process timeline ---- */

    .proc-header {
        text-align: center;
        margin-bottom: clamp(2.5rem, 1.75rem + 2.5vw, 4rem);
    }

    .proc-heading {
        font-size: min(2rem, 6.5vw);
        max-width: none;
        margin: 0 auto;
        text-wrap: balance;
    }

    .proc-steps {
        --proc-icon: 64px;
        list-style: none;
        margin: 0;
        padding: 0;
        position: relative;
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 1.5rem;
    }

    /* connecting line through the centre of the icons */
    .proc-steps::before {
        content: "";
        position: absolute;
        top: calc(var(--proc-icon) / 2);
        left: calc(100% / 12);
        right: calc(100% / 12);
        height: 2px;
        background-color: rgba(47, 92, 246, 0.25);
        z-index: 0;
    }

    .proc-step {
        position: relative;
        z-index: 1;
        text-align: center;
    }

    .proc-icon {
        width: var(--proc-icon);
        height: var(--proc-icon);
        border-radius: 50%;
        background-color: #ffffff;
        border: 2px solid var(--ppc-blue);
        color: var(--ppc-blue);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.25rem;
        font-size: 1.35rem;
        box-shadow: 0 0 0 6px var(--benefits-bg);
        transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
    }

    .proc-step:hover .proc-icon {
        background-color: var(--ppc-blue);
        color: #ffffff;
        transform: translateY(-3px);
    }

    .proc-title {
        font-size: var(--p);
        font-weight: 700;
        color: var(--ppc-navy);
        line-height: 1.35;
        margin-bottom: 0.5rem;
    }

    .proc-text {
        font-size: var(--p-small);
        color: var(--ppc-text-muted);
        line-height: var(--lh-body);
        margin-bottom: 0;
    }

    .proc-cta {
        text-align: center;
        margin-top: clamp(2.5rem, 1.75rem + 2.5vw, 3.5rem);
    }

    /* Tablet: two rows of three, no line */
    @media (max-width: 1199.98px) {
        .proc-steps {
            grid-template-columns: repeat(3, 1fr);
            row-gap: 2.5rem;
        }

        .proc-steps::before {
            display: none;
        }
    }

    /* Phone: vertical timeline */
    @media (max-width: 767.98px) {
        .proc-header {
            text-align: left;
        }

        .proc-steps {
            --proc-icon: 52px;
            grid-template-columns: 1fr;
            row-gap: 0;
        }

        .proc-step {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            text-align: left;
            padding-bottom: 1.75rem;
        }

        .proc-step:last-child {
            padding-bottom: 0;
        }

        /* line from each icon down to the next */
        .proc-step:not(:last-child)::before {
            content: "";
            position: absolute;
            top: var(--proc-icon);
            bottom: 0;
            left: calc(var(--proc-icon) / 2 - 1px);
            width: 2px;
            background-color: rgba(47, 92, 246, 0.25);
        }

        .proc-icon {
            margin: 0;
            flex-shrink: 0;
            font-size: 1.15rem;
            box-shadow: none;
        }

        .proc-body {
            padding-top: 0.6rem;
        }

        .proc-cta {
            text-align: left;
        }
    }

    /* ---- "Why We Work as an SEO Content Marketing Agency": highlighted panel ---- */

    .seo-why-panel {
        background-color: var(--ppc-blue-light);
        border: 1px solid #dfe4f5;
        border-radius: 1.5rem;
        padding: clamp(1.75rem, 1rem + 3vw, 4rem);
    }

    .seo-why-section .overview-heading {
        margin: 0;
    }

    .seo-why-item {
        display: flex;
        align-items: flex-start;
        gap: 1.1rem;
        padding: 1.5rem 0;
    }

    .seo-why-item:first-child {
        padding-top: 0;
    }

    .seo-why-item:last-child {
        padding-bottom: 0;
    }

    .seo-why-item+.seo-why-item {
        border-top: 1px solid rgba(47, 92, 246, 0.18);
    }

    .seo-why-icon {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        background-color: #ffffff;
        color: var(--ppc-blue);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.05rem;
        box-shadow: 0 4px 14px rgba(47, 92, 246, 0.12);
    }

    .seo-why-item .overview-desc {
        margin-bottom: 0;
    }

    @media (max-width: 575.98px) {
        .seo-why-panel {
            border-radius: 1rem;
        }

        .seo-why-item {
            gap: 0.85rem;
            padding: 1.25rem 0;
        }

        .seo-why-icon {
            width: 40px;
            height: 40px;
            font-size: 0.95rem;
        }
    }

    .services-section--white {
        --services-bg: #ffffff;
    }

    .services-desc {
        font-size: var(--p);
        color: var(--ppc-text-muted);
        line-height: var(--lh-body);
        margin: 1rem auto 0;
    }

    .services-desc a {
        color: var(--ppc-blue);
        font-weight: 600;
        text-decoration: none;
    }

    .services-desc--after {
        max-width: 760px;
        margin-top: clamp(2rem, 1.5rem + 2vw, 3rem);
        text-align: center;
    }

    .services-header--cta {
        max-width: 820px;
        margin-bottom: 0;
    }

    .services-header--cta .hero-cta-row {
        margin: 1.75rem 0 0;
    }

    .focus-grid--stack {
        grid-template-columns: 1fr;
    }

    @media (min-width: 576px) {
        .focus-grid--two {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    .hero-desc+.hero-desc {
        margin-top: -0.75rem;
    }
</style>


<section class="hero-section">
    <span class="hero-dots top-right"></span>
    <span class="hero-dots bottom-right"></span>

    <div class="hero-container">
        <div class="row align-items-center g-5">
            <!-- LEFT COLUMN -->
            <div class="col-12 col-lg-6">
                <h1 class="hero-heading">
                    Content Marketing Company in Mumbai That <span class="text-accent">Turns Words Into Leads</span>
                </h1>

                <p class="hero-desc">
                    Looking for a Content Marketing Company in Mumbai that writes content people actually read? Technofra plans, writes and optimises content that ranks on Google, answers your customers' questions and brings in real enquiries. From blogs and website pages to campaign copy and email, we create content with one job in mind: helping your business grow.
                </p>

                <p class="hero-desc">
                    Most businesses don't have a content problem. They have a content-without-a-plan problem. Blogs get published once in a while, service pages say the same thing as every competitor, and nobody's quite sure what's working. We fix that by giving every piece of content a purpose, a keyword and a place in your customer's journey.
                </p>

                <div class="hero-cta-row">
                    <a href="enquirynow.php" class="hero-btn hero-btn-primary">
                        Enquire Now
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- RIGHT COLUMN -->
            <div class="col-12 col-lg-6">
                <div class="hero-graphic-wrap">
                    <img
                        src="./assets/images/about/hero-dashboard2.png"
                        alt="Laptop showing written content, surrounded by blog post, social media and email campaign cards with a target and a rising growth chart, illustrating content marketing"
                        class="hero-graphic" />
                </div>
            </div>
        </div>
    </div>
</section>

<section class="overview-section">
    <div class="overview-container">
        <div class="row align-items-center g-5">
            <!-- LEFT: PHOTO -->
            <div class="col-12 col-lg-5">
                <div class="overview-photo-wrap">
                    <img
                        src="./assets/images/about/content_market.png"
                        alt="Laptop with a blog page open, topic research notes for Mumbai keywords, an edited blog draft, a social media post on a phone and an email newsletter, showing content marketing work"
                        class="overview-photo" />
                </div>
                <div class="overview-photo-cta">
                    <a href="contact.php" class="overview-btn">
                        Contact Us
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- RIGHT: CONTENT -->
            <div class="col-12 col-lg-7">
                <div class="overview-right-col">
                    <h2 class="overview-heading">
                        What Does a <span class="text-accent">Content Marketing</span> Company in Mumbai Actually Do?
                    </h2>

                    <p class="overview-desc">
                        A content marketing company plans, creates and publishes useful content that attracts the right audience and turns them into customers. Instead of pushing ads at people, it earns their attention with answers, ideas and information they're already looking for.
                    </p>

                    <p class="overview-focus-sub">For a Mumbai business, that usually means:</p>

                    <div class="focus-grid focus-grid--stack">
                        <div class="focus-chip">
                            <i class="fa-solid fa-ranking-star"></i>
                            <span>Ranking on Google for searches your buyers make every day</span>
                        </div>
                        <div class="focus-chip">
                            <i class="fa-solid fa-circle-info"></i>
                            <span>Explaining your services clearly so visitors know what to do next</span>
                        </div>
                        <div class="focus-chip">
                            <i class="fa-solid fa-handshake"></i>
                            <span>Building trust before a prospect ever picks up the phone</span>
                        </div>
                        <div class="focus-chip">
                            <i class="fa-solid fa-robot"></i>
                            <span>Showing up in AI answers from ChatGPT, Gemini and Google AI Overviews</span>
                        </div>
                        <div class="focus-chip">
                            <i class="fa-solid fa-recycle"></i>
                            <span>Creating content your sales and social teams can reuse for months</span>
                        </div>
                    </div>

                    <p class="overview-desc">
                        Good content keeps working long after it's published. A blog written today can still bring in leads two years from now.
                    </p>

                    <!-- <a href="contact.php" class="overview-btn">
                        Contact Us
                        <i class="fa-solid fa-arrow-right"></i>
                    </a> -->
                </div>
            </div>
        </div>
    </div>
</section>

<section class="services-section">
    <!-- decorative dot grids -->
    <span class="services-dots top-right"></span>
    <span class="services-dots bottom-left"></span>

    <div class="services-container">
        <!-- Header -->
        <div class="services-header">
            <h2 class="services-heading">
                Our <span class="text-accent">Content Marketing</span> Services
            </h2>
            <p class="services-desc">
                We offer complete, professional content writing services under one roof, so you don't have to juggle three freelancers and an agency.
            </p>
        </div>

        <!-- Services: vertical tabs (desktop) / accordion (mobile) -->
        <div class="svc-tabs" data-svc-tabs>
            <div class="svc-item is-active">
                <button type="button" class="svc-tab" id="svc-tab-1" aria-controls="svc-panel-1" aria-expanded="true">
                    <span class="svc-tab-icon"><i class="fa-solid fa-compass-drafting"></i></span>
                    <span class="svc-tab-title">Content Strategy Services</span>
                    <i class="fa-solid fa-chevron-right svc-tab-arrow" aria-hidden="true"></i>
                </button>
                <div class="svc-panel" id="svc-panel-1" role="region" aria-labelledby="svc-tab-1" style="--svc-bg: url('./assets/images/content-marketing/content-strategy.svg');">
                    <div class="svc-panel-body">
                        <div class="svc-panel-icon"><i class="fa-solid fa-compass-drafting"></i></div>
                        <h3 class="svc-panel-title">Content Strategy Services</h3>
                        <p class="svc-panel-text">
                            Every strong content plan starts with research. Our Content Strategy Services look at your audience, your competitors and the keywords that matter to your business. You get a clear roadmap: what topics to cover, which pages to build, how often to publish and how each piece connects to a sales goal. No guesswork, no random posting.
                        </p>
                    </div>
                </div>
            </div>
            <div class="svc-item">
                <button type="button" class="svc-tab" id="svc-tab-2" aria-controls="svc-panel-2" aria-expanded="false">
                    <span class="svc-tab-icon"><i class="fa-solid fa-pen-nib"></i></span>
                    <span class="svc-tab-title">Blog Writing Services in Mumbai</span>
                    <i class="fa-solid fa-chevron-right svc-tab-arrow" aria-hidden="true"></i>
                </button>
                <div class="svc-panel" id="svc-panel-2" role="region" aria-labelledby="svc-tab-2" style="--svc-bg: url('./assets/images/content-marketing/blog-writing.svg');">
                    <div class="svc-panel-body">
                        <div class="svc-panel-icon"><i class="fa-solid fa-pen-nib"></i></div>
                        <h3 class="svc-panel-title">Blog Writing Services in Mumbai</h3>
                        <p class="svc-panel-text">
                            Our Blog Writing Services in Mumbai give you well-researched articles that answer the real questions your customers type into Google. Each blog is built around a target keyword, written in a natural voice and structured with headings, FAQs and internal links. The result is better rankings, longer time on page and more readers who trust you. You can read examples on the Technofra blog.
                        </p>
                    </div>
                </div>
            </div>
            <div class="svc-item">
                <button type="button" class="svc-tab" id="svc-tab-3" aria-controls="svc-panel-3" aria-expanded="false">
                    <span class="svc-tab-icon"><i class="fa-solid fa-globe"></i></span>
                    <span class="svc-tab-title">Website Content Writing Services</span>
                    <i class="fa-solid fa-chevron-right svc-tab-arrow" aria-hidden="true"></i>
                </button>
                <div class="svc-panel" id="svc-panel-3" role="region" aria-labelledby="svc-tab-3" style="--svc-bg: url('./assets/images/content-marketing/website-content.svg');">
                    <div class="svc-panel-body">
                        <div class="svc-panel-icon"><i class="fa-solid fa-globe"></i></div>
                        <h3 class="svc-panel-title">Website Content Writing Services</h3>
                        <p class="svc-panel-text">
                            Your website is often the first conversation a buyer has with you. Our Website Content Writing Services turn your home, about and service pages into copy that's clear, benefit-focused and easy to act on. We pair the words with the design work of our web design and development team, so the copy and layout work together. Building on WordPress or Shopify? We write content that fits right into your WordPress website or Shopify store.
                        </p>
                    </div>
                </div>
            </div>
            <div class="svc-item">
                <button type="button" class="svc-tab" id="svc-tab-4" aria-controls="svc-panel-4" aria-expanded="false">
                    <span class="svc-tab-icon"><i class="fa-solid fa-rocket"></i></span>
                    <span class="svc-tab-title">Landing Page and Campaign Copy</span>
                    <i class="fa-solid fa-chevron-right svc-tab-arrow" aria-hidden="true"></i>
                </button>
                <div class="svc-panel" id="svc-panel-4" role="region" aria-labelledby="svc-tab-4" style="--svc-bg: url('./assets/images/content-marketing/landing-page-copy.svg');">
                    <div class="svc-panel-body">
                        <div class="svc-panel-icon"><i class="fa-solid fa-rocket"></i></div>
                        <h3 class="svc-panel-title">Landing Page and Campaign Copy</h3>
                        <p class="svc-panel-text">
                            Running ads? Your landing page decides whether that click turns into a lead. We write focused, persuasive landing page copy that matches your ad message and pushes visitors toward one clear action. It works hand in hand with our PPC management services to lower your cost per lead.
                        </p>
                    </div>
                </div>
            </div>
            <div class="svc-item">
                <button type="button" class="svc-tab" id="svc-tab-5" aria-controls="svc-panel-5" aria-expanded="false">
                    <span class="svc-tab-icon"><i class="fa-solid fa-download"></i></span>
                    <span class="svc-tab-title">Lead Magnets and Downloadables</span>
                    <i class="fa-solid fa-chevron-right svc-tab-arrow" aria-hidden="true"></i>
                </button>
                <div class="svc-panel" id="svc-panel-5" role="region" aria-labelledby="svc-tab-5" style="--svc-bg: url('./assets/images/content-marketing/lead-magnets.svg');">
                    <div class="svc-panel-body">
                        <div class="svc-panel-icon"><i class="fa-solid fa-download"></i></div>
                        <h3 class="svc-panel-title">Lead Magnets and Downloadables</h3>
                        <p class="svc-panel-text">
                            eBooks, checklists, guides and industry reports give visitors a reason to share their email. We write and structure lead magnets that are genuinely useful, so your list grows with people who are actually interested.
                        </p>
                    </div>
                </div>
            </div>
            <div class="svc-item">
                <button type="button" class="svc-tab" id="svc-tab-6" aria-controls="svc-panel-6" aria-expanded="false">
                    <span class="svc-tab-icon"><i class="fa-solid fa-share-nodes"></i></span>
                    <span class="svc-tab-title">Social Media and Email Content</span>
                    <i class="fa-solid fa-chevron-right svc-tab-arrow" aria-hidden="true"></i>
                </button>
                <div class="svc-panel" id="svc-panel-6" role="region" aria-labelledby="svc-tab-6" style="--svc-bg: url('./assets/images/content-marketing/social-email.svg');">
                    <div class="svc-panel-body">
                        <div class="svc-panel-icon"><i class="fa-solid fa-share-nodes"></i></div>
                        <h3 class="svc-panel-title">Social Media and Email Content</h3>
                        <p class="svc-panel-text">
                            One good blog can become ten social posts and a newsletter. We repurpose your core content for LinkedIn, Instagram and email so your message stays consistent everywhere. Want us to run the channels too? Our social media marketing team can take it from there.
                        </p>
                    </div>
                </div>
            </div>
            <div class="svc-item">
                <button type="button" class="svc-tab" id="svc-tab-7" aria-controls="svc-panel-7" aria-expanded="false">
                    <span class="svc-tab-icon"><i class="fa-solid fa-chart-line"></i></span>
                    <span class="svc-tab-title">Content Optimisation and Reporting</span>
                    <i class="fa-solid fa-chevron-right svc-tab-arrow" aria-hidden="true"></i>
                </button>
                <div class="svc-panel" id="svc-panel-7" role="region" aria-labelledby="svc-tab-7" style="--svc-bg: url('./assets/images/content-marketing/optimisation-reporting.svg');">
                    <div class="svc-panel-body">
                        <div class="svc-panel-icon"><i class="fa-solid fa-chart-line"></i></div>
                        <h3 class="svc-panel-title">Content Optimisation and Reporting</h3>
                        <p class="svc-panel-text">
                            We don't publish and forget. We track rankings, traffic, engagement and leads, then update older content that's slipping. You get a simple monthly report that tells you what's working and what we're doing next.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="overview-section seo-why-section">
    <div class="overview-container">
        <div class="seo-why-panel">
            <div class="row g-5 align-items-center">
                <div class="col-12 col-lg-5">
                    <h2 class="overview-heading">
                        Why We Work as an <span class="text-accent">SEO Content Marketing Agency</span>, Not Just Writers
                    </h2>
                </div>
                <div class="col-12 col-lg-7">
                    <div class="seo-why-list">
                        <div class="seo-why-item">
                            <span class="seo-why-icon"><i class="fa-solid fa-magnifying-glass-chart"></i></span>
                            <p class="overview-desc">
                                Writing well isn't enough if nobody finds the page. As an SEO Content Marketing Agency, we build search into every piece from day one. That includes keyword research, search intent mapping, on-page structure, meta tags, internal linking and schema-ready FAQs.
                            </p>
                        </div>
                        <div class="seo-why-item">
                            <span class="seo-why-icon"><i class="fa-solid fa-robot"></i></span>
                            <p class="overview-desc">
                                We also write for the new way people search. More buyers now ask ChatGPT, Gemini or Google's AI Overviews before they click a link. So we format content with direct answers, clear definitions and well-labelled sections that AI tools can understand and quote. That's how your brand shows up in both search results and AI answers.
                            </p>
                        </div>
                        <div class="seo-why-item">
                            <span class="seo-why-icon"><i class="fa-solid fa-people-group"></i></span>
                            <p class="overview-desc">
                                Our content team works side by side with our SEO services team, so technical fixes, link building and content all pull in the same direction.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ppc-section proc-section">
    <div class="ppc-container">
        <div class="proc-header">
            <h2 class="ppc-heading proc-heading">How We Work: Our Content Marketing Process</h2>
        </div>

        <ol class="proc-steps">
            <li class="proc-step">
                <div class="proc-icon"><i class="fa-solid fa-phone"></i></div>
                <div class="proc-body">
                    <h3 class="proc-title">Discovery call</h3>
                    <p class="proc-text">We learn about your business, customers, goals and what's been tried before.</p>
                </div>
            </li>
            <li class="proc-step">
                <div class="proc-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
                <div class="proc-body">
                    <h3 class="proc-title">Research and audit</h3>
                    <p class="proc-text">We review your current content, study competitors and pick target keywords.</p>
                </div>
            </li>
            <li class="proc-step">
                <div class="proc-icon"><i class="fa-solid fa-calendar-days"></i></div>
                <div class="proc-body">
                    <h3 class="proc-title">Content strategy</h3>
                    <p class="proc-text">You get a content calendar with topics, formats, keywords and publishing dates.</p>
                </div>
            </li>
            <li class="proc-step">
                <div class="proc-icon"><i class="fa-solid fa-pen-to-square"></i></div>
                <div class="proc-body">
                    <h3 class="proc-title">Writing and editing</h3>
                    <p class="proc-text">Our writers draft, and an editor checks tone, accuracy and SEO before you review.</p>
                </div>
            </li>
            <li class="proc-step">
                <div class="proc-icon"><i class="fa-solid fa-paper-plane"></i></div>
                <div class="proc-body">
                    <h3 class="proc-title">Publishing and promotion</h3>
                    <p class="proc-text">We publish, optimise and share content across the right channels.</p>
                </div>
            </li>
            <li class="proc-step">
                <div class="proc-icon"><i class="fa-solid fa-chart-line"></i></div>
                <div class="proc-body">
                    <h3 class="proc-title">Tracking and improving</h3>
                    <p class="proc-text">We measure results every month and refine what isn't performing.</p>
                </div>
            </li>
        </ol>

        <!-- <div class="proc-cta">
            <a href="contact.php" class="ppc-btn">
                    Contact Now
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
        </div> -->
    </div>
</section>

<section class="services-section services-section--white">
    <span class="services-dots top-right"></span>
    <span class="services-dots bottom-left"></span>

    <div class="services-container">
        <!-- Split layout: heading + copy on the left, six points on the right -->
        <div class="row g-5 align-items-center why-split">
            <div class="col-12 col-lg-5">
                <h2 class="services-heading why-split-heading">
                    Why Choose Technofra as Your <span class="text-accent">Content Marketing Company</span> in Mumbai
                </h2>
                <p class="services-desc why-split-desc">
                    There are plenty of writers in the city. Here's what makes us a different kind of Content Writing Company in Mumbai:
                </p>
                <p class="services-desc why-split-closing">
                    As a full-service Content Creation Agency in Mumbai, we're more than a vendor. Think of us as your in-house content team, without the hiring cost. Want to see the kind of work we do? Browse our portfolio or learn more about us.
                </p>
                <div class="why-split-cta">
                    <a href="enquirynow.php" class="hero-btn hero-btn-primary">
                        Enquire Now
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-12 col-lg-7">
                <div class="why-grid">
                    <div class="why-item">
                        <div class="why-icon"><i class="fa-solid fa-location-dot"></i></div>
                        <div class="why-body">
                            <h3 class="why-title">Local understanding</h3>
                            <p class="why-text">We're based in Kandivali West, so we know how Mumbai buyers think, search and decide.</p>
                        </div>
                    </div>
                    <div class="why-item">
                        <div class="why-icon"><i class="fa-solid fa-user-pen"></i></div>
                        <div class="why-body">
                            <h3 class="why-title">People-first writing</h3>
                            <p class="why-text">Every piece is written and edited by real people who care about tone, clarity and accuracy.</p>
                        </div>
                    </div>
                    <div class="why-item">
                        <div class="why-icon"><i class="fa-solid fa-magnifying-glass-chart"></i></div>
                        <div class="why-body">
                            <h3 class="why-title">SEO built in</h3>
                            <p class="why-text">Content is planned around keywords and search intent, not added as an afterthought.</p>
                        </div>
                    </div>
                    <div class="why-item">
                        <div class="why-icon"><i class="fa-solid fa-layer-group"></i></div>
                        <div class="why-body">
                            <h3 class="why-title">One team, every channel</h3>
                            <p class="why-text">Content, SEO, design, ads and social media all sit under the same roof.</p>
                        </div>
                    </div>
                    <div class="why-item">
                        <div class="why-icon"><i class="fa-solid fa-file-lines"></i></div>
                        <div class="why-body">
                            <h3 class="why-title">Clear reporting</h3>
                            <p class="why-text">You always know what was published, how it's performing and what's next.</p>
                        </div>
                    </div>
                    <div class="why-item">
                        <div class="why-icon"><i class="fa-solid fa-sliders"></i></div>
                        <div class="why-body">
                            <h3 class="why-title">Flexible packages</h3>
                            <p class="why-text">Startups, SMEs and large brands each get a plan that fits their budget.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ppc-section ind-section">
    <div class="ppc-container">
        <div class="ind-header">
            <h2 class="ppc-heading ind-heading">Industries We <span class="text-accent">Create Content</span> For</h2>

            <p class="ppc-desc ind-desc ind-desc--after">
                Before writing a single word, we learn your industry's terms and your customers' biggest questions. That's how our professional content writing services sound like they came from someone inside your business. We've written for a wide mix of sectors, and we adapt the voice for each one:
            </p>



            <!-- <p class="ppc-desc ind-desc">
                We've written for a wide mix of sectors, and we adapt the voice for each one:
            </p> -->
        </div>

        <div class="ind-grid">
            <div class="ind-tile">
                <div class="ind-icon"><i class="fa-solid fa-building"></i></div>
                <span class="ind-name">Real estate and construction</span>
            </div>
            <div class="ind-tile">
                <div class="ind-icon"><i class="fa-solid fa-heart-pulse"></i></div>
                <span class="ind-name">Healthcare and clinics</span>
            </div>
            <div class="ind-tile">
                <div class="ind-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                <span class="ind-name">Education and EdTech</span>
            </div>
            <div class="ind-tile">
                <div class="ind-icon"><i class="fa-solid fa-industry"></i></div>
                <span class="ind-name">Manufacturing and B2B</span>
            </div>
            <div class="ind-tile">
                <div class="ind-icon"><i class="fa-solid fa-cart-shopping"></i></div>
                <span class="ind-name">Retail and eCommerce</span>
            </div>
            <div class="ind-tile">
                <div class="ind-icon"><i class="fa-solid fa-laptop-code"></i></div>
                <span class="ind-name">IT, SaaS and technology</span>
            </div>
            <div class="ind-tile">
                <div class="ind-icon"><i class="fa-solid fa-landmark"></i></div>
                <span class="ind-name">Finance and professional services</span>
            </div>
            <div class="ind-tile">
                <div class="ind-icon"><i class="fa-solid fa-plane"></i></div>
                <span class="ind-name">Travel and hospitality</span>
            </div>
        </div>

        <!-- <p class="ppc-desc ind-desc ind-desc--after">
            Before writing a single word, we learn your industry's terms and your customers' biggest questions. That's how our professional content writing services sound like they came from someone inside your business.
        </p> -->
    </div>
</section>

<section class="overview-section hub-section">
    <div class="overview-container">
        <div class="hub-header">
            <h2 class="overview-heading hub-heading">
                Content That Works With the <span class="text-accent">Rest of Your Marketing</span>
            </h2>
            <p class="overview-desc hub-desc">
                Content works best when it isn't on its own. Because Technofra is a full digital marketing agency, your content can plug straight into:
            </p>
        </div>

        <!-- Hub and spoke: content in the centre, connected services around it -->
        <div class="hub-wrap">
            <span class="hub-spoke" style="--a: -90deg;" aria-hidden="true"></span>
            <span class="hub-spoke" style="--a: -18deg;" aria-hidden="true"></span>
            <span class="hub-spoke" style="--a: 54deg;" aria-hidden="true"></span>
            <span class="hub-spoke" style="--a: 126deg;" aria-hidden="true"></span>
            <span class="hub-spoke" style="--a: 198deg;" aria-hidden="true"></span>
            <div class="hub-core" aria-hidden="true">
                <i class="fa-solid fa-circle-nodes"></i>
            </div>
            <div class="hub-card" style="--x: 0; --y: -1;">
                <div class="hub-card-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
                <p class="hub-card-text">Search engine optimisation to push rankings higher</p>
            </div>
            <div class="hub-card" style="--x: 0.951; --y: -0.309;">
                <div class="hub-card-icon"><i class="fa-solid fa-bullhorn"></i></div>
                <p class="hub-card-text">Paid ads (PPC) that send traffic to well-written landing pages</p>
            </div>
            <div class="hub-card" style="--x: 0.588; --y: 0.809;">
                <div class="hub-card-icon"><i class="fa-solid fa-share-nodes"></i></div>
                <p class="hub-card-text">Social media marketing to spread every blog further</p>
            </div>
            <div class="hub-card" style="--x: -0.588; --y: 0.809;">
                <div class="hub-card-icon"><i class="fa-solid fa-object-group"></i></div>
                <p class="hub-card-text">UI/UX design so your content is easy to read on any screen</p>
            </div>
            <div class="hub-card" style="--x: -0.951; --y: -0.309;">
                <div class="hub-card-icon"><i class="fa-solid fa-palette"></i></div>
                <p class="hub-card-text">Branding to keep your voice and visuals consistent</p>
            </div> 
        </div>
    </div>
</section>

<section class="services-section">
    <span class="services-dots top-right"></span>
    <span class="services-dots bottom-left"></span>

    <div class="services-container">
        <div class="services-header services-header--cta">
            <h2 class="services-heading">
                Let's Build Content That <span class="text-accent">Brings You Customers</span>
            </h2>
            <p class="services-desc">
                If you're searching for a Content Marketing Company in Mumbai that cares about results as much as words, let's talk. Tell us about your business, and we'll share a free content review and a plan to get you ranking, engaging and converting.
            </p>
                <!-- <p class="services-desc">
                    Call us on <a href="tel:+918080803374">+91 8080 80 3374</a>, email <a href="mailto:info@technofra.com">info@technofra.com</a>, or visit us at Office No. 501, 5th Floor, Ghanshyam Enclave, New Link Road, Kandivali (West), Mumbai 400067.
                </p> -->
            <div class="hero-cta-row justify-content-center">
                <a href="contact.php" class="hero-btn hero-btn-primary">
                    Contact Us Today
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="faq-section">
    <div class="faq-container">
        <div class="faq-header">
            <h2 class="faq-heading">
                    <span class="text-accent">FAQs</span>
                </h2>
        </div>

        <!-- Two-column accordion: one Bootstrap accordion, items split across two columns -->
        <div class="accordion faq-accordion faq-accordion--two" id="faqAccordion">
            <div class="faq-col">
                        <!-- Item 01 -->
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="heading01">
                                <button
                                    class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapse01"
                                    aria-expanded="false"
                                    aria-controls="collapse01">
                                    <span class="faq-num">01</span>
                                    <span class="faq-q-text">What does a content marketing company in Mumbai do?</span>
                                    <span class="faq-toggle-icon">
                                        <i class="fa-solid fa-plus icon-plus"></i>
                                        <i class="fa-solid fa-minus icon-minus"></i>
                                    </span>
                                </button>
                            </h3>
                            <div
                                id="collapse01"
                                class="accordion-collapse collapse"
                                aria-labelledby="heading01"
                                data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    A Content Marketing Company in Mumbai plans, writes and publishes content that helps local and national businesses get found online and win customers. At Technofra, that covers content strategy, blogs, website copy, landing pages, emails, lead magnets and monthly performance reporting.
                                </div>
                            </div>
                        </div>

                        <!-- Item 02 -->
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="heading02">
                                <button
                                    class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapse02"
                                    aria-expanded="false"
                                    aria-controls="collapse02">
                                    <span class="faq-num">02</span>
                                    <span class="faq-q-text">How much do content marketing services cost in Mumbai?</span>
                                    <span class="faq-toggle-icon">
                                        <i class="fa-solid fa-plus icon-plus"></i>
                                        <i class="fa-solid fa-minus icon-minus"></i>
                                    </span>
                                </button>
                            </h3>
                            <div
                                id="collapse02"
                                class="accordion-collapse collapse"
                                aria-labelledby="heading02"
                                data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    It depends on how much content you need and how often. A one-time website copy project is priced differently from an ongoing monthly blog plan. We share a clear quote after a short call about your goals, and our packages are flexible enough for startups as well as larger brands.
                                </div>
                            </div>
                        </div>

                        <!-- Item 03 -->
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="heading03">
                                <button
                                    class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapse03"
                                    aria-expanded="false"
                                    aria-controls="collapse03">
                                    <span class="faq-num">03</span>
                                    <span class="faq-q-text">How long does content marketing take to show results?</span>
                                    <span class="faq-toggle-icon">
                                        <i class="fa-solid fa-plus icon-plus"></i>
                                        <i class="fa-solid fa-minus icon-minus"></i>
                                    </span>
                                </button>
                            </h3>
                            <div
                                id="collapse03"
                                class="accordion-collapse collapse"
                                aria-labelledby="heading03"
                                data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Most businesses see early movement in rankings and traffic within 6 to 12 weeks. Stronger, steadier growth in leads usually builds over 4 to 6 months. Content keeps working long after it goes live, so results tend to compound over time.
                                </div>
                            </div>
                        </div>

                        <!-- Item 04 -->
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="heading04">
                                <button
                                    class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapse04"
                                    aria-expanded="false"
                                    aria-controls="collapse04">
                                    <span class="faq-num">04</span>
                                    <span class="faq-q-text">Do you offer blog writing services in Mumbai for small businesses?</span>
                                    <span class="faq-toggle-icon">
                                        <i class="fa-solid fa-plus icon-plus"></i>
                                        <i class="fa-solid fa-minus icon-minus"></i>
                                    </span>
                                </button>
                            </h3>
                            <div
                                id="collapse04"
                                class="accordion-collapse collapse"
                                aria-labelledby="heading04"
                                data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes. Our Blog Writing Services in Mumbai suit small businesses, startups and growing brands alike. We can start with as few as four posts a month, each researched around keywords your customers actually search for.
                                </div>
                            </div>
                        </div>
            </div>
            <div class="faq-col">
                        <!-- Item 05 -->
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="heading05">
                                <button
                                    class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapse05"
                                    aria-expanded="false"
                                    aria-controls="collapse05">
                                    <span class="faq-num">05</span>
                                    <span class="faq-q-text">What's the difference between content writing and content marketing?</span>
                                    <span class="faq-toggle-icon">
                                        <i class="fa-solid fa-plus icon-plus"></i>
                                        <i class="fa-solid fa-minus icon-minus"></i>
                                    </span>
                                </button>
                            </h3>
                            <div
                                id="collapse05"
                                class="accordion-collapse collapse"
                                aria-labelledby="heading05"
                                data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Content writing is creating the words. Content marketing is the full plan around them: what to write, who it's for, where it's published, how it ranks and how it turns readers into leads. As a Content Writing Company in Mumbai and a content marketer, we handle both.
                                </div>
                            </div>
                        </div>

                        <!-- Item 06 -->
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="heading06">
                                <button
                                    class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapse06"
                                    aria-expanded="false"
                                    aria-controls="collapse06">
                                    <span class="faq-num">06</span>
                                    <span class="faq-q-text">Will the content be SEO friendly?</span>
                                    <span class="faq-toggle-icon">
                                        <i class="fa-solid fa-plus icon-plus"></i>
                                        <i class="fa-solid fa-minus icon-minus"></i>
                                    </span>
                                </button>
                            </h3>
                            <div
                                id="collapse06"
                                class="accordion-collapse collapse"
                                aria-labelledby="heading06"
                                data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, every piece is. We work as an SEO Content Marketing Agency, so each page or blog includes keyword research, a search-friendly structure, meta tags, internal links and FAQs. We also format content so AI search tools can understand and quote it.
                                </div>
                            </div>
                        </div>

                        <!-- Item 07 -->
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="heading07">
                                <button
                                    class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapse07"
                                    aria-expanded="false"
                                    aria-controls="collapse07">
                                    <span class="faq-num">07</span>
                                    <span class="faq-q-text">Do you write content for every industry?</span>
                                    <span class="faq-toggle-icon">
                                        <i class="fa-solid fa-plus icon-plus"></i>
                                        <i class="fa-solid fa-minus icon-minus"></i>
                                    </span>
                                </button>
                            </h3>
                            <div
                                id="collapse07"
                                class="accordion-collapse collapse"
                                aria-labelledby="heading07"
                                data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    We write for real estate, healthcare, education, manufacturing, retail, IT, finance, hospitality and more. Before writing, we learn your industry's language, your customers' questions and how your competitors talk, so the content sounds like it came from an insider.
                                </div>
                            </div>
                        </div>

                        <!-- Item 08 -->
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="heading08">
                                <button
                                    class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapse08"
                                    aria-expanded="false"
                                    aria-controls="collapse08">
                                    <span class="faq-num">08</span>
                                    <span class="faq-q-text">Is the content original and written by people?</span>
                                    <span class="faq-toggle-icon">
                                        <i class="fa-solid fa-plus icon-plus"></i>
                                        <i class="fa-solid fa-minus icon-minus"></i>
                                    </span>
                                </button>
                            </h3>
                            <div
                                id="collapse08"
                                class="accordion-collapse collapse"
                                aria-labelledby="heading08"
                                data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes. Our writers research and write every piece themselves, and an editor checks it for accuracy, tone and plagiarism before you see it. You get content that's original, fact-checked and written to sound like your brand.
                                </div>
                            </div>
                        </div>
            </div>
        </div>
    </div>
</section>


<!-- Bootstrap JS bundle (required for accordion toggle behavior) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Toggle 'active-item' styling (white bg + shadow) to match the open accordion item in the reference
    document
        .querySelectorAll(".faq-accordion .accordion-collapse")
        .forEach(function(collapseEl) {
            collapseEl.addEventListener("show.bs.collapse", function() {
                this.closest(".accordion-item").classList.add("active-item");
            });
            collapseEl.addEventListener("hide.bs.collapse", function() {
                this.closest(".accordion-item").classList.remove("active-item");
            });
        });
</script>

<script>
    // Services: vertical tabs on desktop, accordion on mobile
    document.querySelectorAll("[data-svc-tabs]").forEach(function(wrap) {
        var items = wrap.querySelectorAll(".svc-item");
        var desktop = window.matchMedia("(min-width: 992px)");

        function setActive(target) {
            items.forEach(function(item) {
                var on = item === target;
                item.classList.toggle("is-active", on);
                item.querySelector(".svc-tab").setAttribute("aria-expanded", on ? "true" : "false");
            });
        }

        items.forEach(function(item) {
            item.querySelector(".svc-tab").addEventListener("click", function() {
                // On mobile, tapping the open item closes it; desktop always keeps one open
                if (item.classList.contains("is-active") && !desktop.matches) {
                    setActive(null);
                } else {
                    setActive(item);
                }
            });
        });

        // Switching to desktop with nothing open: open the first item
        desktop.addEventListener("change", function(e) {
            if (e.matches && !wrap.querySelector(".svc-item.is-active")) {
                setActive(items[0]);
            }
        });
    });
</script>

<?php include __DIR__ . '/footer.php'; ?>