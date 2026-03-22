<?php
require_once '../includes/auth.php';
redirectIfNotRole('admin');

$pageTitle = "Manage Companies";
require_once '../includes/header.php';

// Fetch all companies
$stmt = $pdo->query("SELECT * FROM users WHERE role = 'company' ORDER BY created_at DESC");
$companies = $stmt->fetchAll();
?>
<h2>Companies</h2>
<div class="table-container">
    <table class="data-table">
        <thead>
            <tr><th>ID</th><th>Company Name</th><th>Email</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php foreach($companies as $c): ?>
            <tr>
                <td><?php echo $c['id']; ?></td>
                <td><?php echo htmlspecialchars($c['name']); ?></td>
                <td><?php echo htmlspecialchars($c['email']); ?></td>
                <td><span class="status-badge status-<?php echo $c['status']; ?>"><?php echo ucfirst($c['status']); ?></span></td>
                <td>
                    <?php if($c['status'] == 'pending'): ?>
                        <a href="approve_company.php?id=<?php echo $c['id']; ?>&action=approve" class="btn-small btn-success">Approve</a>
                        <a href="approve_company.php?id=<?php echo $c['id']; ?>&action=reject" class="btn-small btn-danger">Reject</a>
                    <?php else: ?>
                        <a href="approve_company.php?id=<?php echo $c['id']; ?>&action=<?php echo ($c['status']=='active')?'deactivate':'activate'; ?>" class="btn-small"><?php echo ($c['status']=='active')?'Deactivate':'Activate'; ?></a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once '../includes/footer.php'; ?>