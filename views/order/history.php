<?php
$title = 'Lịch sử đơn hàng - 3D Shop';
include __DIR__ . '/../layouts/header.php';
?>

<section class="content">
    <section class="grid" style="padding: 20px 0;">
        <h2 class="mb-4">Lịch sử đơn hàng</h2>
        
        <?php if (empty($orders)): ?>
            <div class="alert alert-info">Bạn chưa có đơn hàng nào.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Ngày đặt</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td>#<?= $order['id'] ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                                <td><?= number_format($order['total'], 0, ',', '.') ?> đ</td>
                                <td>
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
                                </td>
                                <td>
                                    <a href="<?= BASE_URL ?>order/detail/<?= $order['id'] ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i> Chi tiết
                                    </a>
                                    <?php if ($order['status'] === 'completed'): ?>
                                        <a href="<?= BASE_URL ?>order/review/<?= $order['id'] ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-star"></i> Đánh giá
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</section>

<?php include __DIR__ . '/../layouts/footer.php'; ?>







