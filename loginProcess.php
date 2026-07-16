<?php
session_start();
require_once "dbconn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Capture and clean the incoming parameters
    $role     = mysqli_real_escape_string($dbconn, $_POST['role']);
    $email    = mysqli_real_escape_string($dbconn, $_POST['email']);
    $password = $_POST['password'];

    // Updated SQL matching your exact database columns
    $sql = "SELECT * FROM users WHERE user_email = '$email' AND user_role = '$role'";
    $result = mysqli_query($dbconn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        // Plain text evaluation as requested for university debugging convenience
        if ($password === $user['password']) {
            
            $_SESSION["loggedin"]   = true;
            $_SESSION["user_id"]    = $user['user_id'];
            $_SESSION["user_email"] = $user['user_email'];
            $_SESSION["role"]       = $user['user_role'];
            $_SESSION["fullname"]   = $user['user_name'];

            if ($user['user_role'] === 'admin') {
                header("location: admin.php"); // Redirect to admin panel
            } else {
                header("location: dashboard.php"); // Redirect to customer dashboard
            }
            exit;
            
        } else {
            echo "<script>
                    alert('Invalid password. Please try again.');
                    window.location.href = 'login.php';
                  </script>";
            exit;
        }
    } else {
        echo "<script>
                alert('No account found with those credentials/role.');
                window.location.href = 'login.php';
              </script>";
        exit;
    }
} else {
    header("location: login.php");
    exit;
}
?>