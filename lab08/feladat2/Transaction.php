<?php
class Transaction {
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

    // Tranzakció létrehozása
    public function create(int $senderId, int $receiverId, float $amount): void {
        // Tranzakció indítása
        $this->conn->autocommit(false);

        try {
            $customer = new Customer();

            // 1. Levonás a küldőtől
            $customer->updateBalance($senderId, -$amount);

            // 2. Hozzáadás a fogadóhoz
            $customer->updateBalance($receiverId, $amount);

            // 3. Tranzakció rögzítése
            $stmt = $this->conn->prepare("INSERT INTO transactions (sender_id, receiver_id, amount) VALUES (?, ?, ?)");
            if (!$stmt) {
                die("Prepare failed: " . $this->conn->error);
            }
            $stmt->bind_param('iid', $senderId, $receiverId, $amount);
            if (!$stmt->execute()) {
                die("Execute failed: " . $stmt->error);
            }
            $stmt->close();

            // 4. Commit
            $this->conn->commit();
        } catch (Exception $e) {
            // Rollback hiba esetén
            $this->conn->rollback();
            throw $e;
        } finally {
            $this->conn->autocommit(true);
        }
    }

    // Tranzakciók lekérése ügyfél alapján
    public function getByCustomer(int $customerId): array {
        $stmt = $this->conn->prepare("
            SELECT t.id, t.sender_id, t.receiver_id, t.amount, t.transaction_date,
                   s.username as sender_name, r.username as receiver_name
            FROM transactions t
            LEFT JOIN customers s ON t.sender_id = s.id
            LEFT JOIN customers r ON t.receiver_id = r.id
            WHERE t.sender_id = ? OR t.receiver_id = ?
            ORDER BY t.transaction_date DESC
        ");
        if (!$stmt) {
            die("Prepare failed: " . $this->conn->error);
        }
        $stmt->bind_param('ii', $customerId, $customerId);
        if (!$stmt->execute()) {
            die("Execute failed: " . $stmt->error);
        }
        $result = $stmt->get_result();

        $transactions = [];
        while ($row = $result->fetch_assoc()) {
            $transactions[] = $row;
        }

        $stmt->close();
        return $transactions;
    }
}
?>
