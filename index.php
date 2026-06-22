<?php include 'header.php'; ?>

<!-- main slider start -->
<section id="mainHeroSlider" class="carousel slide carousel-fade" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#mainHeroSlider" data-bs-slide-to="0" class="active" aria-current="true"
            aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#mainHeroSlider" data-bs-slide-to="1" aria-label="Slide 2"></button>
    </div>

    <div class="carousel-inner">
        <div class="carousel-item active" style="height: 100vh; min-height: 500px;">
            <div class="slider-bg"
                style="background-image: url('admin/<?php echo htmlspecialchars($hero['slider1_image'] ?? 'fallback.jpg'); ?>'); background-size: cover; background-position: center; position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: -1;">
            </div>
            <div class="carousel-caption d-flex h-100 align-items-center justify-content-center">
                <div class="container text-center text-white">
                    <p class="fs-5 text-uppercase text-white"><?php echo htmlspecialchars($hero['slider1_title'] ?? 'Default Headline'); ?></p>
                    <h2 class="display-2 fw-bold mb-4 text-white">
                        <?php echo htmlspecialchars($hero['slider1_subtitle'] ?? ''); ?>
                    </h2>
                    <a href="<?php echo htmlspecialchars($hero['slider1_btn_link']); ?>" class="btn  btn-lg px-5 py-3 rounded-0 floens-btn">
                        Get Free Quote 
                    </a>
                </div>
            </div>
        </div>

        <div class="carousel-item" style="height: 100vh; min-height: 500px;">
            <div class="slider-bg"
                style="background-image: url('admin/<?php echo htmlspecialchars($hero['slider2_image'] ?? 'fallback.jpg'); ?>'); background-size: cover; background-position: center; position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: -1;">
            </div>
            <div class="carousel-caption d-flex h-100 align-items-center justify-content-center">
                <div class="container text-center text-white">
                    <p class="fs-5 text-uppercase text-white"><?php echo htmlspecialchars($hero['slider2_title'] ?? 'Default Headline'); ?></p>
                    <h2 class="display-2 fw-bold mb-4 text-white">
                         <?php echo htmlspecialchars($hero['slider2_subtitle'] ?? ''); ?>
                    </h2>
                    <a href="<?php echo htmlspecialchars($hero['slider2_btn_link']); ?>" class="btn  btn-lg px-5 py-3 rounded-0 floens-btn">
                        Get Free Quote 
                    </a>
                </div>
            </div>
        </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#mainHeroSlider" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#mainHeroSlider" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</section>

<style>
    #mainHeroSlider .carousel-item::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.4);
        /* Dark overlay so text is readable */
    }

    .carousel-caption {
        bottom: 0;
        left: 0;
        right: 0;
        padding-top: 0;
        padding-bottom: 0;
    }

    .main-slider-full-width {
        width: 100%;
        overflow: hidden;
    }

    .slider-item {
        position: relative;
        height: 80vh;
        /* Adjust height as needed (80% of screen height) */
        min-height: 500px;
        display: flex !important;
        align-items: center;
        justify-content: center;
    }

    .slider-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-size: cover;
        background-position: center;
        z-index: -1;
    }

    .slider-content {
        color: #fff;
        text-align: center;
    }

    .slider-content h2 {
        font-size: 60px;
        margin-bottom: 20px;
        line-height: 1.2;
    }

    /* Simple Arrow Styling */
    .slick-prev,
    .slick-next {
        position: absolute;
        top: 50%;
        z-index: 10;
        background: rgba(0, 0, 0, 0.5);
        color: #fff;
        border: none;
        padding: 10px 20px;
        cursor: pointer;
    }

    .slick-next {
        right: 0;
    }
</style>
<!-- main slider end -->


<!-- services section Slider -->
<?php
// 1. Load and decode the JSON
$jsonData = file_get_contents('services.json');
$data = json_decode($jsonData, true);

$featuredServices = [];
$limit = 4;
$counter = 0;

// 2. Extract the first 4 service items from the nested JSON
foreach ($data as $catKey => $catValue) {
    foreach ($catValue as $subKey => $subValue) {
        if ($counter >= $limit) break 2; // Stop if we have 4 items

        // Check if this is a direct service (has a title)
        if (isset($subValue['title'])) {
            $featuredServices[] = [
                'id' => $subKey,
                'details' => $subValue,
                'icon' => 'icon-tile' // Default icon
            ];
            $counter++;
        } 
        // Check if it's a subcategory level (like palings-fence)
        elseif (is_array($subValue)) {
            foreach ($subValue as $itemKey => $itemValue) {
                if ($counter >= $limit) break 3;
                if ($itemKey === 'type') continue;

                $featuredServices[] = [
                    'id' => $itemKey,
                    'details' => $itemValue,
                    'icon' => 'icon-parquet' // You can alternate icons here
                ];
                $counter++;
            }
        }
    }
}

// Array of icons to rotate through for design variety
$icons = ['icon-tile', 'icon-parquet', 'icon-tiles', 'icon-carpet'];
?>

<section class="services-two section-space-two">
    <div class="container-fluid">
        <div class="services-two__top">
            <div class="row gutter-y-50 align-items-center">
                <div class="col-lg-8 col-md-10">
                    <div class="sec-title">
                        <h6 class="sec-title__tagline">services</h6>
                        <h3 class="sec-title__title">We Provide Best Fencing & Landscaping Services</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="row gutter-y-30">
            <?php foreach ($featuredServices as $index => $service): 
                $sId = $service['id'];
                $sData = $service['details'];
                // Select icon based on index
                $currentIcon = $icons[$index % count($icons)];
                // Select first image from array or fallback to single string
                $imgUrl = isset($sData['images'][0]) ? $sData['images'][0] : $sData['image'];
                // Optimization: Resize Unsplash images for thumbnails
                $thumbUrl = $imgUrl . "";
            ?>
            <div class="col-md-6 col-lg-3">
                <div class="service-card-two">
                    <div class="service-card-two__bg" style="background-image: url('images/service-bg-2-1.png');"></div>
                    <div class="service-card-two__image">
                        <img src="<?php echo $thumbUrl; ?>" alt="<?php echo $sData['title']; ?>" loading="lazy">
                    </div>
                    <div class="service-card-two__content">
                        <h3 class="service-card-two__title">
                            <a href="service-details.php?id=<?php echo $sId; ?>"><?php echo $sData['title']; ?></a>
                        </h3>
                        <div class="service-card-two__bottom">
                            <a href="service-details.php?id=<?php echo $sId; ?>"
                                class="service-card-two__link floens-btn">
                                <span>service details</span>
                                <i class="icon-right-arrow"></i>
                            </a>
                            <span class="service-card-two__icon <?php echo $currentIcon; ?>"></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="w-100 d-flex justify-content-center align-items-center">
            <a href="services.php?cat=fencing" class="floens-btn main-header__btn mt-5">
                <span>View All Services</span>
                <i class="icon-right-arrow"></i>
            </a>
        </div>
    </div>
</section>




<section class="about-two section-space">
    <div class="about-two__bg" style="background-image: url(images/about-bg-2-1.png);"></div>
    <div class="container">
        <div class="row gutter-y-60">
            <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms" data-wow-delay="00ms">
                <div class="about-two__image">
                    <div class="about-two__image__inner">
                        <img src="admin/<?php echo htmlspecialchars($about['about_img1']); ?>" alt="Contour Exteriors Project" class="about-two__image__one">
                        <img src="admin/<?php echo htmlspecialchars($about['about_img3']); ?>" alt="Contour Exteriors Project"
                            class="about-two__image__one mt-3">
                        <div class="about-two__image__inner__inner">
                            <img src="admin/<?php echo htmlspecialchars($about['about_img2']); ?>" alt="Outdoor Living Space" class="about-two__image__two">
                        </div>
                        <div class="experience about-two__experience">
                            <div class="experience__inner">
                                <h3 class="experience__year"
                                    style="background-image: url('images/reliable-shape-1-1.png');"><?php echo (int)($about['years_experience'] ?? 0); ?></h3>
                                <p class="experience__text">years of <br> expertise</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-two__content">
                    <div class="sec-title sec-title--border">
                        <h6 class="sec-title__tagline">about us</h6>
                        <h3 class="sec-title__title">Complete Outdoor <br> Living & Fencing</h3>
                    </div>
                    <div class="about-two__content__text wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <h5 class="about-two__text-title">Transforming backyards into premium lifestyle spaces.</h5>
                        <p class="about-two__text"><?php echo htmlspecialchars($about['content_one'] ?? ''); ?></p>
                    </div>
                    <div class="about-two__list wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="about-two__list__left">
                            <div class="about-two__list__item">
                                <span class="icon-tick"></span>
                                <?php echo htmlspecialchars($about['point_one'] ?? 'Innovative Solutions'); ?>
                            </div>
                            <div class="about-two__list__item">
                                <span class="icon-tick"></span>
                                <?php echo htmlspecialchars($about['point_two'] ?? 'Innovative Solutions'); ?>
                            </div>
                        </div>
                        <div class="about-two__list__right">
                            <div class="about-two__list__item">
                                <span class="icon-tick"></span>
                                <?php echo htmlspecialchars($about['point_three'] ?? 'Innovative Solutions'); ?>
                            </div>
                            <div class="about-two__list__item">
                                <span class="icon-tick"></span>
                                <?php echo htmlspecialchars($about['point_four'] ?? 'Innovative Solutions'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="about-two__button wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <a href="about.php" class="floens-btn">
                            <span>more about us</span>
                            <i class="icon-right-arrow"></i>
                        </a></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- expertise start -->
<section class="expertise-one section-space">
    <div class="container">
        <div class="row gutter-y-50">
            <div class="col-lg-6">
                <div class="expertise-one__content">
                    <div class="sec-title sec-title--border">
                        <h6 class="sec-title__tagline">expertise</h6>
                        <h3 class="sec-title__title">Expert Outdoor <br> Builders for Your Home</h3>
                    </div>
                    <p class="expertise-one__text"><?php echo htmlspecialchars($wcu['section_content'] ?? 'Providing high-end technical design solutions tailored for secure modern enterprises.'); ?></p>
                    <div class="expertise-one__progress">
                        <div class="progress-box">
                            <h4 class="progress-box__title">Precision Fencing & Gates</h4>
                            <div class="progress-box__bar">
                                <div class="progress-box__bar__inner count-bar" data-percent="98%">
                                    <div class="progress-box__number count-text">98%</div>
                                </div>
                            </div>
                        </div>
                        <div class="progress-box">
                            <h4 class="progress-box__title">Custom Decking & Alfresco Designs</h4>
                            <div class="progress-box__bar">
                                <div class="progress-box__bar__inner count-bar" data-percent="92%">
                                    <div class="progress-box__number count-text">92%</div>
                                </div>
                            </div>
                        </div>
                        <div class="progress-box">
                            <h4 class="progress-box__title">Customer Satisfaction Rate</h4>
                            <div class="progress-box__bar">
                                <div class="progress-box__bar__inner count-bar" data-percent="96%">
                                    <div class="progress-box__number count-text">96%</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms" data-wow-delay="00ms">
                <div class="expertise-one__images-grid">
                    <div class="expertise-one__image expertise-one__image--one">
                        <img src="admin/<?php echo htmlspecialchars($wcu['choose_img1']); ?>" alt="Expert Fencing Installation">
                    </div>
                    <div class="expertise-one__image expertise-one__image--two">
                        <img src="admin/<?php echo htmlspecialchars($wcu['choose_img2']); ?>" alt="Quality Decking Work">
                    </div>
                    <div class="expertise-one__image expertise-one__image--three">
                        <img src="admin/<?php echo htmlspecialchars($wcu['choose_img3']); ?>" alt="Landscaping Excellence">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- /.expertise-one section-space -->
<!-- expertise end -->

<!-- video start -->
<section class="video-one">
    <div class="container">
        <div class="video-one__wrapper" style="background-image: url(images/new/image8.png);">

        </div><!-- /.video-one__wrapper -->
    </div><!-- /.container -->
</section><!-- /.video-one -->
<!-- video end -->

<!-- projects start -->
<section class="projects-two projects-two--home section-space-bottom">
    <div class="projects-two__bg floens-jarallax" data-jarallax="" data-speed="0.3"
        style="background-image: url(images/projects-bg-2.jpg);"></div>

    <div class="container">
        <div class="sec-title sec-title--center">
            <h6 class="sec-title__tagline">complete projects</h6>
            <h3 class="sec-title__title">Our Recent <br> Completed Projects</h3>
        </div>
    </div>

    <div class="container-fluid">
        <div class="projects-two__carousel floens-owl__carousel floens-owl__carousel--basic-nav owl-theme owl-carousel"
            data-owl-options='{
                "items": 1,
                "margin": 30,
                "smartSpeed": 700,
                "loop": true,
                "autoplay": true,
                "nav": true,
                "dots": false,
                "navText": ["<span class=\"icon-slide-left-arrow\"></span>","<span class=\"icon-slide-right-arrow\"></span>"],
                "responsive": {
                    "0": { "items": 1 },
                    "768": { "items": 2 },
                    "1200": { "items": 3 },
                    "1600": { "items": 4 }
                }
            }'>
            
            <?php while($row = $projects_loop->fetch()): ?>
                <div class="item">
                    <div class="project-card">
                        <!-- Project Image Wrapper -->
                        <a href="javascript:void(0);" class="project-card__image">
                            <img src="admin/<?php echo htmlspecialchars($row['project_image']); ?>" alt="<?php echo htmlspecialchars($row['project_title']); ?> Project">
                        </a>
                        
                        <!-- Project Content Overlay/Card Details -->
                        <div class="project-card__content">
                            <div class="project-card__links">
                                <div class="project-card__links__inner">
                                    <h3 class="project-card__title">
                                        <?php echo htmlspecialchars($row['project_title']); ?>
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
   
        </div>
    </div>
</section>
<!-- /.projects-two section-space-bottom -->
<!-- projects end -->

<!-- faq start -->
<section class="faq-one section-space">
    <div class="container">
        <div class="row gutter-y-60">
            <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                <div class="faq-one__image">
                    <div class="faq-one__image__inner">
                        <img src="images/new/image10.png" alt="Contour Exteriors Project" class="faq-one__image__one">
                    </div>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms" data-wow-delay="200ms">
                <div class="faq-one__content">
                    <div class="sec-title sec-title--border">
                        <h6 class="sec-title__tagline">Our FAQ</h6>
                        <h3 class="sec-title__title">Frequently Asked <br> Questions</h3>
                    </div>
                    <p class="faq-one__text">Find answers to common questions about our fencing, decking, and outdoor
                        transformation services. We believe in transparency and quality at every step.</p>

                    <div class="faq-accordion floens-accordion" data-grp-name="floens-accordion">

                        <!-- FAQ Item 01 (Set to active by default) -->
                        <div class="accordion active">
                            <div class="accordion-title">
                                <h4>
                                    <?php echo htmlspecialchars($faq_data['question1'] ?? 'How long does a standard fence installation take?'); ?>
                                    <span class="accordion-title__icon"></span>
                                </h4>
                            </div>
                            <div class="accordion-content">
                                <div class="inner">
                                    <p><?php echo htmlspecialchars($faq_data['answer1'] ?? ''); ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- FAQ Item 02 -->
                        <div class="accordion">
                            <div class="accordion-title">
                                <h4>
                                    <?php echo htmlspecialchars($faq_data['question2'] ?? 'Do I need council approval for my retaining wall or deck?'); ?>
                                    <span class="accordion-title__icon"></span>
                                </h4>
                            </div>
                            <div class="accordion-content">
                                <div class="inner">
                                    <p><?php echo htmlspecialchars($faq_data['answer2'] ?? ''); ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- FAQ Item 03 -->
                        <div class="accordion">
                            <div class="accordion-title">
                                <h4>
                                    <?php echo htmlspecialchars($faq_data['question3'] ?? 'What is the advantage of Composite vs. Merbau decking?'); ?>
                                    <span class="accordion-title__icon"></span>
                                </h4>
                            </div>
                            <div class="accordion-content">
                                <div class="inner">
                                    <p><?php echo htmlspecialchars($faq_data['answer3'] ?? ''); ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- FAQ Item 04 -->
                        <div class="accordion">
                            <div class="accordion-title">
                                <h4>
                                    <?php echo htmlspecialchars($faq_data['question4'] ?? 'Do you provide a warranty on your workmanship?'); ?>
                                    <span class="accordion-title__icon"></span>
                                </h4>
                            </div>
                            <div class="accordion-content">
                                <div class="inner">
                                    <p><?php echo htmlspecialchars($faq_data['answer4'] ?? ''); ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- FAQ Item 05 -->
                        <div class="accordion">
                            <div class="accordion-title">
                                <h4>
                                    <?php echo htmlspecialchars($faq_data['question5'] ?? 'What areas do you currently service?'); ?>
                                    <span class="accordion-title__icon"></span>
                                </h4>
                            </div>
                            <div class="accordion-content">
                                <div class="inner">
                                    <p><?php echo htmlspecialchars($faq_data['answer5'] ?? ''); ?></p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- /.faq-one section-space -->
<!-- faq end -->


<!-- testimonials start -->
<section class="section-space-two team-one--about" id="testimonials">
    <div class="container">
        <div class="sec-title sec-title--center mb-5">
            <h6 class="sec-title__tagline">testimonial</h6>
            <h3 class="sec-title__title">What People are Talking <br> About Our Services</h3>
        </div>

        <div id="testimonialSlider" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators" style="bottom: -50px;">
                <button type="button" data-bs-target="#testimonialSlider" data-bs-slide-to="0" class="active"
                    aria-current="true" style="background-color: #836541;"></button>
                <button type="button" data-bs-target="#testimonialSlider" data-bs-slide-to="1"
                    style="background-color: #836541;"></button>
            </div>

            <div class="carousel-inner">
                <?php 
$item_active = true; // Tracks the first item to apply the 'active' class
while ($row1 = $testimonials_loop->fetch()): 
    $row2 = $testimonials_loop->fetch(); // Pulls the second testimonial for the pair
?>
    <!-- Carousel Slider Item Box -->
    <div class="carousel-item <?= $item_active ? 'active' : ''; ?>">
        <?php $item_active = false; // Bypasses active state for all remaining slides ?>
        
        <div class="row">
            <!-- Left Card: Testimonial 1 -->
            <div class="col-lg-6 col-md-12">
                <div class="testimonials-card" style="display: block; margin-bottom: 30px;">
                    <div class="testimonials-card__bg" style="background-image: url(images/testimonials-card-bg.png);"></div>
                    <div class="testimonials-card__top">
                        <div class="floens-ratings">
                            <span class="icon-star"></span><span class="icon-star"></span><span class="icon-star"></span><span class="icon-star"></span><span class="icon-star"></span>
                        </div>
                    </div>
                    <div class="testimonials-card__content">
                        <div class="testimonials-card__content__inner">
                            <p class="testimonials-card__text">
                                "<?php echo htmlspecialchars($row1['client_message']); ?>"
                            </p>
                        </div>
                        <div class="testimonials-card__person">
                            <div class="testimonials-card__person__inner">
                                <div class="testimonials-card__person__info">
                                    <h3 class="testimonials-card__person__name">
                                        <?php echo htmlspecialchars($row1['client_name']); ?>
                                    </h3>
                                    <span class="testimonials-card__person__designation">
                                        <?php echo htmlspecialchars($row1['client_designation']); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Card: Testimonial 2 -->
            <?php if ($row2): // Executes only if a second record exists in the chunk ?>
                <div class="col-lg-6 col-md-12">
                    <div class="testimonials-card" style="display: block; margin-bottom: 30px;">
                        <div class="testimonials-card__bg" style="background-image: url(images/testimonials-card-bg.png);"></div>
                        <div class="testimonials-card__top">
                            <div class="floens-ratings">
                                <span class="icon-star"></span><span class="icon-star"></span><span class="icon-star"></span><span class="icon-star"></span><span class="icon-star"></span>
                            </div>
                        </div>
                        <div class="testimonials-card__content">
                            <div class="testimonials-card__content__inner">
                                <p class="testimonials-card__text">
                                    "<?php echo htmlspecialchars($row2['client_message']); ?>"
                                </p>
                            </div>
                            <div class="testimonials-card__person">
                                <div class="testimonials-card__person__inner">
                                    <div class="testimonials-card__person__info">
                                        <h3 class="testimonials-card__person__name">
                                            <?php echo htmlspecialchars($row2['client_name']); ?>
                                        </h3>
                                        <span class="testimonials-card__person__designation">
                                            <?php echo htmlspecialchars($row2['client_designation']); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
        </div>
    </div>
<?php endwhile; ?>
            </div>
        </div>
    </div>
</section>

<!-- evaluation schedule start -->
<section class="evaluation-schedule floens-jarallax d-none" data-jarallax="" data-speed="0.3"
    style="background-image: url('images/evaluation-schedule-bg-1.jpg');">
    <div class="container-fluid">
        <div class="evaluation-schedule__content">
            <h5 class="evaluation-schedule__tagline">Let us change your home look</h5>
            <!-- /.evaluation-schedule__tagline -->
            <h2 class="evaluation-schedule__title">A Complete Solution for
                Your Flooring Vision</h2><!-- /.evaluation-schedule__title -->
            <a href="about.html" class="evaluation-schedule__btn floens-btn">
                <span>Schedule a Free Evaluation</span>
                <i class="icon-right-arrow"></i>
            </a><!-- /.evaluation-schedule__btn floens-btn -->
        </div><!-- /.evaluation-schedule__content -->
    </div><!-- /.container -->
</section><!-- /.evaluation-schedule -->
<!-- evaluation schedule end -->

<!-- gallery instagram end -->
<section class="gallery-instagram gallery-instagram--two section-space-bottom d-none">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 wow fadeInUp" data-wow-duration="1500ms"
                data-wow-delay="00ms">
                <div class="gallery-instagram__image">
                    <img src="images/gallery-instagram-1-1.jpg" alt="gallery-instagram">
                    <a href="https://www.instagram.com/" class="gallery-instagram__image__link">
                        <span class="icon-instagram"></span>
                    </a><!-- /.gallery-instagram__image__link -->
                </div><!-- /.gallery-instagram__image -->
            </div><!-- /.col-xl-2 col-lg-3 col-md-4 col-sm-6 -->
            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 wow fadeInUp" data-wow-duration="1500ms"
                data-wow-delay="200ms">
                <div class="gallery-instagram__image">
                    <img src="images/gallery-instagram-1-2.jpg" alt="gallery-instagram">
                    <a href="https://www.instagram.com/" class="gallery-instagram__image__link">
                        <span class="icon-instagram"></span>
                    </a><!-- /.gallery-instagram__image__link -->
                </div><!-- /.gallery-instagram__image -->
            </div><!-- /.col-xl-2 col-lg-3 col-md-4 col-sm-6 -->
            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 wow fadeInUp" data-wow-duration="1500ms"
                data-wow-delay="400ms">
                <div class="gallery-instagram__image">
                    <img src="images/gallery-instagram-1-3.jpg" alt="gallery-instagram">
                    <a href="https://www.instagram.com/" class="gallery-instagram__image__link">
                        <span class="icon-instagram"></span>
                    </a><!-- /.gallery-instagram__image__link -->
                </div><!-- /.gallery-instagram__image -->
            </div><!-- /.col-xl-2 col-lg-3 col-md-4 col-sm-6 -->
            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 wow fadeInUp" data-wow-duration="1500ms"
                data-wow-delay="600ms">
                <div class="gallery-instagram__image">
                    <img src="images/gallery-instagram-1-4.jpg" alt="gallery-instagram">
                    <a href="https://www.instagram.com/" class="gallery-instagram__image__link">
                        <span class="icon-instagram"></span>
                    </a><!-- /.gallery-instagram__image__link -->
                </div><!-- /.gallery-instagram__image -->
            </div><!-- /.col-xl-2 col-lg-3 col-md-4 col-sm-6 -->
            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 wow fadeInUp" data-wow-duration="1500ms"
                data-wow-delay="800ms">
                <div class="gallery-instagram__image">
                    <img src="images/gallery-instagram-1-5.jpg" alt="gallery-instagram">
                    <a href="https://www.instagram.com/" class="gallery-instagram__image__link">
                        <span class="icon-instagram"></span>
                    </a><!-- /.gallery-instagram__image__link -->
                </div><!-- /.gallery-instagram__image -->
            </div><!-- /.col-xl-2 col-lg-3 col-md-4 col-sm-6 -->
            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 wow fadeInUp" data-wow-duration="1500ms"
                data-wow-delay="1000ms">
                <div class="gallery-instagram__image">
                    <img src="images/gallery-instagram-1-6.jpg" alt="gallery-instagram">
                    <a href="https://www.instagram.com/" class="gallery-instagram__image__link">
                        <span class="icon-instagram"></span>
                    </a><!-- /.gallery-instagram__image__link -->
                </div><!-- /.gallery-instagram__image -->
            </div><!-- /.col-xl-2 col-lg-3 col-md-4 col-sm-6 -->
        </div><!-- /.row -->
    </div><!-- /.container-fluid -->
</section><!-- /.gallery-instagram section-space-bottom -->
<!-- gallery instagram end -->

<!-- blog start -->
<section class="blog-one blog-one--home-two section-space-two d-none">
    <div class="container">
        <div class="blog-one__top">
            <div class="row gutter-y-50 align-items-center">
                <div class="col-lg-8">
                    <div class="sec-title @@extraClassName">

                        <h6 class="sec-title__tagline">news room</h6><!-- /.sec-title__tagline -->

                        <h3 class="sec-title__title">See Latest News <br> from the Blog Posts</h3>
                        <!-- /.sec-title__title -->
                    </div><!-- /.sec-title -->


                </div><!-- /.col-lg-8 -->
                <div class="col-lg-4">
                    <div class="blog-one__top__button">
                        <a href="blog-grid-right.html" class="floens-btn floens-btn--border">
                            <span>view all</span>
                            <i class="icon-right-arrow"></i>
                        </a><!-- /.floens-btn floens-btn--border -->
                    </div><!-- /.blog-one__top__button -->
                </div><!-- /.col-lg-4 -->
            </div><!-- /.row -->
        </div><!-- /.blog-one__top -->
        <div class="row gutter-y-30">
            <div class="col-md-6 col-lg-4">
                <div class="blog-card blog-card--two wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="000ms">
                    <ul class="list-unstyled blog-card__meta">
                        <li><a href="#"><i class="icon-user"></i> by Admin</a></li>
                        <li><a href="#"><i class="icon-comment"></i> 2 Comments</a></li>
                    </ul><!-- /.list-unstyled blog-card__meta -->
                    <div class="blog-card__content">
                        <h3 class="blog-card__title"><a href="blog-details-right.html">Talk About the Three
                                Major Types of Floor Tiles</a></h3><!-- /.blog-card__title -->
                    </div><!-- /.blog-card__content -->
                    <div class="blog-card__image">
                        <img src="images/blog-1-2.jpg" alt="Talk About the Three Major Types of Floor Tiles">
                        <a href="blog-details-right.html" class="blog-card__image__link"><span class="sr-only">Talk
                                About the Three Major Types of Floor Tiles</span>
                            <!-- /.sr-only --></a>
                    </div><!-- /.blog-card__image -->
                    <div class="blog-card__date">
                        <span class="blog-card__date__day">20</span>
                        <span class="blog-card__date__month">june</span>
                    </div><!-- /.blog-card__date -->
                </div><!-- /.blog-card -->
            </div><!-- /.col-md-6 col-lg-4 -->
            <div class="col-md-6 col-lg-4">
                <div class="blog-card blog-card--two wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <ul class="list-unstyled blog-card__meta">
                        <li><a href="#"><i class="icon-user"></i> by Admin</a></li>
                        <li><a href="#"><i class="icon-comment"></i> 2 Comments</a></li>
                    </ul><!-- /.list-unstyled blog-card__meta -->
                    <div class="blog-card__content">
                        <h3 class="blog-card__title"><a href="blog-details-right.html">Talk About the Three
                                Major Types of Floor Tiles</a></h3><!-- /.blog-card__title -->
                    </div><!-- /.blog-card__content -->
                    <div class="blog-card__image">
                        <img src="images/blog-1-3.jpg" alt="Talk About the Three Major Types of Floor Tiles">
                        <a href="blog-details-right.html" class="blog-card__image__link"><span class="sr-only">Talk
                                About the Three Major Types of Floor Tiles</span>
                            <!-- /.sr-only --></a>
                    </div><!-- /.blog-card__image -->
                    <div class="blog-card__date">
                        <span class="blog-card__date__day">22</span>
                        <span class="blog-card__date__month">june</span>
                    </div><!-- /.blog-card__date -->
                </div><!-- /.blog-card -->
            </div><!-- /.col-md-6 col-lg-4 -->
            <div class="col-md-6 col-lg-4">
                <div class="blog-card blog-card--two wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="400ms">
                    <ul class="list-unstyled blog-card__meta">
                        <li><a href="#"><i class="icon-user"></i> by Admin</a></li>
                        <li><a href="#"><i class="icon-comment"></i> 2 Comments</a></li>
                    </ul><!-- /.list-unstyled blog-card__meta -->
                    <div class="blog-card__content">
                        <h3 class="blog-card__title"><a href="blog-details-right.html">Talk About the Three
                                Major Types of Floor Tiles</a></h3><!-- /.blog-card__title -->
                    </div><!-- /.blog-card__content -->
                    <div class="blog-card__image">
                        <img src="images/blog-1-10.jpg" alt="Talk About the Three Major Types of Floor Tiles">
                        <a href="blog-details-right.html" class="blog-card__image__link"><span class="sr-only">Talk
                                About the Three Major Types of Floor Tiles</span>
                            <!-- /.sr-only --></a>
                    </div><!-- /.blog-card__image -->
                    <div class="blog-card__date">
                        <span class="blog-card__date__day">8</span>
                        <span class="blog-card__date__month">june</span>
                    </div><!-- /.blog-card__date -->
                </div><!-- /.blog-card -->
            </div><!-- /.col-md-6 col-lg-4 -->
        </div><!-- /.row -->
    </div><!-- /.container -->
</section><!-- /.blog-one section-space-two -->
<!-- blog end -->


<?php include 'footer.php'; ?>