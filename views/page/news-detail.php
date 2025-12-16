<?php
$title = htmlspecialchars($news['title']) . ' - Tin tức - 3D Shop';
$currentPage = 'news';
include __DIR__ . '/../layouts/header.php';
?>

<div class="news-detail-page">
    <div class="news-detail-container">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8">
                    <article class="news-article">
                        <div class="news-header">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h1 class="news-title flex-grow-1"><?= htmlspecialchars($news['title']) ?></h1>
                                <button onclick="window.location.href='<?= BASE_URL ?>news'" class="btn-close-news" title="Đóng">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <div class="news-meta">
                                <span class="meta-item">
                                    <i class="fas fa-calendar"></i> 
                                    <?= date('d/m/Y H:i', strtotime($news['created_at'])) ?>
                                </span>
                                <span class="meta-item">
                                    <i class="fas fa-eye"></i> 
                                    <?= $news['views'] ?> lượt xem
                                </span>
                                <?php if ($news['author_name']): ?>
                                    <span class="meta-item">
                                        <i class="fas fa-user"></i> 
                                        <?= htmlspecialchars($news['author_name']) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <?php if ($news['image']): ?>
                            <div class="news-featured-image">
                                <img src="<?= UPLOAD_URL . htmlspecialchars($news['image']) ?>" 
                                     alt="<?= htmlspecialchars($news['title']) ?>">
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($news['excerpt']): ?>
                            <div class="news-excerpt">
                                <p class="lead"><?= htmlspecialchars($news['excerpt']) ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <div class="news-content">
                            <?= nl2br(htmlspecialchars($news['content'])) ?>
                        </div>
                        

                    </article>
                </div>
                
                <div class="col-lg-4">
                    <div class="news-sidebar">
                        <div class="sidebar-widget">
                            <h3 class="widget-title">Tin tức mới nhất</h3>
                            <?php
                            require_once __DIR__ . '/../../models/News.php';
                            $newsModel = new News();
                            $latestNews = $newsModel->getLatest(5);
                            ?>
                            <?php if (!empty($latestNews)): ?>
                                <ul class="latest-news-list">
                                    <?php foreach ($latestNews as $item): ?>
                                        <?php if ($item['id'] != $news['id']): ?>
                                            <li>
                                                <a href="<?= BASE_URL ?>news/<?= htmlspecialchars($item['slug']) ?>">
                                                    <?php if ($item['image']): ?>
                                                        <img src="<?= UPLOAD_URL . htmlspecialchars($item['image']) ?>" 
                                                             alt="<?= htmlspecialchars($item['title']) ?>">
                                                    <?php endif; ?>
                                                    <div class="latest-news-content">
                                                        <h4><?= htmlspecialchars($item['title']) ?></h4>
                                                        <span class="latest-news-date">
                                                            <?= date('d/m/Y', strtotime($item['created_at'])) ?>
                                                        </span>
                                                    </div>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <p class="text-muted">Chưa có tin tức khác</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.news-detail-page {
    padding: 40px 0;
    background: #f8f9fa;
}

.news-article {
    background: #fff;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.news-header {
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 2px solid #eee;
}

.news-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: #333;
    margin-bottom: 0;
    line-height: 1.3;
}

.btn-close-news {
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
    flex-shrink: 0;
    margin-left: 15px;
}

.btn-close-news:hover {
    background: #c82333;
    transform: rotate(90deg);
}

.news-meta {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    color: #666;
    font-size: 14px;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 5px;
}

.news-featured-image {
    margin-bottom: 30px;
    text-align: center;
}

.news-featured-image img {
    max-width: 100%;
    max-height: 500px;
    width: auto;
    height: auto;
    object-fit: contain;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.news-excerpt {
    margin-bottom: 30px;
    padding: 20px;
    background: #f8f9fa;
    border-left: 4px solid var(--primary-color, #27ae60);
    border-radius: 4px;
}

.news-content {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #333;
    margin-bottom: 40px;
}

.news-content p {
    margin-bottom: 20px;
}

.news-sidebar {
    position: sticky;
    top: 100px;
}

.sidebar-widget {
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}

.widget-title {
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 20px;
    color: #333;
}

.latest-news-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.latest-news-list li {
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.latest-news-list li:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.latest-news-list a {
    display: flex;
    gap: 15px;
    text-decoration: none;
    color: inherit;
    transition: transform 0.2s;
}

.latest-news-list a:hover {
    transform: translateX(5px);
}

.latest-news-list img {
    width: 80px;
    height: 60px;
    object-fit: cover;
    object-position: center;
    border-radius: 4px;
    flex-shrink: 0;
}

.latest-news-content h4 {
    font-size: 0.95rem;
    font-weight: 600;
    margin-bottom: 5px;
    color: #333;
    line-height: 1.4;
}

.latest-news-date {
    font-size: 0.85rem;
    color: #999;
}

@media (max-width: 992px) {
    .news-sidebar {
        position: static;
        margin-top: 40px;
    }
    
    .news-article {
        padding: 25px;
    }
    
    .news-title {
        font-size: 1.8rem;
    }
    
    .btn-close-news {
        width: 35px;
        height: 35px;
        font-size: 1rem;
    }
    
    .news-featured-image img {
        max-height: 300px;
    }
}
</style>

<?php include __DIR__ . '/../layouts/footer.php'; ?>







