<?php
session_start();
include 'db.php';

// Only librarian or admin can delete
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'librarian' && $_SESSION['role'] !== 'admin')) {
    header('Location: login.php');
    exit;
}

// Get ISBN from URL
$isbn = trim($_GET['id'] ?? '');
if (!$isbn) exit('Invalid ISBN');

// Delete book
$stmt = $conn->prepare("DELETE FROM books WHERE isbn=?");
$stmt->bind_param('s', $isbn);

if ($stmt->execute()) {
    // Redirect to book list after deletion
    header('Location: librarian.php'); 
    exit;
} else {
    echo "Error deleting book.";
}
?>


