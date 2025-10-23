<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: selogin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approval Pending</title>
</head>
<body>
    <h1>Approval Pending</h1>
    <p>Your account is not approved yet. Please wait for admin approval.</p>
    <a href="selogin.php">Back to Login</a>
</body>
</html>
