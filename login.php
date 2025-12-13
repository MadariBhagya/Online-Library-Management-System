<?php
session_start();
include 'db.php';  // database connection file

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = trim($_POST['user_id']);

    // Prepare query to check if user exists
    $stmt = $conn->prepare("SELECT user_id, name, role FROM users WHERE user_id = ?");
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        // User found, create session
        session_regenerate_id(true);
        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['role'] = $row['role'];

        // Redirect based on role
        if ($row['role'] === 'librarian' || $row['role'] === 'admin') {
            header('Location: librarian.php');
            exit;
        } else {
            header('Location: dashboard.php');
            exit;
        }
    } else {
        $error = "Invalid User ID. Please try again.";
    }
}
?>

<!doctype html>
<html>
<head>
  <title>Library Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
<div class="container">
  <h2 class="mb-4">Library Management System Login</h2>

  <?php if(!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
  <?php if(!empty($_GET['msg'])) echo "<div class='alert alert-success'>Registered! Login now.</div>"; ?>

  <form method="post">
    <input name="user_id" class="form-control mb-3" type="number" placeholder="Enter User ID" required>
    <button class="btn btn-primary w-100">Login</button>
  </form>

</div>
</body>
</html>
