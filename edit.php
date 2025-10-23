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

// Initialize variables
$categoryName = $imagePath = $categoryUrl = "";

// Retrieve category details based on ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM category WHERE id=$id";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $categoryName = $row['name'];
        $imagePath = $row['image'];
        $categoryUrl = $row['url'];
    } else {
        echo "Category not found.";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category</title>
</head>
<body>
    <h2>Edit Category</h2>
    <form method="post" action="edit_cat.php">
        <!-- Hidden input to pass category ID -->
        <input type="hidden" name="id" value="<?php echo $id; ?>">

        <label for="category_name">Category Name:</label><br>
        <input type="text" id="category_name" name="category_name" value="<?php echo $categoryName; ?>"><br><br>
        
        <label for="category_url">Category URL:</label><br>
        <input type="text" id="category_url" name="category_url" value="<?php echo $categoryUrl; ?>"><br><br>
        
        <label for="current_image">Current Image:</label><br>
        <img src="<?php echo $imagePath; ?>" alt="Category Image" style="max-width: 100px;"><br><br>

        <input type="submit" name="update_category" value="Update Category">
    </form>
</body>
</html>

<?php
// Close connection
$conn->close();
?>
