<?php
require_once '../includes/auth.php';
redirectIfNotRole('admin');

$pageTitle = "All Applications";
require_once '../includes/header.php';

$stmt = $pdo->query("
    SELECT a.*, u.name as user_name, j.title as job_title, c.name as company_name
    FROM applications a
    JOIN users u ON a.user_id = u.id
    JOIN job_postings j ON a.job_id = j.id
    JOIN users c ON j.company_id = c.id
    ORDER BY a.applied_at DESC
");
$applications = $stmt->fetchAll();
?>
<h2>All Applications</h2>
<div class="table-container">
    <table class="data-table">
        <thead><tr><th>User</th><th>Job</th><th>Company</th><th>Applied</th><th>Status</th></tr></thead>
        <tbody>
            <?php foreach($applications as $app): ?>
            <tr>
                <td><?php echo htmlspecialchars($app['user_name']); ?></td>
                <td><?php echo htmlspecialchars($app['job_title']); ?></td>
                <td><?php echo htmlspecialchars($app['company_name']); ?></td>
                <td><?php echo $app['applied_at']; ?></td>
                <td><span class="status-badge status-<?php echo $app['status']; ?>"><?php echo ucfirst($app['status']); ?></span></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once '../includes/footer.php'; ?>