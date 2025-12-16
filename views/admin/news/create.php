<?php
$title = 'Thêm tin tức - Admin';
$pageTitle = 'Thêm tin tức mới';
$currentPage = 'news';
include __DIR__ . '/../layouts/header.php';
?>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>admin/news/create" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="title" class="form-label">Tiêu đề *</label>
                        <input type="text" class="form-control" id="title" name="title" required 
                               placeholder="Nhập tiêu đề tin tức">
                    </div>
                    
                    <div class="mb-3">
                        <label for="excerpt" class="form-label">Tóm tắt</label>
                        <textarea class="form-control" id="excerpt" name="excerpt" rows="3" 
                                  placeholder="Tóm tắt ngắn gọn về tin tức (hiển thị ở danh sách)"></textarea>
                        <small class="form-text text-muted">Tóm tắt sẽ được hiển thị ở danh sách tin tức</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="content" class="form-label">Nội dung *</label>
                        <textarea class="form-control" id="content" name="content" rows="15" required 
                                  placeholder="Nhập nội dung tin tức (có thể dùng HTML)"></textarea>
                        <small class="form-text text-muted">Có thể sử dụng HTML để định dạng nội dung</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Hình ảnh đại diện</label>
                        <input type="file" class="form-control" id="image" name="image" accept=".jpg,.jpeg,.png,.gif">
                        <small class="form-text text-muted">Chỉ chấp nhận file hình ảnh (.jpg, .png, .gif)</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Trạng thái</label>
                        <select class="form-control" id="status" name="status">
                            <option value="published" selected>Đã xuất bản</option>
                            <option value="draft">Bản nháp</option>
                        </select>
                        <small class="form-text text-muted">Bản nháp sẽ không hiển thị công khai</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Tạo tin tức
                    </button>
                    <a href="<?= BASE_URL ?>admin/news" class="btn btn-secondary">Hủy</a>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Hướng dẫn</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li><i class="fas fa-info-circle text-primary"></i> Tiêu đề sẽ tự động tạo slug cho URL</li>
                    <li><i class="fas fa-info-circle text-primary"></i> Tóm tắt nên ngắn gọn, khoảng 100-200 ký tự</li>
                    <li><i class="fas fa-info-circle text-primary"></i> Nội dung có thể sử dụng HTML</li>
                    <li><i class="fas fa-info-circle text-primary"></i> Hình ảnh sẽ tự động resize nếu cần</li>
                    <li><i class="fas fa-info-circle text-primary"></i> Bản nháp chỉ admin mới thấy</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>







