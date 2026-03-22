<?php
// user/my_applications.php
require_once '../includes/auth.php';
redirectIfNotRole('user');

$pageTitle = "My Applications";
require_once '../includes/header.php';

$userId = $_SESSION['user_id'];

// Handle withdrawal if requested
if (isset($_GET['withdraw']) && is_numeric($_GET['withdraw'])) {
    $appId = (int)$_GET['withdraw'];
    // Check if this application belongs to the user and is still pending
    $stmt = $pdo->prepare("SELECT id FROM applications WHERE id = ? AND user_id = ? AND status = 'pending'");
    $stmt->execute([$appId, $userId]);
    if ($stmt->fetch()) {
        $stmt = $pdo->prepare("DELETE FROM applications WHERE id = ?");
        $stmt->execute([$appId]);
        $message = "Application withdrawn successfully.";
        $msgType = "success";
    } else {
        $message = "Cannot withdraw this application (only pending applications can be withdrawn).";
        $msgType = "danger";
    }
}

// Fetch all applications for this user with job and company details
$stmt = $pdo->prepare("
    SELECT a.*, j.title as job_title, j.category, j.scheduling_time, 
           c.name as company_name, c.email as company_email
    FROM applications a
    JOIN job_postings j ON a.job_id = j.id
    JOIN users c ON j.company_id = c.id
    WHERE a.user_id = ?
    ORDER BY a.applied_at DESC
");
$stmt->execute([$userId]);
$applications = $stmt->fetchAll();
?>

<div class="dashboard-section">
    <h2><i class="fas fa-file-alt"></i> My Job Applications</h2>
    
    <?php if (isset($message)): ?>
        <div class="alert alert-<?php echo $msgType; ?>"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    
    <?php if (empty($applications)): ?>
        <div class="empty-state">
            <i class="fas fa-clipboard-list"></i>
            <p>You haven't applied for any jobs yet. <a href="index.php">Browse available jobs</a> to get started!</p>
        </div>
    <?php else: ?>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Job Title</th>
                        <th>Company</th>
                        <th>Applied On</th>
                        <th>Scheduled Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($applications as $app): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($app['job_title']); ?></td>
                            <td><?php echo htmlspecialchars($app['company_name']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($app['applied_at'])); ?></td>
                            <td><?php echo date('M d, Y H:i', strtotime($app['scheduling_time'])); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $app['status']; ?>">
                                    <?php echo ucfirst($app['status']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($app['status'] == 'pending'): ?>
                                    <a href="?withdraw=<?php echo $app['id']; ?>" 
                                       onclick="return confirm('Are you sure you want to withdraw this application?')"
                                       class="btn-small btn-danger">
                                        <i class="fas fa-times"></i> Withdraw
                                    </a>
                                <?php else: ?>
                                    <span class="btn-small disabled" style="background:#ccc;">No action</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<style>
.empty-state {
    text-align: center;
    padding: 40px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}
.empty-state i {
    font-size: 4rem;
    color: #ccc;
    margin-bottom: 15px;
}
.btn-small.disabled {
    cursor: not-allowed;
    opacity: 0.6;
}
</style>

<?php require_once '../includes/footer.php'; ?>