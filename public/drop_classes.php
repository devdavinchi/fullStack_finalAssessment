<?php
require_once __DIR__ . '/../config/db.php';

echo "<h3>Starting Cleanup...</h3>";

try {
    // 1. Drop Foreign Key on students table
    // We need to find the constraint name first
    $stmt = $pdo->query("
        SELECT CONSTRAINT_NAME 
        FROM information_schema.KEY_COLUMN_USAGE 
        WHERE TABLE_NAME = 'students' 
        AND COLUMN_NAME = 'class_id' 
        AND TABLE_SCHEMA = DATABASE()
    ");
    $fk = $stmt->fetchColumn();

    if ($fk) {
        echo "Dropping FK: $fk...<br>";
        $pdo->exec("ALTER TABLE students DROP FOREIGN KEY $fk");
    } else {
        echo "No Foreign Key found on student.class_id (or already dropped).<br>";
    }

    // 2. Drop Column class_id
    try {
        $pdo->exec("ALTER TABLE students DROP COLUMN class_id");
        echo "Dropped column class_id.<br>";
    } catch (Exception $e) {
        echo "Column class_id likely already dropped.<br>";
    }

    // 3. Drop Table classes
    $pdo->exec("DROP TABLE IF EXISTS classes");
    echo "Dropped table classes.<br>";

    // 4. Drop class column if it somehow exists (from older schema)
    try {
        $pdo->exec("ALTER TABLE students DROP COLUMN class");
        echo "Dropped column class (legacy).<br>";
    } catch (Exception $e) { 
        // ignore 
    }

    echo "<h3 style='color: green;'>Cleanup Complete!</h3>";
    echo "<a href='courses.php'>Go to Courses</a>";

} catch (PDOException $e) {
    echo "<h3 style='color: red;'>Error: " . $e->getMessage() . "</h3>";
}
?>
