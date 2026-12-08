<?php
/**
 * Session handling, route protection, flash messages.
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

/** Save a one-time message. $type is 'error', 'success' or 'info'. */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/** Read the one-time message and remove it, or return null. */
function getFlash() {
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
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

/**
 * Take the page the person originally wanted, if it is safe.
 * Returns a path like '/worker/dashboard.php', or null.
 */
function pullReturnTo() {
    $url = $_SESSION['return_to'] ?? null;
    unset($_SESSION['return_to']);
    if ($url
        && strpos($url, BASE_URL . '/') === 0
        && strpos($url, '//') === false
        && strpos($url, '\\') === false
        && strpos($url, "\n") === false
        && strpos($url, "\r") === false) {
        return substr($url, strlen(BASE_URL));
    }
    return null;
}

/** Block the page unless the person is logged in. */
function requireLogin() {
    if (!isLoggedIn()) {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $_SESSION['return_to'] = $_SERVER['REQUEST_URI'];
        }
        setFlash('error', 'Please log in to continue.');
        redirect('/login.php');
    }
}

/** Block the page unless the person has one of the allowed roles. */
function requireRole(...$allowedRoles) {
    requireLogin();
    if (!in_array(currentRole(), $allowedRoles, true)) {
        setFlash('error', 'You do not have permission to open that page.');
        redirect(dashboardPath(currentRole()));
    }
}
