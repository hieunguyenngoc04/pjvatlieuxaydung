
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../../controllers/InvoiceOutputController.php';

header('Content-Type: application/json; charset=utf-8');

$controller = new InvoiceOutputController();
$method = $_SERVER['REQUEST_METHOD'];
$id = $_GET['id'] ?? null;

switch ($method) {
    case 'GET':
        if ($id) {
            $controller->getBillById($id);
        } else {
            $controller->getAllBills();
            
        }
        break;

    case 'POST':
        // Nhận dữ liệu JSON từ body
        $data = json_decode(file_get_contents('php://input'), true);

      if (!$data || !isset($data['employee_id'], $data['product_id'],$data['makh'], $data['quantity'], $data['date'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Dữ liệu không hợp lệ']);
            break;
        }

        $controller->addInvoice($data);
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Phương thức không được hỗ trợ']);
        break;
}
