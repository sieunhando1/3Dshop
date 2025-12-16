<?php
class Cart {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function add($userId, $productId, $quantity = 1) {
        // Check if item already exists
        $existing = $this->getItem($userId, $productId);
        
        if ($existing) {
            // Update quantity
            $newQuantity = $existing['quantity'] + $quantity;
            $stmt = $this->db->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
            return $stmt->execute([$newQuantity, $userId, $productId]);
        } else {
            // Add new item
            $stmt = $this->db->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
            return $stmt->execute([$userId, $productId, $quantity]);
        }
    }
    
    public function getItem($userId, $productId) {
        $stmt = $this->db->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$userId, $productId]);
        return $stmt->fetch();
    }
    
    public function getAll($userId) {
        $stmt = $this->db->prepare("
            SELECT c.*, p.name, p.price, p.discount, p.thumbnail, p.stock 
            FROM cart c 
            JOIN products p ON c.product_id = p.id 
            WHERE c.user_id = ? 
            ORDER BY c.created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    
    public function getByProductIds($userId, array $productIds) {
        $productIds = array_values(array_filter(array_map('intval', $productIds), function($id) {
            return $id > 0;
        }));
        
        if (empty($productIds)) {
            return $this->getAll($userId);
        }
        $placeholders = implode(',', array_fill(0, count($productIds), '?'));
        $params = array_merge([$userId], $productIds);
        $stmt = $this->db->prepare("
            SELECT c.*, p.name, p.price, p.discount, p.thumbnail, p.stock 
            FROM cart c 
            JOIN products p ON c.product_id = p.id 
            WHERE c.user_id = ? AND c.product_id IN ($placeholders)
            ORDER BY c.created_at DESC
        ");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function updateQuantity($userId, $productId, $quantity) {
        if ($quantity <= 0) {
            return $this->remove($userId, $productId);
        }
        $stmt = $this->db->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
        return $stmt->execute([$quantity, $userId, $productId]);
    }
    
    public function remove($userId, $productId) {
        $stmt = $this->db->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
        return $stmt->execute([$userId, $productId]);
    }
    
    public function removeMultiple($userId, array $productIds) {
        $productIds = array_values(array_filter(array_map('intval', $productIds), function($id) {
            return $id > 0;
        }));
        
        if (empty($productIds)) {
            return false;
        }
        $placeholders = implode(',', array_fill(0, count($productIds), '?'));
        $params = array_merge([$userId], $productIds);
        $stmt = $this->db->prepare("DELETE FROM cart WHERE user_id = ? AND product_id IN ($placeholders)");
        return $stmt->execute($params);
    }
    
    public function clear($userId) {
        $stmt = $this->db->prepare("DELETE FROM cart WHERE user_id = ?");
        return $stmt->execute([$userId]);
    }
    
    public function getTotal($userId) {
        require_once __DIR__ . '/Product.php';
        $items = $this->getAll($userId);
        $total = 0;
        foreach ($items as $item) {
            $discount = $item['discount'] ?? 0;
            $finalPrice = Product::calculateFinalPrice($item['price'], $discount);
            $total += $finalPrice * $item['quantity'];
        }
        return $total;
    }
    
    public function count($userId) {
        $stmt = $this->db->prepare("SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
        $stmt->execute([$userId]);
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
}
?>






