<?php
$title = 'Chi tiết đơn hàng #' . $order['id'] . ' - Admin';
$pageTitle = 'Chi tiết đơn hàng #' . $order['id'];
$currentPage = 'orders';
include __DIR__ . '/../layouts/header.php';
?>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Sản phẩm trong đơn</h5>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php if ($item['thumbnail']): ?>
                                            <img src="<?= UPLOAD_URL . htmlspecialchars($item['thumbnail']) ?>" 
                                                 alt="<?= htmlspecialchars($item['name']) ?>" 
                                                 style="width: 60px; height: 60px; object-fit: cover; margin-right: 10px;">
                                        <?php endif; ?>
                                        <?= htmlspecialchars($item['name']) ?>
                                    </div>
                                </td>
                                <td><?= number_format($item['price'], 0, ',', '.') ?> đ</td>
                                <td><?= $item['quantity'] ?></td>
                                <td><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?> đ</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end"><strong>Tổng cộng:</strong></td>
                            <td><strong><?= number_format($order['total'], 0, ',', '.') ?> đ</strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Thông tin đơn hàng</h5>
                <p><strong>Khách hàng:</strong><br>
                    <?php if (!empty($order['username'])): ?>
                        <?= htmlspecialchars($order['username']) ?><br>
                        <small><?= htmlspecialchars($order['email'] ?? '') ?></small>
                    <?php else: ?>
                        <span class="text-muted">Khách hàng đã xóa tài khoản</span>
                    <?php endif; ?>
                </p>
                <p><strong>Ngày đặt:</strong><br><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
                <p><strong>Trạng thái:</strong><br>
                    <select class="form-select form-select-sm status-select" data-order-id="<?= $order['id'] ?>">
                        <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Chờ xử lý</option>
                        <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>Đang xử lý</option>
                        <option value="shipping" <?= $order['status'] === 'shipping' ? 'selected' : '' ?>>Đang giao hàng</option>
                        <option value="completed" <?= $order['status'] === 'completed' ? 'selected' : '' ?>>Hoàn thành</option>
                        <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Đã hủy</option>
                    </select>
                </p>
                <p><strong>Địa chỉ giao hàng:</strong><br><?= nl2br(htmlspecialchars($order['address'])) ?></p>
                <?php if ($order['note']): ?>
                    <p><strong>Ghi chú:</strong><br><?= nl2br(htmlspecialchars($order['note'])) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <a href="<?= BASE_URL ?>admin/orders" class="btn btn-secondary">Quay lại</a>
</div>

<script>
document.querySelector('.status-select').addEventListener('change', function() {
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
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>


