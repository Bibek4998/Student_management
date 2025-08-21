<?php
include('../config/config.php');

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header('Location: ../auth/login.php');
    exit();
}

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $student_id = $_POST['student_id'];
    $class = $_POST['class'];
    $section = $_POST['section'];

    $query = "UPDATE students SET class='$class', section='$section' WHERE student_id=$student_id";
    if(mysqli_query($conn, $query)){
        $_SESSION['message'] = "Class assigned successfully";
        header('Location: assign_class.php');
        exit();
    } else {
        $error = "Error: ".mysqli_error($conn);
    }
}

// Fetch students without class assignment
$result = mysqli_query($conn, "SELECT s.student_id, u.full_name, s.class, s.section 
                               FROM students s
                               JOIN users u ON s.user_id = u.id
                               ORDER BY u.full_name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Assign Classes</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Assign Students to Classes</h1>
        <nav>
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="../auth/logout.php">Logout</a>
        </nav>
    </header>

    <?php if(isset($_SESSION['message'])) echo "<p style='color:green'>".$_SESSION['message']."</p>"; unset($_SESSION['message']); ?>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <table border="1" cellpadding="5">
        <tr>
            <th>Student Name</th>
            <th>Class</th>
            <th>Section</th>
            <th>Action</th>
        </tr>
        <?php while($student = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $student['full_name']; ?></td>
                <form method="post">
                    <td>
                        <input type="text" name="class" value="<?php echo $student['class']; ?>" required>
                    </td>
                    <td>
                        <input type="text" name="section" value="<?php echo $student['section']; ?>" required>
                    </td>
                    <td>
                        <input type="hidden" name="student_id" value="<?php echo $student['student_id']; ?>">
                        <button type="submit">Assign</button>
                    </td>
                </form>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
