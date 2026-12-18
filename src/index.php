<?php
$totalBooks = '—';
$totalCategories = '—';
$dbStatus = 'Connected';
$recentBooks = [];

$dbFile = __DIR__ . '/config/db.php';
if (file_exists($dbFile)) {
    require_once $dbFile;
    if (isset($conn) && $conn instanceof mysqli) {
        try {
            $bookStmt = $conn->prepare('SELECT COUNT(*) FROM books');
            $bookStmt->execute();
            $bookCount = 0;
            $bookStmt->bind_result($bookCount);
            $bookStmt->fetch();
            $bookStmt->close();
            $totalBooks = (int) $bookCount;

            $catStmt = $conn->prepare('SELECT COUNT(*) FROM categories');
            $catStmt->execute();
            $catCount = 0;
            $catStmt->bind_result($catCount);
            $catStmt->fetch();
            $catStmt->close();
            $totalCategories = (int) $catCount;

            // Latest 5 books with their category name
            $listStmt = $conn->prepare(
                'SELECT b.id, b.title, b.author, c.name, b.year_published, b.quantity
                 FROM books b
                 LEFT JOIN categories c ON c.id = b.category_id
                 ORDER BY b.created_at DESC, b.id DESC
                 LIMIT 5'
            );
            $listStmt->execute();
            $listStmt->bind_result($bId, $bTitle, $bAuthor, $bCategory, $bYear, $bQty);
            while ($listStmt->fetch()) {
                $recentBooks[] = [
                    'id'       => $bId,
                    'title'    => $bTitle,
                    'author'   => $bAuthor,
                    'category' => $bCategory,
                    'year'     => $bYear,
                    'quantity' => $bQty,
                ];
            }
            $listStmt->close();
        } catch (mysqli_sql_exception $e) {
            $dbStatus = 'Tables not initialized yet';
        }
    }
} else {
    $dbStatus = 'Waiting for database config';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Management System</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <div><strong>Book Management System</strong></div>
        <nav>
            <a href="index.php">Home</a>
            <a href="books/list.php">Books</a>
            <a href="books/add.php">Add Book</a>
            <a href="categories/list.php">Categories</a>
        </nav>
    </header>

    <main class="container">
        <section class="summary">
            <h2>Library Overview</h2>
            <p>Database status: <strong><?= htmlspecialchars($dbStatus) ?></strong></p>
            <div class="stats">
                <div class="stat-card">
                    <h3>Total Books</h3>
                    <p><?= htmlspecialchars((string)$totalBooks) ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Categories</h3>
                    <p><?= htmlspecialchars((string)$totalCategories) ?></p>
                </div>
            </div>
        </section>

        <section class="recent-books">
            <h2>Recently Added Books</h2>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Year</th>
                            <th>Quantity</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($recentBooks) > 0): ?>
                            <?php foreach ($recentBooks as $book): ?>
                                <tr>
                                    <td><?= (int) $book['id'] ?></td>
                                    <td><?= htmlspecialchars($book['title']) ?></td>
                                    <td><?= htmlspecialchars($book['author']) ?></td>
                                    <td><?= htmlspecialchars($book['category'] ?? 'Uncategorized') ?></td>
                                    <td><?= (int) $book['year'] ?></td>
                                    <td><?= (int) $book['quantity'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6">No books yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <p><a href="books/list.php" class="btn btn-secondary">View all books</a></p>
        </section>

        <section class="quick-actions">
            <h2>Quick Actions</h2>
            <ul>
                <li><a href="books/list.php" class="btn btn-primary">View &amp; Search Books</a></li>
                <li><a href="books/add.php" class="btn btn-primary">Add a New Book</a></li>
                <li><a href="categories/list.php" class="btn btn-primary">Manage Categories</a></li>
            </ul>
        </section>
    </main>
</body>
</html>