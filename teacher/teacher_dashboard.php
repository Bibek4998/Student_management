<?php 
include('../config/config.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header('Location: ../auth/login.php');
    exit();
}

// Fetch teacher info
$query = "SELECT teacher_id FROM teachers WHERE user_id = " . $_SESSION['user_id'];
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $teacher = mysqli_fetch_assoc($result);
    $_SESSION['teacher_id'] = $teacher['teacher_id'];
} else {
    die("Teacher information not found. Please contact admin.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Teacher Dashboard</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Welcome, <?php echo $_SESSION['full_name']; ?> (Teacher)</h1>
        <nav>
            <a href="mark_attendance.php">Mark Attendance</a>
            <a href="manage_grades.php">Manage Grades</a>
            <a href="../auth/logout.php">Logout</a>
        </nav>
    </header>
    
    <div class="dashboard-container">
        <h2>Teacher Dashboard</h2>
        
        <section class="quick-actions">
            <h3>Quick Actions</h3>
            <a href="mark_attendance.php" class="action-btn">Mark Today's Attendance</a>
            <a href="manage_grades.php" class="action-btn">Enter Grades</a>
        </section>
        
        <section class="recent-activity">
            <h3>Recent Attendance Records</h3>
            <?php
            $query = "SELECT a.date, s.subject_name, COUNT(*) as students_present 
                      FROM attendance a 
                      JOIN subjects s ON a.subject_id = s.subject_id
                      WHERE a.recorded_by = " . $_SESSION['teacher_id'] . "
                      GROUP BY a.date, s.subject_name
                      ORDER BY a.date DESC LIMIT 5";
            $result = mysqli_query($conn, $query);
            
            if ($result && mysqli_num_rows($result) > 0) {
                echo "<table>";
                echo "<tr><th>Date</th><th>Subject</th><th>Students Present</th></tr>";
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $row['date'] . "</td>";
                    echo "<td>" . $row['subject_name'] . "</td>";
                    echo "<td>" . $row['students_present'] . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p>No recent attendance records found.</p>";
            }
            ?>
        </section>
    </div>
</body>
</html>
