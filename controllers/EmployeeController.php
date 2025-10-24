<?php
require_once __DIR__ . '/../model/Employee.php';

class EmployeeController {
    private $model;

    public function __construct() {
        $this->model = new Employee();
    }
    public function index() {
        // Hàm này có thể không còn cần thiết nếu bạn dùng router.php để include view
        include __DIR__ . '/../public/views/Employee.html';
    }
    public function getEmployees() {
        header('Content-Type: application/json; charset=utf-8');

        if (isset($_GET['id'])) {
            $data = $this->model->findById($_GET['id']);
            echo json_encode($data);
        } else {
            $search = $_GET['search'] ?? '';
            $data = $this->model->getAll($search);
            echo json_encode($data);
        }
        exit;
    }

    /**
     * SỬA LỖI: Thêm bảo mật (Session) và Validation (Bắt lỗi Email/SĐT)
     */
    public function updateEmployee() {
        header('Content-Type: application/json; charset=utf-8');
        
        // 1. KIỂM TRA PHÂN QUYỀN VÀ SESSION (BẢO MẬT SERVER-SIDE)
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_rule']) || $_SESSION['user_rule'] != 'Quản lý') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Bạn không có quyền thực hiện thao tác này.']);
            exit;
        }

        // 2. Lấy ID từ URL và dữ liệu PUT
        $id = $_GET['id'] ?? null;
        $data = json_decode(file_get_contents('php://input'), true) ?? [];

        if (!$id || empty($data)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Thiếu ID hoặc dữ liệu.']);
            return;
        }

        // === 3. THÊM VALIDATION BẰNG PHP TẠI ĐÂY ===
        $email = $data['email'] ?? '';
        $sdt = $data['sdt'] ?? '';
        
        // Kiểm tra Email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Định dạng Email không hợp lệ.']);
            exit;
        }

        // Kiểm tra SĐT (Bắt đầu bằng 0 và 10-11 chữ số)
        if (!preg_match('/^0\d{9,10}$/', $sdt)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Số điện thoại phải bắt đầu bằng 0 và có 10-11 chữ số.']);
            exit;
        }
        // ===========================================

        // 4. Gọi model cập nhật nếu qua Validation
        $updated = $this->model->update($id, $data);
        if ($updated) {
            echo json_encode(['success' => true]);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Cập nhật thất bại, lỗi hệ thống hoặc không có thay đổi.']);
        }
        exit;
    }


}