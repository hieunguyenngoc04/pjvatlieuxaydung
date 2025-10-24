<?php
require_once __DIR__ . '/../model/Supplier.php';

class SupplierController {
    private $model;

    public function __construct() {
        $this->model = new Supplier();
    }
    public function index() {
        include __DIR__ . '/../public/views/Supplier.html';
    }

    public function getSuppliers($search = '') {
        $data = $this->model->getAll($search);
        echo json_encode($data);
    }

    public function getSupplierById($id) {
        $data = $this->model->getById($id);
        if ($data) {
            echo json_encode($data);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Nhà cung cấp không tồn tại']);
        }
    }

    public function createSupplier() {
        $input = json_decode(file_get_contents('php://input'), true);
        if ($this->model->create($input)) {
            echo json_encode(['success' => true]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Thêm nhà cung cấp thất bại']);
        }
    }

    public function updateSupplier() {
        $input = json_decode(file_get_contents('php://input'), true);
        if (isset($input['id']) && $this->model->update($input['id'], $input)) {
            echo json_encode(['success' => true]);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Cập nhật thất bại hoặc thiếu ID']);
        }
    }

    public function deleteSupplier() {
    $id = $_GET['id'] ?? null;
    if ($id && $this->model->delete($id)) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Xóa thất bại hoặc thiếu ID']);
    }
}

}
