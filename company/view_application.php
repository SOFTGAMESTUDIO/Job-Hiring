<?php
require_once '../includes/auth.php';
redirectIfNotRole('company');

$companyId = $_SESSION['user_id'];
$appId = $_GET['id'] ?? 0;

if (!$appId || !is_numeric($appId)) {
    header('Location: applications.php');
    exit;
}

// Fetch application details ensuring it belongs to this company
$stmt = $pdo->prepare("
    SELECT a.*, u.name as user_name, u.email as user_email,
           j.title as job_title, j.description as job_description,
           j.category, j.scheduling_time, j.features
    FROM applications a
    JOIN users u ON a.user_id = u.id
    JOIN job_postings j ON a.job_id = j.id
    WHERE a.id = ? AND j.company_id = ?
");
$stmt->execute([$appId, $companyId]);
$app = $stmt->fetch();

if (!$app) {
    header('Location: applications.php');
    exit;
}

$pageTitle = "View Application";
require_once '../includes/header.php';
?>
<div class="form-container" style="max-width: 700px; margin: 40px auto;">
    <h2><i class="fas fa-file-alt"></i> Application Details</h2>

    <div style="margin-bottom: 20px;">
        <a href="applications.php" class="btn-small"><i class="fas fa-arrow-left"></i> Back to Applications</a>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
        <div>
            <h3 style="border-bottom: 2px solid #667eea; padding-bottom: 8px; margin-bottom: 15px;">Applicant Info</h3>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($app['user_name']); ?></p>
            <p><strong>Email:</strong> <a href="mailto:<?php echo htmlspecialchars($app['user_email']); ?>"><?php echo htmlspecialchars($app['user_email']); ?></a></p>
            <p><strong>Applied On:</strong> <?php echo date('M d, Y H:i', strtotime($app['applied_at'])); ?></p>
            <p><strong>Status:</strong>
                <span class="status-badge status-<?php echo $app['status']; ?>">
                    <?php echo ucfirst($app['status']); ?>
                </span>
            </p>
        </div>
        <div>
            <h3 style="border-bottom: 2px solid #667eea; padding-bottom: 8px; margin-bottom: 15px;">Job Info</h3>
            <p><strong>Title:</strong> <?php echo htmlspecialchars($app['job_title']); ?></p>
            <p><strong>Category:</strong> <?php echo ucfirst($app['category']); ?></p>
            <p><strong>Schedule:</strong> <?php echo date('M d, Y H:i', strtotime($app['scheduling_time'])); ?></p>
            <?php if ($app['features']): ?>
            <p><strong>Features:</strong> <?php echo htmlspecialchars($app['features']); ?></p>
            <?php endif; ?>
        </div>
    </div>

    <div style="margin-bottom: 20px;">
        <h3 style="border-bottom: 2px solid #667eea; padding-bottom: 8px; margin-bottom: 15px;">Change Status</h3>
        <form method="POST" action="update_application.php" style="display: flex; gap: 10px; align-items: center;">
            <input type="hidden" name="app_id" value="<?php echo $app['id']; ?>">
            <select name="status" class="form-control" style="width: auto;">
                <option value="pending"     <?php echo $app['status']=='pending'     ? 'selected' : ''; ?>>Pending</option>
                <option value="shortlisted" <?php echo $app['status']=='shortlisted' ? 'selected' : ''; ?>>Shortlisted</option>
                <option value="rejected"    <?php echo $app['status']=='rejected'    ? 'selected' : ''; ?>>Rejected</option>
                <option value="hired"       <?php echo $app['status']=='hired'       ? 'selected' : ''; ?>>Hired</option>
            </select>
            <button type="submit" class="btn"><i class="fas fa-save"></i> Update Status</button>
        </form>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
