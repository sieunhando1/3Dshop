<?php
$title = 'Đặt hàng thành công - 3D Shop';
include __DIR__ . '/../layouts/header.php';
?>

<section class="content">
    <section class="grid" style="padding: 40px 0; max-width: 800px;">
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-check-circle fa-5x text-success mb-4"></i>
                <h2 class="card-title">Đặt hàng thành công!</h2>
                <p class="lead">Cảm ơn bạn đã đặt hàng. Mã đơn hàng của bạn là: <strong>#<?= $order['id'] ?></strong></p>
                
                <div class="mt-4 text-start">
                    <h5>Thông tin đơn hàng:</h5>
                    <p><strong>Tổng tiền:</strong> <?= number_format($order['total'], 0, ',', '.') ?> đ</p>
                    <p><strong>Địa chỉ giao hàng:</strong> <?= nl2br(htmlspecialchars($order['address'])) ?></p>
                    <?php if ($order['note']): ?>
                        <p><strong>Ghi chú:</strong> <?= nl2br(htmlspecialchars($order['note'])) ?></p>
                    <?php endif; ?>
                    <p><strong>Trạng thái:</strong> 
                        <span class="badge bg-warning"><?= $order['status'] === 'pending' ? 'Chờ xử lý' : $order['status'] ?></span>
                    </p>
                </div>
                
                <div class="mt-4">
                    <a href="<?= BASE_URL ?>" class="btn btn-primary">Tiếp tục mua sắm</a>
                    <a href="<?= BASE_URL ?>order/history" class="btn btn-outline-primary">Xem lịch sử đơn hàng</a>
                </div>
            </div>
        </div>
    </section>
</section>

<?php include __DIR__ . '/../layouts/footer.php'; ?>







