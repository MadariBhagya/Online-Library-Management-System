<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'librarian' && $_SESSION['role'] !== 'admin')) {
    header('Location: index.php'); exit;
}
include 'db.php';
$books = $conn->query("SELECT * FROM books ORDER BY ISBN ASC");
?>

<!doctype html><html><head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Librarian</title></head><body class="p-4">
<div class="container">
  <div class="d-flex justify-content-between">
    <h3>Librarian Dashboard</h3>
    <div>
      <a href="users.php" class="btn btn-outline-secondary">Users</a> 
      <a href="transactions.php" class="btn btn-outline-primary">View Transactions</a>
      
      <a href="logout.php" class="btn btn-outline-secondary">Logout</a>
    </div>
  </div>
  <a href="add_book.php" class="btn btn-primary my-3">Add New Book</a>
  <table class="table">
    <thead><tr><th>Title</th><th>Author</th><th>ISBN</th><th>Total_copies</th><th>Available_copies</th><th>Delete</th></tr></thead>
    <tbody>
      <?php while($b=$books->fetch_assoc()): ?>
      <tr>
        <td><?=htmlspecialchars($b['title'])?></td>
        <td><?=htmlspecialchars($b['author'])?></td>
        <td><?=htmlspecialchars($b['ISBN'])?></td>
        <td><?=htmlspecialchars($b['total_copies'])?></td>
        <td><?=htmlspecialchars($b['available_copies'])?></td>
        <td>
      <a class="btn btn-sm btn-danger" href="delete_book.php?id=<?=urlencode($b['ISBN'])?>" onclick="return confirm('Delete this book?')">Delete</a>

        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body></html>
