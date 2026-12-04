<?php
/**
 * Session handling and route protection.
 * Include this file at the top of any page that needs login or a role.
 * @author Franca
 */

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Folder name of the project inside htdocs
define('BASE_URL', '/NsaanoDwumaLink-Group11');

/** Escape text before printing it in HTML. */
function e($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

/** Send the browser to another page and stop. */
function redirect($path) {
    header('Location: ' . BASE_URL . $path);
    exit;
}

/** True if someone is logged in. */
function isLoggedIn() {
    return !empty($_SESSION['user_id']);
}

/** The logged-in user's role, or null. */
function currentRole() {
    return $_SESSION['role'] ?? null;
}

/** The dashboard page for each role. */
function dashboardPath($role) {
    switch ($role) {
        case 'admin':  return '/admin/dashboard.php';
        case 'worker': return '/worker/dashboard.php';
        default:       return '/customer/dashboard.php';
    }
}

/** Block the page unless the person is logged in. */
function requireLogin() {
    if (!isLoggedIn()) {
        redirect('/login.php');
    }
}

/** Block the page unless the person has one of the allowed roles. */
function requireRole(...$allowedRoles) {
    requireLogin();
    if (!in_array(currentRole(), $allowedRoles, true)) {
        redirect(dashboardPath(currentRole()));
    }
}
