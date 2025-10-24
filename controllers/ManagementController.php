<?php
require_once __DIR__ . '/../model/Client.php';

class ManagementController {
    // Trả về HTML (giao diện)
    public function index() {
        include __DIR__ . '/../public/views/Management.html';
    }

    // // API trả JSON dữ liệu khách hàng theo tìm kiếm
    // public function getClients($search = '') {
    //     $model = new Client();
    //     $data = $model->getAll($search);

    //     header('Content-Type: application/json; charset=utf-8');
    //     echo json_encode($data);
    //     exit;
    // }
   public function getClients($search = '') {
    header('Content-Type: application/json; charset=utf-8');

    $model = new Client(); // thêm dòng này để tránh lỗi
    if (isset($_GET['id'])) {
        $data = $model->findById($_GET['id']);
        echo json_encode($data);
    } else {
        $data = $model->getAll($search);
        echo json_encode($data);
    }
    exit;
}



    public function add() {        // NEW
        // Chấp nhận dữ liệu JSON hoặc form‑urlencoded
        $payload = $_POST;
        if (empty($payload)) {
            $payload = json_decode(file_get_contents('php://input'), true) ?? [];
        }
        $model = new Client();
        $id    = $model->create($payload);         // trả về id mới hoặc false
        header('Content-Type: application/json; charset=utf-8');
        if ($id) {
            echo json_encode(['success'=>true,'id'=>$id]);
        } else {
            http_response_code(400);
            echo json_encode(['error'=>false,'message'=>'Thêm khách hàng thất bại']);
          
        }
        exit;
    }

    public function update() {     // NEW
        // Lấy id cần cập nhật
        $id = $_GET['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(['success'=>false,'message'=>'Thiếu id']);
            exit;
        }
        // Nhận dữ liệu JSON
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        $model   = new Client();
        $success = $model->updateById($id,$data);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success'=>$success]);
        exit;
    }


    // API xóa khách hàng
    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $model = new Client();
            $success = $model->deleteById($id);

            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => $success]);
        } else {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'ID không hợp lệ']);
        }
        exit;
    }


}
