<?php
$category_id = isset($_GET['category_id']) ? $_GET['category_id'] : 1; // Default to category 1

// Fetch categories for sidebar or navigation
$sql = "SELECT * FROM category";
$category = $conn->query($sql);

// Fetch products by category
$sql = "SELECT * FROM products WHERE category_id=$category_id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
</head>
<body>
    <header>
        <!-- Navigation links for categories -->
        <nav>
            <ul>
                <?php while ($row = $category->fetch_assoc()): ?>
                    <li><a href="products.php?category_id=<?php echo $row['id']; ?>"><?php echo $row['name']; ?></a></li>
                <?php endwhile; ?>
            </ul>
        </nav>
    </header>

    <div class="product-container">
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
            echo "No products found.";
        }
        ?>
    </div>
</body>
</html>
