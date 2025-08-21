<?php
session_start();

// If the user is already logged in, redirect to their dashboard
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    switch ($_SESSION['role']) {
        case 'admin':
            header('Location: admin/admin_dashboard.php');
            exit();
        case 'teacher':
            header('Location: teacher/teacher_dashboard.php');
            exit();
        case 'student':
            header('Location: student/student_dashboard.php');
            exit();
    }
}

// User is not logged in, show login form
header('Location: auth/login.php');
exit();
?>
