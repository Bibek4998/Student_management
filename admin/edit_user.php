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

// Fetch user info
$result = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
if(mysqli_num_rows($result) == 0){
    die("User not found");
}
$user = mysqli_fetch_assoc($result);

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $full_name = $_POST['full_name'];
    $username = $_POST['username'];
    $role = $_POST['role'];

    $query = "UPDATE users SET full_name='$full_name', username='$username', role='$role'";

    // If password is set, update it
    if(!empty($_POST['password'])){
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $query .= ", password='$password'";
    }

    $query .= " WHERE id=$id";

    if(mysqli_query($conn, $query)){
        $_SESSION['message'] = "User updated successfully";
        header('Location: manage_users.php');
        exit();
    } else {
        $error = "Error: ".mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Edit User</h1>
        <nav>
            <a href="manage_users.php">Back to Users</a>
            <a href="../auth/logout.php">Logout</a>
        </nav>
    </header>

    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="post">
        <label>Full Name:</label><br>
        <input type="text" name="full_name" value="<?php echo $user['full_name']; ?>" required><br><br>

        <label>Username:</label><br>
        <input type="text" name="username" value="<?php echo $user['username']; ?>" required><br><br>

        <label>Password (leave blank to keep current):</label><br>
        <input type="password" name="password"><br><br>

        <label>Role:</label><br>
        <select name="role" required>
            <option value="teacher" <?php if($user['role']=='teacher') echo "selected"; ?>>Teacher</option>
            <option value="student" <?php if($user['role']=='student') echo "selected"; ?>>Student</option>
        </select><br><br>

        <button type="submit">Update User</button>
    </form>
</body>
</html>
