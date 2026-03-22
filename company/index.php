<?php
require_once '../includes/auth.php';
redirectIfNotRole('company');

$pageTitle = "Company Dashboard";
require_once '../includes/header.php';

$companyId = $_SESSION['user_id'];

// Fetch jobs posted by this company
$stmt = $pdo->prepare("SELECT * FROM job_postings WHERE company_id = ? ORDER BY created_at DESC");
$stmt->execute([$companyId]);
$jobs = $stmt->fetchAll();

// Count applications
$stmt = $pdo->prepare("SELECT COUNT(*) FROM applications a JOIN job_postings j ON a.job_id = j.id WHERE j.company_id = ?");
$stmt->execute([$companyId]);
$totalApplications = $stmt->fetchColumn();
?>
<h2>Company Dashboard</h2>
<div class="stats-grid">
    <div class="stat-card"><h3><?php echo count($jobs); ?></h3><p>Your Jobs</p></div>
    <div class="stat-card"><h3><?php echo $totalApplications; ?></h3><p>Total Applications</p></div>
</div>
<div class="admin-actions">
    <a href="post_job.php" class="btn"><i class="fas fa-plus"></i> Post New Job</a>
    <a href="applications.php" class="btn"><i class="fas fa-eye"></i> View Applications</a>
</div>
<h3>Your Recent Jobs</h3>
<div class="table-container">
    <table class="data-table">
        <thead><tr><th>Title</th><th>Category</th><th>Seats</th><th>Scheduling Time</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach($jobs as $job): ?>
            <tr>
                <td><?php echo htmlspecialchars($job['title']); ?></td>
                <td><?php echo ucfirst($job['category']); ?></td>
                <td><?php echo $job['seats']; ?></td>
                <td><?php echo date('Y-m-d H:i', strtotime($job['scheduling_time'])); ?></td>
                <td><span class="status-badge status-<?php echo $job['status']; ?>"><?php echo ucfirst($job['status']); ?></span></td>
                <td><a href="edit_job.php?id=<?php echo $job['id']; ?>" class="btn-small">Edit</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once '../includes/footer.php'; ?>