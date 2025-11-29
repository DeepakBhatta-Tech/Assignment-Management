<?php
require_once 'session.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: /index.php");
        exit();
    }
}

function requireRole($role) {
    requireLogin();
    if ($_SESSION['role'] !== $role) {
        // Redirect to appropriate dashboard based on actual role
        switch ($_SESSION['role']) {
            case 'admin':
                header("Location: /admin/dashboard.php");
                break;
            case 'teacher':
                header("Location: /teacher/dashboard.php");
                break;
            case 'student':
                header("Location: /student/dashboard.php");
                break;
            default:
                header("Location: /index.php");
        }
        exit();
    }
}

function getCurrentUser() {
    return $_SESSION['user_id'] ?? null;
}
?>
