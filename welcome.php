<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="dash.css">
    <style>
        .box {
            background-color: #f2f2f2;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .box h3 {
            margin-top: 0;
            color: #333;
        }
        
        .box p {
            margin-bottom: 0;
            font-size: 24px;
            color: #008000;
        }
    </style>
</head>
<body>
    <div class="admin-panel">
        <aside class="sidebar">
            <img src="img/logo11.png">
            <ul>
                <center><h2 style="color:rgb(223, 29, 94);">MENU</h2></center>
                <li><a href="add_product.php">Add Product</a></li><br>
                <li><a href="view_pro.php">View Product</a></li><br>
                <li><a href="view_cat.php">View Category</a></li><br>
                <li><a href="add_cat.php">Add Category</a></li><br>
                <li><a href="orders.php">Orders</a></li><br>
                <li><a href="index.php">Home</a></li><br>
                <li><a href="user.php">User</a></li><br>
                <li><a href="feedback.php">Feedbacks</a></li><br>
                <li><a href="adlogout.php">Logout</a></li> <!-- Logout link -->
            </ul>
        </aside>
        <main class="content">
            <h2>Welcome, Admin</h2>
            <!-- Total Sales Box -->
            <div class="box">
                <h3>Total Sales</h3>

                
                <?php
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

                // Retrieve total sales amount from credit_card_payments
                $sql_credit_card = "SELECT SUM(cc_amount) AS total_sales_credit_card FROM credit_card_payments";
                $result_credit_card = $conn->query($sql_credit_card);
                $total_sales_credit_card = 0;
                if ($result_credit_card->num_rows > 0) {
                    $row_credit_card = $result_credit_card->fetch_assoc();
                    $total_sales_credit_card = $row_credit_card["total_sales_credit_card"];
                }

                // Retrieve total sales amount from bank_transfer_payments
                $sql_bank_transfer = "SELECT SUM(amount) AS total_sales_bank_transfer FROM bank_transfer_payments";
                $result_bank_transfer = $conn->query($sql_bank_transfer);
                $total_sales_bank_transfer = 0;
                if ($result_bank_transfer->num_rows > 0) {
                    $row_bank_transfer = $result_bank_transfer->fetch_assoc();
                    $total_sales_bank_transfer = $row_bank_transfer["total_sales_bank_transfer"];
                }

                // Calculate total sales amount
                $total_sales = $total_sales_credit_card + $total_sales_bank_transfer;
                
                echo "<p>$" . number_format($total_sales, 2) . "</p>";

// Fetch total product count
$sql_total_products = "SELECT COUNT(*) AS total_products FROM products";
$result_total_products = $conn->query($sql_total_products);
$total_products_count = 0;
if ($result_total_products->num_rows > 0) {
    $row_total_products = $result_total_products->fetch_assoc();
    $total_products_count = $row_total_products["total_products"];
}
                $conn->close();
                ?>
            </div>
            <!-- Daily Users Box -->
            <div class="box">
                <h3>Daily Users</h3>
                <?php
                // Database connection
                $conn = new mysqli($servername, $username, $password, $dbname);

                // Check connection
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                // Retrieve daily users count
                $sql_daily_users = "SELECT COUNT(*) AS daily_users FROM user";
                $result_daily_users = $conn->query($sql_daily_users);
                $daily_users_count = 0;
                if ($result_daily_users->num_rows > 0) {
                    $row_daily_users = $result_daily_users->fetch_assoc();
                    $daily_users_count = $row_daily_users["daily_users"];
                }

                echo "<p>$daily_users_count</p>";

                $conn->close();
                ?>
            </div>
            <!-- Total Registered Users Box -->
            <div class="box">
                <h3>Total Registered Users</h3>
                <?php
                // Database connection
                $conn = new mysqli($servername, $username, $password, $dbname);

                // Check connection
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                // Retrieve total registered users count
                $sql_total_users = "SELECT COUNT(*) AS total_users FROM user";
                $result_total_users = $conn->query($sql_total_users);
                $total_users_count = 0;
                if ($result_total_users->num_rows > 0) {
                    $row_total_users = $result_total_users->fetch_assoc();
                    $total_users_count = $row_total_users["total_users"];
                }

                echo "<p>$total_users_count</p>";

                $conn->close();
                ?>
            </div>
            <!-- You can add more content here as needed -->
        </main>
    </div>
    <script src="script.js"></script>
</body>
</html>
