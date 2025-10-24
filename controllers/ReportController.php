<?php
require_once __DIR__ . '/../model/BillExport.php';

class ReportController {
    private $model;

    public function __construct() {
        $this->model = new BillExport();
    }
  public function index() {
        include __DIR__ . '/../public/views/Report.html';
    }

    public function filterByDate($start, $end) {
        if (!$start || !$end) {
            echo json_encode(['error' => 'Thiếu ngày bắt đầu hoặc kết thúc']);
            return;
        }

        $bills = $this->model->getBillsBetweenDates($start, $end);
        $total = array_reduce($bills, function ($sum, $bill) {
            return $sum + $bill['total'];
        }, 0);

        echo json_encode([
            'bills' => $bills,
            'totalAmount' => $total
        ]);
    }
}
