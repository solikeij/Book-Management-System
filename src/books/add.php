<?php
ob_start(); // buffer output so header() redirects work even if config/db.php prints stray whitespace
// Backend: validate the 6 fields and INSERT a new book.
require_once __DIR__ . '/../config/db.php'; // provides $conn (mysqli)

$categories = $conn->query('SELECT id, name FROM categories ORDER BY name')->fetch_all(MYSQLI_ASSOC);

$old    = ['title' => '', 'author' => '', 'isbn' => '', 'category_id' => '', 'year_published' => '', 'quantity' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $field => $_) {
        $old[$field] = trim($_POST[$field] ?? '');
    }
    $old['isbn'] = preg_replace('/[\s-]/', '', $old['isbn']);

    if ($old['title'] === '' || strlen($old['title']) > 255) {
        $errors['title'] = 'Title is required (max 255 characters).';
    }
    if ($old['author'] === '' || strlen($old['author']) > 255) {
        $errors['author'] = 'Author is required (max 255 characters).';
    }
    if (!preg_match('/^(\d{10}|\d{13})$/', $old['isbn'])) {
        $errors['isbn'] = 'ISBN must be 10 or 13 digits.';
    }
    if (!ctype_digit((string) $old['category_id'])) {
        $errors['category_id'] = 'Select a category.';
    } else {
        $check = $conn->prepare('SELECT COUNT(*) FROM categories WHERE id = ?');
        $catCheckId = (int) $old['category_id'];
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
    if (!ctype_digit((string) $old['year_published']) || $old['year_published'] < 1000 || $old['year_published'] > $maxYear) {
        $errors['year_published'] = "Year must be between 1000 and $maxYear.";
    }
    if (!ctype_digit((string) $old['quantity'])) {
        $errors['quantity'] = 'Quantity must be a whole number, 0 or more.';
    }

    if (!$errors) {
        $stmt = $conn->prepare(
            'INSERT INTO books (title, author, isbn, category_id, year_published, quantity)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $catId = (int) $old['category_id'];
        $year  = (int) $old['year_published'];
        $qty   = (int) $old['quantity'];
        $stmt->bind_param('sssiii', $old['title'], $old['author'], $old['isbn'], $catId, $year, $qty);
        $stmt->execute();
        $stmt->close();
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
    <title>Add Book | Book Management System</title>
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
        <h1>Add Book</h1>

        <form method="post" action="">
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" value="<?= htmlspecialchars((string) $old['title']) ?>" required>
                <span class="error-msg"><?= htmlspecialchars($errors['title'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label for="author">Author</label>
                <input type="text" id="author" name="author" value="<?= htmlspecialchars((string) $old['author']) ?>" required>
                <span class="error-msg"><?= htmlspecialchars($errors['author'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label for="isbn">ISBN</label>
                <input type="text" id="isbn" name="isbn" value="<?= htmlspecialchars((string) $old['isbn']) ?>" required>
                <span class="error-msg"><?= htmlspecialchars($errors['isbn'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Select a category</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= (int) $c['id'] ?>" <?= (string) $old['category_id'] === (string) $c['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <span class="error-msg"><?= htmlspecialchars($errors['category_id'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label for="year_published">Year Published</label>
                <input type="number" id="year_published" name="year_published" value="<?= htmlspecialchars((string) $old['year_published']) ?>" required>
                <span class="error-msg"><?= htmlspecialchars($errors['year_published'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label for="quantity">Quantity</label>
                <input type="number" id="quantity" name="quantity" value="<?= htmlspecialchars((string) $old['quantity']) ?>" min="0" required>
                <span class="error-msg"><?= htmlspecialchars($errors['quantity'] ?? '') ?></span>
            </div>

            <button type="submit" class="btn btn-primary">Save Book</button>
            <a href="list.php" class="btn btn-secondary">Cancel</a>
        </form>
    </main>
</body>
</html>