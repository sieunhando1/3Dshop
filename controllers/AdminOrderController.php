<?php
require_once __DIR__ . '/../core/BaseController.php';
require_once __DIR__ . '/../models/Order.php';

class AdminOrderController extends BaseController {
    private $orderModel;
    
    public function __construct() {
        parent::__construct();
        $this->requireAdmin();
        $this->orderModel = new Order();
    }
    
    public function index($page = 1) {
        $page = max(1, (int)$page);
        $status = $_GET['status'] ?? '';
        $limit = 10;
        
        $orders = $this->orderModel->getAll($page, $limit, $status);
        $total = $this->orderModel->count($status);
        $totalPages = ceil($total / $limit);
        
        $this->view('admin/orders/index', [
            'orders' => $orders,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'status' => $status
        ]);
    }
    
    public function detail($id) {
        $order = $this->orderModel->findById($id);
        
        if (!$order) {
            $this->redirect('admin/orders');
            return;
        }
        
        $items = $this->orderModel->getItems($id);
        
        $this->view('admin/orders/detail', [
            'order' => $order,
            'items' => $items
        ]);
    }
    
    public function updateStatus() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['order_id'] ?? 0;
            $status = $_POST['status'] ?? '';
            
            $allowedStatuses = [ORDER_PENDING, ORDER_PROCESSING, ORDER_COMPLETED, ORDER_CANCELLED];
            if (!in_array($status, $allowedStatuses)) {
                $this->json(['success' => false, 'message' => 'Trạng thái không hợp lệ'], 400);
                return;
            }
            
            if ($this->orderModel->updateStatus($id, $status)) {
                $this->json(['success' => true, 'message' => 'Cập nhật trạng thái thành công']);
            } else {
                $this->json(['success' => false, 'message' => 'Cập nhật thất bại'], 500);
            }
        }
    }
}







