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

// Fetch categories from the database
$sql = "SELECT * FROM category";
$result = $conn->query($sql);

// Check if there are categories
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Categories</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            display: flex;
            height: 100vh;
        }

        .admin-panel {
            display: flex;
            width: 100%;
        }

        .sidebar {
            width: 200px;
            background-color: #333;
            color: #fff;
            padding: 20px;
            height: 100vh;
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
            font-size: 16px;
            font-weight: bold;
        }

        .sidebar a:hover {
            color: #c7125d;
        }

        .content {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }

        .category-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            margin-top: 20px;
        }

        .category {
            width: calc(24% - 15px);
            margin-bottom: 20px;
            text-align: center;
            position: relative;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .category img {
            width: 100%;
            height: auto;
            border-radius: 8px;
            margin-bottom: 10px;
            object-fit: cover;
            max-height: 200px;
        }

        .category-name {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .category-url {
            font-size: 0.8em;
            margin-bottom: 10px;
        }

        .edit-delete {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
        }

        .edit-delete button {
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 5px;
            border: none;
        }

        .edit-delete .edit-btn {
            background-color: #4CAF50;
            color: white;
        }

        .edit-delete .delete-btn {
            background-color: #f44336;
            color: white;
        }
    </style>
    <script>
        // JavaScript function to show confirmation dialog for delete
        function confirmDelete(id) {
            if (confirm("Are you sure you want to delete this category?")) {
                // If user confirms deletion, send AJAX request to delete_cat.php
                var xhr = new XMLHttpRequest();
                xhr.open('POST', 'delete_cat.php', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                xhr.onreadystatechange = function () {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        // Handle response from server if needed
                        console.log(xhr.responseText);
                        // Reload the page to reflect changes
                        window.location.reload();
                    }
                };
                xhr.send('id=' + id); // Send category ID to delete_cat.php for deletion
            }
        }

        // JavaScript function to redirect to edit page
        function editCategory(id) {
            window.location.href = 'edit.php?id=' + id; // Redirect to edit.php with category ID
        }
    </script>
</head>
<body>
    <div class="admin-panel">
        <?php include 'admindash.php'; ?>
        <div class="content">
            <?php
            if ($result->num_rows > 0) {
                echo '<div class="category-container">';
                // Output data of each row
                while($row = $result->fetch_assoc()) {
                    echo '<div class="category">';
                    echo '<img src="' . $row["image"] . '" alt="' . $row["name"] . '">';
                    echo '<div class="category-name">' . $row["name"] . '</div>';
                    echo '<div class="category-url">' . $row["url"] . '</div>';
                    echo '<div class="edit-delete">';
                    echo '<button class="edit-btn" onclick="editCategory(' . $row["id"] . ')">Edit</button>';
                    echo '<button class="delete-btn" onclick="confirmDelete(' . $row["id"] . ')">Delete</button>';
                    echo '</div>';
                    echo '</div>';
                }
                echo '</div>';
            } else {
                echo "No categories found.";
            }

            // Close connection
            $conn->close();
            ?>
        </div>
    </div>
</body>
</html>
