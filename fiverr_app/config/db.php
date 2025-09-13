<?php
// File: config/db.php
// Manages the database connection.

class Database {
    private $host = "localhost";
    private $db_name = "mockdb"; // Ensure this matches your database name
    private $username = "root";
    private $password = ""; // Use the correct password for your MySQL user
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
        } catch (PDOException $exception) {
            // Direct output of the connection error for debugging
            echo "<div style='background-color:#ffe6e6; border:1px solid #ff0000; padding:15px; margin:20px 0;'>";
            echo "<strong>Connection Error:</strong> Could not connect to the database.<br>";
            echo "Please check your credentials and ensure your MySQL server is running.<br>";
            echo "Full error message: " . $exception->getMessage();
            echo "</div>";
        }
        return $this->conn;
    }
}
