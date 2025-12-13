
<?php
session_start();
include 'db.php';

// Restrict access to librarian or admin
if (!isset($_SESSION['user_id']) || 
    ($_SESSION['role'] !== 'librarian' && $_SESSION['role'] !== 'admin')) {
    header('Location: login.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];

    // Validate role
    if (!in_array($role, ['student','librarian'])) {
        $error = "Invalid role selected.";
    } else {

        // Check if email already exists
        $stmt_check = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt_check->bind_param("s", $email);
        $stmt_check->execute();
        $stmt_check->store_result();

        if ($stmt_check->num_rows > 0) {
            $error = "This email is already registered!";
        } else {

            // Auto-generate password based on role
            $password_plain = match($role) {
                'student' => 'pass123',
                'librarian' => 'lib123'
            };

            // Hash the password
            $password = password_hash($password_plain, PASSWORD_DEFAULT);

            // Insert user
            $stmt = $conn->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
            $stmt->bind_param('ssss', $name, $email, $password, $role);

            if ($stmt->execute()) {
                // Redirect to dashboard with success message
                header('Location: users.php?msg=user_added');
                exit;
            } else {
                $error = "Error: " . $conn->error;
            }
        }
        $stmt_check->close();
    }
}
?>
<!doctype html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Register User</title>
</head>
<body class="p-4">

<div class="container">
  <h2>Register New User</h2>

  <?php if(!empty($error)) echo "<div class='alert alert-danger'>$error</div>" ?>

  <form method="post">

    <div class="mb-2">
        <input name="name" class="form-control" placeholder="Full name" required>
    </div>

    <div class="mb-2">
        <input name="email" type="email" class="form-control" placeholder="Email" required>
    </div>

    <div class="mb-2">
        <select name="role" class="form-control" required>
            <option value="">Select Role</option>
            <option value="student">Student</option>
            <option value="librarian">Librarian</option>
        </select>
    </div>

    <button class="btn btn-primary">Register</button>
    <a href="users.php" class="btn btn-link">Back</a>

  </form>
</div>

</body>
</html>
