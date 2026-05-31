<?php
// Copy this file to db.php and fill in your local database credentials.
$host = "localhost";
$user = "root";
$password = "your_database_password";
$database = "eduspark";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$pdo = new PDO("mysql:host=$host;dbname=$database", $user, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>
