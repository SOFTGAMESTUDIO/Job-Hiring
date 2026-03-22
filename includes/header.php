<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JobTrack Pro - <?php echo $pageTitle ?? 'Job Portal'; ?></title>

    <!-- CSS -->
    <link rel="stylesheet" href="/assets/style.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="container">

    <!-- HEADER -->
    <header class="main-header">
        <div class="logo">
            <i class="fas fa-briefcase"></i>
            <h1>JobTrack Pro</h1>
        </div>

        <!-- NAVIGATION -->
        <nav class="main-nav">
            <?php if(isset($_SESSION['user_id'])): ?>

                <span class="user-greeting">
                    <i class="fas fa-user-circle"></i>
                    <?php echo htmlspecialchars($_SESSION['name']); ?>
                    (<?php echo ucfirst($_SESSION['role']); ?>)
                </span>

                <?php if($_SESSION['role'] == 'admin'): ?>
                    <a href="/admin/">Admin Panel</a>

                <?php elseif($_SESSION['role'] == 'company'): ?>
                    <a href="/company/">Dashboard</a>
                    <a href="/company/post_job.php">Post Job</a>

                <?php else: ?>
                    <a href="/user/">Dashboard</a>
                    <a href="/user/my_applications.php">My Applications</a>
                <?php endif; ?>

                <a href="/logout.php" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>

            <?php else: ?>

                <a href="/login.php" class="btn-link">Login</a>
                <a href="/register.php" class="btn-link">User Register</a>
                <a href="/company_register.php" class="btn-link">Company Register</a>

            <?php endif; ?>
        </nav>
    </header>

    <!-- MAIN CONTENT START -->
    <main class="main-content">