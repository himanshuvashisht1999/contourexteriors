<?php
// Initialize session channels safely if not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. If already authenticated -> redirect to the dashboard/hero page
if (isset($_SESSION['admin_logged_in'])) {
    header("Location: hero-section.php");
    exit();
} 

// 2. If not authenticated -> lock access and force login gateway redirect
else {
    header("Location: login.php");
    exit();
}
?>