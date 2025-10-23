<?php
session_start();
include 'config 7.php';

if (!isset($_SESSION['seller_id'])) {
    header("Location: login7.php");
    exit();
}

$seller_id = $_SESSION['seller_id'];
$search_query = "";

if (isset($_POST['search'])) {
    $search_query = $_POST['search_query'];
    $sql = "SELECT * FROM products WHERE seller_id='$seller_id' AND status='Active' AND (name LIKE '%$search_query%' OR description LIKE '%$search_query%')";
} else {
    $sql = "SELECT * FROM products WHERE seller_id='$seller_id'";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Products</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            color: #333;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #2c3e50;
        }
        .search-form {
            text-align: center;
            margin-bottom: 20px;
        }
        .search-form input[type="text"] {
            padding: 10px;
            width: 70%;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        .search-form button {
            padding: 10px;
            border: none;
            background-color: #3498db;
            color: white;
            border-radius: 8px;
            cursor: pointer;
        }
        .product {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 16px;
            margin: 16px 0;
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
        }
        .product img {
            max-width: 150px;
            border-radius: 8px;
            margin-right: 16px;
        }
        .product h2 {
            margin: 0 0 10px;
            font-size: 1.5em;
            color: #34495e;
        }
        .product p {
            margin: 0 0 10px;
            font-size: 1em;
        }
        .product .price {
            font-weight: bold;
            color: #e74c3c;
        }
        .product a {
            margin-right: 10px;
        }
        .back-link {
            display: block;
            margin: 20px 0;
            text-align: center;
            font-size: 1.1em;
            color: #3498db;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Your Products</h1>
        <form class="search-form" method="POST" action="">
            <input type="text" name="search_query" placeholder="Search active products..." value="<?php echo htmlspecialchars($search_query); ?>">
            <button type="submit" name="search">Search</button>
        </form>
        <?php while($row = $result->fetch_assoc()) { ?>
            <div class="product">
                <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                <div>
                    <h2><?php echo htmlspecialchars($row['name']); ?></h2>
                    <p><?php echo htmlspecialchars($row['description']); ?></p>
                    <p class="price"><?php echo htmlspecialchars($row['price']); ?></p>
                    <?php if ($row['status'] == 'Active'): ?>
                        <a href="deactivate_product.php?id=<?php echo $row['id']; ?>">Deactivate</a>
                    <?php else: ?>
                        <a href="activate_product.php?id=<?php echo $row['id']; ?>">Activate</a>
                    <?php endif; ?>
                    <a href="edit_product7.php?id=<?php echo $row['id']; ?>">Edit</a>
                </div>
            </div>
        <?php } ?>
        <a class="back-link" href="dashboard7.php">Back to Dashboard</a>
    </div>
</body>
</html>