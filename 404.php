<?php 
http_response_code(404); 

// Use __DIR__ to ensure it finds the file in the root
include __DIR__ . '/header.php'; 
?>
<section class="page-header">
    <div class="page-header__bg" style="background-image: url('images/page-header-bg-1-1.png');"></div><!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title">404 Error</h2>
        <ul class="floens-breadcrumb list-unstyled">
            <li><i class="icon-home"></i> <a href="index.php">Home</a></li>
            <li><span>404 Error</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section>

<section class="error-404 section-space">
            <div class="container">
                <div class="error-404__content">
                    <div class="error-404__top">
                        <!--<div class="error-404__shapes">-->
                        <!--    <img src="assets/images/shapes/error-404-cloud-shape-1-1.png" alt="cloud" class="error-404__cloud-one">-->
                        <!--    <img src="assets/images/shapes/error-404-cloud-shape-1-2.png" alt="cloud" class="error-404__cloud-two">-->
                        <!--    <img src="assets/images/shapes/error-404-cloud-shape-1-3.png" alt="cloud" class="error-404__cloud-three">-->
                        <!--    <img src="assets/images/shapes/error-404-rain-shape-1-1.png" alt="rain" class="error-404__rain-one">-->
                        <!--    <img src="assets/images/shapes/error-404-rain-shape-1-2.png" alt="rain" class="error-404__rain-two">-->
                        <!--    <img src="assets/images/shapes/error-404-rain-shape-1-3.png" alt="rain" class="error-404__rain-three">-->
                        <!--    <img src="assets/images/shapes/error-404-rain-shape-1-4.png" alt="rain" class="error-404__rain-four">-->
                        <!--    <img src="assets/images/shapes/error-404-search-shape-1-1.png" alt="search" class="error-404__search">-->
                        <!--</div>-->
                        <!-- /.error-404__shapes -->
                        <h2 class="error-404__title pt-0">
                            <span class="error-404__title__one">4</span>
                            <span class="error-404__title__two">0</span>
                            <span class="error-404__title__three">4</span>
                        </h2><!-- /.error-404__title -->
                    </div><!-- /.error-404__top -->
                    <div class="error-404__bottom">
                        <h3 class="error-404__sub-title">Page Not Found</h3><!-- /.error-404__sub-title -->
                        <p class="error-404__text">Try using the button below to go to main page of the site</p><!-- /.error-404__text -->
                        <a href="index.php" class="floens-btn error-404__btn">
                            <span>back to home</span>
                            <i class="icon-right-arrow"></i>
                        </a>
                        <!--<img src="assets/images/shapes/error-404-border-shape-1-1.png" alt="rror-404-border-shape" class="error-404__bottom__shape">-->
                    </div><!-- /.error-404__bottom -->
                </div><!-- /.error-404__content -->
            </div><!-- /.container -->
        </section>



<?php include __DIR__ . '/footer.php'; ?>