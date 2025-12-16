<?php
$title = 'Trang chủ - Ân Mô Hình';
$currentPage = 'home';
include __DIR__ . '/../layouts/header.php';
?>

<!-- Hero Section -->
<section class="hero-section" style="background-image: linear-gradient(135deg, rgba(102, 126, 234, 0.3) 0%, rgba(118, 75, 162, 0.3) 100%), url('<?= BASE_URL ?>public/uploads/images/hero-background.jpg'); background-size: cover; background-position: center center; background-repeat: no-repeat;">
    <div class="hero-container">
        <div class="hero-content">
            <h1 class="hero-title">
                Mô Hình Figure<br>
                <span class="hero-title-highlight">Anime Chính Hãng</span>
            </h1>
            <p class="hero-description">
                Chuyên cung cấp mô hình figure anime, manga, game chính hãng. Đa dạng các dòng sản phẩm: Scale Figure, Prize Figure, Nendoroid, Figma với giá tốt nhất thị trường.
            </p>
            <div class="hero-actions">
                <a href="<?= BASE_URL ?>shop" class="btn-hero btn-primary">Khám phá sản phẩm</a>
                <a href="<?= BASE_URL ?>about" class="btn-hero btn-outline">Tìm hiểu thêm</a>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="stats-container">
        <div class="stat-item">
            <div class="stat-icon">
                <i class="fas fa-box-open"></i>
            </div>
            <div class="stat-number">1000+</div>
            <div class="stat-label">Mô Hình Figure Đa Dạng</div>
        </div>
        <div class="stat-item">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-number">10K+</div>
            <div class="stat-label">Khách Hàng Tin Tưởng</div>
        </div>
        <div class="stat-item">
            <div class="stat-icon">
                <i class="fas fa-truck"></i>
            </div>
            <div class="stat-number">Toàn Quốc</div>
            <div class="stat-label">Giao Hàng Nhanh Chóng</div>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="featured-section">
    <div class="section-container">
        <div class="section-header">
            <h2 class="section-title">Mô Hình Figure Nổi Bật</h2>
            <p class="section-subtitle">Những mô hình figure hot nhất từ các series anime, manga, game được yêu thích</p>
            <a href="<?= BASE_URL ?>shop" class="section-link">Xem tất cả sản phẩm <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="products-grid">
            <?php if (empty($featuredProducts)): ?>
                <div class="no-products">
                    <i class="fas fa-cube fa-4x"></i>
                    <p>Chưa có sản phẩm nào</p>
                </div>
            <?php else: ?>
                <?php foreach ($featuredProducts as $product): ?>
                    <div class="product-card">
                        <div class="product-image-wrapper">
                            <a href="<?= BASE_URL ?>product/detail/<?= $product['id'] ?>" class="product-link">
                                <?php if ($product['thumbnail']): ?>
                                    <img src="<?= UPLOAD_URL . htmlspecialchars($product['thumbnail']) ?>"
                                        alt="<?= htmlspecialchars($product['name']) ?>"
                                        class="product-image">
                                <?php else: ?>
                                    <div class="product-placeholder">
                                        <i class="fas fa-cube fa-3x"></i>
                                    </div>
                                <?php endif; ?>
                                <?php if ($product['stock'] <= 0): ?>
                                    <div class="product-badge out-of-stock">Hết hàng</div>
                                <?php endif; ?>
                            </a>
                        </div>
                        <div class="product-info">
                            <h3 class="product-name">
                                <?= htmlspecialchars($product['name']) ?>
                            </h3>
                            <p class="product-description">
                                <?= htmlspecialchars(mb_substr($product['description'], 0, 80)) ?>...
                            </p>
                            <div class="product-price">
                                <?= number_format($product['price'], 0, ',', '.') ?> đ
                            </div>
                            <div class="product-bottom-row" style="display: flex; flex-direction: row; justify-content: space-between; align-items: center;">
                                <?php
                                require_once __DIR__ . '/../../models/Review.php';
                                $reviewModel = new Review();
                                $stats = $reviewModel->getAverageRating($product['id']);
                                if ($stats && $stats['total'] > 0):
                                    $avgRating = round($stats['average'], 1);
                                ?>
                                <div class="product-rating" style="display: flex; flex-direction: row; align-items: center; gap: 5px;">
                                    <i class="fas fa-star text-warning"></i> 
                                    <span class="rating-value"><?= number_format($avgRating, 1) ?></span>
                                    <span class="rating-count">(<?= $stats['total'] ?>)</span>
                                </div>
                                <?php else: ?>
                                <div class="product-rating" style="display: flex; flex-direction: row; align-items: center; gap: 5px;">
                                    <span class="text-muted small">Chưa có đánh giá</span>
                                </div>
                                <?php endif; ?>
                                <div class="product-views" style="display: flex; flex-direction: row; align-items: center; gap: 4px;">
                                    <i class="fas fa-eye"></i> <?= (int)$product['views'] ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Why Choose Section -->
<section class="why-choose-section">
    <div class="section-container">
        <div class="section-header">
            <h2 class="section-title">Tại sao chọn chúng tôi?</h2>
            <p class="section-subtitle">Địa chỉ uy tín cho người yêu thích mô hình figure anime, manga, game</p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-certificate"></i>
                </div>
                <h3 class="feature-title">Hàng Chính Hãng</h3>
                <p class="feature-description">100% mô hình figure chính hãng từ các thương hiệu uy tín: Bandai, Good Smile, Kotobukiya...</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-tags"></i>
                </div>
                <h3 class="feature-title">Giá Tốt Nhất</h3>
                <p class="feature-description">Cam kết giá tốt nhất thị trường, nhiều chương trình khuyến mãi hấp dẫn</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-box"></i>
                </div>
                <h3 class="feature-title">Đóng Gói Cẩn Thận</h3>
                <p class="feature-description">Đóng gói kỹ lưỡng, bảo vệ tối đa, đảm bảo sản phẩm nguyên vẹn khi đến tay bạn</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <h3 class="feature-title">Giao Hàng Toàn Quốc</h3>
                <p class="feature-description">Giao hàng nhanh chóng toàn quốc, hỗ trợ COD, kiểm tra hàng trước khi thanh toán</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-undo"></i>
                </div>
                <h3 class="feature-title">Đổi Trả Dễ Dàng</h3>
                <p class="feature-description">Chính sách đổi trả linh hoạt trong 7 ngày nếu sản phẩm có lỗi</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3 class="feature-title">Tư Vấn Nhiệt Tình</h3>
                <p class="feature-description">Đội ngũ tư vấn am hiểu sản phẩm, nhiệt tình hỗ trợ 24/7</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-star"></i>
                </div>
                <h3 class="feature-title">Sản Phẩm Đa Dạng</h3>
                <p class="feature-description">Hàng nghìn mô hình từ các series anime, manga, game hot nhất</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-bell"></i>
                </div>
                <h3 class="feature-title">Cập Nhật Liên Tục</h3>
                <p class="feature-description">Cập nhật sản phẩm mới liên tục, hỗ trợ pre-order figure độc quyền</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-gift"></i>
                </div>
                <h3 class="feature-title">Ưu Đãi Thành Viên</h3>
                <p class="feature-description">Tích điểm, nhận quà tặng và nhiều ưu đãi đặc biệt cho khách hàng thân thiết</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="cta-container">
        <h2 class="cta-title">Sẵn sàng sở hữu mô hình yêu thích?</h2>
        <p class="cta-description">Khám phá hàng nghìn mô hình figure anime, manga, game chính hãng với giá tốt nhất</p>
        <div class="cta-actions">
            <a href="<?= BASE_URL ?>auth/register" class="btn-cta btn-primary">Đăng ký</a>
            <a href="<?= BASE_URL ?>shop" class="btn-cta btn-outline">Khám phá ngay</a>
            <a href="<?= BASE_URL ?>about" class="btn-cta btn-outline">Về chúng tôi</a>
        </div>
    </div>
</section>

<link rel="stylesheet" href="<?= BASE_URL ?>view/asset/css/home-vexori.css">
<script>
document.addEventListener('DOMContentLoaded', function() {
    const homeQuickForms = document.querySelectorAll('.featured-section .quick-add-form');
    const cartCountEl = document.getElementById('cart-count');
    homeQuickForms.forEach(form => {
        form.addEventListener('submit', function(event) {
            event.preventDefault();
            if (form.dataset.loading === 'true') {
                return;
            }
            form.dataset.loading = 'true';
            
            const formData = new FormData(form);
            const body = new URLSearchParams(formData).toString();
            
            fetch('<?= BASE_URL ?>cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Đã thêm vào giỏ hàng!');
                    if (cartCountEl && typeof data.count !== 'undefined') {
                        cartCountEl.textContent = data.count;
                        cartCountEl.style.display = data.count > 0 ? 'inline-flex' : 'none';
                    }
                } else {
                    alert(data.message || 'Có lỗi xảy ra');
                }
            })
            .catch(() => {
                alert('Có lỗi xảy ra');
            })
            .finally(() => {
                form.dataset.loading = 'false';
            });
        });
    });
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>