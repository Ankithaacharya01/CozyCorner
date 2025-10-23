<?php
session_start();
// Check if the user is not logged in
if (!isset($_SESSION['username'])) {
    header("Location: indx.php");
    exit();
}
// Logout functionality
if (isset($_GET['logout']) && $_GET['logout'] == 1) {
    // Unset all session variables
    $_SESSION = array();

    // Destroy the session
    session_destroy();
    // Redirect to login page
    header("Location: indx.php");
    exit();
}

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

// Retrieve products from the database
$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Products</title>
   <style>
    .product-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-start; /* Align items at the start of the flex container */
    }

    .product {
        width: 290px; /* Adjust the width as needed */
        margin: 10px;
        border: 1px solid #ccc;
        padding: 10px;
        text-align: center;
    }

    .product img {
        max-width: 100%;
        height: auto;
    }

    .sidebar {
        width: 0;
        position: fixed;
        z-index: 1;
        top: 0;
        left: 0;
        background-color: #f0f0f0;
        overflow-x: hidden;
        transition: 0.5s;
        padding-top: 60px;
    }

    .sidebar ul {
        list-style-type: none;
        padding: 0;
    }

    .sidebar li {
        margin-bottom: 10px;
    }

    .sidebar a {
        text-decoration: none;
        color: #333;
        font-size:16px;
        font-weight:bold;
    }
    
    .sidebar a:hover {
        color: #c7125d;
    }

    .closebtn {
        position: absolute;
        top: 10px;
        right: 25px;
        font-size: 36px;
        margin-left: 50px;
    }
    </style>
     <script>
        function openNav() {
            document.getElementById("mySidebar").style.width = "250px";
        }

        function closeNav() {
            document.getElementById("mySidebar").style.width = "0";
        }

        // JavaScript function to show confirmation dialog for delete
        function confirmDelete(id) {
            if (confirm("Are you sure you want to delete this product?")) {
                window.location.href = "delete_product.php?id=" + id + "&confirm=true";
            }
        }

        // JavaScript function to redirect to edit page
        function editProduct(id) {
            window.location.href = "edit_product.php?id=" + id;
        }
    </script>
</head>
<body>
    <div class="admin-panel">
        <div id="mySidebar" class="sidebar">
            <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
            <ul>
                <h2>Menu</h2>
                <li><a href="welcome.php">Dashboard</a></li>
                <li><a href="add_product.php">Add Products</a></li>
                <li><a href="view_pro.php">view Products</a></li>
                <li><a href="add_cat.php">Add Category </a></li>
                <li><a href="view_cat.php">View Category</a></li>
                <li><a href="orders.php">Orders</a></li>
                <li><a href="user.php">Users</a></li>
                <li><a href="feedback.php">Feedbacks</a></li><br>
              
            </ul>
        </div>
        <main class="content">
            <h2>View Products</h2>
            <button class="openbtn" onclick="openNav()">&#9776; </button>
            <div class="product-container">
            <?php
            // Check if any products were found
            if ($result && $result->num_rows > 0) {
                // Output data of each row
                while($row = $result->fetch_assoc()) {
                    $id = $row["id"];
                    $productName = $row["product_name"];
                    $description = $row["description"];
                    $price = $row["price"];
                    // Construct the image URL with the path to the "img" folder
                    $imageURL = "img/" . $row["image_url"];

                    // Display product information including the image
                    echo "<div class='product'>";
                    echo "<h3>$productName</h3>";
                    echo "<p>Description: $description</p>";
                    echo "<p>Price: $price</p>";
                    // Display the image
                    echo "<img src='$imageURL' alt='$productName'>";
                    // Add edit and delete links
                    echo "<p><a href='javascript:void(0);' onclick='editProduct($id)'>Edit</a> | <a href='javascript:void(0);' onclick='confirmDelete($id)'>Delete</a></p>";
                    echo "</div>";
                }
            } else {
                echo "No products found.";
            }

            ?>
            </div>
        </main>
    </div>
</body>
</html>

<?php
// Close connection
$conn->close();
?>
