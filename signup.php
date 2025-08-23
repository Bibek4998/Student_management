<?php
include(__DIR__ . '/config/config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username  = mysqli_real_escape_string($conn, $_POST['username']);
    $password  = mysqli_real_escape_string($conn, $_POST['password']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);
    $role      = mysqli_real_escape_string($conn, $_POST['role']);

    // Insert into users (plain password as requested)
    $query = "INSERT INTO users (username, password, role, full_name, email) 
              VALUES ('$username', '$password', '$role', '$full_name', '$email')";
    if (mysqli_query($conn, $query)) {
        $user_id = mysqli_insert_id($conn);

        if ($role === 'student') {
            $semester = mysqli_real_escape_string($conn, $_POST['semester']);
            $section  = mysqli_real_escape_string($conn, $_POST['section']);
            mysqli_query($conn, "INSERT INTO students (user_id, roll_number, semester, section) VALUES ($user_id, NULL, '$semester', '$section')");
        } elseif ($role === 'teacher') {
            mysqli_query($conn, "INSERT INTO teachers (user_id) VALUES ($user_id)");
        }
        $_SESSION['success'] = "Account created. You can log in now.";
        header('Location: auth/login.php'); exit();
    } else {
        $_SESSION['error'] = "Signup failed: " . mysqli_error($conn);
    }
}
include(__DIR__ . '/includes/header.php');
?>
<h2>Create an Account</h2>
<form method="post" style="max-width:640px">
  <div class="row">
    <div>
      <label>Full Name</label>
      <input type="text" name="full_name" required>
    </div>
    <div>
      <label>Username</label>
      <input type="text" name="username" required>
    </div>
  </div>
  <div class="row">
    <div class="toggle-wrap">
      <label>Password</label>
      <input type="password" id="signupPassword" name="password" required>
      <span class="toggle-eye" onclick="const i=document.getElementById('signupPassword'); i.type=i.type==='password'?'text':'password';">👁</span>
    </div>
    <div>
      <label>Email</label>
      <input type="email" name="email" required>
    </div>
  </div>
  <div class="row">
    <div>
      <label>Role</label>
      <select name="role" id="roleSelect" required onchange="document.getElementById('studentFields').style.display = this.value==='student'?'block':'none';">
        <option value="student">Student</option>
        <option value="teacher">Teacher</option>
      </select>
    </div>
    <div id="studentFields" style="display:block">
      <div class="row">
        <div>
          <label>Semester</label>
          <select name="semester">
            <?php for($i=1;$i<=8;$i++){ echo "<option value='$i'>$i</option>"; } ?>
          </select>
        </div>
        <div>
          <label>Section</label>
          <select name="section">
            <option value="A">A</option>
            <option value="B">B</option>
            <option value="C">C</option>
          </select>
        </div>
      </div>
    </div>
  </div>
  <div style="margin-top:12px;display:flex;gap:8px">
    <button type="submit">Sign up</button>
    <a href="/Student_management/auth/login.php" class="button secondary" style="display:inline-block;padding:10px 14px;border-radius:12px;background:#334155;color:#fff">Back to login</a>
  </div>
</form>
<?php include(__DIR__ . '/includes/footer.php'); ?>
