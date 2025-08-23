<?php
include('../config/config.php');
if(!isset($_SESSION['user_id']) || $_SESSION['role']!='admin'){ header('Location: ../auth/login.php'); exit(); }

if(isset($_GET['delete'])){
  $id = intval($_GET['delete']);
  mysqli_query($conn, "DELETE FROM subjects WHERE subject_id=$id");
  header('Location: manage_subjects.php'); exit();
}

$rows = mysqli_query($conn, "SELECT s.subject_id, s.subject_name, s.semester, t.teacher_id, u.full_name
  FROM subjects s JOIN teachers t ON s.teacher_id=t.teacher_id JOIN users u ON t.user_id=u.id
  ORDER BY CAST(s.semester AS UNSIGNED), s.subject_name");
include('../includes/header.php');
?>
<h2>Manage Subjects</h2>
<div class="card">
  <table>
    <tr><th>ID</th><th>Subject</th><th>Semester</th><th>Teacher</th><th>Action</th></tr>
    <?php while($r = mysqli_fetch_assoc($rows)): ?>
      <tr>
        <td><?php echo $r['subject_id']; ?></td>
        <td><?php echo htmlspecialchars($r['subject_name']); ?></td>
        <td><?php echo htmlspecialchars($r['semester']); ?></td>
        <td><?php echo htmlspecialchars($r['full_name']); ?></td>
        <td><a href="?delete=<?php echo $r['subject_id']; ?>" onclick="return confirm('Delete subject?')">Delete</a></td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>
<?php include('../includes/footer.php'); ?>
