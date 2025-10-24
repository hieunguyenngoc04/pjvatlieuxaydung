document.addEventListener('DOMContentLoaded', () => {
  const supplierSelect = document.getElementById('supplier');
  const form = document.getElementById('invoiceForm');
  const message = document.getElementById('message');

  // 1. Load danh sách nhà cung cấp
  fetch('/btaplon/api/supplier/index.php')
    .then(res => res.json())
    .then(data => {
      supplierSelect.innerHTML = '<option value="">Chọn nhà cung cấp</option>';
      data.forEach(supplier => {
        const opt = document.createElement('option');
        opt.value = supplier.id;
        opt.textContent = supplier.donvi;
        supplierSelect.appendChild(opt);
      });
    })
    .catch(() => {
      supplierSelect.innerHTML = '<option value="">Lỗi tải nhà cung cấp</option>';
    });

  // 2. Gửi form
  form.addEventListener('submit', e => {
    e.preventDefault();
    message.innerHTML = '';

    const data = {
      id_supplier: supplierSelect.value,
      total: parseFloat(document.getElementById('total').value),
      date: document.getElementById('date').value
    };

    fetch('/btaplon/api/bill/index.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(data)
    })
      .then(res => res.json())
      .then(res => {
        if (res.success) {
          message.innerHTML = `<div class="alert alert-success">Hóa đơn đã được tạo thành công! <a href="detail_invoice.html?id=${res.id}">Xem chi tiết</a></div>`;
          form.reset();
        } else {
          throw new Error(res.error || 'Có lỗi xảy ra!');
        }
      })
      .catch(err => {
        message.innerHTML = `<div class="alert alert-danger">Lỗi: ${err.message}</div>`;
      });
  });
});
