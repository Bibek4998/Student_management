<?php include(__DIR__.'/../includes/header.php'); ?>
<?php 
include(__DIR__ . '/../config/config.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header('Location: ../auth/login.php');
    exit();
}

// Get teacher_id
$result = mysqli_query($conn, "SELECT teacher_id FROM teachers WHERE user_id=" . $_SESSION['user_id']);
$teacher = mysqli_fetch_assoc($result);
$_SESSION['teacher_id'] = $teacher['teacher_id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subject_id = $_POST['subject_id'];
    $student_id = $_POST['student_id'];
    $grade = $_POST['grade'];
    $remarks = $_POST['remarks'];
    
    $query = "INSERT INTO grades (student_id, subject_id, grade, remarks, recorded_by) 
              VALUES ($student_id, $subject_id, '$grade', '$remarks', ".$_SESSION['teacher_id'].")
              ON DUPLICATE KEY UPDATE grade='$grade', remarks='$remarks'";
    mysqli_query($conn, $query);
    
    $_SESSION['message'] = "Grade saved successfully";
    header('Location: manage_grades.php');
    exit();
}

// Get subjects taught by this teacher
$subjects = mysqli_query($conn, "SELECT subject_id, subject_name, class 
                                 FROM subjects 
                                 WHERE teacher_id=" . $_SESSION['teacher_id'] . "
                                 ORDER BY class, subject_name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Grades</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header>
    <h1>Manage Grades</h1>
    <nav>
        <a href="teacher_dashboard.php">Dashboard</a>
        <a href="../auth/logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <?php if(isset($_SESSION['message'])) echo "<p style='color:green'>".$_SESSION['message']."</p>"; unset($_SESSION['message']); ?>

    <form method="post">
    <div class="row">
      <div>
        <label>Semester</label>
        <select id="semesterSelect">
          <option value="">-- Select Semester --</option>
          <option value='1'>1</option>
<option value='2'>2</option>
<option value='3'>3</option>
<option value='4'>4</option>
<option value='5'>5</option>
<option value='6'>6</option>
<option value='7'>7</option>
<option value='8'>8</option>
        </select>
      </div>
      <div>
        <label>Section (optional)</label>
        <select id="sectionSelect">
          <option value="">All</option>
          <option value="A">A</option>
          <option value="B">B</option>
          <option value="C">C</option>
        </select>
      </div>
    </div>
    
        <div class="form-group">
            <label>Select Subject:</label>
            <select name="subject_id" id="subjectSelect" required><option value="">-- Select Subject --</option></select>
        </div>
        
        <div class="form-group">
            <label>Select Student:</label>
            <select name="student_id" id="studentSelect" required>
                <option value="">-- Select Student --</option>
                <!-- Students will be loaded dynamically via AJAX -->
            </select>
        </div>
        
        <div class="form-group">
            <label>Grade:</label>
            <input type="text" name="grade" required>
        </div>
        
        <div class="form-group">
            <label>Remarks:</label>
            <textarea name="remarks"></textarea>
        </div>
        
        <button type="submit">Save Grade</button>
    </form>
</div>

<script>
// Load students dynamically based on subject/class
document.getElementById('subjectSelect').addEventListener('change', function() {
    const subjectId = this.value;
    if(!subjectId) return;

    fetch('get_students.php?subject_id=' + subjectId)
        .then(res => res.text())
        .then(html => {
            const select = document.getElementById('studentSelect');
            select.innerHTML = "<option value=''>-- Select Student --</option>" + html.replace(/<tr>|<\/tr>/g,'').replace(/<td><select.*?<\/select><\/td>/g, '');
            // Add value and name to options
            let rows = html.match(/<tr>(.*?)<\/tr>/g);
            if(rows) {
                rows.forEach(row => {
                    let match = row.match(/<td>(.*?)<\/td>/g);
                    if(match && match[0] && match[1]) {
                        let roll = match[0].replace(/<td>|<\/td>/g,'');
                        let name = match[1].replace(/<td>|<\/td>/g,'');
                        let option = document.createElement('option');
                        option.value = roll; // use roll as temp value
                        option.text = roll+' - '+name;
                        select.appendChild(option);
                    }
                });
            }
        });
});
</script>
</body>
</html>
<?php include(__DIR__.'/../includes/footer.php'); ?>

<script>
const semSel = document.getElementById('semesterSelect');
const secSel = document.getElementById('sectionSelect');
const subSel = document.getElementById('subjectSelect');

function loadSubjects(){
  subSel.innerHTML = '<option value="">-- Select Subject --</option>';
  if(!semSel.value) return;
  fetch('get_subjects.php?semester='+encodeURIComponent(semSel.value))
    .then(r=>r.text())
    .then(html=>{ subSel.innerHTML = '<option value="">-- Select Subject --</option>'+html; });
}

function loadStudents(){
  const sid = subSel.value;
  if(!sid) return;
  const sec = secSel.value ? '&section='+encodeURIComponent(secSel.value) : '';
  fetch('get_student.php?subject_id='+encodeURIComponent(sid)+sec)
    .then(r=>r.text())
    .then(html=>{
      const table = document.querySelector('.students-list table');
      if(table){
        table.innerHTML = `<tr><th>Roll No</th><th>Name</th><th>Status</th></tr>` + html;
      }
    });
}

semSel?.addEventListener('change', loadSubjects);
secSel?.addEventListener('change', loadStudents);
subSel?.addEventListener('change', loadStudents);
</script>
