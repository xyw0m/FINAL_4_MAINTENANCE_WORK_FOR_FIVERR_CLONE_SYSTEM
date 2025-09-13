<?php
// File: public/submit_offer.php
// Allows a client to submit a proposal to a freelancer.

session_start();

// Redirect if not a client or no freelancer ID is provided
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'client' || !isset($_GET['freelancer_id'])) {
    header('Location: client_dashboard.php');
    exit;
}

require_once('../config/db.php');
require_once('../classes/Proposal.php');
require_once('../classes/User.php');

$database = new Database();
$db = $database->getConnection();

$proposal = new Proposal($db);
$user = new User($db);

$freelancer_id = $_GET['freelancer_id'];
$client_id = $_SESSION['user_id'];
$message = '';

// Check if a proposal already exists
$proposal_exists = $proposal->proposalExists($client_id, $freelancer_id);

// Get freelancer details for display
$freelancer_details = $user->getUserById($freelancer_id);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($proposal_exists) {
        $message = '<div class="alert error">Error: You have already submitted an offer to this freelancer.</div>';
    } else {
        $offer_details = $_POST['offer_details'];
        if ($proposal->createProposal($client_id, $freelancer_id, $offer_details)) {
            $message = '<div class="alert success">Offer submitted successfully!</div>';
        } else {
            $message = '<div class="alert error">Failed to submit offer. Please try again.</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Offer</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Submit an Offer to <?php echo htmlspecialchars($freelancer_details['username']); ?></h1>
        <?php if (!empty($message)) echo $message; ?>
        <?php if ($proposal_exists): ?>
            <div class="alert info">
                You have already submitted an offer to this freelancer.
            </div>
        <?php else: ?>
            <p>Fill out the form below to submit your offer to <?php echo htmlspecialchars($freelancer_details['username']); ?>.</p>
            <form action="submit_offer.php?freelancer_id=<?php echo htmlspecialchars($freelancer_id); ?>" method="POST">
                <label for="offer_details">Offer Details:</label>
                <textarea id="offer_details" name="offer_details" rows="6" required></textarea>
                <button type="submit" class="btn">Submit Offer</button>
            </form>
        <?php endif; ?>
        <div class="link-text">
            <a href="browse_freelancers.php">Back to Freelancers</a>
        </div>
    </div>
</body>
</html>
