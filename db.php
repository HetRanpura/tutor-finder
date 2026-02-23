<?php
require_once 'config.php';

class Database {
    private $conn;
    
    public function __construct() {
        $this->connect();
    }
    
    public function connect() {
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($this->conn->connect_error) {
            die("Connection Failed: " . $this->conn->connect_error);
        }
        
        $this->conn->set_charset("utf8");
        return $this->conn;
    }
    
    public function getConnection() {
        return $this->conn;
    }
    
    public function query($sql) {
        return $this->conn->query($sql);
    }
    
    public function prepare($sql) {
        return $this->conn->prepare($sql);
    }
    
    public function escape($data) {
        return $this->conn->real_escape_string($data);
    }
    
    public function close() {
        $this->conn->close();
    }
}

// Create database instance
$db = new Database();
$conn = $db->getConnection();