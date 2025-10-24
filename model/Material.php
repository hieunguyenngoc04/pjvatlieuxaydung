<?php
require_once __DIR__ . '/../config/database.php';

class Material {
    private $conn;

    public function __construct() {
        $this->conn = Database::connect();
    }

    public function getAll($search = '') {
        if ($search !== '') {
            $sql = "SELECT * FROM inventory WHERE name LIKE ?";
            $stmt = $this->conn->prepare($sql);
            $like = "%$search%";
            $stmt->bind_param("s", $like);
        } else {
            $sql = "SELECT * FROM inventory";
            $stmt = $this->conn->prepare($sql);
        }
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM inventory WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($data) {
        $sql = "INSERT INTO inventory (name, type, price, discount, image, quantity, status) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssddsis", $data['name'], $data['type'], $data['price'], $data['discount'], $data['image'], $data['quantity'], $data['status']);
        return $stmt->execute();
    }

    public function update($id, $data) {
        $sql = "UPDATE inventory SET name=?, type=?, price=?, discount=?, image=?, quantity=?, status=? WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssddsisi", $data['name'], $data['type'], $data['price'], $data['discount'], $data['image'], $data['quantity'], $data['status'], $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM inventory WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
