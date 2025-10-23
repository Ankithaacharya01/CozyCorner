<?php
session_start();
include 'config 7.php';

if (!isset($_SESSION['seller_id'])) {
    header("Location: login7.php");
    exit();
}

$seller_id = $_SESSION['seller_id'];
$sql = "SELECT o.id, p.name, o.buyer_name, o.buyer_email FROM orders o JOIN products p ON o.product_id = p.id WHERE p.seller_id='$seller_id'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Orders</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: 0 auto;
            padding: 20px;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            color: #333;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f2f2f2;
        }
        .delete-btn {
            background-color: #f44336;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .delete-btn:hover {
            background-color: #d32f2f;
        }
        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #4CAF50;
        }
        a:hover {
            color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Your Orders</h1>
        <table>
            <tr>
                <th>Order ID</th>
                <th>Product</th>
                <th>Buyer Name</th>
                <th>Buyer Email</th>
                <th>Action</th>
            </tr>
            <?php while($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['buyer_name']; ?></td>
                    <td><?php echo $row['buyer_email']; ?></td>
                    <td><button class="delete-btn" onclick="deleteOrder(<?php echo $row['id']; ?>)">Delete</button></td>
                </tr>
            <?php } ?>
        </table>
        <a href="dashboard7.php">Back to Dashboard</a>
    </div>
    <script>
        function deleteOrder(orderId) {
            var confirmation = confirm("Are you sure you want to delete this order?");
            if (confirmation) {
                // Redirect to delete_order.php with order ID
                window.location.href = "delete_order.php?id=" + orderId;
            }
        }
    </script>
</body>
</html>