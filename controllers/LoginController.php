<?php
require_once __DIR__ . '/../model/Login.php';

class LoginController {
    private $model;

    public function __construct() {
        $this->model = new Login();
    }

    public function login() {
        // 1. Luôn khởi động session
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        // 2. Đọc dữ liệu JSON thô mà JavaScript gửi
        $data = json_decode(file_get_contents('php://input'), true);

        if (!isset($data['user'], $data['password'])) {
            echo json_encode(['success' => false, 'error' => 'Thiếu thông tin đăng nhập']);
            return;
        }

        $email = $data['user'];
        $password = $data['password'];

        // 3. Gọi Model để kiểm tra
        $user_data = $this->model->checkLogin($email, $password);

        if ($user_data !== false) {
            // 4. Đăng nhập thành công -> Tạo SESSION
            $_SESSION['user_id'] = $user_data['id'];
            $_SESSION['user_name'] = $user_data['name'];
            $_SESSION['user_rule'] = $user_data['rule']; // LƯU QUYỀN

            echo json_encode(['success' => true]);

        } else {
            // Đăng nhập thất bại
            echo json_encode(['success' => false, 'error' => 'Tài khoản hoặc mật khẩu sai']);
        }
    }

    // Hàm index() để hiển thị trang HTML
    public function index() {
        include __DIR__ . '/../public/views/Login.html';
    }
}