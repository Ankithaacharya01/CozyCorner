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

// Retrieve product details from the database based on the provided ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM products WHERE id=$id";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $productName = $row["product_name"];
        $description = $row["description"];
        $price = $row["price"];
        $rating = $row["rating"]; // Assuming there's a field named "ratings" in your products table
        $imageURL = "img/" . $row["image_url"];
    } else {
        echo "Product not found.";
        exit();
    }
}

// Update product details in the database
if (isset($_POST['update_product'])) {
    $productName = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $rating = $_POST['rating']; // Assuming there's a field named "ratings" in your products table

    // You can add image update logic here if needed

    $sql = "UPDATE products SET product_name='$productName', description='$description', price='$price', rating='$rating' WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "Product updated successfully!";
    } else {
        echo "Error updating product: " . $conn->error;
    }
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
</head>
<body>
    <h2>Edit Product</h2>
    <form method="post" action="" enctype="multipart/form-data">
        <label for="name">Product Name:</label><br>
        <input type="text" id="name" name="name" value="<?php echo $productName; ?>" required><br><br>
        <label for="description">Description:</label><br>
        <textarea id="description" name="description" required><?php echo $description; ?></textarea><br><br>
        <label for="price">Price:</label><br>
        <input type="text" id="price" name="price" value="<?php echo $price; ?>" required><br><br>
        <!-- Add rating field -->
        <label for="ratings">Ratings:</label><br>
        <input type="text" id="rating" name="rating" value="<?php echo $rating; ?>" required><br><br>
        <!-- You can include the image upload field here if needed -->
        <input type="submit" name="update_product" value="Update Product">
    </form>
</body>
</html>
