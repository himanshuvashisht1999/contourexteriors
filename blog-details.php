<?php
// Include database config first to handle query before header.php is loaded
include_once 'admin/config.php';

// Retrieve slug
$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

if (empty($slug)) {
    header("Location: blog.php");
    exit();
}

// Query current blog post
$stmt = $pdo->prepare("SELECT * FROM blogs WHERE slug = :slug AND status = 'published'");
$stmt->execute(['slug' => $slug]);
$blog = $stmt->fetch();

if (!$blog) {
    // If not found, fallback to 404 or redirect to listing
    header("Location: blog.php");
    exit();
}

// 1. Establish custom SEO head metadata variables for header.php compilation
$seo_title       = !empty($blog['meta_title']) ? $blog['meta_title'] : $blog['title'] . " | CONTOUR Exteriors Blog";
$seo_description = !empty($blog['meta_description']) ? $blog['meta_description'] : $blog['summary'];
$seo_keywords    = !empty($blog['meta_keywords']) ? $blog['meta_keywords'] : "Colorbond Fencing, Timber Paling Fence, Merbau Decking, Retaining Walls, Landscaping Statewide Victoria, Contour Exteriors";
$seo_image       = !empty($blog['cover_image']) ? "https://www.contourexteriors.com.au/admin/" . htmlspecialchars($blog['cover_image']) : "https://www.contourexteriors.com.au/logo.png";
$seo_url         = "https://www.contourexteriors.com.au/blog-details.php?slug=" . urlencode($blog['slug']);

// 2. Build JSON-LD structured schema for search engines
$date_published = date('c', strtotime($blog['created_at']));
$date_modified  = date('c', strtotime($blog['updated_at']));
$escaped_title  = json_encode($blog['title']);
$escaped_desc   = json_encode($seo_description);
$escaped_author = json_encode(!empty($blog['author']) ? $blog['author'] : 'Admin');

$schema_json = <<<HTML
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BlogPosting",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "{$seo_url}"
  },
  "headline": {$escaped_title},
  "description": {$escaped_desc},
  "image": "{$seo_image}",
  "author": {
    "@type": "Person",
    "name": {$escaped_author}
  },
  "publisher": {
    "@type": "Organization",
    "name": "CONTOUR Exteriors",
    "logo": {
      "@type": "ImageObject",
      "url": "https://www.contourexteriors.com.au/logo.png"
    }
  },
  "datePublished": "{$date_published}",
  "dateModified": "{$date_modified}"
}
</script>
HTML;

// Include header (which will process our custom $seo_title, $seo_description, $schema_json, etc.)
include 'header.php';

// Fetch recent posts sidebar list (excluding current one)
$recent_stmt = $pdo->prepare("SELECT * FROM blogs WHERE status = 'published' AND id != :id ORDER BY id DESC LIMIT 5");
$recent_stmt->execute(['id' => $blog['id']]);
$recent_posts = $recent_stmt->fetchAll();
?>

<!-- Page Header Start -->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url('images/page-header-bg-1-1.png');"></div>
    <div class="container">
        <h2 class="page-header__title"><?= htmlspecialchars($blog['title']); ?></h2>
        <ul class="floens-breadcrumb list-unstyled">
            <li><i class="icon-home"></i> <a href="index.php">Home</a></li>
            <li><a href="blog.php">Blog</a></li>
            <li><span>Read Article</span></li>
        </ul>
    </div>
</section>
<!-- Page Header End -->

<!-- Blog Details Section Start -->
<section class="blog-details section-space">
    <div class="container">
        <div class="row gutter-y-60">
            
            <!-- Left Side: Blog Content Details (Col-span 8) -->
            <div class="col-lg-8">
                <div class="blog-details__content">
                    
                    <!-- Cover image rendering -->
                    <?php if (!empty($blog['cover_image']) && file_exists('admin/' . $blog['cover_image'])): ?>
                        <div class="blog-details__image mb-4 rounded overflow-hidden border border-slate-200">
                            <img src="admin/<?= htmlspecialchars($blog['cover_image']); ?>" alt="<?= htmlspecialchars($blog['title']); ?>" class="w-full h-auto object-cover" style="max-height: 480px;">
                        </div>
                    <?php endif; ?>

                    <!-- Meta listing details -->
                    <ul class="list-unstyled blog-details__meta mb-3 flex gap-4 text-xs font-semibold text-slate-500 uppercase tracking-wide">
                        <li><i class="icon-user text-[#284128]"></i> By <?= htmlspecialchars($blog['author'] ?? 'Admin'); ?></li>
                        <li><i class="icon-clock text-[#284128]"></i> <?= date('F d, Y', strtotime($blog['created_at'])); ?></li>
                    </ul>

                    <!-- Article title -->
                    <h1 class="blog-details__title text-3xl font-bold text-slate-900 mb-4 leading-tight">
                        <?= htmlspecialchars($blog['title']); ?>
                    </h1>

                    <!-- Article Body Content -->
                    <div class="blog-details__text text-slate-700 leading-relaxed space-y-4" style="font-size: 16px;">
                        <?= $blog['content']; ?>
                    </div>

                    <!-- Return button -->
                    <div class="mt-5 border-t border-slate-200 pt-4">
                        <a href="blog.php" class="floens-btn">
                            <span><i class="icon-left-arrow mr-2"></i> All Blog Posts</span>
                        </a>
                    </div>

                </div>
            </div>

            <!-- Right Side: Sidebar Navigation (Col-span 4) -->
            <div class="col-lg-4">
                <aside class="sidebar space-y-6">
                    
                    <!-- Recent Posts Widget -->
                    <div class="sidebar__widget sidebar__widget--posts bg-slate-50 rounded-xl p-5 border border-slate-200/80">
                        <h3 class="sidebar__title text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 border-b border-slate-200 pb-2">
                            Recent Articles
                        </h3>
                        
                        <?php if (count($recent_posts) === 0): ?>
                            <p class="text-xs text-slate-400">No other recent articles published.</p>
                        <?php else: ?>
                            <ul class="sidebar__posts-list space-y-4 list-unstyled">
                                <?php foreach ($recent_posts as $r_post): 
                                    $r_link = 'blog-details.php?slug=' . urlencode($r_post['slug']);
                                    $r_img = !empty($r_post['cover_image']) && file_exists('admin/' . $r_post['cover_image'])
                                        ? 'admin/' . $r_post['cover_image']
                                        : 'images/loader.png';
                                ?>
                                    <li class="flex items-center gap-3.5">
                                        <div class="h-14 w-20 rounded bg-slate-100 border border-slate-200 overflow-hidden shrink-0">
                                            <a href="<?= $r_link; ?>">
                                                <img src="<?= $r_img; ?>" alt="<?= htmlspecialchars($r_post['title']); ?>" class="w-full h-full object-cover">
                                            </a>
                                        </div>
                                        <div class="space-y-0.5">
                                            <h4 class="text-xs font-bold text-slate-900 leading-snug line-clamp-2 hover:text-[#284128]">
                                                <a href="<?= $r_link; ?>"><?= htmlspecialchars($r_post['title']); ?></a>
                                            </h4>
                                            <div class="text-[10px] font-semibold text-slate-400">
                                                <?= date('M d, Y', strtotime($r_post['created_at'])); ?>
                                            </div>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>

                    <!-- Call To Action Widget -->
                    <div class="sidebar__widget sidebar__widget--cta text-center text-white bg-[#284128] rounded-xl p-6 shadow-md relative overflow-hidden">
                        <div class="relative z-10 space-y-4">
                            <h3 class="text-lg font-bold">Transform Your Outdoor Space</h3>
                            <p class="text-xs text-white/80 leading-relaxed">CONTOUR Exteriors build premium fencing, decking, and retaining walls throughout Statewide Victoria.</p>
                            <a href="contact.php" class="inline-block bg-white text-[#284128] font-bold text-xs uppercase tracking-wider py-2.5 px-5 rounded hover:bg-slate-100 transition-colors">Get Free Quote</a>
                        </div>
                    </div>

                </aside>
            </div>

        </div>
    </div>
</section>
<!-- Blog Details Section End -->

<?php include 'footer.php'; ?>
