<?php
// includes/header.php
require_once __DIR__ . '/../config/db.php';

// Redirect to login if not logged in and not on login page
$current_page = basename($_SERVER['PHP_SELF']);
if (!is_logged_in() && $current_page !== 'login.php') {
    header("Location: " . BASE_URL . "/public/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<?php if (is_logged_in()): ?>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <h3>Student Manager</h3>
            </div>
            <ul class="components">
                <li><a href="<?php echo BASE_URL; ?>/public/index.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="<?php echo BASE_URL; ?>/public/students.php"><i class="fas fa-user-graduate"></i> Students</a></li>
                <li><a href="<?php echo BASE_URL; ?>/public/courses.php"><i class="fas fa-book"></i> Courses</a></li>
                <!-- <li><a href="<?php echo BASE_URL; ?>/public/marks.php"><i class="fas fa-chart-bar"></i> Marks</a></li> -->
                <li><a href="<?php echo BASE_URL; ?>/public/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>

        <!-- Page Content -->
        <div class="main-content">
            <header>
                <div class="header-title">
                    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?></h2>
                </div>
                <div class="search-bar">
                    <input type="text" id="global-search" placeholder="Search students...">
                    <div id="search-results" class="search-dropdown"></div>
                </div>
            </header>
            <div class="container">
                <?php display_flash_message(); ?>
<?php endif; ?>
