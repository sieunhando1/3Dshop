<?php
$title = 'Quản lý tin tức - Admin';
$pageTitle = 'Quản lý tin tức';
$currentPage = 'news';
include __DIR__ . '/../layouts/header.php';
?>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php if ($_GET['success'] === 'created'): ?>
            Tạo tin tức thành công!
        <?php elseif ($_GET['success'] === 'updated'): ?>
            Cập nhật tin tức thành công!
        <?php elseif ($_GET['success'] === 'deleted'): ?>
            Xóa tin tức thành công!
        <?php endif; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-3">
    <form method="GET" action="<?= BASE_URL ?>admin/news" class="d-flex flex-wrap gap-2 align-items-center">
        <input type="text" name="search" class="form-control" style="min-width: 240px;" 
               placeholder="Tìm kiếm tin tức..." value="<?= htmlspecialchars($search ?? '') ?>">
        <select name="status" class="form-select" style="min-width: 160px;">
            <option value="all" <?= ($status ?? 'all') === 'all' ? 'selected' : '' ?>>Tất cả trạng thái</option>
            <option value="published" <?= ($status ?? '') === 'published' ? 'selected' : '' ?>>Đã xuất bản</option>
            <option value="draft" <?= ($status ?? '') === 'draft' ? 'selected' : '' ?>>Bản nháp</option>
        </select>
        <button type="submit" class="btn btn-primary">Lọc</button>
    </form>
    <div class="text-md-end">
        <a href="<?= BASE_URL ?>admin/news/create" class="btn btn-success">
            <i class="fas fa-plus"></i> Thêm tin tức mới
        </a>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Hình ảnh</th>
                <th>Tiêu đề</th>
                <th>Tác giả</th>
                <th>Trạng thái</th>
                <th>Lượt xem</th>
                <th>Ngày tạo</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($news)): ?>
                <tr>
                    <td colspan="8" class="text-center">Không có tin tức nào.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($news as $item): ?>
                    <tr>
                        <td><?= $item['id'] ?></td>
                        <td>
                            <?php if ($item['image']): ?>
                                <img src="<?= UPLOAD_URL . htmlspecialchars($item['image']) ?>" 
                                     alt="<?= htmlspecialchars($item['title']) ?>" 
                                     style="width: 80px; height: 60px; object-fit: cover; object-position: center; border-radius: 4px;">
                            <?php else: ?>
                                <i class="fas fa-image fa-2x text-muted"></i>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?= htmlspecialchars($item['title']) ?></strong>
                            <?php if ($item['excerpt']): ?>
                                <br><small class="text-muted"><?= htmlspecialchars(mb_substr($item['excerpt'], 0, 60)) ?>...</small>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($item['author_name'] ?? 'N/A') ?></td>
                        <td>
                            <?php if ($item['status'] === 'published'): ?>
                                <span class="badge bg-success">Đã xuất bản</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Bản nháp</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $item['views'] ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($item['created_at'])) ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>admin/news/detail/<?= $item['id'] ?>" class="btn btn-sm btn-primary" title="Xem chi tiết">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="<?= BASE_URL ?>admin/news/edit/<?= $item['id'] ?>" class="btn btn-sm btn-warning" title="Sửa">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="btn btn-sm btn-danger" onclick="deleteNews(<?= $item['id'] ?>)" title="Xóa">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if ($totalPages > 1): ?>
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center">
            <?php if ($currentPage > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="<?= BASE_URL ?>admin/news?page=<?= $currentPage - 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $status ? '&status=' . urlencode($status) : '' ?>">Trước</a>
                </li>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                    <a class="page-link" href="<?= BASE_URL ?>admin/news?page=<?= $i ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $status ? '&status=' . urlencode($status) : '' ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
            
            <?php if ($currentPage < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link" href="<?= BASE_URL ?>admin/news?page=<?= $currentPage + 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $status ? '&status=' . urlencode($status) : '' ?>">Sau</a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
<?php endif; ?>

<script>
function deleteNews(id) {
    if (!confirm('Bạn có chắc muốn xóa tin tức này?')) {
        return;
    }
    
    fetch('<?= BASE_URL ?>admin/news/delete/' + id, {
        method: 'POST'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Xóa thất bại');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra');
    });
}
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>






