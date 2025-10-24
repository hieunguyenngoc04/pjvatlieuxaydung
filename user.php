<?php
// BẮT ĐẦU BỘ LỌC BẢO VỆ
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 1. Kiểm tra xem đã đăng nhập chưa
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 2. Kiểm tra xem có phải là "Quản lý" không
if ($_SESSION['user_rule'] != 'Quản lý') { 
    // Nếu không phải "Quản lý", báo lỗi và dừng lại
    echo "<h1>Bạn không có quyền truy cập trang này!</h1>";
    echo "<a href='index.php'>Quay lại trang chính</a>";
    exit();
}
// KẾT THÚC BỘ LỌC BẢO VỆ

// Code gốc của file bắt đầu từ đây

// SỬA LỖI 1: Sửa đường dẫn file connect
include 'config/database.php';

// SỬA LỖI 2: Lấy kết nối $conn từ Class Database
$conn = Database::connect();

$search = isset($_POST['search']) ? $_POST['search'] : '';

if (!empty($search)) {
    $sql = "SELECT id, name, email, password, sdt, address, rule FROM user WHERE name LIKE '%$search%'";
} else {
    $sql = "SELECT id, name, email, password,sdt, address, rule FROM user";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Tài Khoản</title> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <style>
        tbody tr:hover {
        background-color: #e7e5e4;
        cursor: pointer;
    }
    </style>
</head>
<body>
 
    <div class="container mt-5">
        <h3 class="mb-5">Quản Lý Tài Khoản</h3>

    
        <a class="btn btn-success" href="add/add_user.php" style="width: auto; padding: 10px 10px; margin-bottom:10px">+ Thêm Dữ Liệu</a>

        <form method="POST" action="index.php?page=user" class="mb-3">
             <div class="row g-3">
             <div class="col-md-8">
             <input type="text" name="search" class="form-control" placeholder="Nhập tên nhân viên..." value="<?php echo htmlspecialchars($search); ?>">
             </div>
                <div class="col-md-4">
             <button type="submit" class="btn btn-primary">🔍 Tìm kiếm</button>
             <a href="?page=user" class="btn btn-secondary">✖️ Đặt lại</a>
         </div>
            </div>
           </form>


    
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-success">
                    <tr>
                        <th>ID</th>
                        <th>Tên</th>
                        <th>Email</th>
                        <th>Password</th>
                        <th>Số điện thoại</th>
                        <th>Địa chỉ</th>
                        <th>Tùy chỉnh</th>
                        <th>Quyền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
            
                    if ($result->num_rows > 0) {
                    
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row["id"] . "</td>";
                            echo "<td>" . $row["name"] . "</td>";
                            echo "<td>" . $row["email"] . "</td>";
                            echo "<td>" . $row["password"] . "</td>";
                            echo "<td>" . $row["sdt"] . "</td>";
                            echo "<td>" . $row["address"] . "</td>";
                            echo '<td>
                                    <a href="update/update_user.php?id=' . $row["id"] . '" class="btn btn-warning btn-sm">✏️</a>
                                </td>';
                            echo "<td>" . $row["rule"] . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8'>Không có dữ liệu</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
</body>
</html>

<?php
// SỬA LỖI 3: Thêm kiểm tra $conn trước khi close
if ($conn) {
    $conn->close();
}
?>