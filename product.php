<?php
include_once 'db.php'; // Include your database connection file

$result = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
</head>
<body>
    <div class="products">
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <div class="product_card">
            <div class="product_image">
                <a href="desc.php?id=<?php echo $row['id']; ?>">
                    <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                </a>
            </div>
            <div class="product_tag">
                <p><?php echo $row['name']; ?></p>
                <div class="product_icon">
                    <?php for ($i = 0; $i < floor($row['rating']); $i++) echo '<i class="fas fa-star"></i>'; ?>
                    <?php if ($row['rating'] - floor($row['rating']) > 0) echo '<i class="fas fa-star-half-alt"></i>'; ?>
                </div>
                <p class="price">Rs.<?php echo $row['price']; ?></p>
                <a href="#" class="products_btn" onclick="checkLoginStatus('payment')">Buy now</a>
                <button onclick="addToCart('<?php echo $row['name']; ?>', <?php echo $row['price']; ?>)">Add Cart</button>
            </div>
        </div>
        <?php } ?>
    </div>
</body>
</html>
