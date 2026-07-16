<?php
session_start();
require_once "dbconn.php";

if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "admin") {
    header("location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $book_id = mysqli_real_escape_string($dbconn, $_GET['id']);
    
    // 1. Delete dependent relations from cart mapping
    mysqli_query($dbconn, "DELETE FROM cart WHERE book_id = '$book_id'");
    
    // 2. Clear out dependencies inside the actual book_order layout table
    mysqli_query($dbconn, "DELETE FROM book_order WHERE book_id = '$book_id'");
    
    // 3. Safely delete the primary book catalog row item
    $sql = "DELETE FROM book WHERE book_id = '$book_id'";
    
    if (mysqli_query($dbconn, $sql)) {
        echo "<script>
                alert('Book deleted successfully!');
                window.location.href = 'admin.php';
              </script>";
    } else {
        echo "Error deleting record: " . mysqli_error($dbconn);
    }
} else {
    header("location: admin.php");
    exit;
}
?>