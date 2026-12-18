<?php
ob_start(); // buffer output so header() redirects work even if config/db.php prints stray whitespace
// Backend: delete one book. Expects a POST request with "id".
require_once __DIR__ . '/../config/db.php'; // provides $conn (mysqli)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $stmt = $conn->prepare('DELETE FROM books WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
}

header('Location: list.php');
exit;