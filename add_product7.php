<?php
session_start();
include 'config 7.php';

$message = ''; // Initialize an empty message variable



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $seller_id = $_SESSION['seller_id'];

    $target_dir = "uploads/";

    // Check if the uploads directory exists, if not create it
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $target_file = $target_dir . basename($_FILES["image"]["name"]);
    
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $sql = "INSERT INTO products (seller_id, name, description, price, image) VALUES ('$seller_id', '$name', '$description', '$price', '$target_file')";

        if ($conn->query($sql) === TRUE) {
            $message = "Product added successfully.";
        } else {
            $message = "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        $message = "Sorry, there was an error uploading your file.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f8f8;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            width: 400px;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        form {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        input[type="text"],
        input[type="number"],
        textarea,
        input[type="file"],
        button {
            width: calc(100% - 20px);
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            background-color: #f8f8f8;
            color: #333;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        textarea {
            height: 100px;
        }
        input[type="text"]:focus,
        input[type="number"]:focus,
        textarea:focus,
        input[type="file"]:focus,
        button:focus {
            outline: none;
            border-color: #45a049;
        }
        button {
            background-color: #45a049;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background-color: #4caf50;
        }
        .message {
            text-align: center;
            color: #e74c3c;
            margin-top: 10px;
        }
        a {
            display: block;
            text-align: center;
            margin-top: 10px;
            text-decoration: none;
            color: #45a049;
            font-size: 14px;
            transition: color 0.3s ease;
        }
        a:hover {
            color: #4caf50;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Add Product</h1>
        <?php if (!empty($message)): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        <form method="POST" action="" enctype="multipart/form-data">
            Name: <input type="text" name="name" required><br>
            Description: <textarea name="description" required></textarea><br>
            Price: <input type="number" name="price" step="0.01" required><br>
            Image: <input type="file" name="image" required><br>
            <button type="submit">Add Product</button>
        </form>
        <a href="view_products7.php">View Products</a> <!-- Added link to view products -->
        <a href="dashboard7.php">Back to Dashboard</a>
    </div>
</body>
</html>
