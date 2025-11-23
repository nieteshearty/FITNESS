<?php
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/navbar.php';

try {
    $stmt = $pdo->query('SELECT id, username, email, created_at, is_admin FROM users ORDER BY created_at DESC');
    $users = $stmt->fetchAll();
} catch (PDOException $e) {
    $users = [];
}
?>

<main class="page">
    <div class="container">
        <h1>Admin - Users</h1>
        <p>List of registered users.</p>

        <?php if (empty($users)): ?>
            <p>No users found.</p>
        <?php else: ?>
            <div style="overflow-x:auto; margin-top:1.5rem;">
                <table style="width:100%; border-collapse:collapse; background:#f8f1e6;">
                    <thead>
                        <tr>
                            <th style="text-align:left; padding:0.5rem; border-bottom:1px solid #c4b59f;">ID</th>
                            <th style="text-align:left; padding:0.5rem; border-bottom:1px solid #c4b59f;">Username</th>
                            <th style="text-align:left; padding:0.5rem; border-bottom:1px solid #c4b59f;">Email</th>
                            <th style="text-align:left; padding:0.5rem; border-bottom:1px solid #c4b59f;">Created</th>
                            <th style="text-align:left; padding:0.5rem; border-bottom:1px solid #c4b59f;">Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td style="padding:0.5rem; border-bottom:1px solid #e0d3c0;">
                                    <?php echo (int)$user['id']; ?>
                                </td>
                                <td style="padding:0.5rem; border-bottom:1px solid #e0d3c0;">
                                    <?php echo htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>
                                <td style="padding:0.5rem; border-bottom:1px solid #e0d3c0;">
                                    <?php echo htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>
                                <td style="padding:0.5rem; border-bottom:1px solid #e0d3c0; font-size:0.9rem; color:#555;">
                                    <?php echo htmlspecialchars($user['created_at'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>
                                <td style="padding:0.5rem; border-bottom:1px solid #e0d3c0;">
                                    <?php echo !empty($user['is_admin']) ? 'Admin' : 'User'; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <p><a href="admin_dashboard.php" class="btn btn-primary" style="margin-top:1rem;">Back to Admin Dashboard</a></p>
    </div>
</main>

<?php
require __DIR__ . '/../includes/footer.php';
