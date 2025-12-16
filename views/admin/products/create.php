<?php
$title = 'Thêm sản phẩm - Admin';
$pageTitle = 'Thêm sản phẩm mới';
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
                <form method="POST" action="<?= BASE_URL ?>admin/products/create" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="name" class="form-label">Tên sản phẩm *</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Mô tả *</label>
                        <textarea class="form-control" id="description" name="description" rows="5" required></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="price" class="form-label">Giá gốc (đ) *</label>
                            <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="discount" class="form-label">Giảm giá (%)</label>
                            <input type="number" class="form-control" id="discount" name="discount" step="1" min="0" max="100" value="0">
                            <small class="form-text text-muted">Nhập 0 nếu không giảm giá</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="stock" class="form-label">Số lượng tồn kho *</label>
                            <input type="number" class="form-control" id="stock" name="stock" min="0" required>
                        </div>
                    </div>
                    
                    <div class="mb-3" id="price-preview" style="display: none;">
                        <div class="alert alert-info">
                            <strong>Giá sau giảm:</strong> <span id="final-price">0</span> đ
                            <span class="text-muted">(Tiết kiệm: <span id="save-amount">0</span> đ)</span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="category" class="form-label">Danh mục</label>
                        <input type="text" class="form-control" id="category" name="category" list="categories">
                        <datalist id="categories">
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= htmlspecialchars($cat) ?>">
                            <?php endforeach; ?>
                        </datalist>
                    </div>
                    
                    <div class="mb-3">
                        <label for="model_file" class="form-label">File mô hình 3D (.glb, .gltf)</label>
                        <input type="file" class="form-control" id="model_file" name="model_file" accept=".glb,.gltf">
                        <small class="form-text text-muted">Tùy chọn - Chỉ chấp nhận file .glb hoặc .gltf. Để trống nếu không có mô hình 3D.</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="thumbnail" class="form-label">Hình ảnh thumbnail (.jpg, .png) *</label>
                        <input type="file" class="form-control" id="thumbnail" name="thumbnail" accept=".jpg,.jpeg,.png,.gif" required>
                        <small class="form-text text-muted">Ảnh đại diện chính của sản phẩm</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="images" class="form-label">Thêm nhiều ảnh sản phẩm (.jpg, .png)</label>
                        <input type="file" class="form-control" id="images" name="images[]" accept=".jpg,.jpeg,.png,.gif" multiple>
                        <small class="form-text text-muted">Có thể chọn nhiều ảnh cùng lúc. Các ảnh này sẽ hiển thị trong gallery của sản phẩm.</small>
                        <div id="image-preview" class="mt-2 d-flex flex-wrap gap-2"></div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" id="submitBtn">Tạo sản phẩm</button>
                    <a href="<?= BASE_URL ?>admin/products" class="btn btn-secondary">Hủy</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Prevent double submit
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form[method="POST"]');
    const submitBtn = document.getElementById('submitBtn');
    let isSubmitting = false;
    
    if (form && submitBtn) {
        form.addEventListener('submit', function(e) {
            if (isSubmitting) {
                e.preventDefault();
                return false;
            }
            
            isSubmitting = true;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Đang xử lý...';
        });
    }
    
    // Preview multiple images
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
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>



