<?php
session_start();

// Check if the user is logged in
if (isset($_SESSION['username'])) {
    // Unset all session variables
    $_SESSION = array();

    // Destroy the session
    session_destroy();

    // Redirect to login page
    header("Location: indx.php");
    exit();
} else {
    // If the user is not logged in, redirect to the login page
    header("Location: indx.php");
    exit();
}
?>
