<?php
require_once __DIR__ . '/../config/database.php';

class Supplier {
     private $conn;

    public function __construct() {
        $this->conn = Database::connect();
    }

    public function getAll($search = '') {
        $sql = "SELECT id, donvi, address, sdt, diem FROM supplier";
        if ($search !== '') {
            $search = $this->conn->real_escape_string($search);
            $sql .= " WHERE donvi LIKE '%$search%'";
        }
        $result = $this->conn->query($sql);
        $data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT id, donvi, address, sdt, diem FROM supplier WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        return $res->fetch_assoc();
    }

    public function create($data) {
        $stmt = $this->conn->prepare("INSERT INTO supplier (donvi, address, sdt, diem) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $data['donvi'], $data['address'], $data['sdt'], $data['diem']);
        return $stmt->execute();
    }

    public function update($id, $data) {
        $stmt = $this->conn->prepare("UPDATE supplier SET donvi = ?, address = ?, sdt = ?, diem = ? WHERE id = ?");
        $stmt->bind_param("sssii", $data['donvi'], $data['address'], $data['sdt'], $data['diem'], $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM supplier WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
