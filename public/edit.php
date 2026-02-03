<?php
// public/edit.php
require_once __DIR__ . '/../includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: students.php");
    exit;
}

$id = $_GET['id'];
$errors = [];

// Fetch current data
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$stu = $stmt->fetch();

if (!$stu) {
    die("Student not found");
}

// Fetch deps
$depts = $pdo->query("SELECT * FROM departments ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'])) die("Invalid CSRF");

    $sid = clean_input($_POST['student_id']);
    $fname = clean_input($_POST['first_name']);
    $lname = clean_input($_POST['last_name']);
    $email = clean_input($_POST['email']);
    $phone = clean_input($_POST['contact']);
    $gender = clean_input($_POST['gender']);
    $dob = clean_input($_POST['date_of_birth']);
    $dept_id = clean_input($_POST['department_id']);
    $sem = clean_input($_POST['current_semester']);

    if (!$fname || !$email) {
        $errors[] = "Name and email required.";
    }

    if (empty($errors)) {
        try {
            $sql = "UPDATE students SET student_id=?, first_name=?, last_name=?, email=?, contact=?, gender=?, date_of_birth=?, department_id=?, current_semester=? WHERE id=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$sid, $fname, $lname, $email, $phone, $gender, $dob, $dept_id, $sem, $id]);
            
            set_flash_message('success', 'Student updated.');
            header("Location: students.php");
            exit;
        } catch (Exception $e) {
            $errors[] = "Error updating: " . $e->getMessage();
        }
    }
}
?>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <h3>Edit Student: <?php echo htmlspecialchars($stu['first_name']); ?></h3>

    <?php if(!empty($errors)): ?>
        <div style="background:#f8d7da; color:#721c24; padding:10px; margin-bottom:15px; border-radius:4px;">
            <?php foreach($errors as $e) echo $e."<br>"; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">

        <div class="row">
            <div class="half">
                <label>Student ID</label>
                <input type="text" name="student_id" class="form-control" value="<?php echo htmlspecialchars($stu['student_id']); ?>">
            </div>
            <div class="half">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($stu['email']); ?>">
            </div>
        </div>

        <div class="row">
            <div class="half">
                <label>First Name</label>
                <input type="text" name="first_name" class="form-control" value="<?php echo htmlspecialchars($stu['first_name']); ?>">
            </div>
            <div class="half">
                <label>Last Name</label>
                <input type="text" name="last_name" class="form-control" value="<?php echo htmlspecialchars($stu['last_name']); ?>">
            </div>
        </div>

        <div class="row">
            <div class="half">
                <label>Gender</label>
                <select name="gender" class="form-control">
                    <option value="Male" <?php if($stu['gender']=='Male') echo 'selected'; ?>>Male</option>
                    <option value="Female" <?php if($stu['gender']=='Female') echo 'selected'; ?>>Female</option>
                    <option value="Other" <?php if($stu['gender']=='Other') echo 'selected'; ?>>Other</option>
                </select>
            </div>
            <div class="half">
                <label>Birth Date</label>
                <input type="date" name="date_of_birth" class="form-control" value="<?php echo $stu['date_of_birth']; ?>">
            </div>
        </div>

        <div class="row">
            <div class="half">
                <label>Department</label>
                <select name="department_id" class="form-control">
                    <option value="">-- None --</option>
                    <?php foreach($depts as $d): ?>
                        <option value="<?php echo $d['id']; ?>" <?php if($stu['department_id'] == $d['id']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($d['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="half">
                <label>Semester</label>
                <select name="current_semester" class="form-control">
                    <?php for($i=1; $i<=8; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php if($stu['current_semester'] == $i) echo 'selected'; ?>>
                            Semester <?php echo $i; ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="half">
                <label>Contact Num</label>
                <input type="text" name="contact" class="form-control" value="<?php echo htmlspecialchars($stu['contact']); ?>">
            </div>
        </div>

        <br>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="students.php" class="btn" style="background:#eee; color:black;">Cancel</a>
    </form>
</div>

<style>
    .row { display: flex; gap: 15px; margin-bottom: 10px; }
    .half { flex: 1; }
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
