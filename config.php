<?php
// Initialization of variables for database connection
$user = "root";
$pass = "";
$server = "localhost";
$dbname = "euphoria"; // 

try {
    // Creating a PDO connection to the database
    $conn = new PDO("mysql:host=$server;dbname=$dbname", $user, $pass);
    // Optional: make PDO throw exceptions on errors
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Database connection error: " . $e->getMessage();
    exit;
}
?>
