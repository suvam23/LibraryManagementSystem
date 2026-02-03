<?php
require_once '../includes/functions.php';
check_login();

// Strict Access Control
if (!is_super_admin()) {
    set_flash_message('error', 'Access Denied: Super Admin only.');
    header("Location: index.php");
    exit;
}


$stmt = $pdo->query("SELECT * FROM users ORDER BY role DESC, username ASC");
$users = $stmt->fetchAll();
?>

<?php require_once '../includes/header.php'; ?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2> Admin Management</h2>
        <a href="add.php?type=user" class="btn btn-primary">+ Create New Admin</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><?php echo $u['id']; ?></td>
                <td><?php echo htmlspecialchars($u['username']); ?></td>
                <td>
                    <span style="padding: 5px 10px; border-radius: 4px; background: <?php echo $u['role'] === 'super_admin' ? '#e67e22' : '#3498db'; ?>; color: white;">
                        <?php echo ucfirst(str_replace('_', ' ', $u['role'])); ?>
                    </span>
                </td>
                <td>
                    <a href="edit.php?type=user&id=<?php echo $u['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                    <?php if ($u['id'] !== $_SESSION['user_id']): // Prevent deleting self ?>
                        <a href="delete.php?type=user&id=<?php echo $u['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?');">Delete</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
