<?php
// Database configuration
define('DB_HOST', 'localhost');  // Biasanya localhost
define('DB_USER', 'root');       // Username MySQL (default XAMPP: root)
define('DB_PASS', '');           // Password MySQL (default XAMPP: kosong)
define('DB_NAME', 'barang_hilang_db');  // Nama database yang dibuat

class Database {
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $dbname = DB_NAME;
    public $conn;

    public function __construct() {
        $this->connect();
    }

    private function connect() {
        try {
            $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
            
            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }
            
            $this->conn->set_charset("utf8mb4");
            return $this->conn;
            
        } catch (Exception $e) {
            die("Database connection error: " . $e->getMessage());
        }
    }

    public function getConnection() {
        return $this->conn;
    }

    public function prepare($sql) {
        return $this->conn->prepare($sql);
    }

    public function query($sql) {
        return $this->conn->query($sql);
    }

    public function escape($string) {
        return $this->conn->real_escape_string($string);
    }
}

// Create database instance
$database = new Database();
$db = $database->getConnection();
?>