<?php
session_start();
// Check if the user is not logged in
if (!isset($_SESSION['username'])) {
    header("Location: indx.php");
    exit();
}
// Logout functionality
if (isset($_GET['logout']) && $_GET['logout'] == 1) {
    // Unset all session variables
    $_SESSION = array();

    // Destroy the session
    session_destroy();
    // Redirect to login page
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

// Handle deletion of product
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Check if the user confirmed deletion
    if (isset($_GET['confirm']) && $_GET['confirm'] == 'true') {
        // SQL query to delete product
        $sql = "DELETE FROM products WHERE id=$id";

        if ($conn->query($sql) === TRUE) {
            // Redirect back to the same page with a success message
            header("Location: view_pro.php?success=1");
            exit();
        } else {
            echo "Error deleting product: " . $conn->error;
        }
    } else {
        // Redirect back to the same page with a confirmation message
        header("Location: view_pro.php?id=$id&confirm=true");
        exit();
    }
}

// Close connection
$conn->close();
?>
