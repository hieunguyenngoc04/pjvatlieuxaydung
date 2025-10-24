document.addEventListener('DOMContentLoaded', () => {
  const params = new URLSearchParams(window.location.search);
  const id = params.get('id');

  console.log('ID lấy từ URL:', id);

  if (!id) {
    alert('Thiếu ID hóa đơn!');
    return;
  }

  fetch(`/btaplon/api/bill/index.php?id=${encodeURIComponent(id)}`)
    .then(res => {
      console.log('Fetch status:', res.status);
      return res.json();
    })
    .then(data => {
      console.log('Dữ liệu API trả về:', data);
      if (!Array.isArray(data) || data.length === 0) {
        alert('Không tìm thấy hóa đơn');
        return;
      }

      const invoice = data[0];

      console.log('Thông tin hóa đơn:', invoice);

      document.getElementById('id_invoice').textContent = invoice.id_invoice;
      document.getElementById('donvi').textContent = invoice.donvi;
      document.getElementById('total').textContent = Number(invoice.total).toLocaleString('vi-VN') + ' VNĐ';
      document.getElementById('date').textContent = invoice.date;
    })
    .catch(err => {
      alert('Lỗi tải dữ liệu: ' + err.message);
      console.error(err);
    });
});
