<?php
require_once '../includes/auth.php';
redirectIfNotRole('admin');

$id = $_GET['id'] ?? 0;

if ($id && is_numeric($id)) {
    // Prevent deleting admin accounts
    $stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();

    if ($user && $user['role'] === 'user') {
        // Delete applications first (foreign key)
        $stmt = $pdo->prepare("DELETE FROM applications WHERE user_id = ?");
        $stmt->execute([$id]);

        // Delete the user
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'user'");
        $stmt->execute([$id]);
    }
}

header('Location: users.php');
exit;
