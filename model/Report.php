<?php
require_once __DIR__ . '/../config/database.php';

class Report {
    private $conn;

    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }

    public function getBillsByDateRange($startDate, $endDate) {
        $sql = "SELECT id_bill, total, date_bill FROM bill_export WHERE DATE(date_bill) BETWEEN ? AND ? ORDER BY date_bill ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        return $stmt->get_result();
    }
}
