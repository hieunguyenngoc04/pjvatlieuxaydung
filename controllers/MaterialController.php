<?php
require_once __DIR__ . '/../model/Material.php';

class MaterialController {
    private $model;

    public function __construct() {
        $this->model = new Material();
    }

    public function index() {
        include __DIR__ . '/../public/views/Material.html';
    }

    public function getInventory() {
        $search = $_GET['search'] ?? '';
        $data = $this->model->getAll($search);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
    }

    public function getById($id) {
        $item = $this->model->getById($id);
        if ($item) {
            echo json_encode($item);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Không tìm thấy vật liệu']);
        }
    }

    public function create() {
        $data = $_POST;

        // ✅ Tự động set trạng thái theo số lượng
        $quantity = isset($data['quantity']) ? (int)$data['quantity'] : 0;
        $data['status'] = ($quantity >= 1) ? 'Còn hàng' : 'Không còn hàng';

        // ✅ Xử lý ảnh
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $filename = basename($_FILES['image']['name']);
            $targetFile = $uploadDir . $filename;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                $data['image'] = $filename;
            } else {
                http_response_code(500);
                echo json_encode(['error' => 'Lỗi khi tải ảnh lên']);
                return;
            }
        }

        // ✅ Gọi model lưu dữ liệu
        if ($this->model->create($data)) {
            echo json_encode(['message' => 'Thêm sản phẩm thành công']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Lỗi tạo vật liệu']);
        }
    }

    public function update($id) {
        $data = json_decode(file_get_contents("php://input"), true);

        // ✅ Tự động cập nhật trạng thái theo số lượng
        if (isset($data['quantity'])) {
            $quantity = (int)$data['quantity'];
            $data['status'] = ($quantity >= 1) ? 'Còn hàng' : 'Không còn hàng';
        }

        if ($this->model->update($id, $data)) {
            echo json_encode(['success' => true]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Lỗi cập nhật']);
        }
    }

    public function delete($id) {
        if ($this->model->delete($id)) {
            echo json_encode(['success' => true]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Lỗi xóa']);
        }
    }
}


