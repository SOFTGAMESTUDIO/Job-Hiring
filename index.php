<?php
$pageTitle = "Home";
require_once 'includes/header.php';
?>

<div class="hero">
    <h2>Find Your Dream Job or Hire Top Talent</h2>
    <p>Join JobTrack Pro - The Professional Job Portal for Companies and Job Seekers</p>
    <div class="hero-buttons">
        <a href="/register.php" class="btn btn-primary">Get Started as Job Seeker</a>
        <a href="/company_register.php" class="btn btn-secondary">Register Your Company</a>
    </div>
</div>

<div class="features">
    <div class="feature-card">
        <i class="fas fa-building"></i>
        <h3>For Companies</h3>
        <p>Post job openings, manage applications, and find the best talent for your organization.</p>
    </div>
    <div class="feature-card">
        <i class="fas fa-users"></i>
        <h3>For Job Seekers</h3>
        <p>Browse internships, jobs, and training opportunities. Apply with one click and track your progress.</p>
    </div>
    <div class="feature-card">
        <i class="fas fa-chart-line"></i>
        <h3>Track Progress</h3>
        <p>Monitor application status, get shortlisted, and land your dream role.</p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>