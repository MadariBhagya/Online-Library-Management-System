<?php
include 'db.php';

if (isset($_POST['submit'])) {

    $txn_id = intval($_POST['txn_id']);

    if ($txn_id <= 0) {
        echo "<script>alert('Please enter a valid Transaction ID!');</script>";
    } else {

        $sql = "UPDATE transactions
                SET status = 'returned', return_date = CURDATE()
                WHERE txn_id = ?";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            echo "<script>alert('Error preparing query: " . $conn->error . "');</script>";
        } else {

            $stmt->bind_param("i", $txn_id);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                echo "<script>alert('Book marked as RETURNED successfully!');</script>";
            } else {
                echo "<script>alert('No such transaction found OR book already returned.');</script>";
            }

            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Return Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <a href="transactions.php" class="btn btn-secondary" style=" background-color:skyblue">Back</a> 
    <h2>Confirm Return Using Transaction ID</h2>

    <form method="POST" class="mt-3">

        <label for="txn_id" class="form-label">Enter Transaction ID:</label>
        <input type="number" name="txn_id" id="txn_id" class="form-control" required>

        <button type="submit" name="submit" class="btn btn-primary mt-3">
            Mark as Returned ✔
        </button>

    </form>
</body>
</html>


