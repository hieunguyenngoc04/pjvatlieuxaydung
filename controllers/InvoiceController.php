<?php
require_once __DIR__ . '/../model/Bill.php';

class InvoiceController {
    private $model;

    public function __construct() {
        $this->model = new Bill();
    }

    // Trả về view HTML nếu dùng MVC truyền thống
    public function index() {
        include __DIR__ . '/../public/views/Bill.html';
    }

    // Trả danh sách hóa đơn
    public function getAllBills() {
        $bills = $this->model->getAll();
        echo json_encode($bills);
    }

    // Lấy chi tiết hóa đơn theo id
    public function getBillDetails($id_invoice) {
        $details = $this->model->getBillDetails($id_invoice);
        if (empty($details)) {
            echo json_encode(['error' => 'Không tìm thấy hóa đơn']);
        } else {
            echo json_encode($details);
        }
    }

    // Thêm mới hóa đơn
    public function addInvoice($data) {
        if (!isset($data['id_supplier'], $data['total'], $data['date'])) {
            echo json_encode(['error' => 'Thiếu dữ liệu']);
            return;
        }

        $result = $this->model->create($data['id_supplier'], $data['total'], $data['date']);

        if ($result['success']) {
            echo json_encode(['success' => true, 'id' => $result['id']]);
        } else {
            echo json_encode(['error' => 'Không thể tạo hóa đơn']);
        }
    }
}
