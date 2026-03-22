<?php
require_once '../includes/auth.php';
redirectIfNotRole('user');

$pageTitle = "User Dashboard";
require_once '../includes/header.php';

$userId = $_SESSION['user_id'];

// Fetch all open jobs
$stmt = $pdo->query("
    SELECT j.*, c.name as company_name
    FROM job_postings j
    JOIN users c ON j.company_id = c.id
    WHERE j.status = 'open'
    ORDER BY j.scheduling_time ASC
");
$jobs = $stmt->fetchAll();

// Fetch user's applications
$stmt = $pdo->prepare("
    SELECT a.*, j.title as job_title, c.name as company_name
    FROM applications a
    JOIN job_postings j ON a.job_id = j.id
    JOIN users c ON j.company_id = c.id
    WHERE a.user_id = ?
    ORDER BY a.applied_at DESC
");
$stmt->execute([$userId]);
$applications = $stmt->fetchAll();
?>
<h2>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h2>
<div class="dashboard-grid">
    <div class="dashboard-section">
        <h3>Available Opportunities</h3>
        <div class="jobs-list">
            <?php if(empty($jobs)): ?>
                <p>No jobs available at the moment.</p>
            <?php else: ?>
                <?php foreach($jobs as $job): ?>
                <div class="job-card">
                    <h4><?php echo htmlspecialchars($job['title']); ?></h4>
                    <p><strong>Company:</strong> <?php echo htmlspecialchars($job['company_name']); ?></p>
                    <p><strong>Category:</strong> <?php echo ucfirst($job['category']); ?></p>
                    <p><strong>Seats:</strong> <?php echo $job['seats']; ?></p>
                    <p><strong>Schedule:</strong> <?php echo date('M d, Y H:i', strtotime($job['scheduling_time'])); ?></p>
                    <p><strong>Features:</strong> <?php echo nl2br(htmlspecialchars($job['features'])); ?></p>
                    <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($job['description'])); ?></p>
                    <a href="apply.php?job_id=<?php echo $job['id']; ?>" class="btn-small btn-primary">Apply Now</a>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <div class="dashboard-section">
        <h3>My Applications</h3>
        <div class="table-container">
            <table class="data-table">
                <thead><tr><th>Job Title</th><th>Company</th><th>Applied On</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach($applications as $app): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($app['job_title']); ?></td>
                        <td><?php echo htmlspecialchars($app['company_name']); ?></td>
                        <td><?php echo $app['applied_at']; ?></td>
                        <td><span class="status-badge status-<?php echo $app['status']; ?>"><?php echo ucfirst($app['status']); ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>