<?php 
// Include header which connects database and renders main nav
include 'header.php'; 

// Fetch all published blogs
$stmt = $pdo->prepare("SELECT * FROM blogs WHERE status = 'published' ORDER BY id DESC");
$stmt->execute();
$blogs = $stmt->fetchAll();
?>

<!-- Page Header Start -->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url('images/page-header-bg-1-1.png');"></div>
    <div class="container">
        <h1 class="page-header__title">Our Blog & News</h1>
        <ul class="floens-breadcrumb list-unstyled">
            <li><i class="icon-home"></i> <a href="index.php">Home</a></li>
            <li><span>Blog</span></li>
        </ul>
    </div>
</section>
<!-- Page Header End -->

<!-- Blog Listing Section Start -->
<section class="blog-one section-space-two">
    <div class="container">
        <?php if (count($blogs) === 0): ?>
            <div class="text-center py-5">
                <span class="icon-info fs-1 text-muted"></span>
                <h3 class="mt-3 text-slate-700">No blog posts found</h3>
                <p class="text-muted">We will be publishing premium tips, designs, and case studies soon. Stay tuned!</p>
                <a href="index.php" class="floens-btn mt-4">
                    <span>Back to Home</span>
                    <i class="icon-right-arrow"></i>
                </a>
            </div>
        <?php else: ?>
            <div class="row gutter-y-30">
                <?php foreach ($blogs as $index => $blog): 
                    $day = date('d', strtotime($blog['created_at']));
                    $month = date('F', strtotime($blog['created_at']));
                    $link = 'blog-details.php?slug=' . urlencode($blog['slug']);
                    
                    // Delay logic for wow animation
                    $delay = ($index % 3) * 200;
                    
                    // Cover image path resolving
                    $img_src = !empty($blog['cover_image']) && file_exists('admin/' . $blog['cover_image']) 
                        ? 'admin/' . $blog['cover_image'] 
                        : 'images/loader.png'; // placeholder fallback
                ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="blog-card blog-card--two wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="<?= $delay; ?>ms">
                            <ul class="list-unstyled blog-card__meta">
                                <li><a><i class="icon-user"></i> By <?= htmlspecialchars($blog['author'] ?? 'Admin'); ?></a></li>
                            </ul>
                            
                            <div class="blog-card__content">
                                <h3 class="blog-card__title">
                                    <a href="<?= $link; ?>"><?= htmlspecialchars($blog['title']); ?></a>
                                </h3>
                                <p class="text-slate-500 text-sm mt-2 line-clamp-3">
                                    <?= htmlspecialchars($blog['summary'] ?? ''); ?>
                                </p>
                            </div>
                            
                            <div class="blog-card__image">
                                <img src="<?= $img_src; ?>" alt="<?= htmlspecialchars($blog['title']); ?>" style="object-fit: cover; height: 260px; width: 100%;">
                                <a href="<?= $link; ?>" class="blog-card__image__link">
                                    <span class="sr-only"><?= htmlspecialchars($blog['title']); ?></span>
                                </a>
                            </div>
                            
                            <div class="blog-card__date">
                                <span class="blog-card__date__day"><?= $day; ?></span>
                                <span class="blog-card__date__month"><?= substr($month, 0, 3); ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<!-- Blog Listing Section End -->

<?php include 'footer.php'; ?>
