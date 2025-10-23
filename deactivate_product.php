<?php
session_start();
include 'config 7.php';

if (!isset($_SESSION['seller_id'])) {
    header("Location: login7.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    $product_id = $_GET['id'];
    $sql = "UPDATE products SET status='Inactive' WHERE id='$product_id' AND seller_id='" . $_SESSION['seller_id'] . "'";
    if ($conn->query($sql) === TRUE) {
        header("Location: view_products7.php");
        exit();
    } else {
        echo "Error deactivating product: " . $conn->error;
    }
}
?>
