<?php
require_once __DIR__ . '/../../controllers/InvoiceController.php';

header('Content-Type: application/json; charset=utf-8');

$controller = new InvoiceController();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        if (isset($_GET['id'])) {
            // Lấy chi tiết hóa đơn theo id
            $id = intval($_GET['id']);
            $controller->getBillDetails($id);
        } else {
            // Lấy tất cả hóa đơn
            $controller->getAllBills();
        }
        break;

    case 'POST':
        // Thêm mới hóa đơn
        $data = json_decode(file_get_contents("php://input"), true);
        $controller->addInvoice($data);
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Phương thức không được hỗ trợ']);
        break;
}
