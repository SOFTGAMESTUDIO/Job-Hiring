<?php
require_once '../includes/auth.php';
redirectIfNotRole('company');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['app_id'], $_POST['status'])) {
    $appId = $_POST['app_id'];
    $status = $_POST['status'];
    
    // Verify that this application belongs to this company
    $stmt = $pdo->prepare("
        UPDATE applications a
        JOIN job_postings j ON a.job_id = j.id
        SET a.status = ?
        WHERE a.id = ? AND j.company_id = ?
    ");
    $stmt->execute([$status, $appId, $_SESSION['user_id']]);
}
header('Location: applications.php');
exit;