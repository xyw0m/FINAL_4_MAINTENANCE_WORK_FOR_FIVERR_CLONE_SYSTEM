<?php
// File: public/register.php
// Handles user registration.

session_start();
require_once('../config/db.php');
require_once('../classes/User.php');

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $user_type = $_POST['user_type'];

    if ($user->register($username, $email, $password, $user_type)) {
        $message = '<div class="alert success">Registration successful! You can now log in.</div>';
    } else {
        $message = '<div class="alert error">Registration failed. This email or username might already be in use.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiverr Register</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Fiverr Registration</h1>
        <?php echo $message; ?>
        <form action="register.php" method="POST">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <label for="user_type">I am a:</label>
            <select id="user_type" name="user_type" required>
                <option value="client">Client</option>
                <option value="freelancer">Freelancer</option>
            </select>
            <button type="submit" class="btn">Register</button>
        </form>

        <div class="link-text">
            Already have an account? <a href="index.php">Log in here</a>
        </div>
    </div>
</body>
</html>
