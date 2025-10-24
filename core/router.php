<?php
// BẮT ĐẦU BỘ LỌC BẢO VỆ
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// === XÁC ĐỊNH QUYỀN VÀ TRANG MẶC ĐỊNH ===
$role = $_SESSION['user_rule'] ?? '';

// 1. Xác định trang MẶC ĐỊNH tùy theo quyền
$default_page = 'login'; // Mặc định nếu chưa đăng nhập

if (isset($_SESSION['user_rule'])) {
    if ($_SESSION['user_rule'] == 'Quản lý') {
        $default_page = 'manageEmployee'; // Trang chính cho Quản lý
    } else {
        $default_page = 'management'; // Trang chính cho Nhân viên
    }
}
// ======================================

// 2. Xác định các trang chỉ dành cho "Quản lý"
$admin_only_pages = [
    'user',            // Quản lý tài khoản
    'manageEmployee',  // Quản lý nhân viên
    'reports'          // Thống kê doanh thu
];

// 3. Xác định các trang chỉ dành cho "Nhân viên"
$employee_only_pages = [
    'management',      // Quản lý khách hàng
    'suppliers',       // Quản lý nhà cung cấp
    'invoice',         // Quản lý hóa đơn nhập
    'invoiceOutput',   // Quản lý hóa đơn xuất
    'expenses'         // Quản lý vật liệu (sản phẩm)
];

// 4. Lấy trang yêu cầu
$page   = $_GET['page']   ?? $default_page; 
$action = $_GET['action'] ?? 'index';

// 5. Kiểm tra đăng nhập chung (TRỪ trang login)
if ($page != 'login' && !isset($_SESSION['user_id'])) {
     header('Location: ?page=login');
     exit;
}

// 6. KIỂM TRA PHÂN QUYỀN NGHIÊM NGẶT (Sau khi đã đăng nhập)
if ($page != 'login' && isset($_SESSION['user_rule'])) {
    
    $is_admin_page = in_array($page, $admin_only_pages);
    $is_employee_page = in_array($page, $employee_only_pages);
    
    // Quản lý muốn vào trang Nhân viên => CHẶN
    if ($is_employee_page && $role == 'Quản lý') {
        die('<h1>Quản lý không có quyền truy cập trang Nhân viên!</h1><a href="?page=manageEmployee">Quay lại trang chính</a>');
    }
    
    // Nhân viên muốn vào trang Quản lý => CHẶN
    if ($is_admin_page && $role != 'Quản lý') {
        die('<h1>Bạn không có quyền truy cập trang này!</h1><a href="?page=management">Quay lại</a>');
    }
}
// KẾT THÚC BỘ LỌC BẢO VỆ


// --- Code router gốc của bạn ---
require_once dirname(__DIR__) . '/vendor/autoload.php';

$routes = [
    'management'    => 'ManagementController',
    'user'          => 'UserController',
    'manageEmployee' => 'EmployeeController',
    'reports'       => 'ReportController',
    'suppliers'     => 'SupplierController',
    'invoice'       => 'InvoiceController',
    'invoiceOutput' => 'InvoiceOutputController',
    'expenses'      => 'MaterialController', 
    'login'         => 'LoginController', 
];

if (!isset($routes[$page])) {
    die('<p>Trang không hợp lệ.</p>');
}

$controllerName = $routes[$page];
$controllerPath = dirname(__DIR__) . "/controllers/$controllerName.php";

if (!file_exists($controllerPath)) {
    die("<p>Controller file $controllerName.php không tồn tại.</p>");
}

require_once $controllerPath;

if (!class_exists($controllerName)) {
    die("<p>Class $controllerName không tồn tại.</p>");
}

$controller = new $controllerName();

if (!method_exists($controller, $action)) {
    die("<p>Phương thức $action không tồn tại trong $controllerName.</p>");
}

$controller->$action();