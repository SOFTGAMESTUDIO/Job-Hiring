<?php
require_once '../includes/auth.php';
redirectIfNotRole('user');

$job_id = $_GET['job_id'] ?? 0;
$error = '';
$success = '';

// Check if job exists and is open
$stmt = $pdo->prepare("SELECT * FROM job_postings WHERE id = ? AND status = 'open'");
$stmt->execute([$job_id]);
$job = $stmt->fetch();
if (!$job) {
    $error = "Job not found or no longer available.";
} else {
    // Check if already applied
    $stmt = $pdo->prepare("SELECT id FROM applications WHERE job_id = ? AND user_id = ?");
    $stmt->execute([$job_id, $_SESSION['user_id']]);
    if ($stmt->fetch()) {
        $error = "You have already applied for this position.";
    } else {
        // Process application
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $stmt = $pdo->prepare("INSERT INTO applications (job_id, user_id) VALUES (?, ?)");
            if ($stmt->execute([$job_id, $_SESSION['user_id']])) {
                $success = "Application submitted successfully!";
            } else {
                $error = "Failed to submit application. Please try again.";
            }
        }
    }
}

$pageTitle = "Apply for Job";
require_once '../includes/header.php';
?>
<div class="form-container" style="max-width: 600px; margin: 40px auto;">
    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php elseif($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?> <a href="index.php">Back to Dashboard</a></div>
    <?php elseif($job): ?>
        <h2>Apply for: <?php echo htmlspecialchars($job['title']); ?></h2>
        <p><strong>Company:</strong> <?php echo htmlspecialchars($job['company_name'] ?? 'N/A'); ?></p>
        <p><strong>Scheduling Time:</strong> <?php echo date('M d, Y H:i', strtotime($job['scheduling_time'])); ?></p>
        <p><strong>Description:</strong><br><?php echo nl2br(htmlspecialchars($job['description'])); ?></p>
        <form method="POST">
            <button type="submit" class="btn btn-block"><i class="fas fa-check-circle"></i> Confirm Application</button>
        </form>
    <?php endif; ?>
</div>
<?php require_once '../includes/footer.php'; ?>