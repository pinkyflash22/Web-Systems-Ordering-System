<?php
// Include the db_create function
require_once __DIR__ . '/db_create.php'; // __DIR__ ensures it works from any path

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "OrderSystem_db";

// Create database if missing
createDatabaseIfNotExists($servername, $username, $password, $dbname);

// Connect to the created database
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
