<?php
// public/delete.php
require_once __DIR__ . '/../config/db.php';

require_login();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
        $stmt->execute([$id]);
        set_flash_message('success', 'Student deleted successfully.');
    } catch (PDOException $e) {
        set_flash_message('error', 'Could not delete student. They may have associated records.');
    }
}

header("Location: students.php");
exit();
?>
