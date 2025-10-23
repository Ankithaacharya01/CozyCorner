<?php
$message = ""; // Initialize message variable

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];

    // Database connection
    $conn = new mysqli('localhost', 'root', '', 'user_form');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Check if username already exists
    $checkUserSql = "SELECT * FROM sellers WHERE username = ?";
    $stmt = $conn->prepare($checkUserSql);
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $message = "Username already taken. Please choose another.";
    } else {
        // Insert new user
        $sql = "INSERT INTO sellers (username, password, mobile, email) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ssss', $username, $password, $mobile, $email);

        if ($stmt->execute()) {
            $message = "Registration successful. Await admin approval.";
        } else {
            echo "Error: " . $stmt->error;
        }
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url('img/bc1.jpg');
            background-size: cover;
            background-position: center;
        }

        form {
            width: 300px;
            margin: 50px auto 0;
            height: 450px;
            background-color: rgba(255, 255, 255, 0.05);
            padding: 20px;
            border-radius: 40px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border: 4px solid rgba(0, 0, 0, 0.5);
            margin-top:-100px;
        }

        label {
            font-weight: bold;
            color: white;
        }

        input[type="text"],
        input[type="password"],
        input[type="email"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 20px;
            box-sizing: border-box;
            background-color: rgba(255, 255, 255, 0.05);
        }

        input[type="submit"] {
            background-color: grey;
            color: white;
            font-weight: bold;
            font-size: 15px;
            padding: 10px 15px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #520925;
        }

        h2 {
            color: white;
            text-align: center;
            font-size: 30px;
            margin: 40px auto 0;
            margin-bottom:100px;
        }

        .message {
            text-align: center;
            color: white;
            font-weight: bold;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            color: white;
        }
    </style>
</head>
<body>
<h2>Seller Registration</h2>
<form action="" method="post">
    <label for="username">Username:</label>
    <br><br>
    <input type="text" id="username" name="username" required>
    <br><br>
    <label for="password">Password:</label>
    <br><br>
    <input type="password" id="password" name="password" required>
    <br><br>
    <label for="mobile">Mobile Number:</label>
    <br><br>
    <input type="text" id="mobile" name="mobile" required>
    <br><br>
    <label for="email">Email:</label>
    <br><br>
    <input type="email" id="email" name="email" required>
    <br><br>
    <input type="submit" value="Register">
    <br>
</form>
<div class="message"><?php echo $message; ?></div> <!-- Display message -->
<div class="login-link">
    <a href="indx.php">Already registered? Login here</a>
</div>
</body>
</html>
