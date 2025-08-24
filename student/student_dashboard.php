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
    <style>
        /* Base styles */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f0f2f5;
            padding: 20px;
        }

        header {
            background: #007bff;
            color: #fff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        header h1 {
            margin-bottom: 10px;
        }

        header p {
            font-size: 14px;
        }

        header nav a {
            color: #fff;
            margin-right: 15px;
            text-decoration: none;
            font-weight: bold;
        }

        header nav a:hover {
            text-decoration: underline;
        }

        .dashboard-container {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        /* Attendance and grade summary cards */
        .attendance-summary,
        .grade-summary {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .attendance-summary h3,
        .grade-summary h3 {
            margin-bottom: 15px;
            color: #007bff;
        }

        .attendance-stats p {
            margin-bottom: 10px;
            font-size: 15px;
        }

        /* Grades table */
        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        table th,
        table td {
            padding: 12px 15px;
            text-align: left;
        }

        table th {
            background: #007bff;
            color: #fff;
        }

        table tr:nth-child(even) {
            background: #f9f9f9;
        }

        table tr:hover {
            background: #e6f0ff;
        }

        @media screen and (max-width: 768px) {
            table,
            thead,
            tbody,
            th,
            td,
            tr {
                display: block;
            }

            table tr {
                margin-bottom: 15px;
            }

            table td {
                padding-left: 50%;
                position: relative;
            }

            table td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                font-weight: bold;
                color: #555;
            }

            table th {
                display: none;
            }
        }
    </style>
</head>
<body>

<header>
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?> (Student)</h1>
    <p>
        Roll No: <?php echo htmlspecialchars($roll_number); ?> | 
        Semester: <?php echo htmlspecialchars($semester); ?> | 
        Section: <?php echo htmlspecialchars($section); ?>
    </p>
    <nav>
        <a href="view_attendance.php">My Attendance</a>
        <a href="view_grades.php">My Grades</a>
        <a href="../auth/logout.php">Logout</a>
    </nav>
</header>

<div class="dashboard-container">

    <!-- Attendance Summary -->
    <section class="attendance-summary">
        <h3>Attendance Summary</h3>
        <?php
        if ($student) {
            $query = "
                SELECT 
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

    <!-- Grade Summary -->
    <section class="grade-summary">
        <h3>Grade Summary</h3>
        <?php
        if ($student) {
            $query = "
                SELECT s.subject_name, g.grade, g.remarks 
                FROM grades g
                JOIN subjects s ON g.subject_id = s.subject_id
                WHERE g.student_id = " . $_SESSION['student_id'] . "
                ORDER BY s.subject_name
            ";
            $result = mysqli_query($conn, $query);

            if ($result && mysqli_num_rows($result) > 0) {
                echo "<table>";
                echo "<tr><th>Subject</th><th>Grade</th><th>Remarks</th></tr>";
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td data-label='Subject'>" . htmlspecialchars($row['subject_name']) . "</td>";
                    echo "<td data-label='Grade'>" . htmlspecialchars($row['grade']) . "</td>";
                    echo "<td data-label='Remarks'>" . htmlspecialchars($row['remarks']) . "</td>";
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
