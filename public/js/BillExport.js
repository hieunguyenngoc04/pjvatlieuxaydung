const apiUrl = '/btaplontrangsua/api/bill_export/index.php';

function loadBillExports() {
    fetch(apiUrl)
        .then(res => res.json())
        .then(data => renderBillExports(data))
        .catch(() => alert('Không thể tải dữ liệu hóa đơn xuất'));
}

function renderBillExports(data) {
    const tbody = document.getElementById('billExportTableBody');
    tbody.innerHTML = '';

    if (!Array.isArray(data) || data.length === 0) {
        tbody.innerHTML = `<tr><td colspan="8" class="text-center">Không có dữ liệu</td></tr>`;
        return;
    }

    data.forEach((bill, index) => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${index + 1}</td>
            <td>${bill.id_bill}</td>
            <td>${bill.product_id}</td>
            <td>${bill.employee_id}</td>
             <td>${bill.makh}</td>
            <td>${bill.date_bill}</td>
            <td>${bill.quantity}</td>
            <td>${Number(bill.total).toLocaleString('vi-VN')}</td>
             <td><a href="/btaplon/public/views/detail_invoiceOutput.html?id=${bill.id_bill}" class="btn btn-primary btn-sm">Xem hóa đơn</a></td>
        `;
        tbody.appendChild(row);
    });
}

window.onload = () => loadBillExports();
