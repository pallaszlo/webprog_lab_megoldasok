<?php
class Student {
    private $conn;
    private $table = "students";

    public $id;
    public $name;
    public $major;
    public $grade;
    public $enrollment_year;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $sql = "SELECT * FROM {$this->table} ORDER BY name ASC";
        $result = $this->conn->query($sql);

        $students = [];
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $students[] = $row;
            }
        }
        return $students;
    }

    public function getById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }

    public function create() {
        $sql = "INSERT INTO {$this->table} (name, major, grade, enrollment_year) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssdi", $this->name, $this->major, $this->grade, $this->enrollment_year);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function update() {
        $sql = "UPDATE {$this->table} SET name=?, major=?, grade=?, enrollment_year=? WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssdii", $this->name, $this->major, $this->grade, $this->enrollment_year, $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function countByMajor() {
        $sql = "SELECT major, COUNT(*) as count FROM {$this->table} GROUP BY major";
        $result = $this->conn->query($sql);

        $counts = [];
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $counts[] = $row;
            }
        }
        return $counts;
    }
}
?>
