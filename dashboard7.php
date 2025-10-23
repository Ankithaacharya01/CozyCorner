<?php
session_start();
include 'config 7.php';

if (!isset($_SESSION['seller_id'])) {
    header("Location: login7.php");
    exit();
}

$seller_id = $_SESSION['seller_id'];
$sql = "SELECT * FROM sellers WHERE id='$seller_id'";
$result = $conn->query($sql);
$seller = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Seller Dashboard</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .admin-panel {
            display: flex;
        }
        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            color: #fff;
            height: 100vh;
            padding: 15px;
            box-sizing: border-box;
        }
        .sidebar h1 {
            font-size: 1.5em;
            margin-bottom: 20px;
            color: #ecf0f1;
        }
        .sidebar a {
            display: block;
            color: #bdc3c7;
            text-decoration: none;
            margin: 10px 0;
            padding: 10px;
            border-radius: 4px;
            transition: background 0.3s;
        }
        .sidebar a:hover {
            background-color: #34495e;
        }
        .content {
            flex-grow: 1;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="admin-panel">
        <aside class="sidebar">
            <h1>Welcome, <?php echo htmlspecialchars($seller['username']); ?></h1>
            <a href="add_product7.php">Add Product</a>
            <a href="view_products7.php">View Products</a>
            <a href="view_orders7.php">View Orders</a>
            <a href="logout7.php">Logout</a>
        </aside>
        <div class="content">
            <h2>Dashboard</h2>
            <p>Here you can manage your products and view your orders.</p>
        </div>
    </div>
</body>
</html>
