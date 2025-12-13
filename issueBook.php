<?php
session_start();
// Include the database connection file
include 'db.php'; 

// --- DATE CALCULATION LOGIC ---
// Calculate today's date in YYYY-MM-DD format
$today = date('Y-m-d');
// Calculate the return date (today + 15 days)
$returnDate = new DateTime();
$returnDate->modify('+15 days');
$returnDateFormatted = $returnDate->format('Y-m-d');
// -----------------------------


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect the user_id and ISBN from the visible form fields
    $user_id = $_POST['user_id'];
    $isbn = $_POST['ISBN'];
    
    // Collect the dates from the hidden form fields
    $issue_date = $_POST['issue_date'];
    $return_date = $_POST['return_date'];

    if (empty($user_id) || empty($isbn) || empty($issue_date) || empty($return_date)) {
        $_SESSION['error'] = "User ID and ISBN are required!";
        header("Location: issue_book.php");
        exit();
    }

    // Insert into transactions table using the automatically generated dates
    $stmt = $conn->prepare("INSERT INTO transactions (user_id, ISBN, issue_date, return_date, fine, status) VALUES (?, ?, ?, ?, NULL, 'issued')");
    $stmt->bind_param("ssss", $user_id, $isbn, $issue_date, $return_date);

    if ($stmt->execute()) {
        // Update book availability
        $update = $conn->prepare("UPDATE books SET available_copies = available_copies - 1 WHERE ISBN = ?");
        $update->bind_param("s", $isbn);
        $update->execute();

        $_SESSION['success'] = "";
        header("Location: transactions.php");
        exit;
    } else {
        $_SESSION['error'] = "Failed to issue book. Try again.";
        header("Location: issue_book.php");
        exit;
    }
}
?>

<!doctype html>
<html>
<head>
<title>Issue Book</title>
<!-- <link href="cdn.jsdelivr.net" rel="stylesheet"> -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h3>Issue a Book</h3>
    
    <!-- Display session messages if any -->
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <form action="issue_book.php" method="post" class="card p-4 shadow">
        
        <label class="form-label mt-3">Student ID</label>
        <input type="text" name="user_id" class="form-control" placeholder="Enter Student ID" required>

        <label class="form-label mt-3">Book ISBN</label>
        <input type="text" name="ISBN" class="form-control" placeholder="Enter Book ISBN" required>

        <!-- THESE ARE THE HIDDEN INPUTS that handle the dates automatically -->
        <input type="hidden" name="issue_date" value="<?= $today ?>">
        <input type="hidden" name="return_date" value="<?= $returnDateFormatted ?>">

        <!-- Optional display for confirmation: -->
        <div class="alert alert-info mt-3">
            Book will be issued today (<?= $today ?>) and is due in 15 days (<?= $returnDateFormatted ?>).
        </div>

        <button class="btn btn-primary mt-3">Issue Book</button>
    </form>
    <a href="transactions.php" class="btn btn-secondary mt-3" style="background-color:skyblue;">Back</a>
</div>
</body>
</html>

