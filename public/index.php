 <?php
require_once '../includes/functions.php';
check_login();

// Handle tab selection
$view = $_GET['view'] ?? 'books';

// Fetch Data based on view
if ($view === 'authors') {
    $stmt = $pdo->query("SELECT * FROM authors ORDER BY name ASC");
    $authors = $stmt->fetchAll();
} elseif ($view === 'categories') {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY category_name ASC");
    $categories = $stmt->fetchAll();
} else {
    // Default: Books
    $stmt = $pdo->query("
        SELECT b.*, a.name as author_name, c.category_name 
        FROM books b 
        LEFT JOIN authors a ON b.author_id = a.id 
        LEFT JOIN categories c ON b.category_id = c.id 
        ORDER BY b.id DESC
    ");
    $books = $stmt->fetchAll();
}
?> 

<?php require_once '../includes/header.php'; ?>

<div class="card">
    <div style="margin-bottom: 20px;">
        <a href="index.php?view=books" class="btn <?php echo $view === 'books' ? 'btn-primary' : 'btn-secondary'; ?>">Books</a>
        <a href="index.php?view=authors" class="btn <?php echo $view === 'authors' ? 'btn-primary' : 'btn-secondary'; ?>">Authors</a>
        <a href="index.php?view=categories" class="btn <?php echo $view === 'categories' ? 'btn-primary' : 'btn-secondary'; ?>">Categories</a>
    </div>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <?php if ($view === 'authors'): ?>
            <h2> Author Management</h2>
            <a href="add.php?type=author" class="btn btn-primary">+ Add Author</a>
        <?php elseif ($view === 'categories'): ?>
            <h2> Category Management</h2>
            <a href="add.php?type=category" class="btn btn-primary">+ Add Category</a>
        <?php else: ?>
            <h2> Book Management</h2>
            <a href="add.php?type=book" class="btn btn-primary">+ Add Book</a>
        <?php endif; ?>
    </div>

    <?php if ($view === 'authors'): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($authors as $author): ?>
                <tr>
                    <td><?php echo $author['id']; ?></td>
                    <td><?php echo htmlspecialchars($author['name']); ?></td>
                    <td>
                        <a href="edit.php?type=author&id=<?php echo $author['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                        <a href="delete.php?type=author&id=<?php echo $author['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure? This may affect linked books.');">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php elseif ($view === 'categories'): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><?php echo $cat['id']; ?></td>
                    <td><?php echo htmlspecialchars($cat['category_name']); ?></td>
                    <td>
                        <a href="edit.php?type=category&id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                        <a href="delete.php?type=category&id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure? This may affect linked books.');">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Year</th>
                    <th>ISBN</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($books) > 0): ?>
                    <?php foreach ($books as $book): ?>
                    <tr>
                        <td><?php echo $book['id']; ?></td>
                        <td><?php echo htmlspecialchars($book['title']); ?></td>
                        <td><?php echo htmlspecialchars($book['author_name'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($book['category_name'] ?? 'N/A'); ?></td>
                        <td><?php echo $book['publication_year']; ?></td>
                        <td><?php echo htmlspecialchars($book['isbn']); ?></td>
                        <td>
                            <a href="edit.php?type=book&id=<?php echo $book['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                            <a href="delete.php?type=book&id=<?php echo $book['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">No books found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>


<?php require_once '../includes/footer.php'; ?>
