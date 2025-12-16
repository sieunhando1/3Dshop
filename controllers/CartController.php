<?php
require_once __DIR__ . '/../core/BaseController.php';
require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../models/Product.php';

class CartController extends BaseController {
    private $cartModel;
    private $productModel;
    
    public function __construct() {
        parent::__construct();
        $this->requireLogin();
        $this->cartModel = new Cart();
        $this->productModel = new Product();
    }
    
    public function index() {
        $userId = $_SESSION['user_id'];
        $items = $this->cartModel->getAll($userId);
        $total = $this->cartModel->getTotal($userId);
        $cartError = $_SESSION['cart_error'] ?? null;
        unset($_SESSION['cart_message'], $_SESSION['cart_error']);
        
        $this->view('cart/index', [
            'items' => $items,
            'total' => $total,
            'cartError' => $cartError
        ]);
    }
    
    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = $_POST['product_id'] ?? 0;
            $quantity = max(1, (int)($_POST['quantity'] ?? 1));
            $userId = $_SESSION['user_id'];
            
            // Check if product exists and has stock
            $product = $this->productModel->findById($productId);
            if (!$product) {
                $this->json(['success' => false, 'message' => 'Sản phẩm không tồn tại'], 404);
                return;
            }
            
            // Check stock
            $existing = $this->cartModel->getItem($userId, $productId);
            $currentQuantity = $existing ? $existing['quantity'] : 0;
            
            if ($currentQuantity + $quantity > $product['stock']) {
                $this->json(['success' => false, 'message' => 'Số lượng vượt quá tồn kho'], 400);
                return;
            }
            
            if ($this->cartModel->add($userId, $productId, $quantity)) {
                $count = $this->cartModel->count($userId);
                $this->json(['success' => true, 'message' => 'Đã thêm vào giỏ hàng', 'count' => $count]);
            } else {
                $this->json(['success' => false, 'message' => 'Có lỗi xảy ra'], 500);
            }
        }
    }
    
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = $_POST['product_id'] ?? 0;
            $quantity = max(0, (int)($_POST['quantity'] ?? 0));
            $userId = $_SESSION['user_id'];
            
            $product = $this->productModel->findById($productId);
            if (!$product) {
                $this->json(['success' => false, 'message' => 'Sản phẩm không tồn tại'], 404);
                return;
            }
            
            if ($quantity > $product['stock']) {
                $this->json(['success' => false, 'message' => 'Số lượng vượt quá tồn kho'], 400);
                return;
            }
            
            if ($this->cartModel->updateQuantity($userId, $productId, $quantity)) {
                $items = $this->cartModel->getAll($userId);
                $total = $this->cartModel->getTotal($userId);
                $count = $this->cartModel->count($userId);
                $this->json([
                    'success' => true,
                    'total' => $total,
                    'count' => $count
                ]);
            } else {
                $this->json(['success' => false, 'message' => 'Có lỗi xảy ra'], 500);
            }
        }
    }
    
    public function remove() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = $_POST['product_id'] ?? 0;
            $userId = $_SESSION['user_id'];
            
            if ($this->cartModel->remove($userId, $productId)) {
                $total = $this->cartModel->getTotal($userId);
                $count = $this->cartModel->count($userId);
                $this->json([
                    'success' => true,
                    'total' => $total,
                    'count' => $count
                ]);
            } else {
                $this->json(['success' => false, 'message' => 'Có lỗi xảy ra'], 500);
            }
        }
    }
    
    public function count() {
        $userId = $_SESSION['user_id'];
        $count = $this->cartModel->count($userId);
        $this->json(['count' => $count]);
    }
}






