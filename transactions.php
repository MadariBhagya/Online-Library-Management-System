<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role']!=='librarian' && $_SESSION['role']!=='admin')) 
    header('Location:index.php');

include 'db.php';

$res = $conn->query("SELECT t.txn_id, b.title,b.ISBN,u.user_id, u.name, t.issue_date, t.return_date,t.status, t.fine
                       FROM transactions t 
                       JOIN books b ON t.ISBN = b.ISBN 
                       JOIN users u ON t.user_id = u.user_id 
                       ORDER BY t.issue_date DESC");

?>
<!doctype html><html><head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<title>transactions</title></head><body class="p-4">

<a href="librarian.php" class="btn btn-secondary" style=" background-color:skyblue">Back</a>     or
<a href="issue_book.php" class="btn btn-secondary" style="background-color:skyblue">ISSUE BOOK</a>    or
<a href="confirm_return.php" class="btn btn-secondary" style="background-color:skyblue">RETURN BOOK</a><br><br>

<div class="container">
  <div class="d-flex justify-content-between">
    <h3>Transactions table</h3>
  </div>
  <table class="table">
    <thead><tr><th>Transaction_Id</th><th>Book_Title</th><th>Book_ISBN</th><th>Student_Name</th><th>Issue_date</th><th>Return_date</th><th>Fine</th><th>Status</th></tr></thead>
    <tbody>
      <?php while($r=$res->fetch_assoc()): ?>
      <tr>
        <td><?=htmlspecialchars($r['txn_id'])?></td>
        <td><?=htmlspecialchars($r['title'])?></td>
        <td><?=htmlspecialchars($r['ISBN'])?></td>
        <td>
  <a href="student_transaction.php?user_id=<?= $r['user_id'] ?>">
     <?= htmlspecialchars($r['name']) ?>
  </a>
</td>

        <td><?=htmlspecialchars($r['issue_date'])?></td>
        <td><?=htmlspecialchars($r['return_date'])?></td>
        <td><?=htmlspecialchars($r['fine']) ?? '0' ?></td>
        <td><?=htmlspecialchars($r['status']) ?></td>
    
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body></html>

