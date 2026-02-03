<?php
// public/add.php
require_once __DIR__ . '/../includes/header.php';

// get departments for dropdown
$dept_stmt = $pdo->query("SELECT * FROM departments ORDER BY name");
$all_depts = $dept_stmt->fetchAll();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // verify csrf
    if (!verify_csrf_token($_POST['csrf_token'])) {
        die("CSRF validation failed");
    }

    // grab fields
    $sid = clean_input($_POST['student_id']);
    $fname = clean_input($_POST['first_name']);
    $lname = clean_input($_POST['last_name']);
    $email = clean_input($_POST['email']);
    $phone = clean_input($_POST['contact']);
    $gender = clean_input($_POST['gender']);
    $dob = clean_input($_POST['date_of_birth']);
    $dept_id = clean_input($_POST['department_id']);
    $sem = clean_input($_POST['current_semester']);

    // basic check
    if (empty($fname) || empty($email) || empty($sid)) {
        $errors[] = "Name, Email, and Student ID are required.";
    }

    if (empty($errors)) {
        try {
            $sql = "INSERT INTO students (student_id, first_name, last_name, email, contact, gender, date_of_birth, department_id, current_semester) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$sid, $fname, $lname, $email, $phone, $gender, $dob, $dept_id, $sem]);

            set_flash_message('success', 'Student added!');
            header("Location: students.php");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // duplicate entry
                $errors[] = "Student ID or Email already exists.";
            } else {
                $errors[] = "Database error: " . $e->getMessage();
            }
        }
    }
}
?>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <h3>Add New Student</h3>
    
    <?php if(!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach($errors as $err) echo "<div>$err</div>"; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">

        <div class="form-row">
            <div class="col">
                <label>Student ID</label>
                <input type="text" name="student_id" class="form-control" placeholder="e.g. 1001" required>
            </div>
            <div class="col">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
        </div>

        <div class="form-row">
            <div class="col">
                <label>First Name</label>
                <input type="text" name="first_name" class="form-control" required>
            </div>
            <div class="col">
                <label>Last Name</label>
                <input type="text" name="last_name" class="form-control" required>
            </div>
        </div>

        <div class="form-row">
            <div class="col">
                <label>Gender</label>
                <select name="gender" class="form-control">
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="col">
                <label>Date of Birth</label>
                <input type="date" name="date_of_birth" class="form-control">
            </div>
        </div>

        <div class="form-row">
            <div class="col">
                <label>Phone</label>
                <input type="text" name="contact" class="form-control">
            </div>
            <div class="col">
                <label>Department</label>
                <select name="department_id" class="form-control">
                    <option value="">-- Select --</option>
                    <?php foreach($all_depts as $d): ?>
                        <option value="<?php echo $d['id']; ?>"><?php echo htmlspecialchars($d['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="col">
                <label>Semester</label>
                <select name="current_semester" class="form-control">
                    <?php for($i=1; $i<=8; $i++) echo "<option value='$i'>Semester $i</option>"; ?>
                </select>
            </div>
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-primary">Save Student</button>
            <a href="students.php" class="btn" style="background:#ccc; color:#000;">Cancel</a>
        </div>
    </form>
</div>

<style>
    .form-row { display: flex; gap: 15px; margin-bottom: 15px; }
    .col { flex: 1; }
    .alert-error { background: #ffe6e6; color: #cc0000; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
