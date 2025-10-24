<?php
require_once __DIR__ . '/../config/database.php';

class Client {
    private $conn;

    public function __construct() {
        $this->conn = Database::connect();
    }

    public function getAll($search = '') {
        if ($search === '') {
            $sql = "SELECT * FROM client";
            $result = $this->conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);
        } else {
            $stmt = $this->conn->prepare("SELECT * FROM client WHERE name LIKE ?");
            $likeSearch = "%$search%";
            $stmt->bind_param("s", $likeSearch);
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }
    }
    public function findById($id) {
    $stmt = $this->conn->prepare("SELECT * FROM client WHERE id_kh = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
    }

    public function deleteById($id) {
        $stmt = $this->conn->prepare("DELETE FROM client WHERE id_kh = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function create(array $data) : int|false {
        $sql  = "INSERT INTO client (name, ns, gt, address, sdt)
                 VALUES (?,?,?,?,?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "sssss",
            $data['name'], $data['ns'],
            $data['gt'],   $data['address'],
            $data['sdt']
        );
        if ($stmt->execute()) {
            return $this->conn->insert_id;    // id mới
        }
        return false;
    }

    /* CẬP NHẬT KHÁCH HÀNG – NEW */
    public function updateById(int $id, array $data) : bool {
        $sql  = "UPDATE client
                 SET name=?, ns=?, gt=?, address=?, sdt=?
                 WHERE id_kh = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "sssssi",
            $data['name'], $data['ns'],
            $data['gt'],   $data['address'],
            $data['sdt'],  $id
        );
        return $stmt->execute();
    }


}
