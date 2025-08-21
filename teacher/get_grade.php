<?php
include(__DIR__ . '/../config/config.php');

if (!isset($_GET['student_id']) || !isset($_GET['subject_id'])) {
    die(json_encode(null));
}

$student_id = $_GET['student_id'];
$subject_id = $_GET['subject_id'];

$query = "SELECT grade, remarks FROM grades 
          WHERE student_id = $student_id AND subject_id = $subject_id
          LIMIT 1";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    echo json_encode(mysqli_fetch_assoc($result));
} else {
    echo json_encode(null);
}
?>