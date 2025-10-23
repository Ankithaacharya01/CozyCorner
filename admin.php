<?php
include_once 'db.php'; // Include your database connection file

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Handle form submission
    $name = $_POST['name'];
    $image = $_POST['image'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $rating = $_POST['rating'];

    $sql = "INSERT INTO products (name, image, description, price, category, rating) VALUES ('$name', '$image', '$description', '$price', '$category', '$rating')";
    if (mysqli_query($conn, $sql)) {
        echo "New product added successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}

// Fetch products to display
$result = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Page</title>
</head>
<body>
    <h1>Admin Page</h1>
    <h2>Database Connection Status:</h2>
    <?php include 'db.php'; // Display connection status ?>

    <form method="POST" action="admin.php">
        <label>Name:</label>
        <input type="text" name="name" required><br>
        <label>Image URL:</label>
        <input type="text" name="image" required><br>
        <label>Description:</label>
        <textarea name="description" required></textarea><br>
        <label>Price:</label>
        <input type="number" name="price" step="0.01" required><br>
        <label>Category:</label>
        <input type="text" name="category" required><br>
        <label>Rating:</label>
        <input type="number" name="rating" step="0.1" required><br>
        <button type="submit">Add Product</button>
    </form>

    <h2>Products</h2>
    <table border="1">
        <tr>
            <th>Name</th>
            <th>Image</th>
            <th>Description</th>
            <th>Price</th>
            <th>Category</th>
            <th>Rating</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><img src="<?php echo $row['image']; ?>" width="100"></td>
            <td><?php echo $row['description']; ?></td>
            <td><?php echo $row['price']; ?></td>
            <td><?php echo $row['category']; ?></td>
            <td><?php echo $row['rating']; ?></td>
            <td>
                <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
