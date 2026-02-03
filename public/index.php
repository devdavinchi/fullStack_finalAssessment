<?php
// public/index.php
require_once __DIR__ . '/../includes/header.php';

// Get quick stats
$total_students = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$total_courses = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$total_depts = $pdo->query("SELECT COUNT(*) FROM departments")->fetchColumn();

// Fetch recent students
$recent_stmt = $pdo->query("SELECT * FROM students ORDER BY id DESC LIMIT 5");
$recents = $recent_stmt->fetchAll();
?>

<div class="dashboard-grid">
    <div class="card stat-card">
        <h3>Total Students</h3>
        <p class="stat-number"><?php echo $total_students; ?></p>
    </div>
    <div class="card stat-card">
        <h3>Courses</h3>
        <p class="stat-number"><?php echo $total_courses; ?></p>
    </div>
    <div class="card stat-card">
        <h3>Departments</h3>
        <p class="stat-number"><?php echo $total_depts; ?></p>
    </div>
</div>

<div class="card" style="margin-top: 20px;">
    <h3>Recently Added Students</h3>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Joined</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($recents as $stu): ?>
            <tr>
                <td><?php echo htmlspecialchars($stu['student_id']); ?></td>
                <td><?php echo htmlspecialchars($stu['first_name'] . ' ' . $stu['last_name']); ?></td>
                <td><?php echo substr($stu['created_at'], 0, 10); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
