<?php
require_once __DIR__ . '/../core/BaseController.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Cart.php';

class OrderController extends BaseController {
    private $orderModel;
    private $cartModel;
    
    public function __construct() {
        parent::__construct();
        $this->requireLogin();
        $this->orderModel = new Order();
        $this->cartModel = new Cart();
    }
    
    public function checkout() {
        $userId = $_SESSION['user_id'];
        $selectedIds = $this->getSelectedProductIds();
        $items = $this->getCartItemsForSelection($userId, $selectedIds);
        
        if (!empty($selectedIds) && empty($items)) {
            $this->redirectCartWithError('Các sản phẩm bạn đã chọn không còn trong giỏ hàng.');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $phone = trim($_POST['phone'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $note = $_POST['note'] ?? '';
            
            if (empty($items)) {
                $this->redirect('cart');
                return;
            }
            
            if (empty($phone)) {
                $total = $this->calculateItemsTotal($items);
                $this->view('order/checkout', [
                    'items' => $items,
                    'total' => $total,
                    'error' => 'Vui lòng nhập số điện thoại',
                    'selectedIds' => $selectedIds
                ]);
                return;
            }
            
            if (empty($address)) {
                $total = $this->calculateItemsTotal($items);
                $this->view('order/checkout', [
                    'items' => $items,
                    'total' => $total,
                    'error' => 'Vui lòng nhập địa chỉ giao hàng',
                    'selectedIds' => $selectedIds
                ]);
                return;
            }
            
            $total = $this->calculateItemsTotal($items);
            
            // Prepare order items
            $orderItems = [];
            foreach ($items as $item) {
                $orderItems[] = [
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price']
                ];
            }
            
            // Create order
            $orderId = $this->orderModel->create($userId, $orderItems, $total, $address, $note, $phone);
            
            if ($orderId) {
                if (!empty($selectedIds)) {
                    $this->cartModel->removeMultiple($userId, $selectedIds);
                } else {
                    $this->cartModel->clear($userId);
                }
                $this->redirect('order/success/' . $orderId);
            } else {
                $this->view('order/checkout', [
                    'items' => $items,
                    'total' => $total,
                    'error' => 'Đặt hàng thất bại. Vui lòng thử lại',
                    'selectedIds' => $selectedIds
                ]);
            }
        } else {
            if (empty($items)) {
                $this->redirect('cart');
                return;
            }
            
            $total = $this->calculateItemsTotal($items);
            
            $this->view('order/checkout', [
                'items' => $items,
                'total' => $total,
                'selectedIds' => $selectedIds
            ]);
        }
    }
    
    public function success($orderId) {
        $userId = $_SESSION['user_id'];
        $order = $this->orderModel->findById($orderId);
        
        if (!$order || $order['user_id'] != $userId) {
            $this->redirect('home');
            return;
        }
        
        $items = $this->orderModel->getItems($orderId);
        
        $this->view('order/success', [
            'order' => $order,
            'items' => $items
        ]);
    }
    
    public function history($page = 1) {
        $userId = $_SESSION['user_id'];
        $page = max(1, (int)$page);
        $limit = 10;
        
        $orders = $this->orderModel->getByUserId($userId, $page, $limit);
        
        // Get items for each order
        foreach ($orders as &$order) {
            $order['items'] = $this->orderModel->getItems($order['id']);
        }
        
        $this->view('order/history', [
            'orders' => $orders,
            'currentPage' => $page
        ]);
    }
    
    public function detail($id) {
        $userId = $_SESSION['user_id'];
        $order = $this->orderModel->findById($id);
        
        if (!$order || $order['user_id'] != $userId) {
            $this->redirect('home');
            return;
        }
        
        $items = $this->orderModel->getItems($id);
        
        $this->view('order/detail', [
            'order' => $order,
            'items' => $items
        ]);
    }
    
    public function confirmReceived($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 400);
            return;
        }
        
        $userId = $_SESSION['user_id'];
        $order = $this->orderModel->findById($id);
        
        if (!$order || $order['user_id'] != $userId) {
            $this->json(['success' => false, 'message' => 'Không tìm thấy đơn hàng'], 404);
            return;
        }
        
        if ($order['status'] !== 'shipping') {
            $this->json(['success' => false, 'message' => 'Đơn hàng không ở trạng thái đang giao'], 400);
            return;
        }
        
        if ($this->orderModel->updateStatus($id, 'completed')) {
            $this->json(['success' => true, 'message' => 'Xác nhận thành công']);
        } else {
            $this->json(['success' => false, 'message' => 'Có lỗi xảy ra'], 500);
        }
    }
    
    public function review($id) {
        $userId = $_SESSION['user_id'];
        $order = $this->orderModel->findById($id);
        
        if (!$order || $order['user_id'] != $userId) {
            $this->redirect('order/history');
            return;
        }
        
        if ($order['status'] !== 'completed') {
            $_SESSION['error'] = 'Chỉ có thể đánh giá đơn hàng đã hoàn thành';
            $this->redirect('order/history');
            return;
        }
        
        $items = $this->orderModel->getItems($id);
        
        $this->view('order/review', [
            'order' => $order,
            'items' => $items
        ]);
    }

    private function getSelectedProductIds() {
        $raw = $_SERVER['REQUEST_METHOD'] === 'POST'
            ? ($_POST['selected_items'] ?? '')
            : ($_GET['items'] ?? '');
        
        if (is_array($raw)) {
            $raw = implode(',', $raw);
        }
        
        if (empty($raw)) {
            return [];
        }
        
        $parts = array_filter(array_map('trim', explode(',', $raw)));
        $ids = [];
        foreach ($parts as $part) {
            $id = (int)$part;
            if ($id > 0) {
                $ids[] = $id;
            }
        }
        
        return array_values(array_unique($ids));
    }
    
    private function getCartItemsForSelection($userId, array $selectedIds) {
        return empty($selectedIds)
            ? $this->cartModel->getAll($userId)
            : $this->cartModel->getByProductIds($userId, $selectedIds);
    }
    
    private function calculateItemsTotal(array $items) {
        $total = 0;
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }
    
    private function redirectCartWithError($message) {
        $_SESSION['cart_error'] = $message;
        $this->redirect('cart');
    }
}






