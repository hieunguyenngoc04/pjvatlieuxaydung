
<?php
require_once __DIR__ . '/../config/database.php';

class User {
    private $conn;

    public function __construct() {
        $this->conn = Database::connect(); 
    }

    public function getAll() {
        $stmt = $this->conn->prepare("SELECT * FROM user");
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function search($q) {
        $q = "%$q%";
        $stmt = $this->conn->prepare("SELECT * FROM user WHERE name LIKE ? OR email LIKE ?");
        $stmt->bind_param("ss", $q, $q);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    
    }
    public function findById($id) {
    $stmt = $this->conn->prepare("SELECT * FROM user WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

 public function deleteById($id) { 
    $stmt = $this->conn->prepare("DELETE FROM user WHERE id = ?");
    

    if ($stmt === false) {
        error_log("Lỗi chuẩn bị SQL: " . $this->conn->error);
        return false;
    }
    
    $stmt->bind_param("i", $id);
    $result = $stmt->execute();
    

    if ($result) {
        $affectedRows = $stmt->affected_rows;
        $stmt->close();
        
 
        return $affectedRows > 0; 
    }
    

    error_log("Lỗi thực thi SQL DELETE: " . $stmt->error);
    $stmt->close();
    return false; 
}

    public function add($data) {
        $stmt = $this->conn->prepare("INSERT INTO user (name, email, password, sdt, address, rule)
                                      VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param(
            "ssssss",
            $data['name'],
            $data['email'],
            $data['password'],
            $data['sdt'],
            $data['address'],
            $data['rule']
        );
        return $stmt->execute();
    }

    public function update($data) {
        $stmt = $this->conn->prepare("UPDATE user SET name=?, email=?, password=?, sdt=?, address=?, rule=? WHERE id=?");
        $stmt->bind_param(
            "ssssssi",
            $data['name'],
            $data['email'],
            $data['password'],
            $data['sdt'],
            $data['address'],
            $data['rule'],
            $data['id']
        );
        return $stmt->execute();
    }
}
