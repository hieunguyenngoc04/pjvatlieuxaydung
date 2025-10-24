// === HÀM VALIDATION (Chuyển từ Quản lý Tài khoản sang) ===
function validateUserData(email, sdt) {
    // 1. Kiểm tra Định dạng Email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        return "Định dạng Email không hợp lệ. Vui lòng nhập đúng format (ví dụ: a@b.com).";
    }
    
    // 2. SĐT phải bắt đầu bằng 0 và có tổng cộng 10-11 chữ số
    const sdtRegex = /^0\d{9,10}$/; 
    if (!sdtRegex.test(sdt)) {
        return "Số điện thoại không hợp lệ. SĐT phải bắt đầu bằng số 0 và có tổng cộng 10-11 chữ số.";
    }
    
    return null; // Dữ liệu hợp lệ
}
// === KẾT THÚC HÀM VALIDATION ===


document.addEventListener("DOMContentLoaded", function () {
    const urlParams = new URLSearchParams(window.location.search);
    const userId = urlParams.get("id");
    
    // Tạo hộp cảnh báo (Giả định form HTML có thẻ <div id="alert-box">)
    const container = document.querySelector('.container.mt-5');
    let alertBox = document.getElementById('alert-box');
    
    // Kiểm tra và tạo hộp alert nếu nó chưa có trong HTML (để code không bị lỗi)
    if (!alertBox) {
        alertBox = document.createElement('div');
        alertBox.id = 'alert-box';
        container.prepend(alertBox);
    }
    alertBox.innerHTML = '';


    if (!userId) {
        alertBox.innerHTML = `<div class="alert alert-danger">ID nhân viên không hợp lệ!</div>`;
        return;
    }

    // Load dữ liệu người dùng (API gọi từ EmployeeController)
    fetch(`/btaplon/api/employee/index.php?id=${userId}`)
        .then(res => res.json())
        .then(user => {
            document.getElementById("name").value = user.name;
            document.getElementById("email").value = user.email;
            document.getElementById("sdt").value = user.sdt;
            document.getElementById("address").value = user.address;
        })
        .catch(err => {
            alertBox.innerHTML = `<div class="alert alert-danger">Lỗi khi tải thông tin nhân viên!</div>`;
            console.error(err);
        });

    // Xử lý cập nhật khi submit form
    document.getElementById("editUserForm").addEventListener("submit", function (e) {
        e.preventDefault();
        
        const email = document.getElementById("email").value.trim();
        const sdt = document.getElementById("sdt").value.trim();
        
        alertBox.innerHTML = ''; // Xóa lỗi cũ
        
        // === GỌI VALIDATION TRƯỚC KHI GỬI AJAX ===
        const validationError = validateUserData(email, sdt);
        if (validationError) {
            alertBox.innerHTML = `<div class="alert alert-danger">${validationError}</div>`;
            return; // Dừng tại đây nếu có lỗi
        }
        // ==========================================

        const data = {
            id: userId, // Dùng ID lấy từ URL
            name: document.getElementById("name").value,
            email: email,
            sdt: sdt,
            address: document.getElementById("address").value
            // Lưu ý: Form này không có trường 'rule' (Quyền)
        };

        // API Controller xử lý (PUT method)
        fetch(`/btaplon/public/index.php?page=manageEmployee&action=updateEmployee&id=${userId}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(response => {
            if (response.success) {
                alert("Cập nhật thành công!");
                window.location.href = '/btaplon/public/index.php?page=manageEmployee';
            } else {
                // Hiển thị lỗi từ Controller API (PHP Server-Side Validation)
                alertBox.innerHTML =
                    `<div class="alert alert-danger">Cập nhật thất bại! Lỗi server: ${response.message || 'Lỗi không rõ'}</div>`;
            }
        })
        .catch(err => {
             alertBox.innerHTML = `<div class="alert alert-danger">Lỗi kết nối hoặc gửi yêu cầu.</div>`;
        });
    });
});