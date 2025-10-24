document.getElementById('addClientForm').addEventListener('submit', function(e) {
  e.preventDefault();

  const name = document.getElementById('name').value.trim();
  const ns = document.getElementById('ns').value;
  const gt = document.getElementById('gt').value;
  const address = document.getElementById('address').value.trim();
  const sdt = document.getElementById('sdt').value.trim();

  // Kiểm tra tên: chỉ được chứa chữ cái (có dấu) và khoảng trắng
  const nameRegex = /^[A-Za-zÀ-ỹ\s]+$/;
  if (!nameRegex.test(name)) {
    alert(" Tên chỉ được chứa chữ cái (không chứa số hoặc ký tự đặc biệt)!");
    document.getElementById('name').focus();
    return;
  }

  //  Kiểm tra số điện thoại: chỉ được 10 chữ số
  const phoneRegex = /^[0-9]{10}$/;
  if (!phoneRegex.test(sdt)) {
    alert(" Số điện thoại phải gồm đúng 10 chữ số!");
    document.getElementById('sdt').focus();
    return;
  }

  const data = { name, ns, gt, address, sdt };

  fetch('/btaplon/api/clients/index.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data)
  })
  .then(response => response.json())
  .then(result => {
    if (result.success) {
      alert(' Thêm thành công!');
      window.location.href = '/btaplon/public/index.php?page=management';
    } else {
      alert(' Thêm thất bại: ' + (result.message || 'Lỗi không rõ'));
    }
  })
  .catch(error => {
    console.error('Lỗi:', error);
    alert(' Đã xảy ra lỗi khi thêm!');
  });
});
