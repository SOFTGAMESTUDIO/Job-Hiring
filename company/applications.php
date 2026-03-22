<?php
require_once '../includes/auth.php';
redirectIfNotRole('company');

$companyId = $_SESSION['user_id'];
$pageTitle = "Applications Received";
require_once '../includes/header.php';

$stmt = $pdo->prepare("
    SELECT a.*, u.name as user_name, u.email as user_email, j.title as job_title
    FROM applications a
    JOIN users u ON a.user_id = u.id
    JOIN job_postings j ON a.job_id = j.id
    WHERE j.company_id = ?
    ORDER BY a.applied_at DESC
");
$stmt->execute([$companyId]);
$applications = $stmt->fetchAll();
?>
<h2>Applications Received</h2>
<div class="table-container">
    <table class="data-table">
        <thead><tr><th>Job</th><th>Applicant</th><th>Email</th><th>Applied On</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach($applications as $app): ?>
            <tr>
                <td><?php echo htmlspecialchars($app['job_title']); ?></td>
                <td><?php echo htmlspecialchars($app['user_name']); ?></td>
                <td><?php echo htmlspecialchars($app['user_email']); ?></td>
                <td><?php echo $app['applied_at']; ?></td>
                <td>
                    <form method="POST" action="update_application.php" style="display:inline">
                        <input type="hidden" name="app_id" value="<?php echo $app['id']; ?>">
                        <select name="status" onchange="this.form.submit()">
                            <option value="pending" <?php echo $app['status']=='pending'?'selected':''; ?>>Pending</option>
                            <option value="shortlisted" <?php echo $app['status']=='shortlisted'?'selected':''; ?>>Shortlisted</option>
                            <option value="rejected" <?php echo $app['status']=='rejected'?'selected':''; ?>>Rejected</option>
                            <option value="hired" <?php echo $app['status']=='hired'?'selected':''; ?>>Hired</option>
                        </select>
                    </form>
                </td>
                <td>
                    <a href="view_application.php?id=<?php echo $app['id']; ?>" class="btn-small">View</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once '../includes/footer.php'; ?>