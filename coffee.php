<?php
include_once 'header2.php';

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "user_form";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$category_id = 13; // Example category ID for chairs, change as per your database
$sql = "SELECT * FROM products WHERE category_id = $category_id";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CozyCorner Beds</title>
    <link rel="stylesheet" href="cat1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script>
        function checkLoginStatus(action, product, price, image) {
            console.log("Checking login status...");
            var xhr = new XMLHttpRequest();
            xhr.open('GET', 'check_login.php', true);
            xhr.onload = function() {
                console.log("Response received:", this.responseText);
                if (this.status === 200 && this.responseText.trim() === 'logged_in') {
                    if (action === 'payment') {
                        window.location.href = 'payment1.html';
                    } else if (action === 'addToCart') {
                        addToCart(product, price, image);
                    }
                } else {
                    alert('Please log in to continue.');
                    window.location.href = 'login2.php';
                }
            };
            xhr.send();
        }

        function addToCart(product, price, image) {
            alert('Added ' + product + ' to the cart at price Rs.' + price);

            // Create cart item object
            var cartItem = {
                name: product,
                price: price,
                image: image,
                quantity: 1 // Default quantity set to 1
            };

            // Get existing cart items from localStorage or initialize empty array
            var cart = JSON.parse(localStorage.getItem('cart')) || [];

            // Check if the item is already in the cart
            var existingItem = cart.find(item => item.name === product);

            if (existingItem) {
                // If the item exists, update the quantity
                existingItem.quantity += 1;
            } else {
                // If the item does not exist, add it to the cart
                cart.push(cartItem);
            }

            // Save the updated cart back to localStorage
            localStorage.setItem('cart', JSON.stringify(cart));

            // Update the cart count
            updateCartCount();
        }

        function updateCartCount() {
            var cart = JSON.parse(localStorage.getItem('cart')) || [];
            var cartCount = cart.length;
            document.querySelector('.cart-count').innerText = cartCount;
        }

        window.onload = function() {
            updateCartCount();
        };
    </script>
</head>
<body>
    <h1>Beds Products</h1>
    <div class="products">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $image_url = 'img/' . basename($row["image_url"]);
                echo '<div class="product_card">';
                echo '<div class="product_image">';
                echo '<img src="' . $image_url . '" alt="' . $row["product_name"] . '">';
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
                echo '<button onclick="checkLoginStatus(\'addToCart\', \'' . $row["product_name"] . '\', ' . $row["price"] . ', \'' . $image_url . '\')">Add to Cart</button>';
                echo '</div>';
                echo '</div>';
            }
        } else {
            echo "0 results";
        }
        $conn->close();
        ?>
    </div>
</body>
</html>
