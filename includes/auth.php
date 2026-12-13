<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function requireLogin($basePath = '') {
    if (!isset($_SESSION['user_id'])) {
        setFlash('danger', 'Please log in first.');
        header("Location: {$basePath}login.php");
        exit;
    }
}

function requireAdmin($basePath = '../') {
    requireLogin($basePath);
    if ($_SESSION['role'] !== 'admin') {
        setFlash('danger', 'Access denied. Admin only.');
        header("Location: {$basePath}customer/menu.php");
        exit;
    }
}

function requireCustomer($basePath = '../') {
    requireLogin($basePath);
    if ($_SESSION['role'] !== 'customer') {
        setFlash('danger', 'Access denied. Customer only.');
        header("Location: {$basePath}admin/dashboard.php");
        exit;
    }
}
