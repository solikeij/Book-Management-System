<?php
// Backend: list all categories.
require_once __DIR__ . '/../config/db.php'; // provides $conn (mysqli)

$categories = $conn->query('SELECT id, name FROM categories ORDER BY name')->fetch_all(MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories | Book Management System</title>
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
        <h1>Categories</h1>

        <p><a href="add.php" class="btn btn-primary">Add Category</a></p>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($categories): ?>
                        <?php foreach ($categories as $c): ?>
                            <tr>
                                <td><?= (int) $c['id'] ?></td>
                                <td><?= htmlspecialchars($c['name']) ?></td>
                                <td>
                                    <a href="edit.php?id=<?= (int) $c['id'] ?>" class="btn btn-warning">Edit</a>
                                    <form method="post" action="delete.php" style="display:inline"
                                          onsubmit="return confirm('Delete this category?');">
                                        <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3">No categories found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>