<?php
session_start(); // <-- This was missing
include('../config/config.php');

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username='$username' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1){
        $user = mysqli_fetch_assoc($result);

        // Simple plain password check
        if($password == $user['password']){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];

            switch($user['role']){
                case 'admin':
                    header('Location: ../admin/admin_dashboard.php'); break;
                case 'teacher':
                    header('Location: ../teacher/teacher_dashboard.php'); break;
                case 'student':
                    header('Location: ../student/student_dashboard.php'); break;
            }
            exit();
        }
    }

    $_SESSION['error'] = "Invalid username or password";
    header('Location: login.php'); 
    exit();
}
?>
