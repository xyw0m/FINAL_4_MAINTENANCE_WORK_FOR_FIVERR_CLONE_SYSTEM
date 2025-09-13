<?php
// File: public/client_dashboard.php
// Client's dashboard page.

session_start();

// Redirect to login if not a client
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'client') {
    header('Location: index.php');
    exit;
}

$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Welcome, Client <?php echo htmlspecialchars($username); ?>!</h1>
        <p>This is your personalized dashboard. Here you can find freelancers for your projects.</p>
        <div class="dashboard-actions">
            <a href="browse_freelancers.php" class="btn">View Freelancers</a>
        </div>
        <div class="link-text">
            <a href="logout.php">Logout</a>
        </div>
    </div>
</body>
</html>
