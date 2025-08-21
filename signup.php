<?php
include(__DIR__ . '/config/config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username  = mysqli_real_escape_string($conn, $_POST['username']);
    $password  = mysqli_real_escape_string($conn, $_POST['password']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);
    $role      = mysqli_real_escape_string($conn, $_POST['role']);

    // Insert into users
    $query = "INSERT INTO users (username, password, role, full_name, email) 
              VALUES ('$username', '$password', '$role', '$full_name', '$email')";
    if (mysqli_query($conn, $query)) {
        $user_id = mysqli_insert_id($conn);

        if ($role === 'teacher') {
            // Add to teachers table
            $insertTeacher = "INSERT INTO teachers (user_id) VALUES ('$user_id')";
            mysqli_query($conn, $insertTeacher);

            // Later teacher can be assigned a subject in `subjects`
        } 
        elseif ($role === 'student') {
            $roll_number = mysqli_real_escape_string($conn, $_POST['roll_number']);
            $semester    = mysqli_real_escape_string($conn, $_POST['semester']);
            $section     = mysqli_real_escape_string($conn, $_POST['section']);

            // Add to students table
            $insertStudent = "INSERT INTO students (user_id, roll_number, semester, section) 
                              VALUES ('$user_id', '$roll_number', '$semester', '$section')";
            mysqli_query($conn, $insertStudent);
        }

        echo "Signup successful!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up</title>
<style>
    /* Basic Reset */
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
    }

    body {
        background: #f0f2f5;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    form {
        background: #ffffff;
        padding: 30px 40px;
        border-radius: 10px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 400px;
    }

    form h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
    }

    input, select {
        width: 100%;
        padding: 12px 15px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
        transition: border-color 0.3s;
    }

    input:focus, select:focus {
        border-color: #007bff;
        outline: none;
    }

    button {
        width: 100%;
        padding: 12px;
        background-color: #007bff;
        border: none;
        border-radius: 6px;
        color: white;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    button:hover {
        background-color: #0056b3;
    }

    #studentFields {
        margin-top: 10px;
        padding: 10px;
        background-color: #f9f9f9;
        border-radius: 6px;
    }

    #studentFields input {
        margin-bottom: 10px;
    }
</style>
</head>
<body>

<form action="signup.php" method="POST">
    <h2>Create Account</h2>
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="text" name="full_name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>

    <select name="role" required onchange="toggleFields(this.value)">
        <option value="">Select Role</option>
        <option value="teacher">Teacher</option>
        <option value="student">Student</option>
    </select>

    <!-- Student extra fields -->
    <div id="studentFields" style="display:none;">
        <input type="text" name="roll_number" placeholder="Roll Number">
        <input type="text" name="semester" placeholder="Semester">
        <input type="text" name="section" placeholder="Section">
    </div>

    <button type="submit">Sign Up</button>
</form>

<script>
function toggleFields(role) {
    document.getElementById("studentFields").style.display =
        (role === "student") ? "block" : "none";
}
</script>

</body>
</html>
