<?php
require_once '../includes/auth.php';
redirectIfNotRole('admin');

$id = $_GET['id'] ?? 0;
$action = $_GET['action'] ?? '';

if ($id && in_array($action, ['approve', 'reject', 'activate', 'deactivate'])) {
    $newStatus = '';
    if ($action == 'approve') $newStatus = 'active';
    if ($action == 'reject') $newStatus = 'rejected';
    if ($action == 'activate') $newStatus = 'active';
    if ($action == 'deactivate') $newStatus = 'inactive';
    
    $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ? AND role = 'company'");
    $stmt->execute([$newStatus, $id]);
}

header('Location: companies.php');
exit;