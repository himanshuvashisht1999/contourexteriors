<?php
// 1. Initialize System Session & DB Connections
session_start();
include 'config.php';

// Variables to hold validation feedback statements
$alert_message = '';
$alert_type = '';

// Redirect out of authentication portal if session token is already alive
if (isset($_SESSION['admin_logged_in'])) {
    header("Location: hero-section.php");
    exit();
}

// 2. Process Post Authentication Request Lifecycle Engine
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['auth_action'])) {
    $action = $_POST['auth_action'];
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Login Verification Engine
    if ($action === 'login') {
        try {
            if (empty($username) || empty($password)) {
                throw new Exception('Please enter your operational access credentials.');
            }

            $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = :user");
            $stmt->execute(['user' => $username]);
            $admin = $stmt->fetch();

            // Perform cryptographic string equality matching evaluations
            if ($admin && password_verify($password, $admin['password'])) {
                // Initialize session state records flags map instances
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_user'] = $admin['username'];

                header("Location: hero-section.php");
                exit();
            } else {
                throw new Exception('The username or authentication token passphrase matches no record.');
            }

        } catch (Exception $e) {
            $alert_message = $e->getMessage();
            $alert_type = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Control Center</title>
    <!-- Tailwind CSS CDN Engine Layout -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Inter Type Framework Link -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Lucide Icons Vector Framework Engine -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="h-full flex flex-col justify-center items-center px-4 relative overflow-hidden bg-gradient-to-tr from-slate-100 via-slate-50 to-emerald-50/30">

    <!-- Premium Abstract Subtle Light Background Accent Blobs -->
    <div class="absolute w-[500px] h-[500px] rounded-full bg-[#284128]/5 blur-3xl -top-20 -left-20 pointer-events-none"></div>
    <div class="absolute w-[500px] h-[500px] rounded-full bg-slate-200/50 blur-3xl -bottom-20 -right-20 pointer-events-none"></div>

    <div class="w-full max-w-md z-10 space-y-6">
        
        <!-- Authentication Card Container Interface Layer -->
        <div class="bg-white/80 backdrop-blur-md border border-slate-200/80 rounded-2xl shadow-xl shadow-slate-200/50 p-8 space-y-6">
            
            <!-- Brand Identity Display Panel Header Inside Card for Compact Elegance -->
            <div class="text-center space-y-3 pb-2">
                <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-[#284128] text-white shadow-lg shadow-[#284128]/20 border border-[#3e633e]/10">
                    <i data-lucide="shield-check" class="h-5 w-5"></i>
                </div>
                <div class="space-y-1">
                    <h1 class="text-xl font-bold tracking-tight text-slate-900">SpaceAgile Management</h1>
                    <p class="text-xs text-slate-500">Secure operator authorization gateway pipeline.</p>
                </div>
            </div>

            <!-- Dynamic Feedback Notification Stream -->
            <?php if (!empty($alert_message)): ?>
                <div class="p-3.5 rounded-xl border text-xs flex items-start gap-2.5 bg-rose-50 border-rose-200 text-rose-800 animate-fadeIn">
                    <i data-lucide="shield-alert" class="h-4 w-4 shrink-0 mt-0.5 text-rose-600"></i>
                    <p class="font-medium leading-relaxed"><?= htmlspecialchars($alert_message); ?></p>
                </div>
            <?php endif; ?>

            <!-- Global Form Component -->
            <form action="" method="POST" class="space-y-5">
                <!-- Hidden action field flags -->
                <input type="hidden" id="auth_action" name="auth_action" value="login">

                <!-- Username block field -->
                <div class="space-y-1.5">
                    <label for="username" class="text-[11px] font-bold tracking-wider text-slate-500 uppercase">System Alias Identity</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="user" class="h-4 w-4"></i>
                        </div>
                        <input type="text" id="username" name="username" required placeholder="Enter administrative alias..." 
                            class="w-full pl-10 pr-4 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-slate-900 text-sm placeholder-slate-400 focus:outline-none focus:border-[#284128] focus:ring-4 focus:ring-[#284128]/5 focus:bg-white transition-all">
                    </div>
                </div>

                <!-- Password block field -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label for="password" class="text-[11px] font-bold tracking-wider text-slate-500 uppercase">Access Passphrase</label>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="lock-keyhole" class="h-4 w-4"></i>
                        </div>
                        <input type="password" id="password" name="password" required placeholder="••••••••" 
                            class="w-full pl-10 pr-4 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-slate-900 text-sm placeholder-slate-400 focus:outline-none focus:border-[#284128] focus:ring-4 focus:ring-[#284128]/5 focus:bg-white transition-all">
                    </div>
                </div>

                <!-- Submission Execution Node Trigger Callout -->
                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-[#284128] hover:bg-[#1e301e] text-white py-2.5 rounded-xl text-sm font-semibold shadow-md shadow-[#284128]/10 hover:shadow-lg transition-all border border-[#3e633e]/20 mt-2">
                    <i data-lucide="fingerprint" class="h-4 w-4"></i>
                    <span>Authenticate Gateway</span>
                </button>
            </form>
        </div>

        <!-- System Architecture Identity Disclaimer Signature Footer -->
        <p class="text-center text-[10px] text-slate-400 tracking-wide font-medium">&copy; <?= date('Y'); ?> SpaceAgile Infrastructure Matrix. Secured Layer Pipeline Operations.</p>
    </div>

    <script>
        // Init vector scripts icons render cycles
        lucide.createIcons();
    </script>
</body>
</html>