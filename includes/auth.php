<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function redirectIfNotLoggedIn() {
    if (!isLoggedIn()) {
        header('Location: ../login.php');
        exit;
    }
}

function redirectIfNotRole($allowedRoles) {
    if (!isLoggedIn()) {
        header('Location: ../login.php');
        exit;
    }
    if (!in_array($_SESSION['role'], (array)$allowedRoles)) {
        die("Access denied. You don't have permission to view this page.");
    }
}

function getUserById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}
?>