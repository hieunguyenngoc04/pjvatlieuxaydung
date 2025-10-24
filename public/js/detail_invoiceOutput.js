document.addEventListener('DOMContentLoaded', () => {
  const params = new URLSearchParams(window.location.search);
  const id = params.get('id');

  const invoiceDetails = document.getElementById('invoiceDetails');
  const errorBox = document.getElementById('error');

  function showError(message) {
    errorBox.classList.remove('d-none');
    errorBox.textContent = message;
    invoiceDetails.classList.add('d-none');
  }

  if (!id) {
    showError('Thiếu ID hóa đơn!');
    return;
  }

  fetch(`/btaplon/api/bill_export/index.php?id=${encodeURIComponent(id)}`)
    .then(res => {
      if (!res.ok) throw new Error(`Lỗi: ${res.status}`);
      return res.json();
    })
    .then(data => {
      console.log("Dữ liệu nhận được:", data);

      if (data.error) {
        showError(data.error);
        return;
      }

      // Dữ liệu là object, không phải array
      const bill = data;

      document.getElementById('product_name').textContent = bill.product_name ?? '';
      document.getElementById('employee_name').textContent = bill.employee_name ?? '';
      document.getElementById('client_name').textContent = bill.client_name ?? '';
      document.getElementById('quantity').textContent = bill.quantity ?? '';
      document.getElementById('total').textContent = bill.total 
        ? Number(bill.total).toLocaleString('vi-VN') + ' VND' 
        : '';
      document.getElementById('date_bill').textContent = bill.date_bill ?? '';

      errorBox.classList.add('d-none');
      invoiceDetails.classList.remove('d-none');
    })
    .catch(err => {
      showError('Lỗi tải dữ liệu: ' + err.message);
      console.error(err);
    });
});
