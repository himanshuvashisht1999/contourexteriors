<?php
// 1. Initialize DB Connection Context
include 'config.php';

// Variables to hold notification state banners
$alert_message = '';
$alert_type = '';

// 2. Process Post Request Lifecycle Engine
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        // Fetch current active image paths from database first to use as fallback
        $stmt = $pdo->prepare("SELECT about_img1, about_img2, about_img3 FROM about_settings WHERE id = 1");
        $stmt->execute();
        $current_settings = $stmt->fetch() ?: [];

        // Extract context text metrics and values
        $years_experience = !empty($_POST['years_experience']) ? (int)$_POST['years_experience'] : 0;
        $content_one      = $_POST['content_one'] ?? '';
        $content_two      = $_POST['content_two'] ?? '';
        $point_one        = $_POST['point_one'] ?? '';
        $point_two        = $_POST['point_two'] ?? '';
        $point_three      = $_POST['point_three'] ?? '';
        $point_four       = $_POST['point_four'] ?? '';

        // Handle file processing optimization (Image 1)
        $about_img1_path = $current_settings['about_img1'] ?? '';
        if (isset($_FILES['about_img1']) && $_FILES['about_img1']['error'] === UPLOAD_ERR_OK) {
            $file_ext = pathinfo($_FILES['about_img1']['name'], PATHINFO_EXTENSION);
            $new_filename = 'about_img1_' . time() . '.' . $file_ext;
            $target_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['about_img1']['tmp_name'], $target_path)) {
                $about_img1_path = $target_path;
            }
        }

        // Handle file processing optimization (Image 2)
        $about_img2_path = $current_settings['about_img2'] ?? '';
        if (isset($_FILES['about_img2']) && $_FILES['about_img2']['error'] === UPLOAD_ERR_OK) {
            $file_ext = pathinfo($_FILES['about_img2']['name'], PATHINFO_EXTENSION);
            $new_filename = 'about_img2_' . time() . '.' . $file_ext;
            $target_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['about_img2']['tmp_name'], $target_path)) {
                $about_img2_path = $target_path;
            }
        }

        // Handle file processing optimization (Image 3)
        $about_img3_path = $current_settings['about_img3'] ?? '';
        if (isset($_FILES['about_img3']) && $_FILES['about_img3']['error'] === UPLOAD_ERR_OK) {
            $file_ext = pathinfo($_FILES['about_img3']['name'], PATHINFO_EXTENSION);
            $new_filename = 'about_img3_' . time() . '.' . $file_ext;
            $target_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['about_img3']['tmp_name'], $target_path)) {
                $about_img3_path = $target_path;
            }
        }

        // Perform transactional safe Single-Row Upsert query operations
        $sql = "INSERT INTO about_settings (
                    id, about_img1, about_img2, about_img3, years_experience, 
                    content_one, content_two, point_one, point_two, point_three, point_four
                ) VALUES (
                    1, :img1, :img2, :img3, :exp, 
                    :c1, :c2, :p1, :p2, :p3, :p4
                )
                ON DUPLICATE KEY UPDATE
                    about_img1       = VALUES(about_img1),
                    about_img2       = VALUES(about_img2),
                    about_img3       = VALUES(about_img3),
                    years_experience = VALUES(years_experience),
                    content_one      = VALUES(content_one),
                    content_two      = VALUES(content_two),
                    point_one        = VALUES(point_one),
                    point_two        = VALUES(point_two),
                    point_three      = VALUES(point_three),
                    point_four       = VALUES(point_four)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'img1' => $about_img1_path,
            'img2' => $about_img2_path,
            'img3' => $about_img3_path,
            'exp'  => $years_experience,
            'c1'   => $content_one,
            'c2'   => $content_two,
            'p1'   => $point_one,
            'p2'   => $point_two,
            'p3'   => $point_three,
            'p4'   => $point_four
        ]);

        $alert_message = 'About Us content metrics synchronized successfully.';
        $alert_type = 'success';

    } catch (Exception $e) {
        $alert_message = 'Failed to execute transactional profile update: ' . $e->getMessage();
        $alert_type = 'error';
    }
}

// 3. Query Active Configuration State for Viewports rendering
$stmt = $pdo->prepare("SELECT * FROM about_settings WHERE id = 1");
$stmt->execute();
$settings = $stmt->fetch() ?: [];

// 4. Assemble Structural UI Templates Components
$current_page = 'aboutus'; // Highlights the active section in your left sidebar
include 'header.php'; 
include 'sidebar.php'; 
?>

<!-- Main Content Canvas -->
<main class="flex-1 min-w-0 overflow-y-auto bg-slate-50/50 p-6 lg:p-8">
    
    <!-- Page Header Block -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">About Us Page Management</h1>
            <p class="text-sm text-slate-500 mt-1">Update corporate messaging narratives, dynamic media layouts, and target company value highlights.</p>
        </div>
        <div class="flex gap-3">
            <a href="index.php" class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 text-slate-700 px-4 py-2 border border-slate-200 rounded-lg text-sm font-medium shadow-sm transition-colors">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Active Operational Feedback Notification System -->
    <?php if (!empty($alert_message)): ?>
        <div class="mb-6 p-4 rounded-xl border flex items-center gap-3 <?= $alert_type === 'success' ? 'bg-emerald-50 border-emerald-200/60 text-emerald-800' : 'bg-rose-50 border-rose-200/60 text-rose-800' ?>">
            <i data-lucide="<?= $alert_type === 'success' ? 'check-circle' : 'alert-triangle' ?>" class="h-5 w-5 shrink-0"></i>
            <p class="text-sm font-medium"><?= htmlspecialchars($alert_message); ?></p>
        </div>
    <?php endif; ?>

    <!-- Master Form Wrapper targeting itself directly -->
    <form action="" method="POST" enctype="multipart/form-data" class="space-y-8">
        
        <!-- BLOCK 1: Media Assets Grid Setup -->
        <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                <div class="p-2 bg-[#284128]/10 text-[#284128] rounded-lg">
                    <i data-lucide="images" class="h-5 w-5"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-800">Media & Visual Assets</h2>
                    <p class="text-xs text-slate-400">Manage graphic blocks or real-world imagery assets supporting the narrative flow.</p>
                </div>
            </div>
            
            <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Image asset 1 upload box -->
                <div class="space-y-3">
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider">Primary Imagery Block (Image 1)</label>
                    <div class="flex flex-col items-center justify-center px-4 pt-5 pb-6 border-2 border-slate-200 border-dashed rounded-lg hover:border-slate-300 transition-all bg-slate-50/20 relative group min-h-[220px]">
                        <div class="space-y-1 text-center z-10">
                            <i data-lucide="upload-cloud" class="mx-auto h-8 w-8 text-slate-400 group-hover:text-slate-500 transition-colors"></i>
                            <div class="flex text-sm text-slate-600 justify-center pt-1">
                                <label for="about_img1" class="relative cursor-pointer rounded-md font-semibold text-[#284128] hover:underline focus-within:outline-none">
                                    <span>Upload asset 1</span>
                                    <input id="about_img1" name="about_img1" type="file" class="sr-only" accept="image/*" onchange="previewImage(this, 'preview_1')">
                                </label>
                            </div>
                            <p class="text-xs text-slate-400">PNG, JPG, WEBP up to 5MB</p>
                        </div>
                        <!-- Absolute Thumbnail Render Overlay -->
                        <div class="absolute inset-0 w-full h-full p-1 bg-white rounded-lg opacity-0 pointer-events-none transition-opacity duration-200 overflow-hidden flex items-center justify-center <?= !empty($settings['about_img1']) ? 'opacity-100' : '' ?>" id="parent_preview_1">
                            <img id="preview_1" src="<?= !empty($settings['about_img1']) ? htmlspecialchars($settings['about_img1']) : '' ?>" class="w-full h-full object-cover rounded-md">
                            <button type="button" onclick="clearPreview('about_img1', 'parent_preview_1', 'preview_1')" class="absolute top-2 right-2 p-1.5 bg-rose-600 text-white rounded-md shadow-md opacity-0 group-hover:opacity-100 transition-opacity pointer-events-auto"><i data-lucide="trash-2" class="h-3.5 w-3.5"></i></button>
                        </div>
                    </div>
                </div>

                <!-- Image asset 2 upload box -->
                <div class="space-y-3">
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider">Secondary Imagery Block (Image 2)</label>
                    <div class="flex flex-col items-center justify-center px-4 pt-5 pb-6 border-2 border-slate-200 border-dashed rounded-lg hover:border-slate-300 transition-all bg-slate-50/20 relative group min-h-[220px]">
                        <div class="space-y-1 text-center z-10">
                            <i data-lucide="upload-cloud" class="mx-auto h-8 w-8 text-slate-400 group-hover:text-slate-500 transition-colors"></i>
                            <div class="flex text-sm text-slate-600 justify-center pt-1">
                                <label for="about_img2" class="relative cursor-pointer rounded-md font-semibold text-[#284128] hover:underline focus-within:outline-none">
                                    <span>Upload asset 2</span>
                                    <input id="about_img2" name="about_img2" type="file" class="sr-only" accept="image/*" onchange="previewImage(this, 'preview_2')">
                                </label>
                            </div>
                            <p class="text-xs text-slate-400">PNG, JPG, WEBP up to 5MB</p>
                        </div>
                        <div class="absolute inset-0 w-full h-full p-1 bg-white rounded-lg opacity-0 pointer-events-none transition-opacity duration-200 overflow-hidden flex items-center justify-center <?= !empty($settings['about_img2']) ? 'opacity-100' : '' ?>" id="parent_preview_2">
                            <img id="preview_2" src="<?= !empty($settings['about_img2']) ? htmlspecialchars($settings['about_img2']) : '' ?>" class="w-full h-full object-cover rounded-md">
                            <button type="button" onclick="clearPreview('about_img2', 'parent_preview_2', 'preview_2')" class="absolute top-2 right-2 p-1.5 bg-rose-600 text-white rounded-md shadow-md opacity-0 group-hover:opacity-100 transition-opacity pointer-events-auto"><i data-lucide="trash-2" class="h-3.5 w-3.5"></i></button>
                        </div>
                    </div>
                </div>

                <!-- Image asset 3 upload box -->
                <div class="space-y-3">
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider">Tertiary Imagery Block (Image 3)</label>
                    <div class="flex flex-col items-center justify-center px-4 pt-5 pb-6 border-2 border-slate-200 border-dashed rounded-lg hover:border-slate-300 transition-all bg-slate-50/20 relative group min-h-[220px]">
                        <div class="space-y-1 text-center z-10">
                            <i data-lucide="upload-cloud" class="mx-auto h-8 w-8 text-slate-400 group-hover:text-slate-500 transition-colors"></i>
                            <div class="flex text-sm text-slate-600 justify-center pt-1">
                                <label for="about_img3" class="relative cursor-pointer rounded-md font-semibold text-[#284128] hover:underline focus-within:outline-none">
                                    <span>Upload asset 3</span>
                                    <input id="about_img3" name="about_img3" type="file" class="sr-only" accept="image/*" onchange="previewImage(this, 'preview_3')">
                                </label>
                            </div>
                            <p class="text-xs text-slate-400">PNG, JPG, WEBP up to 5MB</p>
                        </div>
                        <div class="absolute inset-0 w-full h-full p-1 bg-white rounded-lg opacity-0 pointer-events-none transition-opacity duration-200 overflow-hidden flex items-center justify-center <?= !empty($settings['about_img3']) ? 'opacity-100' : '' ?>" id="parent_preview_3">
                            <img id="preview_3" src="<?= !empty($settings['about_img3']) ? htmlspecialchars($settings['about_img3']) : '' ?>" class="w-full h-full object-cover rounded-md">
                            <button type="button" onclick="clearPreview('about_img3', 'parent_preview_3', 'preview_3')" class="absolute top-2 right-2 p-1.5 bg-rose-600 text-white rounded-md shadow-md opacity-0 group-hover:opacity-100 transition-opacity pointer-events-auto"><i data-lucide="trash-2" class="h-3.5 w-3.5"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- BLOCK 2: Narrative Content & Corporate Metrics Block Areas -->
        <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                <div class="p-2 bg-[#284128]/10 text-[#284128] rounded-lg">
                    <i data-lucide="file-text" class="h-5 w-5"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-800">Narrative & Context Copy</h2>
                    <p class="text-xs text-slate-400">Main editorial description blocks and metric properties communicating core brand milestones.</p>
                </div>
            </div>

            <div class="p-6 space-y-6">
                <!-- Dynamic Numerical Counter: Years of Experience Option -->
                <div class="max-w-xs">
                    <label for="years_experience" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Years of Experience Counter</label>
                    <div class="relative mt-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="award" class="h-4 w-4 text-slate-400"></i>
                        </div>
                        <input type="number" id="years_experience" name="years_experience" min="0" max="99" 
                            value="<?= htmlspecialchars($settings['years_experience'] ?? '0'); ?>" placeholder="e.g., 8" 
                            class="w-full pl-10 pr-4 py-2.5 text-sm border border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all">
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1.5">Populates the numerical counter displayed on your public profile layout section.</p>
                </div>

                <!-- Content Paragraph 1 input element -->
                <div>
                    <label for="content_one" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Introductory Brand Context Block (Content 1)</label>
                    <textarea id="content_one" name="content_one" rows="4" placeholder="Enter high-level intro paragraph block statement..." 
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all"><?= htmlspecialchars($settings['content_one'] ?? ''); ?></textarea>
                </div>

                <!-- Content Paragraph 2 input element -->
                <div>
                    <label for="content_two" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Extended Core Narrative Profile (Content 2)</label>
                    <textarea id="content_two" name="content_two" rows="4" placeholder="Enter supporting corporate overview or background history narrative blocks..." 
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all"><?= htmlspecialchars($settings['content_two'] ?? ''); ?></textarea>
                </div>
            </div>
        </div>

        <!-- BLOCK 3: High-Value Core Pillar Matrices -->
        <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                <div class="p-2 bg-[#284128]/10 text-[#284128] rounded-lg">
                    <i data-lucide="layers" class="h-5 w-5"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-800">Key Pillars & Highlights</h2>
                    <p class="text-xs text-slate-400">Configurable value statement nodes displayed in a clean modular layout matrix.</p>
                </div>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Matrix node 1 element -->
                <div class="relative p-4 rounded-xl border border-slate-100 bg-slate-50/30">
                    <label for="point_one" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">
                        <span class="flex h-5 w-5 items-center justify-center rounded-md bg-[#284128] text-[10px] font-bold text-white">01</span>
                        Value Highlight Node 1
                    </label>
                    <input type="text" id="point_one" name="point_one" 
                        value="<?= htmlspecialchars($settings['point_one'] ?? ''); ?>" placeholder="e.g., Innovative UX Strategy Models" 
                        class="w-full px-4 py-2.5 mt-1 text-sm bg-white border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all">
                </div>

                <!-- Matrix node 2 element -->
                <div class="relative p-4 rounded-xl border border-slate-100 bg-slate-50/30">
                    <label for="point_two" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">
                        <span class="flex h-5 w-5 items-center justify-center rounded-md bg-[#284128] text-[10px] font-bold text-white">02</span>
                        Value Highlight Node 2
                    </label>
                    <input type="text" id="point_two" name="point_two" 
                        value="<?= htmlspecialchars($settings['point_two'] ?? ''); ?>" placeholder="e.g., Scalable Architecture Implementations" 
                        class="w-full px-4 py-2.5 mt-1 text-sm bg-white border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all">
                </div>

                <!-- Matrix node 3 element -->
                <div class="relative p-4 rounded-xl border border-slate-100 bg-slate-50/30">
                    <label for="point_three" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">
                        <span class="flex h-5 w-5 items-center justify-center rounded-md bg-[#284128] text-[10px] font-bold text-white">03</span>
                        Value Highlight Node 3
                    </label>
                    <input type="text" id="point_three" name="point_three" 
                        value="<?= htmlspecialchars($settings['point_three'] ?? ''); ?>" placeholder="e.g., High-Converting SEO Engineering" 
                        class="w-full px-4 py-2.5 mt-1 text-sm bg-white border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all">
                </div>

                <!-- Matrix node 4 element -->
                <div class="relative p-4 rounded-xl border border-slate-100 bg-slate-50/30">
                    <label for="point_four" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">
                        <span class="flex h-5 w-5 items-center justify-center rounded-md bg-[#284128] text-[10px] font-bold text-white">04</span>
                        Value Highlight Node 4
                    </label>
                    <input type="text" id="point_four" name="point_four" 
                        value="<?= htmlspecialchars($settings['point_four'] ?? ''); ?>" placeholder="e.g., Integrated Secure Web Operations" 
                        class="w-full px-4 py-2.5 mt-1 text-sm bg-white border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all">
                </div>
            </div>
        </div>

        <!-- Fixed Bottom Context Save Pane -->
        <div class="bg-white border border-slate-200/60 shadow-sm rounded-xl p-4 flex items-center justify-end gap-3 sticky bottom-4 z-10">
            <button type="reset" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-800 hover:bg-slate-50 rounded-lg transition-colors">
                Discard Edits
            </button>
            <button type="submit" class="inline-flex items-center gap-2 bg-[#284128] hover:bg-[#1e301e] text-white px-5 py-2.5 rounded-lg text-sm font-medium shadow-sm transition-colors">
                <i data-lucide="check-square" class="h-4 w-4"></i>
                Publish Settings Updates
            </button>
        </div>

    </form>
</main>

<!-- Reactive Client-Side Live Preview Logic -->
<script>
function previewImage(input, previewId) {
    const parentContainer = document.getElementById('parent_' + previewId);
    const imgElement = document.getElementById(previewId);
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            imgElement.src = e.target.result;
            parentContainer.classList.remove('opacity-0', 'pointer-events-none');
            parentContainer.classList.add('opacity-100');
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function clearPreview(inputId, parentId, imgId) {
    const fileInput = document.getElementById(inputId);
    const parentContainer = document.getElementById(parentId);
    const imgElement = document.getElementById(imgId);
    
    fileInput.value = ""; // Empties file buffer execution states
    imgElement.src = "";
    parentContainer.classList.remove('opacity-100');
    parentContainer.classList.add('opacity-0', 'pointer-events-none');
}
</script>

<?php include 'footer.php'; ?>