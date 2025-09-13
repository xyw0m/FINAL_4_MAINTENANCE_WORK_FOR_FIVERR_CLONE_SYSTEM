<?php
// File: classes/Proposal.php
// This class handles all proposal-related functionality.

class Proposal {
    private $conn;
    private $table_name = "proposals";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function proposalExists($clientId, $freelancerId) {
        $query = "SELECT id FROM " . $this->table_name . " WHERE client_id = ? AND freelancer_id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $clientId);
        $stmt->bindParam(2, $freelancerId);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    public function createProposal($clientId, $freelancerId, $offerDetails) {
        $query = "INSERT INTO " . $this->table_name . " (client_id, freelancer_id, offer_details) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $clientId);
        $stmt->bindParam(2, $freelancerId);
        $stmt->bindParam(3, $offerDetails);
        return $stmt->execute();
    }
}
?>
