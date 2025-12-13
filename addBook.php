<?php
session_start();
// Ensure user is logged in and has the correct role (librarian or admin)
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'librarian' && $_SESSION['role'] !== 'admin')) {
    header('Location: login.php');
    exit;
}

include 'db.php'; // Include the database connection file

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and trim input data
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $isbn = trim($_POST['isbn']);
    $total_copies = (int)$_POST['total_copies'];

    $stmt = $conn->prepare("INSERT INTO books (title, author, isbn, total_copies, available_copies) VALUES (?, ?, ?, ?, ?)");

    // The number of available copies is the same as the total copies when the book is first added
    $available_copies = $total_copies;

    // Bind parameters: 'sssii' means string, string, string, integer, integer
    $stmt->bind_param('sssii', $title, $author, $isbn, $total_copies, $available_copies);

    if ($stmt->execute()) {
        // Redirect on successful insertion
        header('Location: librarian.php');
        exit;
    } else {
        // Store any database error message
        $error = $conn->error;
    }
    // Close the statement
    $stmt->close();
}
// Close the database connection
$conn->close();
?>



<!doctype html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Add New book</title>
</head>
<body class="p-4">

<div class="container">
  <h2>Add New book</h2>

  <?php if(!empty($error)) echo "<div class='alert alert-danger'>$error</div>" ?>

  <form method="post">

    <div class="mb-2">
        <input name="title" class="form-control" placeholder="Book title" required>
    </div>

    <div class="mb-2">
        <input name="author" class="form-control" placeholder="author" required>
    </div>

    <div class="mb-2">
        <input name="isbn" class="form-control" placeholder="ISBN" required>
    </div>

    <div class="mb-2">
        <input name="total_copies" type="number" min="1" value="1" class="form-control" placeholder="Total Copies" required>
    </div>


    <button class="btn btn-primary">Add</button>
    <a href="librarian.php" class="btn btn-link">Back</a>

  </form>
</div>

</body>
</html>

