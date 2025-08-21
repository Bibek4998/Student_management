<?php
include('../config/config.php');

// Make sure admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Records - Admin</title>
    <link rel="stylesheet" type="text/css" href="..\assets\css\style.css">
</head>
<body>
    <header>
        <h1>Admin Dashboard</h1>
        <nav>
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="manage_users.php">Manage Users</a>
            <a href="view_records.php">View Records</a>
            <a href="../auth/logout.php">Logout</a>
        </nav>
    </header>

    <div class="container">
        <h2>Student Records</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Roll Number</th>
                <th>Class</th>
                <th>Section</th>
            </tr>
            <?php
            $student_query = "SELECT s.student_id, u.full_name, s.roll_number, s.class, s.section
                              FROM students s
                              JOIN users u ON s.user_id = u.id
                              ORDER BY s.student_id";
            $student_result = mysqli_query($conn, $student_query);

            if ($student_result && mysqli_num_rows($student_result) > 0) {
                while ($student = mysqli_fetch_assoc($student_result)) {
                    echo "<tr>";
                    echo "<td>{$student['student_id']}</td>";
                    echo "<td>{$student['full_name']}</td>";
                    echo "<td>{$student['roll_number']}</td>";
                    echo "<td>{$student['class']}</td>";
                    echo "<td>{$student['section']}</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No student records found.</td></tr>";
            }
            ?>
        </table>

        <h2>Teacher Records</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
            </tr>
            <?php
            $teacher_query = "SELECT t.teacher_id, u.full_name
                              FROM teachers t
                              JOIN users u ON t.user_id = u.id
                              ORDER BY t.teacher_id";
            $teacher_result = mysqli_query($conn, $teacher_query);

            if ($teacher_result && mysqli_num_rows($teacher_result) > 0) {
                while ($teacher = mysqli_fetch_assoc($teacher_result)) {
                    echo "<tr>";
                    echo "<td>{$teacher['teacher_id']}</td>";
                    echo "<td>{$teacher['full_name']}</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='2'>No teacher records found.</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
