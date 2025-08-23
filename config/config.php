<?php
// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "student_management";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: ");
}

session_start();
?>
