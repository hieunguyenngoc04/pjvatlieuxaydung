const baseUrl = '/btaplon/api/account/index.php';  // URL này không còn dùng cho tải data, nhưng vẫn giữ để tránh lỗi tham chiếu

function loadUsers() {
  // LƯU Ý: Load dữ liệu phải gọi qua Router để đảm bảo Bảo mật và MVC
  fetch('/btaplon/public/index.php?page=user&action=getUsers') 
    .then(res => res.json())
    .then(data => {
      console.log('Data nhận được:', data);
      renderUsers(data);
    })
    .catch(err => console.error('Lỗi:', err));
}


function searchUsers() {
  const q = document.getElementById('search').value.trim();
  // LƯU Ý: Tìm kiếm cũng phải gọi qua Router
  fetch(`/btaplon/public/index.php?page=user&action=getUsers&q=${encodeURIComponent(q)}`)
    .then(res => res.json())
    .then(data => renderUsers(data))
    .catch(err => console.error('Lỗi tìm kiếm:', err));
}

function renderUsers(data) {
  const tbody = document.getElementById('userTableBody');
  tbody.innerHTML = '';
  if (!data.length) {
    // Sửa colspan từ 8 xuống 7 nếu không còn cột password
    tbody.innerHTML = '<tr><td colspan="7">Không có dữ liệu</td></tr>'; 
    return;
  }
  data.forEach(user => {
    // Giả sử bảng hiển thị 7 cột dữ liệu + 1 cột hành động = 8 cột
    tbody.innerHTML += `
      <tr>
        <td>${user.id}</td>
        <td>${user.name}</td>
        <td>${user.email}</td>
        <td>${user.password}</td> 
        <td>${user.sdt}</td>
        <td>${user.address}</td>
        <td>${user.rule}</td>
        <td>
        <a href="views/update/edit_user.html?id=${user.id}" class="btn btn-warning btn-sm">✏️</a>
        </td>
      </tr>
    `;
  });
}



// Bắt sự kiện tìm kiếm
document.getElementById('searchForm').addEventListener('submit', function(e) {
    e.preventDefault();
    searchUsers();
});

// Load mặc định
window.onload = loadUsers;