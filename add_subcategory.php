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

// Fetch categories and subcategories for the dropdown
$sql = "SELECT * FROM subcategories";
$result = $conn->query($sql);
$subcategories = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $subcategories[] = $row;
    }
}

// Handle form submission for adding subcategory
if (isset($_POST['add_subcategory'])) {
    $parentId = $_POST['parent_id'];
    $name = $_POST['name'];
    $url = $_POST['url'];
    $image = $_FILES['image']['name'];
    $target = "img/" . basename($image);

    $sql = "INSERT INTO subcategories (parent_id, name, url, image) VALUES ('$parentId', '$name', '$url', '$image')";
    if ($conn->query($sql) === TRUE) {
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            echo "Subcategory added successfully!";
        } else {
            echo "Failed to upload image.";
        }
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Subcategory</title>
</head>
<body>
    <h2>Add Subcategory</h2>
    <form method="post" action="" enctype="multipart/form-data">
        <label for="parent_id">Parent Category or Subcategory:</label><br>
        <select id="parent_id" name="parent_id" required>
            <option value="">Select Parent</option>
            <?php
            foreach ($subcategories as $subcategory) {
                echo "<option value='" . $subcategory['id'] . "'>" . $subcategory['name'] . "</option>";
            }
            ?>
        </select><br><br>

        <label for="name">Subcategory Name:</label><br>
        <input type="text" id="name" name="name" required><br><br>
        
        <label for="url">Subcategory URL:</label><br>
        <input type="text" id="url" name="url" required><br><br>
        
        <label for="image">Subcategory Image:</label><br>
        <input type="file" id="image" name="image" accept="image/*" required><br><br>
        
        <input type="submit" name="add_subcategory" value="Add Subcategory">
    </form>
</body>
</html>

<?php
$conn->close();
?>
