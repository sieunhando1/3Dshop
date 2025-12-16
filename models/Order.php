<?php
class Order {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function create($userId, $items, $total, $address, $note = '', $phone = '') {
        $this->db->beginTransaction();
        
        try {
            // Check stock availability first
            foreach ($items as $item) {
                $stmt = $this->db->prepare("SELECT stock FROM products WHERE id = ?");
                $stmt->execute([$item['product_id']]);
                $product = $stmt->fetch();
                
                if (!$product || $product['stock'] < $item['quantity']) {
                    throw new Exception("Sản phẩm không đủ tồn kho");
                }
            }
            
            // Create order
            $stmt = $this->db->prepare("INSERT INTO orders (user_id, total, status, address, phone, note, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$userId, $total, ORDER_PENDING, $address, $phone, $note]);
            $orderId = $this->db->lastInsertId();
            
            // Create order items and update stock
            $orderItemStmt = $this->db->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $updateStockStmt = $this->db->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            
            foreach ($items as $item) {
                // Insert order item
                $orderItemStmt->execute([$orderId, $item['product_id'], $item['quantity'], $item['price']]);
                
                // Update product stock
                $updateStockStmt->execute([$item['quantity'], $item['product_id']]);
            }
            
            $this->db->commit();
            return $orderId;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
    
    public function findById($id) {
        $stmt = $this->db->prepare("
            SELECT o.*, u.username, u.email 
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            WHERE o.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function getItems($orderId) {
        $stmt = $this->db->prepare("
            SELECT oi.*, p.name, p.thumbnail 
            FROM order_items oi 
            JOIN products p ON oi.product_id = p.id 
            WHERE oi.order_id = ?
        ");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }
    
    public function getByUserId($userId, $page = 1, $limit = 10) {
        $offset = ($page - 1) * $limit;
        $stmt = $this->db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT ? OFFSET ?");
        $stmt->execute([$userId, $limit, $offset]);
        return $stmt->fetchAll();
    }
    
    public function getAll($page = 1, $limit = 10, $status = '') {
        $offset = ($page - 1) * $limit;
        $where = '';
        $params = [];
        
        if (!empty($status)) {
            $where = "WHERE status = ?";
            $params[] = $status;
        }
        
        $params[] = $limit;
        $params[] = $offset;
        
        $stmt = $this->db->prepare("
            SELECT o.*, u.username, u.email 
            FROM orders o 
            JOIN users u ON o.user_id = u.id 
            $where 
            ORDER BY o.created_at DESC 
            LIMIT ? OFFSET ?
        ");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function updateStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE orders SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }
    
    public function count($status = '') {
        $where = '';
        $params = [];
        
        if (!empty($status)) {
            $where = "WHERE status = ?";
            $params[] = $status;
        }
        
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM orders $where");
        $stmt->execute($params);
        return $stmt->fetch()['total'];
    }
    
    public function getTotalRevenue() {
        $stmt = $this->db->prepare("SELECT SUM(total) as revenue FROM orders WHERE status = ?");
        $stmt->execute([ORDER_COMPLETED]);
        $result = $stmt->fetch();
        return $result['revenue'] ?? 0;
    }
}
?>


