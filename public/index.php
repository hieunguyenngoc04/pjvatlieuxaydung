<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once dirname(__DIR__) . '/vendor/autoload.php';   // nếu dùng Composer
$BASE_PATH = dirname(__DIR__);

// --- BỘ NÃO LỌC LOGIC ---
// 1. Khởi động Session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 2. Quyết định trang mặc định
$default_page = 'management'; // Trang chủ MẶC ĐỊNH sau khi đăng nhập
if (!isset($_SESSION['user_id'])) {
    $default_page = 'login'; // Trang MẶC ĐỊNH nếu chưa đăng nhập
}

// 3. Lấy trang hiện tại
$page = $_GET['page'] ?? $default_page;

// 4. Quyết định xem có hiển thị layout (khung sườn) không
if ($page == 'login') {
    // Nếu là trang login, CHỈ chạy router (để gọi LoginController)
    // và không làm gì thêm.
    include $BASE_PATH . '/core/router.php';
} else {
    // Nếu là bất kỳ trang nào khác, mới hiển thị layout đầy đủ
?>
    <!DOCTYPE html>
    <html lang="vi">
    <head>
        <meta charset="UTF-8">
        <title>Quản lý vật liệu</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="/assets/css/style.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
        <style>
            #main-content{padding:20px;background:#fdf4ff}
            li{border-radius:10px} li:hover{background:#fbc531}
            .Sidebar{background:#192a56}
            img{width:100px;height:100px;margin-left:60px;margin-bottom:40px;border-radius:50px}
            i{margin-right:10px}
        </style>
    </head>
    <body>
    <div class="d-flex">
        <div class="Sidebar text-white p-3 vh-100" style="width:300px">
            <?php include $BASE_PATH . '/views/layout/sidebar.php'; ?>
        </div>

        <div id="main-content" class="container-fluid">
            <?php include $BASE_PATH . '/core/router.php'; ?>
        </div>
    </div>
    <script>
    function confirmLogout(){return confirm("Bạn có chắc chắn muốn thoát?");}
    </script>
    </body>
    </html>
<?php
} // Kết thúc của 'else'
?>