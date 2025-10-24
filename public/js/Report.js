document.getElementById('filterForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const start = document.getElementById('startDate').value;
    const end = document.getElementById('endDate').value;

    fetch(`/btaplon/api/report/index.php?start_date=${start}&end_date=${end}`)
        .then(res => res.json())
        .then(data => {
            const tbody = document.getElementById('reportBody');
            tbody.innerHTML = '';

            if (data.bills && data.bills.length > 0) {
                data.bills.forEach((bill, index) => {
                    const row = `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${new Date(bill.date_bill).toLocaleDateString('vi-VN')}</td>
                            <td>${Number(bill.total).toLocaleString('vi-VN')} VND</td>
                        </tr>
                    `;
                    tbody.innerHTML += row;
                });

                document.getElementById('totalAmount').textContent =
                    `Tổng Chi Tiêu: ${Number(data.totalAmount).toLocaleString('vi-VN')} VND`;
                document.getElementById('totalAmount').classList.remove('d-none');
            } else {
                tbody.innerHTML = '<tr><td colspan="3" class="text-center">Không có dữ liệu trong khoảng thời gian đã chọn.</td></tr>';
                document.getElementById('totalAmount').classList.add('d-none');
            }
        })
        .catch(err => {
            console.error('Lỗi:', err);
            alert('Đã xảy ra lỗi khi tải dữ liệu.');
        });
});
