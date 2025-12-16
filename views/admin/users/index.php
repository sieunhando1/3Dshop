<?php
$title = 'Quản lý người dùng - Admin';
$pageTitle = 'Quản lý người dùng';
$currentPage = 'users';
include __DIR__ . '/../layouts/header.php';
?>

<div class="mb-3">
    <form method="GET" action="<?= BASE_URL ?>admin/users" class="d-inline">
        <input type="text" name="search" class="form-control d-inline-block" style="width: 300px;" 
               placeholder="Tìm kiếm người dùng..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn btn-primary">Tìm kiếm</button>
    </form>
</div>

<div class="table-responsive">
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên đăng nhập</th>
                <th>Email</th>
                <th>Vai trò</th>
                <th>Ngày đăng ký</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
                <tr>
                    <td colspan="6" class="text-center">Không có người dùng nào.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= $user['id'] ?></td>
                        <td><?= htmlspecialchars($user['username']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td>
                            <select class="form-select form-select-sm role-select" data-user-id="<?= $user['id'] ?>">
                                <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>User</option>
                                <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                            </select>
                        </td>
                        <td><?= date('d/m/Y H:i', strtotime($user['created_at'])) ?></td>
                        <td>
                            <button class="btn btn-sm btn-danger" onclick="deleteUser(<?= $user['id'] ?>)" <?= $user['id'] == $_SESSION['user_id'] ? 'disabled' : '' ?>>
                                <i class="fas fa-trash"></i> Xóa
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
                    <a class="page-link" href="<?= BASE_URL ?>admin/users?page=<?= $currentPage - 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?>">Trước</a>
                </li>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                    <a class="page-link" href="<?= BASE_URL ?>admin/users?page=<?= $i ?><?= $search ? '&search=' . urlencode($search) : '' ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
            
            <?php if ($currentPage < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link" href="<?= BASE_URL ?>admin/users?page=<?= $currentPage + 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?>">Sau</a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
<?php endif; ?>

<script>
document.querySelectorAll('.role-select').forEach(select => {
    select.addEventListener('change', function() {
        const userId = this.dataset.userId;
        const role = this.value;
        
        fetch('<?= BASE_URL ?>admin/users/update-role', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'user_id=' + userId + '&role=' + role
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Cập nhật vai trò thành công!');
            } else {
                alert(data.message || 'Cập nhật thất bại');
                location.reload();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Có lỗi xảy ra');
            location.reload();
        });
    });
});

function deleteUser(id) {
    if (!confirm('Bạn có chắc muốn xóa người dùng này?')) {
        return;
    }
    
    fetch('<?= BASE_URL ?>admin/users/delete/' + id, {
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







