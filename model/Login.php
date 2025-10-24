<?php
require_once __DIR__ . '/../config/database.php';

class Login {
    private $conn;

    public function __construct() {
        $this->conn = Database::connect();
    }

    public function checkLogin($email, $password) {
        // SỬA SQL: dùng bảng 'user', cột 'email', và lấy 'id, name, password, rule'
        $stmt = $this->conn->prepare("SELECT id, name, password, rule FROM user WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows > 0) {
            $row = $res->fetch_assoc();
            
            // Kiểm tra mật khẩu 
            if ($password === $row['password']) {
                // Nếu đúng, trả về toàn bộ thông tin người dùng
                return $row; 
            }
        }

        // Nếu email không tồn tại hoặc sai mật khẩu
        return false;
    }
}