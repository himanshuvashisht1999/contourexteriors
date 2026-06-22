<?php
/**
 * System Logout Lifecycle Execution Engine
 * Safe Termination of Administrative Core Session Matrices
 */

// 1. Initialize session access channels connection
session_start();

// 2. Unset and purge all registered array memory storage keys
$_SESSION = array();

// 3. Destroy and invalidate the server-side runtime session trackers
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), 
        '', 
        time() - 42000,
        $params["path"], 
        $params["domain"],
        $params["secure"], 
        $params["httponly"]
    );
}

// 4. Terminate entire storage cluster session pipeline tracking
session_destroy();

// 5. Instantly clear connection header state routes back to authentication portal
header("Location: login.php");
exit();