<?php
ob_start(); // buffer output so header() redirects work even if config/db.php prints stray whitespace
// Backend: validate and INSERT a new category.
require_once __DIR__ . '/../config/db.php'; // provides $conn (mysqli)

$name  = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');

    if ($name === '' || strlen($name) > 100) {
        $error = 'Category name is required (max 100 characters).';
    } else {
        try {
            $stmt = $conn->prepare('INSERT INTO categories (name) VALUES (?)');
            $stmt->bind_param('s', $name);
            $stmt->execute();
            $stmt->close();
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
    <title>Add Category | Book Management System</title>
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
        <h1>Add Category</h1>

        <form method="post" action="">
            <div class="form-group">
                <label for="name">Category Name</label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" required>
                <span class="error-msg"><?= htmlspecialchars($error) ?></span>
            </div>

            <button type="submit" class="btn btn-primary">Save Category</button>
            <a href="list.php" class="btn btn-secondary">Cancel</a>
        </form>
    </main>
</body>
</html>