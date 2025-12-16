<?php
$title = 'Thanh toán - 3D Shop';
include __DIR__ . '/../layouts/header.php';
?>

<section class="content">
    <section class="grid" style="padding: 20px 0;">
        <h2 class="mb-4">Thanh toán</h2>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Thông tin giao hàng</h4>
                        <form method="POST" action="<?= BASE_URL ?>order/checkout">
                            <input type="hidden" name="selected_items" value="<?= htmlspecialchars(isset($selectedIds) ? implode(',', $selectedIds) : '') ?>">
                            <div class="mb-3">
                                <label for="phone" class="form-label">Số điện thoại *</label>
                                <input type="tel" class="form-control" id="phone" name="phone" placeholder="Nhập số điện thoại" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="address" class="form-label">Địa chỉ giao hàng *</label>
                                <textarea class="form-control" id="address" name="address" rows="3" placeholder="Nhập địa chỉ giao hàng" required><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="note" class="form-label">Ghi chú</label>
                                <textarea class="form-control" id="note" name="note" rows="3" placeholder="Ghi chú thêm (tùy chọn)"><?= htmlspecialchars($_POST['note'] ?? '') ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Phương thức thanh toán</label>
                                <div class="form-check">
                                    <input class="form-check-input payment-method" type="radio" name="payment_method" id="cod" value="cod" checked>
                                    <label class="form-check-label" for="cod">
                                        Thanh toán khi nhận hàng (COD)
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input payment-method" type="radio" name="payment_method" id="qr" value="qr">
                                    <label class="form-check-label" for="qr">
                                        <i class="fas fa-qrcode"></i> Quét mã QR
                                    </label>
                                </div>
                            </div>
                            
                            <!-- QR Code Display Area -->
                            <div id="qr-payment-section" class="qr-payment-section" style="display: none;">
                                <div class="card border-primary">
                                    <div class="card-body text-center">
                                        <h5 class="card-title text-primary mb-3">
                                            <i class="fas fa-qrcode"></i> Thanh toán qua QR Code
                                        </h5>
                                        <div class="qr-code-container mb-3">
                                            <img id="qr-code-image" src="" alt="QR Code" class="img-fluid" style="max-width: 300px; border: 2px solid #ddd; border-radius: 8px; padding: 10px; background: #fff;">
                                        </div>
                                        <div class="bank-info">
                                            <p class="mb-1"><strong>Ngân hàng:</strong> <?= BANK_NAME ?></p>
                                            <p class="mb-1"><strong>Số tài khoản:</strong> <span class="text-primary"><?= BANK_ACCOUNT_NUMBER ?></span></p>
                                            <p class="mb-1"><strong>Chủ tài khoản:</strong> <?= BANK_ACCOUNT_HOLDER ?></p>
                                            <p class="mb-1"><strong>Số tiền:</strong> <span class="text-danger fw-bold"><?= number_format($total, 0, ',', '.') ?> đ</span></p>
                                            <p class="mb-0 text-muted"><small>Nội dung: Đơn hàng 3D Shop</small></p>
                                        </div>
                                        <div class="alert alert-info mt-3 mb-0">
                                            <i class="fas fa-info-circle"></i> Vui lòng quét mã QR và chuyển khoản đúng số tiền. Sau khi chuyển khoản, vui lòng nhấn nút "Đã chuyển khoản" bên dưới.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-lg" id="submit-btn">Đặt hàng</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Đơn hàng của bạn</h5>
                        <ul class="list-unstyled">
                            <?php foreach ($items as $item): ?>
                                <li class="mb-2">
                                    <div class="d-flex justify-content-between">
                                        <span><?= htmlspecialchars($item['name']) ?> x <?= $item['quantity'] ?></span>
                                        <span><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?> đ</span>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong>Tổng cộng:</strong>
                            <strong class="text-primary"><?= number_format($total, 0, ',', '.') ?> đ</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentMethods = document.querySelectorAll('.payment-method');
    const qrSection = document.getElementById('qr-payment-section');
    const qrImage = document.getElementById('qr-code-image');
    const submitBtn = document.getElementById('submit-btn');
    
    // Generate QR code data
    const totalAmount = <?= $total ?>;
    const bankInfo = {
        bank: '<?= BANK_NAME ?>',
        account: '<?= BANK_ACCOUNT_NUMBER ?>',
        holder: '<?= BANK_ACCOUNT_HOLDER ?>',
        amount: totalAmount,
        content: 'Don hang 3D Shop'
    };
    
    // Create QR code text (VietQR format or simple text)
    // Format: Bank transfer info
    const qrText = `STK: ${bankInfo.account}\nCTK: ${bankInfo.holder}\nNH: ${bankInfo.bank}\nST: ${totalAmount.toLocaleString('vi-VN')} VND\nND: ${bankInfo.content}`;
    
    // Generate QR code using API
    const qrCodeUrl = `https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=${encodeURIComponent(qrText)}`;
    qrImage.src = qrCodeUrl;
    
    // Handle payment method change
    paymentMethods.forEach(method => {
        method.addEventListener('change', function() {
            if (this.value === 'qr') {
                qrSection.style.display = 'block';
                submitBtn.innerHTML = '<i class="fas fa-check"></i> Đã chuyển khoản - Đặt hàng';
            } else {
                qrSection.style.display = 'none';
                submitBtn.innerHTML = 'Đặt hàng';
            }
        });
    });
});
</script>

<style>
.qr-payment-section {
    margin: 20px 0;
    animation: fadeIn 0.3s ease-in;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.bank-info {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    margin: 15px 0;
}

.bank-info p {
    font-size: 0.95rem;
}

.qr-code-container {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 15px;
    background: #fff;
    border-radius: 8px;
}

#qr-code-image {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
</style>

<?php include __DIR__ . '/../layouts/footer.php'; ?>


