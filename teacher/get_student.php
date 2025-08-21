<?php
include('../config/config.php');

if (!isset($_GET['subject_id'])) die("Invalid request");

$subject_id = $_GET['subject_id'];

// Get class for this subject
$result = mysqli_query($conn, "SELECT class FROM subjects WHERE subject_id=$subject_id");
$subject = mysqli_fetch_assoc($result);

// Get students in that class
$students = mysqli_query($conn, "SELECT s.student_id, s.roll_number, u.full_name 
                                 FROM students s
                                 JOIN users u ON s.user_id=u.id
                                 WHERE s.class='".$subject['class']."'
                                 ORDER BY s.roll_number");

while($student = mysqli_fetch_assoc($students)) {
    echo "<tr>";
    echo "<td>".$student['roll_number']."</td>";
    echo "<td>".$student['full_name']."</td>";
    echo "<td>
            <select name='attendance[".$student['student_id']."]'>
                <option value='present'>Present</option>
                <option value='absent'>Absent</option>
                <option value='late'>Late</option>
            </select>
          </td>";
    echo "</tr>";
}
?>
