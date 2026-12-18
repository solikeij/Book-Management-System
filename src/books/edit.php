<?php
ob_start(); // buffer output so header() redirects work even if config/db.php prints stray whitespace
// Backend: load one book (SELECT) and save changes (UPDATE).
require_once __DIR__ . '/../config/db.php'; // provides $conn (mysqli)

$id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);

$stmt = $conn->prepare(
    'SELECT id, title, author, isbn, category_id, year_published, quantity FROM books WHERE id = ?'
);
$stmt->bind_param('i', $id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$book) {
    header('Location: list.php');
    exit;
}

$categories = $conn->query('SELECT id, name FROM categories ORDER BY name')->fetch_all(MYSQLI_ASSOC);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['title', 'author', 'isbn', 'category_id', 'year_published', 'quantity'] as $field) {
        $book[$field] = trim($_POST[$field] ?? '');
    }
    $book['isbn'] = preg_replace('/[\s-]/', '', $book['isbn']);

    if ($book['title'] === '' || strlen($book['title']) > 255) {
        $errors['title'] = 'Title is required (max 255 characters).';
    }
    if ($book['author'] === '' || strlen($book['author']) > 255) {
        $errors['author'] = 'Author is required (max 255 characters).';
    }
    if (!preg_match('/^(\d{10}|\d{13})$/', $book['isbn'])) {
        $errors['isbn'] = 'ISBN must be 10 or 13 digits.';
    }
    if (!ctype_digit((string) $book['category_id'])) {
        $errors['category_id'] = 'Select a category.';
    } else {
        $check = $conn->prepare('SELECT COUNT(*) FROM categories WHERE id = ?');
        $catCheckId = (int) $book['category_id'];
        $check->bind_param('i', $catCheckId);
        $check->execute();
        $catCount = 0;
        $check->bind_result($catCount);
        $check->fetch();
        $check->close();
        if ($catCount === 0) {
            $errors['category_id'] = 'Select a valid category.';
        }
    }
    $maxYear = (int) date('Y') + 1;
    if (!ctype_digit((string) $book['year_published']) || $book['year_published'] < 1000 || $book['year_published'] > $maxYear) {
        $errors['year_published'] = "Year must be between 1000 and $maxYear.";
    }
    if (!ctype_digit((string) $book['quantity'])) {
        $errors['quantity'] = 'Quantity must be a whole number, 0 or more.';
    }

    if (!$errors) {
        $update = $conn->prepare(
            'UPDATE books
             SET title = ?, author = ?, isbn = ?, category_id = ?, year_published = ?, quantity = ?
             WHERE id = ?'
        );
        $catId = (int) $book['category_id'];
        $year  = (int) $book['year_published'];
        $qty   = (int) $book['quantity'];
        $update->bind_param('sssiiii', $book['title'], $book['author'], $book['isbn'], $catId, $year, $qty, $id);
        $update->execute();
        $update->close();
        header('Location: list.php');
        exit;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book | Book Management System</title>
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
        <h1>Update Book</h1>

        <form method="post" action="">
            <input type="hidden" name="id" value="<?= (int) $book['id'] ?>">
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" value="<?= htmlspecialchars((string) $book['title']) ?>" required>
                <span class="error-msg"><?= htmlspecialchars($errors['title'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label for="author">Author</label>
                <input type="text" id="author" name="author" value="<?= htmlspecialchars((string) $book['author']) ?>" required>
                <span class="error-msg"><?= htmlspecialchars($errors['author'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label for="isbn">ISBN</label>
                <input type="text" id="isbn" name="isbn" value="<?= htmlspecialchars((string) $book['isbn']) ?>" required>
                <span class="error-msg"><?= htmlspecialchars($errors['isbn'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Select a category</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= (int) $c['id'] ?>" <?= (string) $book['category_id'] === (string) $c['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <span class="error-msg"><?= htmlspecialchars($errors['category_id'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label for="year_published">Year Published</label>
                <input type="number" id="year_published" name="year_published" value="<?= htmlspecialchars((string) $book['year_published']) ?>" required>
                <span class="error-msg"><?= htmlspecialchars($errors['year_published'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label for="quantity">Quantity</label>
                <input type="number" id="quantity" name="quantity" value="<?= htmlspecialchars((string) $book['quantity']) ?>" min="0" required>
                <span class="error-msg"><?= htmlspecialchars($errors['quantity'] ?? '') ?></span>
            </div>

            <button type="submit" class="btn btn-warning">Update Book</button>
            <a href="list.php" class="btn btn-secondary">Cancel</a>
        </form>
    </main>
</body>
</html>