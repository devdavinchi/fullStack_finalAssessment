<?php
// public/departments.php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/db.php';

// Handle Add Department
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_department'])) {
    if (verify_csrf_token($_POST['csrf_token'])) {
        $name = clean_input($_POST['name']);
        $code = clean_input($_POST['code']);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO departments (name, code) VALUES (?, ?)");
            $stmt->execute([$name, $code]);
            set_flash_message('success', 'Department added successfully.');
        } catch (Exception $e) {
            if ($e->getCode() == 23000) {
                set_flash_message('error', 'Department with this name or code already exists.');
            } else {
                set_flash_message('error', 'Error adding department: ' . $e->getMessage());
            }
        }
    }
}

// Fetch Departments
$stmt = $pdo->query("SELECT * FROM departments ORDER BY name");
$departments = $stmt->fetchAll();
?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h3>Departments</h3>
        <button class="btn btn-primary" onclick="document.getElementById('addDeptForm').style.display='block'">+ Add Department</button>
    </div>
    
    <div id="addDeptForm" style="display:none; margin-top: 20px; padding: 20px; border: 1px solid #eee;">
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
            <input type="hidden" name="add_department" value="1">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <input type="text" name="name" placeholder="Department Name (e.g. Computer Science)" class="form-control" required>
                <input type="text" name="code" placeholder="Code (e.g. CS)" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-top: 10px;">Save Department</button>
        </form>
    </div>

    <table class="table" style="margin-top: 20px;">
        <thead>
            <tr>
                <th>Code</th>
                <th>Name</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($departments as $dept): ?>
            <tr>
                <td><?php echo htmlspecialchars($dept['code']); ?></td>
                <td><?php echo htmlspecialchars($dept['name']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
