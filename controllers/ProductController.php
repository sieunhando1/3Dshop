<?php
require_once __DIR__ . '/../core/BaseController.php';
require_once __DIR__ . '/../models/Product.php';

class ProductController extends BaseController {
    private $productModel;
    
    public function __construct() {
        parent::__construct();
        $this->productModel = new Product();
    }
    
    public function shop($page = null) {
        // Lấy page từ query string nếu không có từ route
        if ($page === null) {
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        }
        $page = max(1, (int)$page);
        $category = $_GET['category'] ?? '';
        $search = $_GET['search'] ?? '';
        $minPrice = isset($_GET['min_price']) && $_GET['min_price'] !== '' ? (float)$_GET['min_price'] : null;
        $maxPrice = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? (float)$_GET['max_price'] : null;
        $sort = $_GET['sort'] ?? 'newest';
        $limit = 6; // 6 sản phẩm mỗi trang
        
        $products = $this->productModel->getAll($page, $limit, $category, $search, $minPrice, $maxPrice, $sort);
        $total = $this->productModel->count($category, $search, $minPrice, $maxPrice);
        $totalPages = ceil($total / $limit);
        $categories = $this->productModel->getCategories();
        
        $this->view('product/shop', [
            'products' => $products,
            'page' => $page,
            'totalPages' => $totalPages,
            'total' => $total,
            'category' => $category,
            'search' => $search,
            'categories' => $categories,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'sort' => $sort
        ]);
    }
    
    public function detail($id) {
        $product = $this->productModel->findById($id);
        
        if (!$product) {
            http_response_code(404);
            include __DIR__ . '/../views/errors/404.php';
            return;
        }
        
        // Increment views
        $this->productModel->incrementViews($id);
        
        // Get product images
        $productImages = $this->productModel->getImages($id);
        
        // Get related products
        $relatedProducts = [];
        if ($product['category']) {
            $relatedProducts = $this->productModel->getRelated($id, $product['category'], 6);
        }
        
        // Get reviews
        require_once __DIR__ . '/../models/Review.php';
        $reviewModel = new Review();
        $reviews = $reviewModel->getByProduct($id);
        $reviewStats = $reviewModel->getAverageRating($id);
        $userReview = null;
        $currentUser = isset($_SESSION['user_id']) ? $_SESSION : null;
        if ($currentUser) {
            $userReview = $reviewModel->getUserReview($id, $currentUser['user_id']);
        }
        
        $this->view('product/detail', [
            'product' => $product,
            'productImages' => $productImages,
            'relatedProducts' => $relatedProducts,
            'reviews' => $reviews,
            'reviewStats' => $reviewStats,
            'userReview' => $userReview,
            'currentUser' => $currentUser
        ]);
    }
}

