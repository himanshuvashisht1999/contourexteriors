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
        $stmt = $pdo->prepare("SELECT choose_img1, choose_img2, choose_img3 FROM why_choose_us_settings WHERE id = 1");
        $stmt->execute();
        $current_settings = $stmt->fetch() ?: [];

        // Extract text parameters from request payload
        $section_content = $_POST['section_content'] ?? '';

        // Handle file processing optimization (Image 1)
        $choose_img1_path = $current_settings['choose_img1'] ?? '';
        if (isset($_FILES['choose_img1']) && $_FILES['choose_img1']['error'] === UPLOAD_ERR_OK) {
            $file_ext = pathinfo($_FILES['choose_img1']['name'], PATHINFO_EXTENSION);
            $new_filename = 'choose_img1_' . time() . '.' . $file_ext;
            $target_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['choose_img1']['tmp_name'], $target_path)) {
                $choose_img1_path = $target_path;
            }
        }

        // Handle file processing optimization (Image 2)
        $choose_img2_path = $current_settings['choose_img2'] ?? '';
        if (isset($_FILES['choose_img2']) && $_FILES['choose_img2']['error'] === UPLOAD_ERR_OK) {
            $file_ext = pathinfo($_FILES['choose_img2']['name'], PATHINFO_EXTENSION);
            $new_filename = 'choose_img2_' . time() . '.' . $file_ext;
            $target_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['choose_img2']['tmp_name'], $target_path)) {
                $choose_img2_path = $target_path;
            }
        }

        // Handle file processing optimization (Image 3)
        $choose_img3_path = $current_settings['choose_img3'] ?? '';
        if (isset($_FILES['choose_img3']) && $_FILES['choose_img3']['error'] === UPLOAD_ERR_OK) {
            $file_ext = pathinfo($_FILES['choose_img3']['name'], PATHINFO_EXTENSION);
            $new_filename = 'choose_img3_' . time() . '.' . $file_ext;
            $target_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['choose_img3']['tmp_name'], $target_path)) {
                $choose_img3_path = $target_path;
            }
        }

        // Perform transactional safe Single-Row Upsert query operations
        $sql = "INSERT INTO why_choose_us_settings (
                    id, section_content, choose_img1, choose_img2, choose_img3
                ) VALUES (
                    1, :content, :img1, :img2, :img3
                )
                ON DUPLICATE KEY UPDATE
                    section_content = VALUES(section_content),
                    choose_img1     = VALUES(choose_img1),
                    choose_img2     = VALUES(choose_img2),
                    choose_img3     = VALUES(choose_img3)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'content' => $section_content,
            'img1'    => $choose_img1_path,
            'img2'    => $choose_img2_path,
            'img3'    => $choose_img3_path
        ]);

        $alert_message = 'Competitive advantage frameworks synchronized successfully.';
        $alert_type = 'success';

    } catch (Exception $e) {
        $alert_message = 'Failed to execute system update profile sequence: ' . $e->getMessage();
        $alert_type = 'error';
    }
}

// 3. Query Active Configuration State for Viewports rendering
$stmt = $pdo->prepare("SELECT * FROM why_choose_us_settings WHERE id = 1");
$stmt->execute();
$settings = $stmt->fetch() ?: [];

// 4. Assemble Structural UI Templates Components
$current_page = 'why-choose-us'; // Highlights the settings section in your sidebar
include 'header.php'; 
include 'sidebar.php'; 
?>

<!-- Main Content Canvas -->
<main class="flex-1 min-w-0 overflow-y-auto bg-slate-50/50 p-6 lg:p-8">
    
    <!-- Page Header Block -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">"Why Choose Us" Section</h1>
            <p class="text-sm text-slate-500 mt-1">Manage your competitive advantages, corporate statements, and supporting visual elements.</p>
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
        
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            
            <!-- LEFT COLUMN: Core Section Copy (Takes 1/3 space on big screens) -->
            <div class="xl:col-span-1 bg-white rounded-xl border border-slate-200/60 shadow-sm overflow-hidden h-fit">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                    <div class="p-2 bg-[#284128]/10 text-[#284128] rounded-lg">
                        <i data-lucide="file-text" class="h-5 w-5"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-800">Introductory Copy</h2>
                        <p class="text-xs text-slate-400">Main copy for this section block.</p>
                    </div>
                </div>
                
                <div class="p-6">
                    <div>
                        <label for="section_content" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Main Content / Value Proposition</label>
                        <textarea id="section_content" name="section_content" rows="12" placeholder="Explain what sets your brand apart, your commitments, and why customers trust your solutions over competitors..." 
                            class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all"><?= htmlspecialchars($settings['section_content'] ?? ''); ?></textarea>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Supporting Media Grid (Takes 2/3 space on big screens) -->
            <div class="xl:col-span-2 space-y-6">
                <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                        <div class="p-2 bg-[#284128]/10 text-[#284128] rounded-lg">
                            <i data-lucide="images" class="h-5 w-5"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-slate-800">Visual Graphic Assets</h2>
                            <p class="text-xs text-slate-400">Upload up to 3 individual illustrations, feature highlights, or badges.</p>
                        </div>
                    </div>

                    <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                        
                        <!-- Image Upload Box 1 -->
                        <div class="flex flex-col">
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Asset Block 01</label>
                            <div class="mt-1 flex-1 flex justify-center px-4 pt-5 pb-6 border-2 border-slate-200 border-dashed rounded-lg hover:border-slate-300 transition-all cursor-pointer group relative bg-slate-50/20 min-h-[180px]">
                                <div class="space-y-1 text-center self-center z-10">
                                    <i data-lucide="upload-cloud" class="mx-auto h-7 w-7 text-slate-400 group-hover:text-slate-500 transition-colors"></i>
                                    <div class="flex text-xs text-slate-600 justify-center pt-1">
                                        <label for="choose_img1" class="relative cursor-pointer rounded-md font-semibold text-[#284128] hover:underline focus-within:outline-none">
                                            <span>Upload Image 1</span>
                                            <input id="choose_img1" name="choose_img1" type="file" class="sr-only" accept="image/*" onchange="previewImage(this, 'preview_choose1')">
                                        </label>
                                    </div>
                                    <p class="text-[10px] text-slate-400">Max size 3MB</p>
                                </div>
                                <!-- Thumbnail Render Overlay -->
                                <div class="absolute inset-0 w-full h-full p-1 bg-white rounded-lg opacity-0 pointer-events-none transition-opacity duration-200 overflow-hidden flex items-center justify-center <?= !empty($settings['choose_img1']) ? 'opacity-100' : '' ?>" id="parent_preview_choose1">
                                    <img id="preview_choose1" src="<?= !empty($settings['choose_img1']) ? htmlspecialchars($settings['choose_img1']) : '' ?>" class="w-full h-full object-cover rounded-md">
                                    <button type="button" onclick="clearPreview('choose_img1', 'parent_preview_choose1', 'preview_choose1')" class="absolute top-2 right-2 p-1.5 bg-rose-600 text-white rounded-md shadow-md opacity-0 group-hover:opacity-100 transition-opacity pointer-events-auto"><i data-lucide="trash-2" class="h-3 w-3"></i></button>
                                </div>
                            </div>
                        </div>

                        <!-- Image Upload Box 2 -->
                        <div class="flex flex-col">
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Asset Block 02</label>
                            <div class="mt-1 flex-1 flex justify-center px-4 pt-5 pb-6 border-2 border-slate-200 border-dashed rounded-lg hover:border-slate-300 transition-all cursor-pointer group relative bg-slate-50/20 min-h-[180px]">
                                <div class="space-y-1 text-center self-center z-10">
                                    <i data-lucide="upload-cloud" class="mx-auto h-7 w-7 text-slate-400 group-hover:text-slate-500 transition-colors"></i>
                                    <div class="flex text-xs text-slate-600 justify-center pt-1">
                                        <label for="choose_img2" class="relative cursor-pointer rounded-md font-semibold text-[#284128] hover:underline focus-within:outline-none">
                                            <span>Upload Image 2</span>
                                            <input id="choose_img2" name="choose_img2" type="file" class="sr-only" accept="image/*" onchange="previewImage(this, 'preview_choose2')">
                                        </label>
                                    </div>
                                    <p class="text-[10px] text-slate-400">Max size 3MB</p>
                                </div>
                                <!-- Thumbnail Render Overlay -->
                                <div class="absolute inset-0 w-full h-full p-1 bg-white rounded-lg opacity-0 pointer-events-none transition-opacity duration-200 overflow-hidden flex items-center justify-center <?= !empty($settings['choose_img2']) ? 'opacity-100' : '' ?>" id="parent_preview_choose2">
                                    <img id="preview_choose2" src="<?= !empty($settings['choose_img2']) ? htmlspecialchars($settings['choose_img2']) : '' ?>" class="w-full h-full object-cover rounded-md">
                                    <button type="button" onclick="clearPreview('choose_img2', 'parent_preview_choose2', 'preview_choose2')" class="absolute top-2 right-2 p-1.5 bg-rose-600 text-white rounded-md shadow-md opacity-0 group-hover:opacity-100 transition-opacity pointer-events-auto"><i data-lucide="trash-2" class="h-3 w-3"></i></button>
                                </div>
                            </div>
                        </div>

                        <!-- Image Upload Box 3 -->
                        <div class="flex flex-col">
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Asset Block 03</label>
                            <div class="mt-1 flex-1 flex justify-center px-4 pt-5 pb-6 border-2 border-slate-200 border-dashed rounded-lg hover:border-slate-300 transition-all cursor-pointer group relative bg-slate-50/20 min-h-[180px]">
                                <div class="space-y-1 text-center self-center z-10">
                                    <i data-lucide="upload-cloud" class="mx-auto h-7 w-7 text-slate-400 group-hover:text-slate-500 transition-colors"></i>
                                    <div class="flex text-xs text-slate-600 justify-center pt-1">
                                        <label for="choose_img3" class="relative cursor-pointer rounded-md font-semibold text-[#284128] hover:underline focus-within:outline-none">
                                            <span>Upload Image 3</span>
                                            <input id="choose_img3" name="choose_img3" type="file" class="sr-only" accept="image/*" onchange="previewImage(this, 'preview_choose3')">
                                        </label>
                                    </div>
                                    <p class="text-[10px] text-slate-400">Max size 3MB</p>
                                </div>
                                <!-- Thumbnail Render Overlay -->
                                <div class="absolute inset-0 w-full h-full p-1 bg-white rounded-lg opacity-0 pointer-events-none transition-opacity duration-200 overflow-hidden flex items-center justify-center <?= !empty($settings['choose_img3']) ? 'opacity-100' : '' ?>" id="parent_preview_choose3">
                                    <img id="preview_choose3" src="<?= !empty($settings['choose_img3']) ? htmlspecialchars($settings['choose_img3']) : '' ?>" class="w-full h-full object-cover rounded-md">
                                    <button type="button" onclick="clearPreview('choose_img3', 'parent_preview_choose3', 'preview_choose3')" class="absolute top-2 right-2 p-1.5 bg-rose-600 text-white rounded-md shadow-md opacity-0 group-hover:opacity-100 transition-opacity pointer-events-auto"><i data-lucide="trash-2" class="h-3 w-3"></i></button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Guidance callout box to balance the layout UI visually -->
                <div class="bg-[#284128]/5 border border-[#284128]/20 rounded-xl p-5 flex items-start gap-4">
                    <div class="text-[#284128] shrink-0 mt-0.5">
                        <i data-lucide="help-circle" class="h-5 w-5"></i>
                    </div>
                    <div class="text-sm">
                        <h4 class="font-bold text-[#284128]">Layout Architecture Best Practice</h4>
                        <p class="text-slate-600 mt-1 leading-relaxed">For a clean presentation template framework, ensure your uploaded images share a matching aspect ratio (square or circle works best for features) and clear transparent background files to avoid UI color conflicts.</p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Fixed Bottom Context Save Pane -->
        <div class="bg-white border border-slate-200/60 shadow-sm rounded-xl p-4 flex items-center justify-end gap-3 sticky bottom-4 z-10">
            <button type="reset" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-800 hover:bg-slate-50 rounded-lg transition-colors">
                Cancel Changes
            </button>
            <button type="submit" class="inline-flex items-center gap-2 bg-[#284128] hover:bg-[#1e301e] text-white px-5 py-2.5 rounded-lg text-sm font-medium shadow-sm transition-colors">
                <i data-lucide="save" class="h-4 w-4"></i>
                Save Structural View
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