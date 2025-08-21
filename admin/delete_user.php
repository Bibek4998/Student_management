<?php
include('../config/config.php');

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header('Location: ../auth/login.php');
    exit();
}

if(!isset($_GET['id'])){
    header('Location: manage_users.php');
    exit();
}

$id = $_GET['id'];

// Delete user
mysqli_query($conn, "DELETE FROM users WHERE id=$id");
$_SESSION['message'] = "User deleted successfully";
header('Location: manage_users.php');
exit();
?>
