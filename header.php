<?php
// Include database path connection context
include('admin/config.php');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
/**
 * =========================================================================
 * LAYER A: AUTOMATIC SINGLE-ROW CONFIGURATION VARIABLES INITIALIZATION
 * =========================================================================
 */

// 1. Load Hero Staging Row
$hero_stmt = $pdo->prepare("SELECT * FROM hero_settings WHERE id = 1");
$hero_stmt->execute();
$hero = $hero_stmt->fetch() ?: [];

// 2. Load About Messaging Row
$about_stmt = $pdo->prepare("SELECT * FROM about_settings WHERE id = 1");
$about_stmt->execute();
$about = $about_stmt->fetch() ?: [];

// 3. Load Why Choose Us Row
$wcu_stmt = $pdo->prepare("SELECT * FROM why_choose_us_settings WHERE id = 1");
$wcu_stmt->execute();
$wcu = $wcu_stmt->fetch() ?: [];

// 4. Load FAQ Copy Block Layout Row
$faq_main_stmt = $pdo->prepare("SELECT * FROM faq_settings WHERE id = 1");
$faq_main_stmt->execute();
$faq_data = $faq_main_stmt->fetch() ?: [];


/**
 * =========================================================================
 * LAYER B: ACTIVE ITERATION DATA FETCH MATRIX STATEMENT LOOPS
 * =========================================================================
 */

// 5. Query Project Portfolio Streams
$projects_loop = $pdo->query("SELECT * FROM projects ORDER BY id DESC");

// 6. Query Customer Recommendations Streams
$testimonials_loop = $pdo->query("SELECT * FROM testimonials ORDER BY id DESC");

// 7. Query Image Storage Vault Streams
$gallery_loop = $pdo->query("SELECT * FROM gallery ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    // Dynamically calculate base URL for relative resources paths
    $base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']) . "/";
    $base_url = str_replace('\\', '/', $base_url);
    $base_url = preg_replace('~/+$~', '/', $base_url);
    ?>
    <base href="<?= $base_url; ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    // If the browser requested a URL with query parameters (containing a '?'), disallow indexing to prevent duplicate content
    if (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], '?') !== false) {
        echo '    <meta name="robots" content="noindex, follow">' . "\n";
    } else {
        echo '    <meta name="robots" content="index, follow">' . "\n";
    }
    ?>
    <title><?= isset($seo_title) ? htmlspecialchars($seo_title) : "CONTOUR Exteriors | Premium Fencing, Decking & Landscaping Statewide Victoria"; ?></title>
    
    <link rel="apple-touch-icon" sizes="180x180" href="logo.png">
    <link rel="icon" type="image/png" sizes="32x32" href="logo.png">
    <link rel="icon" type="image/png" sizes="16x16" href="logo.png">
    
    <meta name="description" content="<?= isset($seo_description) ? htmlspecialchars($seo_description) : "CONTOUR Exteriors provides high-quality outdoor solutions including Colorbond fencing, timber palings, luxury Merbau decking, and structural retaining walls in Statewide Victoria."; ?>">
    <meta name="keywords" content="<?= isset($seo_keywords) ? htmlspecialchars($seo_keywords) : "Colorbond Fencing, Timber Paling Fence, Merbau Decking, Retaining Walls, Landscaping Statewide Victoria, Contour Exteriors"; ?>">
    <meta name="author" content="CONTOUR Exteriors">

    <meta itemprop="name" content="<?= isset($seo_title) ? htmlspecialchars($seo_title) : "CONTOUR Exteriors | Premium Fencing & Decking"; ?>">
    <meta itemprop="description" content="<?= isset($seo_description) ? htmlspecialchars($seo_description) : "Expertly crafted fences, decks, and retaining walls designed to transform your outdoor space."; ?>">
    <meta itemprop="image" content="<?= isset($seo_image) ? htmlspecialchars($seo_image) : "https://www.contourexteriors.com.au/logo.png"; ?>">

    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= isset($seo_url) ? htmlspecialchars($seo_url) : "https://www.contourexteriors.com.au/"; ?>">
    <meta property="og:site_name" content="CONTOUR Exteriors">
    <meta property="og:title" content="<?= isset($seo_title) ? htmlspecialchars($seo_title) : "CONTOUR Exteriors | Premium Fencing & Decking"; ?>">
    <meta property="og:description" content="<?= isset($seo_description) ? htmlspecialchars($seo_description) : "Expertly crafted fences, decks, and retaining walls designed to transform your outdoor space."; ?>">
    
    <meta property="og:image" content="<?= isset($seo_image) ? htmlspecialchars($seo_image) : "https://www.contourexteriors.com.au/logo.png"; ?>">
    <meta property="og:image:secure_url" content="<?= isset($seo_image) ? htmlspecialchars($seo_image) : "https://www.contourexteriors.com.au/logo.png"; ?>">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= isset($seo_title) ? htmlspecialchars($seo_title) : "CONTOUR Exteriors | Premium Fencing & Decking"; ?>">
    <meta name="twitter:description" content="<?= isset($seo_description) ? htmlspecialchars($seo_description) : "Expertly crafted fences, decks, and retaining walls designed to transform your outdoor space."; ?>">
    <meta name="twitter:image" content="<?= isset($seo_image) ? htmlspecialchars($seo_image) : "https://www.contourexteriors.com.au/logo.png"; ?>">
    <?= isset($schema_json) ? $schema_json : ''; ?>
    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700;9..40,900;9..40,1000&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@500&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-select.min.css">
    <link rel="stylesheet" href="css/animate.min.css">
    <link rel="stylesheet" href="css/all.min.css">
    <link rel="stylesheet" href="css/jquery-ui.css">
    <link rel="stylesheet" href="css/jarallax.css">
    <link rel="stylesheet" href="css/jquery.magnific-popup.css">
    <link rel="stylesheet" href="css/nouislider.min.css">
    <link rel="stylesheet" href="css/nouislider.pips.css">
    <link rel="stylesheet" href="css/tiny-slider.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/swiper-bundle.min.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/slick.css">

    <!-- template styles -->
    <link rel="stylesheet" href="css/floens.css">
    
    <!-- Custom styling to prevent header navigation wrap and center the menu -->
    <style>
        @media (min-width: 1200px) {
            /* Reduce margin between the logo and navigation menu */
            .main-header--two .main-header__logo {
                margin-right: 0px !important;
            }
            /* Center the main navigation menu */
            .main-header__nav.main-menu {
                flex-grow: 1;
                display: flex !important;
                justify-content: center;
            }
            /* Reduce spacing between individual menu items */
            .main-menu .main-menu__list > li + li {
                margin-left: 20px !important;
            }
            /* Prevent text wrap on menu items */
            .main-menu .main-menu__list > li > a {
                font-size: 15px !important;
                white-space: nowrap !important;
            }
        }
    </style>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-57JZTT4H');</script>
    <!-- End Google Tag Manager -->
    
    
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-MZ78KX2NGN"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'G-MZ78KX2NGN');
    </script> 

</head>

<body class="custom-cursor">
    <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-P56FW24Z"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

    <div class="custom-cursor__cursor"></div>
    <div class="custom-cursor__cursor-two"></div>

    <!-- <div class="preloader">
        <div class="preloader__image" style="background-image: url(images/loader.png);"></div>
    </div> -->
    <!-- /.preloader -->
    <div class="page-wrapper">
        <div class="topbar-one">
            <div class="container-fluid">
                <div class="topbar-one__inner">
                    <ul class="list-unstyled topbar-one__info">
                        <li class="topbar-one__info__item">
                            <span class="icon-paper-plane"></span>
                            <a href="mailto:info@contourexteriors.com.au">info@contourexteriors.com.au</a>
                        </li>
                        <li class="topbar-one__info__item">
                            <span class="icon-phone-call"></span>
                            <a href="tel:+61420204727">+61420204727</a>
                        </li>
                        <li class="topbar-one__info__item">
                            <span class="icon-location"></span>
                            <address>Statewide Victoria, Australia</address>
                        </li>
                    </ul>
                    <div class="topbar-one__right">
                        <div class="topbar-one__social">
                            <a href="https://www.facebook.com/share/1GRmenuyzt/?mibextid=wwXIfr">
                                <i class="icon-facebook" aria-hidden="true"></i>
                                <span class="sr-only">Facebook</span>
                            </a>
                            <a href="https://twitter.com">
                                <i class="icon-twitter" aria-hidden="true"></i>
                                <span class="sr-only">Twitter</span>
                            </a>
                            <a href="https://www.instagram.com/contour.exteriors?igsh=ZWNtZW82czZvcXg%3D&utm_source=qr">
                                <i class="icon-instagram" aria-hidden="true"></i>
                                <span class="sr-only">Instagram</span>
                            </a>
                            <a href="https://youtube.com">
                                <i class="icon-youtube" aria-hidden="true"></i>
                                <span class="sr-only">Youtube</span>
                            </a>
                        </div><!-- /.topbar-one__social -->
                    </div><!-- /.topbar-one__right -->
                </div><!-- /.topbar-one__inner -->
            </div><!-- /.container-fluid -->
        </div><!-- /.topbar-one -->

        <header class="main-header main-header--two sticky-header sticky-header--normal">
            <div class="container-fluid">
                <div class="main-header__inner">
                    <div class="main-header__left">
                        <div class="main-header__logo">
                            <a href="index.php">
                                <img src="logo.png" alt="Floens HTML" width="125">
                            </a>
                        </div><!-- /.main-header__logo -->
                    </div><!-- /.main-header__left -->
                    
                    <nav class="main-header__nav main-menu">
                            <ul class="main-menu__list">
                                <li><a href="index.php">Home</a></li>
                                <li><a href="services">Services</a></li>

                                <li class="dropdown">
                                    <a href="services?cat=fencing">Fencing</a>
                                    <ul>
                                        <li class="dropdown">
                                            <a href="services?cat=fencing&sub=palings-fence">Palings fence</a>
                                            <ul>
                                                <li><a href="service/palings-capping">Capping</a></li>
                                                <li><a href="service/palings-no-capping">Without capping</a></li>
                                                <li><a href="service/palings-hybrid">Hybrid Fence</a></li>
                                            </ul>
                                        </li>
                                        <li class="dropdown">
                                            <a href="services?cat=fencing&sub=aluminum-fencing">Aluminum fencing</a>
                                            <ul>
                                                <li><a href="service/aluminum-pickets">Aluminium pickets</a></li>
                                                <li><a href="service/aluminum-battens">battens</a></li>
                                                <li><a href="service/blade-fence">blade fence</a></li>
                                            </ul>
                                        </li>
                                        <li class="dropdown">
                                            <a href="services?cat=fencing&sub=feature-fence">Feature fence</a>
                                            <ul>
                                                <li><a href="service/merbau-fence">Merbau fence</a></li>
                                                <li><a href="service/aluminum-slat-fence">Aluminium slat fence</a></li>
                                                <li><a href="service/picket-fence">picket fence.</a></li>
                                                <li><a href="service/timber-pickets">Timber Pickets</a></li>
                                                <li><a href="service/tubular-fence">Tubular fence</a></li>
                                            </ul>
                                        </li>
                                          <!-- NEW Colourbond Fence -->
                                        <li class="dropdown">
                                            <a href="services?cat=fencing&sub=colourbond-fence">Colourbond Fence</a>
                                            <ul>
                                                <li><a href="service/colourbond-fences">Colourbond Fence</a></li>
                                                <li><a href="service/colourbond-cypress-post">Colourbond + Cypress Post</a></li>
                                            </ul>
                                        </li>
                                        
                                        
                                        <li class="dropdown">
                                            <a href="services?cat=fencing&sub=retaining-wall">Retaining Wall</a>
                                            <ul>
                                                <li><a href="service/pine-sleeper">treated pine sleeper</a></li>
                                                <li><a href="service/concrete-sleeper">concrete sleepers 2 colour</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="service/modular-acoustic-walls">Noise Cancellation Fence</a></li>
                                    </ul>
                                </li>

                                <li class="dropdown">
                                    <a href="services?cat=decking">Decking</a>
                                    <ul>
                                        <li><a href="service/merbau-decking">merbau decking</a></li>
                                        <li><a href="service/composite-decking">composite decking</a></li>
                                    </ul>
                                </li>

                                <!-- <li><a href="service/alfresco">Alfresco</a></li> -->
                                <li><a href="service/pergola">Pergola</a></li>

                                <li class="dropdown">
                                    <a href="services?cat=landscaping">Landscaping</a>
                                    <ul>
                                        <li><a href="service/artificial-grass">Artificial grass</a></li>
                                        <li><a href="service/natural-grass">Natural grass</a></li>
                                        <li><a href="service/planters-boxes">Planters boxes</a></li>
                                        <li><a href="service/pavers">Pavers</a></li>
                                    </ul>
                                </li>
                                <li class="dropdown">
                                    <a href="services?cat=swing-gates">gates</a>
                                    <ul>
                                        <li><a href="service/treated-pine-gate">Treated pine gate</a></li>
                                        <li><a href="service/colourbond-gate">Colourbond gate</a></li>
                                        <li><a href="service/tubular-security-gate">Tubular Security gate</a></li>
                                        <li><a href="service/merbau-gate">Merbau gate</a></li>
                                        <!--<li><a href="service/hybrid-fence">Hybrid fence</a></li>-->
                                        <!--<li><a href="service/colourbond-cypress">Colourbond sheet and cypress post</a></li>-->
                                        <li><a href="service/timber-picket-gate">Timber fence picket gate</a></li>
                                    </ul>
                                </li>

                                 <li><a href="blog.php">Blog</a></li>
                                 <li><a href="gallery.php">Gallery</a></li>
                                 <li><a href="about.php">About Us</a></li>
                                 <li><a href="contact.php">Contact</a></li>
                            </ul>
                        </nav>
                    
                    <div class="main-header__right">
                        <div class="mobile-nav__btn mobile-nav__toggler">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div><!-- /.mobile-nav__toggler -->
                        
                        <a href="contact.php" class="floens-btn main-header__btn">
                            <span>get a quote</span>
                            <i class="icon-right-arrow"></i>
                        </a><!-- /.thm-btn main-header__btn -->

                    </div><!-- /.main-header__right -->
                </div><!-- /.main-header__inner -->
            </div><!-- /.container-fluid -->
        </header><!-- /.main-header -->