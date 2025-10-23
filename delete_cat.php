<?php
session_start();
// Check if the user is not logged in
if (!isset($_SESSION['username'])) {
    header("Location: indx.php");
    exit();
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "user_form";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle category deletion
if (isset($_POST['id'])) {
    $id = $_POST['id'];

    // Delete category from the database
    $sql = "DELETE FROM category WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "Category deleted successfully!";
    } else {
        echo "Error deleting category: " . $conn->error;
    }
}

// Close connection
$conn->close();
?>
