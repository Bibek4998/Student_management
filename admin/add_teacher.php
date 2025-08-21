<?php
include('../config/config.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../auth/login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Insert into users table
    mysqli_query($conn, "INSERT INTO users (username, password, role, full_name) 
                        VALUES ('$username', '$password', 'teacher', '$full_name')");
    $user_id = mysqli_insert_id($conn);

    // Insert into teachers table
    mysqli_query($conn, "INSERT INTO teachers (user_id) VALUES ($user_id)");

    $_SESSION['message'] = "Teacher added successfully!";
    header('Location: manage_users.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Teacher</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Add Teacher</h2>
        <?php if(isset($_SESSION['message'])) { echo "<p class='message'>".$_SESSION['message']."</p>"; unset($_SESSION['message']); } ?>
        <form method="post">
            <div class="form-group">
                <label>Full Name:</label>
                <input type="text" name="full_name" required>
            </div>
            <div class="form-group">
                <label>Username:</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit">Add Teacher</button>
        </form>
    </div>
</body>
</html>
