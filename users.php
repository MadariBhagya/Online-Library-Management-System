<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'librarian' && $_SESSION['role'] !== 'admin')) {
    header('Location: login.php'); 
    exit;
}
include 'db.php';
$users = $conn->query("SELECT * FROM users ORDER BY user_id");
?>
<!doctype html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Librarian - Users</title>
</head>
<body class="p-4">
<div class="container">
  <div class="d-flex justify-content-between">
    <h3>Librarian Dashboard - Users</h3>
    <div>
      <a href="librarian.php" class="btn btn-outline-primary">Back</a>
      
    </div>
  </div>

  <a href="register.php" class="btn btn-primary my-3">Add New User</a>

  <table class="table">
    <thead>
      <tr>
        <th>User ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Delete</th>
      </tr>
    </thead>
    <tbody>
      <?php while($u = $users->fetch_assoc()): ?>
      <tr>
        <td><?=htmlspecialchars($u['user_id'])?></td>
        <td><?=htmlspecialchars($u['name'])?></td>
        <td><?=htmlspecialchars($u['email'])?></td>
        <td><?=htmlspecialchars($u['role'])?></td>
        <td>
          <a class="btn btn-sm btn-danger" href="delete_user.php?user_id=<?=urlencode($u['user_id'])?>" onclick="return confirm('Delete this user?')">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
