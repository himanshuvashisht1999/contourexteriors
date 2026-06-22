<?php
// 1. Initialize DB Connection Context
include 'config.php';

// Variables to hold notification state banners
$alert_message = '';
$alert_type = '';

// 2. Inline Multi-File Request Routing Processing Engine
if (isset($_GET['action'])) {
    $action = $_GET['action'];

    // Execution Core Path A: Batch Multi-File Upload Processing
    if ($action === 'upload' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            // Verify array initialization structures exist
            if (!empty($_FILES['gallery_images']['name'][0])) {
                $total_files = count($_FILES['gallery_images']['name']);
                $success_count = 0;

                // Loop over each file submitted simultaneously in the batch array array
                for ($i = 0; $i < $total_files; $i++) {
                    if ($_FILES['gallery_images']['error'][$i] === UPLOAD_ERR_OK) {
                        
                        $file_ext = pathinfo($_FILES['gallery_images']['name'][$i], PATHINFO_EXTENSION);
                        // Generate randomized uniqueness tokens to guarantee zero file overwrite collisions
                        $new_filename = 'gallery_' . time() . '_' . rand(10000, 99999) . '.' . $file_ext;
                        $target_path = $upload_dir . $new_filename;

                        if (move_uploaded_file($_FILES['gallery_images']['tmp_name'][$i], $target_path)) {
                            // Insert individual record node directly into database grid index
                            $stmt = $pdo->prepare("INSERT INTO gallery (image_path) VALUES (:path)");
                            $stmt->execute(['path' => $target_path]);
                            $success_count++;
                        }
                    }
                }

                if ($success_count > 0) {
                    $alert_message = "Successfully synchronized and deployed {$success_count} visual assets live.";
                    $alert_type = 'success';
                } else {
                    throw new Exception('No valid image attachments could be extracted from upload parameters.');
                }
            } else {
                throw new Exception('Please attach at least one valid graphic element file component.');
            }
        } catch (Exception $e) {
            $alert_message = $e->getMessage();
            $alert_type = 'error';
        }
    }

    // Execution Core Path B: Unlink & Drop Asset Node
    if ($action === 'delete' && isset($_GET['id'])) {
        try {
            $asset_id = (int)$_GET['id'];

            // Query current physical data path target maps
            $stmt = $pdo->prepare("SELECT image_path FROM gallery WHERE id = :id");
            $stmt->execute(['id' => $asset_id]);
            $record = $stmt->fetch();

            if ($record) {
                if (file_exists($record['image_path'])) {
                    unlink($record['image_path']); // Unlink physical storage item instances on runtime environment
                }

                $delete_stmt = $pdo->prepare("DELETE FROM gallery WHERE id = :id");
                $delete_stmt->execute(['id' => $asset_id]);

                $alert_message = 'Visual layout item safely dropped from repository cluster files.';
                $alert_type = 'success';
            }
        } catch (Exception $e) {
            $alert_message = 'Failed to drop targeted visual index node: ' . $e->getMessage();
            $alert_type = 'error';
        }
    }
}

// 3. Query All Synced Image Arrays Nodes
$stmt = $pdo->prepare("SELECT * FROM gallery ORDER BY id DESC");
$stmt->execute();
$gallery_items = $stmt->fetchAll();

// 4. Assemble Structural UI Templates Components
$current_page = 'gallery'; // Keeps active sidebar panel item highlighted correctly
include 'header.php'; 
include 'sidebar.php'; 
?>

<!-- Main Content Canvas -->
<main class="flex-1 min-w-0 overflow-y-auto bg-slate-50/50 p-6 lg:p-8">
    
    <!-- Page Header Block -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Media Gallery Bank</h1>
            <p class="text-sm text-slate-500 mt-1">Upload brand layout visual graphics and manage structural asset modules across public viewports.</p>
        </div>
    </div>

    <!-- Active Operational Feedback Notification System -->
    <?php if (!empty($alert_message)): ?>
        <div class="mb-6 p-4 rounded-xl border flex items-center gap-3 <?= $alert_type === 'success' ? 'bg-emerald-50 border-emerald-200/60 text-emerald-800' : 'bg-rose-50 border-rose-200/60 text-rose-800' ?>">
            <i data-lucide="<?= $alert_type === 'success' ? 'check-circle' : 'alert-triangle' ?>" class="h-5 w-5 shrink-0"></i>
            <p class="text-sm font-medium"><?= htmlspecialchars($alert_message); ?></p>
        </div>
    <?php endif; ?>

    <!-- UPPER WORKSPACE: Multi-File Drag & Drop Upload Engine -->
    <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm overflow-hidden mb-8">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
            <div class="p-2 bg-[#284128]/10 text-[#284128] rounded-lg">
                <i data-lucide="upload" class="h-5 w-5"></i>
            </div>
            <div>
                <h2 class="text-base font-bold text-slate-800">Add New Assets to Bank</h2>
                <p class="text-xs text-slate-400">Upload clean media formats to stage into image display loops.</p>
            </div>
        </div>

        <!-- Self targeting routing configuration loop containing multi-file options flags -->
        <form action="gallery.php?action=upload" method="POST" enctype="multipart/form-data" class="p-6 max-w-3xl mx-auto space-y-4">
            <!-- Dropzone Visual Core Area -->
            <div class="flex justify-center px-6 pt-5 pb-6 border-2 border-slate-200 border-dashed rounded-xl hover:border-slate-300 transition-colors cursor-pointer group bg-slate-50/20">
                <div class="space-y-1 text-center">
                    <i data-lucide="images" class="mx-auto h-10 w-10 text-slate-400 group-hover:text-[#284128] transition-colors"></i>
                    <div class="flex text-sm text-slate-600 justify-center pt-2">
                        <label for="gallery_images" class="relative cursor-pointer rounded-md font-semibold text-[#284128] hover:underline focus-within:outline-none">
                            <span>Upload premium image files</span>
                            <!-- multiple attribute and array formatting enabled inside field tags -->
                            <input id="gallery_images" name="gallery_images[]" type="file" multiple required class="sr-only" accept="image/*" onchange="updateFileIndicator(this)">
                        </label>
                    </div>
                    <p class="text-xs text-slate-400">PNG, JPEG, or WebP graphic layouts up to 8MB each</p>
                    <div id="file_count_feedback" class="text-xs font-semibold text-[#284128] mt-2 hidden"></div>
                </div>
            </div>

            <!-- Execution node trigger panel -->
            <div class="flex justify-center">
                <button type="submit" class="inline-flex items-center gap-2 bg-[#284128] hover:bg-[#1e301e] text-white px-6 py-2.5 rounded-lg text-sm font-medium shadow-sm transition-colors">
                    <i data-lucide="cloud-lightning" class="h-4 w-4"></i>
                    Execute Cloud Deployment
                </button>
            </div>
        </form>
    </div>

    <!-- LOWER WORKSPACE: Modular Asset Grid Display Viewport -->
    <div class="space-y-4">
        <div class="flex items-center justify-between px-2">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Active Storage Clusters (<?= count($gallery_items); ?> Items Indexed)</h3>
            <span class="text-xs text-slate-500 font-medium">Hover across any card matrix to reveal operational purge triggers.</span>
        </div>

        <!-- Professional Responsive Masonry Gallery Matrix -->
        <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-6">
            
            <?php if (count($gallery_items) === 0): ?>
                <div class="col-span-full bg-white rounded-xl border border-slate-200/60 p-12 text-center text-slate-400">
                    <i data-lucide="image-off" class="h-10 w-10 mx-auto mb-2 opacity-40 text-slate-400"></i>
                    <p class="text-sm">No synchronized media rows found inside cloud storage grids cluster system context.</p>
                </div>
            <?php else: ?>
                <?php foreach ($gallery_items as $item): ?>
                    <div class="relative group bg-white p-2 rounded-xl border border-slate-200/60 shadow-sm overflow-hidden aspect-square flex items-center justify-center">
                        <?php if (file_exists($item['image_path'])): ?>
                            <img src="<?= htmlspecialchars($item['image_path']); ?>" class="w-full h-full object-cover rounded-lg">
                        <?php else: ?>
                            <div class="w-full h-full bg-slate-100 rounded-lg flex items-center justify-center text-slate-300">
                                <i data-lucide="file-image" class="h-8 w-8"></i>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Dark glass overlay layout reveal upon user mouse hover states -->
                        <div class="absolute inset-0 bg-slate-900/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center backdrop-blur-xs p-3">
                            <a href="gallery.php?action=delete&id=<?= $item['id']; ?>" 
                               onclick="return confirm('Purge this asset element from database indices completely?');" 
                               class="p-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-lg shadow-md transition-transform scale-90 group-hover:scale-100 duration-200">
                                <i data-lucide="trash-2" class="h-4 w-4"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>
    </div>
</main>

<!-- Simple client side utility to provide batch count validation feedback inside uploads matrix box -->
<script>
function updateFileIndicator(input) {
    const feedback = document.getElementById('file_count_feedback');
    if (input.files && input.files.length > 0) {
        feedback.innerText = `✓ ${input.files.length} individual media assets staged for sync`;
        feedback.classList.remove('hidden');
    } else {
        feedback.classList.add('hidden');
    }
}
</script>

<?php include 'footer.php'; ?>