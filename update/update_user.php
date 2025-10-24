<?php
// BẮT ĐẦU BỘ LỌC BẢO VỆ
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 1. Kiểm tra đăng nhập và phân quyền
if (!isset($_SESSION['user_id']) || $_SESSION['user_rule'] != 'Quản lý') { 
    header("Location: ../login.php");
    exit();
}

// === SỬA LỖI DATABASE ===
include '../../config/database.php'; 
$conn = Database::connect();
// ==========================

$id = isset($_GET['id']) ? intval($_GET['id']) : 0; 
$error_message = ''; 
$user = []; 
$is_post_error = false; // Biến đánh dấu form POST có bị lỗi validation

if ($id <= 0) {
    die("ID không hợp lệ!");
}

// === LẤY DỮ LIỆU CŨ TỪ DATABASE TRƯỚC (Đây là dữ liệu gốc) ===
$sql_old_data = "SELECT id, name, email, password, sdt, address, rule FROM user WHERE id = ?";
$stmt_old_data = $conn->prepare($sql_old_data);
$stmt_old_data->bind_param("i", $id);
$stmt_old_data->execute();
$result_old_data = $stmt_old_data->get_result();

if ($result_old_data->num_rows > 0) {
    $user_data_from_db = $result_old_data->fetch_assoc();
} else {
    die("Người dùng không tồn tại!");
}
$stmt_old_data->close();
$user = $user_data_from_db; // Khởi tạo dữ liệu hiển thị bằng dữ liệu gốc

// === Xử lý POST và VALIDATION (Bắt lỗi) ===
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Gán dữ liệu POST vào biến $user để hiển thị lại sau khi lỗi
    $user['name'] = $_POST['name'];
    $user['email'] = $_POST['email'];
    $password_input = $_POST['password']; 
    $user['sdt'] = $_POST['sdt'];
    $user['address'] = $_POST['address'];
    $user['rule'] = $_POST['rule']; 

    // --- 1. VALIDATION PHP ---
    if (!filter_var($user['email'], FILTER_VALIDATE_EMAIL)) {
        $error_message = "Định dạng Email không hợp lệ. Vui lòng nhập đúng format (ví dụ: a@b.com).";
        $is_post_error = true;
    } 
    else if (!preg_match('/^0\d{9,10}$/', $user['sdt'])) {
        $error_message = "Số điện thoại không hợp lệ. SĐT phải bắt đầu bằng số 0 và có tổng cộng 10-11 chữ số.";
        $is_post_error = true;
    }
    // -----------------------

    if (empty($error_message)) {
        
        // --- 2. Xử lý MẬT KHẨU ---
        $final_password = !empty($password_input) ? $password_input : $user_data_from_db['password'];

        $updateSql = "UPDATE user SET name = ?, email = ?, password = ?, sdt = ?, address = ?, rule = ? WHERE id = ?";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bind_param("ssssssi", $user['name'], $user['email'], $final_password, $user['sdt'], $user['address'], $user['rule'], $id);

        if ($updateStmt->execute()) {
            echo "<script>alert('Cập nhật thành công!'); window.location.href = '../index.php?page=user';</script>";
            exit();
        } else {
            $error_message = "Lỗi cập nhật thông tin: " . $conn->error;
            $is_post_error = true;
        }
    }
}
// === KẾT THÚC POST và VALIDATION ===

// --- Code HTML bắt đầu từ đây ---
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa Người Dùng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h3>Sửa Thông Tin Người Dùng</h3>
        
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label for="name" class="form-label">Tên Người Dùng</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Mật khẩu (để trống nếu không thay đổi)</label>
                <input type="password" class="form-control" id="password" name="password">
            </div>
            <div class="mb-3">
                <label for="sdt" class="form-label">Số điện thoại</label>
                <input type="text" class="form-control" id="sdt" name="sdt" value="<?php echo htmlspecialchars($user['sdt']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="address" class="form-label">Địa chỉ</label>
                <input type="text" class="form-control" id="address" name="address" value="<?php echo htmlspecialchars($user['address']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="rule" class="form-label">Quyền</label>
                <select class="form-control" id="rule" name="rule" required>
                    <option value="Quản lý" <?php echo ($user['rule'] == 'Quản lý') ? 'selected' : ''; ?>>Quản lý</option>
                    <option value="Nhân viên" <?php echo ($user['rule'] == 'Nhân viên') ? 'selected' : ''; ?>>Nhân viên</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success">Cập Nhật</button>
            <a href="../index.php?page=user" class="btn btn-secondary">Quay Lại</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
</body>
</html>

<?php
if ($conn) {
    $conn->close();
}
?>