<?php
$conn = new mysqli('localhost', 'lab5_user', 'password123', 'world');

if ($conn->connect_errno) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully!";

$conn->close();
?>
