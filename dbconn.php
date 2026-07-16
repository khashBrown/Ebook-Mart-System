<?php
/* php & mysqldb connection file */
$user = "root"; // mysql username
$pass = ""; // mysql password
$host = "localhost"; // server name or ip address
$dbname = "ebook"; // your db name

$dbconn = mysqli_connect($host, $user, $pass, $dbname) or die(mysqli_error($dbconn));
?>

