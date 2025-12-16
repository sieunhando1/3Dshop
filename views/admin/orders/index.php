<?php
$title = 'Quản lý đơn hàng - Admin';
$pageTitle = 'Quản lý đơn hàng';
$currentPage = 'orders';
include __DIR__ . '/../layouts/header.php';
?>

<div class="mb-3">
    <form method="GET" action="<?= BASE_URL ?>admin/orders" class="d-inline">
        <label>Lọc theo trạng thái:</label>
        <select name="status" class="form-select d-inline-block" style="width: 200px;" onchange="this.form.submit()">
            <option value="">Tất cả</option>
            <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Chờ xử lý</option>
            <option value="processing" <?= $status === 'processing' ? 'selected' : '' ?>>Đang xử lý</option>
            <option value="shipping" <?= $status === 'shipping' ? 'selected' : '' ?>>Đang giao hàng</option>
            <option value="completed" <?= $status === 'completed' ? 'selected' : '' ?>>Hoàn thành</option>
            <option value="cancelled" <?= $status === 'cancelled' ? 'selected' : '' ?>>Đã hủy</option>
        </select>
    </form>
</div>

<div class="table-responsive">
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>Mã đơn</th>
                <th>Khách hàng</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Ngày đặt</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($orders)): ?>
                <tr>
                    <td colspan="6" class="text-center">Không có đơn hàng nào.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?= $order['id'] ?></td>
                        <td><?= htmlspecialchars($order['username']) ?><br><small class="text-muted"><?= htmlspecialchars($order['email']) ?></small></td>
                        <td><?= number_format($order['total'], 0, ',', '.') ?> đ</td>
                        <td>
                            <select class="form-select form-select-sm status-select" data-order-id="<?= $order['id'] ?>">
                                <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Chờ xử lý</option>
                                <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>Đang xử lý</option>
                                <option value="shipping" <?= $order['status'] === 'shipping' ? 'selected' : '' ?>>Đang giao hàng</option>
                                <option value="completed" <?= $order['status'] === 'completed' ? 'selected' : '' ?>>Hoàn thành</option>
                                <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Đã hủy</option>
                            </select>
                        </td>
                        <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>admin/orders/detail/<?= $order['id'] ?>" class="btn btn-sm btn-primary">Xem chi tiết</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if ($totalPages > 1): ?>
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center">
            <?php if ($currentPage > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="<?= BASE_URL ?>admin/orders?page=<?= $currentPage - 1 ?><?= $status ? '&status=' . urlencode($status) : '' ?>">Trước</a>
                </li>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                    <a class="page-link" href="<?= BASE_URL ?>admin/orders?page=<?= $i ?><?= $status ? '&status=' . urlencode($status) : '' ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
            
            <?php if ($currentPage < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link" href="<?= BASE_URL ?>admin/orders?page=<?= $currentPage + 1 ?><?= $status ? '&status=' . urlencode($status) : '' ?>">Sau</a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
<?php endif; ?>

<script>
document.querySelectorAll('.status-select').forEach(select => {
    select.addEventListener('change', function() {
        const orderId = this.dataset.orderId;
        const status = this.value;
        
        fetch('<?= BASE_URL ?>admin/orders/update-status', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'order_id=' + orderId + '&status=' + status
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Cập nhật trạng thái thành công!');
            } else {
                alert(data.message || 'Cập nhật thất bại');
                location.reload();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Có lỗi xảy ra');
            location.reload();
        });
    });
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>







