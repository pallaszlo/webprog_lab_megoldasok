<?php
class DatabaseSingleton {
    // 1. Statikus tulajdonság a példány tárolására
    private static $instance = null;

    private $host = "localhost";
    private $db_name = "university";
    private $username = "root";
    private $password = "";
    private $conn;

    // 2. Privát konstruktor – Megakadályozza a külső példányosítást
    private function __construct() {
        // A kapcsolat létrehozása itt történik
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->db_name);

        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }

        $this->conn->set_charset('utf8mb4');
    }

    // 3. Statikus belépési pont
    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new DatabaseSingleton(); // Csak egyszer hozza létre a példányt
        }
        return self::$instance; // Mindig ugyanazt a példányt adja vissza
    }

    // Metódus a kapcsolat (MySQLi objektum) lekérésére
    public function getConnection() {
        return $this->conn;
    }
}

// Használat:
// $db = DatabaseSingleton::getInstance();
// $conn = $db->getConnection();
?>