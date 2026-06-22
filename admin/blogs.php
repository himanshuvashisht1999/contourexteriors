<?php
// 1. Initialize DB Connection Context
include 'config.php';

// Variables to hold notification state banners
$alert_message = '';
$alert_type = '';
$is_editing = false;
$edit_data = [];

// Helper function to slugify text
function slugify($text) {
    // Replace non letter or digits by -
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    // Transliterate
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    // Remove unwanted characters
    $text = preg_replace('~[^-\w]+~', '', $text);
    // Trim
    $text = trim($text, '-');
    // Remove duplicate -
    $text = preg_replace('~-+~', '-', $text);
    // Lowercase
    $text = strtolower($text);
    if (empty($text)) {
        return 'n-a';
    }
    return $text;
}

// Helper function to update sitemap.xml dynamically
function update_sitemap_xml($pdo) {
    $sitemap_path = '../sitemap.xml';
    if (!file_exists($sitemap_path)) {
        return false;
    }

    try {
        // Load existing sitemap
        $xml_content = file_get_contents($sitemap_path);
        if (!$xml_content) return false;

        $xml = simplexml_load_string($xml_content);
        if (!$xml) return false;

        // Collect all non-blog loc tags to preserve them
        $preserved_urls = [];
        foreach ($xml->url as $url) {
            $loc = (string)$url->loc;
            if (strpos($loc, 'blog-details.php') === false && strpos($loc, 'blog.php') === false) {
                $preserved_urls[] = [
                    'loc' => $loc,
                    'lastmod' => (string)$url->lastmod,
                    'priority' => (string)$url->priority
                ];
            }
        }

        // Fetch all published blogs from DB
        $stmt = $pdo->prepare("SELECT slug, updated_at FROM blogs WHERE status = 'published' ORDER BY id DESC");
        $stmt->execute();
        $published_blogs = $stmt->fetchAll();

        // Start rebuilding XML structure
        $new_xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd"></urlset>');

        // Re-append preserved pages
        foreach ($preserved_urls as $p_url) {
            $url_node = $new_xml->addChild('url');
            $url_node->addChild('loc', htmlspecialchars($p_url['loc']));
            if (!empty($p_url['lastmod'])) {
                $url_node->addChild('lastmod', htmlspecialchars($p_url['lastmod']));
            }
            if (!empty($p_url['priority'])) {
                $url_node->addChild('priority', htmlspecialchars($p_url['priority']));
            }
        }

        // Add main blog listing url
        $blog_list_node = $new_xml->addChild('url');
        $blog_list_node->addChild('loc', 'https://contourexteriors.com.au/blog.php');
        $blog_list_node->addChild('lastmod', date('c'));
        $blog_list_node->addChild('priority', '0.80');

        // Add published blogs detail URLs
        foreach ($published_blogs as $blog) {
            $blog_node = $new_xml->addChild('url');
            $blog_node->addChild('loc', 'https://contourexteriors.com.au/blog-details.php?slug=' . htmlspecialchars($blog['slug']));
            $blog_node->addChild('lastmod', date('c', strtotime($blog['updated_at'])));
            $blog_node->addChild('priority', '0.80');
        }

        // Format and save XML
        $dom = new DOMDocument("1.0");
        $dom->preserveWhiteSpace = false;
        $dom->formatOutput = true;
        $dom->loadXML($new_xml->asXML());
        return $dom->save($sitemap_path) !== false;
    } catch (Exception $e) {
        // Fail silently or handle error appropriately
        return false;
    }
}

// 2. Request Routing Processing Engine
if (isset($_GET['action'])) {
    $action = $_GET['action'];

    // Action A: Create Blog Record
    if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            $title          = $_POST['title'] ?? '';
            $slug           = $_POST['slug'] ?? '';
            $summary        = $_POST['summary'] ?? '';
            $content        = $_POST['content'] ?? '';
            $meta_title     = $_POST['meta_title'] ?? '';
            $meta_description = $_POST['meta_description'] ?? '';
            $meta_keywords    = $_POST['meta_keywords'] ?? '';
            $focus_keyword    = $_POST['focus_keyword'] ?? '';
            $seo_score      = (int)($_POST['seo_score'] ?? 0);
            $status         = $_POST['status'] ?? 'draft';
            $author         = $_POST['author'] ?? 'Admin';
            $cover_image_path = '';

            // Auto-slugify if empty
            if (empty($slug)) {
                $slug = slugify($title);
            } else {
                $slug = slugify($slug);
            }

            // Verify slug uniqueness
            $check_slug = $pdo->prepare("SELECT id FROM blogs WHERE slug = :slug");
            $check_slug->execute(['slug' => $slug]);
            if ($check_slug->fetch()) {
                throw new Exception('The URL slug must be completely unique. This slug is already in use.');
            }

            // Upload cover image
            $upload_dir = 'uploads/blogs/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
                $file_ext = pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION);
                $new_filename = 'blog_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
                $target_path = $upload_dir . $new_filename;
                
                if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $target_path)) {
                    $cover_image_path = $target_path;
                }
            }

            if (!empty($title) && !empty($content)) {
                $stmt = $pdo->prepare("INSERT INTO blogs (title, slug, summary, content, cover_image, meta_title, meta_description, meta_keywords, focus_keyword, seo_score, status, author) VALUES (:title, :slug, :summary, :content, :cover_image, :meta_title, :meta_description, :meta_keywords, :focus_keyword, :seo_score, :status, :author)");
                $stmt->execute([
                    'title'            => $title,
                    'slug'             => $slug,
                    'summary'          => $summary,
                    'content'          => $content,
                    'cover_image'      => $cover_image_path,
                    'meta_title'       => $meta_title,
                    'meta_description' => $meta_description,
                    'meta_keywords'    => $meta_keywords,
                    'focus_keyword'    => $focus_keyword,
                    'seo_score'        => $seo_score,
                    'status'           => $status,
                    'author'           => $author
                ]);

                // Update XML Sitemap
                update_sitemap_xml($pdo);

                $alert_message = 'Blog post successfully published and stored.';
                $alert_type = 'success';
                header("Location: blogs.php?msg=success_create");
                exit();
            } else {
                throw new Exception('Title and Content body are strictly required.');
            }
        } catch (Exception $e) {
            $alert_message = $e->getMessage();
            $alert_type = 'error';
        }
    }

    // Action B: Update Blog Record
    if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
        try {
            $id             = (int)$_POST['id'];
            $title          = $_POST['title'] ?? '';
            $slug           = $_POST['slug'] ?? '';
            $summary        = $_POST['summary'] ?? '';
            $content        = $_POST['content'] ?? '';
            $meta_title     = $_POST['meta_title'] ?? '';
            $meta_description = $_POST['meta_description'] ?? '';
            $meta_keywords    = $_POST['meta_keywords'] ?? '';
            $focus_keyword    = $_POST['focus_keyword'] ?? '';
            $seo_score      = (int)($_POST['seo_score'] ?? 0);
            $status         = $_POST['status'] ?? 'draft';
            $author         = $_POST['author'] ?? 'Admin';

            // Auto-slugify if empty
            if (empty($slug)) {
                $slug = slugify($title);
            } else {
                $slug = slugify($slug);
            }

            // Verify slug uniqueness (excluding current post)
            $check_slug = $pdo->prepare("SELECT id FROM blogs WHERE slug = :slug AND id != :id");
            $check_slug->execute(['slug' => $slug, 'id' => $id]);
            if ($check_slug->fetch()) {
                throw new Exception('The URL slug must be completely unique. This slug is already in use by another post.');
            }

            // Retrieve old cover image details
            $stmt = $pdo->prepare("SELECT cover_image FROM blogs WHERE id = :id");
            $stmt->execute(['id' => $id]);
            $old_record = $stmt->fetch();
            $cover_image_path = $old_record['cover_image'] ?? '';

            // Handle new image upload
            if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = 'uploads/blogs/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                $file_ext = pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION);
                $new_filename = 'blog_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
                $target_path = $upload_dir . $new_filename;
                
                if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $target_path)) {
                    // Delete old file if exists
                    if (!empty($cover_image_path) && file_exists($cover_image_path)) {
                        unlink($cover_image_path);
                    }
                    $cover_image_path = $target_path;
                }
            }

            if (!empty($title) && !empty($content)) {
                $stmt = $pdo->prepare("UPDATE blogs SET title = :title, slug = :slug, summary = :summary, content = :content, cover_image = :cover_image, meta_title = :meta_title, meta_description = :meta_description, meta_keywords = :meta_keywords, focus_keyword = :focus_keyword, seo_score = :seo_score, status = :status, author = :author WHERE id = :id");
                $stmt->execute([
                    'title'            => $title,
                    'slug'             => $slug,
                    'summary'          => $summary,
                    'content'          => $content,
                    'cover_image'      => $cover_image_path,
                    'meta_title'       => $meta_title,
                    'meta_description' => $meta_description,
                    'meta_keywords'    => $meta_keywords,
                    'focus_keyword'    => $focus_keyword,
                    'seo_score'        => $seo_score,
                    'status'           => $status,
                    'author'           => $author,
                    'id'               => $id
                ]);

                // Update XML Sitemap
                update_sitemap_xml($pdo);

                $alert_message = 'Blog post successfully updated.';
                $alert_type = 'success';
                header("Location: blogs.php?msg=success_update");
                exit();
            } else {
                throw new Exception('Title and Content body are strictly required.');
            }
        } catch (Exception $e) {
            $alert_message = $e->getMessage();
            $alert_type = 'error';
        }
    }

    // Action C: Delete Blog Record
    if ($action === 'delete' && isset($_GET['id'])) {
        try {
            $blog_id = (int)$_GET['id'];
            
            // Delete cover image file
            $stmt = $pdo->prepare("SELECT cover_image FROM blogs WHERE id = :id");
            $stmt->execute(['id' => $blog_id]);
            $record = $stmt->fetch();
            if ($record && !empty($record['cover_image']) && file_exists($record['cover_image'])) {
                unlink($record['cover_image']);
            }

            $delete_stmt = $pdo->prepare("DELETE FROM blogs WHERE id = :id");
            $delete_stmt->execute(['id' => $blog_id]);

            // Update XML Sitemap
            update_sitemap_xml($pdo);

            $alert_message = 'Blog post was permanently deleted.';
            $alert_type = 'success';
            header("Location: blogs.php?msg=success_delete");
            exit();
        } catch (Exception $e) {
            $alert_message = 'Failed to delete blog: ' . $e->getMessage();
            $alert_type = 'error';
        }
    }
}

// Redirect message handlers
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'success_create') {
        $alert_message = 'Blog post successfully published and stored.';
        $alert_type = 'success';
    } elseif ($_GET['msg'] === 'success_update') {
        $alert_message = 'Blog post successfully updated.';
        $alert_type = 'success';
    } elseif ($_GET['msg'] === 'success_delete') {
        $alert_message = 'Blog post was permanently deleted.';
        $alert_type = 'success';
    }
}

// 3. Detect Editing or Add Mode
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM blogs WHERE id = :id");
    $stmt->execute(['id' => $edit_id]);
    $fetched_edit = $stmt->fetch();
    if ($fetched_edit) {
        $is_editing = true;
        $edit_data = $fetched_edit;
    }
}

$is_adding = isset($_GET['action']) && $_GET['action'] === 'add';

// 4. Gather All Blog posts from DB
$stmt = $pdo->prepare("SELECT * FROM blogs ORDER BY id DESC");
$stmt->execute();
$all_blogs = $stmt->fetchAll();

// 5. Assemble Structural UI Templates Components
$current_page = 'blogs';
include 'header.php'; 
include 'sidebar.php'; 
?>

<!-- Main Content Canvas -->
<main class="flex-1 min-w-0 overflow-y-auto bg-slate-50/50 p-6 lg:p-8">
    
    <!-- Page Header Block -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Search Engine Optimized Blogs</h1>
            <p class="text-sm text-slate-500 mt-1">Compose fully optimized blog articles, run live SEO audits, and manage publication index.</p>
        </div>
        <?php if (!$is_editing && !$is_adding): ?>
            <a href="blogs.php?action=add" class="inline-flex items-center gap-2 bg-[#284128] hover:bg-[#1e301e] text-white px-4 py-2.5 rounded-lg text-sm font-medium shadow-sm transition-colors">
                <i data-lucide="plus-circle" class="h-4 w-4"></i>
                Compose New Post
            </a>
        <?php endif; ?>
    </div>

    <!-- Active Operational Feedback Notification System -->
    <?php if (!empty($alert_message)): ?>
        <div class="mb-6 p-4 rounded-xl border flex items-center gap-3 <?= $alert_type === 'success' ? 'bg-emerald-50 border-emerald-200/60 text-emerald-800' : 'bg-rose-50 border-rose-200/60 text-rose-800' ?>">
            <i data-lucide="<?= $alert_type === 'success' ? 'check-circle' : 'alert-triangle' ?>" class="h-5 w-5 shrink-0"></i>
            <p class="text-sm font-medium"><?= htmlspecialchars($alert_message); ?></p>
        </div>
    <?php endif; ?>

    <?php if ($is_editing || $is_adding): ?>
        <!-- COMPOSE / EDIT FORM SECTION -->
        <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm overflow-hidden mb-8">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-[#284128]/10 text-[#284128] rounded-lg">
                        <i data-lucide="<?= $is_editing ? 'edit-3' : 'file-text' ?>" class="h-5 w-5"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-800"><?= $is_editing ? 'Modify Blog Draft' : 'Compose Fresh Article' ?></h2>
                        <p class="text-xs text-slate-400"><?= $is_editing ? 'Revise content headers and update SEO parameters.' : 'Publish highly engaging content and drive inbound organic search rankings.' ?></p>
                    </div>
                </div>
                <a href="blogs.php" class="text-xs font-semibold text-rose-600 hover:underline flex items-center gap-1">
                    <i data-lucide="x" class="h-3 w-3"></i> Cancel and Return
                </a>
            </div>

            <!-- Form handles create or update -->
            <form id="blogForm" action="blogs.php?action=<?= $is_editing ? 'update' : 'create' ?>" method="POST" enctype="multipart/form-data" class="p-6">
                <?php if ($is_editing): ?>
                    <input type="hidden" name="id" value="<?= (int)$edit_data['id']; ?>">
                <?php endif; ?>
                <!-- SEO score dynamic hidden storage -->
                <input type="hidden" id="seo_score" name="seo_score" value="<?= htmlspecialchars($edit_data['seo_score'] ?? '0'); ?>">

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    <!-- Left Columns: Content Details (2/3 width) -->
                    <div class="lg:col-span-2 space-y-6">
                        
                        <!-- Blog Title Field -->
                        <div>
                            <label for="title" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Blog Display Title</label>
                            <input type="text" id="title" name="title" required 
                                value="<?= htmlspecialchars($edit_data['title'] ?? ''); ?>" placeholder="e.g., Why Timber Palings Make the Best Fences in Melbourne" 
                                class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all">
                        </div>

                        <!-- URL Slug Field with automatic slugify logic -->
                        <div>
                            <label for="slug" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">URL Slug Path (SEO Clean URL)</label>
                            <div class="relative mt-1">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-slate-400 text-xs select-none">/blog/</span>
                                </div>
                                <input type="text" id="slug" name="slug" 
                                    value="<?= htmlspecialchars($edit_data['slug'] ?? ''); ?>" placeholder="why-timber-palings-best-fences-melbourne" 
                                    class="w-full pl-14 pr-4 py-2.5 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all font-mono">
                            </div>
                            <p class="text-xs text-slate-400 mt-1">Leave empty to auto-generate slug based on the blog title. Lowercase alphanumeric and hyphens only.</p>
                        </div>

                        <!-- Author & Cover image -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="author" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Article Author</label>
                                <input type="text" id="author" name="author" required 
                                    value="<?= htmlspecialchars($edit_data['author'] ?? 'Admin'); ?>" placeholder="e.g., Contour Exteriors" 
                                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Cover Thumbnail Image</label>
                                <div class="relative flex items-center justify-center w-full h-[44px] border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors px-4 cursor-pointer group">
                                    <label for="cover_image" class="w-full flex items-center justify-between text-sm text-slate-600 cursor-pointer font-medium">
                                        <span class="flex items-center gap-2 text-slate-500 group-hover:text-slate-700">
                                            <i data-lucide="image" class="h-4 w-4 text-slate-400"></i>
                                            <span id="cover_image_label">Select cover image file...</span>
                                        </span>
                                        <span class="text-xs text-[#284128] underline font-semibold">Browse</span>
                                        <input id="cover_image" name="cover_image" type="file" class="sr-only" accept="image/*" onchange="previewImage(this)">
                                    </label>
                                </div>
                                <?php if ($is_editing && !empty($edit_data['cover_image'])): ?>
                                    <div class="mt-2 text-xs text-slate-400 flex items-center gap-2">
                                        <span>Current:</span>
                                        <a href="<?= htmlspecialchars($edit_data['cover_image']); ?>" target="_blank" class="text-[#284128] hover:underline font-medium"><?= basename($edit_data['cover_image']); ?></a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Image Preview Box -->
                        <div id="image_preview_container" class="hidden border border-slate-200 rounded-lg p-2 max-w-sm">
                            <p class="text-[10px] uppercase font-bold text-slate-400 mb-1">Image Preview</p>
                            <img id="image_preview" src="" class="rounded object-cover max-h-48 w-full">
                        </div>

                        <!-- Summary (Excerpt) -->
                        <div>
                            <label for="summary" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Article Excerpt Summary (Quick List Description)</label>
                            <textarea id="summary" name="summary" required rows="3" placeholder="Enter a brief, compelling introduction summary of the blog post to hook readers..." 
                                class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all"><?= htmlspecialchars($edit_data['summary'] ?? ''); ?></textarea>
                        </div>

                        <!-- Body Content Editor -->
                        <div>
                            <label for="content" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Main Article Body Content</label>
                            <textarea id="content" name="content" rows="15" placeholder="Write your full article body here..." 
                                class="w-full px-4 py-3 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all font-mono line-height-relaxed"><?= htmlspecialchars($edit_data['content'] ?? ''); ?></textarea>
                        </div>
                    </div>

                    <!-- Right Column: SEO Staging Suite (1/3 width) -->
                    <div class="space-y-6">
                        
                        <!-- Publication Settings -->
                        <div class="bg-slate-50 border border-slate-200/80 rounded-xl p-5 space-y-4">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200 pb-2 flex items-center gap-2">
                                <i data-lucide="settings-2" class="h-4 w-4 text-[#284128]"></i> Settings
                            </h3>
                            <div>
                                <label for="status" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Publish Status</label>
                                <select id="status" name="status" class="w-full px-4 py-2.5 text-sm bg-white border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all">
                                    <option value="draft" <?= (isset($edit_data['status']) && $edit_data['status'] === 'draft') ? 'selected' : ''; ?>>Draft Mode</option>
                                    <option value="published" <?= (isset($edit_data['status']) && $edit_data['status'] === 'published') ? 'selected' : ''; ?>>Publish Live</option>
                                </select>
                            </div>

                            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-[#284128] hover:bg-[#1e301e] text-white px-5 py-3 rounded-lg text-sm font-semibold shadow transition-all hover:-translate-y-0.5">
                                <i data-lucide="check-circle" class="h-4 w-4"></i>
                                <?= $is_editing ? 'Update Blog Post' : 'Deploy Blog Post' ?>
                            </button>
                        </div>

                        <!-- SEO Focus Keyword -->
                        <div class="bg-white border border-slate-200/80 rounded-xl p-5 space-y-4 shadow-sm">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200 pb-2 flex items-center gap-2">
                                <i data-lucide="target" class="h-4 w-4 text-[#284128]"></i> Search Targets
                            </h3>
                            <div>
                                <label for="focus_keyword" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Focus Keyword (SEO Target Phrase)</label>
                                <input type="text" id="focus_keyword" name="focus_keyword" 
                                    value="<?= htmlspecialchars($edit_data['focus_keyword'] ?? ''); ?>" placeholder="e.g., Timber fencing Victoria" 
                                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all">
                                <p class="text-[10px] text-slate-400 mt-1">Define the primary search query Google bots should analyze this post against.</p>
                            </div>
                            <div>
                                <label for="meta_keywords" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Meta Keywords (Comma Separated)</label>
                                <input type="text" id="meta_keywords" name="meta_keywords" 
                                    value="<?= htmlspecialchars($edit_data['meta_keywords'] ?? ''); ?>" placeholder="Fencing, Timber, Decking, Melbourne" 
                                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all">
                            </div>
                        </div>

                        <!-- SEO Snippet & Metadata Form -->
                        <div class="bg-white border border-slate-200/80 rounded-xl p-5 space-y-4 shadow-sm">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200 pb-2 flex items-center gap-2">
                                <i data-lucide="globe" class="h-4 w-4 text-[#284128]"></i> Custom Metadata
                            </h3>
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label for="meta_title" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider">SEO Meta Title Tag</label>
                                    <span id="title_count" class="text-[10px] font-semibold text-slate-400">0/60</span>
                                </div>
                                <input type="text" id="meta_title" name="meta_title" 
                                    value="<?= htmlspecialchars($edit_data['meta_title'] ?? ''); ?>" placeholder="Custom title or leave blank for fallback..." 
                                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all">
                                <div id="title_quality" class="h-1.5 w-full rounded-full bg-slate-100 mt-2 overflow-hidden">
                                    <div id="title_quality_bar" class="h-full bg-red-500 transition-all" style="width: 0%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label for="meta_description" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider">SEO Meta Description Tag</label>
                                    <span id="desc_count" class="text-[10px] font-semibold text-slate-400">0/160</span>
                                </div>
                                <textarea id="meta_description" name="meta_description" rows="3" placeholder="Enter custom meta description for search engine listings..." 
                                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all"><?= htmlspecialchars($edit_data['meta_description'] ?? ''); ?></textarea>
                                <div id="desc_quality" class="h-1.5 w-full rounded-full bg-slate-100 mt-2 overflow-hidden">
                                    <div id="desc_quality_bar" class="h-full bg-red-500 transition-all" style="width: 0%"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Live SEO Score Calculator & Audit -->
                        <div class="bg-white border border-slate-200/80 rounded-xl p-5 space-y-4 shadow-sm">
                            <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 flex items-center gap-2">
                                    <i data-lucide="shield-check" class="h-4 w-4 text-[#284128]"></i> SEO Audit Checklist
                                </h3>
                                <div class="flex items-center gap-1.5">
                                    <span id="seo_score_badge" class="px-2 py-0.5 rounded text-xs font-bold bg-slate-100 text-slate-700">0/100</span>
                                </div>
                            </div>

                            <div class="relative pt-1">
                                <div class="overflow-hidden h-2.5 text-xs flex rounded bg-slate-100">
                                    <div id="seo_score_progress" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-red-500 transition-all" style="width: 0%"></div>
                                </div>
                            </div>

                            <!-- Audit Checklist Nodes -->
                            <ul class="text-xs space-y-2.5 font-medium text-slate-600">
                                <li class="flex items-start gap-2">
                                    <span id="chk_title_kw" class="text-slate-300 transition-colors"><i data-lucide="circle" class="h-3.5 w-3.5 mt-0.5 shrink-0"></i></span>
                                    <span>Focus keyword exists in Title (+15)</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span id="chk_slug_kw" class="text-slate-300 transition-colors"><i data-lucide="circle" class="h-3.5 w-3.5 mt-0.5 shrink-0"></i></span>
                                    <span>Focus keyword exists in Slug (+15)</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span id="chk_desc_kw" class="text-slate-300 transition-colors"><i data-lucide="circle" class="h-3.5 w-3.5 mt-0.5 shrink-0"></i></span>
                                    <span>Focus keyword in Meta Description (+15)</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span id="chk_body_kw" class="text-slate-300 transition-colors"><i data-lucide="circle" class="h-3.5 w-3.5 mt-0.5 shrink-0"></i></span>
                                    <span>Focus keyword in first paragraph (+15)</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span id="chk_title_len" class="text-slate-300 transition-colors"><i data-lucide="circle" class="h-3.5 w-3.5 mt-0.5 shrink-0"></i></span>
                                    <span>SEO Title is optimal (50-60 chars) (+10)</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span id="chk_desc_len" class="text-slate-300 transition-colors"><i data-lucide="circle" class="h-3.5 w-3.5 mt-0.5 shrink-0"></i></span>
                                    <span>Meta Description is optimal (120-160 chars) (+10)</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span id="chk_body_len" class="text-slate-300 transition-colors"><i data-lucide="circle" class="h-3.5 w-3.5 mt-0.5 shrink-0"></i></span>
                                    <span>Content contains >= 300 words (+10)</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span id="chk_headings" class="text-slate-300 transition-colors"><i data-lucide="circle" class="h-3.5 w-3.5 mt-0.5 shrink-0"></i></span>
                                    <span>Content contains H2/H3 subheadings (+10)</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Live Search Engine Results Preview -->
                        <div class="bg-white border border-slate-200/80 rounded-xl p-5 space-y-4 shadow-sm">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200 pb-2 flex items-center gap-2">
                                <i data-lucide="search" class="h-4 w-4 text-[#284128]"></i> Google SERP Preview
                            </h3>
                            <div class="bg-slate-50 border border-slate-100 rounded-lg p-4 font-sans select-none overflow-hidden">
                                <div class="flex items-center gap-1 mb-1">
                                    <div class="h-4 w-4 rounded-full bg-white border border-slate-200 flex items-center justify-center text-[8px] font-bold text-slate-500">C</div>
                                    <div class="text-[10px] text-slate-600 truncate">contourexteriors.com.au &rsaquo; blog &rsaquo; <span id="serp_slug" class="font-mono">your-slug</span></div>
                                </div>
                                <h4 id="serp_title" class="text-blue-800 text-sm font-semibold hover:underline cursor-pointer leading-tight mb-1 truncate">Google Search Snippet Preview Title</h4>
                                <p id="serp_desc" class="text-slate-600 text-xs leading-normal line-clamp-2">Search meta description preview content matches what you type inside description fields...</p>
                            </div>
                        </div>

                    </div>
                </div>
            </form>
        </div>

        <!-- CKEditor CDN -->
        <script src="https://cdn.ckeditor.com/ckeditor5/36.0.1/classic/ckeditor.js"></script>
        
        <style>
            .ck-editor__editable_inline {
                min-height: 350px;
            }
        </style>

        <!-- SEO Javascript Engine -->
        <script>
            function previewImage(input) {
                const label = document.getElementById('cover_image_label');
                const previewContainer = document.getElementById('image_preview_container');
                const previewImg = document.getElementById('image_preview');

                if (input.files && input.files[0]) {
                    label.textContent = input.files[0].name;
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImg.src = e.target.result;
                        previewContainer.classList.remove('hidden');
                    }
                    reader.readAsDataURL(input.files[0]);
                } else {
                    label.textContent = "Select cover image file...";
                    previewContainer.classList.add('hidden');
                }
            }

            function analyzeSEO() {
                const title = document.getElementById('title').value;
                const slugInput = document.getElementById('slug');
                let slug = slugInput.value;
                if (!slug && title) {
                    // Pre-fill slug representation on focus out or on type if empty
                    slug = title.toLowerCase()
                                .replace(/[^\w\s-]/g, '')
                                .replace(/[\s_]+/g, '-')
                                .replace(/^-+|-+$/g, '');
                }
                
                const focusKeyword = document.getElementById('focus_keyword').value.toLowerCase().trim();
                const metaTitle = document.getElementById('meta_title').value;
                const metaDesc = document.getElementById('meta_description').value;
                const content = document.getElementById('content').value;

                const displayTitle = metaTitle || title || 'Please enter a title...';
                const displaySlug = slug || 'your-slug-path';
                const displayDesc = metaDesc || summary.value || 'Please write a meta description or summary to optimize listings...';

                // Update Google SERP Preview
                document.getElementById('serp_title').textContent = displayTitle;
                document.getElementById('serp_slug').textContent = displaySlug;
                document.getElementById('serp_desc').textContent = displayDesc;

                // Update Counts
                const metaTitleLen = displayTitle.length;
                const metaDescLen = displayDesc.length;
                
                document.getElementById('title_count').textContent = metaTitleLen + '/60';
                document.getElementById('desc_count').textContent = metaDescLen + '/160';

                // Meta Title Progress Bar
                const titleBar = document.getElementById('title_quality_bar');
                if (metaTitleLen >= 50 && metaTitleLen <= 60) {
                    titleBar.className = "h-full bg-emerald-500 transition-all";
                    titleBar.style.width = "100%";
                } else if (metaTitleLen > 0 && metaTitleLen < 50) {
                    titleBar.className = "h-full bg-amber-500 transition-all";
                    titleBar.style.width = (metaTitleLen / 50 * 100) + "%";
                } else {
                    titleBar.className = "h-full bg-red-500 transition-all";
                    titleBar.style.width = metaTitleLen ? "100%" : "0%";
                }

                // Meta Description Progress Bar
                const descBar = document.getElementById('desc_quality_bar');
                if (metaDescLen >= 120 && metaDescLen <= 160) {
                    descBar.className = "h-full bg-emerald-500 transition-all";
                    descBar.style.width = "100%";
                } else if (metaDescLen > 0 && metaDescLen < 120) {
                    descBar.className = "h-full bg-amber-500 transition-all";
                    descBar.style.width = (metaDescLen / 120 * 100) + "%";
                } else {
                    descBar.className = "h-full bg-red-500 transition-all";
                    descBar.style.width = metaDescLen ? "100%" : "0%";
                }

                // Run Checklist Calculations
                let score = 0;

                // Helper to mark items
                function setCheck(id, passed) {
                    const node = document.getElementById(id);
                    if (passed) {
                        node.className = "text-emerald-500 shrink-0";
                        node.innerHTML = '<i data-lucide="check-circle-2" class="h-3.5 w-3.5 mt-0.5"></i>';
                    } else {
                        node.className = "text-slate-300 shrink-0";
                        node.innerHTML = '<i data-lucide="circle" class="h-3.5 w-3.5 mt-0.5"></i>';
                    }
                }

                // 1. Focus Keyword in Title
                const hasKwTitle = focusKeyword && title.toLowerCase().includes(focusKeyword);
                if (hasKwTitle) score += 15;
                setCheck('chk_title_kw', hasKwTitle);

                // 2. Focus Keyword in Slug
                const hasKwSlug = focusKeyword && slug.toLowerCase().includes(focusKeyword.replace(/\s+/g, '-'));
                if (hasKwSlug) score += 15;
                setCheck('chk_slug_kw', hasKwSlug);

                // 3. Focus Keyword in Meta Description
                const hasKwDesc = focusKeyword && metaDesc.toLowerCase().includes(focusKeyword);
                if (hasKwDesc) score += 15;
                setCheck('chk_desc_kw', hasKwDesc);

                // 4. Focus Keyword in first paragraph
                // Extract first paragraph or first 200 characters of content
                const cleanContent = content.replace(/<[^>]*>/g, ' ').toLowerCase();
                const firstPara = cleanContent.substring(0, 300);
                const hasKwBody = focusKeyword && firstPara.includes(focusKeyword);
                if (hasKwBody) score += 15;
                setCheck('chk_body_kw', hasKwBody);

                // 5. Title Length Optimal (50-60 chars)
                const titleOpt = metaTitleLen >= 50 && metaTitleLen <= 60;
                if (titleOpt) score += 10;
                setCheck('chk_title_len', titleOpt);

                // 6. Desc Length Optimal (120-160 chars)
                const descOpt = metaDescLen >= 120 && metaDescLen <= 160;
                if (descOpt) score += 10;
                setCheck('chk_desc_len', descOpt);

                // 7. Word Count >= 300
                const words = cleanContent.trim().split(/\s+/).filter(w => w.length > 0);
                const bodyLenOpt = words.length >= 300;
                if (bodyLenOpt) score += 10;
                setCheck('chk_body_len', bodyLenOpt);

                // 8. Content contains headings H2/H3
                const hasHeadings = /<h[23][^>]*>/i.test(content);
                if (hasHeadings) score += 10;
                setCheck('chk_headings', hasHeadings);

                // Update UI Score Elements
                document.getElementById('seo_score').value = score;
                const scoreBadge = document.getElementById('seo_score_badge');
                scoreBadge.textContent = score + '/100';

                const progress = document.getElementById('seo_score_progress');
                progress.style.width = score + "%";
                if (score >= 80) {
                    progress.className = "shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-emerald-500 transition-all";
                    scoreBadge.className = "px-2 py-0.5 rounded text-xs font-bold bg-emerald-50 text-emerald-700";
                } else if (score >= 50) {
                    progress.className = "shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-amber-500 transition-all";
                    scoreBadge.className = "px-2 py-0.5 rounded text-xs font-bold bg-amber-50 text-amber-700";
                } else {
                    progress.className = "shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-red-500 transition-all";
                    scoreBadge.className = "px-2 py-0.5 rounded text-xs font-bold bg-rose-50 text-rose-700";
                }

                lucide.createIcons();
            }

            // Bind listeners
            document.getElementById('title').addEventListener('input', analyzeSEO);
            document.getElementById('slug').addEventListener('input', analyzeSEO);
            document.getElementById('focus_keyword').addEventListener('input', analyzeSEO);
            document.getElementById('meta_title').addEventListener('input', analyzeSEO);
            document.getElementById('meta_description').addEventListener('input', analyzeSEO);

            // Execute initially
            window.addEventListener('load', () => {
                // Initialize CKEditor
                ClassicEditor
                    .create( document.querySelector( '#content' ) )
                    .then( editor => {
                        window.editor = editor;
                        
                        // Listen for changes to CKEditor
                        editor.model.document.on( 'change:data', () => {
                            document.getElementById('content').value = editor.getData();
                            analyzeSEO();
                        });

                        // Run initial analysis
                        analyzeSEO();
                    } )
                    .catch( error => {
                        console.error( error );
                        analyzeSEO();
                    } );

                // If editing and has a cover image, simulate preview
                <?php if ($is_editing && !empty($edit_data['cover_image'])): ?>
                    document.getElementById('image_preview').src = '<?= htmlspecialchars($edit_data['cover_image']); ?>';
                    document.getElementById('image_preview_container').classList.remove('hidden');
                <?php endif; ?>
            });
        </script>

    <?php else: ?>
        <!-- BLOG LIST OVERVIEW SECTION -->
        <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/20">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">Published Articles Index</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Comprehensive repository logs tracking content statuses and SEO performance metrics.</p>
                </div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-[#284128]/10 text-[#284128]">
                    <?= count($all_blogs); ?> Blog Posts
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-100 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            <th class="px-6 py-4 w-28">Cover Image</th>
                            <th class="px-6 py-4">Article Details</th>
                            <th class="px-6 py-4 w-32">SEO Grade</th>
                            <th class="px-6 py-4 w-28">Status</th>
                            <th class="px-6 py-4 w-44">Publish Date</th>
                            <th class="px-6 py-4 text-right w-48">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                        
                        <?php if (count($all_blogs) === 0): ?>
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-slate-400">
                                    <i data-lucide="book-open" class="h-8 w-8 mx-auto mb-2 opacity-50"></i>
                                    No blogs composed or stored in the database yet. Click "Compose New Post" to start.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($all_blogs as $row): 
                                $score = (int)$row['seo_score'];
                                $badge_class = 'bg-rose-50 text-rose-700 border-rose-100';
                                $badge_label = 'Poor';
                                if ($score >= 80) {
                                    $badge_class = 'bg-emerald-50 text-emerald-700 border-emerald-100';
                                    $badge_label = 'Excellent';
                                } elseif ($score >= 50) {
                                    $badge_class = 'bg-amber-50 text-amber-700 border-amber-100';
                                    $badge_label = 'Good';
                                }
                            ?>
                                <tr class="hover:bg-slate-50/40 transition-colors">
                                    <td class="px-6 py-3.5">
                                        <div class="h-10 w-16 rounded bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center">
                                            <?php if (!empty($row['cover_image']) && file_exists($row['cover_image'])): ?>
                                                <img src="<?= htmlspecialchars($row['cover_image']); ?>" class="w-full h-full object-cover">
                                            <?php else: ?>
                                                <i data-lucide="image" class="h-4 w-4 text-slate-300"></i>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-3.5">
                                        <div class="font-bold text-slate-900 leading-snug line-clamp-1"><?= htmlspecialchars($row['title']); ?></div>
                                        <div class="text-xs text-slate-400 mt-1 font-mono">/blog/<?= htmlspecialchars($row['slug']); ?></div>
                                    </td>
                                    <td class="px-6 py-3.5">
                                        <div class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded border text-xs font-bold <?= $badge_class; ?>">
                                            <span><?= $score; ?>%</span>
                                            <span class="text-[9px] uppercase tracking-wider opacity-80">(<?= $badge_label; ?>)</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-3.5">
                                        <?php if ($row['status'] === 'published'): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-xs font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Published
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-xs font-semibold">
                                                Draft
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-3.5 text-xs text-slate-400">
                                        <div><?= date('M d, Y', strtotime($row['created_at'])); ?></div>
                                        <div class="text-[10px] mt-0.5">By <?= htmlspecialchars($row['author']); ?></div>
                                    </td>
                                    <td class="px-6 py-3.5 text-right space-x-2 whitespace-nowrap">
                                        <a href="blogs.php?edit=<?= $row['id']; ?>" class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-md border border-slate-200 transition-colors">
                                            <i data-lucide="edit-2" class="h-3 w-3"></i>
                                            Edit
                                        </a>
                                        <a href="blogs.php?action=delete&id=<?= $row['id']; ?>" 
                                           onclick="return confirm('Purge this blog post permanently from database registries?');" 
                                           class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-md border border-rose-100 transition-colors">
                                            <i data-lucide="trash-2" class="h-3 w-3"></i>
                                            Purge
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>

                    </tbody>
                </table>
            </div>

            <!-- Tabular pagination tracking helper -->
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/30 flex items-center justify-between text-xs text-slate-500">
                <span>Showing <?= count($all_blogs); ?> blog post results</span>
                <div class="flex gap-2">
                    <button disabled class="px-3 py-1.5 border border-slate-200 rounded bg-white text-slate-300 cursor-not-allowed">Previous</button>
                    <button disabled class="px-3 py-1.5 border border-slate-200 rounded bg-white text-slate-300 cursor-not-allowed">Next</button>
                </div>
            </div>
        </div>
    <?php endif; ?>
</main>

<?php include 'footer.php'; ?>
