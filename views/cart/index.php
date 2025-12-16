<?php
$title = 'Giỏ hàng - 3D Shop';
include __DIR__ . '/../layouts/header.php';
?>

<section class="content">
    <section class="grid" style="padding: 20px 0;">
        <h2 class="mb-4">Giỏ hàng của tôi</h2>
        
        <?php if (!empty($cartError)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($cartError) ?></div>
        <?php endif; ?>
        
        <?php if (empty($items)): ?>
            <div class="alert alert-info">
                Giỏ hàng của bạn đang trống. <a href="<?= BASE_URL ?>shop">Tiếp tục mua sắm</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">
                                <input type="checkbox" id="select-all" class="form-check-input" checked>
                            </th>
                            <th>Sản phẩm</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td class="text-center">
                                    <input type="checkbox"
                                           class="form-check-input item-select"
                                           data-product-id="<?= $item['product_id'] ?>"
                                           data-price="<?= $item['price'] ?>"
                                           data-quantity="<?= $item['quantity'] ?>"
                                           checked>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php if ($item['thumbnail']): ?>
                                            <img src="<?= UPLOAD_URL . htmlspecialchars($item['thumbnail']) ?>" 
                                                 alt="<?= htmlspecialchars($item['name']) ?>" 
                                                 style="width: 80px; height: 80px; object-fit: cover; margin-right: 15px;">
                                        <?php endif; ?>
                                        <div>
                                            <strong><?= htmlspecialchars($item['name']) ?></strong>
                                            <?php 
                                            $discount = $item['discount'] ?? 0;
                                            if ($discount > 0): 
                                            ?>
                                                <span class="badge bg-danger ms-2">-<?= number_format($discount, 0) ?>%</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php 
                                    $discount = $item['discount'] ?? 0;
                                    $originalPrice = $item['price'];
                                    $finalPrice = Product::calculateFinalPrice($originalPrice, $discount);
                                    ?>
                                    
                                    <?php if ($discount > 0): ?>
                                        <div>
                                            <strong class="text-danger"><?= number_format($finalPrice, 0, ',', '.') ?> đ</strong>
                                            <div><small class="text-muted text-decoration-line-through"><?= number_format($originalPrice, 0, ',', '.') ?> đ</small></div>
                                        </div>
                                    <?php else: ?>
                                        <?= number_format($originalPrice, 0, ',', '.') ?> đ
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <input type="number" 
                                           class="form-control quantity-input" 
                                           value="<?= $item['quantity'] ?>" 
                                           min="1" 
                                           max="<?= $item['stock'] ?>"
                                           data-product-id="<?= $item['product_id'] ?>"
                                           data-price="<?= $finalPrice ?>"
                                           style="width: 80px;">
                                </td>
                                <td class="item-total"><?= number_format($finalPrice * $item['quantity'], 0, ',', '.') ?> đ</td>
                                <td>
                                    <button class="btn btn-danger btn-sm" onclick="removeItem(<?= $item['product_id'] ?>)">
                                        <i class="fas fa-trash"></i> Xóa
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end"><strong>Tổng cộng:</strong></td>
                            <td colspan="2"><strong class="text-primary" id="cart-total"><?= number_format($total, 0, ',', '.') ?> đ</strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mt-4 gap-3">
                <div class="text-muted">
                    Tổng giá trị đã chọn:
                    <strong class="text-primary" id="selected-total"><?= number_format($total, 0, ',', '.') ?> đ</strong>
                </div>
                <div class="d-flex flex-column flex-sm-row gap-2 ms-md-auto">
                    <a href="<?= BASE_URL ?>shop" class="btn btn-secondary">Tiếp tục mua sắm</a>
                    <button type="button" class="btn btn-primary btn-lg" id="checkout-btn">Thanh toán</button>
                </div>
            </div>
        <?php endif; ?>
    </section>
</section>

<script>
document.querySelectorAll('.quantity-input').forEach(input => {
    input.addEventListener('change', function() {
        const productId = this.dataset.productId;
        const quantity = this.value;
        updateQuantity(productId, quantity);
    });
});

function updateQuantity(productId, quantity) {
    fetch('<?= BASE_URL ?>cart/update', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'product_id=' + productId + '&quantity=' + quantity
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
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

function removeItem(productId) {
    if (!confirm('Bạn có chắc muốn xóa sản phẩm này?')) {
        return;
    }
    
    fetch('<?= BASE_URL ?>cart/remove', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'product_id=' + productId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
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

const BASE_URL = '<?= BASE_URL ?>';
const selectAllCheckbox = document.getElementById('select-all');
const itemCheckboxes = document.querySelectorAll('.item-select');
const checkoutBtn = document.getElementById('checkout-btn');
const selectedTotalEl = document.getElementById('selected-total');

function formatCurrency(value) {
    return new Intl.NumberFormat('vi-VN').format(value) + ' đ';
}

function updateSelectedState() {
    if (!itemCheckboxes.length) {
        return;
    }
    
    let total = 0;
    let selectedCount = 0;
    
    itemCheckboxes.forEach(cb => {
        if (cb.checked) {
            selectedCount++;
            const price = Number(cb.dataset.price || 0);
            const quantity = Number(cb.dataset.quantity || 0);
            total += price * quantity;
        }
    });
    
    if (selectedTotalEl) {
        selectedTotalEl.textContent = formatCurrency(total);
    }
    
    if (checkoutBtn) {
        checkoutBtn.disabled = selectedCount === 0;
    }
    
    if (selectAllCheckbox) {
        selectAllCheckbox.checked = selectedCount === itemCheckboxes.length;
        selectAllCheckbox.indeterminate = selectedCount > 0 && selectedCount < itemCheckboxes.length;
    }
}

if (selectAllCheckbox) {
    selectAllCheckbox.addEventListener('change', function() {
        itemCheckboxes.forEach(cb => {
            cb.checked = this.checked;
        });
        updateSelectedState();
    });
}

itemCheckboxes.forEach(cb => {
    cb.addEventListener('change', updateSelectedState);
});

if (checkoutBtn) {
    checkoutBtn.addEventListener('click', function() {
        const selectedIds = Array.from(itemCheckboxes)
            .filter(cb => cb.checked)
            .map(cb => cb.dataset.productId);
        
        if (!selectedIds.length) {
            alert('Vui lòng chọn ít nhất một sản phẩm để thanh toán.');
            return;
        }
        
        const params = new URLSearchParams();
        params.set('items', selectedIds.join(','));
        window.location.href = BASE_URL + 'order/checkout?' + params.toString();
    });
}

updateSelectedState();
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>






