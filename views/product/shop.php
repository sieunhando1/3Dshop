<?php
$title = 'Cửa hàng - Ân Mô Hình';
$currentPage = 'shop';
include __DIR__ . '/../layouts/header.php';
?>

<div class="shop-page">
    <div class="shop-header">
        <div class="container-fluid">
            <div class="shop-header-content">
                <h1 class="shop-title">Cửa Hàng Figure Anime</h1>
                <p class="shop-subtitle">Khám phá hàng nghìn mô hình figure anime, manga, game chính hãng với giá tốt nhất</p>
                <?php if ($search || $category): ?>
                    <div class="shop-filters-active">
                        <?php if ($search): ?>
                            <span class="active-filter">
                                <i class="fas fa-search"></i> Tìm kiếm: "<?= htmlspecialchars($search) ?>"
                                <a href="<?= BASE_URL ?>shop<?= $category ? '?category=' . urlencode($category) : '' ?>" class="remove-filter">
                                    <i class="fas fa-times"></i>
                                </a>
                            </span>
                        <?php endif; ?>
                        <?php if ($category): ?>
                            <span class="active-filter">
                                <i class="fas fa-tag"></i> Danh mục: <?= htmlspecialchars($category) ?>
                                <a href="<?= BASE_URL ?>shop<?= $search ? '?search=' . urlencode($search) : '' ?>" class="remove-filter">
                                    <i class="fas fa-times"></i>
                                </a>
                            </span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="shop-container">
        <div class="container-fluid">
            <div class="row">
                <!-- Sidebar Filters -->
                <div class="col-lg-3 col-md-4">
                    <div class="shop-sidebar" style="max-height: none !important; overflow-y: visible !important; overflow: visible !important;">
                        <div class="filter-section">
                            <h3 class="filter-title">Bộ lọc</h3>
                            <button class="btn-clear-all" onclick="clearAllFilters()">
                                <i class="fas fa-times"></i> Xóa tất cả
                            </button>
                        </div>
                        
                        <div class="filter-group">
                            <h4 class="filter-group-title">Tìm kiếm</h4>
                            <form action="<?= BASE_URL ?>shop" method="GET" class="search-filter-form">
                                <input type="text" name="search" class="filter-search-input" 
                                       placeholder="Tìm kiếm..." 
                                       value="<?= htmlspecialchars($search) ?>">
                                <button type="submit" class="filter-search-btn">
                                    <i class="fas fa-search"></i>
                                </button>
                            </form>
                        </div>
                        
                        <div class="filter-group">
                            <h4 class="filter-group-title">Danh mục</h4>
                            <form action="<?= BASE_URL ?>shop" method="GET" id="categoryForm">
                                <?php if ($search): ?>
                                    <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
                                <?php endif; ?>
                                <div class="filter-options">
                                    <label class="filter-option">
                                        <input type="radio" name="category" value="" 
                                               <?= empty($category) ? 'checked' : '' ?> 
                                               onchange="document.getElementById('categoryForm').submit()">
                                        <span>Tất cả danh mục</span>
                                    </label>
                                    <?php foreach ($categories as $cat): ?>
                                        <label class="filter-option">
                                            <input type="radio" name="category" value="<?= htmlspecialchars($cat) ?>" 
                                                   <?= $category === $cat ? 'checked' : '' ?> 
                                                   onchange="document.getElementById('categoryForm').submit()">
                                            <span><?= htmlspecialchars($cat) ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </form>
                        </div>
                        
                        <div class="filter-group">
                            <h4 class="filter-group-title">Khoảng giá</h4>
                            <div class="price-range">
                                <div class="price-inputs">
                                    <input type="number" id="minPrice" placeholder="0" class="price-input" min="0" value="<?= $minPrice ?? '' ?>">
                                    <span>-</span>
                                    <input type="number" id="maxPrice" placeholder="10000000" class="price-input" min="0" value="<?= $maxPrice ?? '' ?>">
                                </div>
                                <button type="button" class="btn-apply-price" onclick="applyPriceFilter()">
                                    Áp dụng
                                </button>
                            </div>
                        </div>
                        
                        <div class="filter-group">
                            <h4 class="filter-group-title">Sắp xếp theo</h4>
                            <select class="sort-select" onchange="applySort(this.value)">
                                <option value="newest" <?= ($sort ?? 'newest') === 'newest' ? 'selected' : '' ?>>Mới nhất</option>
                                <option value="oldest" <?= ($sort ?? '') === 'oldest' ? 'selected' : '' ?>>Cũ nhất</option>
                                <option value="price_low" <?= ($sort ?? '') === 'price_low' ? 'selected' : '' ?>>Giá: Thấp đến cao</option>
                                <option value="price_high" <?= ($sort ?? '') === 'price_high' ? 'selected' : '' ?>>Giá: Cao đến thấp</option>
                                <option value="popular" <?= ($sort ?? '') === 'popular' ? 'selected' : '' ?>>Phổ biến nhất</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <!-- Products Grid -->
                <div class="col-lg-9 col-md-8">
                    <div class="shop-results">
                        <div class="results-header">
                            <div class="results-info">
                                <p class="results-count">
                                    Tìm thấy <strong><?= $total ?? count($products) ?></strong> sản phẩm
                                </p>
                                <?php if ($totalPages > 1): ?>
                                    <p class="results-pages">
                                        Trang <?= $page ?> / <?= $totalPages ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                            <div class="results-view-toggle">
                                <button class="view-btn active" data-view="grid" title="Lưới">
                                    <i class="fas fa-th"></i>
                                </button>
                                <button class="view-btn" data-view="list" title="Danh sách">
                                    <i class="fas fa-list"></i>
                                </button>
                            </div>
                        </div>
                        
                        <?php if (empty($products)): ?>
                            <div class="no-results">
                                <i class="fas fa-cube fa-4x"></i>
                                <h3>Không tìm thấy sản phẩm nào</h3>
                                <p>Thử thay đổi bộ lọc hoặc từ khóa tìm kiếm</p>
                            </div>
                        <?php else: ?>
                            <div class="products-grid" id="productsContainer">
                                <?php foreach ($products as $product): ?>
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
                                                <div class="product-overlay">
                                                    <span class="btn-quick-view">
                                                        <i class="fas fa-eye"></i> Xem nhanh
                                                    </span>
                                                </div>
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
                                                <?php 
                                                $discount = $product['discount'] ?? 0;
                                                $originalPrice = $product['price'];
                                                $finalPrice = Product::calculateFinalPrice($originalPrice, $discount);
                                                ?>
                                                
                                                <?php if ($discount > 0): ?>
                                                    <div class="price-with-discount">
                                                        <span class="final-price"><?= number_format($finalPrice, 0, ',', '.') ?> đ</span>
                                                        <span class="discount-badge">-<?= number_format($discount, 0) ?>%</span>
                                                        <div class="original-price"><?= number_format($originalPrice, 0, ',', '.') ?> đ</div>
                                                    </div>
                                                <?php else: ?>
                                                    <?= number_format($originalPrice, 0, ',', '.') ?> đ
                                                <?php endif; ?>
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
                            </div>
                            
                            <?php if ($totalPages > 1): ?>
                                <div class="pagination-wrapper">
                                    <nav class="pagination-nav">
                                        <?php if ($page > 1): ?>
                                            <a href="<?= BASE_URL ?>shop?page=<?= $page - 1 ?><?= $category ? '&category=' . urlencode($category) : '' ?><?= $search ? '&search=' . urlencode($search) : '' ?>" 
                                               class="pagination-btn">
                                                <i class="fas fa-chevron-left"></i> Trước
                                            </a>
                                        <?php endif; ?>
                                        
                                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                            <a href="<?= BASE_URL ?>shop?page=<?= $i ?><?= $category ? '&category=' . urlencode($category) : '' ?><?= $search ? '&search=' . urlencode($search) : '' ?>" 
                                               class="pagination-btn <?= $i == $page ? 'active' : '' ?>">
                                                <?= $i ?>
                                            </a>
                                        <?php endfor; ?>
                                        
                                        <?php if ($page < $totalPages): ?>
                                            <a href="<?= BASE_URL ?>shop?page=<?= $page + 1 ?><?= $category ? '&category=' . urlencode($category) : '' ?><?= $search ? '&search=' . urlencode($search) : '' ?>" 
                                               class="pagination-btn">
                                                Sau <i class="fas fa-chevron-right"></i>
                                            </a>
                                        <?php endif; ?>
                                    </nav>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function clearAllFilters() {
    window.location.href = '<?= BASE_URL ?>shop';
}

function applyPriceFilter() {
    const minPrice = document.getElementById('minPrice').value;
    const maxPrice = document.getElementById('maxPrice').value;
    const url = new URL(window.location.href);
    
    if (minPrice) url.searchParams.set('min_price', minPrice);
    if (maxPrice) url.searchParams.set('max_price', maxPrice);
    
    window.location.href = url.toString();
}

function applySort(value) {
    const url = new URL(window.location.href);
    url.searchParams.set('sort', value);
    window.location.href = url.toString();
}

// View toggle (grid/list)
document.addEventListener('DOMContentLoaded', function() {
    const viewButtons = document.querySelectorAll('.view-btn');
    const productsContainer = document.getElementById('productsContainer');
    const cartCountEl = document.getElementById('cart-count');
    
    viewButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const view = this.dataset.view;
            viewButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            if (view === 'list') {
                productsContainer.classList.add('list-view');
            } else {
                productsContainer.classList.remove('list-view');
            }
        });
    });
    
    const quickAddForms = document.querySelectorAll('.quick-add-form');
    quickAddForms.forEach(form => {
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

<style>
.price-with-discount {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.price-with-discount .final-price {
    font-size: 1.3rem;
    font-weight: bold;
    color: #dc3545;
}

.price-with-discount .discount-badge {
    display: inline-block;
    background: #dc3545;
    color: white;
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 0.85rem;
    font-weight: bold;
    width: fit-content;
}

.price-with-discount .original-price {
    font-size: 0.9rem;
    color: #999;
    text-decoration: line-through;
}
</style>

<link rel="stylesheet" href="<?= BASE_URL ?>view/asset/css/shop-page.css">

<?php include __DIR__ . '/../layouts/footer.php'; ?>



