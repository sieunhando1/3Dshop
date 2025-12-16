<?php
$title = 'Danh mục - 3D Shop';
$currentPage = 'categories';
include __DIR__ . '/../layouts/header.php';
?>

<div class="categories-page">
    <div class="page-header">
        <div class="container-fluid">
            <div class="page-header-content">
                <h1 class="page-title">Danh mục sản phẩm</h1>
                <p class="page-subtitle">Khám phá các danh mục mô hình 3D đa dạng và chất lượng cao</p>
            </div>
        </div>
    </div>
    
    <div class="categories-container">
        <div class="container-fluid">
            <?php if (empty($categories)): ?>
                <div class="no-categories">
                    <div class="no-categories-icon">
                        <i class="fas fa-folder-open fa-4x"></i>
                    </div>
                    <h3>Chưa có danh mục nào</h3>
                    <p>Danh mục sẽ được cập nhật sớm</p>
                    <a href="<?= BASE_URL ?>shop" class="btn-back-shop">
                        <i class="fas fa-arrow-left"></i> Quay lại cửa hàng
                    </a>
                </div>
            <?php else: ?>
                <div class="categories-intro">
                    <p class="categories-description">
                        Chọn một danh mục để xem các mô hình 3D liên quan. Chúng tôi cung cấp đa dạng các danh mục 
                        từ kiến trúc, nội thất, nhân vật, đến các mô hình công nghiệp và sáng tạo.
                    </p>
                </div>
                <div class="categories-grid">
                    <?php foreach ($categories as $cat): ?>
                        <div class="category-card">
                            <a href="<?= BASE_URL ?>shop?category=<?= urlencode($cat['name']) ?>" class="category-link">
                                <div class="category-icon-wrapper">
                                    <div class="category-icon">
                                        <i class="fas fa-cube"></i>
                                    </div>
                                </div>
                                <div class="category-info">
                                    <h3 class="category-name"><?= htmlspecialchars($cat['name']) ?></h3>
                                    <p class="category-count">
                                        <i class="fas fa-box"></i> <?= $cat['count'] ?> sản phẩm
                                    </p>
                                </div>
                                <div class="category-arrow">
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                                <div class="category-overlay">
                                    <span class="overlay-text">Xem sản phẩm</span>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<link rel="stylesheet" href="<?= BASE_URL ?>view/asset/css/categories-page.css">

<?php include __DIR__ . '/../layouts/footer.php'; ?>

