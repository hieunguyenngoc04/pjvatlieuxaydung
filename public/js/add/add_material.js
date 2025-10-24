document.getElementById('addProductForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);

    fetch('/btaplon/api/material/index.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(response => {
        if (response.error) {
            alert('Lỗi: ' + response.error);
        } else {
            alert(response.message || 'Them san pham thanh cong ');
            form.reset();
        }
    })
    .catch(err => {
        console.error('Lỗi khi gửi yêu cầu:', err);
        alert('Đã xảy ra lỗi khi thêm sản phẩm.');
    });
});
