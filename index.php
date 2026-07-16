<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The E-Book Mart System</title>
    <style>
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        body {
            background-color: #ffffff;
            color: #1a1a1a;
            -webkit-font-smoothing: antialiased;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        
        .global-header {
            background-color: #ffffff;
            padding: 1.75rem 3rem;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 3rem;
            border-bottom: 1px solid #f8fafc;
        }

        .global-header .brand-title {
            font-size: 1.1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: #131622;
        }

        .global-header .navigation-links {
            display: flex;
            gap: 1.75rem;
            align-items: center;
        }

        .global-header .nav-item {
            color: #666666;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            transition: color 0.2s ease;
        }

        .global-header .nav-item:hover {
            color: #131622;
        }

        
        .panel-dark {
            background-color: #131622;
            color: #ffffff;
            padding: 7rem 5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 5rem;
        }

        .panel-dark .content-block {
            flex: 1.1;
            max-width: 480px;
        }

        .panel-dark .content-block h1 {
            font-size: 2.5rem;
            font-weight: 600;
            letter-spacing: -0.02em;
            margin-bottom: 1.5rem;
            line-height: 1.25;
        }

        .panel-dark .content-block p {
            font-size: 1rem;
            color: #a0aec0;
            line-height: 1.65;
            font-weight: 300;
        }

        .panel-dark .graphic-block {
            flex: 0.9;
            display: flex;
            justify-content: flex-end;
        }

        .abstract-frame-dark {
            width: 100%;
            max-width: 380px;
            height: 240px;
            background-color: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.2);
            font-size: 0.75rem;
            letter-spacing: 0.05em;
        }

        
        .panel-light {
            background-color: #faf9f5;
            color: #131622;
            padding: 7rem 5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 5rem;
        }

        .panel-light .graphic-block {
            flex: 0.9;
            display: flex;
            justify-content: flex-start;
        }

        .abstract-frame-light {
            width: 100%;
            max-width: 380px;
            height: 240px;
            background-color: rgba(19, 22, 34, 0.02);
            border: 1px solid rgba(19, 22, 34, 0.06);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #b5b5b5;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
        }

        .panel-light .content-block {
            flex: 1.1;
            max-width: 480px;
        }

        .panel-light .content-block h2 {
            font-size: 2.5rem;
            font-weight: 600;
            letter-spacing: -0.02em;
            margin-bottom: 1.5rem;
            line-height: 1.25;
        }

        .panel-light .content-block p {
            font-size: 1rem;
            color: #555555;
            margin-bottom: 2.5rem;
            line-height: 1.65;
        }

        .action-pill {
            display: inline-block;
            background-color: #131622;
            color: #ffffff;
            padding: 0.75rem 2.25rem;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: opacity 0.2s ease, transform 0.1s ease;
            border: none;
            cursor: pointer;
        }

        .action-pill:hover {
            opacity: 0.9;
        }

        
        .global-footer {
            background-color: #ffffff;
            color: #aaaaaa;
            text-align: center;
            padding: 4rem 2rem;
            font-size: 0.75rem;
            letter-spacing: 0.02em;
            border-top: 1px solid #f0f0f0;
        }

        @media (max-width: 880px) {
            .panel-dark, .panel-light {
                flex-direction: column;
                text-align: center;
                padding: 5rem 2rem;
                gap: 3rem;
            }
            .panel-dark .graphic-block, .panel-light .graphic-block {
                justify-content: center;
                width: 100%;
            }
            .panel-light .graphic-block {
                order: 2;
            }
        }
    </style>
</head>
<body>

    <header class="global-header">
        <a href="#" class="brand-title">The E-Book Mart</a>
        <nav class="navigation-links">
            <a href="register.php" class="nav-item">Register</a>
            <a href="login.php" class="nav-item">Login</a>
        </nav>
    </header>

    <section class="panel-dark">
        <div class="content-block">
            <h1>Your Academic Digital Library, Redefined</h1>
            <p>Access standard literature, contemporary technical frameworks, and critical course textbooks instantly. Browse your curriculum needs, organize your personal study shelf, and download resources seamlessly.</p>
        </div>
        <div class="graphic-block">
            <div class="abstract-frame-dark">
                <span><img src="https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Fwww.pngmart.com%2Ffiles%2F23%2FLibrary-PNG-Pic.png&f=1&nofb=1&ipt=a85b1c1ecdabb965ee6a5c88c7cbe7d96fd6515fe57b0d1e21f9314c7fa22ce7" alt="Abstract Image"></span>
            </div>
        </div>
    </section>

    <section class="panel-light">
        <div class="graphic-block">
            <div class="abstract-frame-light">
                <span><img src="https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Fcdni.iconscout.com%2Fillustration%2Fpremium%2Fthumb%2Fbook-library-6921043-5662030.png&f=1&nofb=1&ipt=a3999c01715ea5e2e539bb59f2c59a80a4449d5fcab706afc57cc3e99876517a" alt="Abstract Image"></span>
            </div>
        </div>
        <div class="content-block">
            <h2>Manage Your Collection dynamically</h2>
            <p>Easily drop standard textbook editions straight into your personal institutional account, track active orders via local currencies, and verify system tallies effortlessly through a single portal.</p>
            <a href="register.php" class="action-pill">Join Now</a>
        </div>
    </section>

    <footer class="global-footer">
        <p>&copy; 2026 The E-Book Mart System. Performance driven knowledge architectures.</p>
    </footer>

</body>
</html>