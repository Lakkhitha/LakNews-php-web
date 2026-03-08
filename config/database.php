<?php

/**
 * Database Configuration and Connection Class
 * 
 * Handles all database connections and provides utility methods
 * for safe database operations.
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'laknews');

class Database {
    private $conn;

    public function __construct() {
        $this->connect();
    }

    private function connect() {
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
        
        $this->conn->set_charset("utf8mb4");
    }

    public function getConnection() {
        return $this->conn;
    }

    public function prepare($query) {
        return $this->conn->prepare($query);
    }

    public function query($query) {
        return $this->conn->query($query);
    }

    public function close() {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    public function escapeString($string) {
        return $this->conn->real_escape_string($string);
    }

    public function getLastError() {
        return $this->conn->error;
    }

    public function getLastInsertId() {
        return $this->conn->insert_id;
    }

    public function getAffectedRows() {
        return $this->conn->affected_rows;
    }
}

$db = new Database();
$conn = $db->getConnection();

?>
