<?php
/**
 * =========================================================
 * AUTH HELPER
 * Mengelola session login untuk Admin & User
 * =========================================================
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Cek apakah user sudah login
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Cek apakah yang login adalah admin
 */
function isAdmin() {
    return isLoggedIn() && $_SESSION['role'] === 'admin';
}

/**
 * Wajib login, jika belum redirect ke halaman login
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Wajib login sebagai admin, jika bukan admin redirect
 */
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: dashboard_user.php');
        exit;
    }
}

/**
 * Wajib login sebagai user biasa (bukan admin)
 */
function requireUser() {
    requireLogin();
    if (isAdmin()) {
        header('Location: dashboard_admin.php');
        exit;
    }
}
