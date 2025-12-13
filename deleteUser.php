<?php
session_start();
include 'db.php';

// Only librarian or admin can delete
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'librarian' && $_SESSION['role'] !== 'admin')) {
    header('Location: login.php');
    exit;
}

// Get ISBN from URL
$id = trim($_GET['user_id'] ?? '');
if (!$id) exit('Invalid user_id');

// Delete book
$stmt = $conn->prepare("DELETE FROM users WHERE user_id=?");
$stmt->bind_param('s', $id);

if ($stmt->execute()) {
    // Redirect to book list after deletion
    header('Location:users.php'); 
    exit;
} else {
    echo "Error deleting book.";
}
?>
