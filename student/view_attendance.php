<?php 
include(__DIR__ . '/../config/config.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header('Location: ../auth/login.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Attendance</title>
    <link rel="stylesheet" type="text/css" href="..\assests\css\style.css">
</head>
<body>
    <header>
        <h1>My Attendance</h1>
        <nav>
            <a href="student_dashboard.php">Dashboard</a>
            <a href="..\auth\logout.php">Logout</a>
        </nav>
    </header>
    
    <div class="container">
        <form method="get" class="filter-form">
            <div class="form-group">
                <label>Subject:</label>
                <select name="subject_id">
                    <option value="">All Subjects</option>
                    <?php
                    $query = "SELECT s.subject_id, s.subject_name 
                              FROM subjects s
                              JOIN grades g ON s.subject_id = g.subject_id
                              WHERE g.student_id = " . $_SESSION['student_id'] . "
                              GROUP BY s.subject_id
                              ORDER BY s.subject_name";
                    $subjects = mysqli_query($conn, $query);
                    while ($subject = mysqli_fetch_assoc($subjects)) {
                        $selected = (isset($_GET['subject_id']) && $_GET['subject_id'] == $subject['subject_id']) ? 'selected' : '';
                        echo "<option value='" . $subject['subject_id'] . "' $selected>" . $subject['subject_name'] . "</option>";
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Month:</label>
                <select name="month">
                    <option value="">All Months</option>
                    <?php
                    for ($i = 1; $i <= 12; $i++) {
                        $monthName = date('F', mktime(0, 0, 0, $i, 1));
                        $selected = (isset($_GET['month']) && $_GET['month'] == $i) ? 'selected' : '';
                        echo "<option value='$i' $selected>$monthName</option>";
                    }
                    ?>
                </select>
            </div>
            
            <button type="submit">Filter</button>
        </form>
        
        <table class="attendance-table">
            <tr>
                <th>Date</th>
                <th>Subject</th>
                <th>Status</th>
            </tr>
            <?php
            $query = "SELECT a.date, s.subject_name, a.status 
                      FROM attendance a
                      JOIN subjects s ON a.subject_id = s.subject_id
                      WHERE a.student_id = " . $_SESSION['student_id'];
            
            if (isset($_GET['subject_id']) && $_GET['subject_id'] != '') {
                $query .= " AND a.subject_id = " . $_GET['subject_id'];
            }
            
            if (isset($_GET['month']) && $_GET['month'] != '') {
                $query .= " AND MONTH(a.date) = " . $_GET['month'];
            }
            
            $query .= " ORDER BY a.date DESC";
            
            $result = mysqli_query($conn, $query);
            
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $row['date'] . "</td>";
                    echo "<td>" . $row['subject_name'] . "</td>";
                    echo "<td class='status-" . $row['status'] . "'>" . ucfirst($row['status']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3'>No attendance records found</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>