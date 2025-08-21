<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit();
}

// Optional: Role-specific checks
$allowed_roles = ['admin']; // Adjust based on page requirements
if (!in_array($_SESSION['role'], $allowed_roles)) {
    header('Location: ../auth/login.php');
    exit();
}
?>