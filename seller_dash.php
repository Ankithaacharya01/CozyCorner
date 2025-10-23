<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['approved'] != 1) {
    header("Location: not_approved.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Dashboard</title>
    <link rel="stylesheet" href="dash.css">
</head>
<body>
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
   
    <body>
    <div class="admin-panel">
        <aside class="sidebar">
            <img src="img/logo11.png">
            <ul>
                <center><h2 style="color:rgb(223, 29, 94);">MENU</h2></center>
                <li><a href="add_product.php">Add Product</a></li><br>
                <li><a href="view_pro.php">View Product</a></li><br>
                <li><a href="view_cat.php">View Category</a></li><br>
                <li><a href="add_cat.html">Add Category</a></li><br>
                <li><a href="daily_users.php">Daily Users</a></li><br>
                <li><a href="total_sales.php">Total Sales</a></li><br>
                <li><a href="total_products.php">Total Products</a></li><br>
               
                <li><a href="indx.php?logout=1">Logout</a></li> <!-- Logout link -->
            </ul>
        </aside>
        <main class="content">
          
            <!-- You can add more content here as needed -->
        </main>
    </div>
    <script src="script.js"></script>
</body>
</html>
</body>
</html>
