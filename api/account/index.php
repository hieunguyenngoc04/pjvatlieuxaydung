
<?php
require_once __DIR__ . '/../../controllers/UserController.php';

$controller = new UserController();

header('Content-Type: application/json');

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        // Lấy danh sách người dùng hoặc tìm kiếm
        $search = $_GET['q'] ?? '';
        $controller->getUsers($search);
        break;

    case 'POST':
        $controller->addUser();
        break;

    case 'PUT':
        $controller->updateUser();
        break;

    case 'DELETE':
        $controller->delete();
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Phương thức không hỗ trợ']);
}
