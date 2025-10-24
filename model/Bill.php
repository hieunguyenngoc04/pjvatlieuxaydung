<?php
require_once __DIR__ . '/../config/database.php';

class Bill {
    private $conn;

    public function __construct() {
        $this->conn = Database::connect();
    }

    public function getAll() {
        $sql = "SELECT id_invoice, total, date FROM bill";
        $result = $this->conn->query($sql);
        $data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }
    public function create($id_supplier, $total, $date) {
        $stmt = $this->conn->prepare("INSERT INTO bill (id_supplier, total, date) VALUES (?, ?, ?)");
        $stmt->bind_param("ids", $id_supplier, $total, $date);

        if ($stmt->execute()) {
            return ['success' => true, 'id' => $stmt->insert_id];
        } else {
            return ['success' => false];
        }
    }

    public function getBillDetails($id_invoice) {
    $sql = "SELECT bd.id_invoice, p.donvi, bd.total, bd.date
            FROM bill bd
            JOIN supplier p ON bd.id_supplier = p.id
            WHERE bd.id_invoice = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("i", $id_invoice);
    $stmt->execute();
    $result = $stmt->get_result();

    $details = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $details[] = $row;
        }
    }

    return $details;
}


    // Bạn có thể thêm các hàm create, update, delete ở đây nếu cần
}
