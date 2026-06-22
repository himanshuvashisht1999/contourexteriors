<?php 
include 'header.php'; 

// 1. Load the expanded JSON data
$jsonPath = 'services.json';
if (!file_exists($jsonPath)) {
    die("Error: services.json not found.");
}
$data = json_decode(file_get_contents($jsonPath), true);

$cat = $_GET['cat'] ?? null;
$sub = $_GET['sub'] ?? null;
$displayItems = [];
$pageTitle = "Our Services";

/**
 * Helper to get the first available image from the new nested structure
 */
function getPlaceholderImage($item) {
    if (isset($item['images'][0])) return $item['images'][0] . "";
    if (isset($item['image'])) return $item['image'] . "";
    
    // If it's a subfolder, look deeper
    foreach ($item as $sub) {
        if (is_array($sub)) {
            if (isset($sub['images'][0])) return $sub['images'][0] . "";
            if (isset($sub['image'])) return $sub['image'] . "";
        }
    }
    return "images/placeholder.jpg"; // Fallback
}

// 2. Logic to filter your nested JSON
if ($cat && isset($data[$cat])) {
    $pageTitle = ucwords(str_replace('-', ' ', $cat));
    
    if ($sub && isset($data[$cat][$sub])) {
        // We are inside a subcategory (e.g. Palings) -> Show actual Service Items
        $pageTitle = ucwords(str_replace('-', ' ', $sub));
        foreach ($data[$cat][$sub] as $key => $item) {
            if ($key === 'type') continue;
            $displayItems[] = [
                'title' => $item['title'] ?? ucwords(str_replace('-', ' ', $key)),
                'image' => getPlaceholderImage($item),
                'link'  => "service/$key"
            ];
        }
    } else {
        // We are at Category Level (e.g. Fencing) -> Show Subcategory Folders
        foreach ($data[$cat] as $key => $item) {
            if ($key === 'type') continue;
            
            if (isset($item['title'])) {
                // It's a direct service (like Alfresco)
                $displayItems[] = [
                    'title' => $item['title'],
                    'image' => getPlaceholderImage($item),
                    'link'  => "service/$key"
                ];
            } else {
                // It's a sub-group (like Palings-fence)
                $displayItems[] = [
                    'title' => ucwords(str_replace('-', ' ', $key)),
                    'image' => getPlaceholderImage($item),
                    'link'  => "services?cat=$cat&sub=$key"
                ];
            }
        }
    }
} else {
    // If no specific category is requested, display ALL services across all categories
    $pageTitle = "Our Services";
    foreach ($data as $catKey => $catValue) {
        foreach ($catValue as $key => $value) {
            if ($key === 'type') continue;
            if (is_array($value)) {
                if (isset($value['type']) && $value['type'] === 'subcategory') {
                    foreach ($value as $subKey => $subValue) {
                        if ($subKey === 'type') continue;
                        if (is_array($subValue) && isset($subValue['title'])) {
                            $displayItems[] = [
                                'title' => $subValue['title'],
                                'image' => getPlaceholderImage($subValue),
                                'link'  => "service/$subKey"
                            ];
                        }
                    }
                } else if (isset($value['title'])) {
                    $displayItems[] = [
                        'title' => $value['title'],
                        'image' => getPlaceholderImage($value),
                        'link'  => "service/$key"
                    ];
                }
            }
        }
    }
}
?>

<section class="page-header">
    <div class="page-header__bg" style="background-image: url('images/page-header-bg-1-1.png');"></div>
    <div class="container">
        <h2 class="page-header__title"><?php echo $pageTitle; ?></h2>
        <ul class="floens-breadcrumb list-unstyled">
            <li><i class="icon-home"></i> <a href="index.php">Home</a></li>
            <li><a href="services">Services</a></li>
            <?php if($sub): ?><li><span><?php echo $pageTitle; ?></span></li><?php endif; ?>
        </ul>
    </div>
</section>

<section class="services-two section-space-two">
    <div class="container-fluid">
        <div class="row gutter-y-30">

            <?php if (!empty($displayItems)): ?>
                <?php foreach ($displayItems as $item): ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="service-card-two">
                            <div class="service-card-two__bg" style="background-image: url('images/service-bg-2-1.png');"></div>
                            <div class="service-card-two__image">
                                <img src="<?php echo $item['image']; ?>" loading="lazy" alt="<?php echo $item['title']; ?>">
                            </div>
                            <div class="service-card-two__content">
                                <h3 class="service-card-two__title">
                                    <a href="<?php echo $item['link']; ?>"><?php echo $item['title']; ?></a>
                                </h3>
                                <div class="service-card-two__bottom">
                                    <a href="<?php echo $item['link']; ?>" class="service-card-two__link floens-btn">
                                        <span>view details</span>
                                        <i class="icon-right-arrow"></i>
                                    </a>
                                    <span class="service-card-two__icon icon-tile"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="container text-center">
                    <h3>No services found for: <?php echo htmlspecialchars($pageTitle); ?></h3>
                    <p>Try heading back to our <a href="services?cat=fencing">main services page</a>.</p>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>

<?php include 'footer.php'; ?>