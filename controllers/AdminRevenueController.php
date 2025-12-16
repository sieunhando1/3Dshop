<?php
require_once __DIR__ . '/../core/BaseController.php';
require_once __DIR__ . '/../models/Revenue.php';

class AdminRevenueController extends BaseController {
    private $revenueModel;
    
    public function __construct() {
        parent::__construct();
        $this->requireAdmin();
        $this->revenueModel = new Revenue();
    }
    
    public function index() {
        $period = $_GET['period'] ?? 'week';
        $startDate = $_GET['start_date'] ?? null;
        $endDate = $_GET['end_date'] ?? null;
        
        // Lấy dữ liệu doanh thu
        $revenueData = $this->revenueModel->getRevenueByPeriod($period, $startDate, $endDate);
        
        // Lấy thống kê tổng quan
        $stats = $this->revenueModel->getOverallStats($startDate, $endDate);
        
        // Lấy top sản phẩm bán chạy
        $topProducts = $this->revenueModel->getTopProducts(10, $startDate, $endDate);
        
        $this->view('admin/revenue/index', [
            'period' => $period,
            'revenueData' => $revenueData,
            'stats' => $stats,
            'topProducts' => $topProducts,
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);
    }
}
