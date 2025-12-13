<?php
session_start();
include 'db.php';

// Only librarian/admin should access
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'librarian' && $_SESSION['role'] !== 'admin')) {
    header("Location: index.php");
    exit;
}

// Get user_id of student from URL
if (!isset($_GET['user_id'])) {
    die("Student ID not provided.");
}

$student_id = intval($_GET['user_id']);

// Fetch student info
$stu = $conn->prepare("SELECT user_id, name FROM users WHERE user_id = ?");
$stu->bind_param("i", $student_id);
$stu->execute();
$student = $stu->get_result()->fetch_assoc();

if (!$student) {
    die("Student not found.");
}

// Fetch student's transactions
$stmt = $conn->prepare("
    SELECT t.txn_id, b.title, t.issue_date, t.return_date, t.fine
    FROM transactions t
    JOIN books b ON t.ISBN= b.ISBN
    WHERE t.user_id = ?
    ORDER BY t.issue_date DESC
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$transactions = $stmt->get_result();
?>
<!doctype html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Student Transactions</title>
</head>
<body class="p-4">

<div class="container">

    <h3>Transactions of: <?= htmlspecialchars($student['name']) ?> (ID: <?= $student['user_id'] ?>)</h3>
    <a href="transactions.php" class="btn btn-secondary my-3" style="background-color:blue;">Back to tranactions</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Transaction ID</th>
                <th>Book Title</th>
                <th>Borrow Date</th>
                <th>Return Date</th>
                <th>Fine</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($t = $transactions->fetch_assoc()): ?>
            <tr>
                <td><?= $t['txn_id'] ?></td>
                <td><?= htmlspecialchars($t['title']) ?></td>
                <td><?= $t['issue_date'] ?></td>
                <td><?= $t['return_date'] ?? 'Not Returned' ?></td>
                <td><?= $t['fine'] ?? '0' ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</div>

</body>
</html>
