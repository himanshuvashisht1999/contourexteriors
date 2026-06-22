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

        // Fetch current active image path from database first to use as fallback
        $stmt = $pdo->prepare("SELECT faq_image FROM faq_settings WHERE id = 1");
        $stmt->execute();
        $current_settings = $stmt->fetch() ?: [];

        // Extract text strings and fields parameters safely
        $faq_content = $_POST['faq_content'] ?? '';
        $question1   = $_POST['question1'] ?? '';
        $answer1     = $_POST['answer1'] ?? '';
        $question2   = $_POST['question2'] ?? '';
        $answer2     = $_POST['answer2'] ?? '';
        $question3   = $_POST['question3'] ?? '';
        $answer3     = $_POST['answer3'] ?? '';
        $question4   = $_POST['question4'] ?? '';
        $answer4     = $_POST['answer4'] ?? '';
        $question5   = $_POST['question5'] ?? '';
        $answer5     = $_POST['answer5'] ?? '';

        // Handle file processing validation optimization (FAQ Graphic Image)
        $faq_image_path = $current_settings['faq_image'] ?? '';
        if (isset($_FILES['faq_image']) && $_FILES['faq_image']['error'] === UPLOAD_ERR_OK) {
            $file_ext = pathinfo($_FILES['faq_image']['name'], PATHINFO_EXTENSION);
            $new_filename = 'faq_layout_' . time() . '.' . $file_ext;
            $target_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['faq_image']['tmp_name'], $target_path)) {
                $faq_image_path = $target_path;
            }
        }

        // Perform transactional safe Single-Row Upsert query operations
        $sql = "INSERT INTO faq_settings (
                    id, faq_content, faq_image,
                    question1, answer1, question2, answer2,
                    question3, answer3, question4, answer4, question5, answer5
                ) VALUES (
                    1, :content, :img,
                    :q1, :a1, :q2, :a2,
                    :q3, :a3, :q4, :a4, :q5, :a5
                )
                ON DUPLICATE KEY UPDATE
                    faq_content = VALUES(faq_content),
                    faq_image   = VALUES(faq_image),
                    question1   = VALUES(question1),
                    answer1     = VALUES(answer1),
                    question2   = VALUES(question2),
                    answer2     = VALUES(answer2),
                    question3   = VALUES(question3),
                    answer3     = VALUES(answer3),
                    question4   = VALUES(question4),
                    answer4     = VALUES(answer4),
                    question5   = VALUES(question5),
                    answer5     = VALUES(answer5)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'content' => $faq_content,
            'img'     => $faq_image_path,
            'q1'      => $question1,
            'a1'      => $answer1,
            'q2'      => $question2,
            'a2'      => $answer2,
            'q3'      => $question3,
            'a3'      => $answer3,
            'q4'      => $question4,
            'a4'      => $answer4,
            'q5'      => $question5,
            'a5'      => $answer5
        ]);

        $alert_message = 'Knowledge base matrix values committed successfully.';
        $alert_type = 'success';

    } catch (Exception $e) {
        $alert_message = 'Failed to execute data sync operation sequence: ' . $e->getMessage();
        $alert_type = 'error';
    }
}

// 3. Query Active Configuration State for Viewports rendering
$stmt = $pdo->prepare("SELECT * FROM faq_settings WHERE id = 1");
$stmt->execute();
$settings = $stmt->fetch() ?: [];

// 4. Assemble Structural UI Templates Components
$current_page = 'faqs'; // Highlights the active section in your left sidebar
include 'header.php'; 
include 'sidebar.php'; 
?>

<!-- Main Content Canvas -->
<main class="flex-1 min-w-0 overflow-y-auto bg-slate-50/50 p-6 lg:p-8">
    
    <!-- Page Header Block -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">FAQ Section Management</h1>
            <p class="text-sm text-slate-500 mt-1">Configure user-facing accordion panels, descriptive copy blocks, and context visual assets.</p>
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
            
            <!-- LEFT WORKSPACE Panel: Branding Assets (1/3 Width) -->
            <div class="xl:col-span-1 space-y-6">
                <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                        <div class="p-2 bg-[#284128]/10 text-[#284128] rounded-lg">
                            <i data-lucide="sliders" class="h-5 w-5"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-slate-800">Layout Canvas Meta</h2>
                            <p class="text-xs text-slate-400">Context properties for the page block.</p>
                        </div>
                    </div>
                    
                    <div class="p-6 space-y-5">
                        <!-- Descriptive Context Copy Field -->
                        <div>
                            <label for="faq_content" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Section Introduction Content</label>
                            <textarea id="faq_content" name="faq_content" rows="5" placeholder="Have questions about our deployment infrastructure? Find instant architectural answers compiled by our operations core below..." 
                                class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all resize-none"><?= htmlspecialchars($settings['faq_content'] ?? ''); ?></textarea>
                        </div>

                        <!-- FAQ Sidebar Graphics Asset File Input -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Section Descriptive Image</label>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-slate-200 border-dashed rounded-lg hover:border-slate-300 transition-colors cursor-pointer group relative bg-slate-50/20">
                                <div class="space-y-1 text-center">
                                    <i data-lucide="image" class="mx-auto h-7 w-7 text-slate-400 group-hover:text-slate-500 transition-colors"></i>
                                    <div class="flex text-xs text-slate-600 justify-center pt-1">
                                        <label for="faq_image" class="relative cursor-pointer rounded-md font-semibold text-[#284128] hover:underline focus-within:outline-none">
                                            <span>Upload display graphic</span>
                                            <input id="faq_image" name="faq_image" type="file" class="sr-only" accept="image/*">
                                        </label>
                                    </div>
                                    <p class="text-[10px] text-slate-400">PNG, SVG or WebP up to 4MB</p>
                                    
                                    <?php if (!empty($settings['faq_image'])): ?>
                                        <div class="mt-2 inline-flex items-center gap-1 px-2 py-0.5 rounded bg-[#284128]/10 text-[#284128] text-[10px] font-medium">
                                            <i data-lucide="check" class="h-2.5 w-2.5"></i> Graphic Staged
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT WORKSPACE Panel: Structured Accordions Matrix (2/3 Width) -->
            <div class="xl:col-span-2 space-y-6">
                <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                        <div class="p-2 bg-[#284128]/10 text-[#284128] rounded-lg">
                            <i data-lucide="help-circle" class="h-5 w-5"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-slate-800">Accordion Node Blocks</h2>
                            <p class="text-xs text-slate-400">Configure your target user interaction knowledge matrix nodes.</p>
                        </div>
                    </div>

                    <!-- Accordion Nodes Iteration Container -->
                    <div class="p-6 space-y-6 divide-y divide-slate-100">
                        
                        <!-- ITEM NODE 1 -->
                        <div class="space-y-4 pt-0">
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#284128] tracking-wide bg-[#284128]/5 px-2.5 py-1 rounded-md">
                                <i data-lucide="help-circle" class="h-3.5 w-3.5"></i> FAQ Item 01
                            </span>
                            <div class="grid grid-cols-1 gap-4">
                                <input type="text" name="question1" value="<?= htmlspecialchars($settings['question1'] ?? ''); ?>" placeholder="Enter Question 1 Statement..." 
                                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-lg font-medium focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all bg-slate-50/30">
                                <textarea name="answer1" rows="2" placeholder="Provide resolved informational answers content description context for node 1..." 
                                    class="w-full px-4 py-2.5 text-sm border border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all resize-none"><?= htmlspecialchars($settings['answer1'] ?? ''); ?></textarea>
                            </div>
                        </div>

                        <!-- ITEM NODE 2 -->
                        <div class="space-y-4 pt-6">
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#284128] tracking-wide bg-[#284128]/5 px-2.5 py-1 rounded-md">
                                <i data-lucide="help-circle" class="h-3.5 w-3.5"></i> FAQ Item 02
                            </span>
                            <div class="grid grid-cols-1 gap-4">
                                <input type="text" name="question2" value="<?= htmlspecialchars($settings['question2'] ?? ''); ?>" placeholder="Enter Question 2 Statement..." 
                                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-lg font-medium focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all bg-slate-50/30">
                                <textarea name="answer2" rows="2" placeholder="Provide resolved informational answers content description context for node 2..." 
                                    class="w-full px-4 py-2.5 text-sm border border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all resize-none"><?= htmlspecialchars($settings['answer2'] ?? ''); ?></textarea>
                            </div>
                        </div>

                        <!-- ITEM NODE 3 -->
                        <div class="space-y-4 pt-6">
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#284128] tracking-wide bg-[#284128]/5 px-2.5 py-1 rounded-md">
                                <i data-lucide="help-circle" class="h-3.5 w-3.5"></i> FAQ Item 03
                            </span>
                            <div class="grid grid-cols-1 gap-4">
                                <input type="text" name="question3" value="<?= htmlspecialchars($settings['question3'] ?? ''); ?>" placeholder="Enter Question 3 Statement..." 
                                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-lg font-medium focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all bg-slate-50/30">
                                <textarea name="answer3" rows="2" placeholder="Provide resolved informational answers content description context for node 3..." 
                                    class="w-full px-4 py-2.5 text-sm border border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all resize-none"><?= htmlspecialchars($settings['answer3'] ?? ''); ?></textarea>
                            </div>
                        </div>

                        <!-- ITEM NODE 4 -->
                        <div class="space-y-4 pt-6">
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#284128] tracking-wide bg-[#284128]/5 px-2.5 py-1 rounded-md">
                                <i data-lucide="help-circle" class="h-3.5 w-3.5"></i> FAQ Item 04
                            </span>
                            <div class="grid grid-cols-1 gap-4">
                                <input type="text" name="question4" value="<?= htmlspecialchars($settings['question4'] ?? ''); ?>" placeholder="Enter Question 4 Statement..." 
                                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-lg font-medium focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all bg-slate-50/30">
                                <textarea name="answer4" rows="2" placeholder="Provide resolved informational answers content description context for node 4..." 
                                    class="w-full px-4 py-2.5 text-sm border border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all resize-none"><?= htmlspecialchars($settings['answer4'] ?? ''); ?></textarea>
                            </div>
                        </div>

                        <!-- ITEM NODE 5 -->
                        <div class="space-y-4 pt-6">
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#284128] tracking-wide bg-[#284128]/5 px-2.5 py-1 rounded-md">
                                <i data-lucide="help-circle" class="h-3.5 w-3.5"></i> FAQ Item 05
                            </span>
                            <div class="grid grid-cols-1 gap-4">
                                <input type="text" name="question5" value="<?= htmlspecialchars($settings['question5'] ?? ''); ?>" placeholder="Enter Question 5 Statement..." 
                                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-lg font-medium focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all bg-slate-50/30">
                                <textarea name="answer5" rows="2" placeholder="Provide resolved informational answers content description context for node 5..." 
                                    class="w-full px-4 py-2.5 text-sm border border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all resize-none"><?= htmlspecialchars($settings['answer5'] ?? ''); ?></textarea>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        <!-- Fixed Bottom Context Save Pane Wrapper -->
        <div class="bg-white border border-slate-200/60 shadow-sm rounded-xl p-4 flex items-center justify-end gap-3 sticky bottom-4 z-10">
            <button type="reset" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-800 hover:bg-slate-50 rounded-lg transition-colors">
                Reset Matrix Elements
            </button>
            <button type="submit" class="inline-flex items-center gap-2 bg-[#284128] hover:bg-[#1e301e] text-white px-5 py-2.5 rounded-lg text-sm font-medium shadow-sm transition-colors">
                <i data-lucide="save" class="h-4 w-4"></i>
                Commit Knowledge Base
            </button>
        </div>

    </form>
</main>

<?php include 'footer.php'; ?>