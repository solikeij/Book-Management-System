
<?php
$totalBooks = '—';
$totalCategories = '—';
$dbStatus = 'Connected';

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
    <link rel="stylesheet" href="assets/css/style.css">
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