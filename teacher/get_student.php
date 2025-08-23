<?php
include('../config/config.php');

if (!isset($_GET['subject_id'])) die("Invalid request");
$subject_id = intval($_GET['subject_id']);
$section = isset($_GET['section']) ? mysqli_real_escape_string($conn, $_GET['section']) : '';

// Get semester for this subject
$res = mysqli_query($conn, "SELECT semester FROM subjects WHERE subject_id=$subject_id");
$sub = mysqli_fetch_assoc($res);
$semester = $sub ? $sub['semester'] : '';

$whereSection = $section!=='' ? " AND s.section='$section' " : "";

// Get students in that semester (and section if provided)
$q = "SELECT s.student_id, s.roll_number, u.full_name 
      FROM students s
      JOIN users u ON s.user_id=u.id
      WHERE s.semester='$semester' $whereSection
      ORDER BY CAST(s.roll_number AS UNSIGNED), u.full_name";
$r = mysqli_query($conn, $q);

while($row = mysqli_fetch_assoc($r)){
    echo '<tr>';
    echo '<td>'.htmlspecialchars($row['roll_number'] ?? '').'</td>';
    echo '<td>'.htmlspecialchars($row['full_name']).'</td>';
    echo '<td>';
    echo '<select name="status['.$row['student_id'].']">';
    echo '<option value="present">Present</option>';
    echo '<option value="absent">Absent</option>';
    echo '<option value="late">Late</option>';
    echo '</select>';
    echo '</td>';
    echo '</tr>';
}
