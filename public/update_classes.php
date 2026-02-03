<?php
require_once __DIR__ . '/../config/db.php';

try {
    echo "Starting database update...<br>";

    // Disable FK checks to allow clearing classes
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
    
    // Clear classes
    echo "Clearing classes table...<br>";
    $pdo->exec("TRUNCATE TABLE classes");
    
    // Enable FK checks
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

    // Add semester column if it doesn't exist
    echo "Checking schema...<br>";
    $col_exists = false;
    try {
        $pdo->query("SELECT semester FROM classes LIMIT 1");
        $col_exists = true;
        echo "Column 'semester' already exists.<br>";
    } catch (Exception $e) {
        $col_exists = false;
    }

    if (!$col_exists) {
        $pdo->exec("ALTER TABLE classes ADD COLUMN semester INT NOT NULL AFTER department_id");
        echo "Added 'semester' column to classes table.<br>";
    }

    echo "<h3 style='color: green;'>Database updated successfully!</h3>";
    echo "<a href='classes.php'>Go to Classes</a>";

} catch (PDOException $e) {
    echo "<h3 style='color: red;'>Update Failed: " . $e->getMessage() . "</h3>";
}
?>
