<?php
include_once 'db.php'; // Include your database connection file

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$product = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $image = $_POST['image'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $rating = $_POST['rating'];

    $sql = "UPDATE products SET name='$name', image='$image', description='$description', price='$price', category='$category', rating='$rating' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        echo "Product updated successfully!";
        header("Location: admin.php"); // Redirect back to admin page
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
</head>
<body>
    <h1>Edit Product</h1>
    <form method="POST" action="edit.php?id=<?php echo $id; ?>">
        <label>Name:</label>
        <input type="text" name="name" value="<?php echo $product['name']; ?>" required><br>
        <label>Image URL:</label>
        <input type="text" name="image" value="<?php echo $product['image']; ?>" required><br>
        <label>Description:</label>
        <textarea name="description" required><?php echo $product['description']; ?></textarea><br>
        <label>Price:</label>
        <input type="number" name="price" step="0.01" value="<?php echo $product['price']; ?>" required><br>
        <label>Category:</label>
        <input type="text" name="category" value="<?php echo $product['category']; ?>" required><br>
        <label>Rating:</label>
        <input type="number" name="rating" step="0.1" value="<?php echo $product['rating']; ?>" required><br>
        <button type="submit">Update Product</button>
    </form>
</body>
</html>
