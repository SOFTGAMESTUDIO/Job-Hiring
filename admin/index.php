<?php
require_once '../includes/auth.php';
redirectIfNotRole('admin');

$pageTitle = "Admin Dashboard";
require_once '../includes/header.php';

// Stats
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$totalCompanies = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'company'")->fetchColumn();
$pendingCompanies = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'company' AND status = 'pending'")->fetchColumn();
$totalJobs = $pdo->query("SELECT COUNT(*) FROM job_postings")->fetchColumn();
$totalApplications = $pdo->query("SELECT COUNT(*) FROM applications")->fetchColumn();
?>
<div class="dashboard">
    <h2>Admin Dashboard</h2>
    <div class="stats-grid">
        <div class="stat-card"><h3><?php echo $totalUsers; ?></h3><p>Total Users</p></div>
        <div class="stat-card"><h3><?php echo $totalCompanies; ?></h3><p>Total Companies</p></div>
        <div class="stat-card"><h3><?php echo $pendingCompanies; ?></h3><p>Pending Approvals</p></div>
        <div class="stat-card"><h3><?php echo $totalJobs; ?></h3><p>Job Postings</p></div>
        <div class="stat-card"><h3><?php echo $totalApplications; ?></h3><p>Applications</p></div>
    </div>
    <div class="admin-actions">
        <a href="companies.php" class="btn"><i class="fas fa-building"></i> Manage Companies</a>
        <a href="users.php" class="btn"><i class="fas fa-users"></i> Manage Users</a>
        <a href="applications.php" class="btn"><i class="fas fa-file-alt"></i> View Applications</a>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>