<?php
// public/search.php
require_once __DIR__ . '/../config/db.php';


header('Content-Type: application/json');

if (!isset($_GET['q'])) {
    echo json_encode([]);
    exit;
}

$query = trim($_GET['q']);
$query = "%$query%";

try {
    // Search by Name or Student ID
    $stmt = $pdo->prepare("SELECT id, student_id, first_name, last_name, email FROM students WHERE first_name LIKE ? OR last_name LIKE ? OR student_id LIKE ? OR email LIKE ? LIMIT 10");
    $stmt->execute([$query, $query, $query, $query]);
    $results = $stmt->fetchAll();

    echo json_encode($results);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
