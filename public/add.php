<?php
require_once '../includes/functions.php';
check_login();

$type = $_GET['type'] ?? 'book';
$title_map = [
    'book' => 'Add Book',
    'author' => 'Add Author',
    'category' => 'Add Category',
    'user' => 'Add Admin'
];
$page_title = $title_map[$type] ?? 'Add Item';

// Restriction for adding users
if ($type === 'user' && !is_super_admin()) {
    header("Location: index.php");
    exit;
}

// Fetch helper data for Book form
$authors = [];
$categories = [];
if ($type === 'book') {
    $authors = $pdo->query("SELECT * FROM authors ORDER BY name")->fetchAll();
    $categories = $pdo->query("SELECT * FROM categories ORDER BY category_name")->fetchAll();
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token($_POST['csrf_token']);
    
    try {
        if ($type === 'book') {
            $stmt = $pdo->prepare("INSERT INTO books (title, author_id, category_id, publication_year, isbn) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                sanitize($_POST['title']),
                $_POST['author_id'],
                $_POST['category_id'],
                $_POST['publication_year'],
                sanitize($_POST['isbn'])
            ]);
            set_flash_message('success', 'Book added successfully!');
            header("Location: index.php");
            exit;

        } elseif ($type === 'author') {
            $stmt = $pdo->prepare("INSERT INTO authors (name) VALUES (?)");
            $stmt->execute([sanitize($_POST['name'])]);
            set_flash_message('success', 'Author added successfully!');
            header("Location: index.php?view=authors");
            exit;

        } elseif ($type === 'category') {
            $stmt = $pdo->prepare("INSERT INTO categories (category_name) VALUES (?)");
            $stmt->execute([sanitize($_POST['category_name'])]);
            set_flash_message('success', 'Category added successfully!');
            header("Location: index.php?view=categories");
            exit;

        } elseif ($type === 'user' && is_super_admin()) {
            // Check if username exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([sanitize($_POST['username'])]);
            if ($stmt->fetch()) {
                 set_flash_message('error', 'Username already exists.');
            } else {
                $passwordErr = validate_password($_POST['password']);
                if ($passwordErr !== true) {
                    set_flash_message('error', $passwordErr);
                } else {
                    $passwordHash = password_hash($_POST['password'], PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
                    $stmt->execute([
                        sanitize($_POST['username']), 
                        $passwordHash, 
                        $_POST['role']
                    ]);
                    set_flash_message('success', 'User added successfully!');
                    header("Location: users.php");
                    exit;
                }
            }
        }
    } catch (PDOException $e) {
        set_flash_message('error', "Database Error: " . $e->getMessage());
    }
}
?>

<?php require_once '../includes/header.php'; ?>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h2><?php echo $page_title; ?></h2>
    
    <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">

        <?php if ($type === 'book'): ?>
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" required>
            </div>
            <div class="form-group">
                <label>Author</label>
                <select name="author_id" required>
                    <option value="">Select Author</option>
                    <?php foreach ($authors as $a): ?>
                        <option value="<?php echo $a['id']; ?>"><?php echo htmlspecialchars($a['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Category</label>
                <select name="category_id" required>
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['category_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Publication Year</label>
                <input type="number" name="publication_year" required min="1000" max="<?php echo date('Y'); ?>">
            </div>
            <div class="form-group">
                <label>ISBN</label>
                <input type="text" name="isbn" required>
            </div>

        <?php elseif ($type === 'author'): ?>
            <div class="form-group">
                <label>Author Name</label>
                <input type="text" name="name" required>
            </div>

        <?php elseif ($type === 'category'): ?>
            <div class="form-group">
                <label>Category Name</label>
                <input type="text" name="category_name" required>
            </div>

        <?php elseif ($type === 'user'): ?>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required minlength="6" pattern=".*[^a-zA-Z0-9].*" title="Password must be at least 6 characters long and contain at least one special character.">
            </div>
            <div class="form-group">
                <label>Role</label>
                <select name="role">
                    <option value="admin">Admin</option>
                </select>

            </div>
        <?php endif; ?>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
