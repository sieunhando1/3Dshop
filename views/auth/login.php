<?php
$title = 'Đăng nhập - Ân Mô Hình';
include __DIR__ . '/../layouts/header.php';
?>

<section class="content">
    <section class="grid" style="padding: 40px 0; max-width: 500px;">
        <div class="card">
            <div class="card-body">
                <h2 class="card-title text-center mb-4">Đăng nhập</h2>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                
                <?php if (isset($success)): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>
                
                <form method="POST" action="<?= BASE_URL ?>auth/login">
                    <div class="mb-3">
                        <label for="username" class="form-label">Tên đăng nhập</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Mật khẩu</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Đăng nhập</button>
                </form>
                
                <div class="text-center mt-3">
                    <p>Chưa có tài khoản? <a href="<?= BASE_URL ?>auth/register">Đăng ký ngay</a></p>
                </div>
            </div>
        </div>
    </section>
</section>

<?php include __DIR__ . '/../layouts/footer.php'; ?>







