<?php
// File: public/login.php
// Handles the login process and redirects to the appropriate dashboard.

session_start();
require_once('../config/db.php');
require_once('../classes/User.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $database = new Database();
    $db = $database->getConnection();
    $user = new User($db);

    $email = $_POST['email'];
    $password = $_POST['password'];

    $loggedInUser = $user->login($email, $password);

    if ($loggedInUser) {
        $_SESSION['user_id'] = $loggedInUser['id'];
        $_SESSION['username'] = $loggedInUser['username'];
        $_SESSION['user_type'] = $loggedInUser['user_type'];

        if ($loggedInUser['user_type'] === 'client') {
            header('Location: client_dashboard.php');
        } else {
            header('Location: freelancer_dashboard.php');
        }
        exit;
    } else {
        header('Location: index.php?login_error=1');
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
?>
