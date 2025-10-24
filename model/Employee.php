<?php
require_once __DIR__ . '/../config/database.php';

class Employee {
    private $conn;

    public function __construct() {
        $this->conn = Database::connect();
    }

    public function getAll($search = '') {
        // SỬA: Thêm điều kiện lọc cứng WHERE rule = 'Nhân viên'
        if ($search !== '') {
            $sql = "SELECT * FROM user WHERE (name LIKE ? OR email LIKE ?) AND rule = 'Nhân viên'";
            $stmt = $this->conn->prepare($sql);
            $like = "%$search%";
            $stmt->bind_param("ss", $like, $like);
        } else {
            // Lấy tất cả nhân viên (loại bỏ Quản lý)
            $sql = "SELECT * FROM user WHERE rule = 'Nhân viên'";
            $stmt = $this->conn->prepare($sql);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function findById($id) {
        // Vẫn nên kiểm tra quyền khi tìm theo ID (để tránh lỗi, nhưng không bắt buộc)
        $sql = "SELECT * FROM user WHERE id = ? AND rule = 'Nhân viên'"; 
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    
    // Hàm updateById và update có vẻ bị trùng nhau, nhưng giữ nguyên
    // và không cần sửa thêm điều kiện WHERE vì chúng đã có id = ?
    public function updateById($id, $data) {
        $sql = "UPDATE user SET name = ?, email = ?, sdt = ?, address = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssssi",
            $data['name'],
            $data['email'],
            $data['sdt'],
            $data['address'],
            $id
        );
        return $stmt->execute();
    }

    public function update($id, $data) {
        $stmt = $this->conn->prepare("UPDATE user SET name = ?, email = ?, sdt = ?, address = ? WHERE id = ?");
        if (!$stmt) return false;

        $stmt->bind_param(
            "ssssi",
            $data['name'],
            $data['email'],
            $data['sdt'],
            $data['address'],
            $id
        );

        return $stmt->execute();
    }


}