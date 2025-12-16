<?php
class Review {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function create($productId, $userId, $rating, $comment) {
        $stmt = $this->db->prepare("
            INSERT INTO product_reviews (product_id, user_id, rating, comment, created_at) 
            VALUES (?, ?, ?, ?, NOW())
            ON DUPLICATE KEY UPDATE rating = ?, comment = ?, updated_at = NOW()
        ");
        return $stmt->execute([$productId, $userId, $rating, $comment, $rating, $comment]);
    }
    
    public function getByProduct($productId, $page = 1, $limit = 10) {
        $offset = ($page - 1) * $limit;
        $stmt = $this->db->prepare("
            SELECT r.*, u.username 
            FROM product_reviews r 
            JOIN users u ON r.user_id = u.id 
            WHERE r.product_id = ? 
            ORDER BY r.created_at DESC 
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$productId, $limit, $offset]);
        return $stmt->fetchAll();
    }
    
    public function countByProduct($productId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM product_reviews WHERE product_id = ?");
        $stmt->execute([$productId]);
        return $stmt->fetch()['total'];
    }
    
    public function getAverageRating($productId) {
        $stmt = $this->db->prepare("
            SELECT 
                AVG(rating) as average,
                COUNT(*) as total,
                SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END) as five_star,
                SUM(CASE WHEN rating = 4 THEN 1 ELSE 0 END) as four_star,
                SUM(CASE WHEN rating = 3 THEN 1 ELSE 0 END) as three_star,
                SUM(CASE WHEN rating = 2 THEN 1 ELSE 0 END) as two_star,
                SUM(CASE WHEN rating = 1 THEN 1 ELSE 0 END) as one_star
            FROM product_reviews 
            WHERE product_id = ?
        ");
        $stmt->execute([$productId]);
        return $stmt->fetch();
    }
    
    public function getUserReview($productId, $userId) {
        $stmt = $this->db->prepare("
            SELECT * FROM product_reviews 
            WHERE product_id = ? AND user_id = ?
        ");
        $stmt->execute([$productId, $userId]);
        return $stmt->fetch();
    }
    
    public function delete($id, $userId) {
        $stmt = $this->db->prepare("DELETE FROM product_reviews WHERE id = ? AND user_id = ?");
        return $stmt->execute([$id, $userId]);
    }
    
    public function hasUserReceived($productId, $userId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count 
            FROM order_items oi
            JOIN orders o ON oi.order_id = o.id
            WHERE oi.product_id = ? AND o.user_id = ? AND o.status = 'completed'
        ");
        $stmt->execute([$productId, $userId]);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }
}
