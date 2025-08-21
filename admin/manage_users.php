<?php
include('../config/config.php');

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header('Location: ../auth/login.php');
    exit();
}

// Fetch all users
$users = mysqli_query($conn, "SELECT * FROM users ORDER BY role, full_name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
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
            margin-bottom: 25px;
        }

        header h1 {
            color: #333;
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

        table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        table th, table td {
            padding: 12px 15px;
            text-align: left;
        }

        table th {
            background: #007bff;
            color: white;
        }

        table tr:nth-child(even) {
            background: #f9f9f9;
        }

        table tr:hover {
            background: #e6f0ff;
        }

        table a {
            color: #007bff;
            text-decoration: none;
            margin-right: 10px;
        }

        table a:hover {
            text-decoration: underline;
        }

        @media screen and (max-width: 768px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }

            table tr {
                margin-bottom: 15px;
            }

            table td {
                padding-left: 50%;
                position: relative;
            }

            table td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                font-weight: bold;
                color: #555;
            }

            table th {
                display: none;
            }
        }
    </style>
</head>
<body>

<header>
    <h1>Manage Users</h1>
    <nav>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="add_user.php">Add User</a>
        <a href="../auth/logout.php">Logout</a>
    </nav>
</header>

<table>
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Username</th>
        <th>Role</th>
        <th>Actions</th>
    </tr>
    <?php while($user = mysqli_fetch_assoc($users)): ?>
    <tr>
        <td data-label="ID"><?php echo $user['id']; ?></td>
        <td data-label="Full Name"><?php echo $user['full_name']; ?></td>
        <td data-label="Username"><?php echo $user['username']; ?></td>
        <td data-label="Role"><?php echo $user['role']; ?></td>
        <td data-label="Actions">
            <a href="edit_user.php?id=<?php echo $user['id']; ?>">Edit</a> | 
            <a href="delete_user.php?id=<?php echo $user['id']; ?>" onclick="return confirm('Delete this user?')">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
