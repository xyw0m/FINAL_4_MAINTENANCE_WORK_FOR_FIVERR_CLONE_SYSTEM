<?php
// File: public/freelancer_dashboard.php
// The dashboard for freelancers.

session_start();
require_once('../config/db.php');
require_once('../classes/User.php');

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

if (!$user->isUserType('freelancer')) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Freelancer Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <h1>Freelancer Dashboard</h1>
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        <p>As a freelancer, you can view your gigs, manage orders, and check your earnings.</p>
        <div class="link-text">
            <a href="logout.php">Logout</a>
        </div>
    </div>
</body>
</html>
