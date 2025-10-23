<?php
session_start();

// Check if the user is already logged in
if (isset($_SESSION['username'])) {
    header("Location: welcome.php");
    exit();
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = md5($_POST["password"]); // Use a better hashing mechanism in production

    // Database connection
    $conn = new mysqli('localhost', 'root', '', 'user_form');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT * FROM sellers WHERE username = '$username' AND password = '$password' AND approved = 1";
    $result = $conn->query($sql);

    if ($result->num_rows === 1) {
        $_SESSION['username'] = $username;
        if ($username === 'admin') {
            header("Location: admin_dash.php");
        } else {
            header("Location: seller_dash.php");
        }
        exit();
    } else {
        $error_message = "Invalid username or password, or your account is not approved.";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-image: url('img/bc1.jpg'); /* Replace 'background-image.jpg' with the path to your image */
        background-size: cover;
        background-position: center;
    }

    form {
        width: 300px;
        margin: 50px auto 0;
        height: 300px;
        background-color: rgba(255, 255, 255, 0.05); /* Add a semi-transparent white background to make the form stand out */
        padding: 20px;
        border-radius: 40px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Add a subtle shadow for depth */
        border: 4px solid rgba(0, 0, 0, 0.5); /* Add a transparent border around the form */
    }

    label {
        font-weight: bold;
        color: white;
    }

    input[type="text"],
    input[type="password"] {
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
    }
</style>
</head>
<body>
<h2>Admin Login</h2>
<form action="" method="post">
    <label for="username">Username:</label>
    <br><br>
    <input type="text" id="username" name="username" required>
    <br><br>
    <label for="password">Password:</label>
    <br><br>
    <input type="password" id="password" name="password" required>
    <br><br>
    <input type="submit" value="Login">
    <br>
    <?php if (isset($error_message)) { ?>
    <p style="color: red;"><?php echo $error_message; ?></p>
    <?php } ?>
</form>
</body>
</html>
