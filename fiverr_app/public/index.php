<?php
// File: public/index.php
// Main landing page with login and register links.

session_start();

// Check if the user is already logged in, redirect to the correct dashboard
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_type'] === 'client') {
        header('Location: client_dashboard.php');
    } else {
        header('Location: freelancer_dashboard.php');
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiverr Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Welcome to Fiverr</h1>
        <p>Log in to your account or register a new one.</p>

        <form action="login.php" method="POST">
            <h2>Login</h2>
            <?php if (isset($_GET['login_error'])): ?>
                <div class="alert error">Invalid email or password.</div>
            <?php endif; ?>
            <label for="login_email">Email:</label>
            <input type="email" id="login_email" name="email" required>
            <label for="login_password">Password:</label>
            <input type="password" id="login_password" name="password" required>
            <button type="submit" class="btn">Login</button>
        </form>

        <div class="link-text">
            Don't have an account? <a href="register.php">Register here</a>
        </div>
    </div>
</body>
</html>
