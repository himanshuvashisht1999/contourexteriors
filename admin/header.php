<?php
// Establish session initialization if it hasn't already been created by a parent wrapper
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inspect current script runtime filename path
$current_script = basename($_SERVER['SCRIPT_NAME']);

// Protect against cyclic redirection traps by Whitelisting the login page
if (!isset($_SESSION['admin_logged_in']) && $current_script !== 'login.php') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50/50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Inter Font for clean typography -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Lucide Icons Development Script -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="h-full text-slate-900 antialiased flex flex-col">

    <!-- Top Navbar -->
    <header class="fixed top-0 z-40 w-full bg-white/80 backdrop-blur-md border-b border-slate-200/80 h-16 flex items-center justify-between px-6">
        <!-- Left: Search Bar -->
        <div class="flex items-center gap-4 w-96">
            <div class="relative w-full">
                <i data-lucide="search" class="absolute left-3 top-2.5 h-4 w-4 text-slate-400"></i>
                <input type="text" placeholder="Search dashboard..." class="w-full pl-10 pr-4 py-2 text-sm bg-slate-100/80 border border-transparent rounded-lg focus:outline-none focus:border-slate-300 focus:bg-white transition-all">
            </div>
        </div>

        <!-- Right: Actions & Profile -->
        <div class="flex items-center gap-4">
            <button class="relative p-2 text-slate-500 hover:text-slate-700 hover:bg-slate-100 rounded-lg transition-colors">
                <i data-lucide="bell" class="h-5 w-5"></i>
                <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-emerald-500 rounded-full"></span>
            </button>
            
            <div class="h-8 w-px bg-slate-200"></div>
            
            <div class="flex items-center gap-3 pl-2">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-semibold text-slate-700">SpaceAgile Technology</p>
                    <p class="text-xs text-slate-400">Administrator</p>
                </div>
                <div class="h-9 w-9 rounded-full bg-slate-200 flex items-center justify-center text-sm font-semibold text-slate-700 border border-slate-300/50">
                    SA
                </div>
            </div>
        </div>
    </header>

    <div class="flex flex-1 pt-16 h-full">