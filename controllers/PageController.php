<?php
require_once __DIR__ . '/../core/BaseController.php';
require_once __DIR__ . '/../models/Product.php';

class PageController extends BaseController {
    private $productModel;
    
    public function __construct() {
        parent::__construct();
        $this->productModel = new Product();
    }
    
    public function categories() {
        $categories = $this->productModel->getCategories();
        
        // Get products count for each category
        $categoryData = [];
        foreach ($categories as $cat) {
            $categoryData[] = [
                'name' => $cat,
                'count' => $this->productModel->count($cat, '')
            ];
        }
        
        $this->view('page/categories', [
            'categories' => $categoryData
        ]);
    }
    
    public function news() {
        require_once __DIR__ . '/../models/News.php';
        $newsModel = new News();
        
        // Hiển thị danh sách tin tức
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 10;
        
        $news = $newsModel->getAll($page, $limit, 'published');
        $total = $newsModel->count('published');
        $totalPages = ceil($total / $limit);
        
        $this->view('page/news', [
            'news' => $news,
            'currentPage' => $page,
            'totalPages' => $totalPages
        ]);
    }
    
    public function newsDetail($slug) {
        require_once __DIR__ . '/../models/News.php';
        $newsModel = new News();
        
        // Hiển thị chi tiết tin tức
        $news = $newsModel->findBySlug($slug);
        if (!$news) {
            http_response_code(404);
            include __DIR__ . '/../views/errors/404.php';
            return;
        }
        
        // Tăng lượt xem
        $newsModel->incrementViews($news['id']);
        
        $this->view('page/news-detail', [
            'news' => $news
        ]);
    }
    
    public function about() {
        $this->view('page/about');
    }
    
    public function contact() {
        $this->view('page/contact');
    }
}

