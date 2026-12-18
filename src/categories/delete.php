<?php
ob_start(); // buffer output so header() redirects work even if config/db.php prints stray whitespace
// Backend: delete one category. Expects a POST request with "id".
// books.category_id is ON DELETE SET NULL, so its books are kept.
require_once __DIR__ . '/../config/db.php'; // provides $conn (mysqli)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $stmt = $conn->prepare('DELETE FROM categories WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
}

header('Location: list.php');
exit;