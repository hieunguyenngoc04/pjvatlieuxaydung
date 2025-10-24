 // Lấy ID từ URL
  const urlParams = new URLSearchParams(window.location.search);
const clientId = urlParams.get('id');

if (!clientId) {
  alert('Không tìm thấy ID khách hàng!');
  window.location.href = 'Management.html';
}

fetch(`/btaplon/api/clients/index.php?id=${clientId}`)
  .then(response => {
    if (!response.ok) throw new Error('Không tìm thấy khách hàng');
    return response.json();
  })
  .then(data => {
    if (data) {
      document.getElementById('id_kh').value = data.id_kh;
      document.getElementById('name').value = data.name;
      document.getElementById('ns').value = data.ns;
      document.getElementById('gt').value = data.gt;
      document.getElementById('address').value = data.address;
      document.getElementById('sdt').value = data.sdt;
    } else {
      alert('Không tìm thấy khách hàng!');
      window.location.href = 'Management.html';
    }
  })
  .catch(error => {
    alert(error.message);
    window.location.href = 'Management.html';
  });

    // Gửi yêu cầu cập nhật
document.getElementById('updateClientForm').addEventListener('submit', function(e) {
  e.preventDefault();

  const id_kh = document.getElementById('id_kh').value;
  const data = {
    name: document.getElementById('name').value.trim(),
    ns: document.getElementById('ns').value,
    gt: document.getElementById('gt').value,
    address: document.getElementById('address').value.trim(),
    sdt: document.getElementById('sdt').value.trim()
  };

  fetch(`/btaplon/api/clients/index.php?id=${encodeURIComponent(id_kh)}`, {
    method: 'PUT',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data)
  })
  .then(response => response.json())
  .then(result => {
    if (result.success) {
      alert('Cập nhật thành công!');
      window.location.href = 'Management.html';
    } else {
      alert('Cập nhật thất bại: ' + (result.message || 'Lỗi không rõ'));
    }
  })
  .catch(error => {
    console.error('Lỗi:', error);
    alert('Đã xảy ra lỗi khi cập nhật');
  });
});

 