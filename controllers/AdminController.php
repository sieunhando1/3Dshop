<?php
require_once __DIR__ . '/../core/BaseController.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/User.php';

class AdminController extends BaseController {
    private $productModel;
    private $orderModel;
    private $userModel;
    
    public function __construct() {
        parent::__construct();
        $this->requireAdmin();
        $this->productModel = new Product();
        $this->orderModel = new Order();
        $this->userModel = new User();
    }
    
    public function dashboard() {
        $productCount = $this->productModel->count();
        $orderCount = $this->orderModel->count();
        $userCount = $this->userModel->count();
        $revenue = $this->orderModel->getTotalRevenue();
        
        // Recent orders
        $recentOrders = $this->orderModel->getAll(1, 5);
        
        $this->view('admin/dashboard', [
            'productCount' => $productCount,
            'orderCount' => $orderCount,
            'userCount' => $userCount,
            'revenue' => $revenue,
            'recentOrders' => $recentOrders
        ]);
    }
}







