<?php
include_once 'db.php'; // Include your database connection file

$id = $_GET['id'];
$sql = "DELETE FROM products WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    echo "Product deleted successfully!";
    header("Location: admin.php"); // Redirect back to admin page
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
?>
