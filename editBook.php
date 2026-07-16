<?php
session_start();
require_once "dbconn.php";

// 1. Security Check
if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "admin") {
    header("location: login.php");
    exit;
}

// 2. Fetch current book into book variable for automatic filling the form
if (isset($_GET['id'])) {
    $book_id = mysqli_real_escape_string($dbconn, $_GET['id']);
    $query = "SELECT * FROM book WHERE book_id = '$book_id'";
    $result = mysqli_query($dbconn, $query);
    
    if (mysqli_num_rows($result) == 1) {
        $book = mysqli_fetch_assoc($result);
    } else {
        echo "Book not found.";
        exit;
    }
} else if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("location: admin.php");
    exit;
}

// 3. Handle data from update submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $book_id     = mysqli_real_escape_string($dbconn, $_POST['book_id']);
    $title       = mysqli_real_escape_string($dbconn, $_POST['book_title']);
    $author      = mysqli_real_escape_string($dbconn, $_POST['book_author']);
    $category_id = intval($_POST['category_id']); // Updated target structure column reference
    $price       = mysqli_real_escape_string($dbconn, $_POST['book_price']);

    // Map properties cleanly to your table setup
    $sql = "UPDATE book SET 
            book_title = '$title', 
            book_author = '$author', 
            category_id = '$category_id', 
            book_price = '$price' 
            WHERE book_id = '$book_id'";

    if (mysqli_query($dbconn, $sql)) {
        echo "<script>
                alert('Book updated successfully!');
                window.location.href = 'admin.php';
              </script>";
    } else {
        echo "Error updating book: " . mysqli_error($dbconn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book - Admin Panel</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .edit-container {
            max-width: 600px;
            margin: 50px auto;
            background: #1e293b;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            color: #f8fafc;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #334155;
            background: #0f172a;
            color: #fff;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }
        .btn-save {
            background-color: #10b981;
            color: white;
            border: none;
            padding: 12px 20px;
            cursor: pointer;
            border-radius: 4px;
            font-weight: bold;
            flex: 1;
        }
        .btn-cancel {
            background-color: #64748b;
            color: white;
            text-align: center;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 4px;
            font-weight: bold;
            flex: 1;
        }
    </style>
</head>
<body>

<div class="edit-container">
    <h2>Edit Book Details</h2>
    <hr style="border-color: #334155; margin-bottom: 25px;">
    
    <form action="editBook.php" method="POST">
        <input type="hidden" name="book_id" value="<?php echo $book['book_id']; ?>">

        <div class="form-group">
            <label>Book Title</label>
            <input type="text" name="book_title" value="<?php echo htmlspecialchars($book['book_title']); ?>" required>
        </div>

        <div class="form-group">
            <label>Author</label>
            <input type="text" name="book_author" value="<?php echo htmlspecialchars($book['book_author']); ?>" required>
        </div>

        <div class="form-group">
            <label>Category ID (Number)</label>
            <input type="number" name="category_id" value="<?php echo htmlspecialchars($book['category_id']); ?>" required>
        </div>

        <div class="form-group">
            <label>Price (RM)</label>
            <input type="number" step="0.01" name="book_price" value="<?php echo htmlspecialchars($book['book_price']); ?>" required>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn-save">Save Changes</button>
            <a href="admin.php" class="btn-cancel">Cancel</a>
        </div>
    </form>
</div>

</body>
</html>