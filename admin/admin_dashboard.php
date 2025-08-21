<?php
include('../config/config.php');

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header('Location: ../auth/login.php');
    exit();
}

// Count total students
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='student'");
$total_students = mysqli_fetch_assoc($result)['total'];

// Count total teachers
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='teacher'");
$total_teachers = mysqli_fetch_assoc($result)['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        /* Reset & base */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f0f2f5;
            padding: 20px;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        header h1 {
            color: #333;
            font-size: 22px;
        }

        header nav a {
            margin-left: 15px;
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }

        header nav a:hover {
            text-decoration: underline;
        }

        .dashboard-container {
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            max-width: 500px;
            margin: auto;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            text-align: center;
        }

        .dashboard-container h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .dashboard-container p {
            font-size: 18px;
            margin-bottom: 10px;
            color: #555;
        }

        @media screen and (max-width: 600px) {
            header {
                flex-direction: column;
                align-items: flex-start;
            }

            header nav {
                margin-top: 10px;
            }

            .dashboard-container {
                width: 100%;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Welcome, <?php echo $_SESSION['full_name']; ?> (Admin)</h1>
        <nav>
            <a href="manage_users.php">Manage Users</a>
            <a href="../auth/logout.php">Logout</a>
        </nav>
    </header>

    <div class="dashboard-container">
        <h2>Quick Stats</h2>
        <p>Total Students: <?php echo $total_students; ?></p>
        <p>Total Teachers: <?php echo $total_teachers; ?></p>
    </div>
</body>
</html>
