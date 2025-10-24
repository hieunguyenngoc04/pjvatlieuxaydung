document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('loginForm');
  const errorBox = document.getElementById('error');
  
  // Lấy các ô input
  const emailInput = document.getElementById('user');
  const passwordInput = document.getElementById('password');

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    errorBox.textContent = ''; // Xóa lỗi cũ

    // === BẮT ĐẦU KIỂM TRA VALIDATION ===

    const email = emailInput.value;
    const password = passwordInput.value;

    // 1. Kiểm tra định dạng Email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; // Regex đơn giản
    if (!emailRegex.test(email)) {
        errorBox.style.color = 'red';
        errorBox.textContent = 'Định dạng email không hợp lệ.';
        return; // Dừng lại, không gửi
    }

    // 2. KIỂM TRA ĐỘ DÀI MẬT KHẨU (ĐÃ KÍCH HOẠT)
    // Code này sẽ chạy như bạn yêu cầu.
    if (password.length < 6) { 
        errorBox.style.color = 'red';
        errorBox.textContent = 'Mật khẩu phải có ít nhất 6 ký tự.';
        return; // Dừng lại, không gửi
    }

    // === KẾT THÚC KIỂM TRA VALIDATION ===


    // Nếu tất cả kiểm tra đều qua, mới tạo data và gửi đi
    const data = {
      user: email,
      password: password
    };

    try {
      const res = await fetch('/btaplon/public/index.php?page=login&action=login', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
      });

      const result = await res.json();

      if (result.success) {
        errorBox.style.color = 'green';
        errorBox.textContent = 'Đăng Nhập Thành Công';
        setTimeout(() => {
          window.location.href = '/btaplon/public/index.php';
        }, 1000);
      } else {
        errorBox.style.color = 'red';
        errorBox.textContent = result.error || 'Đăng nhập thất bại';
      }

    } catch (err) {
      errorBox.textContent = 'Lỗi kết nối đến server';
    }
  });
});