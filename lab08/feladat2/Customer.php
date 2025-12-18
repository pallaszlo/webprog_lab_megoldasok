<?php
class Customer {
    private $conn;

    public function __construct() {
        $this->conn = new mysqli('localhost', 'root', '', 'banking_app');
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
        $this->conn->set_charset('utf8mb4');
    }

    // Adatbázis kapcsolat bezárása
    public function close(): void {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    // Destruktor - automatikus bezárás az objektum megsemmisülésekor
    public function __destruct() {
        $this->close();
    }

    // Bejelentkezéshez: felhasználó lekérdezése username alapján
    public function getByUsername(string $username): ?array {
        $stmt = $this->conn->prepare("SELECT id, username, password, balance FROM customers WHERE username = ?");
        if (!$stmt) {
            die("Prepare failed: " . $this->conn->error);
        }
        $stmt->bind_param('s', $username);
        if (!$stmt->execute()) {
            die("Execute failed: " . $stmt->error);
        }
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $stmt->close();
            return $user;
        }

        $stmt->close();
        return null;
    }

    // Felhasználó lekérdezése ID alapján
    public function getById(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT id, username, password, balance FROM customers WHERE id = ?");
        if (!$stmt) {
            die("Prepare failed: " . $this->conn->error);
        }
        $stmt->bind_param('i', $id);
        if (!$stmt->execute()) {
            die("Execute failed: " . $stmt->error);
        }
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $stmt->close();
            return $user;
        }

        $stmt->close();
        return null;
    }

    // Jelszó ellenőrzés
    public function verifyPassword(string $plainPassword, string $hashedPassword): bool {
        return password_verify($plainPassword, $hashedPassword);
    }

    // Egyenleg frissítése
    public function updateBalance(int $customerId, float $amount): void {
        $stmt = $this->conn->prepare("UPDATE customers SET balance = balance + ? WHERE id = ?");
        if (!$stmt) {
            die("Prepare failed: " . $this->conn->error);
        }
        $stmt->bind_param('di', $amount, $customerId);
        if (!$stmt->execute()) {
            die("Execute failed: " . $stmt->error);
        }
        $stmt->close();
    }
}
?>
