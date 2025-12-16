<?php
$title = 'Chi tiết đơn hàng #' . $order['id'] . ' - 3D Shop';
include __DIR__ . '/../layouts/header.php';
?>

<section class="content">
    <section class="grid" style="padding: 20px 0;">
        <h2 class="mb-4">Chi tiết đơn hàng #<?= $order['id'] ?></h2>
        
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Sản phẩm</h5>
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
                        <p><strong>Ngày đặt:</strong><br><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
                        <p><strong>Trạng thái:</strong><br>
                            <?php
                            $statusLabels = [
                                'pending' => ['label' => 'Chờ xử lý', 'class' => 'warning'],
                                'processing' => ['label' => 'Đang xử lý', 'class' => 'info'],
                                'shipping' => ['label' => 'Đang giao hàng', 'class' => 'primary'],
                                'completed' => ['label' => 'Hoàn thành', 'class' => 'success'],
                                'cancelled' => ['label' => 'Đã hủy', 'class' => 'danger']
                            ];
                            $status = $statusLabels[$order['status']] ?? ['label' => $order['status'], 'class' => 'secondary'];
                            ?>
                            <span class="badge bg-<?= $status['class'] ?>"><?= $status['label'] ?></span>
                        </p>
                        <p><strong>Địa chỉ giao hàng:</strong><br><?= nl2br(htmlspecialchars($order['address'])) ?></p>
                        <?php if ($order['note']): ?>
                            <p><strong>Ghi chú:</strong><br><?= nl2br(htmlspecialchars($order['note'])) ?></p>
                        <?php endif; ?>
                        
                        <?php if ($order['status'] === 'shipping'): ?>
                            <div class="mt-3">
                                <button class="btn btn-success w-100" onclick="confirmReceived(<?= $order['id'] ?>)">
                                    <i class="fas fa-check-circle"></i> Xác nhận đã nhận hàng
                                </button>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($order['status'] === 'completed'): ?>
                            <div class="alert alert-success mt-3">
                                <i class="fas fa-check-circle"></i> Đơn hàng đã hoàn thành
                            </div>
                            <a href="<?= BASE_URL ?>order/review/<?= $order['id'] ?>" class="btn btn-warning w-100">
                                <i class="fas fa-star"></i> Đánh giá sản phẩm
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        

        <div class="mt-4">
            <a href="<?= BASE_URL ?>order/history" class="btn btn-secondary">Quay lại</a>
        </div>
    </section>
</section>

<script>
function confirmReceived(orderId) {
    if (!confirm('Xác nhận bạn đã nhận được hàng?')) {
        return;
    }
    
    fetch('<?= BASE_URL ?>order/confirm-received/' + orderId, {
        method: 'POST'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Xác nhận thành công! Bạn có thể đánh giá sản phẩm ngay bây giờ.');
            location.reload();
        } else {
            alert(data.message || 'Có lỗi xảy ra');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra');
    });
}


</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>







