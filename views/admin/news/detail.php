<?php
$title = htmlspecialchars($news['title']) . ' - Chi tiết tin tức - Admin';
$pageTitle = 'Chi tiết tin tức';
$currentPage = 'news';
include __DIR__ . '/../layouts/header.php';
?>

<div class="news-detail-admin">
    <div class="detail-header">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0"><?= htmlspecialchars($news['title']) ?></h2>
            <button onclick="window.location.href='<?= BASE_URL ?>admin/news'" class="btn-close-detail" title="Đóng">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="news-meta-info">
            <span class="meta-badge">
                <i class="fas fa-calendar"></i> 
                <?= date('d/m/Y H:i', strtotime($news['created_at'])) ?>
            </span>
            <span class="meta-badge">
                <i class="fas fa-eye"></i> 
                <?= $news['views'] ?> lượt xem
            </span>
            <?php if ($news['author_name']): ?>
                <span class="meta-badge">
                    <i class="fas fa-user"></i> 
                    <?= htmlspecialchars($news['author_name']) ?>
                </span>
            <?php endif; ?>
            <span class="meta-badge">
                <?php if ($news['status'] === 'published'): ?>
                    <span class="badge bg-success">Đã xuất bản</span>
                <?php else: ?>
                    <span class="badge bg-secondary">Bản nháp</span>
                <?php endif; ?>
            </span>
        </div>
    </div>
    
    <div class="detail-content">
        <?php if ($news['image']): ?>
            <div class="featured-image-container">
                <img src="<?= UPLOAD_URL . htmlspecialchars($news['image']) ?>" 
                     alt="<?= htmlspecialchars($news['title']) ?>" 
                     class="featured-image">
            </div>
        <?php endif; ?>
        
        <?php if ($news['excerpt']): ?>
            <div class="excerpt-section">
                <h5>Tóm tắt:</h5>
                <p class="excerpt-text"><?= htmlspecialchars($news['excerpt']) ?></p>
            </div>
        <?php endif; ?>
        
        <div class="content-section">
            <h5>Nội dung:</h5>
            <div class="content-text">
                <?= nl2br(htmlspecialchars($news['content'])) ?>
            </div>
        </div>
        
        <div class="action-buttons">
            <a href="<?= BASE_URL ?>admin/news/edit/<?= $news['id'] ?>" class="btn btn-warning">
                <i class="fas fa-edit"></i> Chỉnh sửa
            </a>
            <?php if ($news['status'] === 'published'): ?>
                <a href="<?= BASE_URL ?>news/<?= htmlspecialchars($news['slug']) ?>" class="btn btn-info" target="_blank">
                    <i class="fas fa-external-link-alt"></i> Xem như khách hàng
                </a>
            <?php endif; ?>
            <button class="btn btn-danger" onclick="deleteNews(<?= $news['id'] ?>)">
                <i class="fas fa-trash"></i> Xóa
            </button>
        </div>
    </div>
</div>

<style>
.news-detail-admin {
    background: #fff;
    border-radius: 8px;
    padding: 30px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.detail-header {
    border-bottom: 2px solid #eee;
    padding-bottom: 20px;
    margin-bottom: 30px;
}

.btn-close-detail {
    background: #dc3545;
    color: #fff;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s;
    font-size: 1.2rem;
}

.btn-close-detail:hover {
    background: #c82333;
    transform: rotate(90deg);
}

.news-meta-info {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
    margin-top: 15px;
}

.meta-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 12px;
    background: #f8f9fa;
    border-radius: 20px;
    font-size: 0.9rem;
    color: #666;
}

.detail-content {
    padding: 20px 0;
}

.featured-image-container {
    margin-bottom: 30px;
    text-align: center;
}

.featured-image {
    max-width: 100%;
    max-height: 500px;
    width: auto;
    height: auto;
    object-fit: contain;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.excerpt-section,
.content-section {
    margin-bottom: 30px;
}

.excerpt-section h5,
.content-section h5 {
    font-weight: 600;
    color: #333;
    margin-bottom: 15px;
}

.excerpt-text {
    padding: 15px;
    background: #f8f9fa;
    border-left: 4px solid #007bff;
    border-radius: 4px;
    font-size: 1.05rem;
    line-height: 1.6;
}

.content-text {
    font-size: 1rem;
    line-height: 1.8;
    color: #333;
}

.action-buttons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    padding-top: 30px;
    border-top: 2px solid #eee;
}

@media (max-width: 768px) {
    .news-detail-admin {
        padding: 20px;
    }
    
    .detail-header h2 {
        font-size: 1.5rem;
    }
    
    .featured-image {
        max-height: 300px;
    }
}
</style>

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
            window.location.href = '<?= BASE_URL ?>admin/news?success=deleted';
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
