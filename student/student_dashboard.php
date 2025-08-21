<?php 
require_once __DIR__ . '/../config/config.php';

// Check if user is logged in and is a student
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header('Location: ../auth/login.php');
    exit();
}

// Get student info safely
$query = "SELECT student_id, roll_number, semester, section FROM students WHERE user_id = " . $_SESSION['user_id'];
$result = mysqli_query($conn, $query);

$student = $result ? mysqli_fetch_assoc($result) : null;

if ($student) {
    $_SESSION['student_id'] = $student['student_id'];
    $roll_number = $student['roll_number'];
    $semester = $student['semester'];
    $section = $student['section'];
} else {
    $roll_number = $semester = $section = 'Not assigned';
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" type="text/css" href="..\assets\css\style.css">
</head>
<body>
    <header>
        <h1>Welcome, <?php echo ($_SESSION['full_name']); ?> (Student)</h1>
        <p>
    Roll No: <?php echo ($roll_number); ?> | 
    Semester: <?php echo ($semester); ?> | 
    Section: <?php echo ($section); ?>
</p>

        <nav>
            <a href="view_attendance.php">My Attendance</a>
            <a href="view_grades.php">My Grades</a>
            <a href="..\auth\logout.php">Logout</a>
        </nav>
    </header>
    
    <div class="dashboard-container">
        <h2>Student Dashboard</h2>
        
        <section class="attendance-summary">
            <h3>Attendance Summary</h3>
            <?php
            if ($student) {
                $query = "SELECT 
                            COUNT(*) as total_days,
                            SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_days,
                            SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent_days,
                            SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_days
                          FROM attendance 
                          WHERE student_id = " . $_SESSION['student_id'];
                $result = mysqli_query($conn, $query);
                $attendance = $result ? mysqli_fetch_assoc($result) : null;
                
                if ($attendance && $attendance['total_days'] > 0) {
                    $attendance_percentage = round(($attendance['present_days'] / $attendance['total_days']) * 100, 2);
                    echo "<div class='attendance-stats'>";
                    echo "<p>Total Days: " . $attendance['total_days'] . "</p>";
                    echo "<p>Present: " . $attendance['present_days'] . "</p>";
                    echo "<p>Absent: " . $attendance['absent_days'] . "</p>";
                    echo "<p>Late: " . $attendance['late_days'] . "</p>";
                    echo "<p>Attendance Percentage: " . $attendance_percentage . "%</p>";
                    echo "</div>";
                } else {
                    echo "<p>You have no attendance records yet.</p>";
                }
            } else {
                echo "<p>Student information not found.</p>";
            }
            ?>
        </section>
        
        <section class="grade-summary">
            <h3>Grade Summary</h3>
            <?php
            if ($student) {
                $query = "SELECT s.subject_name, g.grade, g.remarks 
                          FROM grades g
                          JOIN subjects s ON g.subject_id = s.subject_id
                          WHERE g.student_id = " . $_SESSION['student_id'] . "
                          ORDER BY s.subject_name";
                $result = mysqli_query($conn, $query);
                
                if ($result && mysqli_num_rows($result) > 0) {
                    echo "<table>";
                    echo "<tr><th>Subject</th><th>Grade</th><th>Remarks</th></tr>";
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . ($row['subject_name']) . "</td>";
                        echo "<td>" . ($row['grade']) . "</td>";
                        echo "<td>" . ($row['remarks']) . "</td>";
                        echo "</tr>";
                    }
                    echo "</table>";
                } else {
                    echo "<p>No grades recorded yet.</p>";
                }
            } else {
                echo "<p>Student information not found.</p>";
            }
            ?>
        </section>
    </div>
</body>
</html>
