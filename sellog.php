<?php
session_start();

if (isset($_GET['logout']) && $_GET['logout'] == 1) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// The rest of your welcome.php content goes here
?>
