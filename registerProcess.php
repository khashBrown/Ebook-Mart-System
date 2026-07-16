<?php
// Start session and include database connection
session_start();
require_once "dbconn.php";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Capture inputs from register.php and sanitize them
    $fullname = mysqli_real_escape_string($dbconn, $_POST['customer-name']);
    $email    = mysqli_real_escape_string($dbconn, $_POST['customer-email']);
    $phone    = mysqli_real_escape_string($dbconn, $_POST['customer-phone']);
    $password = mysqli_real_escape_string($dbconn, $_POST['customer-password']); // Stored in plain text

    // Check if email already exists (using your exact column: user_email)
    $check_user = mysqli_query($dbconn, "SELECT user_id FROM users WHERE user_email = '$email'");
    
    if (mysqli_num_rows($check_user) > 0) {
        echo "<script>
                alert('Email already exists! Please choose another one.');
                window.location.href = 'register.php';
              </script>";
        exit;
    }

    // Insert into users table matching your exact database schema
    // The role defaults to 'customer' as specified in your SQL structure
    $sql = "INSERT INTO users (user_name, user_email, user_phonenum, password, user_role) 
            VALUES ('$fullname', '$email', '$phone', '$password', 'customer')";

    if (mysqli_query($dbconn, $sql)) {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>Success</title>
            <style>
                body {
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    text-align: center;
                    margin-top: 150px;
                    background-color: #1e293b; 
                    color: #ffffff;
                }
                .success-card {
                    background-color: #ffffff;
                    color: #333333;
                    max-width: 450px;
                    margin: 0 auto;
                    padding: 2.5rem;
                    border-radius: 8px;
                    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
                }
                h1 { color: #0284c7; margin-bottom: 10px; }
                p { color: #64748b; }
            </style>
        </head>
        <body>
            <div class="success-card">
                <h1>Registration Successful!</h1>
                <p>You will be automatically redirected to the login page...</p>
            </div>

            <script>
            setTimeout(function() {
                window.location.href = "login.php"; 
            }, 3000);
            </script>
        </body>
        </html>
        <?php
        exit;
        
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($dbconn);
    }
} else {
    header("location: register.php");
    exit;
}
?>