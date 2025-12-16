<?php
$title = 'Quản lý sản phẩm - Admin';
$pageTitle = 'Quản lý sản phẩm';
$currentSection = 'products';
include __DIR__ . '/../layouts/header.php';
?>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php if ($_GET['success'] === 'created'): ?>
            Tạo sản phẩm thành công!
        <?php elseif ($_GET['success'] === 'updated'): ?>
            Cập nhật sản phẩm thành công!
        <?php endif; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="d-flex justify-content-between mb-3">
    <div>
        <form method="GET" action="<?= BASE_URL ?>admin/products" class="d-inline">
            <input type="text" name="search" class="form-control d-inline-block" style="width: 300px;" 
                   placeholder="Tìm kiếm sản phẩm..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-primary">Tìm kiếm</button>
        </form>
    </div>
    <a href="<?= BASE_URL ?>admin/products/create" class="btn btn-success">
        <i class="fas fa-plus"></i> Thêm sản phẩm mới
    </a>
</div>

<div class="table-responsive">
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Hình ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Giá</th>
                <th>Danh mục</th>
                <th>Tồn kho</th>
                <th>Lượt xem</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($products)): ?>
                <tr>
                    <td colspan="8" class="text-center">Không có sản phẩm nào.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= $product['id'] ?></td>
                        <td>
                            <?php if ($product['thumbnail']): ?>
                                <img src="<?= UPLOAD_URL . htmlspecialchars($product['thumbnail']) ?>" 
                                     alt="<?= htmlspecialchars($product['name']) ?>" 
                                     style="width: 60px; height: 60px; object-fit: cover;">
                            <?php else: ?>
                                <i class="fas fa-cube fa-2x text-muted"></i>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($product['name']) ?></td>
                        <td><?= number_format($product['price'], 0, ',', '.') ?> đ</td>
                        <td><?= htmlspecialchars($product['category'] ?? '-') ?></td>
                        <td><?= $product['stock'] ?></td>
                        <td><?= $product['views'] ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>admin/products/detail/<?= $product['id'] ?>" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="<?= BASE_URL ?>admin/products/edit/<?= $product['id'] ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="btn btn-sm btn-danger" onclick="deleteProduct(<?= $product['id'] ?>)">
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
                    <?php $prevPage = $currentPage - 1; ?>
                    <a class="page-link" href="<?= BASE_URL ?>admin/products<?= $prevPage > 1 ? '/page/' . $prevPage : '' ?><?= $search ? '?search=' . urlencode($search) : '' ?>">Trước</a>
                </li>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                    <a class="page-link" href="<?= BASE_URL ?>admin/products<?= $i > 1 ? '/page/' . $i : '' ?><?= $search ? '?search=' . urlencode($search) : '' ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
            
            <?php if ($currentPage < $totalPages): ?>
                <li class="page-item">
                    <?php $nextPage = $currentPage + 1; ?>
                    <a class="page-link" href="<?= BASE_URL ?>admin/products/page/<?= $nextPage ?><?= $search ? '?search=' . urlencode($search) : '' ?>">Sau</a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
<?php endif; ?>

<script>
function deleteProduct(id) {
    if (!confirm('Bạn có chắc muốn xóa sản phẩm này?')) {
        return;
    }
    
    fetch('<?= BASE_URL ?>admin/products/delete/' + id, {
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






