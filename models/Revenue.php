<?php
class Revenue {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getRevenueByPeriod($period = 'week', $startDate = null, $endDate = null) {
        $dateFormat = '';
        $groupBy = '';
        
        switch ($period) {
            case 'day':
                $dateFormat = '%Y-%m-%d %H:00:00';
                $groupBy = 'DATE_FORMAT(created_at, "%Y-%m-%d %H:00:00")';
                if (!$startDate) $startDate = date('Y-m-d', strtotime('-1 day'));
                if (!$endDate) $endDate = date('Y-m-d');
                break;
            case 'week':
                $dateFormat = '%Y-%m-%d';
                $groupBy = 'DATE(created_at)';
                if (!$startDate) $startDate = date('Y-m-d', strtotime('-7 days'));
                if (!$endDate) $endDate = date('Y-m-d');
                break;
            case 'month':
                $dateFormat = '%Y-%m-%d';
                $groupBy = 'DATE(created_at)';
                if (!$startDate) $startDate = date('Y-m-d', strtotime('-30 days'));
                if (!$endDate) $endDate = date('Y-m-d');
                break;
            case 'year':
                $dateFormat = '%Y-%m';
                $groupBy = 'DATE_FORMAT(created_at, "%Y-%m")';
                if (!$startDate) $startDate = date('Y-m-d', strtotime('-1 year'));
                if (!$endDate) $endDate = date('Y-m-d');
                break;
            case 'custom':
            default:
                // Tự động chọn format phù hợp dựa trên khoảng thời gian
                if ($startDate && $endDate) {
                    $start = strtotime($startDate);
                    $end = strtotime($endDate);
                    $daysDiff = ($end - $start) / (60 * 60 * 24);
                    
                    if ($daysDiff <= 1) {
                        // Nếu <= 1 ngày, group theo giờ
                        $dateFormat = '%Y-%m-%d %H:00:00';
                        $groupBy = 'DATE_FORMAT(created_at, "%Y-%m-%d %H:00:00")';
                    } elseif ($daysDiff <= 31) {
                        // Nếu <= 31 ngày, group theo ngày
                        $dateFormat = '%Y-%m-%d';
                        $groupBy = 'DATE(created_at)';
                    } else {
                        // Nếu > 31 ngày, group theo tháng
                        $dateFormat = '%Y-%m';
                        $groupBy = 'DATE_FORMAT(created_at, "%Y-%m")';
                    }
                } else {
                    // Mặc định là 7 ngày gần nhất
                    $dateFormat = '%Y-%m-%d';
                    $groupBy = 'DATE(created_at)';
                    $startDate = date('Y-m-d', strtotime('-7 days'));
                    $endDate = date('Y-m-d');
                }
                break;
        }
        
        $sql = "SELECT 
                    DATE_FORMAT(created_at, ?) as period,
                    SUM(total) as revenue,
                    COUNT(*) as orders
                FROM orders 
                WHERE status = 'completed'
                AND created_at >= ? 
                AND created_at <= ?
                GROUP BY $groupBy
                ORDER BY created_at ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$dateFormat, $startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        return $stmt->fetchAll();
    }
    
    public function getOverallStats($startDate = null, $endDate = null) {
        $where = "WHERE status = 'completed'";
        $params = [];
        
        if ($startDate && $endDate) {
            $where .= " AND created_at >= ? AND created_at <= ?";
            $params = [$startDate . ' 00:00:00', $endDate . ' 23:59:59'];
        }
        
        $sql = "SELECT 
                    SUM(total) as total_revenue,
                    COUNT(*) as total_orders,
                    AVG(total) as avg_order_value,
                    (SELECT COUNT(DISTINCT user_id) FROM orders $where) as total_customers
                FROM orders $where";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }
    
    public function getTopProducts($limit = 10, $startDate = null, $endDate = null) {
        $where = "WHERE o.status = 'completed'";
        $params = [];
        
        if ($startDate && $endDate) {
            $where .= " AND o.created_at >= ? AND o.created_at <= ?";
            $params = [$startDate . ' 00:00:00', $endDate . ' 23:59:59'];
        }
        
        $params[] = $limit;
        
        $sql = "SELECT 
                    p.id,
                    p.name,
                    p.thumbnail,
                    SUM(oi.quantity) as total_sold,
                    SUM(oi.quantity * oi.price) as total_revenue
                FROM order_items oi
                JOIN products p ON oi.product_id = p.id
                JOIN orders o ON oi.order_id = o.id
                $where
                GROUP BY p.id
                ORDER BY total_revenue DESC
                LIMIT ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
