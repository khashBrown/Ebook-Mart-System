<?php
session_start();
require_once "dbconn.php";

if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "admin") {
    header("location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title       = mysqli_real_escape_string($dbconn, $_POST['book_title']);
    $author      = mysqli_real_escape_string($dbconn, $_POST['book_author']);
    $category_id = intval($_POST['category_id']); 
    $price       = mysqli_real_escape_string($dbconn, $_POST['book_price']);
    $content     = "This is a placeholder preview for " . $title; 

    // FIXED: Formatted to populate standard structural columns to honor your ebook.sql scheme rules
    $sql = "INSERT INTO book (book_title, book_author, category_id, book_price, book_description, book_isbn, book_language, book_pages, book_publishdate, book_publisher) 
            VALUES ('$title', '$author', '$category_id', '$price', '$content', '000-000-000', 'English', 150, NOW(), 'Local Publisher')";

    if (mysqli_query($dbconn, $sql)) {
        echo "<script>
                alert('Book added successfully!');
                window.location.href = 'admin.php';
              </script>";
    } else {
        echo "Database Constraints Error: " . mysqli_error($dbconn);
    }
} else {
    header("location: admin.php");
    exit;
}
?>