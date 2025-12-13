<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: login.php'); exit;
}
include 'db.php';
$search = $_GET['q'] ?? '';
$sql = "SELECT * FROM books WHERE title LIKE ? OR author LIKE ? OR isbn LIKE ?";
$like = "%$search%";
$stmt = $conn->prepare($sql);
$stmt->bind_param('sss',$like,$like,$like);
$stmt->execute();
$res = $stmt->get_result();
?>
<!doctype html><html><head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Student Dashboard</title></head><body class="p-4">
<div class="container">
  <div class="d-flex justify-content-between align-items-center">
    <h3>Welcome, <?=htmlspecialchars($_SESSION['name'])?></h3>
    <a href="logout.php" class="btn btn-sm btn-outline-secondary">Logout</a>
  </div>
  <form class="mb-3" method="get">
    <div class="input-group">
      <input name="q" class="form-control" placeholder="Search by title/author/isbn" value="<?=htmlspecialchars($search)?>">
      <button class="btn btn-primary">Search</button>
    </div>
  </form>

  <table class="table table-striped">
    <thead><tr><th>Title</th><th>Author</th><th>ISBN</th><th>Available</th></tr></thead>
    <tbody>
    <?php while($row = $res->fetch_assoc()): ?>
      <tr>
        <td><?=htmlspecialchars($row['title'])?></td>
        <td><?=htmlspecialchars($row['author'])?></td>
        <td><?=htmlspecialchars($row['ISBN'])?></td>
        <td><?= $row['available_copies']?></td>
        <td>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body></html>
