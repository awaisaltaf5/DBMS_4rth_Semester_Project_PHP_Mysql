<?php
// functions.php
function is_logged_in() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

function require_login($role = null) {
    if (!is_logged_in()) {
        header('Location: index.php');
        exit;
    }
    if ($role !== null && $_SESSION['role'] !== $role) {
        if ($role === 'admin' && $_SESSION['role'] === 'super_admin') {
            // Allow super admin to access admin pages
            return;
        }
        // simple access control
        header('Location: index.php');
        exit;
    }
}

function esc($v) {
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}
?>
