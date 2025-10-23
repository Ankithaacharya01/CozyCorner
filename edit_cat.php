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

// Handle form submission for updating category
if (isset($_POST['update_category'])) {
    $categoryName = $_POST['category_name'];
    $categoryUrl = $_POST['category_url'];
    $id = $_POST['id']; // Retrieve category ID from form submission

    // Handle file upload if a new image is provided
    if ($_FILES['category_image']['name']) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["category_image"]["name"]);
        move_uploaded_file($_FILES["category_image"]["tmp_name"], $target_file);
        $sql = "UPDATE category SET name='$categoryName', url='$categoryUrl', image='$target_file' WHERE id=$id";
    } else {
        $sql = "UPDATE category SET name='$categoryName', url='$categoryUrl' WHERE id=$id";
    }

    if ($conn->query($sql) === TRUE) {
        echo "Category updated successfully!";
        // Redirect back to view categories page
        header("Location: view_cat.php");
        exit();
    } else {
        echo "Error updating category: " . $conn->error;
    }
}

// Close connection
$conn->close();
?>
