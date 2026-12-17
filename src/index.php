<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Management System</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="navbar">
        <h1>Book Management System</h1>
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
            <div class="stats">
                <div class="stat-card">
                    <h3>Total Books</h3>
                    <p>—</p>
                </div>
                <div class="stat-card">
                    <h3>Total Categories</h3>
                    <p>—</p>
                </div>
            </div>
        </section>

        <section class="quick-actions">
            <h2>Quick Actions</h2>
            <ul>
                <li><a href="books/list.php" class="btn-primary">View &amp; Search Books</a></li>
                <li><a href="books/add.php" class="btn-primary">Add a New Book</a></li>
                <li><a href="categories/list.php" class="btn-primary">Manage Categories</a></li>
            </ul>
        </section>
    </main>
</body>
</html>