<?php 
include 'header.php'; 

// 1. Load Data
$jsonData = file_get_contents('services.json');
$data = json_decode($jsonData, true);

// 2. Find the service by ID
$id = $_GET['id'] ?? '';
$service = null;

// Search for the ID in the nested JSON structure
foreach ($data as $catKey => $catValue) {
    if (isset($catValue[$id]) && is_array($catValue[$id])) {
        $service = $catValue[$id];
        break;
    }
    foreach ($catValue as $subKey => $subValue) {
        if (is_array($subValue) && isset($subValue[$id])) {
            $service = $subValue[$id];
            break 2;
        }
    }
}

// Redirect if not found
if (!$service) {
    echo "<script>window.location='services.php';</script>";
    exit;
}

// Optimization: Get images from array, fallback to single image if array doesn't exist
$imageGallery = $service['images'] ?? [$service['image']];
$mainImage = $imageGallery[0] . ""; // High quality for hero
?>

<section class="page-header">
    <div class="page-header__bg" style="background-image: url('images/page-header-bg-1-1.png');"></div>
    <div class="container">
        <h2 class="page-header__title"><?php echo $service['title']; ?></h2>
        <ul class="floens-breadcrumb list-unstyled">
            <li><i class="icon-home"></i> <a href="index.php">Home</a></li>
            <li><a href="services.php">Services</a></li>
            <li><span><?php echo $service['title']; ?></span></li>
        </ul>
    </div>
</section>

<section class="service-details section-space">
    <div class="container">
        <div class="row gutter-y-50">
            <div class="col-md-12 col-lg-4">
                <div class="service-sidebar">
                    <div class="service-sidebar__single">
                        <h3 class="service-sidebar__title">All Services</h3>
                        <ul class="service-sidebar__nav list-unstyled">
                            <li><a href="services.php?cat=fencing">Fencing Solutions</a></li>
                            <li><a href="services.php?cat=decking">Premium Decking</a></li>
                            <li><a href="services.php?cat=landscaping">Expert Landscaping</a></li>
                            <li><a href="services.php?cat=fencing&sub=retaining-wall">Retaining Walls</a></li>
                            <li><a href="services.php?cat=swing-gates">Single Swing Gates</a></li>
                        </ul>
                    </div>
                    
                    <div class="service-sidebar__single">
                        <div class="service-sidebar__contact" style="background-image: url('images/resources/service-sidebar-contact-bg.jpg');">
                            <h3 class="service-sidebar__contact__title">Get a Free Quote for <br> <?php echo $service['title']; ?></h3>
                            <a href="contact.php" class="floens-btn floens-btn--white"><span>Contact Us Now</span></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12 col-lg-8">
                <div class="service-details__content">
                    
                    <div class="service-details__image mb-4">
                        <img src="<?php echo $mainImage; ?>" alt="<?php echo $service['title']; ?>" style="width: 100%; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    </div>
                    
                    <h3 class="service-details__title"><?php echo $service['title']; ?></h3>
                    
                    <p class="service-details__text-highlight mb-4" style="font-size: 18px; color: #333; border-left: 4px solid var(--floens-base); padding-left: 20px;">
                        <?php echo $service['intro'] ?? $service['description']; ?>
                    </p>

                    <?php if (isset($service['content_sections'])): ?>
                        <?php foreach ($service['content_sections'] as $section): ?>
                            <div class="mt-4">
                                <h4 style="color: margin-bottom: 10px;"><?php echo $section['heading']; ?></h4>
                                <p style="line-height: 1.8; color: #666;"><?php echo $section['text']; ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <?php if (isset($service['key_features'])): ?>
                    <div class="service-details__features mt-5 p-4" style="background: #fdf2ed; border-radius: 10px;">
                        <h4 class="mb-3">Why Choose Our <?php echo $service['title']; ?>?</h4>
                        <div class="row">
                            <?php 
                            $chunks = array_chunk($service['key_features'], ceil(count($service['key_features']) / 2));
                            foreach ($chunks as $chunk): 
                            ?>
                            <div class="col-md-6">
                                <ul class="service-details__list list-unstyled">
                                    <?php foreach ($chunk as $feature): ?>
                                        <li class="mb-2"><i class="icon-check" style="color : var(--floens-base)"></i> <?php echo $feature; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (count($imageGallery) > 1): ?>
                    <div class="row mt-5">
                        <?php for ($i = 1; $i < count($imageGallery); $i++): ?>
                            <div class="col-md-6 mb-4">
                                <img src="<?php echo $imageGallery[$i]; ?>" alt="" class="img-fluid" style="border-radius: 10px; height: 250px; width: 100%; object-fit: cover;">
                            </div>
                        <?php endfor; ?>
                    </div>
                    <?php endif; ?>

                    <div class="service-details__cta mt-5 p-4 text-center" style="border: 2px dashed #ddd; border-radius: 10px;">
                        <p style="font-size: 16px;">Contour Exteriors specializes in <strong><?php echo $service['title']; ?></strong> tailored to the Australian climate. Don't settle for less—get the durability and design your home deserves.</p>
                        <a href="contact.php" class="floens-btn mt-3"><span>Book a Free Site Inspection</span></a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
<style>
    ul.service-sidebar__nav.list-unstyled li a {
    border: 2px solid #213a21;
}
</style>
<?php include 'footer.php'; ?>