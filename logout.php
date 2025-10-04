<?php
session_start();

// Destroy all session variables
$_SESSION = array();

// If using cookies for sessions, delete the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy the session completely
session_destroy();

// Redirect to login page
echo "<script>alert('You have been logged out successfully!'); window.location.href='index.php';</script>";
exit();
?>
