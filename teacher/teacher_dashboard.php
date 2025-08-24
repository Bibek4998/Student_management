<?php 
include('../config/config.php');

// Check if user is logged in and is a teacher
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

        /* Quick actions */
        .quick-actions {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .quick-actions h3 {
            color: #007bff;
            margin-bottom: 15px;
        }

        .quick-actions .action-btn {
            display: inline-block;
            padding: 10px 20px;
            background: #007bff;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
            margin-right: 15px;
            margin-bottom: 10px;
            transition: background 0.3s;
        }

        .quick-actions .action-btn:hover {
            background: #0056b3;
        }

        /* Recent activity table */
        .recent-activity {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .recent-activity h3 {
            color: #007bff;
            margin-bottom: 15px;
        }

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
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?> (Teacher)</h1>
    <nav>
        <a href="mark_attendance.php">Mark Attendance</a>
        <a href="manage_grades.php">Manage Grades</a>
        <a href="../auth/logout.php">Logout</a>
    </nav>
</header>

<div class="dashboard-container">

    <!-- Quick Actions -->
    <section class="quick-actions">
        <h3>Quick Actions</h3>
        <a href="mark_attendance.php" class="action-btn">Mark Today's Attendance</a>
        <a href="manage_grades.php" class="action-btn">Enter Grades</a>
    </section>

    <!-- Recent Attendance Records -->
    <section class="recent-activity">
        <h3>Recent Attendance Records</h3>
        <?php
        $query = "
            SELECT a.date, s.subject_name, COUNT(*) as students_present 
            FROM attendance a 
            JOIN subjects s ON a.subject_id = s.subject_id
            WHERE a.recorded_by = " . $_SESSION['teacher_id'] . "
            GROUP BY a.date, s.subject_name
            ORDER BY a.date DESC 
            LIMIT 5
        ";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            echo "<table>";
            echo "<tr><th>Date</th><th>Subject</th><th>Students Present</th></tr>";
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td data-label='Date'>" . htmlspecialchars($row['date']) . "</td>";
                echo "<td data-label='Subject'>" . htmlspecialchars($row['subject_name']) . "</td>";
                echo "<td data-label='Students Present'>" . htmlspecialchars($row['students_present']) . "</td>";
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
