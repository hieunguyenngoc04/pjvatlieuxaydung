const apiUrl = '/btaplon/api/supplier/index.php';

function loadSuppliers(search = '') {
    const url = search ? `${apiUrl}?search=${encodeURIComponent(search)}` : apiUrl;

    fetch(url)
        .then(res => res.json())
        .then(data => renderSupplierTable(data))
        .catch(() => alert('Không thể tải dữ liệu nhà cung cấp'));
}

function renderSupplierTable(data) {
    const tbody = document.getElementById('supplierTableBody');
    tbody.innerHTML = '';

    if (!Array.isArray(data) || data.length === 0) {
        tbody.innerHTML = `<tr><td colspan="6" class="text-center">Không có dữ liệu phù hợp</td></tr>`;
        return;
    }

    data.forEach(item => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${item.id}</td>
            <td>${item.donvi}</td>
            <td>${item.address}</td>
            <td>${item.sdt}</td>
            <td>${item.diem}</td>
            <td>
                <a href="views/update/update_supplier.html?id=${item.id}" class="btn btn-warning btn-sm">✏️</a>
                <button class="btn btn-danger btn-sm" onclick="deleteSupplier(${item.id})">❌</button>
            </td>
        `;
        tbody.appendChild(tr);
    });
}

function deleteSupplier(id) {
    if (!confirm('Bạn có chắc chắn muốn xóa không?')) return;

    fetch(`${apiUrl}?id=${id}`, { method: 'DELETE' })
        .then(res => res.json())
        .then(resp => {
            if (resp.success) {
                alert('Đã xóa nhà cung cấp');
                loadSuppliers();
            } else {
                alert('Lỗi xóa: ' + (resp.error || 'Không rõ'));
            }
        })
        .catch(() => alert('Không thể xóa nhà cung cấp'));
}

document.getElementById('searchBtn').addEventListener('click', () => {
    const search = document.getElementById('searchInput').value.trim();
    loadSuppliers(search);
});

document.getElementById('resetBtn').addEventListener('click', () => {
    document.getElementById('searchInput').value = '';
    loadSuppliers();
});

// Load dữ liệu khi trang sẵn sàng
window.onload = () => loadSuppliers();
