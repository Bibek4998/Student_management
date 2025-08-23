<?php
include('../config/config.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role']!='teacher') { http_response_code(403); exit('Forbidden'); }

$sem = isset($_GET['semester']) ? mysqli_real_escape_string($conn, $_GET['semester']) : '';
if ($sem==='') { die(''); }

// get teacher_id
$res = mysqli_query($conn, "SELECT teacher_id FROM teachers WHERE user_id=".$_SESSION['user_id']);
$teacher = mysqli_fetch_assoc($res);

$q = "SELECT subject_id, subject_name FROM subjects WHERE teacher_id=".$teacher['teacher_id']." AND semester='".$sem."' ORDER BY subject_name";
$r = mysqli_query($conn, $q);
while($row = mysqli_fetch_assoc($r)){
    echo '<option value="'.$row['subject_id'].'">'.$row['subject_name'].'</option>';
}
