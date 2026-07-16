<?php
session_start();

// Unset all session variables
$_SESSION = array();

// Destroy tracking session
session_destroy();

// Back to login page
header("location: login.php");
exit;
?>