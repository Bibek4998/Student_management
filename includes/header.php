<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="/Student_management/assets/css/style.css">
<title>KCMIT Student Management</title>
</head>
<body>
<header class="site">
  <div class="brand">
    <span class="title">Kantipur College of Management and Information Technology </span>
    <span class="meta">Basuki Marg, Mid‑Baneshwor, Kathmandu • <span class="kcmit-badge">TU Affiliated</span></span>
  </div>
  <nav>
    <a href="/Student_management/index.php">Home</a>
    <?php if(isset($_SESSION['role'])): ?>
      <?php if($_SESSION['role']==='admin'): ?><a href="/Student_management/admin/admin_dashboard.php">Admin</a><?php endif; ?>
      <?php if($_SESSION['role']==='teacher'): ?><a href="/Student_management/teacher/teacher_dashboard.php">Teacher</a><?php endif; ?>
      <?php if($_SESSION['role']==='student'): ?><a href="/Student_management/student/student_dashboard.php">Student</a><?php endif; ?>
      <a href="/Student_management/auth/logout.php">Logout</a>
    <?php else: ?>
      <a href="/Student_management/auth/login.php">Login</a>
      <a href="/Student_management/signup.php">Sign up</a>
    <?php endif; ?>
  </nav>
</header>
<div class="container">
