<?php
session_start();
require_once 'config/db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        // Check company approval
        if ($user['role'] == 'company' && $user['status'] != 'active') {
            $error = "Your company account is pending approval. Please wait for admin to activate it.";
        } else {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['email'] = $user['email'];
            
            // Redirect based on role
            switch($user['role']) {
                case 'admin': header('Location: admin/'); break;
                case 'company': header('Location: company/'); break;
                default: header('Location: user/');
            }
            exit;
        }
    } else {
        $error = "Invalid email or password.";
    }
}

$pageTitle = "Login";
require_once 'includes/header.php';
?>
<div class="form-container" style="max-width: 450px; margin: 40px auto;">
    <h2><i class="fas fa-sign-in-alt"></i> Login to JobTrack Pro</h2>
    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-block"><i class="fas fa-sign-in-alt"></i> Login</button>
    </form>
    <p style="text-align: center; margin-top: 20px;">Don't have an account? <a href="register.php">Register as User</a> | <a href="company_register.php">Register as Company</a></p>
</div>
<?php require_once 'includes/footer.php'; ?>