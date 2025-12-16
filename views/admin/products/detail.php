<?php
$title = 'Chi tiết sản phẩm - Admin';
$pageTitle = 'Chi tiết sản phẩm';
$currentPage = 'products';
include __DIR__ . '/../layouts/header.php';
?>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                Hình ảnh / Mô hình
            </div>
            <div class="card-body">
                <?php if (!empty($product['model_file'])): ?>
                    <div class="mb-3">
                        <div id="admin-three-viewer" style="width: 100%; height: 400px; border: 1px solid #ddd; border-radius: 6px; position: relative; background: #f0f0f0;">
                            <div class="viewer-controls" style="position: absolute; top: 10px; right: 10px; z-index: 10;">
                                <button class="btn btn-sm btn-light" id="admin-toggle-rotate" title="Bật/Tắt tự động xoay">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                                <button class="btn btn-sm btn-light" id="admin-reset-view" title="Đặt lại góc nhìn">
                                    <i class="fas fa-redo"></i>
                                </button>
                            </div>
                            <div class="loading-spinner" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Đang tải...</span>
                                </div>
                                <p class="mt-2 text-center text-muted">Đang tải mô hình 3D...</p>
                            </div>
                        </div>
                        <small class="text-muted d-block mt-2">
                            <i class="fas fa-info-circle"></i> Kéo để xoay, cuộn để phóng to/thu nhỏ.
                        </small>
                    </div>
                <?php elseif (!empty($product['thumbnail'])): ?>
                    <img src="<?= UPLOAD_URL . htmlspecialchars($product['thumbnail']) ?>"
                         alt="<?= htmlspecialchars($product['name']) ?>"
                         class="img-fluid rounded"
                         style="max-height: 350px; object-fit: cover; display: block; margin: 0 auto;">
                <?php else: ?>
                    <div class="d-flex align-items-center justify-content-center" style="height: 350px; background: #f5f5f5;">
                        <i class="fas fa-cube fa-4x text-muted"></i>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                Thông tin sản phẩm
                <span class="badge bg-secondary">ID: <?= $product['id'] ?></span>
            </div>
            <div class="card-body">
                <h3><?= htmlspecialchars($product['name']) ?></h3>
                <p class="text-muted mb-3"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
                <div class="mb-3">
                    <strong>Giá bán:</strong>
                    <span class="text-primary h5 ms-2"><?= number_format($product['price'], 0, ',', '.') ?> đ</span>
                </div>
                <div class="mb-3">
                    <strong>Danh mục:</strong>
                    <span class="ms-2"><?= htmlspecialchars($product['category'] ?? 'Chưa phân loại') ?></span>
                </div>
                <div class="mb-3">
                    <strong>Tồn kho:</strong>
                    <?php if ($product['stock'] > 0): ?>
                        <span class="badge bg-success ms-2"><?= $product['stock'] ?> sản phẩm</span>
                    <?php else: ?>
                        <span class="badge bg-danger ms-2">Hết hàng</span>
                    <?php endif; ?>
                </div>
                <div class="mb-3">
                    <strong>Lượt xem:</strong>
                    <span class="ms-2"><?= $product['views'] ?></span>
                </div>
                <div class="mb-3">
                    <strong>Ngày tạo:</strong>
                    <span class="ms-2"><?= htmlspecialchars($product['created_at'] ?? '-') ?></span>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="<?= BASE_URL ?>admin/products" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Quay lại danh sách
                    </a>
                    <a href="<?= BASE_URL ?>admin/products/edit/<?= $product['id'] ?>" class="btn btn-primary">
                        <i class="fas fa-edit"></i> Chỉnh sửa sản phẩm
                    </a>
                    <a href="<?= BASE_URL ?>product/detail/<?= $product['id'] ?>" class="btn btn-outline-info">
                        <i class="fas fa-external-link-alt"></i> Xem như khách hàng
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($product['model_file'])): ?>
    <script src="<?= BASE_URL ?>view/asset/js/three-viewer-legacy.js"></script>
    <script>
    (function() {
        let adminViewer = null;
        function initAdminViewer() {
            const container = document.getElementById('admin-three-viewer');
            const modelUrl = '<?= UPLOAD_URL . htmlspecialchars($product['model_file']) ?>';
            
            if (container && typeof ThreeViewer !== 'undefined') {
                adminViewer = new ThreeViewer('admin-three-viewer', modelUrl);
                
                const toggleBtn = document.getElementById('admin-toggle-rotate');
                if (toggleBtn) {
                    toggleBtn.addEventListener('click', function() {
                        const isRotating = adminViewer.toggleAutoRotate();
                        const icon = this.querySelector('i');
                        if (icon) {
                            icon.style.animation = isRotating ? 'spin 2s linear infinite' : 'none';
                        }
                    });
                }
                
                const resetBtn = document.getElementById('admin-reset-view');
                if (resetBtn) {
                    resetBtn.addEventListener('click', function() {
                        adminViewer.resetView();
                        const icon = document.querySelector('#admin-toggle-rotate i');
                        if (icon) {
                            icon.style.animation = 'spin 2s linear infinite';
                        }
                    });
                }
            } else {
                setTimeout(initAdminViewer, 150);
            }
        }
        
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => setTimeout(initAdminViewer, 300));
        } else {
            setTimeout(initAdminViewer, 300);
        }
    })();
    </script>
    <style>
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    #admin-three-viewer {
        cursor: grab;
    }
    #admin-three-viewer:active {
        cursor: grabbing;
    }
    #admin-three-viewer .viewer-canvas {
        border-radius: 6px;
    }
    </style>
<?php endif; ?>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

