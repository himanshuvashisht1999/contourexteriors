<?php
// 1. Initialize DB Connection Context
include 'config.php';

// Variables to hold notification state banners and editing forms data states
$alert_message = '';
$alert_type = '';
$is_editing = false;
$edit_data = [];

// 2. Inline Request Routing Processing Engine
if (isset($_GET['action'])) {
    $action = $_GET['action'];

    // Execution Core Path A: Add/Insert Record
    if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            $client_name        = $_POST['client_name'] ?? '';
            $client_designation = $_POST['client_designation'] ?? '';
            $client_message     = $_POST['client_message'] ?? '';

            if (!empty($client_name) && !empty($client_designation) && !empty($client_message)) {
                $stmt = $pdo->prepare("INSERT INTO testimonials (client_name, client_designation, client_message) VALUES (:name, :designation, :message)");
                $stmt->execute([
                    'name'        => $client_name,
                    'designation' => $client_designation,
                    'message'     => $client_message
                ]);
                $alert_message = 'Testimonial review has been registered and updated live successfully.';
                $alert_type = 'success';
            } else {
                throw new Exception('All feedback entry input fields are strictly required.');
            }
        } catch (Exception $e) {
            $alert_message = $e->getMessage();
            $alert_type = 'error';
        }
    }

    // Execution Core Path B: Update/Modify Existing Record
    if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
        try {
            $id                 = (int)$_POST['id'];
            $client_name        = $_POST['client_name'] ?? '';
            $client_designation = $_POST['client_designation'] ?? '';
            $client_message     = $_POST['client_message'] ?? '';

            if (!empty($client_name) && !empty($client_designation) && !empty($client_message)) {
                $stmt = $pdo->prepare("UPDATE testimonials SET client_name = :name, client_designation = :designation, client_message = :message WHERE id = :id");
                $stmt->execute([
                    'name'        => $client_name,
                    'designation' => $client_designation,
                    'message'     => $client_message,
                    'id'          => $id
                ]);
                $alert_message = 'Testimonial data profile updated successfully.';
                $alert_type = 'success';
            } else {
                throw new Exception('All structural update fields require valid values.');
            }
        } catch (Exception $e) {
            $alert_message = $e->getMessage();
            $alert_type = 'error';
        }
    }

    // Execution Core Path C: Remove/Delete Record
    if ($action === 'delete' && isset($_GET['id'])) {
        try {
            $testimonial_id = (int)$_GET['id'];
            $stmt = $pdo->prepare("DELETE FROM testimonials WHERE id = :id");
            $stmt->execute(['id' => $testimonial_id]);

            $alert_message = 'Review index record permanently purged from database grids.';
            $alert_type = 'success';
        } catch (Exception $e) {
            $alert_message = 'Failed to execute rows deletion script: ' . $e->getMessage();
            $alert_type = 'error';
        }
    }
}

// 3. Detect Active Inline Modification Request
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM testimonials WHERE id = :id");
    $stmt->execute(['id' => $edit_id]);
    $fetched_edit = $stmt->fetch();
    if ($fetched_edit) {
        $is_editing = true;
        $edit_data = $fetched_edit;
    }
}

// 4. Gather All Active Testimonials Collections
$stmt = $pdo->prepare("SELECT * FROM testimonials ORDER BY id DESC");
$stmt->execute();
$all_testimonials = $stmt->fetchAll();

// 5. Assemble Structural UI Templates Components
$current_page = 'testimonials'; // Highlights your active navigation marker within the left sidebar panel
include 'header.php'; 
include 'sidebar.php'; 
?>

<!-- Main Content Canvas -->
<main class="flex-1 min-w-0 overflow-y-auto bg-slate-50/50 p-6 lg:p-8">
    
    <!-- Page Header Block -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Client Testimonials Registry</h1>
            <p class="text-sm text-slate-500 mt-1">Supervise and curate recommendations, user reviews, and public validation notes.</p>
        </div>
    </div>

    <!-- Active Operational Feedback Notification System -->
    <?php if (!empty($alert_message)): ?>
        <div class="mb-6 p-4 rounded-xl border flex items-center gap-3 <?= $alert_type === 'success' ? 'bg-emerald-50 border-emerald-200/60 text-emerald-800' : 'bg-rose-50 border-rose-200/60 text-rose-800' ?>">
            <i data-lucide="<?= $alert_type === 'success' ? 'check-circle' : 'alert-triangle' ?>" class="h-5 w-5 shrink-0"></i>
            <p class="text-sm font-medium"><?= htmlspecialchars($alert_message); ?></p>
        </div>
    <?php endif; ?>

    <!-- UPPER CONTAINER: Feedback Additions / Modifications Console Engine -->
    <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm overflow-hidden mb-8">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-[#284128]/10 text-[#284128] rounded-lg">
                    <i data-lucide="<?= $is_editing ? 'edit-3' : 'message-square-plus' ?>" class="h-5 w-5"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-800"><?= $is_editing ? 'Modify Testimonial Staging Card' : 'Add New Review Node' ?></h2>
                    <p class="text-xs text-slate-400"><?= $is_editing ? 'Update parameters for target entry record.' : 'Introduce an authenticated user profile review module item to your index layout.' ?></p>
                </div>
            </div>
            <?php if ($is_editing): ?>
                <a href="testimonials.php" class="text-xs font-semibold text-rose-600 hover:underline flex items-center gap-1">
                    <i data-lucide="x" class="h-3 w-3"></i> Cancel Edit Mode
                </a>
            <?php endif; ?>
        </div>

        <!-- Submission Node Execution Form Component -->
        <form action="testimonials.php?action=<?= $is_editing ? 'update' : 'create' ?>" method="POST" class="p-6 space-y-5">
            <?php if ($is_editing): ?>
                <input type="hidden" name="id" value="<?= (int)$edit_data['id']; ?>">
            <?php endif; ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Client Profiling Identity Title Name Field -->
                <div>
                    <label for="client_name" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Reviewer Full Name</label>
                    <div class="relative mt-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="user" class="h-4 w-4 text-slate-400"></i>
                        </div>
                        <input type="text" id="client_name" name="client_name" required 
                            value="<?= htmlspecialchars($edit_data['client_name'] ?? ''); ?>" placeholder="e.g., Jane Doe" 
                            class="w-full pl-10 pr-4 py-2.5 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all">
                    </div>
                </div>

                <!-- Client Professional Designation Context Placement Field -->
                <div>
                    <label for="client_designation" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Corporate Designation / Sub-Label</label>
                    <div class="relative mt-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="briefcase" class="h-4 w-4 text-slate-400"></i>
                        </div>
                        <input type="text" id="client_designation" name="client_designation" required 
                            value="<?= htmlspecialchars($edit_data['client_designation'] ?? ''); ?>" placeholder="e.g., Operations Director at FinTech Corp" 
                            class="w-full pl-10 pr-4 py-2.5 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all">
                    </div>
                </div>
            </div>

            <!-- Client Recommendation Text Content Textarea -->
            <div>
                <label for="client_message" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Feedback Quotation Narrative Copy (Message)</label>
                <textarea id="client_message" name="client_message" required rows="3" placeholder="Enter the exact testimonial content statement that verifies your product excellence..." 
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-[#284128] focus:ring-2 focus:ring-[#284128]/10 transition-all"><?= htmlspecialchars($edit_data['client_message'] ?? ''); ?></textarea>
            </div>

            <!-- Execution Action Node Trigger -->
            <div class="flex justify-end pt-2">
                <button type="submit" class="inline-flex items-center gap-2 bg-[#284128] hover:bg-[#1e301e] text-white px-5 py-2.5 rounded-lg text-sm font-medium shadow-sm transition-colors">
                    <i data-lucide="<?= $is_editing ? 'save' : 'check-circle-2' ?>" class="h-4 w-4"></i>
                    <?= $is_editing ? 'Update Testimonial' : 'Publish Testimonial' ?>
                </button>
            </div>
        </form>
    </div>

    <!-- LOWER CONTAINER: Modular Data Repository Display -->
    <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/20">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Indexed Testimonials Index</h3>
                <p class="text-xs text-slate-400 mt-0.5">Comprehensive tabular overview mapping published records and corporate metadata logs.</p>
            </div>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-[#284128]/10 text-[#284128]">
                <?= count($all_testimonials); ?> Active Rows
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-100 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="px-6 py-4 w-52">Reviewer Profile</th>
                        <th class="px-6 py-4">Feedback Quote Snippet</th>
                        <th class="px-6 py-4 w-36">System Registry ID</th>
                        <th class="px-6 py-4 text-right w-48">Operational Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                    
                    <?php if (count($all_testimonials) === 0): ?>
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-slate-400">
                                <i data-lucide="database" class="h-8 w-8 mx-auto mb-2 opacity-50"></i>
                                No testimonials or recommendations found inside database storage tables.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($all_testimonials as $row): ?>
                            <tr class="hover:bg-slate-50/40 transition-colors <?= ($is_editing && (int)$edit_data['id'] === (int)$row['id']) ? 'bg-amber-50/40 hover:bg-amber-50/60' : '' ?>">
                                <td class="px-6 py-4 vertical-align-top">
                                    <div class="font-bold text-slate-900"><?= htmlspecialchars($row['client_name']); ?></div>
                                    <div class="text-xs text-slate-400 mt-0.5"><?= htmlspecialchars($row['client_designation']); ?></div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-slate-600 line-clamp-2 max-w-xl">"<?= htmlspecialchars($row['client_message']); ?>"</p>
                                </td>
                                <td class="px-6 py-4 text-xs font-mono text-slate-400">
                                    #TST-<?= sprintf('%04d', $row['id']); ?>
                                </td>
                                <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                    <a href="testimonials.php?edit=<?= $row['id']; ?>" class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-md border border-slate-200 transition-colors">
                                        <i data-lucide="edit-2" class="h-3 w-3"></i>
                                        Modify
                                    </a>
                                    <a href="testimonials.php?action=delete&id=<?= $row['id']; ?>" 
                                       onclick="return confirm('Purge this reviewer feedback profile completely from system tables?');" 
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
    </div>
</main>

<?php include 'footer.php'; ?>