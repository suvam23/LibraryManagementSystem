<?php
require_once '../includes/functions.php';
check_login();

$type = $_GET['type'] ?? 'book';
$id = $_GET['id'] ?? 0;

if (!$id) {
    header("Location: index.php");
    exit;
}

// Access Control for Users
if ($type === 'user' && !is_super_admin()) {
    header("Location: index.php");
    exit;
}

// Fetch helper data
$editData = null;
if ($type === 'book') {
    $stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
    $stmt->execute([$id]);
    $editData = $stmt->fetch();
    $authors = $pdo->query("SELECT * FROM authors ORDER BY name")->fetchAll();
    $categories = $pdo->query("SELECT * FROM categories ORDER BY category_name")->fetchAll();
} elseif ($type === 'author') {
    $stmt = $pdo->prepare("SELECT * FROM authors WHERE id = ?");
    $stmt->execute([$id]);
    $editData = $stmt->fetch();
} elseif ($type === 'category') {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    $editData = $stmt->fetch();
} elseif ($type === 'user') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $editData = $stmt->fetch();
}

if (!$editData) {
    die("Record not found.");
}

// Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token($_POST['csrf_token']);
    
    try {
        if ($type === 'book') {
            $stmt = $pdo->prepare("UPDATE books SET title=?, author_id=?, category_id=?, publication_year=?, isbn=? WHERE id=?");
            $stmt->execute([
                sanitize($_POST['title']),
                $_POST['author_id'],
                $_POST['category_id'],
                $_POST['publication_year'],
                sanitize($_POST['isbn']),
                $id
            ]);
            set_flash_message('success', 'Book updated successfully!');
            header("Location: index.php");
            exit;

        } elseif ($type === 'author') {
            $stmt = $pdo->prepare("UPDATE authors SET name=? WHERE id=?");
            $stmt->execute([sanitize($_POST['name']), $id]);
            set_flash_message('success', 'Author updated successfully!');
            header("Location: index.php?view=authors");
            exit;

        } elseif ($type === 'category') {
            $stmt = $pdo->prepare("UPDATE categories SET category_name=? WHERE id=?");
            $stmt->execute([sanitize($_POST['category_name']), $id]);
            set_flash_message('success', 'Category updated successfully!');
            header("Location: index.php?view=categories");
            exit;

        } elseif ($type === 'user' && is_super_admin()) {
            // Check if password change is requested
            $query = "UPDATE users SET username=?, role=?";
            $params = [sanitize($_POST['username']), $_POST['role']];
            
            if (!empty($_POST['password'])) {
                $passwordErr = validate_password($_POST['password']);
                if ($passwordErr !== true) {
                    set_flash_message('error', $passwordErr);
                    header("Location: edit.php?type=user&id=$id");
                    exit;
                }
                $query .= ", password=?";
                $params[] = password_hash($_POST['password'], PASSWORD_DEFAULT);
            }
            $query .= " WHERE id=?";
            $params[] = $id;

            $stmt = $pdo->prepare($query);
            $stmt->execute($params);
            
            set_flash_message('success', 'User updated successfully!');
            header("Location: users.php");
            exit;
        }
    } catch (PDOException $e) {
        set_flash_message('error', "Update Failed: " . $e->getMessage());
    }
}
?>

<?php require_once '../includes/header.php'; ?>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h2>Edit <?php echo ucfirst($type); ?></h2>
    
    <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">

        <?php if ($type === 'book'): ?>
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" value="<?php echo htmlspecialchars($editData['title']); ?>" required>
            </div>
            <div class="form-group">
                <label>Author</label>
                <select name="author_id" required>
                    <?php foreach ($authors as $a): ?>
                        <option value="<?php echo $a['id']; ?>" <?php echo $a['id'] == $editData['author_id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($a['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Category</label>
                <select name="category_id" required>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?php echo $c['id']; ?>" <?php echo $c['id'] == $editData['category_id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($c['category_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Publication Year</label>
                <input type="number" name="publication_year" value="<?php echo $editData['publication_year']; ?>" required>
            </div>
            <div class="form-group">
                <label>ISBN</label>
                <input type="text" name="isbn" value="<?php echo htmlspecialchars($editData['isbn']); ?>" required>
            </div>

        <?php elseif ($type === 'author'): ?>
            <div class="form-group">
                <label>Author Name</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($editData['name']); ?>" required>
            </div>

        <?php elseif ($type === 'category'): ?>
            <div class="form-group">
                <label>Category Name</label>
                <input type="text" name="category_name" value="<?php echo htmlspecialchars($editData['category_name']); ?>" required>
            </div>

        <?php elseif ($type === 'user'): ?>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($editData['username']); ?>" required>
            </div>
            <div class="form-group">
                <label>Password (Leave blank to keep current)</label>
                <input type="password" name="password" minlength="6" pattern=".*[^a-zA-Z0-9].*" title="Password must be at least 6 characters long and contain at least 1 special character.">
            </div>
            <div class="form-group">
                <label>Role</label>
                <select name="role">
                    <option value="admin" <?php echo $editData['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                    <?php if ($editData['role'] === 'super_admin'): ?>
                        <option value="super_admin" selected>Super Admin</option>
                    <?php endif; ?>
                </select>

            </div>
        <?php endif; ?>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
