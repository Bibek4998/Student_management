<?php 
require_once __DIR__ . '/../config/config.php';

// Check if user is logged in and is a student
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header('Location: ../auth/login.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Grades</title>
    <link rel="stylesheet" type="text/css" href="..\assests\css\style.css">
</head>
<body>
    <header>
        <h1>My Grades</h1>
        <nav>
            <a href="student_dashboard.php">Dashboard</a>
            <a href="../auth/logout.php">Logout</a>
        </nav>
    </header>
    
    <div class="container">
        <?php
        if (isset($_SESSION['student_id'])) {
            $query = "SELECT s.subject_name, g.grade, g.remarks, g.recorded_at 
                      FROM grades g
                      JOIN subjects s ON g.subject_id = s.subject_id
                      WHERE g.student_id = " . $_SESSION['student_id'] . "
                      ORDER BY s.subject_name";
            $result = mysqli_query($conn, $query);

            if ($result && mysqli_num_rows($result) > 0) {
                echo "<table class='grades-table'>";
                echo "<tr><th>Subject</th><th>Grade</th><th>Remarks</th><th>Recorded On</th></tr>";
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['subject_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['grade']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['remarks']) . "</td>";
                    echo "<td>" . date('M d, Y', strtotime($row['recorded_at'])) . "</td>";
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
    </div>
</body>
</html>