<?php
require_once '../config/config.php';
session_start();

// Log activity before destroying session
if (isset($_SESSION['user_id'])) {
    logActivity('LOGOUT', 'Cierre de sesión');
}

// Destroy session
session_destroy();

// Clear remember me cookies
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/');
    setcookie('remember_email', '', time() - 3600, '/');
}

// Redirect to login
redirect(APP_URL . '/auth/login.php');
?>
