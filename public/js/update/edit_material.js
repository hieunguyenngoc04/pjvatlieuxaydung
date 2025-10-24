document.addEventListener('DOMContentLoaded', () => {
  const id = new URLSearchParams(window.location.search).get('id');
  if (!id) {
    alert("Thiếu ID sản phẩm!");
    return;
  }

  // Gọi API để load thông tin sản phẩm
  fetch(`/btaplon/api/material/index.php?id=${id}`)
    .then(res => res.json())
    .then(product => {
      if (product.error) throw new Error(product.error);

      document.getElementById('productId').value = product.id;
      document.getElementById('name').value = product.name;
      document.getElementById('type').value = product.type;
      document.getElementById('price').value = product.price;
      document.getElementById('discount').value = product.discount;
      document.getElementById('quantity').value = product.quantity;
      document.getElementById('status').value = product.status;
    })
    .catch(err => {
      console.error('Lỗi khi tải sản phẩm:', err);
      alert("Không thể tải dữ liệu sản phẩm.");
    });
});

// Gửi dữ liệu cập nhật qua API
document.getElementById('updateProductForm').addEventListener('submit', function (e) {
  e.preventDefault();

  const id = document.getElementById('productId').value;
  const data = {
    name: document.getElementById('name').value,
    type: document.getElementById('type').value,
    price: parseFloat(document.getElementById('price').value),
    discount: parseFloat(document.getElementById('discount').value),
    quantity: parseInt(document.getElementById('quantity').value),
    status: document.getElementById('status').value
  };

  fetch(`/btaplon/api/material/index.php?id=${id}`, {
    method: 'PUT',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify(data)
  })
    .then(res => res.json())
    .then(response => {
      if (response.success) {
        alert("Cập nhật thành công!");
        window.location.href = '/btaplon/public/index.php?page=expenses';
      } else {
        throw new Error(response.error || 'Lỗi không rõ');
      }
    })
    .catch(err => {
      console.error('Lỗi cập nhật:', err);
      alert("Lỗi khi cập nhật sản phẩm.");
    });
});
