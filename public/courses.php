<?php
// public/courses.php
require_once __DIR__ . '/../includes/header.php';

// -- Actions --

// ADD Dept
if (isset($_POST['add_dept_btn'])) {
    if (verify_csrf_token($_POST['csrf_token'])) {
        try {
            $stmt = $pdo->prepare("INSERT INTO departments (name, code) VALUES (?, ?)");
            $stmt->execute([clean_input($_POST['dept_name']), clean_input($_POST['dept_code'])]);
            set_flash_message('success', 'New department added.');
        } catch (Exception $e) {
            set_flash_message('error', 'Error adding dept.');
        }
        header("Location: courses.php"); return;
    }
}

// DELETE Dept
if (isset($_GET['del_dept'])) {
    try {
        $pdo->prepare("DELETE FROM departments WHERE id=?")->execute([$_GET['del_dept']]);
        set_flash_message('success', 'Dept deleted.');
    } catch (Exception $e) {
        set_flash_message('error', 'Cannot delete dept with items in it.');
    }
    header("Location: courses.php"); return;
}

// ADD Course
if (isset($_POST['add_course_btn'])) {
    if (verify_csrf_token($_POST['csrf_token'])) {
        try {
            $stmt = $pdo->prepare("INSERT INTO courses (name, code, department_id) VALUES (?, ?, ?)");
            $stmt->execute([clean_input($_POST['course_name']), clean_input($_POST['course_code']), $_POST['parent_dept_id']]);
            set_flash_message('success', 'Course added.');
        } catch (Exception $e) {
            set_flash_message('error', 'Failed to add course.');
        }
        header("Location: courses.php"); return;
    }
}

// DELETE Course
if (isset($_GET['del_course'])) {
    $pdo->prepare("DELETE FROM courses WHERE id=?")->execute([$_GET['del_course']]);
    header("Location: courses.php");
    return;
}

// -- Load Data --
$depts = $pdo->query("SELECT * FROM departments ORDER BY name")->fetchAll();
$courses = $pdo->query("SELECT * FROM courses ORDER BY code")->fetchAll();

// Group them manually
$data = [];
foreach ($depts as $d) {
    $data[$d['id']] = ['info' => $d, 'courses' => []];
}
foreach ($courses as $c) {
    if (isset($data[$c['department_id']])) {
        $data[$c['department_id']]['courses'][] = $c;
    }
}
?>

<!-- Interface -->
<div style="margin-bottom: 20px;">
    <h2>Courses & Departments</h2>
    <br>
    <button onclick="document.getElementById('modalDept').style.display='block'" class="btn btn-primary">
        + New Department
    </button>
</div>

<div class="grid-layout">
    <?php foreach($data as $dept_id => $obj): ?>
    <div class="dept-box">
        <div class="box-header">
            <span><?php echo htmlspecialchars($obj['info']['name']); ?> (<?php echo htmlspecialchars($obj['info']['code']); ?>)</span>
            <a href="javascript:void(0)" onclick="showConfirm('Delete this department? It contains courses.', function() { window.location.href='?del_dept=<?php echo $dept_id; ?>'; })" style="color:white; float:right;">x</a>
        </div>
        <div class="box-content">
            <?php foreach($obj['courses'] as $crs): ?>
                <div class="course-row">
                    <b><?php echo htmlspecialchars($crs['code']); ?></b>: <?php echo htmlspecialchars($crs['name']); ?>
                    <a href="javascript:void(0)" onclick="showConfirm('Remove course: <?php echo addslashes($crs['name']); ?>?', function() { window.location.href='?del_course=<?php echo $crs['id']; ?>'; })" class="del-x">x</a>
                </div>
            <?php endforeach; ?>
            
            <?php if(empty($obj['courses'])) echo "<p class='muted'>No courses.</p>"; ?>

            <div style="margin-top:10px; border-top:1px dashed #ccc; padding-top:5px;">
                <button onclick="openCourseModal(<?php echo $dept_id; ?>)" class="btn-small">+ Add Course</button>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Modals -->

<!-- Add Dept Modal -->
<div id="modalDept" class="modal">
    <div class="modal-inner">
        <h3>Add Department</h3>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
            <input type="text" name="dept_name" placeholder="Name" class="full-width" required><br><br>
            <input type="text" name="dept_code" placeholder="Code (e.g. IT)" class="full-width" required><br><br>
            <button type="submit" name="add_dept_btn" class="btn btn-primary">Save</button>
            <button type="button" onclick="this.closest('.modal').style.display='none'" class="btn">Cancel</button>
        </form>
    </div>
</div>

<!-- Add Course Modal -->
<div id="modalCourse" class="modal">
    <div class="modal-inner">
        <h3>Add Course</h3>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
            <input type="hidden" name="parent_dept_id" id="target_dept_id">
            
            <input type="text" name="course_name" placeholder="Course Name" class="full-width" required><br><br>
            <input type="text" name="course_code" placeholder="Code (e.g. CS101)" class="full-width" required><br><br>
            
            <button type="submit" name="add_course_btn" class="btn btn-primary">Save Course</button>
            <button type="button" onclick="this.closest('.modal').style.display='none'" class="btn">Cancel</button>
        </form>
    </div>
</div>

<script>
function openCourseModal(id) {
    document.getElementById('target_dept_id').value = id;
    document.getElementById('modalCourse').style.display = 'block';
}
</script>

<style>
    .grid-layout { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
    .dept-box { background: white; border: 1px solid #ddd; border-radius: 5px; overflow: hidden; }
    .box-header { background: #34495e; color: white; padding: 10px; font-weight: bold; }
    .box-content { padding: 15px; }
    .course-row { padding: 5px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; }
    .del-x { color: red; text-decoration: none; font-weight: bold; }
    .btn-small { font-size: 0.8em; padding: 2px 5px; cursor: pointer; }
    .muted { color: #999; font-style: italic; }
    
    .modal { display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.5); }
    .modal-inner { background: white; width: 300px; margin: 100px auto; padding: 20px; border-radius: 5px; }
    .full-width { width: 100%; padding: 8px; box-sizing: border-box; }
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
