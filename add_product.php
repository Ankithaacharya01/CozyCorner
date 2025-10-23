<?php

session_start();
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "user_form";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM category";
$categories = $conn->query($sql);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $categoryId = $_POST['category_id'];
    $productName = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $image = $_FILES['image']['name'];
    $target = "img/" . basename($image);
    $rating = $_POST['rating'];

    $sql = "INSERT INTO products (product_name, description, price, image_url, category_id, rating) 
            VALUES ('$productName', '$description', '$price', '$image', '$categoryId', '$rating')";

    if ($conn->query($sql) === TRUE) {
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            echo "Product added successfully!";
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            height: 100vh;
            background-color: #f4f4f4;
        }
        .admin-panel {
            display: flex;
            width: 100%;
        }
        .sidebar {
            width: 200px;
            background-color: #333131;
            color: #fff;
            padding: 20px;
        }
        .sidebar img {
            width: 150px;
            height: 150px;
        }
        .sidebar h2 {
            margin-bottom: 20px;
        }
        .sidebar ul {
            list-style-type: none;
            padding: 0;
        }
        .sidebar li {
            margin-bottom: 10px;
        }
        .sidebar a {
            color: #f5c7da;
            text-decoration: none;
        }
        .content {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .form-container {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
            border: 2px solid #ccc;
        }
        h2 {
            margin-bottom: 20px;
            font-size: 24px;
            text-align: center;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        textarea {
            resize: vertical;
        }
        input[type="file"] {
            margin-bottom: 20px;
        }
        .star-rating {
            display: flex;
            margin-bottom: 20px;
        }
        .star-rating i {
            font-size: 24px;
            cursor: pointer;
            color: #ccc;
        }
        .star-rating i.fas {
            color: #f39c12;
        }
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background: #28a745;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background: #218838;
        }
    </style>
</head>
<body>
    <div class="admin-panel">
        <?php include 'admindash.php'; ?>
        <div class="content">
            <div class="form-container">
                <h2>Add Item</h2>
                <form method="post" action="" enctype="multipart/form-data">
                    <label for="category_id">Category:</label>
                    <select id="category_id" name="category_id">
                        <?php while ($row = $categories->fetch_assoc()): ?>
                            <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                    
                    <label for="name">Item Name:</label>
                    <input type="text" id="name" name="name" required>
                    
                    <label for="description">Description:</label>
                    <textarea id="description" name="description" required></textarea>
                    
                    <label for="price">Price:</label>
                    <input type="text" id="price" name="price" required>
                    
                    <label for="rating">Rating:</label>
                    <div class="star-rating">
                        <?php
                        for ($i = 1; $i <= 5; $i++) {
                            echo '<i id="star' . $i . '" class="far fa-star" onclick="toggleStar(' . $i . ')"></i>';
                        }
                        ?>
                    </div>
                    <input type="hidden" id="rating" name="rating" value="0">
                    
                    <label for="image">Image:</label>
                    <input type="file" id="image" name="image" required>
                    <br>
                    <input type="submit" name="add_item" value="Add Item">
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleStar(index) {
            for (let i = 1; i <= 5; i++) {
                const star = document.getElementById('star' + i);
                if (i <= index) {
                    star.classList.add('fas');
                    star.classList.remove('far');
                } else {
                    star.classList.add('far');
                    star.classList.remove('fas');
                }
            }
            document.getElementById('rating').value = index;
        }
    </script>
</body>
</html>
