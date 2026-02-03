<?php
require_once '../includes/functions.php';
check_login();

$type = $_GET['type'] ?? '';
$id = $_GET['id'] ?? 0;

if (!$id || !$type) {
    header("Location: index.php");
    exit;
}

try {
    if ($type === 'book') {
        $stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
        $stmt->execute([$id]);
        set_flash_message('success', 'Book deleted successfully.');
        header("Location: index.php");

    } elseif ($type === 'author') {
        // Optional: Check connection to books before delete or rely on DB Constraint
        $stmt = $pdo->prepare("DELETE FROM authors WHERE id = ?");
        $stmt->execute([$id]);
        set_flash_message('success', 'Author deleted successfully.');
        header("Location: index.php?view=authors");

    } elseif ($type === 'category') {
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        set_flash_message('success', 'Category deleted successfully.');
        header("Location: index.php?view=categories");

    } elseif ($type === 'user') {
        if (!is_super_admin()) {
            set_flash_message('error', 'Unauthorized action.');
            header("Location: index.php");
            exit;
        }
        if ($id == $_SESSION['user_id']) {
            set_flash_message('error', 'Cannot delete yourself.');
        } else {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$id]);
            set_flash_message('success', 'User deleted successfully.');
        }
        header("Location: users.php");
    } else {
        header("Location: index.php");
    }
} catch (PDOException $e) {
    set_flash_message('error', "Deletion Failed: " . $e->getMessage());
    header("Location: " . $_SERVER['HTTP_REFERER']);
}
exit;
?>
