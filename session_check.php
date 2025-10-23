<?php
session_start();
if (isset($_SESSION['test'])) {
    echo $_SESSION['test']; // Should output 'Session is working'
} else {
    echo 'Session not working';
}
?>
