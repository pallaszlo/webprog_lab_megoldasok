<?php
class Auth {
    private $conn;

    public function __construct() {
        $this->conn = new mysqli('localhost', 'root', '', 'rbac_system');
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

    // Bejelentkezés
    public function login(string $username, string $password): ?array {
        $stmt = $this->conn->prepare("SELECT id, username, password, role_id FROM users WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                return $user;
            }
        }

        return null;
    }

    // Jogosultság ellenőrzés
    public function hasPermission(int $userId, string $permission): bool {
        $sql = "SELECT COUNT(*) as count
                FROM users u
                JOIN roles r ON u.role_id = r.id
                JOIN role_permissions rp ON r.id = rp.role_id
                JOIN permissions p ON rp.permission_id = p.id
                WHERE u.id = ? AND p.permission_name = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('is', $userId, $permission);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return $row['count'] > 0;
    }

    // Felhasználó szerepköre
    public function getUserRole(int $userId): ?string {
        $stmt = $this->conn->prepare("SELECT r.role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.id = ?");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['role_name'];
        }

        return null;
    }

    // Szerepkör jogosultságai
    public function getRolePermissions(int $roleId): array {
        $stmt = $this->conn->prepare("
            SELECT p.permission_name, p.description
            FROM role_permissions rp
            JOIN permissions p ON rp.permission_id = p.id
            WHERE rp.role_id = ?
        ");
        $stmt->bind_param('i', $roleId);
        $stmt->execute();
        $result = $stmt->get_result();

        $permissions = [];
        while ($row = $result->fetch_assoc()) {
            $permissions[] = $row;
        }

        return $permissions;
    }

    // Felhasználó adatainak lekérése
    public function getUserById(int $userId): ?array {
        $stmt = $this->conn->prepare("SELECT id, username, email, role_id FROM users WHERE id = ?");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }

        return null;
    }

    // Összes felhasználó
    public function getAllUsers(): array {
        $sql = "SELECT u.id, u.username, u.email, u.role_id, r.role_name FROM users u JOIN roles r ON u.role_id = r.id";
        $result = $this->conn->query($sql);

        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }

        return $users;
    }

    // Összes szerepkör
    public function getAllRoles(): array {
        $sql = "SELECT id, role_name FROM roles";
        $result = $this->conn->query($sql);

        $roles = [];
        while ($row = $result->fetch_assoc()) {
            $roles[] = $row;
        }

        return $roles;
    }

    // Felhasználó szerepkörének módosítása
    public function updateUserRole(int $userId, int $roleId): void {
        $stmt = $this->conn->prepare("UPDATE users SET role_id = ? WHERE id = ?");
        $stmt->bind_param('ii', $roleId, $userId);
        $stmt->execute();
    }

    // Felhasználó törlése
    public function deleteUser(int $userId): void {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
    }
}
?>
