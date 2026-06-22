<?php
$years_exp = 10;
if (file_exists(__DIR__ . '/admin/config.php')) {
    include __DIR__ . '/admin/config.php';
    $about_stmt = $pdo->prepare("SELECT * FROM about_settings WHERE id = 1");
    $about_stmt->execute();
    $about = $about_stmt->fetch() ?: [];
    $years_exp = (int)($about['years_experience'] ?? 10);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You | CONTOUR Exteriors</title>
    <meta name="description" content="Thank you for contacting CONTOUR Exteriors.">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="logo.png">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/landing.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="css/all.min.css">
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-57JZTT4H');</script>
    <!-- End Google Tag Manager -->
    <style>
        :root { --lp-base: #C7852E; --lp-dark: #1a1a1a; --lp-muted: #6b6b6b; --lp-light: #f9f7f4; }
        html, body { overflow-x: hidden; max-width: 100%; height: 100%; }
        body { font-family: 'DM Sans', system-ui, -apple-system, sans-serif; color: var(--lp-dark); padding-top: 72px; display: flex; flex-direction: column; }
        .lp-header { position: fixed; top: 0; left: 0; right: 0; z-index: 1000; background: rgba(255,255,255,.97); backdrop-filter: blur(12px); box-shadow: 0 2px 20px rgba(0,0,0,.06); padding: 10px 0; }
        .lp-header__inner { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .lp-header__logo img { height: 44px; max-width: 120px; }
        .lp-header__nav { display: none; gap: 6px; flex-wrap: wrap; }
        @media (min-width: 1200px) { .lp-header__nav { display: flex; } }
        .lp-header__nav a { font-size: 12px; font-weight: 600; color: var(--lp-muted); text-decoration: none; padding: 6px 10px; border-radius: 4px; }
        .lp-header__nav a:hover { color: var(--lp-base); background: rgba(199,133,46,.08); }
        .lp-phone { color: var(--lp-dark); text-decoration: none; font-weight: 600; font-size: 14px; white-space: nowrap; }
        .lp-phone i { color: var(--lp-base); }
        .lp-btn-quote { background: var(--lp-base); color: #fff !important; padding: 10px 20px; border-radius: 6px; font-weight: 700; font-size: 13px; text-decoration: none; text-transform: uppercase; letter-spacing: .5px; border: none; white-space: nowrap; }
        .lp-btn-quote:hover { color: #fff; box-shadow: 0 6px 20px rgba(199,133,46,.35); }
        
        .thank-you-section { flex-grow: 1; display: flex; align-items: center; justify-content: center; padding: 80px 20px; text-align: center; background: #fdfbf8; position: relative; overflow: hidden; }
        .thank-you-section::before { content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%; background: radial-gradient(circle, rgba(199,133,46,0.04) 0%, rgba(253,251,248,0) 50%); z-index: 1; }
        .thank-you-content { position: relative; z-index: 2; max-width: 650px; background: #fff; padding: 60px 50px; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,.04); border: 1px solid rgba(0,0,0,0.02); }
        .icon-wrapper { width: 90px; height: 90px; border-radius: 50%; background: rgba(40,167,69,0.1); display: flex; align-items: center; justify-content: center; margin: 0 auto 30px; position: relative; }
        .icon-wrapper::after { content: ''; position: absolute; top: -10px; left: -10px; right: -10px; bottom: -10px; border-radius: 50%; border: 1px dashed rgba(40,167,69,0.3); animation: spin 20s linear infinite; }
        @keyframes spin { 100% { transform: rotate(360deg); } }
        .thank-you-icon { font-size: 40px; color: #28a745; margin: 0; }
        .thank-you-tagline { font-size: 13px; font-weight: 700; color: var(--lp-base); text-transform: uppercase; letter-spacing: 3px; margin-bottom: 12px; display: block; }
        .thank-you-title { font-size: 2.8rem; font-weight: 700; margin-bottom: 20px; color: #1a1a1a; line-height: 1.2; }
        .thank-you-text { font-size: 16px; color: var(--lp-muted); margin-bottom: 40px; line-height: 1.8; }
        .btn-back-home { display: inline-flex; align-items: center; gap: 10px; background: var(--lp-base); color: #fff; padding: 16px 36px; border-radius: 8px; font-weight: 700; font-size: 15px; text-decoration: none; text-transform: uppercase; letter-spacing: 1px; transition: all 0.3s ease; box-shadow: 0 8px 25px rgba(199,133,46,0.25); border: 2px solid var(--lp-base); }
        .btn-back-home:hover { color: var(--lp-base) !important; transform: translateY(-3px); box-shadow: 0 12px 30px rgba(199,133,46,.15); background: transparent; }
        
        .lp-footer { background: var(--lp-dark); color: rgba(255,255,255,.7); padding: 24px 0; text-align: center; font-size: 14px; margin-top: auto; }
        .lp-footer a { color: var(--lp-base); }
        
        @media (max-width: 991px) {
            body { padding-top: 64px; }
            .lp-header__nav { display: none; }
            .lp-btn-quote { padding: 10px 14px; font-size: 12px; }
            .thank-you-title { font-size: 1.8rem; }
            .thank-you-content { padding: 40px 20px; }
        }
    </style>
</head>
<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-57JZTT4H"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

<header class="lp-header">
    <div class="container-fluid px-3 px-lg-4">
        <div class="lp-header__inner">
            <a href="landing.php" class="lp-header__logo"><img src="logo.png" alt="CONTOUR Exteriors"></a>
            <nav class="lp-header__nav">
                <a href="landing.php#details">Details</a>
                <a href="landing.php#awards">Awards</a>
                <a href="landing.php#about">About</a>
                <a href="landing.php#services">Services</a>
                <a href="landing.php#images">Portfolio</a>
            </nav>
            <div class="d-flex align-items-center gap-2 gap-md-3">
                <a href="tel:+61420204727" class="lp-phone d-none d-md-inline"><i class="fas fa-phone-alt me-1"></i> +61 420 204 727</a>
                <a href="landing.php" class="lp-btn-quote">Back to Landing</a>
            </div>
        </div>
    </div>
</header>

<section class="thank-you-section">
    <div class="container">
        <div class="thank-you-content mx-auto">
            <div class="icon-wrapper">
                <i class="fas fa-check thank-you-icon"></i>
            </div>
            <span class="thank-you-tagline">Success</span>
            <h1 class="thank-you-title">Thank You!</h1>
            <p class="thank-you-text">Your request has been successfully submitted. Our team of experts will review your details and get back to you with a free, no-obligation quote shortly.</p>
            <a href="landing.php" class="btn-back-home"><i class="fas fa-arrow-left"></i> Back to Homepage</a>
        </div>
    </div>
</section>

<footer class="lp-footer">
    <div class="container">
        <p>&copy; <?php echo date('Y'); ?> CONTOUR Exteriors. All Rights Reserved. | <a href="index.php">Visit Full Website</a></p>
    </div>
</footer>

<script src="js/bootstrap.bundle.min.js" defer></script>
</body>
</html>
