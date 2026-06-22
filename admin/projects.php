<?php
// 1. Initialize DB Connection Context
include 'config.php';

// Variables to hold notification state banners
$alert_message = '';
$alert_type = '';

// 2. Inline Request Routing Processing Engine
if (isset($_GET['action'])) {
    $action = $_GET['action'];

    // Execution Core Path A: Add/Insert Record
    if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            $project_title = $_POST['project_title'] ?? '';
            $project_image_path = '';

            if (isset($_FILES['project_image']) && $_FILES['project_image']['error'] === UPLOAD_ERR_OK) {
                $file_ext = pathinfo($_FILES['project_image']['name'], PATHINFO_EXTENSION);
                $new_filename = 'project_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
                $target_path = $upload_dir . $new_filename;
                
                if (move_uploaded_file($_FILES['project_image']['tmp_name'], $target_path)) {
                    $project_image_path = $target_path;
                }
            }

            if (!empty($project_title) && !empty($project_image_path)) {
                $stmt = $pdo->prepare("INSERT INTO projects (project_title, project_image) VALUES (:title, :image)");
                $stmt->execute([
                    'title' => $project_title,
                    'image' => $project_image_path
                ]);
                $alert_message = 'Project record successfully cataloged and deployed live.';
                $alert_type = 'success';
            } else {
                throw new Exception('Missing structural requirements. Please make sure title and image files are valid.');
            }
        } catch (Exception $e) {
            $alert_message = $e->getMessage();
            $alert_type = 'error';
        }
    }

    // Execution Core Path B: Remove/Delete Record
    if ($action === 'delete' && isset($_GET['id'])) {
        try {
            $project_id = (int)$_GET['id'];

            // Query file location path mapping from index to clear server space storage
            $stmt = $pdo->prepare("SELECT project_image FROM projects WHERE id = :id");
            $stmt->execute(['id' => $project_id]);
            $record = $stmt->fetch();

            if ($record) {
                if (file_exists($record['project_image'])) {
                    unlink($record['project_image']); // Unlinks physical assets on disk storage
                }

                $delete_stmt = $pdo->prepare("DELETE FROM projects WHERE id = :id");
                $delete_stmt->execute(['id' => $project_id]);

                $alert_message = 'Project row identity safely purged from cluster records index.';
                $alert_type = 'success';
            }
        } catch (Exception $e) {
            $alert_message = 'Failed to execute item purge sequence: ' . $e->getMessage();
            $alert_type = 'error';
        }
    }
}

// 3. Gather Active Records Collections from DB
$stmt = $pdo->prepare("SELECT * FROM projects ORDER BY id DESC");
$stmt->execute();
$all_projects = $stmt->fetchAll();

// 4. Assemble Structural UI Templates Components
$current_page = 'projects'; // Highlights the Projects element inside your left sidebar
include 'header.php'; 
include 'sidebar.php'; 
?>

<!-- Main Content Canvas -->
<main class="flex-1 min-w-0 overflow-y-auto bg-slate-50/50 p-6 lg:p-8">
    
    <!-- Page Header Block -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Project Portfolio Registry</h1>
            <p class="text-sm text-slate-500 mt-1">Publish new case studies and supervise existing live platform records.</p>
        </div>
    </div>

    <!-- Active Operational Feedback Notification System -->
    <?php if (!empty($alert_message)): ?>
        <div class="mb-6 p-4 rounded-xl border flex items-center gap-3 <?= $alert_type === 'success' ? 'bg-emerald-50 border-emerald-200/60 text-emerald-800' : 'bg-rose-50 border-rose-200/60 text-rose-800' ?>">
            <i data-lucide="<?= $alert_type === 'success' ? 'check-circle' : 'alert-triangle' ?>" class="h-5 w-5 shrink-0"></i>
            <p class="text-sm font-medium"><?= htmlspecialchars($alert_message); ?></p>
        </div>
    <?php endif; ?>

    <!-- UPPER CONTAINER: Creative Addition Engine -->
    <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm overflow-hidden mb-8">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
            <div class="p-2 bg-[#284128]/10 text-[#284128] rounded-lg">
                <i data-lucide="folder-plus" class="h-5 w-5"></i>
            </div>
            <div>
                <h2 class="text-base font-bold text-slate-800">Add New Portfolio Record</h2>
                <p class="text-xs text-slate-400">Introduce a fresh project assignment showcase node to the public layout.</p>
            </div>
        </div>

        <form action="projects.php?action=create" method="POST" enctype="multipart/form-data" class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
            <!-- Project Title Field Block -->
            <div class="md:col-span-1">
                <label for="project_title" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Project Display Title</label>
                <input type="text" id="project_title" name="project_title" required placeholder="e.g., Luxury Gold E-Commerce" 
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all">
            </div>

            <!-- Media Asset Field Upload Wrapper -->
            <div class="md:col-span-1">
                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Cover Display Showcase Image</label>
                <div class="relative flex items-center justify-center w-full h-[42px] border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors px-4 cursor-pointer group">
                    <label for="project_image" class="w-full flex items-center justify-between text-sm text-slate-600 cursor-pointer font-medium">
                        <span class="flex items-center gap-2 text-slate-500 group-hover:text-slate-700">
                            <i data-lucide="image" class="h-4 w-4 text-slate-400"></i>
                            Select cover file...
                        </span>
                        <span class="text-xs text-[#284128] underline font-semibold">Browse</span>
                        <input id="project_image" name="project_image" type="file" required class="sr-only" accept="image/*">
                    </label>
                </div>
            </div>

            <!-- Context Submit Execution Node -->
            <div class="md:col-span-1">
                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-[#284128] hover:bg-[#1e301e] text-white px-5 py-2.5 h-[42px] rounded-lg text-sm font-medium shadow-sm transition-colors">
                    <i data-lucide="plus-circle" class="h-4 w-4"></i>
                    Deploy Project Asset
                </button>
            </div>
        </form>
    </div>

    <!-- LOWER CONTAINER: Data View Repository Listing -->
    <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/20">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Active Architecture Index</h3>
                <p class="text-xs text-slate-400 mt-0.5">Comprehensive tabular registry view index matching database items.</p>
            </div>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-[#284128]/10 text-[#284128]">
                <?= count($all_projects); ?> Active Rows
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-100 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="px-6 py-4 w-24">Visual Thumbnail</th>
                        <th class="px-6 py-4">Structural Identity Title</th>
                        <th class="px-6 py-4">System ID</th>
                        <th class="px-6 py-4">Publish Timestamp</th>
                        <th class="px-6 py-4 text-right">Operational Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                    
                    <?php if (count($all_projects) === 0): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-400">
                                <i data-lucide="info" class="h-8 w-8 mx-auto mb-2 opacity-50"></i>
                                No portfolio projects found inside database repository index cluster.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($all_projects as $project): ?>
                            <tr class="hover:bg-slate-50/40 transition-colors">
                                <td class="px-6 py-3.5">
                                    <div class="h-10 w-16 rounded-md bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center">
                                        <?php if (!empty($project['project_image']) && file_exists($project['project_image'])): ?>
                                            <img src="<?= htmlspecialchars($project['project_image']); ?>" class="w-full h-full object-cover">
                                        <?php else: ?>
                                            <i data-lucide="file-image" class="h-4 w-4 text-slate-300"></i>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-3.5 font-semibold text-slate-900"><?= htmlspecialchars($project['project_title']); ?></td>
                                <td class="px-6 py-3.5 text-xs font-mono text-slate-400">#PRJ-<?= sprintf('%04d', $project['id']); ?></td>
                                <td class="px-6 py-3.5 text-slate-500"><?= date('F d, Y', strtotime($project['created_at'])); ?></td>
                                <td class="px-6 py-3.5 text-right">
                                    <a href="projects.php?action=delete&id=<?= $project['id']; ?>" 
                                       onclick="return confirm('Are you certain you want to purge this portfolio entry completely from disk space?');" 
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-100 rounded-md transition-colors">
                                        <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                        Purge
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>

                </tbody>
            </table>
        </div>
        
        <!-- Tabular Navigation Pagination block for professional tracking aesthetics -->
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/30 flex items-center justify-between text-xs text-slate-500">
            <span>Showing <?= count($all_projects); ?> instance results</span>
            <div class="flex gap-2">
                <button disabled class="px-3 py-1.5 border border-slate-200 rounded bg-white text-slate-300 cursor-not-allowed">Previous</button>
                <button disabled class="px-3 py-1.5 border border-slate-200 rounded bg-white text-slate-300 cursor-not-allowed">Next</button>
            </div>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>