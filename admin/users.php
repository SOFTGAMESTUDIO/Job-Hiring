<?php
require_once '../includes/auth.php';
redirectIfNotRole('admin');

$pageTitle = "Manage Users";
require_once '../includes/header.php';

$stmt = $pdo->query("SELECT * FROM users WHERE role = 'user' ORDER BY created_at DESC");
$users = $stmt->fetchAll();
?>
<h2>Users</h2>
<div class="table-container">
    <table class="data-table">
        <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Registered</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach($users as $u): ?>
            <tr>
                <td><?php echo $u['id']; ?></td>
                <td><?php echo htmlspecialchars($u['name']); ?></td>
                <td><?php echo htmlspecialchars($u['email']); ?></td>
                <td><?php echo $u['created_at']; ?></td>
                <td><a href="delete_user.php?id=<?php echo $u['id']; ?>" class="btn-small btn-danger" onclick="return confirm('Delete this user?')">Delete</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once '../includes/footer.php'; ?>