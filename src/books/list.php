<?php
// Backend: list books with category JOIN, search by title/author, filter by category.
require_once __DIR__ . '/../config/db.php'; // provides $conn (mysqli)

$search     = trim($_GET['q'] ?? '');
$categoryId = (int) ($_GET['category'] ?? 0);

$categories = $conn->query('SELECT id, name FROM categories ORDER BY name')->fetch_all(MYSQLI_ASSOC);

$sql = 'SELECT b.id, b.title, b.author, b.isbn, c.name AS category_name, b.year_published, b.quantity
        FROM books b
        LEFT JOIN categories c ON c.id = b.category_id
        WHERE 1=1';
$types  = '';
$params = [];

if ($search !== '') {
    $sql .= ' AND (b.title LIKE ? OR b.author LIKE ?)';
    $like = '%' . $search . '%';
    $types .= 'ss';
    $params[] = $like;
    $params[] = $like;
}
if ($categoryId > 0) {
    $sql .= ' AND b.category_id = ?';
    $types .= 'i';
    $params[] = $categoryId;
}
$sql .= ' ORDER BY b.title';

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$books = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books | Book Management System</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <div><strong>Book Management System</strong></div>
        <nav>
            <a href="/index.php">Home</a>
            <a href="/books/list.php">Books</a>
            <a href="/books/add.php">Add Book</a>
            <a href="/categories/list.php">Categories</a>
        </nav>
    </header>

    <main class="container">
        <h1>Books</h1>

        <form class="filter-bar" method="get" action="list.php">
            <input type="text" name="q" placeholder="Search by title or author" value="<?= htmlspecialchars($search) ?>">
            <select name="category">
                <option value="">All categories</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= (int) $c['id'] ?>" <?= $categoryId === (int) $c['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="list.php" class="btn btn-secondary">Reset</a>
            <a href="add.php" class="btn btn-primary">Add Book</a>
        </form>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>ISBN</th>
                        <th>Category</th>
                        <th>Year</th>
                        <th>Quantity</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($books): ?>
                        <?php foreach ($books as $b): ?>
                            <tr>
                                <td><?= (int) $b['id'] ?></td>
                                <td><?= htmlspecialchars($b['title']) ?></td>
                                <td><?= htmlspecialchars($b['author']) ?></td>
                                <td><?= htmlspecialchars((string) $b['isbn']) ?></td>
                                <td><?= htmlspecialchars($b['category_name'] ?? 'Uncategorized') ?></td>
                                <td><?= (int) $b['year_published'] ?></td>
                                <td><?= (int) $b['quantity'] ?></td>
                                <td>
                                    <a href="edit.php?id=<?= (int) $b['id'] ?>" class="btn btn-warning">Edit</a>
                                    <form method="post" action="delete.php" style="display:inline"
                                          onsubmit="return confirm('Delete this book?');">
                                        <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="8">No books found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>