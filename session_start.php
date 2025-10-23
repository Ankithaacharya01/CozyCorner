<?php
session_start();
$_SESSION['test'] = 'Session is working';
?>

<a href="session_check.php">Check Session</a>
