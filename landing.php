<?php
// Load CMS data
$about = $wcu = $faq_data = [];
$testimonials_list = [];
$gallery_items = [];
$featuredServices = [];

if (file_exists(__DIR__ . '/admin/config.php')) {
    include __DIR__ . '/admin/config.php';

    $about_stmt = $pdo->prepare("SELECT * FROM about_settings WHERE id = 1");
    $about_stmt->execute();
    $about = $about_stmt->fetch() ?: [];

    $wcu_stmt = $pdo->prepare("SELECT * FROM why_choose_us_settings WHERE id = 1");
    $wcu_stmt->execute();
    $wcu = $wcu_stmt->fetch() ?: [];

    $faq_stmt = $pdo->prepare("SELECT * FROM faq_settings WHERE id = 1");
    $faq_stmt->execute();
    $faq_data = $faq_stmt->fetch() ?: [];

    $testimonials_list = $pdo->query("SELECT * FROM testimonials ORDER BY id DESC LIMIT 6")->fetchAll();
    $gallery_items = $pdo->query("SELECT * FROM gallery ORDER BY id DESC LIMIT 8")->fetchAll();
}

// Featured services from JSON (same logic as index.php)
if (file_exists(__DIR__ . '/services.json')) {
    $data = json_decode(file_get_contents(__DIR__ . '/services.json'), true);
    $limit = 4;
    $counter = 0;
    foreach ($data as $catValue) {
        foreach ($catValue as $subValue) {
            if ($counter >= $limit) break 2;
            if (isset($subValue['title'])) {
                $featuredServices[] = ['id' => '', 'details' => $subValue];
                $counter++;
            } elseif (is_array($subValue)) {
                foreach ($subValue as $itemKey => $itemValue) {
                    if ($counter >= $limit) break 3;
                    if ($itemKey === 'type') continue;
                    $featuredServices[] = ['id' => $itemKey, 'details' => $itemValue];
                    $counter++;
                }
            }
        }
    }
}

// Static gallery fallback images
$static_gallery = [
    'images/new/Batten1.jpg', 'images/new/Batten2.jpg', 'images/new/HybridFence3.jpg',
    'images/new/Capping.png', 'images/new/image1.png', 'images/new/image8.png',
];

$years_exp = (int)($about['years_experience'] ?? 10);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Free Quote | CONTOUR Exteriors — Fencing, Decking & Landscaping Victoria</title>
    <meta name="description" content="Get a free quote from CONTOUR Exteriors. Premium fencing, decking, retaining walls & landscaping across Victoria.">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="logo.png">
    <link rel="preload" href="logo.png" as="image">
    <link rel="preload" href="css/bootstrap.min.css" as="style">
    <link rel="preload" href="css/landing.css" as="style">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/landing.css">
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-57JZTT4H');</script>
    <!-- End Google Tag Manager -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;600;700&display=swap" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;600;700&display=swap"></noscript>
    <link rel="stylesheet" href="css/all.min.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="css/all.min.css"></noscript>
    <style>
        :root { --lp-base: #C7852E; --lp-dark: #1a1a1a; --lp-muted: #6b6b6b; --lp-light: #f9f7f4; }
        html, body { overflow-x: hidden; max-width: 100%; }
        body { font-family: 'DM Sans', system-ui, -apple-system, sans-serif; color: var(--lp-dark); padding-top: 60px; }
        img, video, iframe { max-width: 100%; height: auto; }
        .container-fluid { max-width: 100%; }
        .lp-header { position: fixed; top: 0; left: 0; right: 0; z-index: 1000; background: rgba(255,255,255,.97); backdrop-filter: blur(12px); box-shadow: 0 2px 20px rgba(0,0,0,.06); padding: 5px 0; }
        .lp-header__inner { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .lp-header__logo img { height: 44px; }
        .lp-header__nav { display: none; gap: 6px; flex-wrap: wrap; }
        @media (min-width: 1200px) { .lp-header__nav { display: flex; } }
        .lp-header__nav a { font-size: 12px; font-weight: 600; color: var(--lp-muted); text-decoration: none; padding: 6px 10px; border-radius: 4px; }
        .lp-header__nav a:hover { color: var(--lp-base); background: rgba(199,133,46,.08); }
        .lp-phone { color: var(--lp-dark); text-decoration: none; font-weight: 600; font-size: 14px; white-space: nowrap; }
        .lp-phone i { color: var(--lp-base); }
        .lp-btn-quote { background: var(--lp-base); color: #fff !important; padding: 10px 20px; border-radius: 6px; font-weight: 700; font-size: 13px; text-decoration: none; text-transform: uppercase; letter-spacing: .5px; border: none; white-space: nowrap; }
        .lp-btn-quote:hover { color: #fff; box-shadow: 0 6px 20px rgba(199,133,46,.35); }
        .lp-section { padding: 70px 0; content-visibility: auto; contain-intrinsic-size: auto 480px; }
        .lp-section--alt { background: var(--lp-light); }
        .lp-section--dark { background: var(--lp-dark); color: #fff; }
        .lp-section__tagline { color: var(--lp-base); font-size: 13px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 8px; }
        .lp-section__title { font-size: clamp(1.6rem, 3vw, 2.1rem); font-weight: 700; margin-bottom: 12px; }
        .lp-section--dark .lp-section__title { color: #fff; }
        .lp-form-block { background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); padding: 60px 0; }
        .lp-form-block--bottom { background: linear-gradient(135deg, #2d2d2d 0%, #1a1a1a 100%); }
        .lp-form-wrap { background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 24px 60px rgba(0,0,0,.2); max-width: 100%; }
        .lp-form-intro { padding: 40px; background: var(--lp-base); color: #fff; height: 100%; }
        .lp-form-intro h2 { font-size: 1.75rem; font-weight: 700; margin-bottom: 12px; }
        .lp-form-body { padding: 40px; max-width: 100%; overflow-x: hidden; box-sizing: border-box; }
        .lp-quote-form, .form-one__group, .form-one__control { max-width: 100%; min-width: 0; box-sizing: border-box; }
        .form-one input, .form-one textarea, .form-one__select, .form-one input[type=file] { max-width: 100%; box-sizing: border-box; }
        /* Details */
        .lp-details__card { background: #fff; border-radius: 12px; padding: 28px; height: 100%; border: 1px solid #eee; text-align: center; transition: .25s; }
        .lp-details__card:hover { border-color: var(--lp-base); box-shadow: 0 8px 30px rgba(199,133,46,.12); }
        .lp-details__card i { font-size: 32px; color: var(--lp-base); margin-bottom: 14px; }
        .lp-details__card h4 { font-size: 16px; font-weight: 700; margin-bottom: 6px; }
        .lp-details__card p, .lp-details__card a { font-size: 14px; color: var(--lp-muted); margin: 0; text-decoration: none; }
        .lp-details__card a:hover { color: var(--lp-base); }
        /* Awards & Lic */
        .lp-badge-card { background: #fff; border-radius: 12px; padding: 32px 20px; text-align: center; height: 100%; border: 1px solid #eee; }
        .lp-badge-card i { font-size: 40px; color: var(--lp-base); margin-bottom: 16px; }
        .lp-badge-card h4 { font-size: 16px; font-weight: 700; margin-bottom: 8px; }
        .lp-badge-card p { font-size: 13px; color: var(--lp-muted); margin: 0; }
        .lp-lic-card { background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.12); border-radius: 12px; padding: 28px; text-align: center; height: 100%; }
        .lp-lic-card i { font-size: 36px; color: var(--lp-base); margin-bottom: 14px; }
        /* About */
        .lp-about-img { border-radius: 12px; overflow: hidden; margin-bottom: 16px; }
        .lp-about-img img { width: 100%; height: 220px; object-fit: cover; }
        .lp-about-points li { display: flex; align-items: flex-start; gap: 10px; margin-bottom: 12px; font-size: 15px; }
        .lp-about-points i { color: var(--lp-base); margin-top: 4px; }
        .lp-years-badge { display: inline-flex; align-items: center; gap: 12px; background: var(--lp-base); color: #fff; padding: 12px 24px; border-radius: 8px; font-weight: 700; margin-bottom: 20px; }
        .lp-years-badge span { font-size: 2rem; line-height: 1; }
        /* Services */
        .lp-service-card { background: #fff; border-radius: 12px; overflow: hidden; height: 100%; box-shadow: 0 4px 20px rgba(0,0,0,.06); transition: .25s; }
        .lp-service-card:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(199,133,46,.15); }
        .lp-service-card img { width: 100%; height: 320px; object-fit: cover; }
        .lp-service-card__body { padding: 30px; }
        .lp-service-card h3 { font-size: 20px; font-weight: 700; margin-bottom: 12px; }
        .lp-service-card p { font-size: 15px; color: var(--lp-muted); margin: 0; line-height: 1.6; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        /* Gallery */
        .lp-gallery-item { border-radius: 12px; overflow: hidden; margin-bottom: 20px; box-shadow: 0 8px 24px rgba(0,0,0,.1); aspect-ratio: 4/3; }
        .lp-gallery-item img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .4s; }
        .lp-gallery-item:hover img { transform: scale(1.05); }
        /* Why choose - reuse theme */
        .lp-wcu-img img { width: 100%; border-radius: 10px; margin-bottom: 12px; }
        .faq-one__text { margin-bottom: 24px; }
        #testimonialSlider .carousel-indicators { bottom: -40px; }
        #testimonialSlider .carousel-indicators button { background-color: var(--lp-base); }
        /* Form extras */
        .form-one__control input[type="number"] { display: block; width: 100%; height: 60px; border: 1px solid #ececec; padding: 0 30px; color: #777; border-radius: 5px; }
        .gate-toggle-container {
            display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 12px;
            background: #f7f7f7; padding: 14px 16px; border-radius: 5px; border: 1px solid #ececec;
            width: 100%; box-sizing: border-box;
        }
        .gate-label { font-size: 15px; color: #777; margin: 0; font-weight: 500; flex: 1 1 100%; text-align: center; }
        .gate-switch-wrapper { display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .switch-text { font-size: 13px; color: #999; margin: 0 8px; text-transform: uppercase; flex-shrink: 0; }
        .switch { position: relative; display: inline-block; width: 52px; height: 28px; flex-shrink: 0; }
        .switch input { display: none; }
        .slider { position: absolute; cursor: pointer; background: #ccc; border-radius: 24px; inset: 0; transition: .4s; }
        .slider:before { position: absolute; content: ""; height: 20px; width: 20px; left: 4px; bottom: 4px; background: #fff; border-radius: 50%; transition: .4s; }
        input:checked + .slider { background: #28a745; }
        input:checked + .slider:before { transform: translateX(24px); }
        .small-spinner { width: 20px; height: 20px; border: 3px solid rgba(255,255,255,.3); border-top-color: #fff; border-radius: 50%; animation: spin .8s linear infinite; display: inline-block; margin-left: 10px; vertical-align: middle; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .floens-btn { width: 100%; max-width: 100%; box-sizing: border-box; text-align: center; }
        .floens-btn:disabled { opacity: .7; }
        .lp-footer { background: var(--lp-dark); color: rgba(255,255,255,.7); padding: 24px 0; text-align: center; font-size: 14px; }
        .lp-footer a { color: var(--lp-base); }
        .lp-header__logo { flex-shrink: 1; min-width: 0; }
        .lp-header__logo img { max-width: 160px; max-height: 50px; width: auto; height: auto; object-fit: contain; }
        .lp-form-block .container { padding-left: 12px; padding-right: 12px; }
        .lp-form-wrap .row { margin-left: 0; margin-right: 0; --bs-gutter-x: 0; }
        .lp-form-wrap .row > [class*="col-"] { padding-left: 0; padding-right: 0; }
        /* Premium FAQ */
        .lp-faq-custom .accordion { background: #fff !important; border: 1px solid #eee !important; border-radius: 12px !important; margin-bottom: 16px !important; box-shadow: 0 4px 15px rgba(0,0,0,0.03) !important; transition: .3s !important; padding: 0 !important; overflow: hidden !important; }
        .lp-faq-custom .accordion:hover { border-color: rgba(199,133,46,0.3) !important; box-shadow: 0 8px 25px rgba(0,0,0,0.06) !important; }
        .lp-faq-custom .accordion.active { border-color: var(--lp-base) !important; box-shadow: 0 8px 30px rgba(199,133,46,0.12) !important; }
        .lp-faq-custom .accordion-title { padding: 20px 24px !important; cursor: pointer !important; display: flex !important; justify-content: space-between !important; align-items: center !important; background: transparent !important; }
        .lp-faq-custom .accordion-title h4 { font-size: 1.1rem !important; font-weight: 600 !important; margin: 0 !important; color: var(--lp-dark) !important; display: flex !important; align-items: center !important; justify-content: space-between !important; width: 100% !important; background: none !important; padding: 0 !important; line-height: 1.4 !important; }
        .lp-faq-custom .accordion-title h4::before, .lp-faq-custom .accordion-title h4::after { display: none !important; }
        .lp-faq-custom .accordion-title__icon { position: relative !important; width: 32px !important; height: 32px !important; border-radius: 50% !important; background: rgba(199,133,46,0.1) !important; flex-shrink: 0 !important; margin-left: 20px !important; transition: .3s !important; display: flex !important; align-items: center !important; justify-content: center !important; border: none !important; }
        .lp-faq-custom .accordion-title__icon::before, .lp-faq-custom .accordion-title__icon::after { content: '' !important; position: absolute !important; background: var(--lp-base) !important; transition: .3s !important; display: block !important; }
        .lp-faq-custom .accordion-title__icon::before { width: 14px !important; height: 2px !important; }
        .lp-faq-custom .accordion-title__icon::after { width: 2px !important; height: 14px !important; }
        .lp-faq-custom .accordion.active .accordion-title__icon { background: var(--lp-base) !important; transform: rotate(90deg) !important; }
        .lp-faq-custom .accordion.active .accordion-title__icon::before, .lp-faq-custom .accordion.active .accordion-title__icon::after { background: #fff !important; }
        .lp-faq-custom .accordion.active .accordion-title__icon::after { opacity: 0 !important; }
        .lp-faq-custom .accordion-content { display: none !important; padding: 0 24px 24px !important; border: none !important; }
        .lp-faq-custom .accordion.active .accordion-content { display: block !important; animation: fadeIn .4s ease !important; }
        .lp-faq-custom .accordion-content .inner { padding: 0 !important; }
        .lp-faq-custom .accordion-content p { color: var(--lp-muted) !important; margin: 0 !important; line-height: 1.6 !important; font-size: 15px !important; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        /* Premium Testimonial Cards */
        .testimonials-card.lp-card-premium { background: #fff !important; border: none !important; border-radius: 16px !important; padding: 30px 24px !important; box-shadow: 0 4px 24px rgba(0,0,0,0.04) !important; height: 100% !important; display: flex !important; flex-direction: column !important; transition: all 0.3s ease !important; }
        .testimonials-card.lp-card-premium:hover { box-shadow: 0 10px 30px rgba(0,0,0,0.08) !important; transform: translateY(-3px) !important; }
        .testimonials-card.lp-card-premium .lp-stars { color: #f59e0b !important; letter-spacing: 2px !important; font-size: 16px !important; margin-bottom: 15px !important; display: block !important; }
        .testimonials-card.lp-card-premium .testimonials-card__text { font-size: 14px !important; line-height: 1.7 !important; color: var(--lp-dark) !important; flex-grow: 1 !important; margin-bottom: 24px !important; font-style: italic !important; }
        .testimonials-card.lp-card-premium .testimonials-card__person__name { font-size: 15px !important; font-weight: 700 !important; margin: 0 0 4px 0 !important; color: var(--lp-dark) !important; }
        .testimonials-card.lp-card-premium .testimonials-card__person__designation { font-size: 12px !important; color: var(--lp-muted) !important; text-transform: uppercase !important; letter-spacing: 1px !important; }
        @media (max-width: 991px) {
            body { padding-top: 64px; }
            .lp-form-intro, .lp-form-body { padding: 24px 16px; }
            .lp-header__nav { display: none; }
            .lp-btn-quote { padding: 10px 14px; font-size: 12px; }
        }
        @media (min-width: 576px) {
            .gate-toggle-container { flex-wrap: nowrap; justify-content: space-between; padding: 12px 20px; }
            .gate-label { flex: 1 1 auto; text-align: left; }
            .gate-switch-wrapper { justify-content: flex-end; }
            .floens-btn { width: auto; }
        }
    </style>
    
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-MZ78KX2NGN"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'G-MZ78KX2NGN');
    </script> 

</head>
<body>

<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-57JZTT4H"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<header class="lp-header">
    <div class="container-fluid px-3 px-lg-4">
        <div class="lp-header__inner">
            <a href="index.php" class="lp-header__logo"><img src="logo.png" alt="CONTOUR Exteriors" width="155" height="48" fetchpriority="high" decoding="async"></a>
            <nav class="lp-header__nav">
                <a href="#about">About</a>
                <a href="#services">Services</a>
                <a href="#why-choose-us">Why Us</a>
                <a href="#faq">FAQ</a>
                <a href="#testimonials">Reviews</a>
                <a href="#quote-form-bottom">Quote</a>
            </nav>
            <div class="d-flex align-items-center gap-2 gap-md-3">
                <a href="tel:+61420204727" class="lp-phone d-none d-md-inline"><i class="fas fa-phone-alt me-1"></i> +61 420 204 727</a>
                <a href="#quote-form-top" class="lp-btn-quote">Free Quote</a>
            </div>
        </div>
    </div>
</header>

<!-- 1. HERO & FORM (TOP) -->
<section class="lp-hero-block" id="quote-form-top" style="background: url('https://contourexteriors.com.au/admin/uploads/slider1_1779375188.png') no-repeat center center; background-size: cover; position: relative; padding: 40px 0; min-height: calc(100vh - 60px); display: flex; align-items: center;">
    <div style="position: absolute; inset: 0; background: rgba(0,0,0,0.6);"></div>
    <div class="container" style="position: relative; z-index: 1;">
        <div class="row align-items-center">
            <!-- Left Side: Subtitle & Checklist -->
            <div class="col-lg-7 text-white mb-4 mb-lg-0 pe-lg-5">
                <p style="font-size: 1.3rem; line-height: 1.5; margin-bottom: 30px; text-shadow: 1px 1px 4px rgba(0,0,0,0.5); font-weight: 400;">
                    CONTOUR Exteriors specializes in premium outdoor solutions. We provide durable fencing, luxury decking, and expert landscaping designed for the Australian lifestyle.
                </p>
                <div class="lp-hero-awards mt-4">
                    <div style="display:flex; flex-direction:column; gap:12px;">
                        <h4 style="font-size: 1.15rem; margin: 0; display:flex; align-items:center; gap:10px; font-weight: 600;"><span style="color:var(--lp-base);">✔</span> Industry Excellence</h4>
                        <h4 style="font-size: 1.15rem; margin: 0; display:flex; align-items:center; gap:10px; font-weight: 600;"><span style="color:var(--lp-base);">✔</span> 5-Star Rated</h4>
                        <h4 style="font-size: 1.15rem; margin: 0; display:flex; align-items:center; gap:10px; font-weight: 600;"><span style="color:var(--lp-base);">✔</span> Customer Choice</h4>
                        <h4 style="font-size: 1.15rem; margin: 0; display:flex; align-items:center; gap:10px; font-weight: 600;"><span style="color:var(--lp-base);">✔</span> <?php echo $years_exp; ?>+ Years Experience</h4>
                    </div>
                </div>
            </div>
            <!-- Right Side: Form -->
            <div class="col-lg-5">
                <div style="background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 15px 50px rgba(0,0,0,0.4);">
                    <form class="contact-one__form form-one lp-quote-form" id="contactFormTop" data-form-suffix="Top">
                        <div class="mb-3 text-center">
                            <h2 style="font-size: 1.6rem; font-weight: 700; color: #1a1a1a; margin-bottom: 5px;">Request a Free Quote</h2>
                        </div>
                        <div class="form-one__control mb-2" style="width: 100%; box-sizing: border-box;">
                            <input type="text" name="name" placeholder="Your name" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-family: inherit;">
                        </div>
                        <div class="form-one__control mb-2" style="width: 100%; box-sizing: border-box;">
                            <input type="email" name="email" placeholder="Your email" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-family: inherit;">
                        </div>
                        <div class="form-one__control mb-2" style="width: 100%; box-sizing: border-box;">
                            <input type="text" name="phone" placeholder="Your phone" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-family: inherit;">
                        </div>
                        <div class="form-one__control mb-2" style="width: 100%; box-sizing: border-box;">
                            <textarea name="message" placeholder="Message" rows="3" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-family: inherit; resize: vertical;"></textarea>
                        </div>
                        <div class="mt-2 lp-form-response" id="responseMessageTop"></div>
                        <div class="form-one__control mt-3">
                            <button type="submit" class="lp-btn-quote w-100" id="submitBtnTop" style="width: 100%; padding: 14px; font-size: 15px; border-radius: 6px;">
                                <span id="btnTextTop">Send Message</span>
                                <div id="btnLoaderTop" style="display:none;" class="small-spinner"></div>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>





<!-- 5. ABOUT -->
<section class="lp-section" id="about">
    <div class="container">
        <div class="row gutter-y-40 align-items-center">
            <!-- Left Side: Images -->
            <div class="col-lg-6">
                <div style="position: relative; padding-right: 30px; padding-bottom: 30px;">
                    <!-- Main Large Image -->
                    <?php 
                        $img1 = !empty($about['about_img1']) ? 'admin/' . $about['about_img1'] : 'images/new/image1.png';
                        $img2 = !empty($about['about_img2']) ? 'admin/' . $about['about_img2'] : 'images/new/image2.png';
                    ?>
                    <div style="border-radius: 16px; overflow: hidden; box-shadow: 0 15px 40px rgba(0,0,0,0.1); position: relative; z-index: 1;">
                        <img src="<?php echo htmlspecialchars($img1); ?>" alt="CONTOUR Exteriors project" style="width: 100%; height: 420px; object-fit: cover; display: block;">
                    </div>
                    <!-- Secondary Small Image -->
                    <div style="position: absolute; bottom: 0; right: 0; width: 55%; border-radius: 16px; overflow: hidden; border: 8px solid #fff; box-shadow: 0 10px 30px rgba(0,0,0,0.15); z-index: 2;">
                        <img src="<?php echo htmlspecialchars($img2); ?>" alt="Outdoor living" style="width: 100%; height: 240px; object-fit: cover; display: block;">
                    </div>
                    <!-- Experience Badge -->
                    <?php if ($years_exp > 0): ?>
                    <div style="position: absolute; top: 40px; left: -20px; background: var(--lp-base); color: #fff; padding: 20px 25px; border-radius: 12px; box-shadow: 0 10px 25px rgba(199,133,46,0.3); z-index: 3; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                        <span style="font-size: 2.5rem; font-weight: 800; line-height: 1; margin-bottom: 5px;"><?php echo $years_exp; ?>+</span>
                        <span style="font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">Years Exp.</span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Right Side: Content -->
            <div class="col-lg-6 ps-lg-5 mt-5 mt-lg-0">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                    <span style="display: block; width: 40px; height: 2px; background: var(--lp-base);"></span>
                    <p class="lp-section__tagline" style="margin: 0; letter-spacing: 2px;">ABOUT US</p>
                </div>
                <h2 style="font-size: 2.5rem; font-weight: 700; color: #1a1a1a; margin-bottom: 25px; line-height: 1.2;">Leading Experts in Modern Fencing & Outdoor Living</h2>
                <p style="font-size: 16px; color: var(--lp-muted); line-height: 1.8; margin-bottom: 30px;">
                    <?php echo htmlspecialchars($about['content_one'] ?? 'CONTOUR Exteriors is a premier outdoor construction specialist dedicated to enhancing your property\'s value and security. We deliver durable fencing, luxury hardwood decking, and structural retaining walls designed for the Australian climate.'); ?>
                </p>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div style="display: flex; align-items: center; gap: 12px; background: #fdfbf8; padding: 15px; border-radius: 8px; border: 1px solid #eee; height: 100%;">
                            <div style="width: 24px; height: 24px; border-radius: 50%; background: var(--lp-base); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 10px; flex-shrink: 0;">
                                <i class="fas fa-check"></i>
                            </div>
                            <span style="font-size: 14px; font-weight: 600; color: #333; line-height: 1.3;"><?php echo htmlspecialchars($about['point_one'] ?? 'Premium Fencing'); ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div style="display: flex; align-items: center; gap: 12px; background: #fdfbf8; padding: 15px; border-radius: 8px; border: 1px solid #eee; height: 100%;">
                            <div style="width: 24px; height: 24px; border-radius: 50%; background: var(--lp-base); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 10px; flex-shrink: 0;">
                                <i class="fas fa-check"></i>
                            </div>
                            <span style="font-size: 14px; font-weight: 600; color: #333; line-height: 1.3;"><?php echo htmlspecialchars($about['point_two'] ?? 'Custom Decking'); ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div style="display: flex; align-items: center; gap: 12px; background: #fdfbf8; padding: 15px; border-radius: 8px; border: 1px solid #eee; height: 100%;">
                            <div style="width: 24px; height: 24px; border-radius: 50%; background: var(--lp-base); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 10px; flex-shrink: 0;">
                                <i class="fas fa-check"></i>
                            </div>
                            <span style="font-size: 14px; font-weight: 600; color: #333; line-height: 1.3;"><?php echo htmlspecialchars($about['point_three'] ?? 'Retaining Walls'); ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div style="display: flex; align-items: center; gap: 12px; background: #fdfbf8; padding: 15px; border-radius: 8px; border: 1px solid #eee; height: 100%;">
                            <div style="width: 24px; height: 24px; border-radius: 50%; background: var(--lp-base); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 10px; flex-shrink: 0;">
                                <i class="fas fa-check"></i>
                            </div>
                            <span style="font-size: 14px; font-weight: 600; color: #333; line-height: 1.3;"><?php echo htmlspecialchars($about['point_four'] ?? 'Expert Landscaping'); ?></span>
                        </div>
                    </div>
                </div>
                <div class="mt-4 pt-3">
                    <a href="tel:+61420204727" class="lp-btn-quote" style="display: inline-flex; align-items: center; gap: 10px; padding: 15px 32px; border-radius: 8px; font-size: 15px; font-weight: 700; text-decoration: none; text-transform: uppercase; letter-spacing: 1px; background: var(--lp-base); color: #fff; border: 2px solid var(--lp-base); transition: all 0.3s ease;">
                        <i class="fas fa-phone-alt"></i> Call Now - Get Free Quote
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. LICENCES -->
<section class="lp-section lp-section--dark" id="licenses">
    <div class="container">
        <div class="text-center mb-5">
            <p class="lp-section__tagline">Compliance</p>
            <h2 class="lp-section__title">Licences & Certifications</h2>
            <p class="text-white-50 mx-auto" style="max-width:560px;">Fully compliant, insured and professional — your project is in safe hands.</p>
        </div>
        <div class="row g-4">
            <div class="col-6 col-md-3">
                <div class="lp-lic-card">
                    <i class="fas fa-id-card"></i>
                    <h4>Licensed Builder</h4>
                    <p class="text-white-50 small mb-0">Registered & qualified for structural outdoor works.</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="lp-lic-card">
                    <i class="fas fa-shield-alt"></i>
                    <h4>Fully Insured</h4>
                    <p class="text-white-50 small mb-0">Public liability insurance for your peace of mind.</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="lp-lic-card">
                    <i class="fas fa-hard-hat"></i>
                    <h4>WorkSafe Compliant</h4>
                    <p class="text-white-50 small mb-0">Safe worksites and OH&S standards on every job.</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="lp-lic-card">
                    <i class="fas fa-file-contract"></i>
                    <h4>Workmanship Warranty</h4>
                    <p class="text-white-50 small mb-0">Quality guaranteed on all installations we complete.</p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- 6. SERVICES -->
<section class="lp-section lp-section--alt" id="services">
    <div class="container">
        <div class="text-center mb-5">
            <p class="lp-section__tagline">Services</p>
            <h2 class="lp-section__title">We Provide Best Fencing & Landscaping Services</h2>
        </div>
        <div class="row g-4">
            <?php
            $icons = ['icon-tile', 'icon-parquet', 'icon-tiles', 'icon-carpet'];
            foreach ($featuredServices as $index => $service):
                $sData = $service['details'];
                $sId = $service['id'];
                $imgUrl = isset($sData['images'][0]) ? $sData['images'][0] : ($sData['image'] ?? 'images/new/image8.png');
            ?>
            <div class="col-md-6 col-lg-6">
                <div class="lp-service-card">
                    <img src="<?php echo htmlspecialchars($imgUrl); ?>" alt="<?php echo htmlspecialchars($sData['title']); ?>" width="400" height="180" loading="lazy" decoding="async">
                    <div class="lp-service-card__body">
                        <h3><?php echo htmlspecialchars($sData['title']); ?></h3>
                        <?php $svcIntro = $sData['intro'] ?? $sData['description'] ?? ''; ?>
                        <?php if ($svcIntro): ?><p><?php echo htmlspecialchars($svcIntro); ?></p><?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if (empty($featuredServices)): ?>
            <?php
            $fallbackServices = [
                ['title' => 'Colorbond Fencing', 'img' => 'images/new/image8.png'],
                ['title' => 'Timber Paling Fence', 'img' => 'images/new/Batten1.jpg'],
                ['title' => 'Merbau Decking', 'img' => 'images/new/image1.png'],
                ['title' => 'Retaining Walls', 'img' => 'images/new/image3.png'],
            ];
            foreach ($fallbackServices as $fs): ?>
            <div class="col-md-6 col-lg-3">
                <div class="lp-service-card">
                    <img src="<?php echo $fs['img']; ?>" alt="<?php echo $fs['title']; ?>" width="400" height="180" loading="lazy" decoding="async">
                    <div class="lp-service-card__body"><h3><?php echo $fs['title']; ?></h3></div>
                </div>
            </div>
            <?php endforeach; endif; ?>
        </div>
        <div class="text-center mt-5 pt-3">
            <a href="tel:+61420204727" class="lp-btn-quote" style="display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 16px 36px; border-radius: 8px; font-size: 16px; font-weight: 700; text-decoration: none; text-transform: uppercase; letter-spacing: 1px; background: var(--lp-base); color: #fff; border: 2px solid var(--lp-base); transition: all 0.3s ease; box-shadow: 0 8px 25px rgba(199,133,46,0.25);">
                <i class="fas fa-phone-alt"></i> Call Now - Get Free Quote
            </a>
        </div>
    </div>
</section>

<!-- 7. IMAGES -->
<section class="lp-section" id="images">
    <div class="container-fluid px-lg-4">
        <div class="text-center mb-5 px-3">
            <p class="lp-section__tagline">Portfolio</p>
            <h2 class="lp-section__title">Our Project Gallery</h2>
        </div>
        <div class="row px-2">
            <?php if (!empty($gallery_items)): ?>
                <?php foreach ($gallery_items as $g): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="lp-gallery-item">
                        <img src="admin/<?php echo htmlspecialchars($g['image_path'] ?? ''); ?>" alt="Gallery" width="400" height="300" loading="lazy" decoding="async">
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <?php foreach ($static_gallery as $img): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="lp-gallery-item">
                        <img src="<?php echo htmlspecialchars($img); ?>" alt="CONTOUR Exteriors project" width="400" height="300" loading="lazy" decoding="async">
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- 8. WHY CHOOSE US -->
<section class="lp-section lp-section--alt expertise-one" id="why-choose-us" style="background: #fdfbf8;">
    <div class="container">
        <div class="row gutter-y-50 align-items-center">
            <!-- Left Side: Content -->
            <div class="col-lg-6 pe-lg-5">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                    <span style="display: block; width: 40px; height: 2px; background: var(--lp-base);"></span>
                    <p class="lp-section__tagline" style="margin: 0; letter-spacing: 2px;">WHY CHOOSE US</p>
                </div>
                <h2 style="font-size: 2.5rem; font-weight: 700; color: #1a1a1a; margin-bottom: 25px; line-height: 1.2;">Expert Outdoor Builders for Your Home</h2>
                <p style="font-size: 16px; color: var(--lp-muted); line-height: 1.8; margin-bottom: 40px;">
                    <?php echo htmlspecialchars($wcu['section_content'] ?? 'Providing high-end outdoor solutions tailored for secure, beautiful Australian homes. We take pride in our precision and attention to detail, ensuring every project is built to exceed expectations and withstand the elements.'); ?>
                </p>
                
                <div class="row g-4">
                    <div class="col-sm-6">
                        <div style="display: flex; align-items: flex-start; gap: 15px;">
                            <div style="width: 45px; height: 45px; border-radius: 12px; background: rgba(199,133,46,0.1); color: var(--lp-base); display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                                <i class="fas fa-hammer"></i>
                            </div>
                            <div>
                                <h4 style="font-size: 16px; font-weight: 700; margin-bottom: 5px; color: #1a1a1a;">Precision Fencing</h4>
                                <p style="font-size: 13.5px; color: var(--lp-muted); line-height: 1.5; margin: 0;">Built to perfection using premium Colorbond & timber.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div style="display: flex; align-items: flex-start; gap: 15px;">
                            <div style="width: 45px; height: 45px; border-radius: 12px; background: rgba(199,133,46,0.1); color: var(--lp-base); display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                                <i class="fas fa-ruler-combined"></i>
                            </div>
                            <div>
                                <h4 style="font-size: 16px; font-weight: 700; margin-bottom: 5px; color: #1a1a1a;">Custom Decking</h4>
                                <p style="font-size: 13.5px; color: var(--lp-muted); line-height: 1.5; margin: 0;">Tailored luxury decking designs for your lifestyle.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div style="display: flex; align-items: flex-start; gap: 15px;">
                            <div style="width: 45px; height: 45px; border-radius: 12px; background: rgba(199,133,46,0.1); color: var(--lp-base); display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div>
                                <h4 style="font-size: 16px; font-weight: 700; margin-bottom: 5px; color: #1a1a1a;">Guaranteed Work</h4>
                                <p style="font-size: 13.5px; color: var(--lp-muted); line-height: 1.5; margin: 0;">Backed by our robust workmanship warranty.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div style="display: flex; align-items: flex-start; gap: 15px;">
                            <div style="width: 45px; height: 45px; border-radius: 12px; background: rgba(199,133,46,0.1); color: var(--lp-base); display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                                <i class="fas fa-star"></i>
                            </div>
                            <div>
                                <h4 style="font-size: 16px; font-weight: 700; margin-bottom: 5px; color: #1a1a1a;">Customer Satisfaction</h4>
                                <p style="font-size: 13.5px; color: var(--lp-muted); line-height: 1.5; margin: 0;">Top-rated service focused on clear communication.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-4 pt-3">
                    <a href="tel:+61420204727" class="lp-btn-quote" style="display: inline-flex; align-items: center; gap: 10px; padding: 15px 32px; border-radius: 8px; font-size: 15px; font-weight: 700; text-decoration: none; text-transform: uppercase; letter-spacing: 1px; background: var(--lp-base); color: #fff; border: 2px solid var(--lp-base); transition: all 0.3s ease;">
                        <i class="fas fa-phone-alt"></i> Call Now - Get Free Quote
                    </a>
                </div>
            </div>
            
            <!-- Right Side: Masonry Collage -->
            <div class="col-lg-6 mt-5 mt-lg-0">
                <div style="position: relative; height: 520px; width: 100%;">
                    <?php 
                        $img1 = !empty($wcu['choose_img1']) ? 'admin/' . $wcu['choose_img1'] : 'images/new/image4.png';
                        $img2 = !empty($wcu['choose_img2']) ? 'admin/' . $wcu['choose_img2'] : 'images/new/image5.png';
                        $img3 = !empty($wcu['choose_img3']) ? 'admin/' . $wcu['choose_img3'] : 'images/new/image8.png';
                    ?>
                    <!-- Top Left Image -->
                    <div style="position: absolute; top: 0; left: 0; width: 55%; height: 260px; border-radius: 16px 40px 16px 16px; border: 8px solid #fdfbf8; overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.08); z-index: 3;">
                        <img src="<?php echo htmlspecialchars($img1); ?>" alt="Fencing" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <!-- Bottom Right Image -->
                    <div style="position: absolute; bottom: 0; right: 0; width: 55%; height: 260px; border-radius: 16px 16px 40px 16px; border: 8px solid #fdfbf8; overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.08); z-index: 3;">
                        <img src="<?php echo htmlspecialchars($img2); ?>" alt="Decking" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <!-- Center Background Image -->
                    <div style="position: absolute; top: 15%; left: 15%; width: 70%; height: 360px; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.05); z-index: 1;">
                        <img src="<?php echo htmlspecialchars($img3); ?>" alt="Landscaping" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 9. FAQ -->
<section class="lp-section faq-one" id="faq" style="background: linear-gradient(to bottom, #ffffff, #fdfbf8);">
    <div class="container">
        <div class="row gutter-y-50">
            <div class="col-lg-4 pe-lg-5">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                    <span style="display: block; width: 40px; height: 2px; background: var(--lp-base);"></span>
                    <p class="lp-section__tagline" style="margin: 0; letter-spacing: 2px;">FAQ</p>
                </div>
                <h2 style="font-size: 2.5rem; font-weight: 700; color: #1a1a1a; margin-bottom: 25px; line-height: 1.2;">Frequently Asked Questions</h2>
                <p style="font-size: 16px; color: var(--lp-muted); line-height: 1.8; margin-bottom: 30px;">
                    <?php echo htmlspecialchars($faq_data['faq_content'] ?? 'Find answers to common questions about our fencing, decking, and outdoor transformation services.'); ?>
                </p>
                <div style="background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1px solid #eee;">
                    <div style="width: 50px; height: 50px; border-radius: 50%; background: rgba(199,133,46,0.1); color: var(--lp-base); display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 15px;">
                        <i class="fas fa-question-circle"></i>
                    </div>
                    <h4 style="font-size: 18px; font-weight: 700; margin-bottom: 10px;">Have more questions?</h4>
                    <p style="font-size: 14px; color: var(--lp-muted); margin-bottom: 20px;">Our expert team is ready to help you with your project.</p>
                    <a href="#quote-form-bottom" class="lp-btn-quote" style="display: inline-block; padding: 12px 25px; border-radius: 6px; font-size: 14px; text-decoration: none;">Get in Touch</a>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="faq-accordion lp-faq-custom">
                    <?php
                    $faqs = [
                        ['q' => $faq_data['question1'] ?? 'How long does a standard fence installation take?', 'a' => $faq_data['answer1'] ?? ''],
                        ['q' => $faq_data['question2'] ?? 'Do I need council approval for my retaining wall or deck?', 'a' => $faq_data['answer2'] ?? ''],
                        ['q' => $faq_data['question3'] ?? 'What is the advantage of Composite vs. Merbau decking?', 'a' => $faq_data['answer3'] ?? ''],
                        ['q' => $faq_data['question4'] ?? 'Do you provide a warranty on your workmanship?', 'a' => $faq_data['answer4'] ?? ''],
                        ['q' => $faq_data['question5'] ?? 'What areas do you currently service?', 'a' => $faq_data['answer5'] ?? ''],
                    ];
                    foreach ($faqs as $i => $faq):
                        $active = $i === 0 ? ' active' : '';
                    ?>
                    <div class="accordion<?php echo $active; ?>">
                        <div class="accordion-title">
                            <h4><?php echo htmlspecialchars($faq['q']); ?><span class="accordion-title__icon"></span></h4>
                        </div>
                        <div class="accordion-content">
                            <div class="inner"><p><?php echo htmlspecialchars($faq['a']); ?></p></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 10. TESTIMONIALS -->
<section class="lp-section lp-section--alt" id="testimonials">
    <div class="container">
        <div class="text-center mb-5">
            <div style="display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 15px;">
                <span style="display: block; width: 40px; height: 2px; background: var(--lp-base);"></span>
                <p class="lp-section__tagline" style="margin: 0; letter-spacing: 2px;">TESTIMONIALS</p>
                <span style="display: block; width: 40px; height: 2px; background: var(--lp-base);"></span>
            </div>
            <h2 style="font-size: 2.5rem; font-weight: 700; color: #1a1a1a; margin-bottom: 25px; line-height: 1.2;">What People Say About Our Services</h2>
        </div>
        <?php if (!empty($testimonials_list)): ?>
        <div id="testimonialSlider" class="carousel slide" data-bs-ride="false">
            <div class="carousel-indicators">
                <?php $slideCount = ceil(count($testimonials_list) / 4); for ($i = 0; $i < max(1, $slideCount); $i++): ?>
                <button type="button" data-bs-target="#testimonialSlider" data-bs-slide-to="<?php echo $i; ?>" <?php echo $i === 0 ? 'class="active"' : ''; ?>></button>
                <?php endfor; ?>
            </div>
            <div class="carousel-inner pb-5">
                <?php
                $item_active = true;
                for ($t = 0; $t < count($testimonials_list); $t += 4):
                ?>
                <div class="carousel-item <?php echo $item_active ? 'active' : ''; ?>">
                    <?php $item_active = false; ?>
                    <div class="row g-4 align-items-stretch">
                        <?php for ($j = 0; $j < 4; $j++): ?>
                            <?php if (isset($testimonials_list[$t + $j])): $row = $testimonials_list[$t + $j]; ?>
                            <div class="col-md-6 col-lg-3">
                                <div class="testimonials-card" style="background: #fff; border-radius: 16px; padding: 40px 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.06); height: 100%; position: relative; overflow: hidden; border: 1px solid rgba(0,0,0,0.02); display: flex; flex-direction: column;">
                                    <i class="fas fa-quote-right" style="position: absolute; top: -15px; right: 20px; font-size: 100px; color: rgba(199,133,46,0.05); z-index: 1;"></i>
                                    <div style="position: relative; z-index: 2; flex-grow: 1; display: flex; flex-direction: column;">
                                        <div style="color: #f59e0b; font-size: 14px; letter-spacing: 2px; margin-bottom: 20px;">★★★★★</div>
                                        <p style="font-size: 15px; color: var(--lp-dark); line-height: 1.8; font-style: italic; margin-bottom: 25px; flex-grow: 1;">"<?php echo htmlspecialchars($row['client_message']); ?>"</p>
                                        <div style="display: flex; align-items: center; gap: 15px; border-top: 1px solid #f0f0f0; padding-top: 20px;">
                                            <div style="width: 45px; height: 45px; border-radius: 50%; background: var(--lp-base); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 18px; font-weight: bold; flex-shrink: 0;">
                                                <?php echo strtoupper(substr($row['client_name'], 0, 1)); ?>
                                            </div>
                                            <div>
                                                <h3 style="font-size: 16px; font-weight: 700; margin: 0 0 3px 0; color: #1a1a1a;"><?php echo htmlspecialchars($row['client_name']); ?></h3>
                                                <span style="font-size: 12px; color: var(--lp-muted); text-transform: uppercase; letter-spacing: 1px; font-weight: 600;"><?php echo htmlspecialchars($row['client_designation']); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </div>
                </div>
                <?php endfor; ?>
            </div>
        </div>
        <?php else: ?>
        <p class="text-center text-muted">Customer reviews coming soon.</p>
        <?php endif; ?>
    </div>
</section>

<!-- 11. FORM (BOTTOM) -->
<section class="lp-form-block lp-form-block--bottom" id="quote-form-bottom" style="background: url('admin/uploads/slider2_1779375188.png') no-repeat center center; background-size: cover; position: relative; padding: 100px 0;">
    <div style="position: absolute; inset: 0; background: rgba(0,0,0,0.75);"></div>
    <div class="container" style="position: relative; z-index: 1;">
        <div class="row align-items-center">
            <!-- Left Side: Text -->
            <div class="col-lg-7 text-white mb-5 mb-lg-0 pe-lg-5">
                <p class="lp-section__tagline" style="color:var(--lp-base); margin-bottom: 10px;">Ready to Start?</p>
                <h2 style="font-size: 2.8rem; font-weight: 700; margin-bottom: 25px; line-height: 1.2;">Let's Bring Your Vision To Life</h2>
                <p style="font-size: 1.2rem; line-height: 1.6; color: rgba(255,255,255,0.8); margin-bottom: 30px;">
                    Whether it's a new deck, secure fencing, or a complete landscape transformation, our expert team is ready to help. Fill out the form to request a free, no-obligation quote today.
                </p>
                <div class="d-flex flex-wrap gap-4 mt-4">
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--lp-base); display: flex; align-items: center; justify-content: center; font-size: 20px;">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div>
                            <p style="margin: 0; font-size: 13px; color: rgba(255,255,255,0.7); text-transform: uppercase; letter-spacing: 1px;">Call Us Today</p>
                            <a href="tel:+61420204727" style="color: #fff; font-size: 18px; font-weight: 700; text-decoration: none;">+61 420 204 727</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Right Side: Form -->
            <div class="col-lg-5">
                <div style="background: #fff; padding: 40px 30px; border-radius: 16px; box-shadow: 0 15px 50px rgba(0,0,0,0.4);">
                    <div class="text-center mb-4">
                        <h2 style="font-size: 1.8rem; font-weight: 700; color: #1a1a1a; margin-bottom: 5px;">Request a Quote</h2>
                        <p style="color: var(--lp-muted); font-size: 14px; margin: 0;">Quick, easy, and secure.</p>
                    </div>
                    <form class="contact-one__form form-one lp-quote-form" id="contactFormBottom" data-form-suffix="Bottom">
                        <div class="form-one__control mb-3" style="width: 100%; box-sizing: border-box;">
                            <input type="text" name="name" placeholder="Your name" required style="width: 100%; padding: 14px 16px; border: 1px solid #eaeaea; border-radius: 8px; background: #fdfdfd; box-sizing: border-box; font-family: inherit; font-size: 15px; transition: all 0.3s;">
                        </div>
                        <div class="form-one__control mb-3" style="width: 100%; box-sizing: border-box;">
                            <input type="email" name="email" placeholder="Your email" required style="width: 100%; padding: 14px 16px; border: 1px solid #eaeaea; border-radius: 8px; background: #fdfdfd; box-sizing: border-box; font-family: inherit; font-size: 15px; transition: all 0.3s;">
                        </div>
                        <div class="form-one__control mb-3" style="width: 100%; box-sizing: border-box;">
                            <input type="text" name="phone" placeholder="Your phone" required style="width: 100%; padding: 14px 16px; border: 1px solid #eaeaea; border-radius: 8px; background: #fdfdfd; box-sizing: border-box; font-family: inherit; font-size: 15px; transition: all 0.3s;">
                        </div>
                        <div class="form-one__control mb-3" style="width: 100%; box-sizing: border-box;">
                            <textarea name="message" placeholder="How can we help?" rows="4" style="width: 100%; padding: 14px 16px; border: 1px solid #eaeaea; border-radius: 8px; background: #fdfdfd; box-sizing: border-box; font-family: inherit; font-size: 15px; resize: vertical; transition: all 0.3s;"></textarea>
                        </div>
                        <div class="mt-2 lp-form-response" id="responseMessageBottom"></div>
                        <div class="form-one__control mt-4">
                            <button type="submit" class="lp-btn-quote w-100" id="submitBtnBottom" style="width: 100%; padding: 16px; font-size: 16px; border-radius: 8px; text-transform: uppercase; font-weight: 700; letter-spacing: 1px; border: none; background: var(--lp-base); color: #fff; transition: background 0.3s;">
                                <span id="btnTextBottom">Get Your Free Quote</span>
                                <div id="btnLoaderBottom" style="display:none;" class="small-spinner"></div>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- DETAILS (MOVED TO BOTTOM) -->
<section class="lp-section" id="details" style="background: #fdfbf8;">
    <div class="container">
        <div class="text-center mb-5">
            <div style="display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 15px;">
                <span style="display: block; width: 40px; height: 2px; background: var(--lp-base);"></span>
                <p class="lp-section__tagline" style="margin: 0; letter-spacing: 2px;">CONTACT DETAILS</p>
                <span style="display: block; width: 40px; height: 2px; background: var(--lp-base);"></span>
            </div>
            <h2 style="font-size: 2.5rem; font-weight: 700; color: #1a1a1a; margin-bottom: 25px; line-height: 1.2;">Reach Out & Connect With Us</h2>
            <p class="text-muted mx-auto" style="max-width:600px; font-size: 16px; line-height: 1.8;">Our vision is to provide innovative, durable outdoor solutions that enhance the beauty and security of your property.</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4 col-lg-4">
                <div style="background: #fff; border-radius: 16px; padding: 40px 20px; text-align: center; box-shadow: 0 10px 40px rgba(0,0,0,0.05); height: 100%; border: 1px solid rgba(0,0,0,0.02); display: flex; flex-direction: column; align-items: center; position: relative;">
                    <div style="width: 70px; height: 70px; border-radius: 50%; background: rgba(199,133,46,0.1); color: var(--lp-base); display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 25px;">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <h4 style="font-size: 18px; font-weight: 700; color: #1a1a1a; margin-bottom: 10px;">Phone</h4>
                    <p style="font-size: 15px; color: var(--lp-muted); line-height: 1.6; margin: 0;"><a href="tel:+61420204727" style="color: inherit; text-decoration: none;">+61 420 204 727</a></p>
                </div>
            </div>
            <div class="col-md-4 col-lg-4">
                <div style="background: #fff; border-radius: 16px; padding: 40px 20px; text-align: center; box-shadow: 0 10px 40px rgba(0,0,0,0.05); height: 100%; border: 1px solid rgba(0,0,0,0.02); display: flex; flex-direction: column; align-items: center; position: relative;">
                    <div style="width: 70px; height: 70px; border-radius: 50%; background: rgba(199,133,46,0.1); color: var(--lp-base); display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 25px;">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h4 style="font-size: 18px; font-weight: 700; color: #1a1a1a; margin-bottom: 10px;">Service Area</h4>
                    <p style="font-size: 15px; color: var(--lp-muted); line-height: 1.6; margin: 0;">Statewide Victoria, Australia</p>
                </div>
            </div>
            <div class="col-md-4 col-lg-4">
                <div style="background: #fff; border-radius: 16px; padding: 40px 20px; text-align: center; box-shadow: 0 10px 40px rgba(0,0,0,0.05); height: 100%; border: 1px solid rgba(0,0,0,0.02); display: flex; flex-direction: column; align-items: center; position: relative;">
                    <div style="width: 70px; height: 70px; border-radius: 50%; background: rgba(199,133,46,0.1); color: var(--lp-base); display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 25px;">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h4 style="font-size: 18px; font-weight: 700; color: #1a1a1a; margin-bottom: 10px;">Response Time</h4>
                    <p style="font-size: 15px; color: var(--lp-muted); line-height: 1.6; margin: 0;">We reply to all quote requests promptly</p>
                </div>
            </div>
        </div>
    </div>
</section>


<footer class="lp-footer" style="background: var(--lp-base); color: #fff; padding: 60px 0 30px; text-align: left;">
    <div class="container">
        <div class="row gutter-y-40">
            <!-- Left: Logo & Text -->
            <div class="col-lg-4 pe-lg-5">
                <a href="index.php" class="d-inline-block mb-4">
                    <img src="logo.png" alt="CONTOUR Exteriors" width="180">
                </a>
                <p style="color: rgba(255,255,255,0.9); line-height: 1.8; font-size: 15px;">
                    CONTOUR Exteriors specializes in premium outdoor solutions. We provide durable fencing, luxury decking, and expert landscaping designed for the Australian lifestyle.
                </p>
            </div>
            
            <!-- Center: Get In Touch -->
            <div class="col-lg-4">
                <h4 style="color: #fff; font-size: 20px; font-weight: 700; margin-bottom: 25px; display: flex; align-items: center; gap: 10px;">
                    <span style="display:inline-block; width:12px; height:12px; background:var(--lp-dark);"></span> Get In Touch
                </h4>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="display: flex; align-items: flex-start; gap: 15px; margin-bottom: 20px;">
                        <i class="fas fa-map-marker-alt" style="margin-top: 4px; font-size: 18px;"></i>
                        <span style="color: rgba(255,255,255,0.9); font-size: 15px;">Statewide Victoria,<br>Australia</span>
                    </li>
                    <!-- <li style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
                        <i class="fas fa-paper-plane" style="font-size: 16px;"></i>
                        <a href="mailto:info@contourexteriors.com.au" style="color: rgba(255,255,255,0.9); text-decoration: none; font-size: 15px;">info@contourexteriors.com.au</a>
                    </li> -->
                    <li style="display: flex; align-items: center; gap: 15px;">
                        <i class="fas fa-phone-alt" style="font-size: 16px;"></i>
                        <a href="tel:+61420204727" style="color: rgba(255,255,255,0.9); text-decoration: none; font-size: 15px;">+61 420 204 727</a>
                    </li>
                </ul>
            </div>

            <!-- Right: Map -->
            <div class="col-lg-4">
                <h4 style="color: #fff; font-size: 20px; font-weight: 700; margin-bottom: 25px; display: flex; align-items: center; gap: 10px;">
                    <span style="display:inline-block; width:12px; height:12px; background:var(--lp-dark);"></span> Our Location
                </h4>
                <div style="border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.83543450937!2d144.9537353153162!3d-37.81720997975171!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad65d4c2b349649%3A0xb6899234e561db11!2sEnvato!5e0!3m2!1sen!2sau!4v1614234032470!5m2!1sen!2sau" width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>

        <!-- <div style="border-top: 1px solid rgba(255,255,255,0.2); margin-top: 50px; padding-top: 25px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <p style="margin: 0; color: rgba(255,255,255,0.8); font-size: 14px;">Developed By Space Agile Technologies</p>
            <p style="margin: 0; color: rgba(255,255,255,0.8); font-size: 14px;">&copy; Copyright <?php echo date('Y'); ?> CONTOUR Exteriors. All Rights Reserved. | <a href="index.php" style="color: #fff; font-weight: 600;">Visit Full Website</a></p>
        </div> -->
    </div>
</footer>

<script src="js/bootstrap.bundle.min.js" defer></script>
<script src="js/landing.js" defer></script>
<script>
function loadGTM(){(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','GTM-P56FW24Z');}
if('requestIdleCallback'in window){requestIdleCallback(loadGTM,{timeout:2500});}else{window.addEventListener('load',loadGTM);}
</script>
</body>
</html>
