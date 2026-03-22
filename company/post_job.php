<?php
require_once '../includes/auth.php';
redirectIfNotRole('company');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $category = $_POST['category'];
    $features = trim($_POST['features']);
    $seats = (int)$_POST['seats'];
    $scheduling_time = $_POST['scheduling_time'];
    $description = trim($_POST['description']);
    
    $companyId = $_SESSION['user_id'];
    
    $stmt = $pdo->prepare("INSERT INTO job_postings (company_id, title, category, features, seats, scheduling_time, description) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$companyId, $title, $category, $features, $seats, $scheduling_time, $description])) {
        $success = "Job posted successfully!";
    } else {
        $error = "Failed to post job.";
    }
}

$pageTitle = "Post Job";
require_once '../includes/header.php';
?>
<div class="form-container" style="max-width: 700px; margin: 40px auto;">
    <h2><i class="fas fa-bullhorn"></i> Post a New Job Opening</h2>
    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?> <a href="index.php">View your jobs</a></div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Job Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Category</label>
            <select name="category" class="form-control" required>
                <option value="internship">Internship</option>
                <option value="job">Full-time Job</option>
                <option value="training">Training Program</option>
            </select>
        </div>
        <div class="form-group">
            <label>Features (comma separated skills/benefits)</label>
            <textarea name="features" class="form-control" rows="2" placeholder="e.g., Remote work, Health insurance, Flexible hours"></textarea>
        </div>
        <div class="form-group">
            <label>Number of Seats</label>
            <input type="number" name="seats" class="form-control" value="1" min="1" required>
        </div>
        <div class="form-group">
            <label>Scheduling Time (e.g., interview date)</label>
            <input type="datetime-local" name="scheduling_time" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Job Description</label>
            <textarea name="description" class="form-control" rows="6" required></textarea>
        </div>
        <button type="submit" class="btn btn-block"><i class="fas fa-paper-plane"></i> Post Job</button>
    </form>
</div>
<?php require_once '../includes/footer.php'; ?>