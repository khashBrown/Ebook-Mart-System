<?php
session_start();

// Security guard: Ensure only logged-in customers can access
if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "customer") {
    header("location: login.php");
    exit;
}

require_once "dbconn.php";

// Use the correct synchronized session key matching your user layout
$user_id = $_SESSION["user_id"]; 

// Fetch cart items from the database
$cart_query = "SELECT c.*, b.book_title, b.book_price FROM cart c JOIN book b ON c.book_id = b.book_id WHERE c.user_id = '$user_id'";
$cart_result = mysqli_query($dbconn, $cart_query);

// If the cart is empty and they haven't submitted a payment, redirect to dashboard
if (mysqli_num_rows($cart_result) == 0 && !isset($_POST['process_payment'])) {
    echo "<script>alert('Your cart is empty!'); window.location.href='dashboard.php';</script>";
    exit;
}

// Payment form processing
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['process_payment'])) {
    
    // Reset database cursor pointer back to index 0 so we can read the rows cleanly
    mysqli_data_seek($cart_result, 0);
    
    $total_amount = 0;
    $items_to_process = [];
    
    // Compile items and compute the final cart absolute total
    while ($row = mysqli_fetch_assoc($cart_result)) {
        $subtotal = $row['book_price'] * $row['quantity'];
        $total_amount += $subtotal;
        $items_to_process[] = $row;
    }

    if ($total_amount > 0) {
        // FIXED: Column keys changed to match your SQL schema (`order_status`, `order_amount`, `user_id`)
        $insert_order_query = "INSERT INTO orders (user_id, order_amount, order_status) VALUES ('$user_id', '$total_amount', 'Paid')";
        
        if (mysqli_query($dbconn, $insert_order_query)) {
            $order_id = mysqli_insert_id($dbconn); // Dynamic lookup of auto-incremented order ID

            // Map individual book identifiers inside the book_order junction table
            foreach ($items_to_process as $item) {
                $book_id = $item['book_id'];
                $quantity = $item['quantity'];
                // FIXED: Included quantity matching your book_order table columns
                $insert_item_query = "INSERT INTO book_order (book_id, order_id, quantity) VALUES ('$book_id', '$order_id', '$quantity')";
                mysqli_query($dbconn, $insert_item_query);
            }

            // Wipe clean the temporary shopping session records from the cart table
            $clear_cart = "DELETE FROM cart WHERE user_id = '$user_id'";
            mysqli_query($dbconn, $clear_cart);

            echo "<script>
                    alert('Payment Successful! Your e-books have been added to your collection.');
                    window.location.href = 'dashboard.php';
                  </script>";
            exit;
        } else {
            echo "Error processing your order: " . mysqli_error($dbconn);
            exit;
        }
    }
}

// Reset cursor again so that the table markup summary displays properly below
if (mysqli_num_rows($cart_result) > 0) {
    mysqli_data_seek($cart_result, 0);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Checkout - The E-Book System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: sans-serif;
        }
        body {
            background-color: #f8fafc;
            padding: 2rem;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .checkout-card {
            width: 100%;
            max-width: 550px;
            background: white;
            padding: 2.5rem;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        }
        .checkout-header {
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
        }
        .checkout-header h2 {
            color: #0f172a;
            font-size: 1.5rem;
        }
        .item-row {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            font-size: 1.25rem;
            padding-top: 1.25rem;
            margin-top: 1rem;
            color: #0f172a;
            margin-bottom: 2rem;
        }
        .section-title {
            font-size: 0.95rem;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 0.75rem;
            letter-spacing: 0.05em;
        }
        .payment-grid {
            display: flex;
            gap: 0.75rem;
            margin-bottom: 2rem;
            width: 100%;
        }
        .payment-method-card {
            flex: 1;
            position: relative;
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            border-radius: 6px;
            padding: 1.25rem 0.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.25rem;
        }
        .payment-method-card:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }
        .payment-method-card input[type="radio"] {
            position: absolute;
            top: 6px;
            right: 6px;
            accent-color: #10b981;
            cursor: pointer;
        }
        .payment-method-card .icon {
            font-size: 1.5rem;
            display: block;
        }
        .payment-method-card .method-name {
            font-size: 0.85rem;
            font-weight: 600;
            color: #475569;
        }
        .payment-method-card.selected {
            background: #f0fdf4;
            border-color: #10b981;
        }
        .payment-method-card.selected .method-name {
            color: #166534;
        }
        .btn-pay {
            display: block;
            width: 100%;
            background: #10b981;
            color: white;
            border: none;
            padding: 0.85rem;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            font-size: 1rem;
            margin-top: 1rem;
        }
        .btn-pay:hover {
            background: #059669;
        }
        .btn-back {
            display: block;
            width: 100%;
            background: #64748b;
            color: white;
            text-decoration: none;
            padding: 0.85rem;
            border-radius: 4px;
            font-weight: bold;
            text-align: center;
            font-size: 1rem;
            margin-top: 0.5rem;
            box-sizing: border-box;
        }
        .btn-back:hover {
            background: #475569;
        }
    </style>
</head>
<body>
    <div class="checkout-card">
        <div class="checkout-header">
            <h2>Order Review & Payment</h2>
            <p style="color: #64748b; font-size: 0.9rem; margin-top: 0.25rem;">Confirm your books before final submission</p>
        </div>

        <div class="checkout-body">
            <?php
            $total_amount = 0;
            while ($row = mysqli_fetch_assoc($cart_result)) {
                $subtotal = $row['book_price'] * $row['quantity'];
                $total_amount += $subtotal;
            ?>
                <div class="item-row">
                    <span><strong><?php echo htmlspecialchars($row['book_title']); ?></strong> (x<?php echo $row['quantity']; ?>)</span>
                    <span>RM <?php echo number_format($subtotal, 2); ?></span>
                </div>
            <?php
            }
            ?>
            <div class="total-row">
                <span>Total Due:</span>
                <span>RM <?php echo number_format($total_amount, 2); ?></span>
            </div>

            <form method="POST" action="checkout.php">
                <div class="section-title">Select Payment Method</div>

                <div class="payment-grid">
                    <div class="payment-method-card selected" id="card-fpx" onclick="selectMethod('fpx')">
                        <input type="radio" name="payment_method" id="radio-fpx" value="fpx" checked>
                        <span class="icon">
                            <img src="https://www.hsbc.com.my/content/dam/hsbc/my/images/ways-to-bank/fpx-logo.jpg" alt="FPX" style="height: 35px; object-fit: contain;">
                        </span>
                        <span class="method-name">Online Banking</span>
                    </div>

                    <div class="payment-method-card" id="card-card" onclick="selectMethod('card')">
                        <input type="radio" name="payment_method" id="radio-card" value="credit_card">
                        <span class="icon" style="display: flex; gap: 5px; justify-content: center;">
                            <img src="https://logodownload.org/wp-content/uploads/2016/10/visa-logo-3.png" alt="Visa" style="height: 20px; object-fit: contain;">
                            <img src="https://logospng.org/wp-content/uploads/mastercard.jpg" alt="Mastercard" style="height: 20px; object-fit: contain;">
                        </span>
                        <span class="method-name">Credit/Debit Card</span>
                    </div>

                    <div class="payment-method-card" id="card-wallet" onclick="selectMethod('wallet')">
                        <input type="radio" name="payment_method" id="radio-wallet" value="e_wallet">
                        <span class="icon" style="display: flex; gap: 5px; justify-content: center;">
                            <img src="https://is2-ssl.mzstatic.com/image/thumb/Purple123/v4/0c/93/f1/0c93f13d-9239-ec36-5889-e8bf2016e1b0/AppIcon-0-0-1x_U007emarketing-0-0-0-5-0-0-sRGB-0-0-0-GLES2_U002c0-512MB-85-220-0-0.png/1200x630wa.png" alt="TNG" style="height: 35px; object-fit: contain;">
                            <img src="https://philstarlife.s3.ap-east-1.amazonaws.com/photos/Adverts/LOGOS/Grab%20logo.png" alt="GrabPay" style="height: 30px; object-fit: contain;">
                        </span>
                        <span class="method-name">E-Wallet</span>
                    </div>
                </div>

                <div class="action-container">
                    <button type="submit" name="process_payment" class="btn-pay">Confirm & Pay Now</button>
                    <a href="dashboard.php" class="btn-back">Cancel & Go Back</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function selectMethod(methodType) {
            document.querySelectorAll('.payment-method-card').forEach(card => {
                card.classList.remove('selected');
            });

            if (methodType === 'fpx') {
                document.getElementById('card-fpx').classList.add('selected');
                document.getElementById('radio-fpx').checked = true;
            } else if (methodType === 'card') {
                document.getElementById('card-card').classList.add('selected');
                document.getElementById('radio-card').checked = true;
            } else if (methodType === 'wallet') {
                document.getElementById('card-wallet').classList.add('selected');
                document.getElementById('radio-wallet').checked = true;
            }
        }
    </script>
</body>
</html>