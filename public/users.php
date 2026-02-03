<?php
require_once '../includes/functions.php';
check_login();

// Strict Access Control
if (!is_super_admin()) {
    set_flash_message('error', 'Access Denied: Super Admin only.');
    header("Location: index.php");
    exit;
}

// Handle Add/Edit Logic is simpler to do here or route to add.php?type=admin? 
// User prompt says "Super Admin must have a page: users.php ... It must allow: Create new admin...". 
// To keep it simple and centralized, I will put the admin management logic here or strictly link to add.php/edit.php.
// Let's implement CRUD for admins directly on this page or linked via add.php depending on complexity. 
// Given the prompt structure, having `users.php` be the panel is key. I'll list users here and link to specific add/edit pages if possible or handle modal? 
// The prompt lists `add.php, edit.php` under public, so it's cleaner to use those for Admins too if I can make them generic. 
// But, to avoid over-complicating `add.php` with password hashing logic just for admins, I might just keep Admin Add/Edit logic separate or block it carefully.
// Let's try to put the Admin CRUD Logic in `users.php` itself or separate `admin_add.php`? No, adhere to file list.
// I will use `add.php?type=user` and `edit.php?type=user` but ensure they have security checks.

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
