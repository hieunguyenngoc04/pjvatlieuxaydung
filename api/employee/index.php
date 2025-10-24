<?php
require_once __DIR__ . '/../../controllers/EmployeeController.php';

$controller = new EmployeeController();

header('Content-Type: application/json; charset=utf-8');

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        $controller->getEmployees();
        break;

    case 'PUT':
        $controller->updateEmployee();
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Phương thức không được hỗ trợ']);
        break;
}
