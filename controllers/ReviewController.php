<?php
require_once __DIR__ . '/../core/BaseController.php';
require_once __DIR__ . '/../models/Review.php';

class ReviewController extends BaseController {
    private $reviewModel;
    
    public function __construct() {
        parent::__construct();
        $this->reviewModel = new Review();
    }
    
    public function create() {
        // Check login
        if (!isset($_SESSION['user_id'])) {
            $this->json(['success' => false, 'message' => 'Vui lòng đăng nhập'], 401);
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 400);
            return;
        }
        
        $userId = $_SESSION['user_id'];
        $productId = (int)($_POST['product_id'] ?? 0);
        $rating = (int)($_POST['rating'] ?? 0);
        $comment = trim($_POST['comment'] ?? '');
        
        if ($productId <= 0 || $rating < 1 || $rating > 5) {
            $this->json(['success' => false, 'message' => 'Dữ liệu không hợp lệ: product_id=' . $productId . ', rating=' . $rating], 400);
            return;
        }
        
        // Check if user has received the product (order completed)
        if (!$this->reviewModel->hasUserReceived($productId, $userId)) {
            $this->json(['success' => false, 'message' => 'Bạn cần nhận hàng thành công trước khi đánh giá'], 403);
            return;
        }
        
        try {
            if ($this->reviewModel->create($productId, $userId, $rating, $comment)) {
                $this->json(['success' => true, 'message' => 'Đánh giá thành công']);
            } else {
                $this->json(['success' => false, 'message' => 'Không thể lưu đánh giá vào database'], 500);
            }
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }
    
    public function delete($id) {
        if (!isset($_SESSION['user_id'])) {
            $this->json(['success' => false, 'message' => 'Vui lòng đăng nhập'], 401);
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 400);
            return;
        }
        
        $userId = $_SESSION['user_id'];
        
        if ($this->reviewModel->delete($id, $userId)) {
            $this->json(['success' => true, 'message' => 'Xóa đánh giá thành công']);
        } else {
            $this->json(['success' => false, 'message' => 'Có lỗi xảy ra'], 500);
        }
    }
}
