<?php
require_once __DIR__ . '/../config/database.php'; 
require_once __DIR__ . '/../model/User.php'; 

class UserController {
    private $model;

    public function __construct() {
        // Bỏ dòng global $conn;
        // Model User sẽ tự tạo kết nối trong hàm khởi tạo của nó
        $this->model = new User(); 
    }

    // Trả về giao diện HTML
    public function index() {
        include __DIR__ . '/../public/views/User.html';
    }

    // API: Trả về danh sách người dùng
    public function getUsers() {
        header('Content-Type: application/json; charset=utf-8');

        if (isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            $data = $this->model->findById($id);

            if ($data) {
                echo json_encode($data);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Không tìm thấy người dùng']);
            }

        } else {
            $q = $_GET['q'] ?? '';
            $data = $q ? $this->model->search($q) : $this->model->getAll();
            echo json_encode($data);
        }
        exit;
    }


    // API: Xóa người dùng - SỬA LỖI CHÍNH
  public function delete() {
    header('Content-Type: application/json');
    
    // ... (Kiểm tra Phân quyền và lấy ID giữ nguyên) ...
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['user_rule']) || $_SESSION['user_rule'] != 'Quản lý') {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Bạn không có quyền thực hiện thao tác này.']);
        exit;
    }
    $id = $_GET['id'] ?? 0; 
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Thiếu hoặc sai ID.']);
        exit;
    }
    // ...

    // GỌI HÀM DELETE
    $success = $this->model->deleteById($id); 
    
    if ($success) {
        echo json_encode(['success' => true]);
    } else {
        // HIỂN THỊ LỖI RÕ HƠN NẾU THẤT BẠI
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Xóa thất bại! Kiểm tra log server để biết chi tiết.']);
    }
    exit;
}

    // --- Các hàm khác giữ nguyên (thêm, sửa) ---
    public function addUser() {
        $data = json_decode(file_get_contents("php://input"), true);
        $success = $this->model->add($data);
        header('Content-Type: application/json');
        echo json_encode(['success' => $success]);
    }

    public function updateUser() {
        $data = json_decode(file_get_contents("php://input"), true);
        $success = $this->model->update($data);
        header('Content-Type: application/json');
        echo json_encode(['success' => $success]);
    }
}