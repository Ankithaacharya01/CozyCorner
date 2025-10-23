<?php
session_start();
// Check if the user is not logged in
if (!isset($_SESSION['username'])) {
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

// Fetch categories for the dropdown
$sql = "SELECT * FROM category";
$result = $conn->query($sql);

// Handle form submission for adding item
if (isset($_POST['add_item'])) {
    $categoryId = $_POST['category_id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $url = $_POST['url'];
    $image = $_FILES['image']['name'];
    $target = "img/" . basename($image);

    $sql = "INSERT INTO items (category_id, name, description, price, image, url) VALUES ('$categoryId', '$name', '$description', '$price', '$image', '$url')";

    if ($conn->query($sql) === TRUE) {
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            echo "Item added successfully!";
        } else {
            echo "Failed to upload image.";
        }
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Item</title>
</head>
<body>
    <h2>Add Item</h2>
    <form method="post" action="" enctype="multipart/form-data">
        <label for="category_id">Category:</label><br>
        <select id="category_id" name="category_id">
            <?php while ($row = $result->fetch_assoc()): ?>
                <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
            <?php endwhile; ?>
        </select><br><br>
        <label for="name">Item Name:</label><br>
        <input type="text" id="name" name="name" required><br><br>
        <label for="description">Description:</label><br>
        <textarea id="description" name="description" required></textarea><br><br>
        <label for="price">Price:</label><br>
        <input type="text" id="price" name="price" required><br><br>
        <label for="url">URL:</label><br>
        <input type="text" id="url" name="url" required><br><br>
        <label for="image">Image:</label><br>
        <input type="file" id="image" name="image" required><br><br>
        <input type="submit" name="add_item" value="Add Item">
    </form>
</body>
</html>
