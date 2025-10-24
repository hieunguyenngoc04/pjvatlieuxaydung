<?php
require_once __DIR__ . '/../../controllers/SupplierController.php';

header('Content-Type: application/json; charset=utf-8');

$controller = new SupplierController();

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Nếu có id trong query param thì lấy theo id, không thì lấy tất cả hoặc theo search
        if (isset($_GET['id'])) {
            $controller->getSupplierById($_GET['id']);
        } else {
            $search = $_GET['search'] ?? '';
            $controller->getSuppliers($search);
        }
        break;

    case 'POST':
        $controller->createSupplier();
        break;

    case 'PUT':
        $controller->updateSupplier();
        break;

    case 'DELETE':
        $controller->deleteSupplier();
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Phương thức không được hỗ trợ']);
        break;
}
