<?php
ob_start(); // buffer output so header() redirects work even if config/db.php prints stray whitespace
// Backend: load one category (SELECT) and save changes (UPDATE).
require_once __DIR__ . '/../config/db.php'; // provides $conn (mysqli)

$id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);

$stmt = $conn->prepare('SELECT id, name FROM categories WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$category = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$category) {
    header('Location: list.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category['name'] = trim($_POST['name'] ?? '');

    if ($category['name'] === '' || strlen($category['name']) > 100) {
        $error = 'Category name is required (max 100 characters).';
    } else {
        try {
            $update = $conn->prepare('UPDATE categories SET name = ? WHERE id = ?');
            $update->bind_param('si', $category['name'], $id);
            $update->execute();
            $update->close();
            header('Location: list.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                $error = 'That category already exists.';
            } else {
                throw $e;
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category | Book Management System</title>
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
        <h1>Update Category</h1>

        <form method="post" action="">
            <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
            <div class="form-group">
                <label for="name">Category Name</label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($category['name']) ?>" required>
                <span class="error-msg"><?= htmlspecialchars($error) ?></span>
            </div>

            <button type="submit" class="btn btn-warning">Update Category</button>
            <a href="list.php" class="btn btn-secondary">Cancel</a>
        </form>
    </main>
</body>
</html>