<?php

$dsn = "mysql:host=localhost;dbname=user_form";
$username = "root";
$password = "";

try {
    $conn = new PDO($dsn, $username, $password);
    // Set PDO to throw exceptions on error
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // If connection fails, display error message
    echo "Connection failed: " . $e->getMessage();
    exit(); // Exit the script if connection fails
}

?>
