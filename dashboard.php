<?php
session_start();

// 1. Absolute security guard at the very top line - updated to 'customer'
if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "customer") {
    header("location: login.php");
    exit;
}

// 2. Connect to the core system database
require_once "dbconn.php";

// Updated to match the key saved in loginProcess.php
$user_id = $_SESSION["user_id"];

// add to cart
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_to_cart'])) {
    $book_id = intval($_POST['book_id']);

    $check_query = "SELECT * FROM cart WHERE user_id = '$user_id' AND book_id = '$book_id'";
    $check_result = mysqli_query($dbconn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        $update_query = "UPDATE cart SET quantity = quantity + 1 WHERE user_id = '$user_id' AND book_id = '$book_id'";
        mysqli_query($dbconn, $update_query);
    } else {
        $insert_query = "INSERT INTO cart (user_id, book_id, quantity) VALUES ('$user_id', '$book_id', 1)";
        mysqli_query($dbconn, $insert_query);
    }
    header("Location: dashboard.php");
    exit;
}

// remove single item from cart
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['remove_item'])) {
    $book_id = intval($_POST['book_id']);

    $remove_query = "DELETE FROM cart WHERE user_id = '$user_id' AND book_id = '$book_id'";
    mysqli_query($dbconn, $remove_query);

    header("Location: dashboard.php");
    exit;
}

// clear entire cart
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['clear_cart'])) {
    $clear_query = "DELETE FROM cart WHERE user_id = '$user_id'";
    mysqli_query($dbconn, $clear_query);

    header("Location: dashboard.php");
    exit;
}

// handle book review submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_review'])) {
    $book_id = intval($_POST['book_id']);
    $rating = intval($_POST['rating']);
    $comment = mysqli_real_escape_string($dbconn, $_POST['comment']);

    // Simple constraint validation matching database CHECK layout
    if ($rating >= 1 && $rating <= 5) {
        $review_query = "INSERT INTO review (rating, comment, user_id, book_id) VALUES ('$rating', '$comment', '$user_id', '$book_id')";
        mysqli_query($dbconn, $review_query);
    }
    header("Location: dashboard.php#purchased-section");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard - The E-Book System</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-sections {
            display: flex;
            flex-direction: column;
            gap: 3rem;
            margin-top: 1.5rem;
        }

        .section-header {
            font-size: 1.5rem;
            color: #0f172a;
            margin-bottom: 1.25rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 1.5rem;
        }

        .book-card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border: 1px solid #e2e8f0;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .book-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .book-info h3 {
            font-size: 1.15rem;
            color: #0f172a;
            margin-bottom: 0.25rem;
            line-height: 1.4;
        }

        .book-info .author {
            font-size: 0.9rem;
            color: #64748b;
            margin-bottom: 0.75rem;
        }

        .book-info .genre-tag {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 600;
            background-color: #f1f5f9;
            color: #475569;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            margin-bottom: 1.25rem;
        }

        .book-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
        }

        .book-meta .price {
            font-size: 1.15rem;
            font-weight: 700;
            color: #0f172a;
        }

        .cart-wrapper {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
            padding: 2rem;
        }

        .cart-table-header {
            display: grid;
            grid-template-columns: 3fr 1fr 1fr;
            padding: 0.75rem 1rem;
            background-color: #f8fafc;
            border-radius: 6px;
            font-weight: 600;
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .cart-items-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .cart-item {
            display: grid;
            grid-template-columns: 3fr 1fr 1fr;
            align-items: center;
            padding: 1.25rem 1rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .cart-item-title h4 {
            font-size: 1.05rem;
            color: #1e293b;
            margin-bottom: 0.25rem;
        }

        .cart-item-title p {
            font-size: 0.85rem;
            color: #64748b;
            margin: 0;
        }

        .cart-item-price {
            font-size: 1rem;
            font-weight: 600;
            color: #0f172a;
        }

        .btn-remove {
            background: none;
            border: none;
            color: #ef4444;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            text-align: left;
            width: max-content;
        }

        .btn-remove:hover {
            text-decoration: underline;
        }

        .cart-footer-summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 2px dashed #e2e8f0;
        }

        .cart-total {
            font-size: 1.25rem;
            color: #1e293b;
        }

        .cart-total strong {
            font-size: 1.5rem;
            color: #0f172a;
            margin-left: 0.5rem;
        }

        .cart-actions {
            display: flex;
            gap: 1rem;
        }

        .btn-secondary {
            background-color: #f1f5f9;
            color: #475569;
        }

        .btn-secondary:hover {
            background-color: #e2e8f0;
        }

        .sidebar {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100vh;
            position: fixed;
        }

        .nav-links {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            flex-grow: 1;
            margin-top: 2rem;
        }

        .logout-link {
            color: #f87171 !important;
            border-top: 1px solid #334155;
            padding-top: 1.5rem !important;
            margin-top: auto;
        }

        .logout-link:hover {
            background-color: rgba(239, 68, 68, 0.1) !important;
            color: #f87171 !important;
        }

        .btn-header-logout {
            background-color: #fee2e2;
            color: #991b1b;
            border: none;
            padding: 0.4rem 0.8rem;
            border-radius: 4px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
            text-decoration: none;
        }

        .btn-header-logout:hover {
            background-color: #fca5a5;
        }

        .filter-select {
            padding: 0.4rem 0.8rem;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 0.9rem;
            color: #334155;
            outline: none;
            background-color: #fff;
            cursor: pointer;
        }

        .filter-select:focus {
            border-color: #38bdf8;
        }
    </style>
</head>

<body>
    <div class="admin-container">
        <aside class="sidebar">
            <div>
                <div class="logo">
                    <h2>The E-Book System</h2>
                </div>
                <nav class="nav-links">
                    <a href="#book-list" class="active">Available Books</a>
                    <a href="#purchased-section">Purchased E-Books</a>
                    <a href="#shopping-cart">My Cart</a>
                </nav>
            </div>
            <nav style="width: 100%; margin-bottom: 2rem;">
                <a href="logout.php" class="logout-link">Exit / Logout</a>
            </nav>
        </aside>

        <main class="main-content" style="margin-left: 260px;">
            <header class="top-header">
                <h1>Welcome to Your Library</h1>
                <div class="user-profile" style="display: flex; align-items: center; gap: 1rem;">
                    <span>Logged in as: <strong><?php echo htmlspecialchars($_SESSION["fullname"]); ?></strong></span>
                    <a href="logout.php" class="btn-header-logout">Logout</a>
                </div>
            </header>

            <div class="dashboard-sections">

                <section id="book-list">
                    <div class="section-header">
                        <h2>Available E-Books</h2>
                        <form method="GET" action="dashboard.php#book-list" style="margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                            <label for="category_filter" style="font-size: 0.85rem; font-weight: 600; color: #64748b;">Filter:</label>
                            <select name="category_id" id="category_filter" class="filter-select" onchange="this.form.submit()">
                                <option value="">All Categories</option>
                                <?php
                                $cat_query = "SELECT * FROM category ORDER BY category_name ASC";
                                $cat_result = mysqli_query($dbconn, $cat_query);
                                $selected_cat = isset($_GET['category_id']) ? $_GET['category_id'] : '';
                                while ($cat_row = mysqli_fetch_assoc($cat_result)) {
                                    $selected = ($selected_cat == $cat_row['category_id']) ? 'selected' : '';
                                    echo "<option value='" . $cat_row['category_id'] . "' $selected>" . htmlspecialchars($cat_row['category_name']) . "</option>";
                                }
                                ?>
                            </select>
                        </form>
                    </div>
                    <div class="book-grid">
                        <?php
                        // Check if a category filter has been selected safely
                        $filter_clause = "";
                        if (!empty($selected_cat)) {
                            $target_cat = intval($selected_cat);
                            $filter_clause = "WHERE b.category_id = '$target_cat' ";
                        }

                        // Updated SQL string to perform an INNER JOIN with the category table 
                        // so that we pull the descriptive category name instead of a blank property or raw number ID
                        $query = "SELECT b.*, c.category_name FROM book b 
                                  LEFT JOIN category c ON b.category_id = c.category_id 
                                  $filter_clause
                                  ORDER BY b.book_id DESC";

                        $result = mysqli_query($dbconn, $query);
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $genre = !empty($row['category_name']) ? $row['category_name'] : 'General';
                        ?>
                                <div class="book-card">
                                    <div class="book-info">
                                        <h3><?php echo htmlspecialchars($row['book_title']); ?></h3>
                                        <p class="author"><?php echo htmlspecialchars($row['book_author']); ?></p>
                                        <span class="genre-tag"><?php echo htmlspecialchars($genre); ?></span>
                                    </div>
                                    <div class="book-meta">
                                        <span class="price">RM <?php echo number_format($row['book_price'], 2); ?></span>
                                        <form method="POST" action="dashboard.php" style="margin: 0;">
                                            <input type="hidden" name="book_id" value="<?php echo $row['book_id']; ?>">
                                            <button type="submit" name="add_to_cart" class="btn-submit">Add to Cart</button>
                                        </form>
                                    </div>
                                </div>
                        <?php
                            }
                        } else {
                            echo "<p style='color: #64748b; grid-column: 1/-1; text-align: center; padding: 2rem;'>No books are currently listed in this category.</p>";
                        }
                        ?>
                    </div>
                </section>

                <section id="purchased-section">
                    <div class="section-header">
                        <h3>My Purchased E-Books</h3>
                    </div>
                    <div class="book-grid">
                        <?php
                        $purchased_query = "SELECT b.* FROM book_order bo 
            JOIN orders o ON bo.order_id = o.order_id
            JOIN book b ON bo.book_id = b.book_id 
            WHERE o.user_id = '$user_id'";
                        $purchased_result = mysqli_query($dbconn, $purchased_query);

                        if (mysqli_num_rows($purchased_result) > 0) {
                            while ($p_row = mysqli_fetch_assoc($purchased_result)) {
                                $current_book_id = $p_row['book_id'];
                        ?>
                                <div class="book-card" style="border-top: 4px solid #10b981;">
                                    <h4><?php echo htmlspecialchars($p_row['book_title']); ?></h4>
                                    <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 0.5rem;">By <?php echo htmlspecialchars($p_row['book_author']); ?></p>

                                    <button class="btn-submit" style="width: 100%; margin-bottom: 1rem; background-color: #10b981;">
                                        Read / Download
                                    </button>

                                    <!-- Review Submission Section -->
                                    <div style="border-top: 1px solid #e2e8f0; padding-top: 0.75rem; margin-top: 0.5rem;">
                                        <h5 style="margin-bottom: 0.5rem; font-size: 0.9rem; color: #334155;">Submit a Review</h5>
                                        <form method="POST" action="dashboard.php" style="display: flex; flex-direction: column; gap: 0.5rem; margin: 0;">
                                            <input type="hidden" name="book_id" value="<?php echo $current_book_id; ?>">

                                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                                <label style="font-size: 0.8rem; font-weight: 600; color: #64748b;">Rating:</label>
                                                <select name="rating" required style="padding: 0.2rem 0.5rem; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 0.85rem;">
                                                    <option value="5">5 Stars</option>
                                                    <option value="4">4 Stars</option>
                                                    <option value="3">3 Stars</option>
                                                    <option value="2">2 Stars</option>
                                                    <option value="1">1 Star</option>
                                                </select>
                                            </div>

                                            <textarea name="comment" placeholder="Write your thoughts about this book..." required rows="2" style="width: 100%; padding: 0.4rem; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 0.85rem; resize: none; font-family: inherit;"></textarea>

                                            <button type="submit" name="submit_review" class="btn-submit" style="font-size: 0.8rem; padding: 0.4rem; background-color: #0284c7;">
                                                Submit Review
                                            </button>
                                        </form>
                                    </div>
                                </div>
                        <?php
                            }
                        } else {
                            echo "<p style='color: #64748b;'>You haven't purchased any e-books yet.</p>";
                        }
                        ?>
                    </div>
                </section>

                <section id="shopping-cart" class="shopping-cart">
                    <div class="section-header">
                        <h3>My Shopping Cart</h3>
                    </div>
                    <div class="cart-card" style="background: #fff; padding: 1.5rem; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">

                        <?php
                        $cart_query = "SELECT c.*, b.book_title, b.book_price FROM cart c 
                       JOIN book b ON c.book_id = b.book_id 
                       WHERE c.user_id = '$user_id'";
                        $cart_result = mysqli_query($dbconn, $cart_query);
                        $total_amount = 0;
                        $cart_items_count = mysqli_num_rows($cart_result);

                        if ($cart_items_count > 0) {
                            while ($cart_row = mysqli_fetch_assoc($cart_result)) {
                                $total_amount += ($cart_row['book_price'] * $cart_row['quantity']);
                        ?>
                                <div class="cart-item" style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0;">
                                    <div>
                                        <span style="font-weight: 600;"><?php echo htmlspecialchars($cart_row['book_title']); ?></span>
                                        <span style="color: #64748b; font-size: 0.85rem;">(x<?php echo $cart_row['quantity']; ?>)</span>
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 1rem;">
                                        <span>RM <?php echo number_format($cart_row['book_price'] * $cart_row['quantity'], 2); ?></span>

                                        <form method="POST" action="dashboard.php" style="margin: 0;">
                                            <input type="hidden" name="book_id" value="<?php echo $cart_row['book_id']; ?>">
                                            <button type="submit" name="remove_item" class="btn-remove" style="background-color: #ef4444; color: white; border: none; padding: 0.3rem 0.6rem; border-radius: 4px; font-size: 0.85rem; cursor: pointer;">
                                                Remove
                                            </button>
                                        </form>
                                    </div>
                                </div>
                        <?php
                            }
                        } else {
                            echo "<p style='color: #64748b; padding: 1rem 0;'>Your shopping cart is currently empty.</p>";
                        }
                        ?>

                        <div class="cart-summary" style="margin-top: 1.5rem; display: flex; flex-direction: column; gap: 1rem;">
                            <div style="font-size: 1.1rem; text-align: right;">Total Amount: <strong>RM <?php echo number_format($total_amount, 2); ?></strong></div>
                            <div class="cart-actions" style="display: flex; justify-content: flex-end; gap: 1rem;">

                                <form method="POST" action="dashboard.php" style="margin: 0;">
                                    <button type="submit" name="clear_cart" class="btn-submit btn-secondary" <?php echo ($cart_items_count == 0) ? 'disabled style=\"opacity: 0.5; cursor: not-allowed;\"' : ''; ?>>Clear Cart</button>
                                </form>

                                <a href="checkout.php" class="btn-submit" style="text-decoration: none; text-align: center; display: inline-block; <?php echo ($cart_items_count == 0) ? 'pointer-events: none; opacity: 0.5; background: #cbd5e1;' : ''; ?>">Proceed to Checkout</a>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>
</body>

</html>