const apiUrl = '/btaplon/api/bill/index.php';

function loadBills() {
    fetch(apiUrl)
        .then(res => {
            if (!res.ok) throw new Error('HTTP lỗi: ' + res.status);
            return res.json();
        })
        .then(data => {
            console.log('Dữ liệu nhận:', data);
            renderBillsTable(data);
        })
        .catch(err => {
            console.error('Lỗi:', err);
            alert('Không thể tải dữ liệu hóa đơn: ' + err.message);
        });
}

function renderBillsTable(data) {
    const tbody = document.getElementById('billsTableBody');
    tbody.innerHTML = '';

    if (!Array.isArray(data) || data.length === 0) {
        tbody.innerHTML = `<tr><td colspan="5" class="text-center">Không có dữ liệu</td></tr>`;
        return;
    }

    data.forEach((bill, index) => {
    const row = document.createElement('tr');
    row.innerHTML = `
        <td>${index + 1}</td>
        <td>${bill.id_invoice}</td>
        <td>${Number(bill.total).toLocaleString('vi-VN')}</td>
        <td>${bill.date}</td>
        <td><a href="/btaplon/public/views/detail_invoice.html?id=${bill.id_invoice}" class="btn btn-primary btn-sm">Xem hóa đơn</a></td>
    `;
    tbody.appendChild(row);
});

}

window.onload = () => loadBills();
