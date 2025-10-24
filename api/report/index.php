<?php
require_once __DIR__ . '/../../controllers/ReportController.php';

header('Content-Type: application/json; charset=utf-8');

$controller = new ReportController();

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $start = $_GET['start_date'] ?? null;
        $end = $_GET['end_date'] ?? null;
        $controller->filterByDate($start, $end);
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Phương thức không được hỗ trợ']);
        break;
}
