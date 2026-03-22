<?php
require_once '../includes/auth.php';
redirectIfNotRole('company');

$companyId = $_SESSION['user_id'];
$jobId = $_GET['id'] ?? 0;
$error = '';
$success = '';

if (!$jobId || !is_numeric($jobId)) {
    header('Location: index.php');
    exit;
}

// Fetch existing job — verify ownership
$stmt = $pdo->prepare("SELECT * FROM job_postings WHERE id = ? AND company_id = ?");
$stmt->execute([$jobId, $companyId]);
$job = $stmt->fetch();

if (!$job) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title           = trim($_POST['title']);
    $category        = $_POST['category'];
    $features        = trim($_POST['features']);
    $seats           = (int)$_POST['seats'];
    $scheduling_time = $_POST['scheduling_time'];
    $description     = trim($_POST['description']);
    $status          = $_POST['status'];

    $stmt = $pdo->prepare("
        UPDATE job_postings
        SET title = ?, category = ?, features = ?, seats = ?,
            scheduling_time = ?, description = ?, status = ?
        WHERE id = ? AND company_id = ?
    ");
    if ($stmt->execute([$title, $category, $features, $seats, $scheduling_time, $description, $status, $jobId, $companyId])) {
        $success = "Job updated successfully!";
        // Refresh job data
        $stmt = $pdo->prepare("SELECT * FROM job_postings WHERE id = ? AND company_id = ?");
        $stmt->execute([$jobId, $companyId]);
        $job = $stmt->fetch();
    } else {
        $error = "Failed to update job.";
    }
}

$pageTitle = "Edit Job";
require_once '../includes/header.php';
?>
<div class="form-container" style="max-width: 700px; margin: 40px auto;">
    <h2><i class="fas fa-edit"></i> Edit Job Posting</h2>

    <div style="margin-bottom: 20px;">
        <a href="index.php" class="btn-small"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Job Title</label>
            <input type="text" name="title" class="form-control" required
                   value="<?php echo htmlspecialchars($job['title']); ?>">
        </div>
        <div class="form-group">
            <label>Category</label>
            <select name="category" class="form-control" required>
                <option value="internship" <?php echo $job['category']=='internship' ? 'selected' : ''; ?>>Internship</option>
                <option value="job"        <?php echo $job['category']=='job'        ? 'selected' : ''; ?>>Full-time Job</option>
                <option value="training"   <?php echo $job['category']=='training'   ? 'selected' : ''; ?>>Training Program</option>
            </select>
        </div>
        <div class="form-group">
            <label>Features (comma separated skills/benefits)</label>
            <textarea name="features" class="form-control" rows="2"><?php echo htmlspecialchars($job['features']); ?></textarea>
        </div>
        <div class="form-group">
            <label>Number of Seats</label>
            <input type="number" name="seats" class="form-control" value="<?php echo (int)$job['seats']; ?>" min="1" required>
        </div>
        <div class="form-group">
            <label>Scheduling Time (e.g., interview date)</label>
            <input type="datetime-local" name="scheduling_time" class="form-control" required
                   value="<?php echo date('Y-m-d\TH:i', strtotime($job['scheduling_time'])); ?>">
        </div>
        <div class="form-group">
            <label>Job Description</label>
            <textarea name="description" class="form-control" rows="6" required><?php echo htmlspecialchars($job['description']); ?></textarea>
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="open"   <?php echo $job['status']=='open'   ? 'selected' : ''; ?>>Open</option>
                <option value="closed" <?php echo $job['status']=='closed' ? 'selected' : ''; ?>>Closed</option>
            </select>
        </div>
        <button type="submit" class="btn btn-block"><i class="fas fa-save"></i> Save Changes</button>
    </form>
</div>
<?php require_once '../includes/footer.php'; ?>
