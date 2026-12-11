<!DOCTYPE html>
<html lang="en">


<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>
    <meta charset="UTF-8">

    <?php
    // Folder-style addresses (e.g. /ppc-company-mumbai/) make the browser resolve relative
    // paths like "assets/css/..." against that folder, so CSS, images and links 404.
    // When the address's folder differs from the site folder, pin relative URLs to the site folder.
    $tfSiteBase = rtrim(str_replace(chr(92), '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/') . '/';
    $tfReqPath  = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $tfReqDir   = substr($tfReqPath, 0, strrpos($tfReqPath, '/') + 1);
    if ($tfReqDir !== $tfSiteBase): ?>
        <base href="<?php echo htmlspecialchars($tfSiteBase, ENT_QUOTES, 'UTF-8'); ?>">
        <script>
            // With <base> set, "#section" links would jump to the home page; keep them on this page.
            document.addEventListener('click', function(e) {
                var a = e.target.closest ? e.target.closest('a[href^="#"]') : null;
                if (!a || e.defaultPrevented) return;
                var h = a.getAttribute('href');
                e.preventDefault();
                if (h.length > 1) {
                    var t = document.getElementById(decodeURIComponent(h.slice(1)));
                    if (t) {
                        t.scrollIntoView({
                            behavior: 'smooth'
                        });
                        history.replaceState(null, '', location.pathname + location.search + h);
                    }
                }
            });
        </script>
    <?php endif; ?>
    <?php if (basename($_SERVER['SCRIPT_NAME'] ?? '') === 'crm-development.php'): ?>
        <link rel="preload"
              as="image"
              href="<?php echo htmlspecialchars($tfSiteBase, ENT_QUOTES, 'UTF-8'); ?>assets/images/bg/banner_crm2.webp"
              fetchpriority="high">
    <?php endif; ?>
    <?php if (basename($_SERVER['SCRIPT_NAME'] ?? '') === 'shopify-development.php'): ?>
        <link rel="preload"
              as="image"
              href="<?php echo htmlspecialchars($tfSiteBase, ENT_QUOTES, 'UTF-8'); ?>assets/images/new/bannerbg.webp"
              fetchpriority="high">
    <?php endif; ?>
    <?php if (basename($_SERVER['SCRIPT_NAME'] ?? '') === 'social-media-marketing.php'): ?>
        <link rel="preload"
              href="assets/css/plugins/bootstrap.min.css"
              as="style">

        <link rel="preload"
              href="assets/css/style.min.css"
              as="style">
    <?php endif; ?>
    <!-- Google tag (gtag.js) - loaded after first interaction or idle, keeps it off the critical path -->
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'G-WCKV0NGPVQ');
        (function() {
            var loaded = false;

            function loadGA() {
                if (loaded) return;
                loaded = true;
                var s = document.createElement('script');
                s.async = true;
                s.src = 'https://www.googletagmanager.com/gtag/js?id=G-WCKV0NGPVQ';
                document.head.appendChild(s);
            }
            ['scroll', 'pointerdown', 'keydown', 'touchstart'].forEach(function(ev) {
                window.addEventListener(ev, loadGA, {
                    once: true,
                    passive: true
                });
            });
            window.addEventListener('load', function() {
                setTimeout(loadGA, 4000);
            });
        })();
    </script>
    <?php
    $pageTitle = $pageTitle ?? 'Technofra Website';
    $metaKeywords = $metaKeywords ?? '';
    $bodyClass = $bodyClass ?? 'hero-video-page';
    // Canonical URL: set $canonicalUrl before including header.php to override,
    // or set it to false to output no canonical tag.
    // Slugs in $canonicalMap mirror sitemap.xml; every other page uses its own clean URL.
    $siteUrl = 'https://technofra.com';
    if (!isset($canonicalUrl)) {
        $scriptFile = basename($_SERVER['SCRIPT_NAME'] ?? '');
        if ($scriptFile === '404.php') {
            $canonicalUrl = false; // error page: no canonical
        } else {
            $canonicalMap = [
                'index.php'                      => '/',
                'about-us.php'                   => '/about',
                'app-development.php'            => '/app-development',
                'domain-hosting.php'             => '/domain-hosting-services',
                'shopify-development.php'        => '/shopify-website-development',
                'digital-marketing.php'          => '/digital-marketing-agency-mumbai/',
                'seo.php'                        => '/seo-agency-mumbai/',
                'ppc.php'                        => '/ppc-company-mumbai/',
                'social-media-marketing.php'     => '/social-media-marketing-agency-mumbai/',
                'content-marketing.php'          => '/content-marketing-company-mumbai/',
                'web-design-and-development.php' => '/web-development-company-mumbai/',
                'ui-ux.php'                      => '/ui-ux-design-services-mumbai/',
                'crm-development.php'            => '/crm-development-company-mumbai/',
                'web&appmaintenance.php'         => '/web-app-maintenance',
                'wordpress.php'                  => '/wordpress-development',
                'portfolios.php'                 => '/portfolio',
            ];
            if (isset($canonicalMap[$scriptFile])) {
                $canonicalPath = $canonicalMap[$scriptFile];
            } else {
                $canonicalPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
                $canonicalPath = preg_replace('#/index(\.php)?$#i', '/', $canonicalPath);
                $canonicalPath = preg_replace('#\.php$#i', '', $canonicalPath);
                if ($canonicalPath === '' || $canonicalPath[0] !== '/') {
                    $canonicalPath = '/' . $canonicalPath;
                }
            }
            $canonicalUrl = $siteUrl . $canonicalPath;
        }
    }
    ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if (!empty($preloadItInfraHero)): ?>
        <link rel="preload"
              as="image"
              imagesrcset="assets/images/it-infrastructure/banner-mobile.webp 720w, assets/images/it-infrastructure/banner.webp 1024w"
              imagesizes="(max-width: 767px) calc(100vw - 32px), 600px"
              fetchpriority="high">
    <?php endif; ?>
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <?php if ($canonicalUrl !== false && $canonicalUrl !== ''): ?>
        <link rel="canonical" href="<?php echo htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>
    <?php if (!empty($metaDescription)): ?>
        <meta name="description" content="<?php echo htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8'); ?>">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Technofra">
        <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>">
        <meta property="og:description" content="<?php echo htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8'); ?>">
        <?php if ($canonicalUrl !== false && $canonicalUrl !== ''): ?>
            <meta property="og:url" content="<?php echo htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8'); ?>">
        <?php endif; ?>
        <?php if (!empty($ogImage)): ?>
            <meta property="og:image" content="<?php echo htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8'); ?>">
            <meta name="twitter:card" content="summary_large_image">
        <?php endif; ?>
    <?php endif; ?>
    <?php if (!empty($extraHead)) {
        echo $extraHead;
    } ?>
    <?php if (!empty($baseHref)): ?>
        <base href="<?php echo htmlspecialchars($baseHref, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>
    <?php if ($metaKeywords !== ''): ?>
        <meta name="keywords" content="<?php echo htmlspecialchars($metaKeywords, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>

    <!-- Preconnect for faster font loading (PUT THIS FIRST!) -->
    <?php if (basename($_SERVER['SCRIPT_NAME'] ?? '') !== 'social-media-marketing.php'): ?>
        <link rel="preconnect" href="https://fonts.googleapis.com/">
        <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <?php endif; ?>

    <!-- favicon -->
    <link rel="icon" type="image/png" href="assets/images/favicon.ico">

    <?php if (basename($_SERVER['SCRIPT_NAME'] ?? '') === 'crm-development.php'): ?>
        <link rel="preload"
              as="image"
              href="<?php echo htmlspecialchars($tfSiteBase, ENT_QUOTES, 'UTF-8'); ?>assets/images/bg/banner_crm2.webp"
              fetchpriority="high">
    <?php endif; ?>
    <?php if (basename($_SERVER['SCRIPT_NAME'] ?? '') === 'shopify-development.php'): ?>
        <link rel="preload"
              as="image"
              href="<?php echo htmlspecialchars($tfSiteBase, ENT_QUOTES, 'UTF-8'); ?>assets/images/new/bannerbg.webp"
              fetchpriority="high">
    <?php endif; ?>
    <?php if (basename($_SERVER['SCRIPT_NAME'] ?? '') === 'social-media-marketing.php'): ?>

        <link rel="stylesheet"
              href="assets/fonts/google/google-fonts-local.css">

        <noscript>
            <link rel="stylesheet"
                  href="assets/fonts/google/google-fonts-local.css">
        </noscript>

    <?php else: ?>

        <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100..800&amp;family=Manrope:wght@200..800&amp;display=swap"
              rel="stylesheet"
              media="print"
              onload="this.media='all'">

        <noscript>
            <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100..800&amp;family=Manrope:wght@200..800&amp;display=swap"
                  rel="stylesheet">
        </noscript>

    <?php endif; ?>


    <!-- Load Font Awesome CSS asynchronously -->
    <!-- <link rel="stylesheet" href="assets/css/font-awesome.min.css" media="print" onload="this.media='all'"> -->

    <!-- adding this for page speed test -->
    <?php if (empty($disableLegacyFontAwesome)): ?>
        <link rel="stylesheet"
            href="assets/css/font-awesome.min.css"
            media="print"
            onload="this.media='all'">
    <?php endif; ?>

    <!-- fontello font css -->
    <link rel="stylesheet" href="assets/css/plugins/fontello-enqueue.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="assets/css/plugins/fontello-icons.css" media="print" onload="this.media='all'">

    <!-- others css -->
    <!-- Keep these normal - needed for initial page load -->

    <link rel="stylesheet" href="assets/css/plugins/bootstrap.min.css">


    <link rel="stylesheet" href="assets/css/style.min.css">
    <!-- <link rel="stylesheet" href="assets/css/style2.min.css"> -->
    <?php
    $currentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
    $isSmmPage = (
        $currentPage === 'social-media-marketing.php'
    );

    if (
        $currentPage !== 'index.php'
        && $currentPage !== ''
        && !$isSmmPage
        && empty($optimizeDomainHosting)
        && empty($disableShopifyStyle2)
        && empty($disableStyle2)
    ):
    ?>
        <link rel="stylesheet" href="assets/css/style2.min.css">
    <?php endif; ?>



    <?php if (!empty($pageStylesheet)): ?>
        <?php foreach ((array) $pageStylesheet as $sheet): ?>

            <?php
            if (
                $isSmmPage &&
                basename(parse_url($sheet, PHP_URL_PATH) ?: '') === 'style2.min.css'
            ) {
                continue;
            }
            ?>

            <link rel="stylesheet" href="<?php echo htmlspecialchars($sheet, ENT_QUOTES, 'UTF-8'); ?>">

        <?php endforeach; ?>
    <?php endif; ?>

    <!-- Make these async - only used for specific components -->
    <!-- Async for page speed; omitted when disabled or on social media marketing. -->
    <?php if (empty($optimizeDomainHosting) && empty($disableSwiper) && !$isSmmPage): ?>
        <link rel="stylesheet" href="assets/css/plugins/swiper-bundle.min.css" media="print" onload="this.media='all'">
        <noscript>
            <link rel="stylesheet" href="assets/css/plugins/swiper-bundle.min.css">
        </noscript>
    <?php endif; ?>

    <!-- Async for page speed; omitted when disabled or on social media marketing. -->
    <?php if (empty($optimizeDomainHosting) && empty($disableLightGallery) && !$isSmmPage): ?>
        <link rel="stylesheet" href="assets/css/plugins/lightgallery-bundle.min.css" media="print" onload="this.media='all'">
        <noscript>
            <link rel="stylesheet" href="assets/css/plugins/lightgallery-bundle.min.css">
        </noscript>
    <?php endif; ?>

    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" media="print" onload="this.media='all'"> -->
    <noscript>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    </noscript>
    <!-- width/height attrs reserve space (no layout shift) without distorting images; zero specificity so any class rule still wins -->
    <style>
        :where(img[width][height]) {
            height: auto
        }
    </style>

    <!-- adding this for page speed test -->
    <?php if (basename($_SERVER['SCRIPT_NAME']) === 'domain-hosting.php'): ?>
        <link
            rel="preload"
            as="image"
            imagesrcset="
                ./assets/images/domain-hosting/domain-hosting-480.webp 480w,
                ./assets/images/domain-hosting/domain-hosting-768.webp 768w,
                ./assets/images/domain-hosting/domain-hosting.webp 1024w
            "
            imagesizes="(max-width: 991px) calc(100vw - 30px), 50vw"
            fetchpriority="high">
    <?php endif; ?>

</head>

<body class="<?php echo htmlspecialchars($bodyClass, ENT_QUOTES, 'UTF-8'); ?>">
    <div class="wrapper">
        <!-- Preloader removed: it hid the whole page until window "load" (up to 3.5s on mobile), delaying FCP/LCP -->

        <?php include __DIR__ . '/navbar.php'; ?>