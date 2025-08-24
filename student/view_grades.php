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
    <style>
        body {
            font-family: Arial, sans-serif;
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

        .container {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .grades-table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .grades-table th,
        .grades-table td {
            padding: 12px 15px;
            text-align: left;
        }

        .grades-table th {
            background: #007bff;
            color: #fff;
        }

        .grades-table tr:nth-child(even) {
            background: #f9f9f9;
        }

        .grades-table tr:hover {
            background: #e6f0ff;
        }

        @media screen and (max-width: 768px) {
            .grades-table, .grades-table thead, .grades-table tbody, .grades-table th, .grades-table td, .grades-table tr {
                display: block;
            }

            .grades-table tr {
                margin-bottom: 15px;
            }

            .grades-table td {
                padding-left: 50%;
                position: relative;
            }

            .grades-table td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                font-weight: bold;
                color: #555;
            }

            .grades-table th {
                display: none;
            }
        }
    </style>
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
                echo "<td data-label='Subject'>" . htmlspecialchars($row['subject_name']) . "</td>";
                echo "<td data-label='Grade'>" . htmlspecialchars($row['grade']) . "</td>";
                echo "<td data-label='Remarks'>" . htmlspecialchars($row['remarks']) . "</td>";
                echo "<td data-label='Recorded On'>" . date('M d, Y', strtotime($row['recorded_at'])) . "</td>";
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
