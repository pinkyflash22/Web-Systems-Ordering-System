<?php
function createDatabaseIfNotExists($servername, $username, $password, $dbname) {

    $conn = new mysqli($servername, $username, $password);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Create DB if it doesn't exist
    $sql = "CREATE DATABASE IF NOT EXISTS $dbname";
    if ($conn->query($sql) === TRUE) {
      
    } else {
        die("Error creating database: " . $conn->error);
    }

    $conn->close();
}
?>
