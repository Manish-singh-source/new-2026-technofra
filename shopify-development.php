<?php
$pageTitle = 'Shopify Website Development in Mumbai | Technofra';
$metaDescription = 'Looking for Shopify Website Development in Mumbai? Technofra builds fast, custom Shopify stores that sell. 500+ projects delivered. Get a free consultation.';
// $metaKeywords = 'Shopify development company, Shopify development company in Mumbai, Shopify website development, Shopify experts India, Shopify development company in Mumbai for ecommerce brands, Shopify store setup services India, Shopify development company in Kandivali, shopify development services in mumbai, Shopify development companies, Shopify development services, Shopify website development, shopify web development company, Shopify agency, shopify web development agency, shopify website developer, Shopify ecommerce development';
$bodyClass = 'hero-video-page';
include __DIR__ . '/header.php';
?>
<style>
    .hero-style9::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 894px;
        background-image: url(./assets/images/new/bannerbg.png);
    }

    .ser-info14.v2 {
        display: flex;
        flex-direction: column;
        height: 100%;
        /* match card3's height alongside it */
    }

    .ser-card14-card5 {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .ser-card14-card5 img {
        flex: 1;
        object-fit: cover;
        width: 100%;
    }

    /* ===== Content from shopify.md ===== */
    .shp-link {
        color: #4b9a3f;
        text-decoration: underline;
        text-underline-offset: 2px;
    }

    .shp-link:hover {
        color: #3f8a34;
    }

    /* Hero intro */
    .hero-style9 .gradient-title10.shp-hero-intro {
        font-size: 18px;
        line-height: 1.7;
        letter-spacing: 0;
        max-width: 760px;
        margin-top: 22px;
    }

    @media (max-width: 480px) {
        .hero-style9 .gradient-title10.shp-hero-intro {
            font-size: 15px;
        }
    }

    /* Why choose us */
    .service-sec14 .shp-why-head {
        max-width: 980px;
        overflow: visible;
    }

    .service-sec14 .shp-why-head p {
        font-size: 17px;
        line-height: 1.75;
        margin: 18px 0 0;
    }

    .service-sec14 .shp-why-head .shp-why-lead {
        font-weight: 600;
        color: var(--color-heading);
    }

    .service-sec14 .shp-card-text {
        font-size: 16px;
        line-height: 1.6;
        margin: 0 0 14px;
    }

    .service-sec14 .ser-card14-card1 .shp-card-text {
        color: rgba(255, 255, 255, 0.82);
        max-width: 410px;
    }

    .service-sec14 .ser-card14-card2 .title {
        margin-bottom: 10px;
    }

    .service-sec14 .ser-card14-card2 .shp-card-text {
        margin-bottom: 26px;
    }

    .service-sec14 .ser-card14-card3 .ser-content14 .title {
        margin-bottom: 0;
    }

    .service-sec14 .ser-counter14.shp-support {
        width: calc(100% - 16px);
        max-width: 360px;
        padding: 22px 22px 20px;
    }

    .service-sec14 .ser-counter14.shp-support strong {
        display: block;
        color: #9dd25e;
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .service-sec14 .ser-counter14.shp-support .review a {
        color: #ffffff;
        text-decoration: underline;
        text-underline-offset: 2px;
    }

    /* Store-owner section */
    .client-trust-content1 p+p {
        margin-top: 14px;
    }

    .client-trust-content1 .shopify-solutions-btn {
        margin-top: 16px;
    }

    .shp-vs .client-trust-content1 .title {
        margin-bottom: 20px;
    }

    /* Services grid */
    .lanuguage-sec .shp-services-intro {
        max-width: 760px;
        margin: 20px 0 0;
        font-size: 17px;
        line-height: 1.75;
    }

    .lanuguage-sec .shp-service-grid {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 18px;
        margin-bottom: 30px;
    }

    .lanuguage-sec .shp-service-card {
        flex: 0 1 calc((100% - 36px) / 3);
        border-radius: 18px;
        border: 1px solid #dde8d5;
        background: #ffffff;
        padding: 28px 26px;
        box-shadow: 0 8px 22px rgba(57, 96, 43, 0.06);
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .lanuguage-sec .shp-service-card:hover {
        border-color: #4b9a3f;
        box-shadow: 0 16px 34px rgba(57, 96, 43, 0.12);
    }

    .lanuguage-sec .shp-service-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: #edf5e8;
        color: #4b9a3f;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 18px;
    }

    .lanuguage-sec .shp-service-card h3 {
        font-size: 22px;
        line-height: 1.3;
        font-weight: 500;
        margin-bottom: 12px;
    }

    .lanuguage-sec .shp-service-card p {
        font-size: 16px;
        line-height: 1.7;
        margin: 0;
    }

    @media (max-width: 1025px) {
        .lanuguage-sec .shp-service-card {
            flex-basis: calc((100% - 18px) / 2);
        }
    }

    @media (max-width: 577px) {
        .lanuguage-sec .shp-service-card {
            flex-basis: 100%;
        }
    }

    /* Full-service marketing */
    .shopify-testimonials-head .shp-full-intro {
        grid-column: 1 / -1;
        justify-self: center;
        max-width: 760px;
        margin: 6px 0 0;
        text-align: center;
        font-size: 17px;
        line-height: 1.75;
    }

    .shp-full-card .shopify-avatar {
        margin-bottom: 18px;
        font-size: 18px;
    }

    .shp-full-card h4 {
        margin: 0 0 10px;
        color: #1f2317;
        font-size: 20px;
        line-height: 1.3;
        font-weight: 600;
    }

    .shopify-testimonial-card.shp-full-card p {
        margin: 0;
    }

    .shp-full-more {
        position: relative;
        z-index: 1;
        text-align: center;
        margin: 30px 0 0;
        font-size: 17px;
    }

    /* Process */
    .choose-us-sec4 .shp-process-note {
        margin: 30px 0 0;
        font-size: 17px;
        line-height: 1.7;
    }

    /* Portfolio */
    .shopify-portfolio-sec .portfolio-card__body p {
        margin: 0;
        font-size: 15px;
        line-height: 1.7;
    }

    /* CTA */
    .shp-cta-box {
        position: relative;
        overflow: hidden;
        border-radius: 30px;
        padding: 64px 56px;
        background: linear-gradient(rgb(16 32 22) 0%, rgb(16 31 22) 100%);
        color: rgba(255, 255, 255, 0.82);
        text-align: center;
    }

    .shp-cta-box::after {
        content: "";
        position: absolute;
        width: 420px;
        height: 420px;
        right: -160px;
        top: -200px;
        border-radius: 50%;
        border: 1px solid rgba(157, 210, 94, 0.22);
        pointer-events: none;
    }

    .shp-cta-box h2 {
        color: #ffffff;
        max-width: 820px;
        margin: 0 auto 18px;
        letter-spacing: -0.04em;
    }

    .shp-cta-box p {
        max-width: 760px;
        margin: 0 auto 30px;
        font-size: 17px;
        line-height: 1.75;
    }

    .shp-cta-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 14px 18px;
        font-size: 17px;
    }

    .shp-cta-actions .ibt-btn {
        padding: 16px 28px;
        border-radius: 14px;
        background: #4b9a3f;
        color: #ffffff;
        border: 0;
    }

    .shp-cta-actions .ibt-btn:hover {
        background: #3f8a34;
    }

    .shp-cta-actions a.shp-link {
        color: #9dd25e;
    }

    @media (max-width: 769px) {
        .shp-cta-box {
            padding: 44px 24px;
        }
    }

    /* FAQ */
    .faq-sec2 .faq-content .sec-title,
    .faq-sec2 .faq-content .sec-title .title {
        max-width: none;
    }

    .faq-sec2 .faq-content .sec-title .title {
        font-size: clamp(28px, 1.3rem + 1.6vw, 42px);
        line-height: 1.15;
    }

    @media (max-width: 768px) {
        .faq-img-sec {
            display: none;
        }
    }
</style>

<!-- main-sec4 -->
<section class="main-sec4">
    <!-- her-style9 -->
    <div class="hero-style9">
        <div class="container">
            <div class="row end">
                <div class="col-lg-8">
                    <div class="hero-title">
                        <h1 class="gradient-title9"><span><img src="./assets/images/new/shopify.webp" alt="Shopify" style="width:90px; height:100px;">Shopify Website <br>Development in Mumbai</span></h1>
                        <p class="gradient-title10 shp-hero-intro">If you sell products and you're tired of a website that looks fine but doesn't bring in orders, you're in the right place. Technofra offers Shopify Website Development in Mumbai for brands that want a store built around how their customers actually shop. We plan it, design it, set it up, connect your payments and shipping, and stay with you after launch. Over 500 projects and 150+ Shopify stores later, we've learned what makes a shopper click "Buy now" and what makes them leave.</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="hero-content9">
                        <a class='ibt-btn ibt-btn-secondary' href='contact.php' target='_blank' title="Get a Free Consultation">
                            <span>Get a Free Consultation</span>
                            <i class="icon-arrow-top"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End hero-style9 -->
</section>

<section class="main-sec4">
    <!-- service-sec14 -->
    <div class="service-sec14">
        <div class="container">
            <div class="sec-title shp-why-head">
                <h2 class="title">Why Mumbai Brands Choose Technofra for Shopify Website Development in Mumbai</h2>
                <p>Mumbai shoppers are quick. They browse on their phones in the local train, compare prices in two tabs, and drop off the moment a page takes too long. Your store has to keep up with that.</p>
                <p>That's why we don't start with a template. We start with your products, your margins and your buyers. A fashion label in Bandra needs a different store from an electronics wholesaler in Lamington Road, and we build for that difference.</p>
                <p class="shp-why-lead">Here's what you get when you work with us:</p>
            </div>
            <div class="outer-box2">
                <div class="ser-info14">
                    <div class="ser-card14-card1" style="background: linear-gradient(rgb(16 32 22) 0%, rgb(16 31 22) 100%);  border-radius: 28px; color: #fff;">
                        <h4 class="title" style="color: #fff;">A store built to sell, not just to look good.</h4>
                        <p class="shp-card-text">Every page is planned around one action, whether that's adding to cart, booking a call or joining a list.</p>
                        <ul class="rating">
                            <li><i class="fa fa-star" style="color: #8bc34a;"></i></li>
                            <li><i class="fa fa-star" style="color: #8bc34a;"></i></li>
                            <li><i class="fa fa-star" style="color: #8bc34a;"></i></li>
                            <li><i class="fa fa-star" style="color: #8bc34a;"></i></li>
                            <li><i class="fa fa-star" style="color: #8bc34a;"></i></li>
                        </ul>
                        <img src="assets/images/new/shopify1.png" alt="A Shopify store built to sell">
                    </div>
                    <div class="ser-card14-card2" style="background: #fbfcf8; border-radius: 28px; box-shadow: 0 10px 30px rgba(28, 53, 34, 0.08);">
                        <h4 class="title">Speed on mobile.</h4>
                        <p class="shp-card-text">We trim heavy apps, compress images and clean up theme code so pages load fast on 4G.</p>
                        <div class="ser-counter14">
                            <div class="counter-content14">
                                <div class="counter-box14" style="color: #6aa84f;">
                                    <span class="counter-number" data-target="150">0</span>
                                    <span class="counter-text">+</span>
                                </div>
                                <span class="languages">Shopify stores</span>
                            </div>
                            <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center; justify-content: flex-end;">
                                <span style="width: 44px; height: 44px; border-radius: 50%; background: #edf5e8; display: inline-flex; align-items: center; justify-content: center; color: #6aa84f;"><i class="fa fa-pencil-ruler"></i></span>
                                <span style="width: 44px; height: 44px; border-radius: 50%; background: #edf5e8; display: inline-flex; align-items: center; justify-content: center; color: #6aa84f;"><i class="fa fa-code"></i></span>
                                <span style="width: 44px; height: 44px; border-radius: 50%; background: #edf5e8; display: inline-flex; align-items: center; justify-content: center; color: #6aa84f;"><i class="fa fa-th-large"></i></span>
                                <span style="width: 44px; height: 44px; border-radius: 50%; background: #edf5e8; display: inline-flex; align-items: center; justify-content: center; color: #6aa84f;"><i class="fa fa-headset"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ser-card14-card3" style="background: linear-gradient(180deg, #f6f9ef 0%, #eef5e4 100%); border-radius: 30px; box-shadow: 0 12px 40px rgba(38, 74, 42, 0.08);">
                    <img src="assets/images/new/shopify2.jpg" alt="Shopify website development in Mumbai">
                    <div class="ser-content14">
                        <h4 class="title">Local know-how.</h4>
                        <p style="margin: 18px 0 20px; max-width: 420px;">Razorpay, PayU, UPI, COD, Shiprocket, Delhivery, GST invoices. We set up the things Indian customers expect.</p>
                        <div class="counter-content14">
                            <div class="counter-box14" style="color: #6aa84f;">
                                <span class="counter-number" data-target="500">0</span>
                                <span class="counter-text">+</span>
                            </div>
                            <span class="languages m-0">projects delivered</span>
                        </div>
                    </div>
                </div>
                <div class="ser-info14 v2">
                    <div class="ser-card14-card4" style="background: #ffffff; border-radius: 28px; box-shadow: 0 10px 30px rgba(28, 53, 34, 0.08);">
                        <div class="ser-content14">
                            <h4 class="title2">One team, start to finish.</h4>
                            <ul class="rating">
                                <li><i class="fa fa-star" style="color: #8bc34a;"></i></li>
                                <li><i class="fa fa-star" style="color: #8bc34a;"></i></li>
                                <li><i class="fa fa-star" style="color: #8bc34a;"></i></li>
                                <li><i class="fa fa-star" style="color: #8bc34a;"></i></li>
                                <li><i class="fa fa-star" style="color: #8bc34a;"></i></li>
                            </ul>
                            <p>Design, development, SEO and marketing sit under one roof at our Kandivali office.</p>
                        </div>
                        <img src="assets/images/new/shopify4.png" alt="One Shopify team, start to finish">
                    </div>
                    <div class="ser-card14-card5" style="background: #f7f8f1; border-radius: 28px; overflow: hidden; box-shadow: 0 10px 30px rgba(28, 53, 34, 0.08);">
                        <img src="assets/images/new/shopify3.png" alt="Shopify store support after launch">
                        <div class="ser-counter14 v2 shp-support" style="background: rgba(34, 52, 36, 0.88); border-radius: 22px;">
                            <strong>Support after launch.</strong>
                            <span class="review">We don't disappear after go-live. Our <a href="web-app-maintenance">web and app maintenance plans</a> keep your store updated and secure.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End service-sec14 -->
</section>
<!-- End main-sec4 -->

<section class="client-trust-sec1">
    <div class="container">
        <div class="client-trust-wrap1">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <img src="./assets/images/new/shopify-service.png" alt="Shopify development company that thinks like a store owner">
                </div>
                <div class="col-lg-6">
                    <div class="client-trust-content1">
                        <h2 class="title">A Shopify Development Company That Thinks Like a Store Owner</h2>
                        <p>A good Shopify Development Company should care about your sales numbers as much as you do. We look at your store the way a shopper would, and then the way an accountant would.</p>
                        <p>When a client comes to us, we ask simple questions first. Who buys from you today? Why do they leave without buying? What does a repeat customer look like? The answers shape everything, from the homepage layout to the checkout steps.</p>
                        <p>This approach has helped our clients see an average of 2X growth after launch, with a 99% client satisfaction rate across 100+ happy clients.</p>
                        <a class='ibt-btn ibt-btn-secondary shopify-solutions-btn' href='contact.php' title="Get a Free Consultation">
                            <span>Get a Free Consultation</span>
                            <i class="icon-arrow-top"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- lanuguage-sec -->
<section class="lanuguage-sec ibt-section-gap">
    <div class="container">
        <div class="shopify-solutions-box">
            <div class="shopify-solutions-head">
                <div class="shopify-solutions-copy">
                    <h2 class="shopify-solutions-title">Our Shopify Website Development Services in <span>Mumbai</span></h2>
                    <p class="shp-services-intro">Whether you're opening your first online store or moving an established brand to Shopify, we cover every part of the build.</p>
                </div>
            </div>
            <div class="languages-content shopify-solutions-content">
                <div class="shp-service-grid">
                    <article class="shp-service-card">
                        <span class="shp-service-icon"><i class="fa fa-code"></i></span>
                        <h3>Custom Shopify Website Development</h3>
                        <p>Off-the-shelf themes are fine to start with, but they rarely fit a growing brand. Our Custom Shopify Website Development service gives you a store designed around your products, with custom sections, product page layouts, filters and features you won't find in a free theme. We write clean Liquid code so your store stays fast as you add more.</p>
                    </article>
                    <article class="shp-service-card">
                        <span class="shp-service-icon"><i class="fa fa-shopping-bag"></i></span>
                        <h3>Shopify Store Setup Services</h3>
                        <p>New to Shopify? Our Shopify Store Setup Services take care of the groundwork: account setup, theme installation, product upload, collections, tax and GST settings, shipping zones, payment gateways, legal pages and domain connection. You get a store that's ready to take orders, and a short walkthrough so you can manage it yourself.</p>
                    </article>
                    <article class="shp-service-card">
                        <span class="shp-service-icon"><i class="fa fa-pencil-ruler"></i></span>
                        <h3>Shopify Theme Design and UI/UX</h3>
                        <p>As a Shopify Website Design Company, we design every screen for mobile first and desktop second, because that's how most of your visitors arrive. Our <a class="shp-link" href="ui-ux-design-services-mumbai/">UI/UX design team</a> maps out the shopping journey before a single pixel goes live, so customers find products quickly and check out without confusion.</p>
                    </article>
                    <article class="shp-service-card">
                        <span class="shp-service-icon"><i class="fa fa-puzzle-piece"></i></span>
                        <h3>Shopify App Integration</h3>
                        <p>We connect the apps your store actually needs: WhatsApp chat and order updates, reviews, loyalty points, email automation, analytics, inventory sync and more. We also tell you which apps to skip, since too many apps slow a store down.</p>
                    </article>
                    <article class="shp-service-card">
                        <span class="shp-service-icon"><i class="fa fa-credit-card"></i></span>
                        <h3>Payment Gateway and Shipping Setup</h3>
                        <p>We integrate Razorpay, PayU, Cashfree, PayPal and UPI, set up COD rules, and connect shipping partners so orders flow straight from checkout to dispatch.</p>
                    </article>
                    <article class="shp-service-card">
                        <span class="shp-service-icon"><i class="fa fa-exchange-alt"></i></span>
                        <h3>Shopify Store Migration</h3>
                        <p>Moving from WooCommerce, Magento, OpenCart or a custom-built site? We move your products, customers, order history and URLs to Shopify, and set up 301 redirects so you keep the Google rankings you've already earned. If you'd rather stay on WordPress, our <a class="shp-link" href="wordpress.php">WordPress development team</a> can help instead.</p>
                    </article>
                    <article class="shp-service-card">
                        <span class="shp-service-icon"><i class="fa fa-tachometer-alt"></i></span>
                        <h3>Speed Optimization and Maintenance</h3>
                        <p>A slow store loses sales. We audit your theme and apps, fix what's dragging load times down, and keep your store running smoothly with monthly support.</p>
                    </article>
                </div>
                <a class='ibt-btn ibt-btn-secondary shopify-solutions-btn' href='contact.php' title="Get a Free Consultation">
                    <span>Get a Free Consultation</span>
                    <i class="icon-arrow-top"></i>
                </a>
            </div>
        </div>
    </div>
</section>
<!-- End lanuguage-sec -->

<section class="shopify-testimonials-sec ibt-section-gap">
    <div class="container">
        <div class="shopify-testimonials-head">
            <h2 class="shopify-testimonials-title">A Full-Service Shopify eCommerce Development <span>Company</span></h2>
            <p class="shp-full-intro">Building the store is only half the job. Getting people to visit it is the other half. As a Shopify eCommerce Development Company with an in-house marketing team, we help you with both.</p>
        </div>

        <div class="shopify-testimonials-grid">
            <article class="shopify-testimonial-card shp-full-card">
                <div class="shopify-avatar is-olive"><i class="fa fa-search"></i></div>
                <h4>Shopify SEO</h4>
                <p>Clean URLs, product schema, fast pages and keyword-rich collection pages. Our <a class="shp-link" href="seo-agency-mumbai/">SEO agency in Mumbai</a> team handles on-page and technical SEO so your products show up on Google.</p>
            </article>

            <article class="shopify-testimonial-card shp-full-card">
                <div class="shopify-avatar is-sand"><i class="fa fa-bullhorn"></i></div>
                <h4>Paid ads</h4>
                <p>Google Shopping and Meta ads that send buyers, not just clicks, through our <a class="shp-link" href="ppc-company-mumbai/">PPC management services</a>.</p>
            </article>

            <article class="shopify-testimonial-card shp-full-card">
                <div class="shopify-avatar is-green"><i class="fa fa-share-alt"></i></div>
                <h4>Social media</h4>
                <p>Instagram and Facebook shops linked to your Shopify catalogue, run by our <a class="shp-link" href="social-media-marketing-agency-mumbai/">social media marketing agency</a>.</p>
            </article>

            <article class="shopify-testimonial-card shp-full-card">
                <div class="shopify-avatar is-gold"><i class="fa fa-pen-nib"></i></div>
                <h4>Content</h4>
                <p>Product descriptions, blogs and buying guides that answer customer questions, from our <a class="shp-link" href="content-marketing-company-mumbai/">content marketing team</a>.</p>
            </article>
        </div>

        <p class="shp-full-more">Want the full picture? See our <a class="shp-link" href="digital-marketing-agency-mumbai/">digital marketing agency in Mumbai</a> services.</p>
    </div>
</section>

<!-- choose-us-sec4 -->
<section class="choose-us-sec4 ibt-section-gap">
    <div class="container">
        <div class="sec-title">
            <h2 class="title animated-heading">How We Build Your Shopify Store, Step by Step</h2>
        </div>
        <div class="swiper choose-slider4">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="choose-block4">
                        <span class="sub-title">01</span>
                        <h4 class="title">Discovery and strategy</h4>
                        <p>We learn about your business, products, audience and goals, then plan the right Shopify store experience.</p>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="choose-block4">
                        <span class="sub-title">02</span>
                        <h4 class="title">Store design and setup</h4>
                        <p>We design a clean storefront, organise collections and set up pages for a smooth shopping journey.</p>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="choose-block4">
                        <span class="sub-title">03</span>
                        <h4 class="title">Apps and integrations</h4>
                        <p>We connect payment gateways, shipping, WhatsApp, analytics and the essential Shopify apps for better performance.</p>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="choose-block4">
                        <span class="sub-title">04</span>
                        <h4 class="title">Launch and growth</h4>
                        <p>After testing every flow on mobile and desktop, we go live, then keep improving speed, usability and conversions.</p>
                    </div>
                </div>
                <!-- Repeated slides keep the looping slider full -->
                <div class="swiper-slide">
                    <div class="choose-block4">
                        <span class="sub-title">01</span>
                        <h4 class="title">Discovery and strategy</h4>
                        <p>We learn about your business, products, audience and goals, then plan the right Shopify store experience.</p>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="choose-block4">
                        <span class="sub-title">02</span>
                        <h4 class="title">Store design and setup</h4>
                        <p>We design a clean storefront, organise collections and set up pages for a smooth shopping journey.</p>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="choose-block4">
                        <span class="sub-title">03</span>
                        <h4 class="title">Apps and integrations</h4>
                        <p>We connect payment gateways, shipping, WhatsApp, analytics and the essential Shopify apps for better performance.</p>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="choose-block4">
                        <span class="sub-title">04</span>
                        <h4 class="title">Launch and growth</h4>
                        <p>After testing every flow on mobile and desktop, we go live, then keep improving speed, usability and conversions.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="slider-btn2">
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
        <p class="shp-process-note">Most stores go live in 3 to 6 weeks, depending on the number of products and custom features.</p>
    </div>
</section>
<!-- End choose-us-sec4 -->


<section class="choose-us-sec2 ibt-section-gap shopify-portfolio-sec">
    <div class="container">
        <div class="portfolio-head">
            <div class="sec-title">
                <h2 class="title">Shopify Stores We've Built That <span>Drive Results</span></h2>
                <p>Our work speaks louder than any sales pitch. Here are a few stores from our portfolio:</p>
                <span class="title-line"></span>
            </div>
            <div class="slider-btn2 portfolio-nav">
                <div class="swiper-button-prev shopify-portfolio-prev"></div>
                <div class="swiper-button-next shopify-portfolio-next"></div>
            </div>
        </div>
        <div class="swiper shopify-portfolio-slider">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <article class="portfolio-card">
                        <div class="portfolio-card__media">
                            <img src="assets/images/project/karantelecom.webp" alt="Karan Telecom Shopify store">
                        </div>
                        <div class="portfolio-card__body">
                            <h4 class="portfolio-card__title">Karan Telecom</h4>
                            <p>A mobile and accessories store with smart filters and quick product comparison.</p>
                        </div>
                    </article>
                </div>
                <div class="swiper-slide">
                    <article class="portfolio-card">
                        <div class="portfolio-card__media">
                            <img src="assets/images/project/transhubtech.webp" alt="Transhub Tech Shopify store">
                        </div>
                        <div class="portfolio-card__body">
                            <h4 class="portfolio-card__title">Transhub Tech</h4>
                            <p>A tech store built to explain complex products in simple language.</p>
                        </div>
                    </article>
                </div>
                <div class="swiper-slide">
                    <article class="portfolio-card">
                        <div class="portfolio-card__media">
                            <img src="assets/images/project/urbon.webp" alt="Urban Shopify store">
                        </div>
                        <div class="portfolio-card__body">
                            <h4 class="portfolio-card__title">Urban</h4>
                            <p>A lifestyle brand store focused on bold visuals and a fast checkout.</p>
                        </div>
                    </article>
                </div>
                <div class="swiper-slide">
                    <article class="portfolio-card">
                        <div class="portfolio-card__media">
                            <img src="assets/images/project/vp&son.webp" alt="VP & Son Shopify store">
                        </div>
                        <div class="portfolio-card__body">
                            <h4 class="portfolio-card__title">VP &amp; Son</h4>
                            <p>A food and spices store with clean category pages and easy reordering.</p>
                        </div>
                    </article>
                </div>
                <!-- Repeated slides keep the looping slider full -->
                <div class="swiper-slide">
                    <article class="portfolio-card">
                        <div class="portfolio-card__media">
                            <img src="assets/images/project/karantelecom.webp" alt="Karan Telecom Shopify store">
                        </div>
                        <div class="portfolio-card__body">
                            <h4 class="portfolio-card__title">Karan Telecom</h4>
                            <p>A mobile and accessories store with smart filters and quick product comparison.</p>
                        </div>
                    </article>
                </div>
                <div class="swiper-slide">
                    <article class="portfolio-card">
                        <div class="portfolio-card__media">
                            <img src="assets/images/project/transhubtech.webp" alt="Transhub Tech Shopify store">
                        </div>
                        <div class="portfolio-card__body">
                            <h4 class="portfolio-card__title">Transhub Tech</h4>
                            <p>A tech store built to explain complex products in simple language.</p>
                        </div>
                    </article>
                </div>
                <div class="swiper-slide">
                    <article class="portfolio-card">
                        <div class="portfolio-card__media">
                            <img src="assets/images/project/urbon.webp" alt="Urban Shopify store">
                        </div>
                        <div class="portfolio-card__body">
                            <h4 class="portfolio-card__title">Urban</h4>
                            <p>A lifestyle brand store focused on bold visuals and a fast checkout.</p>
                        </div>
                    </article>
                </div>
                <div class="swiper-slide">
                    <article class="portfolio-card">
                        <div class="portfolio-card__media">
                            <img src="assets/images/project/vp&son.webp" alt="VP & Son Shopify store">
                        </div>
                        <div class="portfolio-card__body">
                            <h4 class="portfolio-card__title">VP &amp; Son</h4>
                            <p>A food and spices store with clean category pages and easy reordering.</p>
                        </div>
                    </article>
                </div>
            </div>
        </div>
        <div class="portfolio-stats">
            <div class="portfolio-stat">
                <span class="portfolio-stat__icon"><i class="fa fa-shopping-bag"></i></span>
                <div class="portfolio-stat__copy">
                    <strong>150+</strong>
                    <span>Stores Built</span>
                </div>
            </div>
            <div class="portfolio-stat">
                <span class="portfolio-stat__icon"><i class="fa fa-users"></i></span>
                <div class="portfolio-stat__copy">
                    <strong>100+</strong>
                    <span>Happy Clients</span>
                </div>
            </div>
            <div class="portfolio-stat">
                <span class="portfolio-stat__icon"><i class="fa fa-chart-line"></i></span>
                <div class="portfolio-stat__copy">
                    <strong>99%</strong>
                    <span>Client Satisfaction</span>
                </div>
            </div>
            <div class="portfolio-stat">
                <span class="portfolio-stat__icon"><i class="fa fa-award"></i></span>
                <div class="portfolio-stat__copy">
                    <strong>2X</strong>
                    <span>Average Growth</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="client-trust-sec1 shp-vs">
    <div class="container">
        <div class="client-trust-wrap1">
            <div class="row align-items-center g-4">
                <div class="col-lg-6 order-lg-2">
                    <img src="./assets/images/new/shopify-service1.png" alt="Shopify vs other platforms" loading="lazy" decoding="async">
                </div>
                <div class="col-lg-6 order-lg-1">
                    <div class="client-trust-content1">
                        <h2 class="title">Shopify vs Other Platforms: Is Shopify Right for Your Business?</h2>
                        <p>Shopify is a strong choice if you want a store that's secure, quick to launch and easy to manage without a developer on call every day. It handles hosting, security and updates for you, and it grows with you from 10 products to 10,000.</p>
                        <p>If you need a complex portal, a custom ordering system or a booking platform, a fully custom build may suit you better. Our <a class="shp-link" href="web-development-company-mumbai/">web development company in Mumbai</a> team builds those too. Need a mobile app for your store? Our <a class="shp-link" href="app-development">app development team</a> can build iOS and Android apps that sync with Shopify. Not sure which way to go? Ask us. We'll give you an honest answer, even if it isn't Shopify.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="shp-cta-sec ibt-section-gap">
    <div class="container">
        <div class="shp-cta-box">
            <h2 class="title">Ready to Start Your Shopify Website Development in Mumbai?</h2>
            <p>You've got the products. We'll build the store that sells them. Book a free 30-minute call, tell us what you sell and where you're stuck, and we'll share a clear plan, timeline and quote with no strings attached.</p>
            <div class="shp-cta-actions">
                <a class='ibt-btn ibt-btn-secondary' href='contact.php' title="Get a Free Consultation">
                    <span>Get a Free Consultation</span>
                    <i class="icon-arrow-top"></i>
                </a>
                <span>or <a class="shp-link" href="contact.php">contact us today</a>.</span>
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
                    <img src="assets/images/new/elemets.png" alt="Frequently asked questions illustration" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="col-lg-8">
                <div class="faq-content">
                    <div class="sec-title">
                        <span class="sub-title">FAQs</span>
                        <h2 class="title animated-heading">Frequently Asked Questions About Shopify Website Development in Mumbai</h2>
                    </div>
                    <div class="accordion" id="shopifyFaq">
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="shpFaqHead1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#shpFaq1" aria-expanded="true" aria-controls="shpFaq1">
                                    Can you also help me market my Shopify store?
                                </button>
                            </h3>
                            <div id="shpFaq1" class="accordion-collapse collapse show" aria-labelledby="shpFaqHead1" data-bs-parent="#shopifyFaq">
                                <div class="accordion-body">
                                    Yes. As a Shopify eCommerce Development Company with an in-house marketing team, we handle Shopify SEO, Google Shopping ads, Meta ads, social media and content marketing to bring the right buyers to your store.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="shpFaqHead2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#shpFaq2" aria-expanded="false" aria-controls="shpFaq2">
                                    How long does it take to build a Shopify store?
                                </button>
                            </h3>
                            <div id="shpFaq2" class="accordion-collapse collapse" aria-labelledby="shpFaqHead2" data-bs-parent="#shopifyFaq">
                                <div class="accordion-body">
                                    A standard Shopify store takes 3 to 6 weeks to build. A simple setup with a ready theme can go live in about 2 weeks, while a custom design with many products or integrations may take 6 to 8 weeks.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="shpFaqHead3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#shpFaq3" aria-expanded="false" aria-controls="shpFaq3">
                                    Why should I choose a Shopify Development Company instead of building the store myself?
                                </button>
                            </h3>
                            <div id="shpFaq3" class="accordion-collapse collapse" aria-labelledby="shpFaqHead3" data-bs-parent="#shopifyFaq">
                                <div class="accordion-body">
                                    A Shopify Development Company saves you time and avoids costly mistakes. You can set up a basic store yourself, but an expert team gets payment gateways, GST, shipping, speed, SEO and mobile design right from day one, which means more sales sooner.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="shpFaqHead4">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#shpFaq4" aria-expanded="false" aria-controls="shpFaq4">
                                    What does Custom Shopify Website Development include?
                                </button>
                            </h3>
                            <div id="shpFaq4" class="accordion-collapse collapse" aria-labelledby="shpFaqHead4" data-bs-parent="#shopifyFaq">
                                <div class="accordion-body">
                                    Custom Shopify Website Development includes a unique theme designed for your brand, custom product and collection pages, special features coded in Liquid, app integrations and speed optimization. You get a store that fits your products instead of forcing them into a generic template.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="shpFaqHead5">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#shpFaq5" aria-expanded="false" aria-controls="shpFaq5">
                                    Do you offer Shopify Store Setup Services for new sellers?
                                </button>
                            </h3>
                            <div id="shpFaq5" class="accordion-collapse collapse" aria-labelledby="shpFaqHead5" data-bs-parent="#shopifyFaq">
                                <div class="accordion-body">
                                    Yes. Our Shopify Store Setup Services cover account setup, theme installation, product upload, collections, payment gateways, shipping, GST settings, legal pages and domain connection. We also show you how to add products and manage orders on your own.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="shpFaqHead6">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#shpFaq6" aria-expanded="false" aria-controls="shpFaq6">
                                    Which payment gateways can you add to my Shopify store in India?
                                </button>
                            </h3>
                            <div id="shpFaq6" class="accordion-collapse collapse" aria-labelledby="shpFaqHead6" data-bs-parent="#shopifyFaq">
                                <div class="accordion-body">
                                    We can add Razorpay, PayU, Cashfree, PayPal, Shopify Payments where available, UPI and Cash on Delivery. We pick the right mix based on your customers, order value and fees.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="shpFaqHead7">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#shpFaq7" aria-expanded="false" aria-controls="shpFaq7">
                                    Can you move my existing website to Shopify without losing Google rankings?
                                </button>
                            </h3>
                            <div id="shpFaq7" class="accordion-collapse collapse" aria-labelledby="shpFaqHead7" data-bs-parent="#shopifyFaq">
                                <div class="accordion-body">
                                    Yes. We migrate products, customers, orders and content from WooCommerce, Magento, OpenCart or custom sites to Shopify. We also set up 301 redirects from old URLs to new ones, which protects the rankings and traffic you've already built.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="shpFaqHead8">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#shpFaq8" aria-expanded="false" aria-controls="shpFaq8">
                                    Is Shopify good for small businesses in Mumbai?
                                </button>
                            </h3>
                            <div id="shpFaq8" class="accordion-collapse collapse" aria-labelledby="shpFaqHead8" data-bs-parent="#shopifyFaq">
                                <div class="accordion-body">
                                    Yes, Shopify is a great fit for small businesses in Mumbai. It's affordable to start, needs no server management, is secure by default and grows easily as your sales increase. Most small brands can manage daily tasks without any coding skills.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="shpFaqHead9">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#shpFaq9" aria-expanded="false" aria-controls="shpFaq9">
                                    Will my Shopify store be mobile-friendly and SEO-friendly?
                                </button>
                            </h3>
                            <div id="shpFaq9" class="accordion-collapse collapse" aria-labelledby="shpFaqHead9" data-bs-parent="#shopifyFaq">
                                <div class="accordion-body">
                                    Yes. Every store we build is designed mobile-first and tested on real phones. We also set up clean URLs, meta tags, product schema, image alt text and fast load times, so your store is ready to rank on Google from launch.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item mb-0">
                            <h3 class="accordion-header" id="shpFaqHead10">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#shpFaq10" aria-expanded="false" aria-controls="shpFaq10">
                                    Where is your Shopify development company in Kandivali located?
                                </button>
                            </h3>
                            <div id="shpFaq10" class="accordion-collapse collapse" aria-labelledby="shpFaqHead10" data-bs-parent="#shopifyFaq">
                                <div class="accordion-body">
                                    Our Shopify development company in Kandivali is at Office No. 501, 5th Floor, Ghanshyam Enclave, New Link Road, Kandivali (West), Mumbai 400067. You can visit us, call <a class="shp-link" href="tel:+918080803374">+91 8080 80 3374</a> or email <a class="shp-link" href="mailto:info@technofra.com">info@technofra.com</a> to book a meeting
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
