<?php
require_once '../includes/functions.php';
check_login(); 

// Handle Ajax Request
if (isset($_GET['ajax']) && isset($_GET['q'])) {
    $q = "%" . sanitize($_GET['q']) . "%";
    $stmt = $pdo->prepare("SELECT title FROM books WHERE title LIKE ? LIMIT 5");
    $stmt->execute([$q]);
    $results = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (count($results) > 0) {
        foreach ($results as $title) {
            echo "<li onclick=\"selectResult(this.innerText)\">" . htmlspecialchars($title) . "</li>";
        }
    } else {
        echo "<li style='color: #888; cursor: default;'>No books found</li>";
    }

    exit; 
}

// Handle Search Logic
$books = [];
$searchParams = $_GET; 

if (!empty($_GET)) {
    $query = "SELECT b.*, a.name as author_name, c.category_name 
              FROM books b 
              LEFT JOIN authors a ON b.author_id = a.id 
              LEFT JOIN categories c ON b.category_id = c.id 
              WHERE 1=1";
    
    $params = [];

    // Simple Search (Title or Author)
    if (!empty($_GET['q_simple'])) {
        $query .= " AND (b.title LIKE ? OR a.name LIKE ?)";
        $searchVal = "%" . $_GET['q_simple'] . "%";
        $params[] = $searchVal;
        $params[] = $searchVal;
    }

    // Advanced Search
    if (!empty($_GET['q_category'])) {
        $query .= " AND c.id = ?";
        $params[] = $_GET['q_category'];
    }

    if (!empty($_GET['q_year'])) {
        $query .= " AND b.publication_year = ?";
        $params[] = $_GET['q_year'];
    }

    // Specific field searches (if used)
    if (!empty($_GET['q_title'])) {
        $query .= " AND b.title LIKE ?";
        $params[] = "%" . $_GET['q_title'] . "%";
    }

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $books = $stmt->fetchAll();
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY category_name")->fetchAll();
?>

<?php require_once '../includes/header.php'; ?>

<style>
    /* Localized Layout Styles */
    .search-layout-wrapper {
        padding: 20px;
    }
    .search-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        margin-top: 20px;
    }
    .search-section h3 {
        margin-bottom: 20px;
        border-bottom: 2px solid #eee;
        padding-bottom: 10px;
    }
</style>

<div class="card search-layout-wrapper">
    <h2>Search Books</h2>
    
    <div class="search-grid">
        <!-- Simple Search Section -->
        <div class="search-section">
            <h3>Simple Search</h3>
            <form method="GET" action="">
                <div class="form-group">
                    <label>Title or Author</label>
                    <input type="text" id="ajax-search" name="q_simple" value="<?php echo htmlspecialchars($searchParams['q_simple'] ?? ''); ?>" placeholder="Type to search..." autocomplete="off">
                    <ul id="search-results"></ul>
                </div>
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
        </div>

        <!-- Advanced Search Section -->
        <div class="search-section">
            <h3>Advanced Search</h3>
            <form method="GET" action="">
                <div class="form-group">
                    <label>Category</label>
                    <select name="q_category">
                        <option value="">Any Category</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?php echo $c['id']; ?>" <?php echo ($searchParams['q_category'] ?? '') == $c['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($c['category_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Publication Year</label>
                    <input type="number" name="q_year" value="<?php echo htmlspecialchars($searchParams['q_year'] ?? ''); ?>" placeholder="Unknown">
                </div>
                
                <button type="submit" class="btn btn-secondary">Advanced Filter</button>
            </form>
        </div>
    </div>

    <!-- Results Section -->
    <?php if (!empty($_GET)): ?>
        <hr style="margin: 40px 0; border: 0; border-top: 1px solid #eee;">
        <h3>Search Results (<?php echo count($books); ?>)</h3>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Year</th>
                    <th>ISBN</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($books) > 0): ?>
                    <?php foreach ($books as $book): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($book['title']); ?></td>
                        <td><?php echo htmlspecialchars($book['author_name'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($book['category_name'] ?? 'N/A'); ?></td>
                        <td><?php echo $book['publication_year']; ?></td>
                        <td><?php echo htmlspecialchars($book['isbn']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" style="text-align: center; padding: 30px;">No books found matching your criteria.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>


<?php require_once '../includes/footer.php'; ?>


