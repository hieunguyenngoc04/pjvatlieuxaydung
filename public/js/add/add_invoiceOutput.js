document.addEventListener('DOMContentLoaded', () => {
    const employeeSelect = document.getElementById('employee');
    const productSelect = document.getElementById('product');
    const priceInput = document.getElementById('price');
    const clientSelect = document.getElementById('client'); 
    const quantityInput = document.getElementById('quantity');
    const totalInput = document.getElementById('total');
    const form = document.getElementById('invoiceForm');
    const messageBox = document.getElementById('message');

    fetch('/btaplon/api/employee/index.php')
        .then(res => res.json())
        .then(employees => {
            employeeSelect.innerHTML = `<option value="">Chọn nhân viên</option>` +
                employees.map(e => `<option value="${e.id}">${e.name}</option>`).join('');
        })
        .catch(() => {
            employeeSelect.innerHTML = `<option value="">Không tải được nhân viên</option>`;
        });

    // 🔸 Load danh sách sản phẩm
    fetch('/btaplon/api/material/index.php') // có thể đổi thành inventory nếu cần
        .then(res => res.json())
        .then(products => {
            productSelect.innerHTML = `<option value="">Chọn sản phẩm</option>` +
                products.map(p => 
                    `<option value="${p.id}" data-price="${p.price}">${p.name} - ${p.price} VNĐ</option>`
                ).join('');
        })
        .catch(() => {
            productSelect.innerHTML = `<option value="">Không tải được sản phẩm</option>`;
        });

    // 💬 🔸 Load danh sách khách hàng
    fetch('/btaplon/api/clients/index.php')
        .then(res => res.json())
        .then(clients => {
            clientSelect.innerHTML = `<option value="">Chọn khách hàng</option>` +
                clients.map(c => `<option value="${c.id_kh}">${c.name}</option>`).join('');
        })
        .catch(() => {
            clientSelect.innerHTML = `<option value="">Không tải được khách hàng</option>`;
        });

    // 🔸 Cập nhật giá khi chọn sản phẩm
    productSelect.addEventListener('change', () => {
        const price = productSelect.selectedOptions[0]?.getAttribute('data-price') || 0;
        priceInput.value = price;
        updateTotal();
    });

    // 🔸 Tính tổng tiền khi thay đổi số lượng
    quantityInput.addEventListener('input', updateTotal);
    function updateTotal() {
        const price = parseFloat(priceInput.value) || 0;
        const quantity = parseInt(quantityInput.value) || 0;
        totalInput.value = (price * quantity).toFixed(2);
    }

    // 🔸 Gửi form tạo hóa đơn
    form.addEventListener('submit', e => {
        e.preventDefault();

        // Kiểm tra dữ liệu
        if (!employeeSelect.value || !productSelect.value || !clientSelect.value) {
            messageBox.innerHTML = `<div class="alert alert-warning">Vui lòng chọn đầy đủ nhân viên, sản phẩm và khách hàng!</div>`;
            return;
        }

        const data = {
            employee_id: employeeSelect.value,
            product_id: productSelect.value,
            makh: clientSelect.value, 
            quantity: parseInt(quantityInput.value),
            date: document.getElementById('date').value,
            total: parseFloat(totalInput.value)
        };

        fetch('/btaplon/api/bill_export/index.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(res => {
            if (res.success) {
                messageBox.innerHTML = `<div class="alert alert-success"> Tạo hóa đơn thành công!</div>`;
                form.reset();
            } else {
                messageBox.innerHTML = `<div class="alert alert-danger"> Lỗi tạo hóa đơn: ${res.error || ''}</div>`;
            }
        })
        .catch(err => {
            messageBox.innerHTML = `<div class="alert alert-danger">Lỗi gửi dữ liệu: ${err.message}</div>`;
        });
    });
});
