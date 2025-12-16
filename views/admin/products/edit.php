<?php
$title = 'Sửa sản phẩm - Admin';
$pageTitle = 'Sửa sản phẩm';
$currentPage = 'products';
include __DIR__ . '/../layouts/header.php';
?>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>admin/products/edit/<?= $product['id'] ?>" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="name" class="form-label">Tên sản phẩm *</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Mô tả *</label>
                        <textarea class="form-control" id="description" name="description" rows="5" required><?= htmlspecialchars($product['description']) ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="price" class="form-label">Giá gốc (đ) *</label>
                            <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" value="<?= $product['price'] ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="discount" class="form-label">Giảm giá (%)</label>
                            <input type="number" class="form-control" id="discount" name="discount" step="1" min="0" max="100" value="<?= $product['discount'] ?? 0 ?>">
                            <small class="form-text text-muted">Nhập 0 nếu không giảm giá</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="stock" class="form-label">Số lượng tồn kho *</label>
                            <input type="number" class="form-control" id="stock" name="stock" min="0" value="<?= $product['stock'] ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-3" id="price-preview" style="<?= ($product['discount'] ?? 0) > 0 ? '' : 'display: none;' ?>">
                        <div class="alert alert-info">
                            <strong>Giá sau giảm:</strong> <span id="final-price">
                                <?php 
                                $discount = $product['discount'] ?? 0;
                                if ($discount > 0) {
                                    echo number_format($product['price'] * (1 - $discount / 100), 0, ',', '.');
                                }
                                ?>
                            </span> đ
                            <span class="text-muted">(Tiết kiệm: <span id="save-amount">
                                <?php 
                                if ($discount > 0) {
                                    echo number_format($product['price'] * ($discount / 100), 0, ',', '.');
                                }
                                ?>
                            </span> đ)</span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="category" class="form-label">Danh mục</label>
                        <input type="text" class="form-control" id="category" name="category" value="<?= htmlspecialchars($product['category'] ?? '') ?>" list="categories">
                        <datalist id="categories">
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= htmlspecialchars($cat) ?>">
                            <?php endforeach; ?>
                        </datalist>
                    </div>
                    
                    <div class="mb-3">
                        <label for="model_file" class="form-label">File mô hình 3D (.glb, .gltf) - Tùy chọn</label>
                        <input type="file" class="form-control" id="model_file" name="model_file" accept=".glb,.gltf">
                        <small class="form-text text-muted">
                            Tùy chọn - Để trống nếu không muốn thay đổi. 
                            Hiện tại: 
                            <?php if ($product['model_file']): ?>
                                <a href="<?= UPLOAD_URL . htmlspecialchars($product['model_file']) ?>" target="_blank"><?= htmlspecialchars($product['model_file']) ?></a>
                            <?php else: ?>
                                <span class="text-warning">Không có mô hình 3D (chỉ hiển thị hình ảnh)</span>
                            <?php endif; ?>
                        </small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="thumbnail" class="form-label">Hình ảnh thumbnail (.jpg, .png)</label>
                        <input type="file" class="form-control" id="thumbnail" name="thumbnail" accept=".jpg,.jpeg,.png,.gif">
                        <small class="form-text text-muted">Để trống nếu không muốn thay đổi. Hiện tại: 
                            <?php if ($product['thumbnail']): ?>
                                <img src="<?= UPLOAD_URL . htmlspecialchars($product['thumbnail']) ?>" style="max-width: 100px; max-height: 100px;">
                            <?php else: ?>
                                Không có
                            <?php endif; ?>
                        </small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Ảnh sản phẩm hiện có</label>
                        <div class="d-flex flex-wrap gap-2 mb-2" id="existing-images">
                            <?php if (!empty($productImages)): ?>
                                <?php foreach ($productImages as $img): ?>
                                    <div class="position-relative" style="width: 100px; height: 100px;" data-image-id="<?= $img['id'] ?>">
                                        <img src="<?= UPLOAD_URL . htmlspecialchars($img['image_path']) ?>" 
                                             style="width: 100%; height: 100%; object-fit: cover; border-radius: 5px; border: 2px solid #ddd;">
                                        <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0" 
                                                style="padding: 2px 6px; font-size: 12px;"
                                                onclick="deleteProductImage(<?= $img['id'] ?>)">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-muted">Chưa có ảnh bổ sung</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="images" class="form-label">Thêm ảnh mới (.jpg, .png)</label>
                        <input type="file" class="form-control" id="images" name="images[]" accept=".jpg,.jpeg,.png,.gif" multiple>
                        <small class="form-text text-muted">Có thể chọn nhiều ảnh cùng lúc để thêm vào gallery</small>
                        <div id="image-preview" class="mt-2 d-flex flex-wrap gap-2"></div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                    <a href="<?= BASE_URL ?>admin/products" class="btn btn-secondary">Hủy</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Preview multiple images
document.addEventListener('DOMContentLoaded', function() {
    const imagesInput = document.getElementById('images');
    const imagePreview = document.getElementById('image-preview');
    
    if (imagesInput && imagePreview) {
        imagesInput.addEventListener('change', function(e) {
            imagePreview.innerHTML = '';
            const files = e.target.files;
            
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const div = document.createElement('div');
                        div.style.cssText = 'position: relative; width: 100px; height: 100px;';
                        div.innerHTML = `<img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 5px; border: 2px solid #ddd;">`;
                        imagePreview.appendChild(div);
                    };
                    reader.readAsDataURL(file);
                }
            }
        });
    }
    
    // Calculate and preview final price
    const priceInput = document.getElementById('price');
    const discountInput = document.getElementById('discount');
    const pricePreview = document.getElementById('price-preview');
    const finalPriceSpan = document.getElementById('final-price');
    const saveAmountSpan = document.getElementById('save-amount');
    
    function updatePricePreview() {
        const price = parseFloat(priceInput.value) || 0;
        const discount = parseFloat(discountInput.value) || 0;
        
        if (discount > 0 && price > 0) {
            const saveAmount = price * (discount / 100);
            const finalPrice = price - saveAmount;
            
            finalPriceSpan.textContent = finalPrice.toLocaleString('vi-VN');
            saveAmountSpan.textContent = saveAmount.toLocaleString('vi-VN');
            pricePreview.style.display = 'block';
        } else {
            pricePreview.style.display = 'none';
        }
    }
    
    if (priceInput && discountInput) {
        priceInput.addEventListener('input', updatePricePreview);
        discountInput.addEventListener('input', updatePricePreview);
    }
});

function deleteProductImage(imageId) {
    if (!confirm('Bạn có chắc muốn xóa ảnh này?')) {
        return;
    }
    
    fetch('<?= BASE_URL ?>admin/products/delete-image/' + imageId, {
        method: 'POST'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const imageElement = document.querySelector(`[data-image-id="${imageId}"]`);
            if (imageElement) {
                imageElement.remove();
            }
            alert('Đã xóa ảnh thành công');
        } else {
            alert('Xóa ảnh thất bại: ' + (data.message || 'Lỗi không xác định'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra khi xóa ảnh');
    });
}
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>







