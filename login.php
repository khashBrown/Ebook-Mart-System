<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login - The E-Book System</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .auth-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #1e293b; 
            padding: 1.5rem;
        }
        .auth-card {
            width: 100%;
            max-width: 450px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            padding: 2.5rem;
        }
        .auth-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .auth-header .system-name {
            font-size: 1.1rem;
            font-weight: 700;
            color: #0284c7;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.25rem;
        }
        .auth-header h1 {
            font-size: 1.75rem;
            color: #0f172a;
        }
        .auth-form {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }
        .auth-form .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        .auth-form label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #64748b;
        }
        .auth-form input[type="email"],
        .auth-form input[type="password"] {
            padding: 0.75rem;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.2s;
            width: 100%;
        }
        .auth-form input[type="email"]:focus,
        .auth-form input[type="password"]:focus {
            border-color: #38bdf8;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.15);
        }
        .radio-group {
            display: flex;
            gap: 1.5rem;
            margin-top: 0.25rem;
        }
        .radio-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem !important;
            font-weight: 500 !important;
            color: #334155 !important;
            cursor: pointer;
        }
        .radio-label input[type="radio"] {
            accent-color: #0284c7;
            width: 1.1rem;
            height: 1.1rem;
            cursor: pointer;
        }
        .button-group {
            display: flex;
            gap: 1rem;
            margin-top: 0.5rem;
        }
        .flex-btn {
            flex: 1;
            padding: 0.85rem;
            font-size: 0.95rem;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
        }
        .btn-reset {
            background-color: #f1f5f9;
            color: #475569;
        }
        .btn-reset:hover {
            background-color: #e2e8f0;
            color: #1e293b;
        }
        .btn-submit {
            background-color: #0284c7;
            color: #ffffff;
        }
        .btn-submit:hover {
            background-color: #0369a1;
        }
        .auth-footer {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.9rem;
            color: #64748b;
        }
        .auth-footer a {
            color: #0284c7;
            text-decoration: none;
            font-weight: 600;
        }
        .auth-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-header">
                <div class="system-name"><a href="index.php">The E-Book System</a></div>
                <h1>Welcome Back</h1>
            </div>

            <form class="auth-form" action="loginProcess.php" method="POST">
                <div class="form-group">
                    <label>Login Portal As</label>
                    <div class="radio-group">
                        <label class="radio-label">
                            <input type="radio" name="role" value="customer" checked>
                            Customer
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="role" value="admin">
                            Admin
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="login-email">Email Address</label>
                    <input type="email" id="login-email" name="email" placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label for="login-password">Password</label>
                    <input type="password" id="login-password" name="password" placeholder="Enter your password" required>
                </div>

                <div class="button-group">
                    <button type="reset" class="flex-btn btn-reset">Reset</button>
                    <button type="submit" class="flex-btn btn-submit">Sign In</button>
                </div>
            </form>

            <div class="auth-footer">
                Don't have an account yet? <a href="register.php">Register Here</a>
            </div>
        </div>
    </div>
</body>
</html>