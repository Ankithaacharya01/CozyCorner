<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - User Feedback</title>
    <link rel="stylesheet" href="dash.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <div class="admin-panel">
        <aside class="sidebar">
            <img src="img/logo11.png">
            <ul>
                <center><h2 style="color:rgb(223, 29, 94);">MENU</h2></center>
                <li><a href="add_product.php">Add Product</a></li><br>
                <li><a href="view_pro.php">View Product</a></li><br>
                <li><a href="view_cat.php">View Category</a></li><br>
                <li><a href="add_cat.php">Add Category</a></li><br>
                <li><a href="orders.php">Orders</a></li><br>
                <li><a href="index.php">Home</a></li><br>
                <li><a href="user.php">User</a></li><br>
                <li><a href="feedback.php">Feedbacks</a></li><br>
                <li><a href="adlogout.php">Logout</a></li> <!-- Logout link -->
            </ul>
        </aside>
        <main class="content">
            <h2>User Feedback</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Start the session
                    session_start();

                    // Database connection settings
                    $servername = "localhost";
                    $username = "root";
                    $password = "";
                    $dbname = "user_form";

                    // Establish a connection to the database
                    $conn = new mysqli($servername, $username, $password, $dbname);

                    // Check connection
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }

                    // Fetch feedback from the database
                    $sql = "SELECT id, name, email, message FROM contact_msg ORDER BY id DESC";
                    $result = $conn->query($sql);

                    // Error handling
                    if (!$result) {
                        die("Query failed: " . $conn->error);
                    }

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                <td>" . $row['id'] . "</td>
                                <td>" . $row['name'] . "</td>
                                <td>" . $row['email'] . "</td>
                                <td>" . $row['message'] . "</td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>No feedback available.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
            <?php
            // Close database connection
            $conn->close();
            ?>
        </main>
    </div>
</body>
</html>
