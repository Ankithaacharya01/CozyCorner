<?php
session_start();

// Check if the user is logged in and is an admin
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: seller_dash.php");
    exit();
}

// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'user_form');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle approval and disapproval actions
if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    $conn->query("UPDATE sellers SET approved = 1 WHERE id = $id");
} elseif (isset($_GET['disapprove'])) {
    $id = intval($_GET['disapprove']);
    $conn->query("DELETE FROM sellers WHERE id = $id");
}

// Get the list of sellers pending approval
$result = $conn->query("SELECT id, username FROM sellers WHERE approved = 0");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Approve Sellers</title>
    <link rel="stylesheet" href="dash.css">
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
                <li><a href="add_cat.html">Add Category</a></li><br>
                <li><a href="daily_users.php">Daily Users</a></li><br>
                <li><a href="total_sales.php">Total Sales</a></li><br>
                <li><a href="total_products.php">Total Products</a></li><br>
                <li><a href="admin_approve_sellers.php">Seller Approval</a></li><br>
                <li><a href="welcome.php?logout=1">Logout</a></li> <!-- Logout link -->
            </ul>
        </aside>
        <main class="content">
            <h2>Approve Sellers</h2>
            <table border="1">
                <tr>
                    <th>Username</th>
                    <th>Action</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td>
                        <a href="?approve=<?php echo $row['id']; ?>">Approve</a>
                        <a href="?disapprove=<?php echo $row['id']; ?>">Disapprove</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </main>
    </div>
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
