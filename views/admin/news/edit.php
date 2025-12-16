<?php
$title = 'Sửa tin tức - Admin';
$pageTitle = 'Sửa tin tức';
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
                <form method="POST" action="<?= BASE_URL ?>admin/news/edit/<?= $news['id'] ?>" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="title" class="form-label">Tiêu đề *</label>
                        <input type="text" class="form-control" id="title" name="title" required 
                               value="<?= htmlspecialchars($news['title']) ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Slug (URL)</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($news['slug']) ?>" disabled>
                        <small class="form-text text-muted">Slug sẽ tự động cập nhật khi thay đổi tiêu đề</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="excerpt" class="form-label">Tóm tắt</label>
                        <textarea class="form-control" id="excerpt" name="excerpt" rows="3"><?= htmlspecialchars($news['excerpt'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="content" class="form-label">Nội dung *</label>
                        <textarea class="form-control" id="content" name="content" rows="15" required><?= htmlspecialchars($news['content']) ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Hình ảnh đại diện</label>
                        <?php if ($news['image']): ?>
                            <div class="mb-2">
                                <img src="<?= UPLOAD_URL . htmlspecialchars($news['image']) ?>" 
                                     alt="Current image" 
                                     style="max-width: 200px; max-height: 150px; border-radius: 4px;">
                                <br><small class="text-muted">Hình ảnh hiện tại</small>
                            </div>
                        <?php endif; ?>
                        <input type="file" class="form-control" id="image" name="image" accept=".jpg,.jpeg,.png,.gif">
                        <small class="form-text text-muted">Để trống nếu không muốn thay đổi hình ảnh</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Trạng thái</label>
                        <select class="form-control" id="status" name="status">
                            <option value="published" <?= $news['status'] === 'published' ? 'selected' : '' ?>>Đã xuất bản</option>
                            <option value="draft" <?= $news['status'] === 'draft' ? 'selected' : '' ?>>Bản nháp</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted">
                            <strong>Thông tin:</strong><br>
                            Tác giả: <?= htmlspecialchars($news['author_name'] ?? 'N/A') ?><br>
                            Lượt xem: <?= $news['views'] ?><br>
                            Ngày tạo: <?= date('d/m/Y H:i', strtotime($news['created_at'])) ?><br>
                            Cập nhật: <?= date('d/m/Y H:i', strtotime($news['updated_at'])) ?>
                        </small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Cập nhật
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
                    <li><i class="fas fa-info-circle text-primary"></i> Thay đổi tiêu đề sẽ tự động tạo slug mới</li>
                    <li><i class="fas fa-info-circle text-primary"></i> Nếu slug trùng, sẽ tự động thêm số</li>
                    <li><i class="fas fa-info-circle text-primary"></i> Không chọn file mới sẽ giữ nguyên hình ảnh cũ</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>







