<?php
include 'config 7.php';

$message = ''; // Variable to store messages

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $password = password_hash($conn->real_escape_string($_POST['password']), PASSWORD_BCRYPT);

    // Check if the username already exists
    $check_sql = "SELECT id FROM sellers WHERE username='$username'";
    $result = $conn->query($check_sql);

    if ($result->num_rows > 0) {
        $message = "Error: Username already exists. Please choose a different username.";
    } else {
        // Insert the new user if the username is not taken
        $insert_sql = "INSERT INTO sellers (username, password, approval_status) VALUES ('$username', '$password', 'pending')";

        
        if ($conn->query($insert_sql) === TRUE) {
            $message = "Registration successful. <a href='login7.php'>Login here</a>";
        } else {
            $message = "Error: " . $insert_sql . "<br>" . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Seller Registration</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
            text-align: center;
        }
        h1 {
            margin-bottom: 20px;
            color: #333;
        }
        input[type="text"],
        input[type="password"] {
            width: calc(100% - 20px);
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #45a049;
        }
        .message {
            margin: 20px 0;
            color: #e74c3c; /* Default to error color */
        }
        .success {
            color: #2ecc71;
        }
        .error {
            color: #e74c3c;
        }
        .login-link {
            margin-top: 20px;
            display: block;
            color: #3498db;
            text-decoration: none;
        }
        .login-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Register as a Seller</h1>
        <?php if (!empty($message)): ?>
            <div class="message <?php echo strpos($message, 'successful') !== false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        <form method="POST" action="register7.php">
            Username: <input type="text" name="username" required><br>
            Password: <input type="password" name="password" required><br>
            <button type="submit">Register</button>
        </form>
        <a class="login-link" href="login7.php">Already have an account? Login here</a>
    </div>
</body>
</html>
