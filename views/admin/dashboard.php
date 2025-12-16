<?php
$title = 'Dashboard - Admin';
$pageTitle = 'Dashboard';
$currentPage = 'dashboard';
include __DIR__ . '/layouts/header.php';
?>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Sản phẩm</h5>
                <h2><?= $productCount ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Đơn hàng</h5>
                <h2><?= $orderCount ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Người dùng</h5>
                <h2><?= $userCount ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Doanh thu</h5>
                <h2><?= number_format($revenue, 0, ',', '.') ?> đ</h2>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Đơn hàng gần đây</h5>
            </div>
            <div class="card-body">
                <?php if (empty($recentOrders)): ?>
                    <p class="text-muted">Chưa có đơn hàng nào.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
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
                                <?php foreach ($recentOrders as $order): ?>
                                    <tr>
                                        <td>#<?= $order['id'] ?></td>
                                        <td><?= htmlspecialchars($order['username']) ?></td>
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
                                        <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                                        <td>
                                            <a href="<?= BASE_URL ?>admin/orders/detail/<?= $order['id'] ?>" class="btn btn-sm btn-primary">Xem</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layouts/footer.php'; ?>







