<?php
require_once __DIR__ . '/../config/database.php';

class BillExport {
    private $conn;

    public function __construct() {
        $this->conn = Database::connect();
    }

    // 🔹 Lấy tất cả hóa đơn xuất
    public function getAll() {
        $sql = "SELECT * FROM bill_export ORDER BY date_bill DESC";
        $result = $this->conn->query($sql);
        $data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    // 🔹 Lấy chi tiết hóa đơn theo ID
    public function getById($id) {
        $sql = "SELECT 
                    inventory.name AS product_name,
                    user.name AS employee_name,
                    client.name AS client_name,
                    bill_export.quantity,
                    bill_export.total,
                    bill_export.date_bill
                FROM bill_export
                JOIN inventory ON bill_export.product_id = inventory.id
                JOIN user ON bill_export.employee_id = user.id
                JOIN client ON bill_export.makh = client.id_kh
                WHERE bill_export.id_bill = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        return $res->fetch_assoc();
    }

    // 🔹 Lấy hóa đơn trong khoảng thời gian
    public function getBillsBetweenDates($start, $end) {
        $sql = "SELECT id_bill, total, date_bill 
                FROM bill_export 
                WHERE date_bill BETWEEN ? AND ?
                ORDER BY date_bill ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $start, $end);
        $stmt->execute();
        $result = $stmt->get_result();

        $bills = [];
        while ($row = $result->fetch_assoc()) {
            $bills[] = $row;
        }

        $stmt->close();
        return $bills;
    }

    // 🔹 Tạo hóa đơn mới (đã thêm khách hàng)
    public function create($product_id, $employee_id, $client_id, $quantity, $total, $date) {
        $sql = "INSERT INTO bill_export (product_id, employee_id, makh, quantity, total, date_bill)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            error_log("Prepare failed: " . $this->conn->error);
            return ['success' => false, 'error' => $this->conn->error];
        }

        // i = int, d = double, s = string
        $stmt->bind_param("iiiids", $product_id, $employee_id, $client_id, $quantity, $total, $date);

        $success = $stmt->execute();

        if ($success) {
            return ['success' => true, 'id' => $stmt->insert_id];
        } else {
            error_log("Execute failed: " . $stmt->error);
            return ['success' => false, 'error' => $stmt->error];
        }
    }

    // 🔹 Lấy giá sản phẩm
    public function getPriceByProductId($product_id) {
        $stmt = $this->conn->prepare("SELECT price FROM inventory WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            return (float)$row['price'];
        }
        return 0;
    }
}
