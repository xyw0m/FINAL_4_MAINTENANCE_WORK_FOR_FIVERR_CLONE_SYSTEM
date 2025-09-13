<?php
// File: classes/User.php
// This class handles all user-related functionality.

class User {
    private $conn;
    private $table_name = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    // New method to retrieve a user by their ID
    public function getUserById($id) {
        if ($this->conn === null) {
            error_log("Database connection is null in getUserById().");
            return false;
        }
        $query = "SELECT id, username, email, user_type FROM " . $this->table_name . " WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // New method to retrieve all freelancers
    public function getAllFreelancers() {
        if ($this->conn === null) {
            error_log("Database connection is null in getAllFreelancers().");
            return [];
        }
        $query = "SELECT id, username, email FROM " . $this->table_name . " WHERE user_type = 'freelancer' ORDER BY username ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function register($username, $email, $password, $user_type) {
        if ($this->conn === null) {
            error_log("Database connection is null in register().");
            return false;
        }
        $query = "INSERT INTO " . $this->table_name . " (username, email, password, user_type) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);

        // Hash the password for security
        $password_hash = password_hash($password, PASSWORD_BCRYPT);

        $stmt->bindParam(1, $username);
        $stmt->bindParam(2, $email);
        $stmt->bindParam(3, $password_hash);
        $stmt->bindParam(4, $user_type);

        try {
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            // Check for duplicate entry error (SQLSTATE 23000)
            if ($e->getCode() == 23000) {
                // Duplicate username or email
                return false;
            } else {
                // Other errors
                error_log("Error in register(): " . $e->getMessage());
                return false;
            }
        }
    }

    public function login($email, $password) {
        if ($this->conn === null) {
            error_log("Database connection is null in login().");
            return false;
        }
        $query = "SELECT id, username, password, user_type FROM " . $this->table_name . " WHERE email = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $email);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            return $user; // Return user data
        }
        return false;
    }
}
