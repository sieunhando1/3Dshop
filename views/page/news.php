<?php
$title = 'Tin tức - 3D Shop';
$currentPage = 'news';
include __DIR__ . '/../layouts/header.php';
?>

<div class="news-page">
    <div class="page-header">
        <div class="container-fluid">
            <div class="page-header-content">
                <h1 class="page-title">Tin tức</h1>
                <p class="page-subtitle">Cập nhật mới nhất về mô hình 3D và công nghệ</p>
            </div>
        </div>
    </div>
    
    <div class="news-container">
        <div class="container-fluid">
            <?php if (empty($news)): ?>
                <div class="news-empty">
                    <div class="empty-icon">
                        <i class="fas fa-newspaper fa-5x"></i>
                    </div>
                    <h2 class="empty-title">Tìm thấy 0 bài viết</h2>
                    <p class="empty-message">Chúng tôi sẽ cập nhật tin tức sớm nhất có thể.</p>
                </div>
            <?php else: ?>
                <div class="news-grid">
                    <?php foreach ($news as $item): ?>
                        <article class="news-card">
                            <a href="<?= BASE_URL ?>news/<?= htmlspecialchars($item['slug']) ?>" class="news-link">
                                <div class="news-image-wrapper">
                                    <?php if ($item['image']): ?>
                                        <img src="<?= UPLOAD_URL . htmlspecialchars($item['image']) ?>" 
                                             alt="<?= htmlspecialchars($item['title']) ?>" 
                                             class="news-image">
                                    <?php else: ?>
                                        <div class="news-placeholder">
                                            <i class="fas fa-newspaper fa-3x"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="news-overlay">
                                        <span class="read-more">Đọc thêm</span>
                                    </div>
                                </div>
                                <div class="news-content">
                                    <h3 class="news-title"><?= htmlspecialchars($item['title']) ?></h3>
                                    <?php if ($item['excerpt']): ?>
                                        <p class="news-excerpt"><?= htmlspecialchars($item['excerpt']) ?></p>
                                    <?php else: ?>
                                        <p class="news-excerpt"><?= htmlspecialchars(mb_substr(strip_tags($item['content']), 0, 150)) ?>...</p>
                                    <?php endif; ?>
                                    <div class="news-meta">
                                        <span class="news-date">
                                            <i class="fas fa-calendar"></i> 
                                            <?= date('d/m/Y', strtotime($item['created_at'])) ?>
                                        </span>
                                        <span class="news-views">
                                            <i class="fas fa-eye"></i> 
                                            <?= $item['views'] ?>
                                        </span>
                                        <?php if ($item['author_name']): ?>
                                            <span class="news-author">
                                                <i class="fas fa-user"></i> 
                                                <?= htmlspecialchars($item['author_name']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>
                
                <?php if ($totalPages > 1): ?>
                    <div class="pagination-wrapper">
                        <nav class="pagination-nav">
                            <?php if ($currentPage > 1): ?>
                                <a href="<?= BASE_URL ?>news?page=<?= $currentPage - 1 ?>" class="pagination-btn">
                                    <i class="fas fa-chevron-left"></i> Trước
                                </a>
                            <?php endif; ?>
                            
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <a href="<?= BASE_URL ?>news?page=<?= $i ?>" 
                                   class="pagination-btn <?= $i == $currentPage ? 'active' : '' ?>">
                                    <?= $i ?>
                                </a>
                            <?php endfor; ?>
                            
                            <?php if ($currentPage < $totalPages): ?>
                                <a href="<?= BASE_URL ?>news?page=<?= $currentPage + 1 ?>" class="pagination-btn">
                                    Sau <i class="fas fa-chevron-right"></i>
                                </a>
                            <?php endif; ?>
                        </nav>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<link rel="stylesheet" href="<?= BASE_URL ?>view/asset/css/news-page.css">

<?php include __DIR__ . '/../layouts/footer.php'; ?>
