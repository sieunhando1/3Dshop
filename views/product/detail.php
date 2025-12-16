<?php
$title = htmlspecialchars($product['name']) . ' - 3D Shop';
include __DIR__ . '/../layouts/header.php';
?>

<section class="content product-detail-page">
    <section class="grid" style="padding: 20px 0;">
        <div class="row">
            <div class="col-md-9">
                <a href="<?= BASE_URL ?>shop" class="detail-close-button" title="Đóng">
                    <i class="fas fa-times"></i>
                </a>
                <div class="row">
            <div class="col-md-8">
                <!-- View Mode Toggle -->
                <?php 
                $hasModel = !empty($product['model_file']);
                $hasImages = !empty($product['thumbnail']) || !empty($productImages);
                ?>
                
                <?php if ($hasModel && $hasImages): ?>
                <div class="mb-3">
                    <div class="btn-group w-100" role="group">
                        <button type="button" class="btn btn-outline-primary active" id="btn-view-images" onclick="switchView('images')">
                            <i class="fas fa-images"></i> Xem ảnh
                        </button>
                        <button type="button" class="btn btn-outline-primary" id="btn-view-3d" onclick="switchView('3d')">
                            <i class="fas fa-cube"></i> Xem mô hình 3D
                        </button>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Image Gallery View -->
                <div id="image-gallery-view" style="<?= $hasModel && $hasImages ? '' : 'display: block;' ?>">
                    <?php if ($hasImages): ?>
                        <!-- Main Image Display -->
                        <div class="mb-3">
                            <div class="main-image-container" style="width: 100%; height: 500px; border: 1px solid #ddd; border-radius: 5px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: #f8f9fa;">
                                <img id="main-image" 
                                     src="<?= UPLOAD_URL . htmlspecialchars($product['thumbnail']) ?>" 
                                     alt="<?= htmlspecialchars($product['name']) ?>"
                                     style="max-width: 100%; max-height: 100%; object-fit: contain; cursor: zoom-in;"
                                     onclick="openImageModal(this.src)">
                            </div>
                        </div>
                        
                        <!-- Thumbnail Gallery -->
                        <?php if (!empty($productImages) || $product['thumbnail']): ?>
                        <div class="thumbnail-gallery d-flex gap-2 overflow-auto pb-2" style="max-width: 100%;">
                            <!-- Thumbnail chính -->
                            <?php if ($product['thumbnail']): ?>
                            <div class="thumbnail-item active" onclick="changeMainImage('<?= UPLOAD_URL . htmlspecialchars($product['thumbnail']) ?>', this)">
                                <img src="<?= UPLOAD_URL . htmlspecialchars($product['thumbnail']) ?>" 
                                     alt="Thumbnail"
                                     style="width: 80px; height: 80px; object-fit: cover; border-radius: 5px; cursor: pointer; border: 3px solid #007bff;">
                            </div>
                            <?php endif; ?>
                            
                            <!-- Các ảnh bổ sung -->
                            <?php foreach ($productImages as $img): ?>
                            <div class="thumbnail-item" onclick="changeMainImage('<?= UPLOAD_URL . htmlspecialchars($img['image_path']) ?>', this)">
                                <img src="<?= UPLOAD_URL . htmlspecialchars($img['image_path']) ?>" 
                                     alt="Product image"
                                     style="width: 80px; height: 80px; object-fit: cover; border-radius: 5px; cursor: pointer; border: 3px solid #ddd;">
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 500px; border: 1px solid #ddd; border-radius: 5px;">
                            <div class="text-center">
                                <i class="fas fa-image fa-5x text-muted mb-3"></i>
                                <p class="text-muted">Chưa có hình ảnh</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- 3D Model View -->
                <?php if ($product['model_file']): ?>
                <div id="model-3d-view" style="display: none;">
                    <div class="mb-3">
                        <div id="three-viewer-container" style="width: 100%; height: 500px; border: 1px solid #ddd; border-radius: 5px; overflow: hidden; position: relative; background: #f0f0f0;">
                            <div class="viewer-controls" style="position: absolute; top: 10px; right: 10px; z-index: 10;">
                                <button class="btn btn-sm btn-light" id="toggle-rotate" title="Bật/Tắt tự động xoay">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                                <button class="btn btn-sm btn-light" id="reset-view" title="Đặt lại góc nhìn">
                                    <i class="fas fa-redo"></i>
                                </button>
                            </div>
                            <div class="loading-spinner" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Đang tải...</span>
                                </div>
                                <p class="mt-2 text-center">Đang tải mô hình 3D...</p>
                            </div>
                        </div>
                        <div class="mt-2">
                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i> 
                                Kéo để xoay • Cuộn để zoom • Chạm để xoay trên điện thoại
                            </small>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <div class="col-md-4">
                <h1><?= htmlspecialchars($product['name']) ?></h1>
                <div class="mb-3">
                    <?php 
                    $discount = $product['discount'] ?? 0;
                    $originalPrice = $product['price'];
                    $finalPrice = Product::calculateFinalPrice($originalPrice, $discount);
                    ?>
                    
                    <?php if ($discount > 0): ?>
                        <div class="price-section">
                            <span class="h3 text-danger fw-bold"><?= number_format($finalPrice, 0, ',', '.') ?> đ</span>
                            <span class="badge bg-danger ms-2">-<?= number_format($discount, 0) ?>%</span>
                            <div class="mt-1">
                                <span class="text-decoration-line-through text-muted"><?= number_format($originalPrice, 0, ',', '.') ?> đ</span>
                                <small class="text-success ms-2">Tiết kiệm: <?= number_format($originalPrice - $finalPrice, 0, ',', '.') ?> đ</small>
                            </div>
                        </div>
                    <?php else: ?>
                        <span class="h3 text-primary"><?= number_format($originalPrice, 0, ',', '.') ?> đ</span>
                    <?php endif; ?>
                </div>
                
                <?php if ($product['category']): ?>
                    <p><strong>Danh mục:</strong> <?= htmlspecialchars($product['category']) ?></p>
                <?php endif; ?>
                
                <p><strong>Lượt xem:</strong> <?= $product['views'] ?></p>
                
                <?php if ($reviewStats && $reviewStats['total'] > 0): ?>
                <div class="product-rating-summary mb-3">
                    <div class="rating-stars">
                        <?php 
                        $avgRating = round($reviewStats['average'], 1);
                        $fullStars = floor($avgRating);
                        $hasHalfStar = ($avgRating - $fullStars) >= 0.5;
                        
                        for ($i = 1; $i <= 5; $i++):
                            if ($i <= $fullStars): ?>
                                <i class="fas fa-star text-warning"></i>
                            <?php elseif ($i == $fullStars + 1 && $hasHalfStar): ?>
                                <i class="fas fa-star-half-alt text-warning"></i>
                            <?php else: ?>
                                <i class="far fa-star text-warning"></i>
                            <?php endif;
                        endfor; ?>
                    </div>
                    <span class="rating-text">
                        <strong><?= number_format($avgRating, 1) ?></strong> / 5 
                        (<?= $reviewStats['total'] ?> đánh giá)
                    </span>
                </div>
                <?php endif; ?>
                <p><strong>Tồn kho:</strong> 
                    <?php if ($product['stock'] > 0): ?>
                        <span class="text-success"><?= $product['stock'] ?> sản phẩm</span>
                    <?php else: ?>
                        <span class="text-danger">Hết hàng</span>
                    <?php endif; ?>
                </p>
                
                <div class="mb-4">
                    <h4>Mô tả</h4>
                    <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
                </div>
                
                <?php if ($currentUser): ?>
                    <?php if ($product['stock'] > 0): ?>
                        <div class="mb-3">
                            <label for="quantity">Số lượng:</label>
                            <input type="number" id="quantity" class="form-control" value="1" min="1" max="<?= $product['stock'] ?>" style="width: 100px; display: inline-block;">
                        </div>
                        <button class="btn btn-primary btn-lg" onclick="addToCart(<?= $product['id'] ?>)">
                            <i class="fas fa-shopping-cart"></i> Thêm vào giỏ hàng
                        </button>
                    <?php else: ?>
                        <button class="btn btn-secondary btn-lg" disabled>Hết hàng</button>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>auth/login" class="btn btn-primary btn-lg">
                        Đăng nhập để mua hàng
                    </a>
                <?php endif; ?>
            </div>
            
            <!-- Reviews Section - ngang với mô hình -->
            <div class="col-md-8 mt-4">
                        <div class="reviews-section">
                            <h3 class="reviews-title">
                                <i class="fas fa-comments"></i> Đánh giá sản phẩm
                            </h3>
                            
                            <!-- Reviews List -->
                            <div class="reviews-list mt-4">
                                <?php if (!empty($reviews)): ?>
                                    <?php foreach ($reviews as $review): ?>
                                        <div class="review-item">
                                            <div class="review-header">
                                                <div class="review-user">
                                                    <i class="fas fa-user-circle fa-2x"></i>
                                                    <div>
                                                        <strong><?= htmlspecialchars($review['username']) ?></strong>
                                                        <div class="review-stars">
                                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                                <i class="fas fa-star <?= $i <= $review['rating'] ? 'text-warning' : 'text-muted' ?>"></i>
                                                            <?php endfor; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="review-date">
                                                    <?= date('d/m/Y H:i', strtotime($review['created_at'])) ?>
                                                    <?php if ($currentUser && $currentUser['id'] == $review['user_id']): ?>
                                                        <button class="btn btn-sm btn-danger ms-2" onclick="deleteReview(<?= $review['id'] ?>)">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="review-comment">
                                                <?= nl2br(htmlspecialchars($review['comment'])) ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="text-muted text-center py-4">
                                        <i class="fas fa-comments fa-3x mb-3 d-block"></i>
                                        Chưa có đánh giá nào cho sản phẩm này
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
            </div>
                </div>
            </div>
            
            <!-- Related Products Sidebar -->
            <?php if (!empty($relatedProducts)): ?>
            <div class="col-md-3" style="padding-left: 5px;">
                <div class="related-products-sidebar">
                    <h4 class="sidebar-title">
                        <i class="fas fa-cube"></i> Sản phẩm liên quan
                    </h4>
                    <div class="related-products-list">
                        <?php foreach ($relatedProducts as $relatedProduct): ?>
                            <a href="<?= BASE_URL ?>product/detail/<?= $relatedProduct['id'] ?>" class="related-product-item">
                                <div class="related-product-image">
                                    <?php if ($relatedProduct['thumbnail']): ?>
                                        <img src="<?= UPLOAD_URL . htmlspecialchars($relatedProduct['thumbnail']) ?>" 
                                             alt="<?= htmlspecialchars($relatedProduct['name']) ?>">
                                    <?php else: ?>
                                        <div class="no-image">
                                            <i class="fas fa-cube"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="related-product-info">
                                    <h6 class="related-product-name"><?= htmlspecialchars($relatedProduct['name']) ?></h6>
                                    <p class="related-product-price"><?= number_format($relatedProduct['price'], 0, ',', '.') ?> đ</p>
                                    <?php if ($relatedProduct['stock'] > 0): ?>
                                        <span class="stock-badge in-stock">Còn hàng</span>
                                    <?php else: ?>
                                        <span class="stock-badge out-of-stock">Hết hàng</span>
                                    <?php endif; ?>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>
</section>

<!-- Three.js - Sử dụng legacy version để tương thích tốt hơn -->
<script src="<?= BASE_URL ?>view/asset/js/three-viewer-legacy.js"></script>

<script>
<?php if ($product['model_file']): ?>
// Initialize Three.js viewer
let viewer = null;
let viewerInitialized = false;

function initViewer() {
    if (viewerInitialized) return;
    
    const container = document.getElementById('three-viewer-container');
    const modelUrl = '<?= UPLOAD_URL . htmlspecialchars($product['model_file']) ?>';
    
    if (container && typeof ThreeViewer !== 'undefined') {
        viewer = new ThreeViewer('three-viewer-container', modelUrl);
        viewerInitialized = true;
        
        // Toggle auto rotate
        const toggleBtn = document.getElementById('toggle-rotate');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', function() {
                const isRotating = viewer.toggleAutoRotate();
                this.querySelector('i').style.animation = isRotating ? 'spin 2s linear infinite' : 'none';
            });
        }
        
        // Reset view
        const resetBtn = document.getElementById('reset-view');
        if (resetBtn) {
            resetBtn.addEventListener('click', function() {
                viewer.resetView();
                const toggleIcon = document.querySelector('#toggle-rotate i');
                if (toggleIcon) {
                    toggleIcon.style.animation = 'spin 2s linear infinite';
                }
            });
        }
    } else {
        // Retry if ThreeViewer not loaded yet
        setTimeout(initViewer, 100);
    }
}
<?php endif; ?>

// Switch between image gallery and 3D model view
function switchView(mode) {
    const imageView = document.getElementById('image-gallery-view');
    const modelView = document.getElementById('model-3d-view');
    const btnImages = document.getElementById('btn-view-images');
    const btnModel = document.getElementById('btn-view-3d');
    
    if (mode === 'images') {
        imageView.style.display = 'block';
        if (modelView) modelView.style.display = 'none';
        btnImages.classList.add('active');
        if (btnModel) btnModel.classList.remove('active');
    } else if (mode === '3d') {
        imageView.style.display = 'none';
        if (modelView) modelView.style.display = 'block';
        if (btnImages) btnImages.classList.remove('active');
        btnModel.classList.add('active');
        
        // Initialize 3D viewer when switching to 3D view
        <?php if ($product['model_file']): ?>
        if (!viewerInitialized) {
            setTimeout(initViewer, 100);
        }
        <?php endif; ?>
    }
}

// Change main image in gallery
function changeMainImage(imageSrc, thumbnailElement) {
    const mainImage = document.getElementById('main-image');
    if (mainImage) {
        mainImage.src = imageSrc;
    }
    
    // Update active thumbnail
    const thumbnails = document.querySelectorAll('.thumbnail-item');
    thumbnails.forEach(thumb => {
        thumb.querySelector('img').style.border = '3px solid #ddd';
    });
    if (thumbnailElement) {
        thumbnailElement.querySelector('img').style.border = '3px solid #007bff';
    }
}

// Open image in modal (optional - for zoom functionality)
function openImageModal(imageSrc) {
    // Create modal
    const modal = document.createElement('div');
    modal.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); z-index: 9999; display: flex; align-items: center; justify-content: center; cursor: zoom-out;';
    modal.onclick = function() { document.body.removeChild(modal); };
    
    const img = document.createElement('img');
    img.src = imageSrc;
    img.style.cssText = 'max-width: 90%; max-height: 90%; object-fit: contain;';
    
    modal.appendChild(img);
    document.body.appendChild(modal);
}

function addToCart(productId) {
    const quantity = document.getElementById('quantity').value;
    
    fetch('<?= BASE_URL ?>cart/add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'product_id=' + productId + '&quantity=' + quantity
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Đã thêm vào giỏ hàng!');
            if (document.getElementById('cart-count')) {
                document.getElementById('cart-count').textContent = data.count;
            }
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

<style>
@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

#three-viewer-container {
    cursor: grab;
}

#three-viewer-container:active {
    cursor: grabbing;
}

.viewer-controls .btn {
    margin-left: 5px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.product-detail-page {
    position: relative;
}

.detail-close-button {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: none;
    background: #dc3545;
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    text-decoration: none;
    transition: all 0.3s;
    z-index: 100;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.detail-close-button:hover {
    background: #c82333;
    transform: rotate(90deg) scale(1.1);
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
}

.related-products-sidebar {
    background: #fff;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    position: sticky;
    top: 90px;
    max-height: calc(100vh - 110px);
    overflow-y: auto;
    margin-top: 10px;
}

.sidebar-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #f0f0f0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.sidebar-title i {
    color: #007bff;
}

.related-products-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.related-product-item {
    display: flex;
    gap: 12px;
    padding: 12px;
    border-radius: 8px;
    text-decoration: none;
    color: inherit;
    transition: all 0.3s;
    border: 1px solid #f0f0f0;
}

.related-product-item:hover {
    background: #f8f9fa;
    transform: translateX(5px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.related-product-image {
    width: 80px;
    height: 80px;
    flex-shrink: 0;
    border-radius: 6px;
    overflow: hidden;
    background: #f5f5f5;
}

.related-product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
}

.related-product-image .no-image {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ccc;
    font-size: 2rem;
}

.related-product-info {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.related-product-name {
    font-size: 0.9rem;
    font-weight: 600;
    color: #333;
    margin: 0;
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.related-product-price {
    font-size: 0.95rem;
    font-weight: 700;
    color: #007bff;
    margin: 0;
}

.stock-badge {
    font-size: 0.75rem;
    padding: 2px 8px;
    border-radius: 12px;
    display: inline-block;
    width: fit-content;
}

.stock-badge.in-stock {
    background: #d4edda;
    color: #155724;
}

.stock-badge.out-of-stock {
    background: #f8d7da;
    color: #721c24;
}

/* Image Gallery Styles */
.thumbnail-gallery {
    scrollbar-width: thin;
    scrollbar-color: #007bff #f0f0f0;
}

.thumbnail-gallery::-webkit-scrollbar {
    height: 8px;
}

.thumbnail-gallery::-webkit-scrollbar-track {
    background: #f0f0f0;
    border-radius: 4px;
}

.thumbnail-gallery::-webkit-scrollbar-thumb {
    background: #007bff;
    border-radius: 4px;
}

.thumbnail-item {
    flex-shrink: 0;
    transition: transform 0.2s;
}

.thumbnail-item:hover {
    transform: scale(1.05);
}

.main-image-container img {
    transition: transform 0.3s;
}

.btn-group .btn {
    flex: 1;
}

/* Reviews Section */
.reviews-section {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    max-height: 600px;
    overflow-y: auto;
}

.reviews-title {
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 20px;
    color: #333;
    display: flex;
    align-items: center;
    gap: 10px;
}

.reviews-title i {
    color: #007bff;
}

.product-rating-summary {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px;
    background: #f8f9fa;
    border-radius: 6px;
}

.rating-stars {
    display: flex;
    gap: 2px;
}

.rating-stars i {
    font-size: 1.2rem;
}

.rating-text {
    font-size: 0.95rem;
    color: #666;
}

.reviews-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.review-item {
    padding: 15px;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    background: #f8f9fa;
}

.review-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 15px;
}

.review-user {
    display: flex;
    gap: 12px;
    align-items: center;
}

.review-user i {
    color: #007bff;
}

.review-stars {
    display: flex;
    gap: 2px;
    margin-top: 5px;
}

.review-stars i {
    font-size: 0.9rem;
}

.review-date {
    font-size: 0.85rem;
    color: #999;
    display: flex;
    align-items: center;
}

.review-comment {
    color: #333;
    line-height: 1.6;
    padding-left: 50px;
    font-size: 0.95rem;
}

@media (max-width: 768px) {
    .detail-close-button {
        top: 5px;
        right: 5px;
    }
    
    .related-products-sidebar {
        margin-top: 30px;
        position: static;
        max-height: none;
    }
    
    .related-products-list {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }
    
    .related-product-item {
        flex-direction: column;
        text-align: center;
    }
    
    .related-product-image {
        width: 100%;
        height: 120px;
    }
    
    .reviews-section {
        padding: 15px;
        max-height: none;
    }
    
    .review-comment {
        padding-left: 0;
        margin-top: 10px;
    }
    
    .review-header {
        flex-direction: column;
        gap: 10px;
    }
}
</style>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

