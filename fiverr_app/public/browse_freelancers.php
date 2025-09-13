<?php
// File: public/browse_freelancers.php
// Allows clients to browse a list of freelancers.

session_start();

// Redirect to login if not a client
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'client') {
    header('Location: index.php');
    exit;
}

require_once('../config/db.php');
require_once('../classes/User.php');

$database = new Database();
$db = $database->getConnection();

// CRITICAL: Check if the connection succeeded before creating the User object
if ($db === null) {
    // If the connection failed, we exit to prevent the fatal error.
    exit;
}

$user = new User($db);
$freelancers = $user->getAllFreelancers();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Freelancers</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Available Freelancers</h1>
        <div class="freelancer-list">
            <?php if (!empty($freelancers)): ?>
                <?php foreach ($freelancers as $freelancer): ?>
                    <div class="card freelancer-card">
                        <h3><?php echo htmlspecialchars($freelancer['username']); ?></h3>
                        <p><?php echo htmlspecialchars($freelancer['email']); ?></p>
                        <a href="submit_offer.php?freelancer_id=<?php echo htmlspecialchars($freelancer['id']); ?>" class="btn">Submit Offer</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No freelancers found at the moment.</p>
            <?php endif; ?>
        </div>
        <div class="link-text">
            <a href="client_dashboard.php">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
