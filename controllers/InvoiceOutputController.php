<?php
require_once __DIR__ . '/../model/BillExport.php';

class InvoiceOutputController {
    private $model;

    public function __construct() {
        $this->model = new BillExport();
    }

    // 🔹 Trang HTML chính
    public function index() {
        include __DIR__ . '/../public/views/BillExport.html';
    }

    // 🔹 Lấy tất cả hóa đơn
    public function getAllBills() {
        $bills = $this->model->getAll();
        echo json_encode($bills);
    }

    // 🔹 Lấy hóa đơn theo ID
    public function getBillById($id) {
        $bill = $this->model->getById($id);
        if ($bill) {
            echo json_encode($bill);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Không tìm thấy hóa đơn']);
        }
    }

    // 🔹 Thêm hóa đơn xuất (đã thêm khách hàng)
    public function addInvoice($data) {
        // Kiểm tra dữ liệu bắt buộc
        if (!isset($data['employee_id'], $data['product_id'], $data['makh'], $data['quantity'], $data['date'])) {
            echo json_encode(['error' => 'Thiếu dữ liệu (bắt buộc có employee_id, product_id, client_id, quantity, date)']);
            return;
        }

        // Tính tổng tiền
        $price = $this->model->getPriceByProductId($data['product_id']);
        $total = $price * (int)$data['quantity'];

        // Gọi hàm create() trong model BillExport
        $result = $this->model->create(
            $data['product_id'],   // id sản phẩm
            $data['employee_id'],  // id nhân viên
            $data['makh'],    // id khách hàng (đã thêm)
            $data['quantity'],     // số lượng
            $total,                // tổng tiền
            $data['date']          // ngày tạo
        );

        // Trả kết quả về JSON
        if ($result['success']) {
            echo json_encode(['success' => true, 'id' => $result['id']]);
        } else {
            echo json_encode(['error' => 'Không thể tạo hóa đơn', 'detail' => $result['error'] ?? null]);
        }
    }

    // (Bạn có thể thêm các method update, delete sau này)
}
