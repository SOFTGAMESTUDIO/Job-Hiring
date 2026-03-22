<?php
session_start();
require_once 'config/db.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize inputs
    $company_name = trim($_POST['company_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    $description = trim($_POST['description']);
    $phone = trim($_POST['phone']);

    // Validation
    if (empty($company_name) || empty($email) || empty($password)) {
        $error = "All required fields must be filled.";
    } 
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    }
    elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    }
    elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } 
    else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = "Email already registered.";
        } 
        else {
            // Hash password
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            // Insert company (pending approval)
            $stmt = $pdo->prepare("
                INSERT INTO users 
                (email, password, name, role, status, company_description, contact_phone) 
                VALUES (?, ?, ?, 'company', 'pending', ?, ?)
            ");

            if ($stmt->execute([$email, $hashed, $company_name, $description, $phone])) {
                $success = "✅ Registration submitted! Wait for admin approval.";
            } else {
                $error = "Something went wrong. Try again.";
            }
        }
    }
}

$pageTitle = "Company Registration";
require_once 'includes/header.php';
?>

<div class="form-container" style="max-width: 600px; margin: 40px auto;">
    
    <h2><i class="fas fa-building"></i> Register Your Company</h2>
    <p>Admin will review your request before activation.</p>

    <!-- ALERTS -->
    <?php if($error): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <?php if($success): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>

    <!-- FORM -->
    <form method="POST">

        <div class="form-group">
            <label>Company Name</label>
            <input type="text" name="company_name" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Contact Phone</label>
            <input type="text" name="phone" class="form-control">
        </div>

        <div class="form-group">
            <label>Company Description</label>
            <textarea name="description" class="form-control" rows="4"></textarea>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="confirm_password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-block">
            <i class="fas fa-check-circle"></i> Register Company
        </button>

    </form>

    <p style="text-align:center; margin-top:20px;">
        Already have an account? <a href="login.php">Login here</a>
    </p>

</div>

<?php require_once 'includes/footer.php'; ?>