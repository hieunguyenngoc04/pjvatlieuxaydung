function loadEmployees(search = '') {
  const url = search ? `/btaplon/api/employee/index.php?search=${encodeURIComponent(search)}` : '/btaplon/api/employee/index.php';
  fetch(url)
    .then(res => res.json())
    .then(data => renderTable(data))
    .catch(err => console.error('Lỗi tải nhân viên:', err));
}

function searchEmployees() {
  const search = document.getElementById('searchInput').value.trim();
  loadEmployees(search);
}

function renderTable(data) {
  const tbody = document.getElementById('employeeTableBody');
  tbody.innerHTML = '';
  
  if (data.length === 0) {
    // Sửa colspan từ 6 xuống 5
    tbody.innerHTML = '<tr><td colspan="5">Không tìm thấy kết quả phù hợp.</td></tr>'; 
    return;
  }

  data.forEach(emp => {
    // Xóa cột Tùy chỉnh (cột cuối)
    const row = `
      <tr>
        <td>${emp.id}</td>
        <td>${emp.name}</td>
        <td>${emp.email}</td>
        <td>${emp.sdt}</td>
        <td>${emp.address}</td>
        </tr>
    `;
    tbody.innerHTML += row;
  });
}

// Tải mặc định khi vào trang
window.onload = () => loadEmployees();