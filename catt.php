<?php
session_start();
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "user_form";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$categoryId = $_GET['category_id'];
$sql = "SELECT * FROM products WHERE category_id = $categoryId";
$result = $conn->query($sql);

$sqlCategory = "SELECT name FROM category WHERE id = $categoryId";
$categoryResult = $conn->query($sqlCategory);
$categoryName = $categoryResult->fetch_assoc()['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $categoryName; ?> Products</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <h2><?php echo $categoryName; ?> Products</h2>
    <div class="products">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '<div class="product_card">';
                echo '<div class="product_image">';
                echo '<img src="img/' . basename($row["image_url"]) . '" alt="' . $row["product_name"] . '">';
                echo '</div>';
                echo '<div class="product_tag">';
                echo '<p>' . $row["product_name"] . '</p>';
                echo '<div class="product_icon">';
                $rating = isset($row["rating"]) ? $row["rating"] : 0;
                for ($i = 0; $i < $rating; $i++) {
                    echo '<i class="fas fa-star"></i>';
                }
                echo '</div>';
                echo '<p class="price">Rs.' . $row["price"] . '</p>';
                echo '<a href="#" class="products_btn" onclick="checkLoginStatus(\'payment\')">Buy now</a>';
                echo '<button onclick="addToCart(\'' . $row["product_name"] . '\',' . $row["price"] . ')">Add to Cart</button>';
                echo '</div>';
                echo '</div>';
            }
        } else {
            echo "No products found in this category.";
        }
        $conn->close();
        ?>
    </div>
</body>
</html>
