<?php
session_start();

// Check absolute security alignment
if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "admin") {
    header("location: login.php");
    exit;
}

require_once "dbconn.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - The E-Book System</title>
    <link rel="stylesheet" href="style.css">
    <style>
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
        }

        .logout-link {
            color: #f87171 !important;
            border-top: 1px solid #334155;
            padding: 1.5rem 1rem 0 1rem !important;
            margin-top: auto;
            text-decoration: none;
            font-weight: 600;
            display: block;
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

        .badge {
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .badge-success {
            background-color: #dcfce7;
            color: #15803d;
        }

        .badge-pending {
            background-color: #fef9c3;
            color: #a16207;
        }

        .reader-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(15, 23, 42, 0.6);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .reader-content {
            background-color: #ffffff;
            width: 80%;
            max-width: 900px;
            height: 80vh;
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .reader-header {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .reader-body {
            flex-grow: 1;
            padding: 2rem;
            overflow-y: auto;
            background-color: #f8fafc;
            color: #334155;
            line-height: 1.7;
            white-space: pre-wrap; /* Keeps paragraphs and spaces format intact */
        }
    </style>
</head>

<body>
    <div class="admin-container">
        <aside class="sidebar">
            <div style="width: 100%;">
                <div class="logo">
                    <h2>The E-Book System</h2>
                </div>
                <nav class="nav-links">
                    <a href="#" class="nav-btn active" data-target="books-section">Book Inventory</a>
                    <a href="#" class="nav-btn" data-target="orders-section">User Orders</a>
                    <a href="#" class="nav-btn" data-target="customers-section">Customer Data</a>
                    <a href="#" class="nav-btn" data-target="reviews-section">Book Reviews</a>
                </nav>
            </div>
            <nav style="width: 100%; margin-bottom: 2rem;">
                <a href="logout.php" class="logout-link">Exit / Logout</a>
            </nav>
        </aside>

        <main class="main-content" style="margin-left: 260px;">
            <header class="top-header">
                <h1 id="page-title">Book Inventory</h1>
                <div class="user-profile" style="display: flex; align-items: center; gap: 1rem;">
                    <span>Welcome, <strong><?php echo htmlspecialchars($_SESSION["fullname"] ?? 'Admin'); ?></strong></span>
                    <a href="logout.php" class="btn-header-logout">Logout</a>
                </div>
            </header>

            <section id="books-section" class="dashboard-section active-section">
                <div class="card form-card">
                    <h3>Add New Book</h3>
                    <form class="book-form" action="addBook.php" method="POST">
                        <div class="form-group">
                            <label for="book_title">Book Title</label>
                            <input type="text" id="book_title" name="book_title" placeholder="e.g., Introduction to Java Programming" required>
                        </div>
                        <div class="form-group">
                            <label for="book_author">Author</label>
                            <input type="text" id="book_author" name="book_author" placeholder="e.g., Y. Daniel Liang" required>
                        </div>
                        <div class="form-group">
                            <label for="category_id">Category ID</label>
                            <input type="number" id="category_id" name="category_id" placeholder="e.g., 1" required>
                        </div>
                        <div class="form-group">
                            <label for="book_price">Price (RM)</label>
                            <input type="number" id="book_price" name="book_price" step="0.01" placeholder="e.g., 85.00" required>
                        </div>
                        <button type="submit" class="btn-submit">Add Book</button>
                    </form>
                </div>

                <div class="card table-card">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $bookSql = "SELECT b.*, c.category_name FROM book b 
                                        LEFT JOIN category c ON b.category_id = c.category_id 
                                        ORDER BY b.book_id DESC";
                            $result = mysqli_query($dbconn, $bookSql);
                            while ($row = mysqli_fetch_assoc($result)) {
                                $category_text = !empty($row['category_name']) ? $row['category_name'] : 'Unassigned';
                                $bookContent = !empty($row['book_description']) ? $row['book_description'] : 'No preview content available for this book.';
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['book_title']); ?></td>
                                    <td><?php echo htmlspecialchars($row['book_author']); ?></td>
                                    <td><?php echo htmlspecialchars($category_text); ?></td>
                                    <td>RM <?php echo number_format($row['book_price'], 2); ?></td>
                                    <td>
                                        <!-- Using json_encode here securely safely passes complex text containing single/double quotes and newlines directly to JavaScript -->
                                        <button class="btn-action edit style-read"
                                            onclick='openReader(<?php echo json_encode($row["book_title"]); ?>, <?php echo json_encode($bookContent); ?>)'>
                                            Read
                                        </button>
                                        <button class="btn-action edit" onclick="window.location.href='editBook.php?id=<?php echo $row['book_id']; ?>'">Edit</button>
                                        <button class="btn-action delete" onclick="if(confirm('Are you sure you want to delete \'<?php echo addslashes($row['book_title']); ?>\'?')) { window.location.href='deleteBook.php?id=<?php echo $row['book_id']; ?>'; }">Delete</button>
                                    </td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Remaining Sections (orders, customers, reviews) stay exactly as you wrote them -->
            <section id="orders-section" class="dashboard-section">
                <!-- ... unchanged user orders logic ... -->
                <div class="card table-card">
                    <h3 style="margin-bottom: 1rem;">Customer Orders History</h3>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer Name</th>
                                <th>Items Ordered</th>
                                <th>Total Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $orderQuery = "SELECT 
                                               o.order_id, 
                                               u.user_name AS fullname, 
                                               GROUP_CONCAT(b.book_title SEPARATOR ', ') AS items_ordered, 
                                               o.order_amount AS total_amount
                                           FROM orders o
                                           JOIN users u ON o.user_id = u.user_id
                                           JOIN book_order bo ON o.order_id = bo.order_id
                                           JOIN book b ON bo.book_id = b.book_id
                                           GROUP BY o.order_id
                                           ORDER BY o.order_id DESC";

                            $orderResult = mysqli_query($dbconn, $orderQuery);

                            if ($orderResult && mysqli_num_rows($orderResult) > 0) {
                                while ($orderRow = mysqli_fetch_assoc($orderResult)) {
                            ?>
                                    <tr>
                                        <td>#ORD-<?php echo $orderRow['order_id']; ?></td>
                                        <td><?php echo htmlspecialchars($orderRow['fullname']); ?></td>
                                        <td><?php echo htmlspecialchars($orderRow['items_ordered']); ?></td>
                                        <td>RM <?php echo number_format($orderRow['total_amount'], 2); ?></td>
                                        <td><span class="badge badge-success">Completed</span></td>
                                    </tr>
                            <?php
                                }
                            } else {
                                echo "<tr><td colspan='5' style='text-align: center; color: #64748b; padding: 2rem;'>No order records found in system database.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section id="customers-section" class="dashboard-section">
                <!-- ... unchanged customer records logic ... -->
                <div class="card table-card">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Customer Name</th>
                                <th>Email Address</th>
                                <th>Phone Number</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $userResult = mysqli_query($dbconn, "SELECT user_name, user_email, user_phonenum FROM users WHERE user_role = 'customer'");
                            if ($userResult && mysqli_num_rows($userResult) > 0) {
                                while ($userRow = mysqli_fetch_assoc($userResult)) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($userRow['user_name']) . "</td>";
                                    echo "<td>" . htmlspecialchars($userRow['user_email']) . "</td>";
                                    echo "<td>" . htmlspecialchars($userRow['user_phonenum']) . "</td>";
                                    echo "</tr>";
                                }
                            } else {
                            ?>
                                <tr>
                                    <td colspan="3" style="text-align: center; color: #64748b; padding: 2rem;">No registered customers found.</td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section id="reviews-section" class="dashboard-section">
                <!-- ... unchanged book reviews logic ... -->
                <div class="card table-card">
                    <h3 style="margin: 1.5rem 1.5rem 1rem 1.5rem; color: #334155;">Customer Book Reviews</h3>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Book Title</th>
                                <th>Customer Name</th>
                                <th>Rating</th>
                                <th>Comment</th>
                                <th>Date Provided</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $reviewQuery = "SELECT 
                                    r.rating, 
                                    r.comment, 
                                    r.review_date, 
                                    u.user_name AS customer_name, 
                                    b.book_title 
                                FROM review r
                                JOIN users u ON r.user_id = u.user_id
                                JOIN book b ON r.book_id = b.book_id
                                ORDER BY r.review_id DESC";

                            $reviewResult = mysqli_query($dbconn, $reviewQuery);

                            if ($reviewResult && mysqli_num_rows($reviewResult) > 0) {
                                while ($revRow = mysqli_fetch_assoc($reviewResult)) {
                            ?>
                                    <tr>
                                        <td style="font-weight: 600;"><?php echo htmlspecialchars($revRow['book_title']); ?></td>
                                        <td><?php echo htmlspecialchars($revRow['customer_name']); ?></td>
                                        <td>
                                            <span style="background-color: #fef9c3; color: #a16207; padding: 0.2rem 0.5rem; border-radius: 4px; font-weight: bold; font-size: 0.85rem;">
                                                ★ <?php echo $revRow['rating']; ?> / 5
                                            </span>
                                        </td>
                                        <td style="max-width: 350px; white-space: normal; word-break: break-word;">
                                            <?php echo htmlspecialchars($revRow['comment']); ?>
                                        </td>
                                        <td style="color: #64748b; font-size: 0.85rem;">
                                            <?php echo date("Y-m-d H:i", strtotime($revRow['review_date'])); ?>
                                        </td>
                                    </tr>
                            <?php
                                }
                            } else {
                                echo "<tr><td colspan='5' style='text-align: center; color: #64748b; padding: 2rem;'>No book reviews have been submitted yet.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <!-- Reader Modal Viewport -->
    <div id="document-reader-viewport" class="reader-modal">
        <div class="reader-content">
            <div class="reader-header">
                <h3 id="modal-book-title">E-Book Viewer</h3>
                <button class="btn-action delete" style="padding: 0.4rem 0.8rem;" onclick="closeReader()">Close Viewer</button>
            </div>
            <div class="reader-body">
                <p id="modal-book-content">Document contents loading...</p>
            </div>
        </div>
    </div>

    <script>
        // Navigation Logic
        const navButtons = document.querySelectorAll('.nav-btn');
        const sections = document.querySelectorAll('.dashboard-section');
        const pageTitle = document.getElementById('page-title');

        navButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                navButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');

                sections.forEach(section => {
                    section.classList.remove('active-section');
                });

                const targetId = button.getAttribute('data-target');
                const targetSection = document.getElementById(targetId);
                if(targetSection) {
                    targetSection.classList.add('active-section');
                }
                pageTitle.textContent = button.textContent;
            });
        });

        // Reader Modal Controls
        function openReader(title, textContent) {
            document.getElementById('modal-book-title').textContent = title + " - Secure Administrative View";
            document.getElementById('modal-book-content').textContent = textContent;
            document.getElementById('document-reader-viewport').style.display = 'flex';
        }

        function closeReader() {
            document.getElementById('document-reader-viewport').style.display = 'none';
        }
    </script>
</body>
</html>