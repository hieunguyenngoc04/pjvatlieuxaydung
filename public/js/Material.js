function loadInventory(search = '') {
  const url = search 
      ? `/btaplon/api/material/index.php?search=${encodeURIComponent(search)}`
      : `/btaplon/api/material/index.php`;

  fetch(url)
      .then(res => res.json())
      .then(data => renderInventoryTable(data))
      .catch(err => {
          console.error('Lỗi tải dữ liệu:', err);
          alert('Không thể tải dữ liệu vật liệu.');
      });
}

function renderInventoryTable(data) {
  const tbody = document.getElementById('inventoryTableBody');
  tbody.innerHTML = '';

  if (!Array.isArray(data) || data.length === 0) {
      tbody.innerHTML = '<tr><td colspan="9">Không có dữ liệu phù hợp</td></tr>';
      return;
  }

  data.forEach(item => {
      const row = document.createElement('tr');
      row.innerHTML = `
          <td>${item.id}</td>
          <td>${item.name}</td>
          <td>${item.type}</td>
          <td>${item.price}</td>
          <td>${item.discount}</td>
          <td><img src="/btaplon/image/${item.image}" style="width:100px;"></td>
          <td>${item.quantity}</td>
          <td>${item.status}</td>
          <td>
              <a href="/btaplon/public/views/update/update_material.html?id=${item.id}" class="btn btn-warning btn-sm">✏️</a>
              <button onclick="deleteProduct(${item.id})" class="btn btn-danger btn-sm">❌</button>
          </td>
      `;
      tbody.appendChild(row);
  });
}

function deleteProduct(id) {
  if (!confirm("Bạn có chắc chắn muốn xóa không?")) return;

  fetch(`/btaplon/api/material/index.php?id=${id}`, {
      method: 'DELETE'
  })
  .then(res => res.json())
  .then(response => {
      if (response.success) {
          alert('Đã xóa sản phẩm');
          loadInventory();
      } else {
          alert('Lỗi khi xóa: ' + (response.error || 'Không rõ'));
      }
  })
  .catch(err => {
      console.error('Lỗi khi xóa:', err);
      alert('Không thể xóa sản phẩm.');
  });
}

window.onload = () => loadInventory();
