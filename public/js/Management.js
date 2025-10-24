function loadClients(query = '') {
    const url = '/btaplon/api/clients/index.php' + (query ? '?q=' + encodeURIComponent(query) : '');
    fetch(url)
        .then(response => {
            if (!response.ok) {
                throw new Error('Lỗi khi gọi API: ' + response.status);
            }
            return response.json();
        })
        .then(data => {
            console.log('Dữ liệu nhận được:', data); // kiểm tra dữ liệu
            const tbody = document.getElementById('clientTableBody');
            tbody.innerHTML = ''; // reset bảng trước khi render

            if (!data || data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" class="text-center">Không tìm thấy kết quả phù hợp.</td></tr>';
                return;
            }

            let html = '';
            data.forEach(client => {
                html += `
                    <tr>
                        <td>${client.id_kh}</td>
                        <td>${client.name}</td>
                        <td>${client.ns}</td>
                        <td>${client.gt}</td>
                        <td>${client.address}</td>
                        <td>${client.sdt}</td>
                        <td>
                            <a href="views/updateClient.html?id=${client.id_kh}" class="btn btn-warning btn-sm">✏️</a>
                            <button onclick="deleteClient(${client.id_kh})" class="btn btn-danger btn-sm">❌</button>
                        </td>
                    </tr>
                `;
            });
            tbody.innerHTML = html;
        })
        .catch(error => {
            console.error('Lỗi khi tải dữ liệu:', error);
            const tbody = document.getElementById('clientTableBody');
            tbody.innerHTML = '<tr><td colspan="7" class="text-center text-danger">Lỗi khi tải dữ liệu</td></tr>';
        });
}

// Hàm xóa khách hàng
function deleteClient(id) {
    if (!confirm("Bạn có chắc chắn muốn xóa không?")) return;

    fetch(`/api/clients/index.php?id=${id}`, { method: 'DELETE' })
        .then(response => {
            if (!response.ok) throw new Error('Xóa không thành công');
            alert('Xóa thành công!');
            loadClients();
        })
        .catch(error => {
            alert('Lỗi khi xóa: ' + error.message);
        });
}

// Bắt sự kiện tìm kiếm
document.getElementById('searchForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const query = this.search.value.trim();
    loadClients(query);
});

// Tải dữ liệu khi trang được load
window.addEventListener('load', () => loadClients());
