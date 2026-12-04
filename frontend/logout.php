<?php
/**
 * Logout: wipes the session, then shows a confirmation on the login page.
 * @author Franca
 */
require_once __DIR__ . '/includes/auth.php';

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();

// Start a fresh session just to carry the goodbye message
session_start();
session_regenerate_id(true);
setFlash('success', 'You have been logged out.');
redirect('/login.php');
