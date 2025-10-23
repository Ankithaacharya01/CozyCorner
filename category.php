<?php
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

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Prepare statement for inserting data
    $stmt = $conn->prepare("INSERT INTO category (name, image, url) VALUES (?, ?, ?)");

    // Bind parameters
    $stmt->bind_param("sss", $categoryName, $imagePath, $categoryUrl);

    // Set parameters and execute
    $categoryName = $_POST['categoryName'];
    $imageName = $_FILES["categoryImage"]["name"];
    $imagePath = "img/" . $imageName; // Adjust path for "img" folder
    $categoryUrl = $_POST['categoryUrl'];

    // File upload handling
    $target_dir = "img/"; // Adjust path for "img" folder
    $target_file = $target_dir . $imageName;
    $uploadOk = 1;

    // Check if file is an actual image
    $check = getimagesize($_FILES["categoryImage"]["tmp_name"]);
    if ($check === false) {
        echo "File is not an image.";
        $uploadOk = 1;
    }

    // Check file size
    $maxFileSize = 50000000; // Maximum file size in bytes (500KB)
    if ($_FILES["categoryImage"]["size"] > $maxFileSize) {
        echo "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    // Allow certain file formats
    $allowedExtensions = array("jpg", "jpeg", "png", "gif","webp");
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    if (!in_array($imageFileType, $allowedExtensions)) {
        echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.";
    } else {
        // Move the uploaded file to the target directory
        if (move_uploaded_file($_FILES["categoryImage"]["tmp_name"], $target_file)) {
            // Execute prepared statement
            if ($stmt->execute()) {
                echo "Category added successfully.";
            } else {
                echo "Error executing SQL: " . $stmt->error;
            }
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }

    // Close statement
    $stmt->close();
}

// Close connection
$conn->close();
?>
