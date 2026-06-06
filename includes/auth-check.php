<?php

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function hasRole($role) {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . 'auth/login.php');
        exit;
    }
}

function requireCitizen() {
    requireLogin();
    if (!hasRole('citizen')) {
        header('Location: ' . SITE_URL . 'index.php');
        exit;
    }
}

function requireStaff() {
    requireLogin();
    if (!hasRole('staff')) {
        header('Location: ' . SITE_URL . 'index.php');
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if (!hasRole('admin')) {
        header('Location: ' . SITE_URL . 'index.php');
        exit;
    }
}
