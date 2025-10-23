<?php
session_start();

if (isset($_SESSION["user"])) {
    header("Location: index5.php");
    exit;
}

if (isset($_POST["submit"])) {
    $fullName = $_POST["fullname"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $passwordRepeat = $_POST["repeat_password"];
    $address = $_POST["address"];
    $mobile = $_POST["mobile"];  // Changed phone_number to mobile

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $errors = array();

    // Validate inputs
    if (empty($fullName) || empty($email) || empty($password) || empty($passwordRepeat) || empty($address) || empty($mobile)) {
        $errors['empty_fields'] = "All fields are required";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format";
    }

    if (strlen($password) < 8) {
        $errors['password_length'] = "Password must be at least 8 characters long";
    }

    if ($password !== $passwordRepeat) {
        $errors['password_match'] = "Passwords do not match";
    }

    require_once "database5.php";

    // Check if user already exists
    $sql = "SELECT * FROM user WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt === false) {
        die('Prepare failed: ' . htmlspecialchars(mysqli_error($conn)));
    }

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        $errors['user_exists'] = "Email already registered";
    }

    // If no errors, insert the user into the database
    if (empty($errors)) {
        $sql = "INSERT INTO user (full_name, email, password, address, mobile, created_at) VALUES (?, ?, ?, ?, ?, CURRENT_TIMESTAMP)";
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt === false) {
            die('Prepare failed: ' . htmlspecialchars(mysqli_error($conn)));
        }

        mysqli_stmt_bind_param($stmt, "sssss", $fullName, $email, $passwordHash, $address, $mobile);  // Changed phone_number to mobile
        if (!mysqli_stmt_execute($stmt)) {
            die('Execute failed: ' . htmlspecialchars(mysqli_stmt_error($stmt)));
        }

        $_SESSION["user"] = $fullName;
        header("Location: index5.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link rel="stylesheet" href="reg.css"> <!-- Add your custom CSS file -->
    <style>
        body {
            background-image: url('img/back.jpg'); /* Replace 'background.jpg' with the path to your background image */
            background-size: cover;
            background-repeat: no-repeat;
        }

        .container {
            background: rgba(255, 255, 255, 0.2);
            padding: 20px;
            border-radius: 10px;
        }
    </style>
</head>
<body><br><br><br><br>
    <div class="container">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <p><?= $error ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form action="registration2.php" method="post">
            <div class="form-group">
                <input type="text" placeholder="Full Name:" name="fullname" class="form-control" required>
            </div>
            <div class="form-group">
                <input type="email" placeholder="Email:" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <input type="password" placeholder="Password:" name="password" class="form-control" required>
            </div>
            <div class="form-group">
                <input type="password" placeholder="Repeat Password:" name="repeat_password" class="form-control" required>
            </div>
            <div class="form-group">
                <textarea type="text" placeholder="Address:" name="address" class="form-control" required></textarea>
            </div>
            <div class="form-group">
                <input type="tel" placeholder="Mobile Number:" name="mobile" class="form-control" required> <!-- Changed phone_number to mobile -->
            </div>
            <div class="form-btn">
                <input type="submit" value="Register" name="submit" class="btn btn-primary">
            </div>
        </form>
        <div>
            <p><strong>Already registered </strong><a href="login2.php"><strong>Login Here</strong></a></p>
        </div>
    </div>
</body>
</html>
