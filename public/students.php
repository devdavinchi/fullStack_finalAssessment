<?php
// public/students.php
require_once __DIR__ . '/../includes/header.php';

// simple query to get students with their department names
$query = "SELECT s.*, d.name as dept_name 
          FROM students s 
          LEFT JOIN departments d ON s.department_id = d.id 
          ORDER BY s.id DESC";

$stmt = $pdo->query($query);
$students = $stmt->fetchAll();
?>

<div class="page-header">
    <h2>Student List</h2>
    <a href="add.php" class="btn btn-primary">+ Add New</a>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Student ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Department</th>
                <th>Semester</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $s): ?>
            <tr>
                <td><?php echo htmlspecialchars($s['student_id']); ?></td>
                <td>
                    <?php echo htmlspecialchars($s['first_name'] . ' ' . $s['last_name']); ?><br>
                    <small style="color: grey;"><?php echo htmlspecialchars($s['gender']); ?></small>
                </td>
                <td><?php echo htmlspecialchars($s['email']); ?></td>
                <td><?php echo htmlspecialchars($s['dept_name'] ?? '-'); ?></td>
                <td><?php echo $s['current_semester']; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $s['id']; ?>" class="btn-xs">Edit</a>
                    <a href="javascript:void(0)" class="btn-xs delete" onclick="showConfirm('Delete student <?php echo addslashes($s['first_name']); ?>?', function() { window.location.href='delete.php?id=<?php echo $s['id']; ?>'; })">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
            
            <?php if(count($students) == 0): ?>
            <tr><td colspan="6" style="text-align:center;">No students found yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<style>
    .btn-xs { padding: 4px 8px; background: #eee; border-radius: 4px; text-decoration: none; color: #333; font-size: 0.8em; }
    .btn-xs:hover { background: #ddd; }
    .btn-xs.delete { background: #ffdede; color: #c0392b; }
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
