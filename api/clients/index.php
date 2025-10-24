<?php
require_once __DIR__ . '/../../controllers/ManagementController.php';

$controller = new ManagementController();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        // Lấy dữ liệu khách hàng (theo tìm kiếm)
        $search = $_GET['q'] ?? '';
        $controller->getClients($search);
        break;
    case 'DELETE':
        $controller->delete();
        break;
    case 'POST':   // Thêm mới
        $controller->add();
        break;
    case 'PUT':    // Cập nhật
        $controller->update();
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Phương thức không hỗ trợ']);
}
