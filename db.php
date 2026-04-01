<?php
$conn = new mysqli("localhost", "root", "root", "login_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// CREATE TABLE query
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$conn->query($sql);

?>