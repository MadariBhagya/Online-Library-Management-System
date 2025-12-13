<?php
$servername = "127.0.0.1";
$username = "root";
$password = ""; // your MySQL password here
$database = "library_db1"; // change to your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);    
}

?>
