<?php
include('../config/config.php');

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header('Location: ../auth/login.php');
    exit();
}

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $teacher_id = $_POST['teacher_id'];
    $subject_name = $_POST['subject_name'];
    $semester = $_POST['semester'];

    $query = "INSERT INTO subjects (teacher_id, subject_name, semester) 
              VALUES ($teacher_id, '$subject_name', '$semester')";
    mysqli_query($conn, $query);
    $_SESSION['message'] = "Subject added successfully";
    header('Location: add_subject.php');
    exit();
}

// Fetch all teachers
$teachers = mysqli_query($conn, "SELECT t.teacher_id, u.full_name 
                                 FROM teachers t
                                 JOIN users u ON t.user_id = u.id
                                 ORDER BY u.full_name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Subject</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Add Subject</h1>
        <nav>
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="../auth/logout.php">Logout</a>
        </nav>
    </header>

    <?php if(isset($_SESSION['message'])) echo "<p style='color:green'>".$_SESSION['message']."</p>"; unset($_SESSION['message']); ?>

    <form method="post">
        <label>Select Teacher:</label>
        <select name="teacher_id" required>
            <option value="">--Select Teacher--</option>
            <?php while($t = mysqli_fetch_assoc($teachers)): ?>
                <option value="<?php echo $t['teacher_id']; ?>"><?php echo $t['full_name']; ?></option>
            <?php endwhile; ?>
        </select><br><br>

        <label>Subject Name:</label>
        <input type="text" name="subject_name" required><br><br>

        <label>Semester:</label>
        <input type="text" name="semester" required><br><br>

        <button type="submit">Add Subject</button>
    </form>
</body>
</html>
