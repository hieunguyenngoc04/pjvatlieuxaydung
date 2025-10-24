function deleteClient(id) {
    if (!confirm("Bạn có chắc chắn muốn xóa không?")) return;

    fetch(`/btaplon/api/clients/index.php?id=${id}`, { method: 'DELETE' })
        .then(response => {
            if (!response.ok) throw new Error('Xóa không thành công');
            return response.json(); // cần parse json để lấy data.success
        })
        .then(data => {
            if (data.success) {
                alert('Xóa thành công!');
                loadClients();
            } else {
                alert('Xóa thất bại: ' + (data.message || 'Lỗi không rõ'));
            }
        })
        .catch(error => {
            alert('Lỗi khi xóa: ' + error.message);
        });
}
