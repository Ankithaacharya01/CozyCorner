<?php
$hostName = "localhost";
$dbUser = "root";
$dbPassword = "";
$dbName = "user_form";
$conn = mysqli_connect($hostName, $dbUser, $dbPassword, $dbName);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
