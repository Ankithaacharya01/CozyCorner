<?php
// Database connection settings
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

// Retrieve data from the AJAX request
$name = $_POST['name'];
$price = $_POST['price'];

// Prepare and execute SQL statement to insert data into the database
$sql = "INSERT INTO cart (product_name, product_price) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $name, $price);

if ($stmt->execute()) {
    echo "Product added to cart and stored in database!";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close database connection
$stmt->close();
$conn->close();
?>
