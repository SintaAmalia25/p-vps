<?php
session_start();

// Periksa apakah pengguna sudah login
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Periksa apakah pengguna adalah admin
function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Redirect jika belum login
function require_login() {
    if (!is_logged_in()) {
        header('Location: /auth/login.php');
        exit();
    }
}

// Redirect jika bukan admin
function require_admin() {
    if (!is_admin()) {
        header('Location: /student/complaint_form.php');
        exit();
    }
}

// Redirect jika sudah login
function redirect_if_logged_in() {
    if (is_logged_in()) {
        if (is_admin()) {
            header('Location: /admin/dashboard.php');
        } else {
            header('Location: /student/complaint_form.php');
        }
        exit();
    }
}
?>