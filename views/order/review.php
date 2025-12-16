<?php
$title = 'Đánh giá đơn hàng #' . $order['id'] . ' - 3D Shop';
include __DIR__ . '/../layouts/header.php';
?>

<section class="content">
    <section class="grid" style="padding: 20px 0;">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-body">
                        <h2 class="mb-4">
                            <i class="fas fa-star"></i> Đánh giá sản phẩm
                        </h2>
                        <p class="text-muted mb-4">Đơn hàng #<?= $order['id'] ?> - <?= date('d/m/Y', strtotime($order['created_at'])) ?></p>
                        
                        <?php foreach ($items as $item): ?>
                            <?php
                            require_once __DIR__ . '/../../models/Review.php';
                            $reviewModel = new Review();
                            $userReview = $reviewModel->getUserReview($item['product_id'], $_SESSION['user_id']);
                            ?>
                            <div class="review-product-card mb-4">
                                <div class="product-header">
                                    <div class="d-flex align-items-center mb-3">
                                        <?php if ($item['thumbnail']): ?>
                                            <img src="<?= UPLOAD_URL . htmlspecialchars($item['thumbnail']) ?>" 
                                                 alt="<?= htmlspecialchars($item['name']) ?>" 
                                                 class="product-thumb">
                                        <?php endif; ?>
                                        <div>
                                            <h5 class="mb-1"><?= htmlspecialchars($item['name']) ?></h5>
                                            <small class="text-muted">Số lượng: <?= $item['quantity'] ?> | Giá: <?= number_format($item['price'], 0, ',', '.') ?> đ</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <?php if ($userReview): ?>
                                    <div class="alert alert-success">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <strong><i class="fas fa-check-circle"></i> Đã đánh giá</strong>
                                                <div class="mt-2">
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <i class="fas fa-star <?= $i <= $userReview['rating'] ? 'text-warning' : 'text-muted' ?>"></i>
                                                    <?php endfor; ?>
                                                </div>
                                                <?php if ($userReview['comment']): ?>
                                                    <p class="mt-2 mb-0"><?= nl2br(htmlspecialchars($userReview['comment'])) ?></p>
                                                <?php endif; ?>
                                            </div>
                                            <button class="btn btn-sm btn-danger" onclick="deleteReview(<?= $userReview['id'] ?>)">
                                                <i class="fas fa-trash"></i> Xóa
                                            </button>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <form class="review-form" data-product-id="<?= $item['product_id'] ?>">
                                        <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                                        
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Đánh giá của bạn: <span class="text-danger">*</span></label>
                                            <div class="star-rating-input" data-product-id="<?= $item['product_id'] ?>">
                                                <input type="radio" name="rating" value="5" id="star5_<?= $item['product_id'] ?>" required>
                                                <label for="star5_<?= $item['product_id'] ?>" title="Rất tốt"><i class="fas fa-star"></i></label>
                                                <input type="radio" name="rating" value="4" id="star4_<?= $item['product_id'] ?>">
                                                <label for="star4_<?= $item['product_id'] ?>" title="Tốt"><i class="fas fa-star"></i></label>
                                                <input type="radio" name="rating" value="3" id="star3_<?= $item['product_id'] ?>">
                                                <label for="star3_<?= $item['product_id'] ?>" title="Trung bình"><i class="fas fa-star"></i></label>
                                                <input type="radio" name="rating" value="2" id="star2_<?= $item['product_id'] ?>">
                                                <label for="star2_<?= $item['product_id'] ?>" title="Kém"><i class="fas fa-star"></i></label>
                                                <input type="radio" name="rating" value="1" id="star1_<?= $item['product_id'] ?>">
                                                <label for="star1_<?= $item['product_id'] ?>" title="Rất kém"><i class="fas fa-star"></i></label>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="comment_<?= $item['product_id'] ?>" class="form-label fw-bold">Nhận xét (không bắt buộc):</label>
                                            <textarea name="comment" id="comment_<?= $item['product_id'] ?>" class="form-control" rows="3" placeholder="Chia sẻ trải nghiệm của bạn về sản phẩm này..."></textarea>
                                        </div>
                                        
                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-paper-plane"></i> Gửi đánh giá
                                            </button>
                                            <button type="button" class="btn btn-secondary" onclick="skipReview(this)">
                                                Bỏ qua
                                            </button>
                                        </div>
                                    </form>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                        
                        <div class="mt-4">
                            <a href="<?= BASE_URL ?>order/history" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Quay lại lịch sử đơn hàng
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</section>

<style>
.review-product-card {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    border: 1px solid #e0e0e0;
}

.product-thumb {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
    margin-right: 15px;
}

.star-rating-input {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
    gap: 8px;
}

.star-rating-input input {
    display: none;
}

.star-rating-input label {
    cursor: pointer;
    font-size: 2.5rem;
    color: #ddd;
    transition: all 0.2s;
}

.star-rating-input label:hover,
.star-rating-input label:hover ~ label,
.star-rating-input input:checked ~ label {
    color: #ffc107;
    transform: scale(1.1);
}

.review-form {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
}
</style>

<script>
// Handle review form submission
document.querySelectorAll('.review-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const productId = this.dataset.productId;
        const rating = this.querySelector('input[name="rating"]:checked');
        
        if (!rating) {
            alert('Vui lòng chọn số sao đánh giá');
            return;
        }
        
        const formData = new FormData();
        formData.append('product_id', productId);
        formData.append('rating', rating.value);
        formData.append('comment', this.querySelector(`#comment_${productId}`).value);
        
        console.log('Sending review:', {
            product_id: productId,
            rating: rating.value,
            comment: formData.get('comment')
        });
        
        fetch('<?= BASE_URL ?>review/create', {
            method: 'POST',
            body: new URLSearchParams(formData)
        })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            if (data.success) {
                alert('Đánh giá thành công!');
                location.reload();
            } else {
                alert('Lỗi: ' + (data.message || 'Có lỗi xảy ra'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Có lỗi xảy ra: ' + error.message);
        });
    });
});

function skipReview(button) {
    const card = button.closest('.review-product-card');
    card.style.opacity = '0.5';
    card.querySelector('.review-form').style.display = 'none';
    
    const skippedMsg = document.createElement('div');
    skippedMsg.className = 'alert alert-secondary mt-3';
    skippedMsg.innerHTML = '<i class="fas fa-info-circle"></i> Đã bỏ qua đánh giá sản phẩm này';
    card.appendChild(skippedMsg);
}

function deleteReview(id) {
    if (!confirm('Bạn có chắc muốn xóa đánh giá này?')) {
        return;
    }
    
    fetch('<?= BASE_URL ?>review/delete/' + id, {
        method: 'POST'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Xóa đánh giá thành công!');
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
